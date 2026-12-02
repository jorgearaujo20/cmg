<?php

    session_start();
    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';
    include_once '../../../../assets/dompdf/vendor/autoload.php';    

    $id_os = $_GET['id'];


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
                        ORDEM SERVIÇO OFICINA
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
                        </tr>
                    </tbody>
                 </table>
              </div>'; 

    $html .= '</div>';
    

    use Dompdf\Dompdf;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait'); //portrait,landscape
    $dompdf->render();
    $dompdf->stream('O.S Sinistro de Veículo',["Attachment"=>false]);
?>