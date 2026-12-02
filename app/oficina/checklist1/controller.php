<?php

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['list-car'])){

        $query = empty($_GET['search']) ? 'ORDER BY cm.id DESC' : 'WHERE (v.placa LIKE "%'.$_GET['search'].'%" OR v.modelo LIKE "%'.$_GET['search'].'%") ORDER BY cm.id DESC';

        $sql = mysqli_query($conn,"SELECT cm.id,cm.created,v.placa,v.modelo,e.nome efetivo,pg.sigla 
                                   FROM checklist_motoristas cm
                                          INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                          INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   $query");
            $dados = '';

        if(mysqli_num_rows($sql) <= 0){

        }else{
            while($row = mysqli_fetch_assoc($sql)){
                $dados .= '<tr>
                              <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                              <td>'.$row['sigla'].' - '.$row['efetivo'].'</td>
                              <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                              <td>
                                 <a href="#" class="btn btn-info btn-sm btn-views-details" data-id="'.$row['id'].'">VISUALIZAR</a>
                              </td>
                           </tr>';
            }
        }
    }

    //#########################################################################################################
    if(isset($_GET['views-details-checklist'])){

        $id_checklist = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT cm.id,cm.created,v.placa,v.modelo,e.nome efetivo,pg.sigla,
                                          d.nome diretoria,cm.foto_veiculo,km.id id_km,cm.observacao
                                   FROM checklist_motoristas cm
                                          INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                          INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                          INNER JOIN diretorias d ON d.id = e.id_diretoria
                                   WHERE cm.id = '$id_checklist'");
        $row = mysqli_fetch_assoc($sql);
        $dados['fotos'] = '';
        $observacaoCheckList = empty($row['observacao']) ? 'Sem Observação' : $row['observacao'];

        if(!empty($row['foto_veiculo'])){
                $fotos = explode(',',$row['foto_veiculo']);    
                
                $dados['fotos'] = $fotos;
                $dados['id_km_veiculo'] = $row['id_km'];
                
            /* foreach ($foto_veiculo as $key => $value) {
                $dados['photo'] .= '<div class="col-xs-12 col-sm-12 col-md-12"><img class="img-responsive thumbnail" src="app/carga_veiculo/foto_veiculo/'.$row['id_km'].'/'.$value.'" alt=""></div>';            
            } */
        } 
        
        $sql0 = mysqli_query($conn,"SELECT observacao FROM sinistros 
                                    WHERE id_km_veiculo = '".$row['id_km']."'
                                    AND situacao = 0");
        if(mysqli_num_rows($sql0) <= 0){
            $observacao = 'Sem Relato';
            $data = '';
        }else{
            $row0 = mysqli_fetch_assoc($sql0);
            $observacao = $row0['observacao'];
            $data = date('d/m/Y',strtotime($row0['created']));
        }
        
        
        $dados['dados'] = '<div class="form-group col-md-12">
                                <label class="text-danger">Veículo:</label>
                                <h6><strong>'.$row['placa'].' - '.$row['modelo'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Motorista:</label>
                                <h6><strong>'.$row['sigla'].' - '.$row['efetivo'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Diretoria:</label>
                                <h6><strong>'.$row['diretoria'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Observação CheckList:</label>
                                <p><strong>'.$observacaoCheckList.'</strong></p>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Descrição Avaria:</label>
                                <label class="text-info">'.$data.'</label>
                                <p><strong>'.$observacao.'</strong></p>
                            </div>';

    }

    echo json_encode($dados);
?>