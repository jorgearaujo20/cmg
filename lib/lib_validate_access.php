<?php

/* session_start();

// Funcao verificar se usuario esta logado
function verifyLogin() {    
    // Verifica se os dados básicos existem
    if (!isset($_SESSION['ID'], $_SESSION['NOME'], $_SESSION['ANO'])) {
        return false;
    }

    // Camada extra de segurança (System Design): 
    // Verifica se o navegador atual é o mesmo que iniciou a sessão
    if (!isset($_SESSION['USER_AGENT'])) {
        $_SESSION['USER_AGENT'] = $_SERVER['HTTP_USER_AGENT'];
    } elseif ($_SESSION['USER_AGENT'] !== $_SERVER['HTTP_USER_AGENT']) {
        session_unset();
        session_destroy();
        return false;
    }

    return true;
} */
/**
 * SISTEMA MGT - CMG
 * Módulo de Validação e Segurança de Acessos (validation.php / security.php)
 */

// Garante que a sessão está ativa com as flags de segurança recomendadas
if (session_status() === PHP_SESSION_NONE) {
    @ini_set('session.cookie_httponly', 1);
    @ini_set('session.use_only_cookies', 1);
    @ini_set('session.cookie_samesite', 'Lax');
    // Descomente a linha abaixo se o seu sistema rodar 100% em HTTPS (Recomendado):
    // @ini_set('session.cookie_secure', 1);
    
    session_start();
}

/**
 * Função principal de verificação de autenticação e integridade da sessão
 * @return bool
 */
function verifyLogin() { 
    // 1. Verifica se as chaves básicas da sessão existem
    if (!isset($_SESSION['ID'], $_SESSION['NOME'], $_SESSION['ANO'])) {
        return false;
    }

    // 2. Camada de Segurança: Validação de consistência do navegador (User Agent)
    $current_user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    if (!isset($_SESSION['USER_AGENT'])) {
        $_SESSION['USER_AGENT'] = $current_user_agent;
    } elseif ($_SESSION['USER_AGENT'] !== $current_user_agent) {
        // Se o navegador mudou bruscamente, destrói a sessão por suspeita de sequestro
        session_unset();
        session_destroy();
        return false;
    }

    // 3. Camada de Segurança: Expiração por Inatividade (Timeout de 40 minutos = 2400 segundos)
    $timeout_limit = 2400; 
    if (isset($_SESSION['ULTIMO_ACESSO']) && (time() - $_SESSION['ULTIMO_ACESSO'] > $timeout_limit)) {
        session_unset();
        session_destroy();
        return false;
    }
    // Atualiza o timestamp da última atividade
    $_SESSION['ULTIMO_ACESSO'] = time();

    // 4. Camada de Segurança: Regeneração periódica do ID da sessão (A cada 15 minutos = 900 segundos)
    $regin_interval = 900;
    if (!isset($_SESSION['ULTIMA_REGENERACAO'])) {
        $_SESSION['ULTIMA_REGENERACAO'] = time();
    } elseif ((time() - $_SESSION['ULTIMA_REGENERACAO']) > $regin_interval) {
        @session_regenerate_id(true);
        $_SESSION['ULTIMA_REGENERACAO'] = time();
    }

    return true;
}

/**
 * Função de bloqueio global para inclusão direta no topo das páginas restritas.
 * Se não estiver logado, redireciona imediatamente para o index.
 */
function protectPage() {
    if (!verifyLogin()) {
        session_unset();
        session_destroy();
        
        // Verifica se é uma requisição AJAX / Axios para retornar erro JSON em vez de redirecionar HTML
        $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        $is_axios = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

        if ($is_ajax || $is_axios) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(401);
            echo json_encode(['erro' => 'Sessão expirada ou não autenticada.', 'redirecionar' => 'index.php']);
            exit;
        }

        // Redirecionamento padrão para páginas comuns
        header("Location: index.php");
        exit;
    }
}