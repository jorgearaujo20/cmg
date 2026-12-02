<?php
/**
 * Configuracao global do sistema.
 * Os valores sensiveis ficam no arquivo .env (raiz do projeto).
 */
//CONFIG.PHP
// Bloqueia acesso direto a este arquivo pelo navegador
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/env.php';

// ---------------------------------------------------------------
// Ambiente / erros
// ---------------------------------------------------------------
define('APP_ENV', (string) env('APP_ENV', 'production'));
define('APP_DEBUG', env('APP_DEBUG', false) === true);

date_default_timezone_set((string) env('APP_TIMEZONE', 'America/Sao_Paulo'));

// Em producao nunca exibe erros na tela (evita vazar caminhos, SQL, senhas)
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('display_startup_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

// ---------------------------------------------------------------
// Deteccao de HTTPS e host seguro
// ---------------------------------------------------------------
function appIsHttps(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) {
        return true;
    }
    // Atras de proxy/load balancer (ex.: hospedagem com SSL no proxy)
    return strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

/**
 * Retorna o host da requisicao validado.
 * Evita "Host header injection" (ex.: links de recuperacao de senha
 * apontando para um dominio do atacante).
 */
function appHost(): string
{
    $allowed = array_filter(array_map('trim', explode(',', (string) env('APP_ALLOWED_HOSTS', ''))));
    $host    = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));

    // Apenas caracteres validos de host[:porta]
    if (!preg_match('/^[a-z0-9.\-]+(:\d{1,5})?$/', $host)) {
        $host = '';
    }

    if ($allowed) {
        $allowed = array_map('strtolower', $allowed);
        if (!in_array($host, $allowed, true)) {
            $host = $allowed[0];
        }
    }

    return $host !== '' ? $host : 'localhost';
}

$url_scheme = env('APP_SCHEME') ?: (appIsHttps() ? 'https' : 'http');
$url_scheme = in_array($url_scheme, ['http', 'https'], true) ? $url_scheme : 'https';
$url_host   = appHost();

// ---------------------------------------------------------------
// Constantes de URL (nomes mantidos por compatibilidade)
// ---------------------------------------------------------------
define('URLSITE', "$url_scheme://$url_host");
define('URLSITES', "$url_scheme://$url_host");
define('pg', "$url_scheme://$url_host");

// Constante com o e-mail do administrador
//define("EMAIL", "");

// ---------------------------------------------------------------
// Credenciais do banco de dados (definidas no .env)
// ---------------------------------------------------------------
define('DBHOST', (string) env('DB_HOST', 'localhost'));
define('DBUSER', (string) env('DB_USERNAME', ''));
define('DBPASS', (string) env('DB_PASSWORD', ''));
define('DBNAME', (string) env('DB_DATABASE', ''));
define('DBPORT', (int) env('DB_PORT', 3306));
define('DBCHARSET', (string) env('DB_CHARSET', 'utf8mb4'));

// ---------------------------------------------------------------
// Sessao: aplica flags seguras quando a sessao ainda nao foi iniciada.
// (Para arquivos que chamam session_start() antes deste config,
//  as mesmas flags sao aplicadas pelo .htaccess / .user.ini)
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.cookie_secure', $url_scheme === 'https' ? '1' : '0');
}

// ---------------------------------------------------------------
// Cabecalhos de seguranca HTTP
// ---------------------------------------------------------------
if (!headers_sent() && PHP_SAPI !== 'cli') {
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(self), camera=(self), microphone=()');
    if ($url_scheme === 'https') {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

unset($url_scheme, $url_host);

//###############################################################################################
//CONNET.PHP
/**
 * Conexao com o banco de dados (mysqli).
 * Disponibiliza a variavel global $conn, usada em todo o sistema.
 */

// Bloqueia acesso direto a este arquivo pelo navegador
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(403);
    exit;
}

// Garante que as constantes do banco existam mesmo se o config nao foi incluido antes
require_once __DIR__ . '/config.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    try {
        $conn = mysqli_init();

        // Timeout curto para nao travar requisicoes se o banco cair
        mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5);

        if (!mysqli_real_connect($conn, DBHOST, DBUSER, DBPASS, DBNAME, DBPORT)) {
            // Caso o mysqli_report tenha sido desligado em algum ponto
            throw new RuntimeException(mysqli_connect_error() ?: 'erro desconhecido');
        }

        // Charset correto evita problemas de acentuacao e certos ataques
        // de SQL injection baseados em charset multibyte
        mysqli_set_charset($conn, DBCHARSET);

        // Ajusta o fuso horario do banco de dados
        mysqli_query($conn, "SET time_zone = '-03:00'");
    } catch (Throwable $e) {
        // Detalhes vao apenas para o log do servidor, nunca para a tela
        error_log('Falha de conexao MySQL: ' . $e->getMessage());

        if (!headers_sent()) {
            http_response_code(503);
        }
        die('Erro - 002: Por favor tente novamente. Caso o problema persista, entre em contato o administrador ');
    }
}

