<?php

// Redirecionar ou parar o processamento quando o usuario nao acessa o arquivo index.php
if (!defined('C7E3L8K9E5')) {
    //header("Location: /");
    die("Erro: Página não encontrada!<br>");
}

// Verificar se a chave he unica 
function keyRecoverPassSingle()
{

    // Gerar chave
    $key_recover_password = password_hash(date("Y-m-d H:i:s"), PASSWORD_DEFAULT);

    // Chave estatica para realizar teste
    //$key_recover_password = "2y10c2TS3egLSxCJDAKzwwkjzVxZDNFWW7uhwucXEolyopQYRnbK876";

    // Chamar a funcao verificar se a chave ja esta cadastrado BD
    valKeyPassSingleBd($key_recover_password);

    // Retornar a chave para quem chamou a funcao
    return $key_recover_password;
}

// Verificar se a chave ja esta cadastrado BD, receber como paramentro a variavel por referencia "&"
function valKeyPassSingleBd(&$key_recover_password)
{

    // Incluir o arquivo com a conexao com o banco de dados
    include './config/connection.php';

    // Retirar os caracteres especiais da chave
    // Caracteres nao aceitos na chave
    $format_a = '"!@#$%*()+{[}];:/,.\\\'<>°ºª';

    // Caracteres nao aceitos na chave devem ser substituidos pelo valor abaixo
    $format_b = "aaaaaaaaaaaaaaaaaaaaaaaaaaa";

    // Substituir os caracteres nao aceitos pelos caracteres aceitos
    $key_recover_password = strtr($key_recover_password, $format_a, $format_b); 

    // QUERY para verificar se o e-mail ja esta cadastrado no banco de dados
    $query_user = "SELECT id 
                FROM adms_users
                WHERE recover_password = '$key_recover_password'
                LIMIT 1";

    // Executar QUERY
    $result_user = mysqli_query($conn, $query_user);

    // Acessa o IF quando encontrar no banco de dados um usuario com o e-mail
    if (($result_user) and ($result_user->num_rows != 0)) {
        // Gerar chave
        $key_recover_password = password_hash(date("Y-m-d H:i:s"), PASSWORD_DEFAULT);
        
        // Funca recursiva
        valKeyPassSingleBd($key_recover_password);
    }
}
