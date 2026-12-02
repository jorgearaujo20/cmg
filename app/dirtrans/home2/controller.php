<?php

    session_start(); 
    include_once __DIR__ . '/../../../config/config.php';
    include_once __DIR__ . '/../../../config/connect.php';
    include_once __DIR__ . '/../../../lib/lib_upload_file.php'; 
    include_once __DIR__ . '/../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');

    include_once __DIR__ . '/models/home.php';  
    include_once __DIR__ . '/models/cria_ordem_servico.php';   

    echo json_encode($dados);

?>