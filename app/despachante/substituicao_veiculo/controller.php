<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY vs.id DESC' : 'WHERE (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%")';

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,vs.id,vs.data,vs.motivo,
                                          vs.id_veiculo_substituto,vs.status
                                   FROM veiculo_substituitos vs
                                          INNER JOIN veiculos v 
                                                ON v.id = vs.id_veiculo_substituido
                                   $query");
        $dados['lista'] = '';
          if(mysqli_num_rows($sql) <= 0){
             $dados['lista'] .= '<td colspan="5" class="text-center text-danger">VEÍCULO NÂO ENCONTRADO</td>';            
          }else{
            while($row = mysqli_fetch_assoc($sql)){

                    $sql1 = mysqli_query($conn,"SELECT placa,modelo FROM veiculos
                                                WHERE id = '".$row['id_veiculo_substituto']."'");
                    $row1 = mysqli_fetch_assoc($sql1);

                 if($row['status'] == 0){
                      $status = '<span class="text-warning">PENDENTE</span>';
                      $dropdown = '<a class="dropdown-item text-success btn-pendencia" href="#" data-id="'.$row['id'].'">Resolvido</a>';
                   }else{
                      $status = '<span class="text-success">RESOLVIDO</span>';
                      $dropdown = '';
                 }

                    $dados['lista'] .= '<tr>
                                            <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                            <td>'.date('d/m/Y',strtotime($row['data'])).'</td>
                                            <td>'.$row1['placa'].' - '.$row1['modelo'].'</td>
                                            <td>'.$status.'</td>
                                            <td>'.$row['motivo'].'</td>
                                            <td>
                                                <div class="dropdown d-inline mr-2">
                                                    <button class="btn btn-info dropdown-toggle" type="button" id="dropdownMenuButton"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        AÇÃO
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        '.$dropdown.'                                                        
                                                        <a class="dropdown-item text-danger btn-delete" href="#" data-id="'.$row['id'].'">Excluir</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>';
                }
          }
    }

    //#############################################################################################
    if(isset($_GET['lista-veiculos'])){

        $sql = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos
                                   WHERE (placa LIKE '%".$_GET['pesquisa']."%' OR 
                                   modelo LIKE '%".$_GET['pesquisa']."%')");
            $dados = '';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .=  '<a href="#" class="text-info list-group-item link-inserir-veiculo" data-id="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</a>';
        }
        
    }

    //#########################################################################################
    if(isset($_POST['form-cad-veiculos'])){

        $id_veiculo_substituido = $_POST['substituido'];
        $id_veiculo_substituto = $_POST['substituto'];
        $data = $_POST['data'];
        $motivo = $_POST['motivo'];

        mysqli_query($conn,"INSERT INTO veiculo_substituitos (id_veiculo_substituido,data,id_veiculo_substituto,motivo)
                                   VALUES ('$id_veiculo_substituido','$data','$id_veiculo_substituto','$motivo')");

    }

    //##########################################################################################
    if(isset($_GET['situacao-resolvida-veiculo-substituido'])){

        mysqli_query($conn,"UPDATE veiculo_substituitos SET
                                   status = 1
                            WHERE id = '".$_GET['id']."'");

    }

    //###########################################################################################
    if(isset($_GET['delete-veiculo-substituido'])){
        
        $id_cartao = $_GET['id'];

        mysqli_query($conn,"DELETE FROM veiculo_substituitos WHERE id = '$id_cartao'");
    }

    echo json_encode($dados);
?>