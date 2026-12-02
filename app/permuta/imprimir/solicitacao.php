<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';  

    $id_permuta = $_GET['id'];   

    $sql = mysqli_query($conn,"SELECT * FROM efetivo_lista_permuta
                               WHERE id = '$id_permuta'");
    $row = mysqli_fetch_assoc($sql);

    $autorizacao = $row['autorizacao'] == 1 ? '<span style="color:#2E8B57">PERMUTA AUTORIZADA</span>' : '<span style="color:#FF0000">PERMUTA NÃO AUTORIZADA</span>';

                $sql0 = mysqli_query($conn,"SELECT e.code,e.nome,pg.sigla,d.nome diretoria FROM efetivos e
                                                   INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                   INNER JOIN diretorias d ON d.id = e.id_diretoria
                                            WHERE e.id = '".$row['id_permutado']."'");
                $row0 = mysqli_fetch_assoc($sql0);
                $code_permutado = $row0['code'];
                $permutado = $row0['sigla'].' - '.$row0['nome'];
                $diretoria = $row0['diretoria'];
            
               $sql0 = mysqli_query($conn,"SELECT e.code,e.nome,pg.sigla FROM efetivos e
                                                   INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                            WHERE e.id = '".$row['id_permutante']."'");
                $row0 = mysqli_fetch_assoc($sql0);
                $code_permutante = $row0['code'];
                $permutante = $row0['sigla'].' - '.$row0['nome'];
    

    $html = '<style>
                * {
                    margin: 0;
                    padding: 0;
                    border: 0;
                    font-family: Arial, Helvetica, sans-serif;
                  }
                    .container {
                         padding: 30px;
                    }
                    .header {
                        text-align: center;
                        margin-bottom: 100px;
                        font-weight: bold;
                        padding: 5px;
                    }
                     p {
                        font-size: 18px;
                        text-align: justify;
                        text-indent: 50px;
                     }
                    .location {
                        margin-top: 50px;
                        margin-left: 510px;
                    } 
                    .footer {
                        margin-top: 80px;
                    }  
                    .assinatura {
                        margin-top: 50px;
                    }
                    .description_footer {
                        position: fixed;
                        bottom: 20px;
                        width: 300px
                    }
                    .description_footer p {
                        font-size: 10px;
                        color: red;
                    }
            </style>';

    $html .= '<div class="container">';

    $html .= '<div class="header">
                    <img src="distintivo.jpg"  widht="80" height="80"><br>
                    CASA MILITAR DO GOVERNADOR - CMG <br>
                    DIRETORIA DE '.$diretoria.' <br><br>
                    <h3>SOLICITAÇÃO DE PERMUTA DE SERVIÇO</h3> 
                </div>';

    $html .= '<div class="body">
                    <p>Eu, <strong><span class="permutado">'.$permutado.'</span></strong>, matrícula <strong><span class="code-permutado">'.$code_permutado.'</span></strong>,
                            devidamente escalado para o serviço do dia <strong><span id="data-permutado">'.date('d/m/Y',strtotime($row['data_escalado'])).'</span></strong>. Venho através deste solicitar a Vossa Senhoria a autorização para permutar
                            o serviço com <strong><span id="permutante">'.$permutante.'</span></strong>, matrícula <strong><span id="code-permutante">'.$code_permutante.'</span></strong>, escalado no dia <strong><span id="data-permutante">'.date('d/m/Y',strtotime($row['data_permutante'])).'</span></strong>, por motivo de <strong><span id="motivo-permutado">'.$row['motivo'].'</span></strong>.</p>
              </div>';

    $html .= '<div class="location">
                    <p>Salvador, '.date('d/m/Y',strtotime($row['created'])).'</p>
              </div>';

    $html .= '<div class="footer">
                    <p>PERMUTADO: '.$permutado.'</p>
                    <p>PERMUTANTE: '.$permutante.'</p>
              </div>';

    $html .= '<div class="assinatura">
                    <p>Autorização da Diretoria: '.$autorizacao.'</p>
              </div>';

              $sql = mysqli_query($conn,"SELECT e.nome,pg.sigla,eap.autorizacao FROM efetivo_autorizacao_permutas eap   
                                                INNER JOIN efetivos e ON e.id = eap.id_usuario_sistema
                                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                         WHERE id_permuta = '$id_permuta'");
             $row = mysqli_fetch_assoc($sql);
             $usuario_autorizacao = $row['sigla'].' - '.$row['nome'];
             $autorizacao = $row['autorizacao'] == 1 ? 'DEFERIDO por: '.$usuario_autorizacao : 'INDEFERIDO por: '.$usuario_autorizacao;

    $html .= '<div class="description_footer">
                    <p>'.$autorizacao.'</p>
              </div>';

    $html .= '</div>';


    use Dompdf\Dompdf;
    use Dompdf\Options;
    $options = new Options();
    $options->set('chroot',realpath(''));
    $dompdf = new DOMPDF($options);  //if you use namespaces you may use new \DOMPDF()
    $dompdf->loadHtml($html);
    $dompdf->render();
    $dompdf->stream("Solicitação de Permuta de Serviço", array("Attachment"=>0));
?>