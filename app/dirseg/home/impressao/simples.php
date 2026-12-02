<?php

    require_once '../../../../config/config.php';
    require_once '../../../../config/connect.php';
    require_once '../../../../lib/lib_converte_lat_lng_grau.php';
    require_once '../../../../assets/dompdf/autoload.inc.php'; 


        $id_missao = $_POST['id_missao'];

        $html = '<style>
                .container {
                    padding:5px; 
                    font-family: sans-serif;
                }
                .header {
                    text-align: center;
                }
                .estrutura {
                    margin-top: 30px;
                }
                .estrutura > table{
                    width: 100%;
                }
                .sub-estrutura {
                    margin-top: 30px;
                    font-size: 11px;
                }
                .table {
                    width: 100%;
                    border: 1px solid #CCC;
                    border-collapse: collapse;
                }
                .table th,td {
                    border: 1px solid #CCC;
                    padding: 2px;
                    text-align: left;
                }
            </style>';

            $sql = mysqli_query($conn,"SELECT nome,created FROM missoes WHERE id = '".$_POST['id_missao']."'");
            $row = mysqli_fetch_assoc($sql);


    $html .= '<div class="container">';

                $html .= '<div class="header">
                            <img src="distintivo.jpg"  widht="80" height="80"><br>
                            CASA MILITAR DO GOVERNADOR - CMG <br>
                            DIRETORIA DE SEGURANÇA <br>
                            RELATÓRIO DE PRECURSÃO 
                          </div>';

                $html .= '<div class="estrutura">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Missão: '.$row['nome'].'</th>
                                        <th>Data: '.date('d/m/Y',strtotime($row['created'])).'</th>
                                    </tr>
                                </thead>
                            </table>
                          </div>';



                $html .= '<div class="sub-estrutura">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Nome Local</th>
                                            <th>Deslocamento</th>
                                            <th>Data</th>
                                            <th>Distância</th>
                                            <th>Tempo</th>
                                            <th>Coordenadas</th>
                                            <th>Observação</th>
                                        </tr>
                                    </thead>
                                    <tbody>';


            $sql = mysqli_query($conn,"SELECT l.id,l.local_pouso,l.nome_local,l.data,l.arquivo,
                                              l.observacao,v.video,v.coordenada 
                                        FROM local_pouso_precursao l
                                               LEFT JOIN video_zphs v ON v.id_local_pouso = l.id
                                        WHERE l.id_missao = '$id_missao'");
            $row = mysqli_fetch_assoc($sql);

                                      $html .= '<tr>
                                                    <td>'.$row['nome_local'].'</td>
                                                    <td> ZPH - '.$row['local_pouso'].'</td>
                                                    <td>'.date('d/m/Y',strtotime($row['data'])).'</td>
                                                    <td> Inicial</td>
                                                    <td> Inicial</td>
                                                    <td>'.$row['coordenada'].'</td>
                                                    <td>'.$row['observacao'].'</td>
                                                </tr>';
            

            $sql = mysqli_query($conn,"SELECT * FROM precurssoes
                                       WHERE id_missao = '$id_missao'");

                while($row = mysqli_fetch_assoc($sql)){

                    $html .= '<tr>
                                <td>'.$row['nome_local'].'</td>
                                <td>'.$row['modo_deslocamento'].'</td>
                                <td>'.date('d/m/Y',strtotime($row['data'])).'</td>
                                <td>'.$row['distancia'].' metros</td>
                                <td>'.$row['tempo'].'</td>
                                <td></td>
                                <td>'.$row['observacao'].'</td>
                              </tr>';
                }

                $html .='</tbody>
                                </table>
                            </div>';

    $html .= '</div>';


    use Dompdf\Dompdf;
    use Dompdf\Options;
    $options = new Options();
    $options->set('chroot',realpath(''));
    $dompdf = new DOMPDF($options);  //if you use namespaces you may use new \DOMPDF()
    $dompdf->loadHtml($html);
    $dompdf->render();
    $dompdf->stream("Impressão Simplificada Precursão.pdf", array("Attachment"=>0));