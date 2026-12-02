<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';    

    $id_veiculo = $_GET['id'];
    $impressao = $_GET['print'];

    $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,s.nome status,
                                          l.nome tipo_patrimonio
                               FROM veiculos v
                                      INNER JOIN categorias c ON c.id = v.id_categoria
                                      INNER JOIN pertences p ON p.id = v.id_pertence
                                      INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                      INNER JOIN status s ON s.id = v.id_status
                               WHERE v.id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    $id_tipo_patrimonio = $row['id_tipo_patrimonio'];
    $locadora = $row['locadora'];

    //###################################################################################################
        function veiculoSubstituto($conn,$id_locacao_entrada){
            $sql = mysqli_query($conn,"SELECT lvs.id,lvs.data,lvs.hora,
                                              v.placa,v.modelo 
                                       FROM locacao_veiculo_substitutos lvs
                                               INNER JOIN veiculos v ON v.id = lvs.id_veiculo
                                       WHERE lvs.id_locacao = '$id_locacao_entrada'");
                    if(mysqli_num_rows($sql) <= 0){
                        $dados = '';
                    }else{
                        $row = mysqli_fetch_assoc($sql);
                        $dados = '<table style="width:50%">
                                    <thead>
                                        <tr style="background-color:#CCC">
                                        <th colspan="4"><strong style="color:#FF0000">Esse Veículo precisou ser substitutído por:</strong></th>
                                        </tr>
                                    <tr style="background-color:#CCC">
                                        <th colspan="2">Veículo</th>
                                        <th rowspan="2">Data</th>
                                        <th rowspan="2">Hora</th>
                                    </tr>
                                    <tr style="background-color:#CCC">
                                        <th>Placa</th>
                                        <th>Modelo</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>'.$row['placa'].'</td>
                                            <td>'.$row['modelo'].'</td>
                                            <td>'.date('d/m/Y',strtotime($row['data'])).'</td>
                                            <td>'.date('H:i',strtotime($row['hora'])).'</td>
                                        </tr>
                                    </tbody>
                                  </table>';
                    }

            return $dados;
        } 

    $html = '<style>
                * {
                    margin: 0;
                    padding: 0;
                    border: 0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size:11px;
                }

                .container {
                    padding: 20px;
                }

                h4,h3 {
                    text-align: center;
                    padding: 10px;
                }

                table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: auto;
                }
                table th{
                        border: 1px solid #CCC;
                        text-align: center;
                     }
                table td{
                        border: 1px solid #CCC;
                        text-align: center;
                        padding: 2px;
                     }
            </style>';

    $html .= '<div class="container">';
    
    $html .= '<div class="cabecalho">
                    <h4>
                        Casa Militar do Governador<br>
                        Diretoria de Transportes
                    </h4>
                    <h3>
                        DETALHES SITUAÇÃO DO VEÍCULO
                    </h3>
              </div>';

    $html .= '<div>
                 <table>
                    <thead>
                       <tr style="background-color:#CCC">
                          <th colspan="9"><strong style="color:blue">DETALHES VEÍCULO</strong></th>
                       </tr>
                      <tr style="background-color:#CCC">
                         <th colspan="2">Veículo</th>
                         <th rowspan="2">Renavam</th>
                         <th rowspan="2">Situação</th>
                         <th rowspan="2">Categoria</th>
                         <th rowspan="2">Cor</th>
                         <th rowspan="2">Ano</th>
                         <th colspan="2">Patrimônio</th>
                      </tr>
                      <tr style="background-color:#CCC">
                        <th>Placa</th>
                        <th>Modelo</th>
                        <th>Pertence</th>
                        <th>Tipo</th>
                      </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>'.$row['placa'].'</td>
                            <td>'.$row['modelo'].'</td>
                            <td>'.$row['renavam'].'</td>
                            <td>'.$row['status'].'</td>
                            <td>'.$row['categoria'].'</td>
                            <td>'.$row['cor'].'</td>
                            <td>'.$row['ano'].'</td>
                            <td>'.$row['patrimonio'].'</td>
                            <td>'.$row['tipo_patrimonio'].'</td>
                        </tr>
                    </tbody>
                 </table>
              </div>';

    if($impressao == 1){

            $sql = mysqli_query($conn,"SELECT id id_km,km_saida,km_chegada,created,
                                                updated,id_deslocamento
                                        FROM km_veiculos 
                                        WHERE id_veiculo = '$id_veiculo' 
                                        ORDER BY id DESC");

    $html .= '<div style="margin-top:20px;">
                 <table>
                    <thead>
                       <tr style="background-color:#CCC">
                          <th colspan="6"><strong style="color:blue">DETALHES DESLOCAMENTO</strong></th>
                       </tr>
                      <tr style="background-color:#CCC">
                        <th>Deslocamento</th>
                        <th>Motorista</th>
                        <th>Matrícula</th>
                        <th>Km Saída</th>
                        <th>Data</th>
                        <th>Km Chegada</th>
                        <th>Data</th>
                      </tr>
                    </thead>
                    <tbody>';

            while($row = mysqli_fetch_assoc($sql)){

                switch ($row['id_deslocamento']) {
                    case 1:
                        $deslocamento = 'SERVIÇO ORDINÁRIO';
                        $sql0 = mysqli_query($conn,"SELECT d.nome diretoria FROM missao_motoristas mm
                                                        INNER JOIN efetivos e ON e.id = mm.id_efetivo 
                                                        INNER JOIN diretorias d ON d.id = e.id_diretoria
                                                        INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                    WHERE km.id = '".$row['id_km']."'");
                        $row0 = mysqli_fetch_assoc($sql0);
                        $missao = $row0['diretoria'];
                        break;
                    case 2:
                        $sql0 = mysqli_query($conn,"SELECT os.id,os.numero_ordem,os.created,c.nome cidade FROM missao_motoristas mm
                                                           INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                                                           INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                           INNER JOIN cidades c ON c.id = os.id_cidade
                                                    WHERE mm.id_km_veiculo = '".$row['id_km']."' AND 
                                                    lmvo.id_veiculo = '$id_veiculo'");
                        if(mysqli_num_rows($sql0) <= 0){
                            $deslocamento = 'ORDEM DE SERVIÇO';
                            $missao = 'ORDEM DE SERVIÇO';
                        }else{
                            $row0 = mysqli_fetch_assoc($sql0);
                            $deslocamento = 'ORDEM SERVIÇO DT/'.$row0['numero_ordem'].'/'.date('Y',strtotime($row0['created']));
                            $missao = strtoupper($row0['cidade']);
                            $id_os = $row0['id'];
                        }                    
                        break;
                    case 3:
                        $deslocamento = 'OFICINA';
                        $missao = 'MANUNTENÇÃO';
                        break;
                    case 4:
                        $sql0 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                        WHERE id_km_veiculo = '".$row['id_km']."'");
                        $row0 = mysqli_fetch_assoc($sql0);
                        $deslocamento = 'OUTROS';
                        $missao = $row0['observacao'];
                        break;                
                    case 5:
                        $sql0 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                           INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                    WHERE id_km_veiculo = '".$row['id_km']."'");
                        if(mysqli_num_rows($sql0) <= 0){
                            $deslocamento = 'EMPRESTIMO';
                            $missao = 'EMPRESTIMO';
                        }else{
                            $row0 = mysqli_fetch_assoc($sql0);
                            $deslocamento = 'EMPRESTIMO';
                            $missao = $row0['nome'];
                        }                    
                        break;
                    case 6:
                        $deslocamento = 'LOCADORA';
                        $missao = 'MANUNTENÇÃO';
                        break;
                }

                $sql_motorista = mysqli_query($conn,"SELECT e.nome efetivo,pg.sigla,e.code FROM missao_motoristas mm
                                                            INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                                            INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                     WHERE mm.id_km_veiculo = '".$row['id_km']."'");
                $row_motorista = mysqli_fetch_assoc($sql_motorista);

                $km_chegada = $row['km_chegada'] == '' ? 'Não Entregue' : ''.$row['km_chegada'].'';
                $data_chegada = $row['km_chegada'] == '' ? 'Não Entregue' : date('d/m/Y H:i',strtotime($row['updated']));

                $html .= '<tr>
                            <td>'.$deslocamento.'</td>
                            <td>'.$row_motorista['sigla'].' '.$row_motorista['efetivo'].'</td>
                            <td>'.$row_motorista['code'].'</td>
                            <td>'.$row['km_saida'].'</td>
                            <td>'.date('d/m/Y H:i',strtotime($row['created'])).'</td>
                            <td>'.$km_chegada.'</td>
                            <td>'.$data_chegada.'</td>
                        </tr>';
            }
                
            $html .= '</tbody>
                 </table>
              </div>'; 
              
        }

              if($id_tipo_patrimonio == 2){

                    $sql0 = mysqli_query($conn,"SELECT * FROM locadoras
                                                WHERE id = '$locadora'");
                        if(mysqli_num_rows($sql0) <= 0){
                            $nome_locadora = '';
                            $contrato_locadora = '';
                        }else{
                            $row0 = mysqli_fetch_assoc($sql0);
                            $nome_locadora = $row0['nome'];
                            $contrato_locadora = $row0['numero_contrato'];
                        }

            $html .= '<div style="margin-top:20px">
                        <table style="width:50%">
                            <thead>
                            <tr style="background-color:#CCC">
                                <th colspan="2"><strong style="color:blue;">DETALHES PAGAMENTO LOCAÇÃO</strong></th>
                            </tr>
                            <tr style="background-color:#CCC">
                                <th colspan="2">Locadora</th>                                
                            </tr>
                            <tr style="background-color:#CCC">
                                <th scope="col">Nome</th>
                                <th scope="col">Contrato</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>'.$nome_locadora.'</td>
                                <td>'.$contrato_locadora.'</td>
                            </tr>
                         </tbody> 
                    </table>';            

                      $sql1 = mysqli_query($conn,"SELECT id,data,hora FROM locacao_entrada_veiculos
                                                  WHERE id_veiculo = '$id_veiculo'
                                                  ORDER BY id DESC");
                        if(mysqli_num_rows($sql1) > 0){
                            $html .= '<table style="width:50%">
                                            <thead>
                                                <tr style="background-color:#CCC">
                                                    <th>Entrada</th>
                                                    <th>Saída</th>
                                                    <th>Dias</th>
                                                    <th>Valor</th>
                                                </tr>
                                            </thead>
                                        <tbody>';
                            while($row1 = mysqli_fetch_assoc($sql1)){

                                $id_locacao_entrada = $row1['id'];

                                $data_hora1 = $row1['data'].' '.$row1['hora'];
                                $data_in = date($data_hora1);

                               $sql2 = mysqli_query($conn,"SELECT data,hora FROM locacao_saida_veiculos
                                                           WHERE id_locacao_entrada = '".$row1['id']."'");
                                if(mysqli_num_rows($sql2) <= 0){
                                    $html .= '<tr>
                                                <td>'.date('d/m/Y',strtotime($data_in)).'</td>
                                                <td>AGUARDANDO</td>
                                                <td>AGUARDANDO</td>
                                                <td>AGUARDANDO</td>
                                              </tr>';
                                }else{
                                    $row2 = mysqli_fetch_assoc($sql2);
                                    

                                    $data_hora2 = $row2['data'].' '.$row2['hora'];
                                    $data_out = date($data_hora2);

                                    $data1 = strtotime($data_in);
                                    $data2 = strtotime($data_out);
                                    
                                    $dataFinal = ($data2 - $data1)/86400;
                
                                    if($dataFinal < 0) $dataFinal *= -1;
                
                                    $qnt_dias = $dataFinal;

                                    if($qnt_dias == 0) $qnt_dias = 1;

                                    $qnt_dias = ceil($qnt_dias);
                
                                    $sql3 = mysqli_query($conn,"SELECT * FROM locadora_valores
                                                                WHERE id_locadora = '$locadora'");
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

                                    $html .= '<tr>
                                                <td>'.date('d/m/Y H:i',strtotime($data_in)).'</td>
                                                <td>'.date('d/m/Y H:i',strtotime($data_out)).'</td>
                                                <td>'.$qnt_dias.'</td>
                                                <td>'.number_format($valor,2,',','.').'</td>
                                              </tr>';

                                }                                
                            }
                         }

            $html .= '</tbody> 
                    </table>';

            $html .= '<div style="margin-top:30px;">
                        '.veiculoSubstituto($conn,$id_locacao_entrada).'
                      </div>';

            $html .= '</div>';
        }

            

    $html .= '</div>';
    

    use Dompdf\Dompdf;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait'); //portrait,landscape
    $dompdf->render();
    $dompdf->stream('Pdf',["Attachment"=>false]);
?>