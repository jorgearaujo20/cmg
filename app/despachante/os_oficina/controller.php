<?php
    session_start(); 
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php';
    include_once __DIR__.'/../../../lib/lib_upload_file.php'; 
    include_once __DIR__.'/../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');

if(isset($_GET['lista-sinistro'])) {

    $dados['lista'] = '';

    // 1. Segurança: Prevenção contra SQL Injection
    $termoPesquisa = isset($_GET['pesquisa']) ? mysqli_real_escape_string($conn, trim($_GET['pesquisa'])) : '';

    // 2. Construção da Query (Separando Filtro de Ordenação e Limite)
    $filtroWhere = "";
    if (!empty($termoPesquisa)) {
        $filtroWhere = " WHERE (v.placa LIKE '%{$termoPesquisa}%' OR v.modelo LIKE '%{$termoPesquisa}%') ";
    }

    // Bug corrigido: A ordenação agora acontece SEMPRE, tendo pesquisa ou não.
    // System Design: Adicionado LIMIT 50 para não sobrecarregar a memória do servidor e o navegador.
    $queryOtimizada = "
        SELECT 
            s.id, 
            v.placa, 
            v.modelo, 
            e.nome AS efetivo, 
            pg.sigla, 
            s.created, 
            s.situacao, 
            s.acidente 
        FROM sinistros s 
        INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
        INNER JOIN veiculos v ON v.id = km.id_veiculo
        LEFT JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
        LEFT JOIN efetivos e ON e.id = mm.id_efetivo
        LEFT JOIN posto_grads pg ON pg.id = e.id_posto_grad
        {$filtroWhere}
        ORDER BY s.id DESC
        LIMIT 50
    ";

    $sql = mysqli_query($conn, $queryOtimizada);

    // 3. Tratamento de Erros e Retornos
    if (!$sql) {
        $dados['lista'] .= '<tr>
                                <td colspan="5" class="text-center text-danger">Erro ao carregar os dados. Tente novamente.</td>
                            </tr>';
    } elseif (mysqli_num_rows($sql) <= 0) {
        $dados['lista'] .= '<tr>
                                <td colspan="5" class="text-center text-secondary">Nenhum sinistro encontrado.</td>
                            </tr>';
    } else {

        // 4. Clean Code: Separação clara de regras de negócio (UI/Visualização)
        while($row = mysqli_fetch_assoc($sql)) {
            
            // Regra de Negócio: Definição de Status
            $isAguardando = ($row['situacao'] == 0);
            
            if ($isAguardando) {
                $statusHtml = '<span class="text-warning font-weight-bold">Aguardando...</span>';
                $btnAcao    = '<a href="#" class="btn btn-sm btn-success btn-criar-os" data-id="' . $row['id'] . '"><i class="fas fa-plus"></i> Criar O.S</a>';
            } else {
                $statusHtml = '<span class="text-success font-weight-bold">Encaminhada</span>';
                $btnAcao    = '<a href="#" class="btn btn-sm btn-info btn-visualizar-os" data-id="' . $row['id'] . '"><i class="fas fa-eye"></i> Visualizar</a>';
            }

            // Regra Visual: Destaque de linha para acidentes
            $classeLinha = ($row['acidente'] == 1) ? 'text-warning' : ''; // 'table-warning' é padrão do Bootstrap, melhor que só pintar o texto

            // Formatação de Dados (Proteção XSS e fallback)
            $veiculo   = htmlspecialchars($row['placa'] . ' - ' . $row['modelo']);
            $motorista = !empty($row['efetivo']) ? htmlspecialchars($row['sigla'] . ' - ' . $row['efetivo']) : 'Motorista não identificado';
            $dataCriacao = date('d/m/Y', strtotime($row['created']));

            // Renderização do HTML limpo
            $dados['lista'] .= "<tr class='{$classeLinha}'>
                                  <td>{$veiculo}</td>
                                  <td>{$motorista}</td>
                                  <td class='text-center'>{$dataCriacao}</td>
                                  <td class='text-center'>{$statusHtml}</td>
                                  <td class='text-center'>{$btnAcao}</td>
                               </tr>";
        }
    }
}
    
    //#############################################################################
    if(isset($_GET['visualizar-os'])){

        $id_sinistro = $_GET['id'];
        $anexos = [];

        $sql = mysqli_query($conn,"SELECT s.anexo_doc,km.id id_km 
                                   FROM sinistros s
                                          INNER JOIN km_veiculos km 
                                                ON km.id = s.id_km_veiculo
                                   WHERE s.id = '$id_sinistro'");
        $row = mysqli_fetch_assoc($sql);
        if(!empty($row['anexo_doc'])){
            $anexo_ocorrencia = explode(',',$row['anexo_doc']);

            $tipo = ['CNH','OCORRÊNCIA','FICHA'];
            $cont = 0;

            foreach ($anexo_ocorrencia as $value) {
                $anexos[] = '<a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$value.'" target="_blank">ANEXO '.$tipo[$cont].'</a><br>';
                $cont++;
            }
         }

        $dados = $anexos;
    }

    //##############################################################################
    if(isset($_GET['criar-os-sinistro'])){

        $id_sinistro = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT numero_os FROM ordem_servico_sinistros
                                   ORDER BY id DESC");
            if(mysqli_num_rows($sql) <= 0){
                $dados['numero_os'] = 1;
            }else{
                $row = mysqli_fetch_assoc($sql);
                $dados['numero_os'] = $row['numero_os'] + 1;
            }

        $sql = mysqli_query($conn,"SELECT s.id,v.placa,v.modelo,e.nome efetivo,pg.sigla,s.created, 
                                          s.anexo_doc,km.id id_km
                                   FROM sinistros s   
                                        INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
                                        INNER JOIN veiculos v ON v.id = km.id_veiculo
                                        INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                        INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE s.id = '$id_sinistro'");         
         $row = mysqli_fetch_assoc($sql);

         $nome = explode(' ',$row['efetivo']);
         $nome = $nome[0];

         if(!empty($row['anexo_doc'])){
            $anexo_ocorrencia = explode(',',$row['anexo_doc']);
            $anexo = '<a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$anexo_ocorrencia[0].'" target="_blank">Anexo CNH</a><br>';
            $anexo .= '<a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$anexo_ocorrencia[1].'" target="_blank">Anexo Ocorrência</a><br>';
            $anexo .= '<a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$anexo_ocorrencia[2].'" target="_blank">Anexo Ficha</a>';
         }else{
            $anexo = '<a href="#"><span class="text-danger">Sem Imagem da Ocorrência</span></a>';
         }

         $dados['dados_os'] = '<tr>
                                  <td class="text-center">'.$row['placa'].'</td>
                                  <td class="text-center">'.$row['modelo'].'</td>
                                  <td class="text-center">'.$row['sigla'].'</td>
                                  <td class="text-center">'.$row['efetivo'].'</td>
                                  <td class="text-center">'.$anexo.'</td>
                                  <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                               </tr>';

        $sql = mysqli_query($conn,"SELECT e.nome,pg.sigla FROM efetivos e
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE e.id = '$id_usuario_sistema'");
        $row = mysqli_fetch_assoc($sql);
        $dados['chefe_op'] = '<tr>
                                 <td class="text-center">'.$row['sigla'].'</td>
                                 <td class="text-center">'.$row['nome'].'</td>
                                 <td class="text-center">'.date('d/m/Y').'</td>
                              </tr>';
    }

    //###################################### form-cad-os-sinistro ########################################
    if(isset($_POST['form-cad-os-sinistro'])){

        $id_sinistro = $_POST['id_sinistro'];
        $numero_os = $_POST['numero_os'];
        $acidente = $_POST['acidente'];

        //$dados = [$id_sinistro,$numero_os,$acidente];

        mysqli_query($conn,"INSERT INTO ordem_servico_sinistros (numero_os,id_sinistro,id_usuario_sistema) 
                            VALUES ('$numero_os','$id_sinistro','$id_usuario_sistema')");

        mysqli_query($conn,"UPDATE sinistros SET
                                   acidente = '$acidente', 
                                   situacao = 1 
                            WHERE id = '$id_sinistro'");

    }
    //##################################################### FIM O.S SINISTRO ########################################


        



    //########################################################################################################
    //#################################### O.S AVARIAS #######################################################

    if(isset($_GET['lista-avaria'])) {
    
    $dados['lista'] = '';

    // 1. Segurança (System Design): Proteção contra SQL Injection
    // Evita que usuários mal-intencionados quebrem o banco pela barra de pesquisa
    $termoPesquisa = isset($_GET['pesquisa']) ? mysqli_real_escape_string($conn, $_GET['pesquisa']) : '';
    
    // 2. Construção dinâmica da Query baseada na pesquisa
    $filtroPesquisa = '';
    $limite = '';

    if (!empty($termoPesquisa)) {
        $filtroPesquisa = " AND (v.placa LIKE '%{$termoPesquisa}%' OR v.modelo LIKE '%{$termoPesquisa}%')";
    } else {
        // Se não tiver pesquisa, limita a 20 para não sobrecarregar a tela
        $limite = " LIMIT 20";
    }

    // 3. Performance: Query Unificada (Eliminando a consulta dentro do while)
    $queryOtimizada = "
        SELECT 
            av.id, 
            av.created, 
            v.placa, 
            v.modelo, 
            e.nome AS efetivo, 
            pg.sigla
        FROM avaria_veiculos av
        INNER JOIN km_veiculos km ON km.id = av.id_km_veiculo
        INNER JOIN veiculos v ON v.id = km.id_veiculo
        LEFT JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
        LEFT JOIN efetivos e ON e.id = mm.id_efetivo
        LEFT JOIN posto_grads pg ON pg.id = e.id_posto_grad
        WHERE av.id IN (
            SELECT MAX(id)
            FROM avaria_veiculos 
            WHERE situacao = 0 
              AND YEAR(created) = YEAR(CURDATE()) 
              AND descricao IS NOT NULL 
              AND TRIM(descricao) != ''
            GROUP BY id_km_veiculo
        )
        {$filtroPesquisa}
        ORDER BY av.created DESC
        {$limite}
    ";

    $sql = mysqli_query($conn, $queryOtimizada);

    // 4. Validação de erros no banco
    if (!$sql) {
        $dados['lista'] .= '<tr>
                                <td colspan="4" class="text-center text-danger">Erro ao consultar o banco de dados.</td>
                            </tr>';
    } 
    // 5. Verifica se retornou resultados
    elseif (mysqli_num_rows($sql) <= 0) {
        $dados['lista'] .= '<tr>
                                <td colspan="4" class="text-center text-danger">Veículo não consta AVARIA pendente</td>
                            </tr>';
    } 
    // 6. Montagem da View (Design Pattern: View Model simplificado)
    else {
        while($row = mysqli_fetch_assoc($sql)) {
            
            // Tratamento de dados para evitar erros visuais caso o veículo não tenha motorista no momento
            $nomeEfetivo = !empty($row['efetivo']) ? $row['sigla'] . ' - ' . $row['efetivo'] : 'Sem motorista vinculado';
            $placaModelo = $row['placa'] . ' - ' . $row['modelo'];
            $dataCriacao = date('d/m/Y', strtotime($row['created']));
            
            $dados['lista'] .= '<tr>
                                  <td>' . htmlspecialchars($placaModelo) . '</td>
                                  <td>' . htmlspecialchars($nomeEfetivo) . '</td>
                                  <td>' . $dataCriacao . '</td>
                                  <td>
                                    <a href="#" class="btn btn-sm btn-success btn-criar-os-avaria" data-id="' . $row['id'] . '">Criar O.S</a>
                                  </td>
                               </tr>';
        }
    }
}

    //##############################################################################
    if(isset($_GET['criar-os-avaria'])){

        $id_avaria = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT numero_os FROM ordem_servico_avarias
                                   ORDER BY id DESC");
            if(mysqli_num_rows($sql) <= 0){
                $dados['numero_os'] = 1;
            }else{
                $row = mysqli_fetch_assoc($sql);
                $dados['numero_os'] = $row['numero_os'] + 1;
            }

        $sql = mysqli_query($conn,"SELECT av.id,v.placa,v.modelo,e.nome efetivo,pg.sigla,av.created, 
                                          av.descricao,km.id id_km
                                   FROM avaria_veiculos av   
                                        INNER JOIN km_veiculos km ON km.id = av.id_km_veiculo
                                        INNER JOIN veiculos v ON v.id = km.id_veiculo
                                        INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                        INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE av.id = '$id_avaria'");         
         $row = mysqli_fetch_assoc($sql);

         $nome = explode(' ',$row['efetivo']);
         $nome = $nome[0];         

         $dados['dados_os'] = '<tr>
                                  <td class="text-center">'.$row['placa'].'</td>
                                  <td class="text-center">'.$row['modelo'].'</td>
                                  <td class="text-center">'.$row['sigla'].'</td>
                                  <td class="text-center">'.$nome.'</td>
                                  <td class="text-center">'.$row['descricao'].'</td>
                                  <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                               </tr>';

        $sql = mysqli_query($conn,"SELECT e.nome,pg.sigla FROM efetivos e
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE e.id = '$id_usuario_sistema'");
        $row = mysqli_fetch_assoc($sql);
        $dados['chefe_op'] = '<tr>
                                 <td class="text-center">'.$row['sigla'].'</td>
                                 <td class="text-center">'.$row['nome'].'</td>
                                 <td class="text-center">'.date('d/m/Y').'</td>
                              </tr>';
    }

     //###################################### form-cad-os-avaria ########################################
     if(isset($_POST['form-cad-os-avaria'])){

        $id_avaria = $_POST['id_avaria'];
        $numero_os = $_POST['numero_os'];
        $observacao = $_POST['observacao'];

        mysqli_query($conn,"INSERT INTO ordem_servico_avarias (numero_os,id_avaria,id_usuario_sistema,observacao) 
                            VALUES ('$numero_os','$id_avaria','$id_usuario_sistema','$observacao')");

        mysqli_query($conn,"UPDATE avaria_veiculos SET situacao = 1 WHERE id = '$id_avaria'");

    }


    //########################################### FIM O.S AVARIAS ############################################












    
    //########################################################################################################
    //#################################### O.S REVISÃO #######################################################

    if(isset($_GET['lista-veiculos-revisao'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY id DESC' : 'WHERE (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%")';

        $sql = mysqli_query($conn,"SELECT lvr.id,v.placa,v.modelo,lvr.situacao,lvr.created 
                                   FROM lista_veiculo_revisoes lvr
                                          INNER JOIN km_veiculos km ON km.id = lvr.id_km
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                   $query");
            $dados['lista'] = '';
        if(mysqli_num_rows($sql) <= 0){
            $dados['lista'] .= '<tr>
                                    <td colspan="4" class="text-center text-danger">LISTA DE VEÍCULO VAZIA</td>
                                </tr>';
        }else{
            while($row = mysqli_fetch_assoc($sql)){
                if($row['situacao'] == 0){
                    $situacao = '<span class="text-warning">Em Revisão</span>';
                    $disabled = '';
                }else{
                    $situacao = '<span class="text-success">Realizado</span>';
                    $disabled = 'disabled';
                }
                $dados['lista'] .= '<tr>
                                      <td class="text-left">'.$row['placa'].' '.$row['modelo'].'</td>
                                      <td class="text-center">'.$situacao.'</td>
                                      <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                      <td class="text-center">
                                          <button class="btn btn-danger btn-sm btn-delete-veiculo-lista" data-id='.$row['id'].' '.$disabled.'>
                                            Excluir
                                          </button>
                                      </td>
                                    </tr>';
            }
        }

    }

    //####################################### Botão que chama a modal para criare a lista de veiculos #################
    if(isset($_GET['criar-lista-os-revisao'])){

        $sql = mysqli_query($conn,"SELECT numero_os FROM ordem_servico_revisoes
                                   ORDER BY id DESC");
            if(mysqli_num_rows($sql) <= 0){
                $dados['numero_os'] = 1;
            }else{
                $row = mysqli_fetch_assoc($sql);
                $dados['numero_os'] = $row['numero_os'] + 1;
            }
    }

    //########################################################################################################################
    if(isset($_GET['listar-veiculos-os-oficina-revisao'])){
        $pesquisa = $_GET['pesquisa'];

        $query = empty($pesquisa) ? 'LIMIT 10' : 'WHERE (placa LIKE "%'.$pesquisa.'%" OR modelo LIKE "%'.$pesquisa.'%")';
    
        $sql = mysqli_query($conn,"SELECT id,placa,modelo,id_status FROM veiculos
                                   $query");
            $dados = '';
        while($row = mysqli_fetch_assoc($sql)){

            $sql0 = mysqli_query($conn,"SELECT id,km_chegada,updated FROM km_veiculos
                                        WHERE id_veiculo = '".$row['id']."'
                                        ORDER BY id DESC");
            $row0 = mysqli_fetch_assoc($sql0);

            if(empty($row0['km_chegada'])){
                $link = '<a href="#" class="text-danger">
                            '.$row['placa'].' - '.$row['modelo'].' Pagamento Aberta
                          </a>';
            }elseif($row['id_status'] == 2){
                $link = '<a href="#" class="text-danger">
                            '.$row['placa'].' - '.$row['modelo'].' Veículo INATIVO
                          </a>';
            }else{
                $sql1 = mysqli_query($conn,"SELECT * FROM lista_veiculo_revisoes
                                            WHERE id_km = '".$row0['id']."' AND
                                            situacao = 0");
                if(mysqli_num_rows($sql1) <= 0){
                    $link = '<a href="#" class="link-escolha-veiculo-lista-revisao" data-id="'.$row0['id'].'">
                    '.$row['placa'].' - '.$row['modelo'].' Entregue: '.date('d/m/Y',strtotime($row0['updated'])).'
                  </a>';
                }else{
                    $link = '<a href="#" class="text-danger">
                                '.$row['placa'].' - '.$row['modelo'].' Revisão Pendente
                            </a>';
                } 
            }
                
            $dados .= '<li class="list-group-item" style="font-size:10px;">
                          '.$link.'
                       </li>';
        }
    }

    //#############################################################################################################################
    if(isset($_POST['form-cad-lista-revisao'])){
                                
        $id_km = $_POST['id_km'];
        $observacao = $_POST['observacao'];

        foreach ($_POST['situacao'] as $id_km => $tipo) {

            //(id_km,tipo,id_usuario,observacao)
            mysqli_query($conn,"INSERT INTO lista_veiculo_revisoes (id_km,tipo,id_usuario,observacao) 
                                VALUES ('$id_km','$tipo','$id_usuario_sistema','$observacao')");
        }

    }

    //#######################################################################################################
    if(isset($_GET['buscar-dados-veiculo-revisao'])){
        
        $id_km = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,km.id id_km,km.updated 
                                   FROM km_veiculos km 
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                   WHERE km.id = '$id_km'");
        $row = mysqli_fetch_assoc($sql);        
        $row['updated'] = date('d/m/Y',strtotime($row['updated']));
        $dados = $row;
    }

    //###########################################################################################################
    if(isset($_GET['delete-veiculo-lista-revisao'])){

        $id_lista_veiculo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM lista_veiculo_revisoes WHERE id = '$id_lista_veiculo'");

    }


    //########################################### FIM O.S REVISÃO ############################################


  echo json_encode($dados);

?>