<?php
    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

// Se for uma requisição GET simples (sem action), exibe a view principal
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        

    }

// Se for uma requisição GET simples (sem action), exibe a view principal
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {



    }   

    echo json_encode($dados);
?>