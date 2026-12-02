<?php

    session_start();
    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';
    include_once '../../../../assets/dompdf/vendor/autoload.php';    

    $id_local_emprestimo = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,lve.created FROM lista_veiculo_emprestados lve
                                        INNER JOIN veiculos v ON v.id = lve.id_veiculo
                                WHERE lve.id_local_emprestimo = '$id_local_emprestimo' ORDER BY v.modelo");

    $html = '<style>
                * {
                    margin: 0;
                    padding: 0;
                    border: 0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size:14px;
                }
                .container {
                    padding: 50px;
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
                .table-detalhe {
                        margin-top: 20px;
                    }
                .table-resumo {
                       margin-top: 30px;
                       width: 50%;
                    }
            </style>';

            $sql0 = mysqli_query($conn,"SELECT nome FROM local_emprestimos 
                                       WHERE id = '$id_local_emprestimo'");
            $row0 = mysqli_fetch_array($sql0); 

    $html .= '<div class="container">';
    
    $html .= '<div class="cabecalho">
                    <h4>
                        GOVERNADOR DO ESTADO DA BAHIA<br>
                        CASA MILITAR DO GOVERNADOR<br>
                        Diretoria de Transportes
                    </h4>
                    <h3>
                        <strong><span style="color:red;">VEÍCULOS NA '.$row0['nome'].'</span></strong>
                    </h3>
              </div>';   

    $html .= '<div class="table-detalhe">
                <table>
                    <thead>
                        <tr style="background-color: #CCC;">
                           <th>Quantidade</th>
                           <th>Modelo</th>
                           <th>Placa</th>
                           <th>Carga</th>
                        </tr>
                    </thead>
                <tbody>';
        $cont = 1;
    while($row = mysqli_fetch_assoc($sql)){
        $html .= '<tr>
                     <td>'.$cont.'</td>
                     <td>'.$row['modelo'].'</td>
                     <td>'.$row['placa'].'</td>
                     <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                  </tr>';
        $cont++;
        $modelo[] = trim($row['modelo']);
    }

    $html .= '</tbody>
          </table>
      </div>';

      $count_modelo = array_map(function ($value) {        
        return $value;
    }, $modelo);

      $html .= '<div class="table-resumo">
                <table>
                    <thead>
                        <tr style="background-color: #CCC;">
                           <th>Modelo</th>
                           <th>Quantidade</th>
                        </tr>
                    </thead>
                <tbody>';    

    foreach (array_count_values($count_modelo) as $modelo => $value){

        $html .= '<tr>
                     <td>'.$modelo.'</td>
                     <td>'.$value.'</td>
                  </tr>';
     }

      $cont = $cont - 1;
      $html .= '</tbody>
            <tfoot>
                <tr>
                    <th scope="row">Total Veículo</th>
                    <td>'.$cont.'</td>
                </tr>
            </tfoot>
          </table>
      </div>';
            

    $html .= '</div>';
    

    use Dompdf\Dompdf;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait'); //portrait,landscape
    $dompdf->render();
    $dompdf->stream('Pdf',["Attachment"=>false]);
?>