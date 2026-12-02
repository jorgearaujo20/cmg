<?php

// Redirecionar ou para o processamento quando o usuario nao acessa o arquivo index.php
/* if(!defined('C7E3L8K9E5')){
    
    die("Erro: Página não encontrada!<br>");
}  */

// Funcao excluir a imagem e o diretorio
function delFileDirectory($directory, $image){
    // Verificar se existe a imagem no servidor
    if(file_exists($directory . $image)){
        // Excluir a imagem
        unlink($directory . $image);
    }
    // Verificar se existe o diretorio no servidor
    if(file_exists($directory)){
        // Remover o diretorio
        rmdir($directory);
    }
}