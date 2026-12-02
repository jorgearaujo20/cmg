<?php

// Redirecionar ou para o processamento quando o usuario nao acessa o arquivo index.php
/* if (!defined('C7E3L8K9E5')) {
    //header("Location: /");
    die("Erro: Página não encontrada!<br>");
} */

// Funcao upload
function upload($image, $destiny, $name){
    // Verificar se existe o diretorio de destino, diretorio que deve receber a imagem
    if (!file_exists($destiny)) {
        // Criar o diretorio no servidor
        mkdir($destiny, 0755);
    }
    // Acessa o IF quando realizar o upload corretamente e retorna TRUE
    if (move_uploaded_file($image['tmp_name'], $destiny . $name)) {
        return true;
    } else {
        // Retorna FALSE quando nao realizar o upload
        return false;
    }
}
