<?php

// Redirecionar ou parar o processamento quando o usuario nao acessa o arquivo index.php
if (!defined('C7E3L8K9E5')) {
    //header("Location: /");
    die("Erro: Página não encontrada!<br>");
}

// Verificar se o e-mail ja esta cadastrado, funcao para validar formulario editar
function valUserEmailSingleEdit($email, $user_id){

    // Incluir o arquivo com a conexao com o banco de dados
    include './config/connection.php';

    // Evitar SQL Injection
    $email = mysqli_real_escape_string($conn, $email);

    // QUERY para verificar se o e-mail ja esta cadastrado no banco de dados
    $query_user = "SELECT id 
                FROM adms_users
                WHERE (email = '$email' 
                OR username = '$email') AND ( id <> $user_id)
                LIMIT 1";

    // Executar QUERY
    $result_user = mysqli_query($conn, $query_user);

    // Acessa o IF quando encontrar no banco de dados um usuario com o e-mail
    if(($result_user) and ($result_user->num_rows != 0)){
        return true;
    }else{
        return false;
    }
}