//#########################################################################################
//SECURITY.php
/**
 * Funcoes utilitarias de seguranca.
 * Os metodos originais (sanitize, validateEmail, generateToken,
 * hashPassword, verifyPassword) mantem a mesma assinatura e retorno.
 */

// Bloqueia acesso direto a este arquivo pelo navegador
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(403);
    exit;
}

if (class_exists('Security', false)) {
    return;
}

final class Security
{
    private const CSRF_KEY = '_csrf_token';

    // -----------------------------------------------------------
    // Sanitizacao / escape
    // -----------------------------------------------------------

    /**
     * Escapa texto para exibicao em HTML (anti-XSS).
     * Aceita arrays (recursivo). Valores nao-string sao convertidos.
     */
    public static function sanitize($input)
    {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }
        if ($input === null) {
            return '';
        }
        return htmlspecialchars(trim((string) $input), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Escape para saida em HTML sem trim (uso: echo Security::e($valor)). */
    public static function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Retorna inteiro valido ou $default (para IDs vindos de GET/POST). */
    public static function int($value, ?int $default = null): ?int
    {
        $int = filter_var($value, FILTER_VALIDATE_INT);
        return $int === false ? $default : $int;
    }

    /** Nome de arquivo seguro (impede path traversal como ../../). */
    public static function filename(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
        $name = ltrim((string) $name, '.');
        return $name !== '' ? $name : 'arquivo';
    }

    // -----------------------------------------------------------
    // Validacao
    // -----------------------------------------------------------

    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // -----------------------------------------------------------
    // Tokens e senhas
    // -----------------------------------------------------------

    /** Token aleatorio criptograficamente seguro ($length bytes -> 2x hex). */
    public static function generateToken($length = 32)
    {
        return bin2hex(random_bytes(max(16, (int) $length)));
    }

    public static function hashPassword($password)
    {
        return password_hash((string) $password, PASSWORD_DEFAULT);
    }

    public static function verifyPassword($password, $hash)
    {
        if (!is_string($hash) || $hash === '') {
            return false;
        }
        return password_verify((string) $password, $hash);
    }

    /** Indica se o hash deve ser atualizado (algoritmo/custo mudou). */
    public static function needsRehash(string $hash): bool
    {
        return password_needs_rehash($hash, PASSWORD_DEFAULT);
    }

    /** Comparacao de strings em tempo constante (tokens, codigos). */
    public static function equals(string $known, string $user): bool
    {
        return hash_equals($known, $user);
    }

    // -----------------------------------------------------------
    // CSRF (requer sessao iniciada)
    // -----------------------------------------------------------

    public static function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION[self::CSRF_KEY])) {
            $_SESSION[self::CSRF_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::CSRF_KEY];
    }

    /** Campo hidden para formularios: <?= Security::csrfField() ?> */
    public static function csrfField(): string
    {
        return '<input type="hidden" name="' . self::CSRF_KEY . '" value="' . self::csrfToken() . '">';
    }

    /** Valida o token enviado via POST ou cabecalho X-CSRF-Token. */
    public static function validateCsrf(?string $token = null): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }
        $token ??= $_POST[self::CSRF_KEY] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $known = $_SESSION[self::CSRF_KEY] ?? '';
        return is_string($token) && $known !== '' && hash_equals($known, $token);
    }

    // -----------------------------------------------------------
    // Sessao / redirecionamento
    // -----------------------------------------------------------

    /** Chamar logo apos login bem-sucedido (previne session fixation). */
    public static function regenerateSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /** Redireciona apenas para caminhos internos (evita open redirect). */
    public static function safeRedirect(string $url, string $fallback = '/'): void
    {
        $isInternal = $url !== ''
            && $url[0] === '/'
            && !str_starts_with($url, '//')
            && strpbrk($url, "\r\n\\") === false;

        header('Location: ' . ($isInternal ? $url : $fallback));
        exit;
    }
}

//####################################################################################################
//ENV.PHP
// Carrega variaveis do arquivo .env (raiz do projeto) sem dependencias externas

if (!function_exists('env')) {
    function loadEnv(string $path): void
    {
        if (!is_readable($path)) {
            return;
        }

        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }

            [$key, $value] = array_map('trim', explode('=', $line, 2));

            // Remove aspas simples ou duplas ao redor do valor
            if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && substr($value, -1) === $value[0]) {
                $value = substr($value, 1, -1);
            }

            // Variaveis reais do ambiente (ex.: docker) tem prioridade
            if (getenv($key) === false) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }

    function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }

        switch (strtolower($value)) {
            case 'true':  return true;
            case 'false': return false;
            case 'null':  return null;
        }
        return $value;
    }

    loadEnv(dirname(__DIR__) . '/.env');
}