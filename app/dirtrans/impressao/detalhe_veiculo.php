<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';    

    $id_veiculo = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,
                                          l.nome tipo_patrimonio
                               FROM veiculos v
                                      INNER JOIN categorias c ON c.id = v.id_categoria
                                      INNER JOIN pertences p ON p.id = v.id_pertence
                                      INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                               WHERE v.id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    $status = $row['id_status'] == 1 ? '<strong style="color:green">ATIVO</strong>' : '<strong style="color:red">INATIVO</strong>';

    $patrimonio = $row['id_pertence'] == 1 ? 'Próprio' : 'Locado';

    $nome_locadora = '';
    $contrato_locadora = '';

    if($row['locadora'] != 0){

        $sql1 = mysqli_query($conn,"SELECT * FROM locadoras
                                    WHERE id = '".$row['locadora']."'");
                if(mysqli_num_rows($sql1) <= 0){
                        $nome_locadora = '';
                        $contrato_locadora = '';
                }else{
                    $row1 = mysqli_fetch_assoc($sql1);
                    $nome_locadora = $row1['nome'];
                    $contrato_locadora = $row1['numero_contrato'];
                }
    }

    $table_situacao_locacao = '';

    if($row['id_tipo_patrimonio'] == 2){

         $sql1 = mysqli_query($conn,"SELECT data FROM locacao_entrada_veiculos
                                        WHERE id_veiculo = '".$row['id']."'");            
            if(mysqli_num_rows($sql1) <= 0){
                $table_situacao_locacao = ''; 
            }else{
                $row1 = mysqli_fetch_assoc($sql1);

                $sql2 = mysqli_query($conn,"SELECT data FROM locacao_saida_veiculos
                                            WHERE id_veiculo = '".$row['id']."'");
                if(mysqli_num_rows($sql2) <= 0){
                    $table_situacao_locacao = '<table>
                                                  <tr>
                                                     <th colspan="4"><strong style="color:blue;">DETALHES LOCAÇÃO EVENTUAL</strong></th>
                                                  </tr>
                                                  <tr>
                                                    <th>Entrada</th>
                                                    <th>Saída</th>
                                                    <th>Quantidade Dias</th>
                                                    <th>Valor Pagamento</th>
                                                  </tr>
                                                  <tr>
                                                    <td>'.date('d/m/Y',strtotime($row1['data'])).'</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                  </tr>
                                               </table>';                        
                }else{
                    $row2 = mysqli_fetch_assoc($sql2);

                    $data1 = strtotime($row1['data']);
                    $data2 = strtotime($row2['data']);
                    
                    $dataFinal = ($data2 - $data1)/86400;

                    if($dataFinal < 0) $dataFinal *= -1;

                    $qnt_dias = $dataFinal;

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
                        $valor = $value['valor'];
                    }

                    $table_situacao_locacao = '<table>
                                                  <tr>
                                                     <th colspan="4"><strong style="color:blue;">DETALHES LOCAÇÃO EVENTUAL</strong></th>
                                                  </tr>
                                                  <tr>
                                                    <th>Entrada</th>
                                                    <th>Saída</th>
                                                    <th>Quantidade Dias</th>
                                                    <th>Valor Pagamento</th>
                                                  </tr>
                                                  <tr>
                                                    <td>'.date('d/m/Y',strtotime($row1['data'])).'</td>
                                                    <td>'.date('d/m/Y',strtotime($row2['data'])).'</td>
                                                    <td>'.$qnt_dias.'</td>
                                                    <td>'.$valor.'</td>
                                                  </tr>
                                               </table>';
                }
           }
       }

    $html = '<style>
                * {
                    margin: 0;
                    padding: 0;
                    border: 0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size:14px;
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
    
    $html .= '<div style="margin-top: 20px;">
                <table>
                    <tr>
                        <th colspan="3" style="color:blue"><strong>VEÍCULO</strong></th>
                        <th colspan="3" style="color:blue"><strong>CARACTERÍTICA</strong></th>
                    </tr>
                    <tr>
                        <th><strong>Modelo</strong></th>
                        <th><strong>Placa</strong></th>
                        <th><strong>Status</strong></th>
                        <th><strong>Categoria</strong></th> 
                        <th><strong>Cor</strong></th>
                        <th><strong>Ano</strong></th>                       
                    </tr>
                    <tr>
                        <td>'.$row['modelo'].'</td>
                        <td>'.$row['placa'].'</td>
                        <td>'.$status.'</td>
                        <td>'.$row['categoria'].'</td>
                        <td>'.$row['cor'].'</td>
                        <td>'.$row['ano'].'</td>
                    </tr>

                    <tr>
                        <th colspan="3" style="color:blue"><strong>PATRIMÔNIO</strong></th>                        
                    </tr>
                    <tr>
                        <th rowspan="2"><strong>Patrimônio</strong></th>
                        <th rowspan="2"><strong>Tipo</strong></th>
                        <th colspan="2"><strong>Locadora</strong></th>                  
                    </tr>
                    <tr>
                        <th>Nome</th>
                        <th>Contrato</th>
                    </tr> 
                    <tr>
                        <td>'.$patrimonio.'</td>
                        <td>'.$row['tipo_patrimonio'].'</td>
                        <td>'.$nome_locadora.'</td>
                        <td>'.$contrato_locadora.'</td>
                    </tr>  
                    
                    <tr>
                        <th><strong>Renavam</strong></th>
                        <th><strong>Número Cartão</strong></th>
                        <th><strong>Litros Combustível</strong></th>                  
                    </tr>
                    <tr>
                        <td>'.$row['renavam'].'</td>
                        <td>'.$row['numero_cartao'].'</td>
                        <td>'.$row['quantidade_litro'].'</td>                  
                    </tr>                    
                </table>

                <div style="margin-top: 20px;">
                    '.$table_situacao_locacao.'
                </div>                
             </div>';

             $html .= '<div style="margin-top:20px;font-size:10px;">
                             <table>
                                <tr>
                                    <th colspan="5"><strong style="color:blue">DETALHES DESLOCAMENTO</strong></th>
                                </tr>
                                <tr>
                                    <th>Deslocamento</th>
                                    <th>Motorista</th>
                                    <th>Km Saída</th>
                                    <th>Data</th>
                                    <th>Km Chegada</th>
                                    <th>Data</th>
                                </tr>';

             $sql = mysqli_query($conn,"SELECT km.km_saida,km.km_chegada,km.created,d.nome deslocamento,
                                               os.numero_ordem,km.id,km.updated
                                        FROM km_veiculos km 
                                                INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                                LEFT JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_km_veiculo = km.id
                                                LEFT JOIN ordem_servicos os ON os.id = lmvo.id_os
                                        WHERE km.id_veiculo = '$id_veiculo'");
             if(mysqli_num_rows($sql) <= 0){
                

    
            }else{

                while($row = mysqli_fetch_assoc($sql)){

                    if($row['deslocamento'] == 'ORDEM SERVICO'){
                        $deslocamento = ' DT-'.$row['numero_ordem'].'/'.date('Y');
                    }elseif($row['deslocamento'] == 'OUTROS'){
                        $sql_deslocamneto = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                                WHERE id_km_veiculo = '".$row['id']."'");
                        $row_deslocamento = mysqli_fetch_assoc($sql_deslocamneto);
                        $deslocamento = '- '.$row_deslocamento['observacao'];
                    }elseif($row['deslocamento'] == 'EMPRESTIMO'){
                        $sql_emprestimo = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ep
                                                                     INNER JOIN local_emprestimos le ON le.id = ep.id_local_emprestimo
                                                              WHERE id_km_veiculo = '".$row['id']."'");
                        $row_emprestimo = mysqli_fetch_assoc($sql_emprestimo);
                        $deslocamento = ' - '.$row_emprestimo['nome'];
                    }else{
                        $deslocamento = '';    
                    }
    
                    $km_chegada = empty($row['km_chegada']) ? 'Não Entregue' : ''.$row['km_chegada'].'';
                    $data_chegada = empty($row['km_chegada']) ? 'Não Entregue' : date('d/m/Y',strtotime($row['updated']));
                    $color = empty($row['km_chegada']) ? 'warning' : 'success';
    
                    $sql_motorista = mysqli_query($conn,"SELECT e.nome efetivo FROM missao_motoristas mm
                                                                INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                                         WHERE mm.id_km_veiculo = '".$row['id']."'");
                    $row_motorista = mysqli_fetch_assoc($sql_motorista);
                
                        $html .= '<tr>
                                    <td>'.$row['deslocamento'].' '.$deslocamento.'</td>
                                    <td>'.$row_motorista['efetivo'].'</td>
                                    <td>'.$row['km_saida'].'</td>
                                    <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                                    <td>'.$km_chegada.'</td>
                                    <td>'.$data_chegada.'</td>
                                </tr>';

                }

                $html .= '</table>
                         </div>';

            }
    

    $html .= '</div>';
    

    use Dompdf\Dompdf;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait'); //portrait,landscape
    $dompdf->render();
    $dompdf->stream('Pdf',["Attachment"=>false]);
?>