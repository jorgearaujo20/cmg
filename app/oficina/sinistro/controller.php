<?php
    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');


    //#############################################################
    //##################### REQUISÕES GET #########################
    //#############################################################
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        //#########################################
        if(isset($_GET['lista-sinistro'])){

            $query = !empty($_GET['pesquisa']) ? "WHERE s.acidente = 1 AND (v.placa LIKE '%".$_GET['pesquisa']."%' OR v.modelo LIKE '%".$_GET['pesquisa']."%')" : "WHERE s.acidente = 1 ORDER BY s.id DESC LIMIT 20";

            $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,s.id id_sinistro,s.created
                                       FROM veiculos v
                                              INNER JOIN sinistros s 
                                                    ON s.id_veiculo = v.id
                                       $query");
                $dados = '';
            if(mysqli_num_rows($sql) == 0){
                $dados = '<tr><td colspan="2" class="text-danger text-center">Sem veículo no sinistro!</td></tr>';
            }else{
                while($row = mysqli_fetch_assoc($sql)){
                    $dados .= '<tr>
                                  <td class="text-left">'.$row['placa'].' '.$row['modelo'].'</td>
                                  <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                  <td class="text-center">
                                        <a href="#" class="btn btn-info btn-visual-sinistro" data-id="'.$row['id_sinistro'].'">Detalhes</a>
                                  </td>
                               </tr>';
                }
            }

        }
        //#######################################################
        if(isset($_GET['visual-sinistro'])){
            
            $sql = mysqli_query($conn,"SELECT s.anexo_doc,s.created data_sinistro,
                                              km.km_chegada,km.created data_chegada,
                                              v.placa,v.modelo,e.nome efetivo 
                                       FROM sinistros s
                                              INNER JOIN km_veiculos km
                                                    ON km.id = s.id_km_veiculo
                                              INNER JOIN veiculos v
                                                    ON v.id = s.id_veiculo
                                              INNER JOIN missao_motoristas mm
                                                    ON mm.id_km_veiculo = km.id
                                              INNER JOIN efetivos e 
                                                    ON e.id = mm.id_efetivo
                                      WHERE s.id = '".$_GET['id']."'");
            $row = mysqli_fetch_assoc($sql);

            $dados = '<dt class="col-sm-4">Veículo:</dt>
                      <dd class="col-sm-8">'.$row['placa'].' '.$row['modelo'].'</dd>
                      <dt class="col-sm-4">Km Chegada:</dt>
                      <dd class="col-sm-8">'.$row['km_chegada'].'</dd>
                      <dt class="col-sm-4">Data Chegada:</dt>
                      <dd class="col-sm-8">'.date('d/m/Y',strtotime($row['data_chegada'])).'</dd>
                      <dt class="col-sm-4">Data Sinistro:</dt>
                      <dd class="col-sm-8">'.date('d/m/Y',strtotime($row['data_sinistro'])).'</dd>
                      <dt class="col-sm-4">Motorista:</dt>
                      <dd class="col-sm-8">'.$row['efetivo'].'</dd>';
        }

    }

    //#############################################################
    //##################### REQUISÕES POST #########################
    //#############################################################
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {



    }


    echo json_encode($dados);
?>