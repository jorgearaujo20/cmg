<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';    

    $id_os = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT * FROM ordem_servicos WHERE id = '$id_os'");
    $row = mysqli_fetch_assoc($sql);

    $sql_os = mysqli_query($conn,"SELECT data FROM lista_motorista_veiculo_os
                                  WHERE id_os = '$id_os' GROUP BY data");
    
    $sql_cid = mysqli_query($conn,"SELECT nome FROM cidades
                                   WHERE id = '".$row['id_cidade']."'");
    $row_cid = mysqli_fetch_assoc($sql_cid);

    //#####################################################################################
    function diaDaSemana($data){
        $data_1 = date('d/m/Y',strtotime($data));
        $dia = date('D',strtotime($data));
    
        $semana = ['Sun'=>'Domingo','Mon'=>'Segunda','Tue'=>'Terça','Wed'=>'Quarta','Thu'=>'Quinta','Fri'=>'Sexta','Sat'=>'Sábado'];
    
        return $data_1.' - (<span class="text-danger">'.$semana[$dia].'</span>)';
    }

    //#####################################################################################
    function efetivoDaOsOficina($grad,$nome){ 
    
        switch ($grad) {
            case 7:
                $posto_nome = $nome.' - SUB TEN';
                break;
            case 8:
                $posto_nome = $nome.' - SGT';
                break;
            case 9:
                $posto_nome = $nome.' - CB';
                break;
            case 10:
                $posto_nome = $nome.' - SD';
                break;
            default:
                $posto_nome = $nome.' - CIVIL';
                break;
        }
    
        return $posto_nome;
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
                        padding: 3px;
                     }
                table td{
                        border: 1px solid #CCC;
                        text-align: center;
                        padding: 3px;
                     }
                 .primeira {
                    position: relative;
                    
                 }
                 .segunda {
                    position: relative;                    
                    top: 20px;
                    height: 80px;
                 }
                 .terceira {
                    position: relative;                    
                    top: 50px;   
                }
                .quarta {
                    position: relative;                    
                    top: 70px;   
                }
                .quinta {
                    position: relative;                    
                    top: 100px;   
                }
                 .table-1 {
                    position: absolute;
                    left: 0; 
                    width: 45%  
                }
                 .table-2 {
                    position: absolute;
                    right: 0;
                    width: 45%;   
                }
                .cabecalho {
                    margin-top: 30px;
                    margin-bottom: 30px;
                }
                .footer {
                    position: fixed;
                    left: 260px;
                    bottom: 80px;
                    text-align: center;
                }
            </style>';

    $html .= '<div class="container">';

    $html .= '<div class="cabecalho">

                    <h4>
                        Casa Militar do Governador<br>
                        Diretoria de Transportes
                    </h4>
                    <h3>
                        ORDEM DE SERVIÇO n° DT-'.$row['numero_ordem'].'/'.date('Y').'
                    </h3>

              </div>';    

    $html .= '<div class="primeira">
                <table>
                    <tr>
                        <th>Objetivo da Missão:</th>
                        <td>'.$row['objetivo'].'</td>
                    </tr>
                    <tr>
                        <th>Cidade da Missão:</th>
                        <td>'.$row_cid['nome'].'</td>
                    </tr>
                    <tr>
                        <th>Local de Apresentação:</th>
                        <th>Horário de Saída do(s) Motorista(s) para Missão:</th>                        
                    </tr>
                    <tr>
                        <td>'.$row['local_apresentacao'].'</td>
                        <td>'.$row['horario_saida'].'</td>
                    </tr>
                </table>                    
             </div>';

    $voo_inicio = $row['voo_inicio'] != '<tr>
                                            <th>Voo</th>
                                            <td>'.$row['voo_inicio'].'</td>
                                        </tr>' ? '' : '';
    $voo_fim = $row['voo_fim'] != '<tr>
                                        <th>Voo</th>
                                        <td>'.$row['voo_fim'].'</td>
                                    </tr>' ? '' : '';

    $html .= '<div class="segunda">
                <div class="table-1">
                    <table>
                        <tr style="background-color:#CCC">
                            <th colspan="2">Início da Missão</th>
                        </tr>
                        <tr>
                                <th>Data(Dia)</th>
                                <td>'.date('d/m/Y',strtotime($row['data_inicio'])).'</td>
                        </tr>
                        <tr>
                                <th>Horário</th>
                                <td>'.$row['horario_inicio'].'</td>
                        </tr>
                        <tr>
                                <th>Local</th>
                                <td>'.$row['local_inicio'].'</td>
                        </tr>
                        '.$voo_inicio.'
                    </table>
                </div>
                
                <div class="table-2">
                    <table>
                        <tr style="background-color:#CCC">
                            <th colspan="2">Término da Missão</th>
                        </tr>
                        <tr>
                                <th>Data(Dia)</th>
                                <td>'.date('d/m/Y',strtotime($row['data_fim'])).'</td>
                        </tr>
                        <tr>
                                <th>Horário</th>
                                <td>'.$row['horario_fim'].'</td>
                        </tr>
                        <tr>
                                <th>Local</th>
                                <td>'.$row['local_fim'].'</td>
                        </tr>
                        '.$voo_fim.'
                    </table>
                </div>
             </div>';

    $html .= '<div class="terceira">
                 <table>
                    <tr style="background-color:#CCC">
                        <th>Solicitante</th>
                        <th>Referência do Documento de Solicitação</th>                        
                    </tr>
                    <tr>
                        <td>'.$row['solicitante'].'</td>
                        <td>'.$row['referencia_doc'].'</td>                        
                    </tr>
                </table>
              </div>';

    $html .= '<div class="quarta">
                 <ul style="list-style: none;padding:5px;">';
            while($row_os = mysqli_fetch_assoc($sql_os)){

                $sql0 = mysqli_query($conn,"SELECT v.placa,v.modelo,e.nome efetivo,e.id_posto_grad,lmvo.data,
                                                   lmvo.id_veiculo,lmvo.id_efetivo,lmvo.id 
                                            FROM lista_motorista_veiculo_os lmvo
                                                    LEFT JOIN veiculos v ON v.id = lmvo.id_veiculo
                                                    LEFT JOIN efetivos e ON e.id = lmvo.id_efetivo
                                            WHERE lmvo.data = '".$row_os['data']."' AND lmvo.id_os = '$id_os'");

    $html .= '<li><label style="margin-left:50px;color:red;">'.diaDaSemana($row_os['data']).'</label>
                  <table class="table table-hover" style="font-size:12px;margin:10px 0 10px 0;">
                    <thead>
                        <tr>
                          <th class="text-center">Motorista</th>
                          <th class="text-center">Veículo</th>
                        </tr>
                    </thead>
                  <tbody>'; 
                  
            while($row0 = mysqli_fetch_assoc($sql0)){

                $motorista = $row0['id_efetivo'] == '' ? '<span style="color:red;">SEM MOTORISTA</span>':efetivoDaOsOficina($row0['id_posto_grad'],$row0['efetivo']);
                $veiculo = $row0['id_veiculo'] == '' ? '<span style="color:red;">SEM VEÍCULO</span>':$row0['placa'].' - '.$row0['modelo'];

                $html .= '<tr>
                            <td class="text-left">'.$motorista.'</td>
                            <td class="text-center">'.$veiculo.'</td>
                         </tr>';
            }

            $html .= '</tbody>
                    </table>
                </li>';
         }
    $html .= '</ul>
            </div>';

        $coordenador = empty($row['coordenador']) ? 'Sem Informações' : $row['coordenador'];
        $observacao = empty($row['observacao']) ? 'Sem Informações' : $row['observacao'];

    $html .= '<div class="quinta">
                 <table>
                    <tr style="background-color:#CCC">
                        <th>Coordenador</th>
                        <th>Observação</th>                        
                    </tr>
                    <tr>
                        <td>'.$coordenador.'</td>
                        <td>'.$observacao.'</td>                        
                    </tr>
                </table>
            </div>';

    $html .= '<div class="footer">
                 <p>André Máximo Braga Horácio - Maj PM<br>
                 Diretor de Transportes</p>
              </div>';

    $html .= '</div>';//container
    

    use Dompdf\Dompdf;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait'); //portrait,landscape
    $dompdf->render();
    $dompdf->stream('Ordem de Serviço '.$row['numero_ordem'],["Attachment"=>false]);
?>