<?php

    session_start();

    $nome = $_SESSION['NOME'];

    echo json_encode($nome);

?>