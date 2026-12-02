<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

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
    if(isset($_GET['visualizar-dados'])){

        $id = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM locadoras WHERE id = '$id'");

        $row = mysqli_fetch_assoc($sql);

        $dados = '<ul class="list-unstyled">
                    <li><strong><span class="text-danger">Nome:</span></strong> '.$row['nome'].'</li>
                    <li><strong><span class="text-danger">Número Contrato:</span></strong> '.$row['numero_contrato'].'</li>
                    </ul>';
        $sql1 = mysqli_query($conn,"SELECT * FROM locadora_valores
                                    WHERE id_locadora = '".$row['id']."'
                                    ORDER BY id DESC");
        while($row1 = mysqli_fetch_assoc($sql1)){
           $dados .= '<table class="table">
                        <tr>
                            <td><strong><span class="text-danger">De:</span></strong> '.$row1['de'].'</td>
                            <td><strong><span class="text-danger">Até:</span></strong> '.$row1['ate'].'</td>
                            <td><strong><span class="text-danger">Valor:</span></strong> '.$row1['valor'].'</td>
                        </tr>
                      </table>'; 
        }
        $dados .= '
                  <div class="d-flex flex-row">
                      <a href="#" class="btn btn-editar" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Alterar Locadora."><i class="fas fa-pencil-alt text-warning"></i></a>
                      <a href="#" class="btn btn-deletar" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Excluir Locadora."><i class="fas fa-trash text-danger"></i></a>  
                  </div>';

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
    if(isset($_GET['veiculos-locadora'])){

        $id_locadora = $_GET['id'];
        $dados['details'] = '';
        $total = 0;

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,l.nome,l.numero_contrato,
                                          v.id,l.id locadora
                                   FROM veiculos v
                                         INNER JOIN locadoras l ON l.id = v.locadora
                                   WHERE v.locadora = '$id_locadora'");
        if(mysqli_num_rows($sql) <= 0){
            $dados['details'] = '<h2>SEM VEÍCULO</h2>';
        }else{
            while($row = mysqli_fetch_assoc($sql)){

            $dados['details'] .= '<tr>
                                    <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                    <td>'.$row['nome'].'</td>
                                    <td>'.$row['numero_contrato'].'</td>';

        $sql1 = mysqli_query($conn,"SELECT id,created,data,hora FROM locacao_entrada_veiculos
                                    WHERE id_veiculo = '".$row['id']."'");
        if(mysqli_num_rows($sql1) <= 0){
                $dados['details'] .= '<td></td>';
                $dados['details'] .= '<td></td>';
                $dados['details'] .= '<td></td>';
                $dados['details'] .= '<td></td>';
        }else{
            $row1 = mysqli_fetch_assoc($sql1);

                   if($row1['data'] == '0000-00-00' OR $row1['hora'] == '00:00:00'){
                        $data_in = $row1['created'];
                    }else{
                        $data_hora1 = $row1['data'].' '.$row1['hora'];
                        $data_in = date($data_hora1);
                    }

            $sql2 = mysqli_query($conn,"SELECT created,data,hora FROM locacao_saida_veiculos
                                        WHERE id_locacao_entrada  = '".$row1['id']."'");
             if(mysqli_num_rows($sql2) <= 0){
                $dados['details'] .= '<td>'.date('d/m/Y',strtotime($row1['data'])).'</td>'; 
                $dados['details'] .= '<td></td>';
                $dados['details'] .= '<td></td>';
                $dados['details'] .= '<td></td>';                       
             }else{
                $row2 = mysqli_fetch_assoc($sql2);

                    if($row2['data'] == '0000-00-00' OR $row2['hora'] == '00:00:00'){
                        $data_out = $row2['created'];
                    }else{
                        $data_hora2 = $row2['data'].' '.$row2['hora'];
                        $data_out = date($data_hora2);
                    }

                        $data1 = strtotime($data_in);
                        $data2 = strtotime($data_out);
                    
                    $dataFinal = ($data2 - $data1)/86400;

                    if($dataFinal < 0) $dataFinal *= -1;

                         $qnt_dias = $dataFinal;

                    if($qnt_dias == 0) $qnt_dias = 1;

                         $qnt_dias = ceil($qnt_dias);

                    if($qnt_dias > 30) $qnt_dias = 30;

                    $sql3 = mysqli_query($conn,"SELECT * FROM locadora_valores
                                                WHERE id_locadora = '".$row['locadora']."'");
                    while($row3 = mysqli_fetch_array($sql3)){
                        for ($i=$row3['de']; $i <= $row3['ate']; $i++) { 
                            $valorArray[] = ['qtn'=>$i,'valor'=>$row3['valor']];
                        }
                    }

                    $valor = array_filter($valorArray,function($item) use($qnt_dias){
                        return $item['qtn'] == $qnt_dias;
                    }); 

                    foreach ($valor as $key => $value) {
                        $valor = $value['qtn']*$value['valor'];
                    }

                    $dados['details'] .= '<td>'.date('d/m/Y',strtotime($row1['data'])).'</td>
                                          <td>'.date('d/m/Y',strtotime($row2['data'])).'</td>
                                          <td>'.$qnt_dias.'</td>
                                          <td>'.number_format($valor,2,',','.').'</td>';

                    $total += $valor;
                }
             }

             $dados['details'] .= '</tr>'; 
            }

            $dados['details'] .= '<tr>                                     
                                     <th colspan="6"><h3>Total</h3></th>
                                     <td><h5>'.number_format($total,2,',','.').'</h5></td>
                                  <tr>';
        }                   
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