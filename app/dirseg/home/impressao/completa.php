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
                    ul {
                        font-size: 12px;
                    }

            </style>';

        $sql = mysqli_query($conn,"SELECT id_cidade,nome,created,updated FROM missoes WHERE id = '$id_missao'");
        $row = mysqli_fetch_assoc($sql);

        $id_cidade = $row['id_cidade'];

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
                                            <th>Latitude Longitude</th>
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

        $sql = mysqli_query($conn,"SELECT c.id id_cidade,c.nome cidade,r.nome regiao,u.nome unidade,
                                          d.*
                                    FROM cidades c
                                            INNER JOIN regioes r ON r.id = c.id_regiao
                                            INNER JOIN unidades u ON u.id = c.id_unidade
                                            LEFT JOIN detalhe_cidades d ON d.id_cidade = c.id
                                    WHERE c.id = '$id_cidade'");
        $row = mysqli_fetch_assoc($sql);

                $atualizacao = empty($row['updated']) ? 'Criado: '.date('d/m/Y',strtotime($row['created'])).'' : 'Atualizado: '.date('d/m/Y',strtotime($row['updated'])).'';

                $html .= '<div class="estrutura">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Detalhes da Cidade: '.$row['cidade'].'</th>
                                        <th>'.$atualizacao.'</th>
                                    </tr>
                                </thead>
                            </table>
                          </div>';

                $html .= '<ul class="list-unstyled">
                                 <li><strong>Hospital:</strong> '.$row['hospital'].'</li>
                                 <li><strong>Delegacia:</strong> '.$row['delegacia'].'</li>                                 
                                 <li><strong>Hotel GE:</strong> '.$row['hotel_ge'].'</li>
                                 <li><strong>Geolocalização Hospedagem GE:</strong> '.$row['geolocalizacao_hospedagem_ge'].'</li>
                                 <li><strong>Endereço Hospedagem GE:</strong> '.$row['endereco_hospedagem_ge'].'</li>
                                 <li><strong>Hotel Efetivo:</strong> '.$row['hotel_efetivo'].'</li>
                                 <li><strong>Nome Prefeito:</strong> '.$row['nome_prefeito'].'</li>
                                 <li><strong>Residência Prefeito:</strong> '.$row['residencia_prefeito'].'</li>
                                 <li><strong>Partido Político:</strong> '.$row['partido_politico'].'</li>
                                 <li><strong>Emprego Veículo Especial:</strong> '.$row['emprego_veiculo'].'</li>
                                 <li><strong>Operadora Telefônica:</strong> '.$row['operadora_telefonica'].'</li>
                                 <li><strong>Principais Rodovias:</strong> '.$row['rodovia'].'</li>
                                 <li><strong>Facções:</strong> '.$row['faccao'].'</li>
                                 <li><strong>Obras Realizadas GE:</strong> '.$row['obra_ge'].'</li>
                                 <li><strong>CPR da Região:</strong> '.$row['cpr_regiao'].'</li>
                                 <li><strong>CIPE da Região:</strong> '.$row['cipe_regiao'].'</li>
                                 <li><strong>Bombeiro da Região:</strong> '.$row['bombeiro_regiao'].'</li>
                               </ul>';


                    $html .= '<div class="sub-estrutura">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Posto/Graduação</th>
                                            <th>Instituição</th>
                                            <th>Efetivo</th>
                                            <th>Matrícula</th>
                                            <th>Tipo</th>
                                        </tr>
                                    </thead>
                                    <tbody>';

                                    
            $sql = mysqli_query($conn,"SELECT e.nome efetivo,e.code,p.sigla,
                                                i.nome instituicao,et.nome tipo  
                                        FROM missoes m
                                                INNER JOIN missao_efetivos me ON me.id_missao = m.id
                                                INNER JOIN efetivos e ON e.id = me.id_efetivo
                                                INNER JOIN posto_grads p ON p.id = id_posto_grad
                                                INNER JOIN efetivo_tipos et ON et.id = me.id_tipo
                                                INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                        WHERE m.id = '$id_missao'");

                while($row = mysqli_fetch_assoc($sql)){

                    $html .= '<tr>
                                <td>'.$row['sigla'].'</td>
                                <td>'.$row['instituicao'].'</td>
                                <td>'.$row['efetivo'].'</td>
                                <td>'.$row['code'].' metros</td>
                                <td>'.$row['tipo'].'</td>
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
    $dompdf->stream("Impressão Completa Precursão.pdf", array("Attachment"=>0));