<?php

    session_start();
    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';
    include_once '../../../../assets/dompdf/vendor/autoload.php';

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
    <title>Relatório Emprétimo Veículos</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            border: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size:12px;
        }
        .container{
            margin: 10px; 
            border: solid 2px #CCC;
            padding: 10px;
        }
        h4,h3 {
            text-align: center;
            padding: 10px;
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
            padding: 1px;
            text-align: left;
        }
        th{
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
        .text-info {
            color: blue;
        }
        .text-danger {
            color: red;
        }
    </style>
</head>
<body>
<?php

        function listaModelos($conn){
            $sql = mysqli_query($conn,"SELECT COUNT(v.modelo) AS total,v.modelo 
                                        FROM lista_veiculo_emprestados lve 
                                                INNER JOIN veiculos v ON v.id = lve.id_veiculo 
                                        GROUP BY v.modelo ORDER BY v.modelo");                   
                while($row = mysqli_fetch_assoc($sql)){
                    $dados[] = $row;
                }
                  
                return $dados;
            }

    function listaEmprestimo($conn){
       $sql = mysqli_query($conn,"SELECT COUNT(le.id) AS total,le.nome FROM lista_veiculo_emprestados lve 
                                         INNER JOIN local_emprestimos le ON le.id = lve.id_local_emprestimo
                                  GROUP BY le.id ORDER BY le.nome");
       while($row = mysqli_fetch_assoc($sql)){
          $dados[] = $row;
       }

        return $dados;
    }        

         echo '<div class="container">
                    <div class="cabecalho">
                      <h4>
                        GOVERNADOR DO ESTADO DA BAHIA<br>
                        CASA MILITAR DO GOVERNADOR<br>
                        Diretoria de Transportes
                      </h4>
                      <h3>
                        VEÍCULOS EMPRESTADOS DA DIRTRANS
                     </h3>
                 </div>';

        echo '<div class="main">
        
                 <table class="table" style="width:60%">
                    <thead>
                         <tr>
                            <th colspan="2" class="text-center text-danger">MODELOS VEÍCULOS</th>
                         </tr>
                         <tr>
                            <th class="text-center text-info">Modelo</th>
                            <th class="text-center text-info">Quantidade</th>
                         </tr>
                     </thead>
                 <tbody>';
                    $soma_m = 0;
                 foreach (listaModelos($conn) as $row) {
                    $soma_m += $row['total'];
                    echo '<tr>
                             <td class="text-center">'.$row['modelo'].'</td>  
                             <td class="text-center">'.$row['total'].'</td>
                          </tr>';
                 }

                    echo '<tr>
                             <td class="text-center"></td>  
                             <td class="text-center">'.$soma_m.'</td>
                          </tr>';

                 echo '</tbody>
                     </table>

                     <table class="table" style="width:60%;margin-left:250px;">
                            <thead>
                                <tr>
                                    <th colspan="2" class="text-center text-danger">LOCAL EMPRÉSTIMO</th>
                                </tr>
                                <tr>
                                    <th class="text-center text-info">Local</th>
                                    <th class="text-center text-info">Quantidade</th>
                                </tr>
                            </thead>
                        <tbody>';
                    $soma_l = 0;
                 foreach (listaEmprestimo($conn) as $row) {
                    $soma_l += $row['total'];
                    echo '<tr>
                             <td class="text-center">'.$row['nome'].'</td>  
                             <td class="text-center">'.$row['total'].'</td>
                          </tr>';
                 }

                    echo '<tr>
                             <td class="text-center"></td>  
                             <td class="text-center">'.$soma_l.'</td>
                          </tr>';

                 echo '</tbody>
                     </table>';

        echo '</div>'; //main  

        function listaModeloVeiculo($conn){
            $sql = mysqli_query($conn,"SELECT DISTINCT locadora FROM veiculos");
            while($row = mysqli_fetch_assoc($sql)){
                if($row['locadora'] == 0){
                    $origem = 'PRÓPRIO/LOCAÇÃO FIXA';
                    $dados[] = ['id'=>$row['locadora'],'patrimonio'=>$origem];
                }else{
                    /* $sql1 = mysqli_query($conn,"SELECT nome,numero_contrato FROM locadoras
                                                WHERE id = '".$row['locadora']."'");
                    $row1 = mysqli_fetch_assoc($sql1);
                    $origem = $row1['nome'].' '.$row1['numero_contrato']; */
                }
                
            }

            return $dados;
        }

        echo '<div class="secondary">';

        foreach (listaModeloVeiculo($conn) as $row) { 

                 echo '<table class="table" style="width:80%;margin-left:60px;">
                        <thead>
                            <tr>
                               <th colspan="4" class="text-center text-danger">DISTRIBUIÇÃO DOS '.$row['patrimonio'].'</th>
                            </tr>
                             <tr>
                                <th class="text-center text-info">Quantidade</th>
                                <th class="text-center text-info">Placa</th>
                                <th class="text-center text-info">Modelo</th>
                                <th class="text-center text-info">Emprestado</th>
                            </tr>
                        </thead>
                       <tbody>';

              $sql1 = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos
                                         WHERE locadora = '".$row['id']."'");
                $cont = 1;
              while($row1 = mysqli_fetch_assoc($sql1)){

                $sql0 = mysqli_query($conn,"SELECT le.nome FROM lista_veiculo_emprestados lve
                                                   INNER JOIN local_emprestimos le ON le.id = lve.id_local_emprestimo
                                            WHERE lve.id_veiculo = '".$row1['id']."'");
                    if(mysqli_num_rows($sql0) > 0){
                        $row0 = mysqli_fetch_assoc($sql0);
                        echo '<tr>
                                <td class="text-center">'.$cont.'</td>
                                <td class="text-center">'.$row1['placa'].'</td>
                                <td class="text-center">'.$row1['modelo'].'</td>
                                <td class="text-center">'.$row0['nome'].'</td>
                            </tr>';

                      $cont++;
                    }
              }

              echo '</tbody>
                </table>';

           }

        echo '</div>';
 

        echo '</div>'; //Fim do container
 ?>
</body>
</html>

<?php

 $html = ob_get_clean();

 $dompdf->loadHtml($html);
 $dompdf->setPaper('A4','portrait');
 $dompdf->render();
 $dompdf->stream('Relatório Pesquisa Pesonalizada',['Attachment'=>false]);