<?php

    //segurança da página de acesso
    include_once 'lib/lib_validate_access.php';
    include_once 'lib/lib_clean_url.php';
    include_once 'config/config.php';

    //Verificando se o usuario passou pelo Login
    /* if (!verifyLogin()) {
        header('Location: '.pg);
    } */
protectPage();
    //carregamento do cabeçalho do sistema
    include_once 'include/dirseg/head.php';

    //Encontra a primeira página do link
    $pag[1] = "app/dirseg/home/home.php";
    $pag[2] = "app/dirseg/efetivo/efetivo.php";
    $pag[3] = "app/dirseg/cidade/cidade.php";
    $pag[4] = "app/dirseg/hospedagem/hospedagem.php";
    $pag[5] = "app/permuta/permuta.php";

    //Vai o gerenciamento do link encontrado no endereço da página 
    if(!empty($_GET["link"])){
        $link = $_GET["link"];
        if(file_exists($pag[$link])){
            include $pag[$link];
        }else{
            include $pag[1];
        }				
    }else{
        include $pag[1];
    }


    include_once 'include/dirseg/footer.php';
?>