<?php    
/**
 * Controller: Encerramento de Sessão (Logout)
 * Subsistema: Segurança / Autenticação (Sistema CMG)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once '../../config/config.php';
include_once '../../config/connect.php';  

$urlRedirecionamentoLogin = pg;

if (isset($_GET['sair'])) {
    
    // DDD / Clean Architecture: Remove explicitamente as credenciais de identidade
    unset(
        $_SESSION['ID'],
        $_SESSION['NOME'],
        $_SESSION['ANO'],
        $_SESSION['NIVEL']
    );

    // FIX CRÍTICO: Remove a flag de controle da imagem de segurança para que no próximo login o sistema saiba que é um novo acesso!
    unset($_SESSION['cmg_instrucao_vista_no_login']);

    // Destrói completamente qualquer outro resíduo da sessão atual no servidor
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

// Retorna a URL de login para o Axios
echo json_encode($urlRedirecionamentoLogin);