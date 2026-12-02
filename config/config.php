<?php
// ---------------------------------------------------------------
// Leitura do arquivo .env (raiz do projeto), sem dependencias externas.
// Variaveis de ambiente reais (ex.: definidas no servidor) tem prioridade.
// ---------------------------------------------------------------
if (!function_exists('env')) {
    function cmgLoadEnv(string $arquivo): void
    {
        if (!is_readable($arquivo)) {
            return;
        }
        foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
            $linha = trim($linha);
            if ($linha === '' || $linha[0] === '#' || strpos($linha, '=') === false) {
                continue;
            }
            [$chave, $valor] = array_map('trim', explode('=', $linha, 2));
            // Remove aspas em volta do valor: "valor" ou 'valor'
            if (strlen($valor) >= 2 && ($valor[0] === '"' || $valor[0] === "'") && substr($valor, -1) === $valor[0]) {
                $valor = substr($valor, 1, -1);
            }
            if (getenv($chave) === false) {
                putenv("$chave=$valor");
                $_ENV[$chave] = $valor;
            }
        }
    }

    function env(string $chave, $padrao = null)
    {
        $valor = getenv($chave);
        if ($valor === false || $valor === '') {
            return $padrao;
        }
        switch (strtolower($valor)) {
            case 'true':  return true;
            case 'false': return false;
        }
        return $valor;
    }

    cmgLoadEnv(dirname(__DIR__) . '/.env');
}

// Definir um fuso horario padrao (APP_TIMEZONE no .env)
date_default_timezone_set(env('APP_TIMEZONE', 'America/Sao_Paulo'));

// APP_DEBUG no .env: true - mostra os erros na tela / false - nao mostra
ini_set('display_errors', env('APP_DEBUG', false) === true ? '1' : '0');
ini_set('log_errors', true);

$url_host = filter_input(INPUT_SERVER,'HTTP_HOST');
// APP_SCHEME no .env: http no Docker local; sem valor usa https (producao)
$url_scheme = env('APP_SCHEME', 'https');
//define('pg',"$url_scheme://$url_host");

// Criar a constante global
// Constante com o endereco do site
define("URLSITE", "$url_scheme://$url_host");
define("URLSITES", "$url_scheme://$url_host");

// Constante com o endereco do administrativo
define("pg", "$url_scheme://$url_host");

// Constante com o e-mail do administrador
//define("EMAIL", "jorgearaujo20@gmail.com");

// Credenciais do banco de dados (lidas do .env; os valores abaixo sao o padrao
// usado apenas se a variavel nao existir)
//define("DBHOST", 'mysql744.umbler.com');
define("DBHOST", env('DB_HOST', 'localhost'));
define("DBUSER", env('DB_USERNAME', 'cmg_admin'));
define("DBPASS", env('DB_PASSWORD', '123456'));
define("DBNAME", env('DB_DATABASE', 'bd_cmg'));
define("DBPORT", (int) env('DB_PORT', 3306));
