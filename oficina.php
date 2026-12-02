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
    include_once 'include/oficina/head.php';

    //Encontra a primeira página do link
    $pag[1] = "app/oficina/home/home.php";
    $pag[2] = "app/oficina/veiculo/veiculo.php";
    $pag[3] = "app/oficina/checklist/checklist.php";
    $pag[4] = "app/motorista/motorista.php";
    $pag[5] = "app/sinistro/sinistro.php";
    $pag[6] = "app/usuario/usuario.php";
    $pag[7] = "app/oficina/pecas/peca.php";
    $pag[8] = "app/oficina/servicos/serrvicos.php";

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

    include_once 'include/oficina/footer.php';
?>