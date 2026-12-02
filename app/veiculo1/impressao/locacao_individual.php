<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';    

    $id_locacao_entrada = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT lev.id_veiculo,lev.data in_data,lev.hora in_hora,lsv.data out_data,
                                          lsv.hora out_hora,v.locadora
                                   FROM  locacao_entrada_veiculos lev
                                          INNER JOIN locacao_saida_veiculos lsv ON lsv.id_locacao_entrada = lev.id
                                          INNER JOIN veiculos v ON v.id = lev.id_veiculo
                                          INNER JOIN locadoras l ON l.id = v.locadora
                                   WHERE lev.id = '$id_locacao_entrada'");
        $row = mysqli_fetch_assoc($sql);

        $sql0 = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,s.nome status,
                                          l.nome tipo_patrimonio
                                    FROM veiculos v
                                            INNER JOIN categorias c ON c.id = v.id_categoria
                                            INNER JOIN pertences p ON p.id = v.id_pertence
                                            INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                            INNER JOIN status s ON s.id = v.id_status
                                    WHERE v.id = '".$row['id_veiculo']."'");
        $row0 = mysqli_fetch_assoc($sql0);

        //###################################################################################################
        function veiculoSubstituto($conn,$id_locacao_entrada){
            $sql = mysqli_query($conn,"SELECT lvs.id,lvs.data,lvs.hora,
                                              v.placa,v.modelo,v.cor,v.ano,v.renavam,
                                              c.nome categoria,p.nome patrimonio,
                                              l.nome tipo_patrimonio
                                       FROM locacao_veiculo_substitutos lvs
                                               INNER JOIN veiculos v ON v.id = lvs.id_veiculo
                                               INNER JOIN categorias c ON c.id = v.id_categoria
                                               INNER JOIN pertences p ON p.id = v.id_pertence
                                               INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                       WHERE lvs.id_locacao = '$id_locacao_entrada'");
                    if(mysqli_num_rows($sql) <= 0){
                        $dados['lista'] = '';
                        $dados['table'] = '';
                    }else{
                        $row = mysqli_fetch_assoc($sql);
                        $dados['lista'] = '<table style="width:50%">
                                    <thead>
                                        <tr style="background-color:#CCC">
                                        <th colspan="4"><strong style="color:#FF0000">VEÍCULO SUBSTITUTO</strong></th>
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

                        $dados['table'] = '<tr>
                                            <td>'.$row['placa'].'</td>
                                            <td>'.$row['modelo'].'</td>
                                            <td>'.$row['renavam'].'</td>
                                            <td>'.$row['categoria'].'</td>
                                            <td>'.$row['cor'].'</td>
                                            <td>'.$row['ano'].'</td>
                                            <td>'.$row['patrimonio'].'</td>
                                            <td>'.$row['tipo_patrimonio'].'</td>
                                        </tr>';
                    }

            return $dados;
        }   
    
    use Dompdf\Dompdf;
    use Dompdf\Options;

    $options = new Options();
    $options->set('defaultFont','Helvetica');
    $options->set('isHtml5ParserEnabled',true);
    $options->set('isRemoteEnabled',true);

    $dompdf = new Dompdf($options);

    ob_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Locação Eventual</title>
        <style>        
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
                .footer {    
                        position: fixed; 
                        left: 300px;
                        bottom: 40px;
                        text-align: center;
                     }
                .text-center {
                    text-align: center;
                }
       </style>
</head>
<body>
<?php

echo '<div class="container">';
    
echo '<div class="cabecalho">
                <h4>
                    Casa Militar do Governador<br>
                    Diretoria de Transportes
                </h4>
                <h3>
                    DETALHES LOCAÇÃO DO VEÍCULO
                </h3>
          </div>';  
          
echo '<div>
          <table>
             <thead>
                <tr style="background-color:#CCC">
                   <th colspan="8"><strong style="color:blue">DETALHES VEÍCULO</strong></th>
                </tr>
               <tr style="background-color:#CCC">
                  <th colspan="2">Veículo</th>
                  <th rowspan="2">Renavam</th>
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
                     <td>'.$row0['placa'].'</td>
                     <td>'.$row0['modelo'].'</td>
                     <td>'.$row0['renavam'].'</td>
                     <td>'.$row0['categoria'].'</td>
                     <td>'.$row0['cor'].'</td>
                     <td>'.$row0['ano'].'</td>
                     <td>'.$row0['patrimonio'].'</td>
                     <td>'.$row0['tipo_patrimonio'].'</td>
                 </tr>
                 '.veiculoSubstituto($conn,$id_locacao_entrada)['table'].'
             </tbody>
          </table>
       </div>';   
       
       $sql0 = mysqli_query($conn,"SELECT * FROM locadoras
                                   WHERE id = '".$row['locadora']."'");
                        if(mysqli_num_rows($sql0) <= 0){
                            $nome_locadora = '';
                            $contrato_locadora = '';
                        }else{
                            $row0 = mysqli_fetch_assoc($sql0);
                            $nome_locadora = $row0['nome'];
                            $contrato_locadora = $row0['numero_contrato'];
                        }

            echo '<div style="margin-top:20px">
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
                                                WHERE id = '$id_locacao_entrada'");
                        if(mysqli_num_rows($sql1) > 0){
                                 echo '<table style="width:50%">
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

                                $data_hora1 = $row1['data'].' '.$row1['hora'];
                                $data_in = date($data_hora1);

                               $sql2 = mysqli_query($conn,"SELECT data,hora FROM locacao_saida_veiculos
                                                           WHERE id_locacao_entrada = '".$row1['id']."'");
                                if(mysqli_num_rows($sql2) <= 0){
                                    echo '<tr>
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
                                    echo '<tr>
                                             <td>'.date('d/m/Y H:i',strtotime($data_in)).'</td>
                                             <td>'.date('d/m/Y H:i',strtotime($data_out)).'</td>
                                             <td>'.$qnt_dias.'</td>
                                             <td>'.number_format($valor,2,',','.').'</td>
                                           </tr>';

                                }
                            }
                         }

        echo '</tbody> 
                    </table>';

        echo '<div style="margin-top:30px;">
                 '.veiculoSubstituto($conn,$id_locacao_entrada)['lista'].'
              </div>';

        echo '<div class="footer">
                 <p>André Máximo Braga Horácio - Maj PM<br>
                 Diretor de Transportes</p>
              </div>';
          
      echo '</div>';
?>
</body>
</html>

<?php

 $html = ob_get_clean();

 $dompdf->loadHtml($html);
 $dompdf->setPaper('A4','portrait');
 $dompdf->render();
 $dompdf->stream('Relatório Locação Eventual',['Attachment'=>false]);

?>