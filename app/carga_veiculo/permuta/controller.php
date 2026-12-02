<?php

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';
    include_once '../../../lib/lib_upload_img_resize.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];


//################################ list exchange all ###################################################
    if(isset($_GET['lista-permuta-geral'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY elp.id DESC LIMIT 10' : 'AND (e.nome LIKE "%'.$_GET['pesquisa'].'%")';
        $dados['alert_aceitacao'] = '';
        
        $sql = mysqli_query($conn,"SELECT elp.id,elp.data_escalado,e.nome,pg.sigla,elp.ciente,
                                          elp.data_permutante,elp.solicitacao,elp.autorizacao 
                                   FROM efetivo_lista_permuta elp
                                          INNER JOIN efetivos e ON e.id = elp.id_permutado
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE elp.id_permutado = '$id_usuario_sistema' $query");
            $dados['lista'] = '';
    if(mysqli_num_rows($sql) > 0){

        while($row = mysqli_fetch_assoc($sql)){
               
            if($row['solicitacao'] == 0 && $row['autorizacao'] == 0){
                $solicitacao ='bg-warning';
            }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 0){
                $solicitacao ='bg-info';
            }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 1){
                $solicitacao ='bg-success';
                mysqli_query($conn,"UPDATE efetivo_lista_permuta SET 
                                            ciente_permutado = 1
                                    WHERE id = '".$row['id']."'");
            }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 2){
                $solicitacao ='bg-danger';
                mysqli_query($conn,"UPDATE efetivo_lista_permuta SET 
                                        ciente_permutado = 1
                                 WHERE id = '".$row['id']."'");
            }elseif($row['solicitacao'] == 2 && $row['autorizacao'] == 0){
                $solicitacao ='bg-danger';
                mysqli_query($conn,"UPDATE efetivo_lista_permuta SET 
                                        ciente_permutado = 1
                                 WHERE id = '".$row['id']."'");
            } 
            
            $dados['id'] = $row['id'];

            //data-tipo="1" usuario é o permutado
            $dados['lista'] .= '<a href="#" class="list-group-item list-group-item-action mb-1 
                                   btn-visual '.$solicitacao.'" data-id="'.$row['id'].'" data-tipo="1">
                                    <div class="d-flex justify-content-between">                                        
                                        <p><strong><span>'.date('d/m/Y',strtotime($row['data_escalado'])).'</span> <span>'.date('d/m/Y',strtotime($row['data_permutante'])).'</span> <span>PERMUTADO</span></strong></p>
                                    </div>
                                </a>';
        }
    }

        $sql = mysqli_query($conn,"SELECT elp.id,elp.data_escalado,e.nome,pg.sigla,elp.ciente,
                                          elp.data_permutante,elp.solicitacao,elp.autorizacao 
                                   FROM efetivo_lista_permuta elp
                                          INNER JOIN efetivos e ON e.id = elp.id_permutado
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE elp.id_permutante = '$id_usuario_sistema' $query");
            
    if(mysqli_num_rows($sql) > 0){

        while($row = mysqli_fetch_assoc($sql)){
               
            if($row['solicitacao'] == 0 && $row['autorizacao'] == 0){
                $solicitacao ='bg-warning';
            }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 0){
                $solicitacao ='bg-info';
            }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 1){
                $solicitacao ='bg-success';
                mysqli_query($conn,"UPDATE efetivo_lista_permuta SET 
                                            ciente_permutante = 1
                                    WHERE id = '".$row['id']."'");
            }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 2){
                $solicitacao ='bg-danger';
                mysqli_query($conn,"UPDATE efetivo_lista_permuta SET 
                                            ciente_permutante = 1
                                    WHERE id = '".$row['id']."'");
            }elseif($row['solicitacao'] == 2 && $row['autorizacao'] == 0){
                $solicitacao ='bg-danger';
                mysqli_query($conn,"UPDATE efetivo_lista_permuta SET 
                                            ciente_permutante = 1
                                    WHERE id = '".$row['id']."'");
            } 
            
            $dados['alert_aceitacao'] = $row['solicitacao'] == 0 ? $row['sigla'].' - '.$row['nome'].' Solicita uma Permuta de serviço, ACEITAR?' : ''; //se "true" manda uma mensagem para usuario dizendo que tem uma permuta para aceitar
            $dados['id'] = $row['id'];

            //data-tipo="2" usuario é o permutante
            $dados['lista'] .= '<a href="#" class="list-group-item list-group-item-action mb-1 
                                   btn-visual '.$solicitacao.'" data-id="'.$row['id'].'" data-tipo="2">
                                    <div class="d-flex justify-content-between">                                        
                                        <p><strong><span>'.date('d/m/Y',strtotime($row['data_escalado'])).'</span> <span>'.date('d/m/Y',strtotime($row['data_permutante'])).'</span> <span>PERMUTANTE</span></strong></p>
                                    </div>
                                </a>';
        }

       }
    }
//############################# select call exchange ####################################################
if(isset($_GET['select-exchange-all'])){

    $sql0 = mysqli_query($conn,"SELECT id_diretoria FROM efetivos
                                WHERE id = '$id_usuario_sistema'");
    $row0 = mysqli_fetch_assoc($sql0);
            

    $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                      WHERE e.id_diretoria = '".$row0['id_diretoria']."'
                                      AND pg.id BETWEEN 5 AND 10
                                      ORDER BY e.nome ASC");
        $dados['effective'] = '<option value="">SELECIONE</option>';
        while($row = mysqli_fetch_assoc($sql)){            
            $dados['effective'] .= '<option value="'.$row['id'].'">'.$row['nome'].' - '.$row['sigla'].'</option>';
        }

}

//############################## register exchange ######################################################
if(isset($_POST['form-cad-permuta'])){

    $data_escalado = $_POST['data_escalado'];
    $data_permuta = $_POST['data_permuta'];
    $permutante = $_POST['permutante'];
    $motivo = $_POST['motivo'];

    mysqli_query($conn,"INSERT INTO efetivo_lista_permuta (id_permutado,data_escalado,id_permutante,data_permutante,motivo) 
                        VALUES ('$id_usuario_sistema','$data_escalado','$permutante','$data_permuta','$motivo')");

}

//################################ Request exchange ##########################################################
if(isset($_GET['solicitacao-permuta'])){

    $id_permuta = $_GET['id'];
    $solicitacao = $_GET['solic'];

    mysqli_query($conn,"UPDATE efetivo_lista_permuta SET
                               solicitacao = '$solicitacao'
                        WHERE id = '$id_permuta'");
}

//################################# View exchange #############################################################
if(isset($_GET['view-exchange'])){

    $id_permuta = $_GET['id'];
    $tipo = $_GET['tipo'];

    $sql = mysqli_query($conn,"SELECT * FROM efetivo_lista_permuta
                               WHERE id = '$id_permuta'");
    $row = mysqli_fetch_assoc($sql);

        $btn = '';

    if($row['solicitacao'] == 0 && $row['autorizacao'] == 0){
        $solicitacao ='<div class="alert alert-warning text-center">AGUARDANDO RESPOSTA PERMUTANTE</div>';
        $autorizacao ='<div class="alert alert-warning text-center">AGUARDANDO AUTORIZAÇÃO DIRETORIA</div>';
        $btn .= '<a href="#" class="btn btn-visual-edit" data-id="'.$id_permuta.'"><i class="fas fas fa-pencil-alt text-warning"></i></a><a href="#" class="btn btn-visual-del" data-id="'.$id_permuta.'"><i class="fas fas fa-trash text-danger"></i></a>';
    }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 0){
        $solicitacao ='<div class="alert alert-info text-center">PERMUTANTE ACEITOU</div>';
        $autorizacao ='<div class="alert alert-warning text-center">AGUARDANDO AUTORIZAÇÃO DIRETORIA</div>';
    }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 1){
        $solicitacao ='<div class="alert alert-success text-center">PERMUTANTE ACEITOU</div>';
        $autorizacao ='<div class="alert alert-success text-center">AUTORIZADO PELA DIRETORIA</div>';
        $btn .= '<a href="#" class="btn btn-visual-print" data-id="'.$id_permuta.'"><i class="fas fas fa-print text-info"></i></a>';
    }elseif($row['solicitacao'] == 1 && $row['autorizacao'] == 2){
        $solicitacao ='<div class="alert alert-success text-center">PERMUTANTE ACEITOU</div>';
        $autorizacao ='<div class="alert alert-danger text-center">NÃO AUTORIZADO PELA DIRETORIA</div>';
    }elseif($row['solicitacao'] == 2 && $row['autorizacao'] == 0){
        $solicitacao ='<div class="alert alert-danger text-center">PERMUTANTE NÃO ACEITOU</div>';
        $autorizacao ='';
    }
    
                $sql0 = mysqli_query($conn,"SELECT e.code,e.nome,pg.sigla FROM efetivos e
                                                   INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                            WHERE e.id = '".$row['id_permutado']."'");
                $row0 = mysqli_fetch_assoc($sql0);
                $code_permutado = $row0['code'];
                $permutado = $row0['sigla'].' - '.$row0['nome'];
            
               $sql0 = mysqli_query($conn,"SELECT e.code,e.nome,pg.sigla FROM efetivos e
                                                   INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                            WHERE e.id = '".$row['id_permutante']."'");
                $row0 = mysqli_fetch_assoc($sql0);
                $code_permutante = $row0['code'];
                $permutante = $row0['sigla'].' - '.$row0['nome'];
           
    $dados = ['solicitacao'=>$solicitacao,'autorizacao'=>$autorizacao,'data_escalado'=>date('d/m/Y',strtotime($row['data_escalado'])),'data_permutante'=>date('d/m/Y',strtotime($row['data_permutante'])),'motivo'=>$row['motivo'],'code_permutado'=>$code_permutado,'permutado'=>$permutado,'code_permutante'=>$code_permutante,'permutante'=>$permutante,'btn'=>$btn];
}

//#########################################  Editar Modal View data ##########################################################
if(isset($_GET['editar-permuta'])){

    $id_permuta = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT * FROM efetivo_lista_permuta
                               WHERE id = '$id_permuta'");
    $dados = mysqli_fetch_assoc($sql);
}

//############################################  Form View Edit Data ###########################################################
if(isset($_POST['form-edit-permuta'])){

    $id_permuta = $_POST['id'];
    $data_escalado = $_POST['data_escalado'];
    $data_permuta = $_POST['data_permuta'];
    $permutante = $_POST['permutante'];
    $motivo = $_POST['motivo'];

    mysqli_query($conn,"UPDATE efetivo_lista_permuta SET
                               data_escalado = '$data_escalado',
                               data_permutante = '$data_permuta',
                               id_permutante = '$permutante',
                               motivo = '$motivo'
                        WHERE id = '$id_permuta'");
}

//########################################## delete exchange modal view #########################################
if(isset($_GET['delete-permuta'])){

    $id_permuta = $_GET['id'];

    mysqli_query($conn,"DELETE FROM efetivo_lista_permuta WHERE id = '$id_permuta'");
}

    echo json_encode($dados);
?>