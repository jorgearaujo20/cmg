<?php

    //segurança da página de acesso    
    include_once 'lib/lib_validate_access.php';
    include_once 'lib/lib_clean_url.php';
    include_once 'config/config.php';
    //include_once 'lib/lib_limpar_fotos_checlist.php';
    $currentTela = 3;

    //Verificando se o usuario passou pelo Login
    /* if (!verifyLogin()) {
        header('Location: '.pg);
    } */

    //carregamento do cabeçalho do sistema
    include_once 'include/despachante/head.php';

    //Encontra a primeira página do link
    $pag[1] = "app/despachante/home/home.php";
    $pag[2] = "app/veiculo/veiculo.php";
    $pag[3] = "app/despachante/emprestimo/emprestimo.php";
    $pag[4] = "app/usuario/usuario.php";
    $pag[5] = "app/despachante/checklist/checklist.php";
    $pag[6] = "app/despachante/os_oficina/os_oficina.php";
    $pag[7] = "app/motorista/motorista.php";
    $pag[8] = "app/despachante/livro/livro.php";
    $pag[9] = "app/despachante/veiculos_viagem/veiculos_viagem.php";
    $pag[10] = "app/despachante/substituicao_veiculo/substituicao_veiculo.php";
    $pag[11] = "app/despachante/giroflex/giroflex.php";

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

    include_once 'include/despachante/footer.php';
?>