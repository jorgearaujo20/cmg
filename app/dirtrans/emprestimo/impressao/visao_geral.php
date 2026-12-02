<?php

    session_start();
    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';
    include_once '../../../../assets/dompdf/vendor/autoload.php';

    $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,km.created,le.nome,km.km_saida 
                               FROM emprestimo_veiculos ev
                                        INNER JOIN km_veiculos km ON km.id = ev.id_km_veiculo
                                        INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                        INNER JOIN veiculos v ON v.id = km.id_veiculo
                               WHERE km.id_deslocamento = 5 GROUP BY v.placa ORDER BY v.modelo");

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

    $html .= '<div class="container">';
    
    $html .= '<div class="cabecalho">
                    <h4>
                        GOVERNADOR DO ESTADO DA BAHIA<br>
                        CASA MILITAR DO GOVERNADOR<br>
                        Diretoria de Transportes
                    </h4>
                    <h3>
                        VEÍCULOS DAS INSTÂNCIAS GOVERNAMENTAIS
                    </h3>
              </div>';   

    $html .= '<div class="table-detalhe">
                <table>
                    <thead>
                        <tr style="background-color: #CCC;">
                           <th>N°</th>
                           <th>Modelo</th>
                           <th>Placa</th>
                           <th>Km Atual</th>
                           <th>Local</th>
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
                     <td>'.$row['km_saida'].'</td>
                     <td>'.$row['nome'].'</td>
                     <td>'.date('d/m/Y H:i',strtotime($row['created'])).'</td>
                  </tr>';
        $cont++;
        $modelo[] = $row['modelo'];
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

     $cont = $cont -1;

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