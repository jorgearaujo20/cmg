<?php

    //segurança da página de acesso
    include_once 'lib/lib_validate_access.php';
    include_once 'lib/lib_clean_url.php';
    include_once 'config/config.php';

    // Verificação de Login (Clean Architecture: Falha rápido)
    /* if (!verifyLogin()) {
        header('Location: ' . pg);
        exit(); // OBRIGATÓRIO: Impede que o restante do código rode se não estiver logado
    } */
protectPage();
    //carregamento do cabeçalho do sistema
    include_once 'include/carga_veiculo/head.php';

    // Mapeamento de Páginas (Centralização de Rotas)
    $paginas_permitidas = [
        1 => "app/carga_veiculo/home/home.php",
        2 => "app/carga_veiculo/profile/profile.php",
        3 => "app/carga_veiculo/ferias/ferias.php"
    ];

    // Gerenciamento de Links (Proteção contra Manipulação de URL)
    $link = filter_input(INPUT_GET, 'link', FILTER_VALIDATE_INT);

    if ($link && array_key_exists($link, $paginas_permitidas)) {
        $arquivo = $paginas_permitidas[$link];
        if (file_exists($arquivo)) {
            include_once $arquivo;
        } else {
            include_once $paginas_permitidas[1];
        }
    } else {
        include_once $paginas_permitidas[1];
    }

    include_once 'include/carga_veiculo/footer.php';
?>