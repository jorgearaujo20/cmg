<?php

// Redirecionar ou parar o processamento quando o usuario nao acessa o arquivo index.php
if (!defined('C7E3L8K9E5')) {
    //header("Location: /");
    die("Erro: Página não encontrada!<br>");
}

// Verificar se a chave he unica 
function keyConfEmailSingle()
{

    // Gerar chave
    $key_conf_email = password_hash(date("Y-m-d H:i:s"), PASSWORD_DEFAULT);

    // Chave estatica para realizar teste
    //$key_conf_email = "2y10c2TS3egLSxCJDAKzwwkjzVxZDNFWW7uhwucXEolyopQYRnbK876";

    // Chamar a funcao verificar se a chave ja esta cadastrado BD
    valKeySingleBd($key_conf_email);

    // Retornar a chave para quem chamou a funcao
    return $key_conf_email;
}

// Verificar se a chave ja esta cadastrado BD, receber como paramentro a variavel por referencia "&"
function valKeySingleBd(&$key_conf_email)
{

    // Incluir o arquivo com a conexao com o banco de dados
    include './config/connection.php';

    // Retirar os caracteres especiais da chave
    // Caracteres nao aceitos na chave
    $format_a = '"!@#$%*()+{[}];:/,.\\\'<>°ºª';

    // Caracteres nao aceitos na chave devem ser substituidos pelo valor abaixo
    $format_b = "aaaaaaaaaaaaaaaaaaaaaaaaaaa";

    // Substituir os caracteres nao aceitos pelos caracteres aceitos
    $key_conf_email = strtr($key_conf_email, $format_a, $format_b); 

    // QUERY para verificar se o e-mail ja esta cadastrado no banco de dados
    $query_user = "SELECT id 
                FROM adms_users
                WHERE conf_email = '$key_conf_email'
                LIMIT 1";

    // Executar QUERY
    $result_user = mysqli_query($conn, $query_user);

    // Acessa o IF quando encontrar no banco de dados um usuario com o e-mail
    if (($result_user) and ($result_user->num_rows != 0)) {
        // Gerar chave
        $key_conf_email = password_hash(date("Y-m-d H:i:s"), PASSWORD_DEFAULT);
        
        // Funca recursiva
        valKeySingleBd($key_conf_email);
    }
}
