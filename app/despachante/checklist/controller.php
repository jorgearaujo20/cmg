<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];   

    //Lista dos motorista que não fizeram o checklist
    if(isset($_GET['lista-checklist'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY placa,modelo ASC' : 'WHERE placa LIKE "%'.$_GET['pesquisa'].'%" OR modelo LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){            

            $sql0 = mysqli_query($conn,"SELECT mm.id id_missao_motorista,e.nome efetivo,
                                               pg.sigla,mm.created 
                                        FROM km_veiculos km
                                               INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                               INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                               INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                        WHERE id_veiculo = '".$row['id']."' AND DATE(mm.created) = '".date('Y-m-d')."'");
            while($row0 = mysqli_fetch_assoc($sql0)){                

                $sql1 = mysqli_query($conn,"SELECT * FROM checklist_motoristas
                                            WHERE id_missao_motorista = '".$row0['id_missao_motorista']."'");
                    if(mysqli_num_rows($sql1) <= 0){
                        $dados['lista'] .= '<tr>
                                                <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                                <td>'.$row0['sigla'].' - '.$row0['efetivo'].'</td>
                                                <td class="text-danger">Não Feito</td>
                                                <td>'.date('d/m/Y',strtotime($row0['created'])).'</td>
                                            </tr>';
                    }

            }
        }

    }


    echo json_encode($dados);

 ?>