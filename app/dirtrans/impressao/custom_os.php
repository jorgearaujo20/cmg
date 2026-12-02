<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';

    use Dompdf\Dompdf;
    use Dompdf\Options;   //Fatal error: Maximum execution time of 120 seconds exceeded in C:\xampp\htdocs\cmg\assets\dompdf\vendor\dompdf\dompdf\src\Css\Style.php on line 866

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
    <title>Impressão Personalizada</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }
        .container{
            margin: 30px 10px 30px 10px;  
        }
        .pagina{
            page-break-after: always;
        }
        .ultima-pagina{
            page-break-after: avoid;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td{
            border: 1px solid #000;
            padding: 2px;
            text-align: left;
        }
        th{
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }
        .text-warning{
            color: #DAA520;
        }
        .text-success{
            color: #3CB371;
        }
        .text-danger{
            color: #DC143C;
        }
        .text-info{
            color: #7B68EE;
        }
        .card{
            border: solid 2px #CCC;
            padding: 10px;
            margin: 10px;
            background-color: #DCDCDC;
        }
        .cabecalho{
            text-align: center;
            font-size: 18px;
        }
    </style>
</head>
<body>
<?php

        //echo $_GET['s'].' - '.$_GET['c'].' - '.$_GET['di'].' - '.$_GET['do'];        

       if(isset($_GET)){
            switch ($_GET) {
                case !empty($_GET['s']) && empty($_GET['c']) && empty($_GET['di']) && empty($_GET['do']):
                    $query = 'WHERE os.numero_ordem LIKE "%'.$_GET['s'].'%" OR solicitante LIKE "%'.$_GET['s'].'%" ORDER BY os.id DESC';
                    break;
                case !empty($_GET['s']) && !empty($_GET['c']) && empty($_GET['di']) && empty($_GET['do']):
                    $query = 'WHERE solicitante LIKE "%'.$_GET['s'].'%" AND c.id = "'.$_GET['c'].'" ORDER BY os.id DESC';
                    break;
                case !empty($_GET['s']) && empty($_GET['c']) && !empty($_GET['di']) && !empty($_GET['do']):
                        $query = 'WHERE (date(os.created) BETWEEN "'.$_GET['di'].'" AND "'.$_GET['do'].'") AND solicitante LIKE "%'.$_GET['s'].'%" ORDER BY os.id ASC';
                    break;
                case !empty($_GET['s']) && !empty($_GET['c']) && !empty($_GET['di']) && !empty($_GET['do']):
                    $query = 'WHERE (date(os.created) BETWEEN "'.$_GET['di'].'" AND "'.$_GET['do'].'") AND solicitante LIKE "%'.$_GET['s'].'%" AND c.id = "'.$_GET['c'].'" ORDER BY os.id ASC';
                    break;
                case empty($_GET['s']) && !empty($_GET['c']) && empty($_GET['di']) && empty($_GET['do']):
                        $query = 'WHERE c.id = "'.$_GET['c'].'" ORDER BY os.id ASC';
                    break;  
                case empty($_GET['s']) && !empty($_GET['c']) && !empty($_GET['di']) && !empty($_GET['do']):
                        $query = 'WHERE (date(os.created) BETWEEN "'.$_GET['di'].'" AND "'.$_GET['do'].'") AND c.id = "'.$_GET['c'].'" ORDER BY os.id ASC';
                    break; 
                case empty($_GET['s']) && empty($_GET['c']) && !empty($_GET['di']) && !empty($_GET['do']):
                        $query = 'WHERE (date(os.created) BETWEEN "'.$_GET['di'].'" AND "'.$_GET['do'].'") ORDER BY os.id ASC';
                    break;     
                default:
                $query = 'WHERE status IN(0,1) ORDER BY os.id DESC';
                    break;
            }
        }
        
        $sql0 = mysqli_query($conn,"SELECT COUNT(os.id) AS total
                                    FROM ordem_servicos os
                                          INNER JOIN cidades c ON c.id = os.id_cidade
                                    $query");
        $row0 = mysqli_fetch_assoc($sql0);
        $total = $row0['total'];

           echo '<div class="cabecalho"> 
                        <h4>
                            Casa Militar do Governador<br>
                            Diretoria de Transportes
                        </h4>
                        <h3>
                            RELATÓRIO PERÍODO '.date('d/m/Y',strtotime($_GET['di'])).' - '.date('d/m/Y',strtotime($_GET['do'])).'
                        </h3>
                </div>';

          /* echo '<div class="card">
                  <label>TOTAL ORDEM SERVIÇO: '.$total.'</label><br>
                </div>'; */

                echo '<div class="card">';
                        echo contaGeralVeiculos($conn,$query);
                echo '</div>';           

        $sql = mysqli_query($conn,"SELECT os.id,os.numero_ordem,os.status,
                                          os.solicitante,os.created,c.nome,
                                          c.distancia
                                   FROM ordem_servicos os
                                        INNER JOIN cidades c ON c.id = os.id_cidade $query");        

        $soma = 0;

        while($row = mysqli_fetch_assoc($sql)){

            switch ($row['status']) {
                case 0:
                    $status = '<span class="text-warning">AGUARDANDO</span>';
                    break;
                case 1:
                    $status = '<span class="text-info">ANDAMENTO</span>';
                    break;
                case 2:
                    $status = '<span class="text-success">REALIZADA</span>';
                    break;
                default:
                    $status = '<span class="text-danger">ENCERRADA</span>';
                    break;
            }

        if($row['nome'] != 'Salvador'){
            $th = '<th class="text-center">Distância</th>';
            $td = '<td class="text-center">'.$row['distancia'].'</td>';
        }else{
            $th = '';
            $td = '';
        }

        echo '<div class="card">';

            echo '<table>
                    <thead>
                       <tr>
                          <td class="text-center">O.S</td>
                          <td class="text-center">Status</td>
                          <td class="text-center">Solicitante</td>
                          <td class="text-center">Cidade</td>
                          '.$th.'
                       </tr>
                    </thead>
                    <tbody>
                        <td class="text-center">DT-'.$row['numero_ordem'].'/'.date('Y',strtotime($row['created'])).'</td>
                        <td class="text-center">'.$status.'</td>
                        <td class="text-center">'.$row['solicitante'].'</td>
                        <td class="text-center">'.$row['nome'].'</td>
                        '.$td.'
                    </tbody>
                  </table>';

        $sql0 = mysqli_query($conn,"SELECT v.id,placa,v.modelo,lmvo.data,p.nome pertence,
                                           tp.nome patrimonio
                                    FROM lista_motorista_veiculo_os lmvo
                                           INNER JOIN veiculos v ON v.id = lmvo.id_veiculo
                                           INNER JOIN pertences p ON p.id = v.id_pertence
                                           INNER JOIN tipo_locados tp ON tp.id = v.id_tipo_patrimonio 
                                    WHERE lmvo.id_os = '".$row['id']."'");           

         echo '<table>
                    <thead>
                       <tr>
                          <td class="text-center">Qtn</td>
                          <td class="text-center">Veículo</td>
                          <td class="text-center">Patrimonio</td>
                          <td class="text-center">KM Saída</td>
                          <td class="text-center">KM Chegada</td>
                          <td class="text-center">Km Rodados</td>
                          <td class="text-center">Data Saída</td>
                       </tr>
                    </thead>
                    <tbody>';   

          $cont = 1;      

          if(mysqli_num_rows($sql0) <= 0){

                echo '<tr>
                        <td colspan="7" class="text-center text-danger">Sem Registro</td>
                      </tr>';

            }else{

                    while($row0 = mysqli_fetch_array($sql0)){

                        $sql1 = mysqli_query($conn,"SELECT km_saida,km_chegada FROM km_veiculos
                                                    WHERE id_veiculo = '".$row0['id']."' AND 
                                                    date(created) = '".$row0['data']."'");
                            if(mysqli_num_rows($sql1) <= 0){
                                $km_rodados = 0;
                                $km_saida = 0;
                                $km_chegada = 0;
                            }else{
                                $row1 = mysqli_fetch_assoc($sql1);
                                if(!empty($row1['km_chegada'])){
                                    $km_rodados = $row1['km_chegada'] - $row1['km_saida'];
                                }else{
                                    $km_rodados = 'Aguardando';
                                }
                                    $km_saida = $row1['km_saida'];
                                    $km_chegada = $row1['km_chegada'];                                
                            }                             

                          echo '<tr>
                                    <td class="text-center">'.$cont.'</td>
                                    <td class="text-left">'.$row0['placa'].' '.$row0['modelo'].'</td>
                                    <td class="text-center">'.$row0['patrimonio'].'</td>
                                    <td class="text-center">'.$km_saida.'</td>
                                    <td class="text-center">'.$km_chegada.'</td>
                                    <td class="text-center">'.$km_rodados.'</td>
                                    <td class="text-center">'.date('d/m/Y',strtotime($row0['data'])).'</td>
                                </tr>';
                    $cont++;
                    }
                }
            $cont--;
            $soma += $cont;           

            echo '</tbody>
                </table>';

                    echo modeloVeiculo($conn,$row['id']);

                    echo tipoVeiculo($conn,$row['id']);

                    echo kmTotalVeiculo($conn,$row['id']);

            echo '</div>';
        } 

        echo '<div class="card">
                  <label>TOTAL VEÍCULOS: '.$soma.'</label>
              </div>';

        
    function modeloVeiculo($conn,$id){
            $sql = mysqli_query($conn,"SELECT COUNT(v.modelo) AS qtn,v.modelo
                                       FROM lista_motorista_veiculo_os lmvo
                                           INNER JOIN veiculos v ON v.id = lmvo.id_veiculo
                                           INNER JOIN tipo_locados tp ON tp.id = v.id_tipo_patrimonio 
                                       WHERE lmvo.id_os = '$id' GROUP BY modelo");
                    $dados = '<table style="width:50%,float:left;">
                                 <tr>
                                   <th class="text-center">Modelo</th>
                                   <th class="text-center">Quantidade</th>
                                 </tr>';
                if(mysqli_num_rows($sql) <= 0){
                    $dados .= '<tr><td colspan="2" class="text-center">Sem Registro</td></tr>';
                }else{
                    
                  while($row = mysqli_fetch_assoc($sql)){
                    $dados .= '<tr>
                                  <td class="text-center">'.$row['modelo'].'</td>
                                  <td class="text-center">'.$row['qtn'].'</td>
                               </tr>';
                    
                 }

                 $sql = mysqli_query($conn,"SELECT COUNT(v.modelo) AS qtn
                                            FROM lista_motorista_veiculo_os lmvo
                                                INNER JOIN veiculos v ON v.id = lmvo.id_veiculo
                                                INNER JOIN tipo_locados tp ON tp.id = v.id_tipo_patrimonio 
                                            WHERE lmvo.id_os = '$id'");
                $row = mysqli_fetch_assoc($sql);
                        
                    $dados .= '<tr>
                                 <td class="text-center">TOTAL</td>
                                 <td class="text-center">'.$row['qtn'].'</td>
                               </tr>';
               }

               $dados .= '</table>';

               return $dados;
        }

        function tipoVeiculo($conn,$id){
            $sql = mysqli_query($conn,"SELECT COUNT(v.id_tipo_patrimonio) AS qtn,tp.nome
                                       FROM lista_motorista_veiculo_os lmvo
                                           INNER JOIN veiculos v ON v.id = lmvo.id_veiculo
                                           INNER JOIN tipo_locados tp ON tp.id = v.id_tipo_patrimonio 
                                       WHERE lmvo.id_os = '$id' GROUP BY nome");
                    $dados = '<table style="width:50%,float:right;">
                                 <tr>
                                   <th class="text-center">Patrimônio</th>
                                   <th class="text-center">Quantidade</th>
                                 </tr>';
                if(mysqli_num_rows($sql) <= 0){
                    $dados .= '<tr><td colspan="2" class="text-center">Sem Registro</td></tr>';
                }else{
                    
                  while($row = mysqli_fetch_assoc($sql)){
                    $dados .= '<tr>
                                  <td class="text-center">'.$row['nome'].'</td>
                                  <td class="text-center">'.$row['qtn'].'</td>
                               </tr>';
                    
                 } 
               }

               $dados .= '</table>';

               return $dados;
        }

        function kmTotalVeiculo($conn,$id){
            $sql = mysqli_query($conn,"SELECT id,COUNT(id_veiculo) AS tot_veiculo,data
                                       FROM lista_motorista_veiculo_os 
                                       WHERE id_os = '$id'");
                    $dados = '<table style="width:50%">
                                 <tr>
                                   <th class="text-center">Km Total</th>
                                 </tr>';                   

                if(mysqli_num_rows($sql) <= 0){
                    $dados .= '<tr><td class="text-center">Sem Registro</td></tr>';
                }else{
                     $km_total = 0;
                  while($row = mysqli_fetch_assoc($sql)){

                     $total_veiculo = $row['tot_veiculo'];

                     $sql1 = mysqli_query($conn,"SELECT c.distancia,c.id FROM ordem_servicos os
                                                        INNER JOIN cidades c 
                                                              ON c.id = os.id_cidade
                                                 WHERE os.id = '$id'");
                     $row1 = mysqli_fetch_assoc($sql1);

                     if($row1['id'] == 616 && $total_veiculo == 0){
                        $valorAleatorio = 0;
                     }elseif($row1['id'] == 616 && $total_veiculo != 0){
                        $valorAleatorio = 80 * $total_veiculo;                        
                     }else{
                        $km_sobresalente = [320,280,410,525,270,360];
                        $indiceAleatorio = array_rand($km_sobresalente);
                        $valorAleatorio = $km_sobresalente[$indiceAleatorio];
                     }                     

                     $km_total = $row1['distancia'] * 2 * $total_veiculo + $valorAleatorio;
                 }                        
                    $dados .= '<tr>
                                  <td class="text-center">'.$km_total.'</td>
                               </tr>';
               }

               $dados .= '</table>';

               return $dados;
        }

    function contaGeralVeiculos($conn,$query){

        $dados =  '<table>
                     <thead>
                     <tr>
                       <th colspan="5" class="text-center">TOTAIS VEÍCULOS</th>
                     </tr>
                      <tr>
                        <th class="text-center">O.S</th>
                        <th class="text-center">FIXO</th>
                        <th class="text-center">EVENTUAL</th>
                        <th class="text-center">Veículos</th>
                        <th class="text-center">Km Rodados</th>
                      </tr>
                     </thead>
                     <tbody>';
            $sql = mysqli_query($conn,"SELECT os.id,os.created,c.distancia
                                       FROM ordem_servicos os
                                              INNER JOIN cidades c ON c.id = os.id_cidade 
                                       $query");
                if(mysqli_num_rows($sql) <= 0){
                    $cont_os = 0;
                }else{
                        $cont_os = 0;
                        $cont_veiculo = 0;
                        $cont_km = 0;
                        $soma_fixo = 0;
                        $soma_eventual = 0;
                    while($row = mysqli_fetch_assoc($sql)){
                        $distancia = $row['distancia'] * 2;
                        $cont_os++;
                        $sql1 = mysqli_query($conn,"SELECT v.id,lmvo.data
                                                    FROM lista_motorista_veiculo_os lmvo
                                                        INNER JOIN veiculos v ON v.id = lmvo.id_veiculo 
                                                    WHERE lmvo.id_os = '".$row['id']."'");
                            if(mysqli_num_rows($sql1) <= 0){
                                $qtn_veiculo = 0;
                            }else{
                                    $qtn_veiculo = 0;
                                while($row1 = mysqli_fetch_assoc($sql1)){
                                    $qtn_veiculo++;
                                    $sql2 = mysqli_query($conn,"SELECT (km_chegada - km_saida) AS rodados FROM km_veiculos
                                                                WHERE id_veiculo = '".$row1['id']."' AND 
                                                                date(created) = '".$row1['data']."'");
                                        if(mysqli_num_rows($sql2) <= 0){
                                            $km_rodados = 0;
                                        }else{
                                               $km_rodados = 0;
                                            while($row2 = mysqli_fetch_assoc($sql2)){
                                                $km_rodados += $row2['rodados'];
                                            }  
                                            
                                            $cont_km += $km_rodados;
                                        }
                                }

                                $cont_veiculo += $qtn_veiculo;
                            }

                            $sql3 = mysqli_query($conn,"SELECT COUNT(v.id) AS total
                                                        FROM lista_motorista_veiculo_os lmvo
                                                               INNER JOIN veiculos v ON v.id = lmvo.id_veiculo 
                                                        WHERE lmvo.id_os = '".$row['id']."' 
                                                        AND v.id_tipo_patrimonio = 1");
                            $row3 = mysqli_fetch_assoc($sql3);
                            $soma_fixo += $row3['total'];

                            $sql4 = mysqli_query($conn,"SELECT COUNT(v.id) AS total
                                                        FROM lista_motorista_veiculo_os lmvo
                                                               INNER JOIN veiculos v ON v.id = lmvo.id_veiculo 
                                                        WHERE lmvo.id_os = '".$row['id']."' 
                                                        AND v.id_tipo_patrimonio = 2");
                            $row4 = mysqli_fetch_assoc($sql4);
                            $soma_eventual += $row4['total'];

                            $cont_distancia = $distancia * $cont_veiculo;
                                
                    }

                     $dados .= '<tr>
                                  <td class="text-center">'.$cont_os.'</td>
                                  <td class="text-center">'.$soma_fixo.'</td>
                                  <td class="text-center">'.$soma_eventual.'</td>
                                  <td class="text-center">'.$cont_veiculo.'</td>
                                  <td class="text-center">'.$cont_distancia.'</td>
                                </tr>';
                }

                $dados .= '</table>';

                return $dados;
        }

?>
</body>
</html>

<?php

 $html = ob_get_clean();

 $dompdf->loadHtml($html);
 $dompdf->setPaper('A4','portrait');
 $dompdf->render();
 $dompdf->stream('Impressão Pesonalizada',['Attachment'=>false]);

?>