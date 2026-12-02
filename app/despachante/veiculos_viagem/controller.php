<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY pvo.id_os DESC' : 'AND (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%")';

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,km.created,km.id id_km,
                                          pvo.id_os,os.numero_ordem,c.nome cidade
                                    FROM pagamento_veiculo_os pvo
                                          INNER JOIN km_veiculos km 
                                                ON km.id = pvo.id_km_veiculo
                                          INNER JOIN veiculos v
                                                ON v.id = km.id_veiculo
                                          INNER JOIN ordem_servicos os
                                                ON os.id = pvo.id_os
                                          INNER JOIN cidades c
                                                ON c.id = os.id_cidade
                                    WHERE km.km_chegada IS NULL AND km.id_deslocamento = 2
                                    $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $sql1 = mysqli_query($conn,"SELECT * FROM cartao_abastecimentos
                                        WHERE id_km = '".$row['id_km']."'");
            if(mysqli_num_rows($sql1) <= 0){
                $cartao = '<form class="row g-3" id="form-cad-cartao">
                             <div class="mb-3">
                               <input type="text" class="form-control" name="cartao" placeholder="Insira número do cartão">
                               <input type="hidden" name="id_os" value="'.$row['id_os'].'">
                               <input type="hidden" name="id_km" value="'.$row['id_km'].'">
                             </div>
                             <div class="mb-3">
                                <button type="submit" class="btn btn-icon btn-success">
                                  <i class="fas fa-check"></i>
                                </button>
                             </div>
                           </form>';
            }else{
                $row1 = mysqli_fetch_assoc($sql1);

                $cartao = $row1['cartao'].' <a href="#" class="btn-delete-cartao" data-id="'.$row1['id'].'"><i class="fas fa-trash text-danger"></i></a>';
            }

            $dados['lista'] .= '<tr>
                                  <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                  <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                                  <td>'.$row['numero_ordem'].'</td>
                                  <td>'.$row['cidade'].'</td>
                                  <td>'.$cartao.'</td>
                                </tr>';
        }

    }

    //#############################################################################################
    if(isset($_POST['form-cad-cartao'])){

        $id_os = $_POST['id_os'];
        $id_km = $_POST['id_km'];
        $cartao = strtoupper($_POST['cartao']);

        mysqli_query($conn,"INSERT INTO cartao_abastecimentos (id_os,id_km,cartao)
                                   VALUES ('$id_os','$id_km','$cartao')");

        
    }

    //###########################################################################################
    if(isset($_GET['delete-cartao'])){
        
        $id_cartao = $_GET['id'];

        mysqli_query($conn,"DELETE FROM cartao_abastecimentos WHERE id = '$id_cartao'");
    }

    echo json_encode($dados);
?>