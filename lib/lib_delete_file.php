<?php

// Redirecionar ou para o processamento quando o usuario nao acessa o arquivo index.php
if (!defined('C7E3L8K9E5')) {
    //header("Location: /");
    die("Erro: Página não encontrada!<br>");
}

// Funcao delete
function deleteFile($destiny)
{
    if (file_exists($destiny)) {
        unlink($destiny);
    }
}
