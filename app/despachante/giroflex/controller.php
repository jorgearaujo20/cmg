<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    #################### LISTA DO GIROFLEX PAGOS ########################################
    if(isset($_GET['lista-giroflex'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY gp.id DESC LIMIT 10' : 'WHERE g.numeracao LIKE "%'.$_GET['pesquisa'].'%" ORDER BY gp.created DESC';

        $sql = mysqli_query($conn,"SELECT g.numeracao,e.nome,pg.sigla,gp.created 
                                   FROM giroflexs g
                                          INNER JOIN giroflex_pagamentos gp
                                                ON g.id = gp.id_giroflex
                                          INNER JOIN km_veiculos km
                                                ON km.id = gp.id_km_veiculo
                                          INNER JOIN missao_motoristas mm
                                                ON mm.id_km_veiculo = km.id
                                          INNER JOIN efetivos e
                                                ON e.id = mm.id_efetivo
                                          INNER JOIN posto_grads pg
                                                ON pg.id = e.id_posto_grad
                                    $query");
            $dados = '';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<tr>
                        <td class="text-center">'.$row['numeracao'].'</td>
                        <td class="text-center">'.$row['sigla'].' '.$row['nome'].'</td>
                        <td class="text-center">'.date('d/m/Y H:i',strtotime($row['created'])).'</td>
                      </tr>';
        }
        
    }

    echo json_encode($dados);
?>