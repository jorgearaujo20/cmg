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
    include_once 'include/dirtrans/head.php';
    //Encontra a primeira página do link
    $pag[1] = "app/dirtrans/home/home.php";
    $pag[2] = "app/veiculo/veiculo.php";
    $pag[3] = "app/dirtrans/categoria/categoria.php";
    $pag[4] = "app/dirtrans/patrimonio/patrimonio.php";
    $pag[5] = "app/usuario/usuario.php";
    $pag[6] = "app/dirtrans/relatorio/relatorio.php";
    $pag[7] = "app/dirtrans/emprestimo/emprestimo.php";
    $pag[8] = "app/dirtrans/locadora/locadora.php";
    $pag[9] = "app/dirtrans/os/os.php";
    $pag[10] = "app/permuta/permuta.php";
    $pag[11] = "app/motorista/motorista.php";
    $pag[12] = "app/dirtrans/ferias/ferias.php";
    $pag[13] = "app/despachante/livro/livro.php";
    $pag[14] = "app/sinistro/sinistro.php";
    $pag[15] = "app/dirtrans/locacao/locacao.php";
    $pag[16] = "app/dirtrans/multas/multas.php";
    $pag[17] = "app/checkinlavagem/checkin.php";
    $pag[18] = "app/dirtrans/midia_app/midia_app.php";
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
    include_once 'include/dirtrans/footer.php';
?>