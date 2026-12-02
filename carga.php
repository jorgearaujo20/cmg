<?php
    // Definir constante de segurança
    //define('INCLUDE_GUARD', true);
    //segurança da página de acesso
    include_once 'config/security.php';
    include_once 'lib/lib_validate_access.php';
    include_once 'lib/lib_clean_url.php';
    include_once 'config/config.php';

   

    //Verificando se o usuario passou pelo Login
    if (!verifyLogin()) {
        header('Location: '.pg);
        exit();
    }

    // Sanitizar GET parameters
    $link = isset($_GET["link"]) ? Security::sanitize($_GET["link"]) : '1';

    //carregamento do cabeçalho do sistema
    include_once 'include/carga/head.php';

       $allowedPages = [
                        '1' => "app/carga/home/home.php",
                        '2' => "app/carga/listaVeiculos/lista.php",
                        '3' => "app/carga/perfil/perfil.php",
                        '4' => "app/carga/permuta/permuta.php"
                       ];

    // Verificar se a página é permitida
    if (isset($allowedPages[$link]) && file_exists($allowedPages[$link])) {
        include $allowedPages[$link];
    } else {
        include $allowedPages['1']; // Página padrão
    }             
       
    //Encontra a primeira página do link
    /* $pag[1] = "app/carga_veiculo/home/home.php";
    $pag[2] = "app/carga_veiculo/profile/profile.php";
    $pag[3] = "app/carga_veiculo/permuta/permuta.php"; */

    //Vai o gerenciamento do link encontrado no endereço da página 
    /* if(!empty($_GET["link"])){
        $link = $_GET["link"];
        if(file_exists($pag[$link])){
            include $pag[$link];
        }else{
            include $pag[1];
        }				
    }else{
        include $pag[1];
    } */

    include_once 'include/carga/footer.php';
?>