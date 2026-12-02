<?php
    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';    

    $id_os = $_GET['id'];

    function osSinistro($conn,$id_os){
        $sql = mysqli_query($conn,"SELECT s.observacao,s.sinistro,s.created data_sinistro,e.nome efetivo,
                                            pg.sigla,v.placa,v.modelo,oso.numero_os,s.situacao,
                                            oso.id_usuario_sistema,oso.created data_os,v.id_pertence
                                    FROM ordem_servico_sinistros oso
                                            INNER JOIN sinistros s ON s.id = oso.id_sinistro
                                            INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
                                            INNER JOIN veiculos v ON v.id = s.id_veiculo
                                            INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                            INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                            INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE oso.id = '$id_os'");
        $row = mysqli_fetch_assoc($sql);
        $dados = '<table>
                        <tr>
                           <th>Veículo:</th>
                           <th>Motorista:</th>
                           <th>Data:</th>
                         </tr>
                        <tr>
                           <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                           <td>'.$row['sigla'].' - '.$row['efetivo'].'</td>                           
                           <td>'.date('d/m/Y',strtotime($row['data_sinistro'])).'</td>
                        </tr>
                        <tr>
                           <th colspan="3">Sinistro:</th>
                        </tr>
                        <tr>
                           <td colspan="3">'.$row['observacao'].'</td>
                        </tr>
                 </table>';

            $dados .= osChefeOperacoes($conn,$row['id_usuario_sistema'],$row['data_os']);

            $dados .= $row['id_pertence'] == 1 ? bodyOsFrota($conn,$id_os) : bodyOsLocado($conn,$id_os);

        return $dados;
    }
    //#############################################################################################################  

    function osRevisao($conn,$id_os){
        $sql = mysqli_query($conn,"SELECT osr.observacao,v.placa,v.modelo,osr.numero_os,osr.situacao,
                                            osr.id_usuario_sistema,osr.created data_os,v.id_pertence,
                                            osr.tipo
                                    FROM ordem_servico_revisoes osr
                                            INNER JOIN veiculos v ON v.id = osr.id_veiculo
                                    WHERE osr.id = '$id_os'");
        $row = mysqli_fetch_assoc($sql);
        $dados = '<table>
                    <thead>
                        <tr>
                          <th>Placa</th>
                          <th>Modelo</th>
                          <th>Tipo</th>
                          <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                          <td>'.$row['placa'].'</td>
                          <td>'.$row['modelo'].'</td>
                          <td>'.$row['tipo'].'</td>
                          <td>'.date('d/m/Y',strtotime($row['data_os'])).'</td>
                        </tr>
                    </tbody>
                 </table>';

            $dados .= osChefeOperacoes($conn,$row['id_usuario_sistema'],$row['data_os']);

            $dados .= $row['id_pertence'] == 1 ? bodyOsFrota($conn,$id_os) : bodyOsLocado($conn,$id_os);

        return $dados;

    }

    //#############################################################################################################
    function bodyOsLocado($conn,$id_os){
         $sql = mysqli_query($conn,"SELECT os.*,e.nome,pg.sigla FROM os_oficina_avalicoes os
                                           INNER JOIN efetivos e ON e.id = os.id_efetivo
                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE os.id_os_oficina = '$id_os'");
         $row1 = mysqli_fetch_assoc($sql);
            
         $sql = mysqli_query($conn,"SELECT os.*,e.nome,pg.sigla FROM os_locado_controles os
                                           INNER JOIN efetivos e ON e.id = os.id_efetivo
                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE os.id_os_oficina = '$id_os'");
         $row2 = mysqli_fetch_assoc($sql);
           
         $sql = mysqli_query($conn,"SELECT os.*,e.nome,pg.sigla FROM os_locado_conclusoes os
                                           INNER JOIN efetivos e ON e.id = os.id_efetivo
                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE os.id_os_oficina = '$id_os'");
         $row3 = mysqli_fetch_assoc($sql);    
         
         $descricao1 = empty($row1['descricao']) ? 'SEM DESCRIÇÃO' : $row1['descricao'];
         $descricao2 = empty($row2['descricao']) ? 'SEM DESCRIÇÃO' : $row2['descricao'];
         $descricao3 = empty($row3['descricao']) ? 'SEM DESCRIÇÃO' : $row3['descricao'];

             $dados = '<h3>AVALIAÇÃO TÉCNICA DA OFICINA</h3>
                            <table>
                                <tr>
                                    <th>Grad/Nome:</th>
                                    <th>Data:</th>
                                    <th>Providências:</th>
                                </tr>                    
                                <tr>
                                    <td>'.$row1['sigla'].' - '.$row1['nome'].'</td>
                                    <td>'.date('d/m/Y',strtotime($row1['data'])).'</td>
                                    <td>'.$row1['encaminhamento'].'</td>
                                </tr>
                                <tr>
                                    <th colspan="3">Descrição:</th>
                                </tr>
                                 <tr>
                                    <td colspan="3">'.$descricao1.'</td>
                                </tr>
                            </table>
                       <h3>CONTROLE ADMINISTRATIVO</h3>
                           <table>
                                <tr>
                                    <th>Grad/Nome:</th>
                                    <th>Data:</th>
                                    <th>Encaminhamento:</th>
                                </tr>                    
                                <tr>
                                    <td>'.$row2['sigla'].' - '.$row2['nome'].'</td>
                                    <td>'.date('d/m/Y',strtotime($row2['data'])).'</td>
                                    <td>'.$row2['encaminhamento'].'</td>
                                </tr>
                                <tr>
                                    <th colspan="3">Descrição:</th>
                                </tr>
                                 <tr>
                                    <td colspan="3">'.$descricao2.'</td>
                                </tr>
                            </table>
                      <h3>AVALIAÇÃO DE RETORNO DA CONTRATADA</h3>
                           <table>
                                <tr>
                                    <th>Grad/Nome:</th>
                                    <th>KM:</th>
                                    <th>Data:</th>
                                </tr>                    
                                <tr>
                                    <td>'.$row3['sigla'].' - '.$row3['nome'].'</td>
                                    <td>'.$row3['km'].'</td>
                                    <td>'.date('d/m/Y',strtotime($row3['data'])).'</td>
                                </tr>
                                <tr>
                                    <th colspan="3">Descrição:</th>
                                </tr>
                                 <tr>
                                    <td colspan="3">'.$descricao3.'</td>
                                </tr>
                            </table>';        

        return $dados;
    }

    //#############################################################################################################
    function bodyOsFrota($conn,$id_os){        
         $sql = mysqli_query($conn,"SELECT os.*,e.nome,pg.sigla FROM os_frota_avalicoes os
                                           INNER JOIN efetivos e ON e.id = os.id_efetivo
                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE os.id_os_oficina = '$id_os'");
         $row1 = mysqli_fetch_assoc($sql);
            
         $sql = mysqli_query($conn,"SELECT os.*,e.nome,pg.sigla FROM os_frota_controles os
                                           INNER JOIN efetivos e ON e.id = os.id_efetivo
                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE os.id_os_oficina = '$id_os'");
         $row2 = mysqli_fetch_assoc($sql);
            
         $sql = mysqli_query($conn,"SELECT os.*,e.nome,pg.sigla FROM os_frota_conclusoes os
                                           INNER JOIN efetivos e ON e.id = os.id_efetivo
                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE os.id_os_oficina = '$id_os'");
         $row3 = mysqli_fetch_assoc($sql);
            
         $dados = '<h3>AVALIAÇÃO TÉCNICA DA OFICINA</h3>
                            <table>
                                <tr>
                                    <th>Grad/Nome:</th>
                                    <th>Data:</th>
                                    <th>Providências:</th>
                                </tr>                    
                                <tr>
                                    <td>'.$row1['sigla'].' - '.$row1['nome'].'</td>
                                    <td>'.date('d/m/Y',strtotime($row1['data'])).'</td>
                                    <td>'.$row1['encaminhamento'].'</td>
                                </tr>
                                <tr>
                                    <th>Descrição:</th>
                                    <td>'.$row1['descricao'].'</td>
                                </tr>
                            </table>
                       <h3>CONTROLE DO ALMOXARIFADO</h3>
                           <table>
                                <tr>
                                    <th>Grad/Nome:</th>
                                    <th>SMV:</th>
                                    <th>Data:</th>
                                </tr>                    
                                <tr>
                                    <td>'.$row2['sigla'].' - '.$row2['nome'].'</td>
                                    <td>'.$row2['smv'].'</td>
                                    <td>'.date('d/m/Y',strtotime($row2['data'])).'</td>
                                </tr>
                                <tr>
                                    <th>Peças Utilizadas:</th>
                                    <td>'.$row1['descricao'].'</td>
                                </tr>
                            </table>
                      <h3>AVALIAÇÃO DE RETORNO DA CONTRATADA</h3>
                           <table>
                                <tr>
                                    <th>Grad/Nome:</th>
                                    <th>N. Fiscal Pç. n°:</th>
                                    <th>Data:</th>
                                </tr>                    
                                <tr>
                                    <td>'.$row3['sigla'].' - '.$row3['nome'].'</td>
                                    <td>'.$row3['fiscal_pc'].'</td>
                                    <td>'.date('d/m/Y',strtotime($row3['data'])).'</td>
                                </tr>
                                <tr>
                                    <th>Valor:</th>
                                    <th>N. Fiscal Sv. n°:</th>
                                    <th>KM:</th>
                                </tr>                    
                                <tr>
                                    <td>'.$row3['valor'].'</td>
                                    <td>'.$row3['fiscal_sv'].'</td>
                                    <td>'.$row3['km'].'</td>
                                </tr>
                                <tr>
                                    <th>Descrição:</th>
                                    <td>'.$row3['descricao'].'</td>
                                </tr>
                            </table>';

        return $dados;
    }   

    //#############################################################################################################
    function osChefeOperacoes($conn,$id_usuario_sistema,$data_os){
        $sql = mysqli_query($conn,"SELECT e.nome efetivo,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE e.id = '$id_usuario_sistema'");
        $row = mysqli_fetch_assoc($sql);
        $dados = '<h3>CHEFEE DE OPERAÇÕES</h3>
                     <table>
                    <thead>
                       <tr>
                         <th>Chefe Operações</th>
                         <th>Data</th>
                       </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">'.$row['sigla'].' - '.$row['efetivo'].'</td>
                            <td class="text-center">'.date('d/m/Y',strtotime($data_os)).'</td>
                        </tr>
                   </tbody>
                </table>';

        return $dados;
    }

    //#############################################################################################################

    $html = '<style>
              * {
                    margin: 0;
                    padding: 0;
                    border: 0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size:12px;
                }
                .container {
                    padding: 10px 10px 280px 10px;
                    border: 2px solid black;
                    margin: 20px;
                }
                .header {
                    margin-top: 30px;
                    margin-bottom: 30px;
                    text-align: center;
                }
                table {
                        width: 90%;
                        border-collapse: collapse;
                        margin: auto;
                }
                table th{
                        border: 1px solid #CCC;
                        text-align: left;
                        padding: 3px;
                        background: #CCC;
                }
                table td{
                        border: 1px solid #CCC;
                        text-align: left;
                        padding: 3px;
                }
                h3 {
                    text-align: center;
                    margin: 10px 0 10px 0;
                }
                .footer {
                    position: fixed;
                    bottom:50px;
                    right: 30px;
                    text-align: center;
                }
                .footer p {
                    font-size: 10px;
                }
             </style>';

    $html .= '<div class="container">';
    
        $sql = mysqli_query($conn,"SELECT numero_os FROM ordem_servico_sinistros
                                WHERE id = '$id_os'");
        $row = mysqli_fetch_assoc($sql);
        $numero_os = $row['numero_os'];    

    $html .= '<div class="header">
                    <h4>
                        Casa Militar do Governador<br>
                        Diretoria de Transportes
                    </h4>
                    <h3>
                        ORDEM DE SERVIÇO n° DT-'.$numero_os.'/'.date('Y').'
                    </h3>

              </div>'; 

    $html .= osSinistro($conn,$id_os);

    $html .= '<div class="footer">
                <p>________________________________________________</p>
                <p>ASSINATURA DO COORDENADOR DE FROTA</p>
             </div>';

    $html .= '</div>';

    use Dompdf\Dompdf;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait'); //portrait,landscape
    $dompdf->render();
    $dompdf->stream('Ordem de Serviço Oficina',["Attachment"=>false]);
?>