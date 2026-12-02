<?php

    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';


    if(isset($_GET['lista'])){

        $query = !empty($_GET['pesquisa']) ? 'WHERE e.code LIKE "%'.$_GET['pesquisa'].'%" OR e.nome LIKE "%'.$_GET['pesquisa'].'%"' : '';

        $sql = mysqli_query($conn,"SELECT e.code,e.nome,pg.sigla FROM efetivo e
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   $query");

            $dados['lista'] = '';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['lista'] .= '<a href="#" class="list-group-item list-group-item-action active">
                                    '.$row['code'].' '.$row['sigla'].' - '.$row['nome'].'
                                </a>';
        }

    }

    echo json_encode($dados);

?>