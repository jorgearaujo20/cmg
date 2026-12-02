<?php 

    session_start(); 
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php';
    include_once __DIR__.'/../../../lib/lib_upload_file.php'; 
    include_once __DIR__.'/../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY id DESC' : 'WHERE nome LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT * FROM locadoras $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $dados['lista'] .= '<tr>
                                  <td>'.$row['nome'].'</td>
                                  <td>'.$row['numero_contrato'].'</td>
                                  <td class="text-center">
                                    <a href="#" class="btn btn-info btn-visual" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Detalhes Empréstimo.">
                                          VISUALIZAR
                                    </a>
                                    <a href="#" class="btn btn-warning btn-veiculo" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Veículos.">
                                          VEÍCULOS  
                                    </a>
                                  </td>
                                </tr>';
        }

    }

    //Dados de visualizar patrimonio
    // ... [Inclusões e configurações de Sessão omitidas por brevidade, mantidas exatamente como no original] ...

// Dados de visualizar patrimonio e contratos de frota
if(isset($_GET['visualizar-dados'])){
    
    // Tratamento de segurança obrigatório para entradas (Mitigação de SQL Injection)
    $id_locadora_alvo = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if(!$id_locadora_alvo){
        echo json_encode(['erro' => 'Identificador da locadora inválido.']);
        exit;
    }

    // Clean Architecture e DDD: Preparação de instrução isolada e segura para Entidade Locadora
    $stmt_locadora = mysqli_prepare($conn, "SELECT id, nome, numero_contrato FROM locadoras WHERE id = ?");
    mysqli_stmt_bind_param($stmt_locadora, "i", $id_locadora_alvo);
    mysqli_stmt_execute($stmt_locadora);
    $result_locadora = mysqli_stmt_get_result($stmt_locadora);
    $dados_locadora = mysqli_fetch_assoc($result_locadora);
    mysqli_stmt_close($stmt_locadora);

    // Preparação de instrução isolada para os Valores do Contrato
    $stmt_valores = mysqli_prepare($conn, "SELECT id, de, ate, valor FROM locadora_valores WHERE id_locadora = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt_valores, "i", $id_locadora_alvo);
    mysqli_stmt_execute($stmt_valores);
    $result_valores = mysqli_stmt_get_result($stmt_valores);
    
    $lista_valores_contrato = [];
    while($valor_locacao = mysqli_fetch_assoc($result_valores)){
        $lista_valores_contrato[] = $valor_locacao;
    }
    mysqli_stmt_close($stmt_valores);

    // O controller atua apenas como maestro de regras. Entrega variáveis puras ao invés de HTML.
    $resposta_dominio = [
        'locadora'         => $dados_locadora,
        'valores_contrato' => $lista_valores_contrato
    ];

    header('Content-Type: application/json');
    echo json_encode($resposta_dominio);
    exit;
}

    //Buscar dados para o modal de edição dos dados
    if(isset($_GET['editar-dados'])){

        $id = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM locadoras WHERE id = '$id'");

        $row = mysqli_fetch_assoc($sql);

        $dados['lista'] = $row;

        $sql = mysqli_query($conn,"SELECT id,de,ate,valor FROM locadora_valores
                                   WHERE id_locadora = '".$row['id']."'
                                   ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($sql)){
            $dados['itens'][] = $row;
        }

    }

    //Excluir dados da patrimonio do veículo
    if(isset($_GET['excluir-dados'])){

        $id = $_GET['id'];

            mysqli_query($conn,"DELETE FROM locadoras WHERE id = '$id'");

    }

    //Formulário de cadastramento da patrimonio do veiculo
    if(isset($_POST['form-cadastro'])){

        $nome = strtoupper($_POST['nome']);
        $numero_contrato = strtoupper($_POST['numero_contrato']);
        $tipo_locacao = $_POST['tipo_locacao'];//se 1 = FIXO, 2 = EVENTUAL

        mysqli_query($conn,"INSERT INTO locadoras (nome,numero_contrato,tipo_locacao) 
                            VALUES ('$nome','$numero_contrato','$tipo_locacao')");

        $id_locadora = mysqli_insert_id($conn);

        foreach ($_POST['de'] as $key => $de) {

            if(!empty($de)){

                $valor = $_POST['valor'][$key];
                $a = ',';
                $b = '.';
                $valor = strtr($valor, $a, $b);
    
                mysqli_query($conn,"INSERT INTO locadora_valores (id_locadora,de,ate,valor) 
                                    VALUES ('$id_locadora','$de','".$_POST['ate'][$key]."','$valor')");
            }            
        }
    }

    //Formulário de editamento da patrimonio do veiculo
    if(isset($_POST['form-editar'])){

        $id = $_POST['id'];
        $nome = strtoupper($_POST['nome']);
        $numero_contrato = strtoupper($_POST['numero_contrato']);

        mysqli_query($conn,"UPDATE locadoras SET 
                                   nome = '$nome',
                                   numero_contrato = '$numero_contrato'
                            WHERE id = '$id'");

        foreach ($_POST['de'] as $key => $de) {

            if(!empty($_POST['de'][$key])){

                $valor = $_POST['valor'][$key];
                $a = ',';
                $b = '.';
                $valor = strtr($valor, $a, $b);
    
                mysqli_query($conn,"UPDATE locadora_valores SET 
                                           de = '".$_POST['de'][$key]."',
                                           ate = '".$_POST['ate'][$key]."',
                                           valor = '$valor' 
                                    WHERE id = '$key'");
            }            
        }      

    }

    //################################################################################################
    // Controller para orquestrar os detalhes dos Veículos (Ativos Locados)
if(isset($_GET['veiculos-locadora'])){

    $id_locadora_alvo = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if(!$id_locadora_alvo){
        echo json_encode(['erro' => 'Identificador da locadora inválido.']);
        exit;
    }

    $dados_dominio = [
        'ativos_locados' => [],
        'total_faturamento' => 0,
        'total_faturamento_formatado' => '0,00'
    ];
    
    $faturamento_total_calculado = 0;

    // Clean Architecture: Prepared Statement para proteger as Entidades Veículo e Locadora
    $sql_veiculos = "SELECT v.id AS id_veiculo, v.placa, v.modelo, l.nome AS nome_locadora, l.numero_contrato, l.id AS id_locadora 
                     FROM veiculos v 
                     INNER JOIN locadoras l ON l.id = v.locadora 
                     WHERE v.locadora = ?";
                     
    $stmt_veiculos = mysqli_prepare($conn, $sql_veiculos);
    mysqli_stmt_bind_param($stmt_veiculos, "i", $id_locadora_alvo);
    mysqli_stmt_execute($stmt_veiculos);
    $resultado_veiculos = mysqli_stmt_get_result($stmt_veiculos);

    // Otimização de Performance (Big O): Busca a tabela de preços apenas UMA vez para a memória, fora do loop de veículos
    $stmt_precos = mysqli_prepare($conn, "SELECT de, ate, valor FROM locadora_valores WHERE id_locadora = ?");
    mysqli_stmt_bind_param($stmt_precos, "i", $id_locadora_alvo);
    mysqli_stmt_execute($stmt_precos);
    $resultado_precos = mysqli_stmt_get_result($stmt_precos);
    
    $tabela_precificacao = [];
    while($faixa_preco = mysqli_fetch_assoc($resultado_precos)){
        $tabela_precificacao[] = $faixa_preco;
    }
    mysqli_stmt_close($stmt_precos);

    // Iteração principal dos ativos da locadora
    while($veiculo = mysqli_fetch_assoc($resultado_veiculos)){
        
        $ativo = [
            'placa' => $veiculo['placa'],
            'modelo' => $veiculo['modelo'],
            'nome_locadora' => $veiculo['nome_locadora'],
            'numero_contrato' => $veiculo['numero_contrato'],
            'data_entrada_formatada' => null,
            'data_saida_formatada' => null,
            'dias_faturados' => null,
            'custo_formatado' => null
        ];

        // Busca registro de Entrada do Veículo (Mais recente)
        $stmt_in = mysqli_prepare($conn, "SELECT id, created, data, hora FROM locacao_entrada_veiculos WHERE id_veiculo = ? ORDER BY id DESC LIMIT 1");
        mysqli_stmt_bind_param($stmt_in, "i", $veiculo['id_veiculo']);
        mysqli_stmt_execute($stmt_in);
        $resultado_in = mysqli_stmt_get_result($stmt_in);

        if($registro_entrada = mysqli_fetch_assoc($resultado_in)){
            
            $data_hora_entrada = ($registro_entrada['data'] == '0000-00-00' || $registro_entrada['hora'] == '00:00:00') 
                                 ? $registro_entrada['created'] 
                                 : $registro_entrada['data'] . ' ' . $registro_entrada['hora'];
            
            $ativo['data_entrada_formatada'] = date('d/m/Y', strtotime($data_hora_entrada));

            // Busca registro de Saída do Veículo vinculado a esta entrada
            $stmt_out = mysqli_prepare($conn, "SELECT created, data, hora FROM locacao_saida_veiculos WHERE id_locacao_entrada = ? ORDER BY id DESC LIMIT 1");
            mysqli_stmt_bind_param($stmt_out, "i", $registro_entrada['id']);
            mysqli_stmt_execute($stmt_out);
            $resultado_out = mysqli_stmt_get_result($stmt_out);

            if($registro_saida = mysqli_fetch_assoc($resultado_out)){
                
                $data_hora_saida = ($registro_saida['data'] == '0000-00-00' || $registro_saida['hora'] == '00:00:00') 
                                   ? $registro_saida['created'] 
                                   : $registro_saida['data'] . ' ' . $registro_saida['hora'];
                
                $ativo['data_saida_formatada'] = date('d/m/Y', strtotime($data_hora_saida));

                // Cálculos de Domínio: Regras de faturamento e diárias
                $timestamp_in  = strtotime($data_hora_entrada);
                $timestamp_out = strtotime($data_hora_saida);
                
                $dias_diferenca = abs($timestamp_out - $timestamp_in) / 86400;
                $qnt_dias = ceil($dias_diferenca);
                
                if($qnt_dias == 0) $qnt_dias = 1;
                if($qnt_dias > 30) $qnt_dias = 30;

                $ativo['dias_faturados'] = $qnt_dias;

                // Localiza o custo na tabela de preços carregada em memória
                $valor_diaria_aplicado = 0;
                foreach ($tabela_precificacao as $faixa) {
                    if ($qnt_dias >= $faixa['de'] && $qnt_dias <= $faixa['ate']) {
                        $valor_diaria_aplicado = $faixa['valor'];
                        break;
                    }
                }

                $custo_ativo = $qnt_dias * $valor_diaria_aplicado;
                $ativo['custo_formatado'] = number_format($custo_ativo, 2, ',', '.');
                $faturamento_total_calculado += $custo_ativo;
            }
            mysqli_stmt_close($stmt_out);
        }
        mysqli_stmt_close($stmt_in);
        
        $dados_dominio['ativos_locados'][] = $ativo;
    }
    mysqli_stmt_close($stmt_veiculos);

    $dados_dominio['total_faturamento'] = $faturamento_total_calculado;
    $dados_dominio['total_faturamento_formatado'] = number_format($faturamento_total_calculado, 2, ',', '.');

    header('Content-Type: application/json');
    echo json_encode($dados_dominio);
    exit;
}

//##########################################################################################
    if(isset($_GET['modal-views-general'])){

        $query = empty($_GET['data1']) && empty($_GET['data2']) ? 'GROUP BY v.locadora ORDER BY v.locadora' : 'WHERE lev.data BETWEEN "'.$_GET['data1'].'" AND  "'.$_GET['data2'].'" GROUP BY v.locadora ORDER BY v.locadora';
        $seek = empty($_GET['data1']) && empty($_GET['data2']) ? '' : 'AND lev.data BETWEEN "'.$_GET['data1'].'" AND  "'.$_GET['data2'].'"';

        $sql = mysqli_query($conn,"SELECT v.locadora 
                                    FROM  locacao_entrada_veiculos lev
                                            INNER JOIN locacao_saida_veiculos lsv ON lsv.id_locacao_entrada = lev.id
                                            INNER JOIN veiculos v ON v.id = lev.id_veiculo
                                    $query");
                $dados = '';
                $total_sum = 0;
            while($row = mysqli_fetch_assoc($sql)){        

                foreach (individualLocompany($conn,$row['locadora'],$seek)['request'] as $key => $value) {
                    $dados .= $value;            
                }
                $dados .= '<tr class="bg-info">
                             <td colspan="5"><strong>TOTAL</strong></td>
                             <td><strong>'.number_format(individualLocompany($conn,$row['locadora'],$seek)['total_value'],2,',','.').'</strong></td>
                           </tr>';
                $total_sum += individualLocompany($conn,$row['locadora'],$seek)['total_value'];
            }

            $dados .= '<tr class="bg-success">
                         <td colspan="5"><strong>TOTAL FECHAMENTO</strong></td>
                         <td><strong>'.number_format($total_sum,2,',','.').'</strong></td>
                       </tr>';                  
    }
/* <td>'.number_format($calculate['value'],2,',','.').'</td> */
    function individualLocompany($conn,$locadora,$seek){
        $sql = mysqli_query($conn,"SELECT lev.id_veiculo,lev.data in_data,lev.hora in_hora,lev.created data_in,
                                          lsv.data out_data,lsv.hora out_hora,lsv.created data_out,
                                          v.placa,v.locadora,v.modelo,l.nome 
                                   FROM  locacao_entrada_veiculos lev
                                          INNER JOIN locacao_saida_veiculos lsv ON lsv.id_locacao_entrada = lev.id
                                          INNER JOIN veiculos v ON v.id = lev.id_veiculo
                                          INNER JOIN locadoras l ON l.id = v.locadora
                                   WHERE v.locadora = '$locadora' $seek");
            $total_value = 0;
        while($row = mysqli_fetch_assoc($sql)){

                    if($row['in_data'] == '0000-00-00' OR $row['in_hora'] == '00:00:00'){
                        $data_in = $row['data_in'];
                    }else{
                        $data_hora1 = $row['in_data'].' '.$row['in_hora'];
                        $data_in = date($data_hora1);
                    }

                    if($row['out_data'] == '0000-00-00' OR $row['out_hora'] == '00:00:00'){
                        $data_out = $row['data_out'];
                    }else{
                        $data_hora2 = $row['out_data'].' '.$row['out_hora'];
                        $data_out = date($data_hora2);
                    }


            $calculate = calculateValueDaly($conn,$row['locadora'],$data_in,$data_out);
            $inDateTime = $data_in;
            $outDateTime = $data_out;
            $response[] = '<tr>
                             <td>'.$row['nome'].'</td>
                             <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                             <td>'.date('d/m/Y H:i',strtotime($inDateTime)).'</td>
                             <td>'.date('d/m/Y H:i',strtotime($outDateTime)).'</td>
                             <td>'.$calculate['days'].'</td>
                             <td>'.number_format($calculate['value'],2,',','.').'</td>
                          </tr>';
            $total_value += $calculate['value'];
        }
        return ['request'=>$response,'total_value'=>$total_value];
    }

    function calculateValueDaly($conn,$locadora,$inDate,$outDate){
        $inDateTime = $inDate;
        $outDateTime = $outDate;

        $inDate = strtotime($inDateTime);
        $outDate = strtotime($outDateTime);
                            
                    $dataFinal = ($outDate - $inDate)/86400;
                    if($dataFinal < 0) $dataFinal *= -1;
                       $qnt_dias = $dataFinal;
                    if($qnt_dias == 0) $qnt_dias = 1;
                       $qnt_dias = ceil($qnt_dias);
                    if($qnt_dias > 30) $qnt_dias = 30;

        $sql = mysqli_query($conn,"SELECT * FROM locadora_valores
                                   WHERE id_locadora = '$locadora'");
                    while($row = mysqli_fetch_array($sql)){
                        for ($i=$row['de']; $i <= $row['ate']; $i++) { 
                            $valorArray[] = ['qtn'=>$i,'valor'=>$row['valor']];
                        }
                    }
        $valor = array_filter($valorArray,function($item) use($qnt_dias){
                               return $item['qtn'] == $qnt_dias;
                              }); 
                    foreach ($valor as $value) {
                             $valor = $value['qtn']*$value['valor'];
                       }
            return ['days'=>$qnt_dias,'value'=>$valor];         
    }

    echo json_encode($dados);
?>