<?php

/* Redirecionar ou para o processamento quando o usuario nao acessa o arquivo index.php
if (!defined('C7E3L8K9E5')) {
    //header("Location: /");
    die("Erro: Página não encontrada!<br>");
}*/

// Funcao retirar caracteres especiais
function specialCharacters($text)
{
    // Lista de caracteres nao aceitos 
    $original = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜüÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿRr"!@#$%&*()_+={[}]/?;:,\\\'<>°ºª';

    // Lista de caracteres aceitos 
    $to_replace = 'aaaaaaaceeeeiiiidnoooooouuuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr-------------------------------';

    // Substituir os caracteres nao aceitos pelos caracteres aceitos
    $special_characters = strtr(utf8_decode($text), utf8_decode($original), $to_replace);

    // Retira espaco em branco
    $blank_space = str_replace(" ", "-", $special_characters);

    // Reduzir a quantidade de tracos
    $tiny = str_replace(['----', '---', '--'], '-', $blank_space);

    return $tiny;
}
