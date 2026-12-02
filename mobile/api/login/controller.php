<?php
// Cabeçalhos obrigatórios para API consumida via Axios / React Native
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Responde imediatamente às requisições preflight (OPTIONS) do Axios
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Inclui o arquivo de configuração e a conexão procedural ($conn via mysqli)
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../config/connect.php';

// Função auxiliar de limpeza (caso não esteja declarada em outro include)
if (!function_exists('cleanUrl')) {
    function cleanUrl($string) {
        return preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string)$string));
    }
}

// CAPTURA GLOBAL DO CORPO JSON (Axios envia payload como application/json no php://input)
$inputRaw = file_get_contents('php://input');
$jsonData = json_decode($inputRaw, true);
if (is_array($jsonData)) {
    $_POST = array_merge($_POST, $jsonData);
}

// Garante que a variável global $conn existe e é um objeto mysqli válido
if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'erro'    => 'Erro interno: Conexão com o banco de dados ($conn) não inicializada corretamente.'
    ]);
    exit;
}

// =========================================================================
// 1. VERIFICAÇÃO DE MATRÍCULA (GET ?confirma-code&code=...)
// =========================================================================
if (isset($_GET['confirma-code'])) {
    $code = $_GET['code'] ?? '';
    $code = cleanUrl($code);

    $sql = "SELECT e.code, a.efetivo_id, a.acesso 
            FROM efetivos e 
            INNER JOIN acessos a ON a.efetivo_id = e.id 
            WHERE e.code = ? 
            LIMIT 1";
    
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$row) {
            $dados = ['id' => false];
        } else {
            $dados = [
                'id'     => (int)$row['efetivo_id'],
                'acesso' => (int)$row['acesso']
            ];
        }

        echo json_encode($dados);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['id' => false, 'erro' => 'Erro ao consultar matrícula no servidor.']);
        exit;
    }
}

// =========================================================================
// 2. CADASTRO DE NOVA SENHA NO PRIMEIRO ACESSO (POST ?senha-nova=1)
// =========================================================================
if (isset($_POST['senha-nova']) || isset($_GET['senha-nova'])) {
    $dados_update = [
        'sucesso' => false,
        'erro'    => null
    ];

    $id         = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
    $senha_crua = $_POST['senha'] ?? $_GET['senha'] ?? '';

    if ($id > 0 && !empty($senha_crua)) {
        $senha_hash = password_hash($senha_crua, PASSWORD_DEFAULT);

        $sqlUpdate = "UPDATE acessos SET senha = ?, acesso = 1 WHERE efetivo_id = ?";
        
        if ($stmtUpdate = mysqli_prepare($conn, $sqlUpdate)) {
            mysqli_stmt_bind_param($stmtUpdate, "si", $senha_hash, $id);

            if (mysqli_stmt_execute($stmtUpdate)) {
                $dados_update['sucesso'] = true;
            } else {
                $dados_update['erro'] = 'Erro de banco: O MySQL recusou a execução da instrução UPDATE.';
            }
            mysqli_stmt_close($stmtUpdate);
        } else {
            $dados_update['erro'] = 'Erro interno ao preparar a atualização da senha no banco.';
        }
    } else {
        $dados_update['erro'] = 'Inconsistência de dados: O ID do efetivo ou o texto da senha chegaram vazios ao servidor.';
    }

    echo json_encode($dados_update);
    exit;
}

// =========================================================================
// 3. AUTENTICAÇÃO / FORMULÁRIO DE LOGIN (POST form-login)
// =========================================================================
if (isset($_POST['form-login'])) {
    $code  = trim($_POST['code'] ?? '');
    $code  = cleanUrl($code);
    $senha = $_POST['senha'] ?? '';

    if (empty($code) || empty($senha)) {
        echo json_encode([
            'existe'  => false,
            'success' => false,
            'erro'    => 'Preencha a matrícula e a senha.'
        ]);
        exit;
    }

    $sql = "SELECT e.id, e.code, e.nome, a.acesso, a.id_tela AS tela, 
                   a.id_super_usuario AS super, a.id_nivel_acesso, 
                   a.senha, a.id_status AS situacao 
            FROM efetivos e
            INNER JOIN acessos a ON a.efetivo_id = e.id
            WHERE e.code = ? AND a.id_status = 1 
            LIMIT 1";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$row) {
            $dados = [
                'existe'  => false,
                'success' => false,
                'message' => 'Usuário não encontrado ou inativo.'
            ];
        } else {
            if (password_verify($senha, $row['senha'])) {
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['ID']              = $row['id'];
                $_SESSION['NOME']            = $row['nome'];
                $_SESSION['ANO']             = date('Y');
                $_SESSION['NIVEL']           = $row['id_nivel_acesso'];
                $_SESSION['PRIMEIRO_ACESSO'] = true;
                $_SESSION['TELA']            = $row['tela'];

                $dados = [
                    'existe'       => true,
                    'success'      => true,
                    'id_efetivo'   => (int)$row['id'],
                    'motorista_id' => (int)$row['id'],
                    'usuario'      => [
                        'id'       => (int)$row['id'],
                        'code'     => $row['code'],
                        'nome'     => $row['nome'],
                        'nivel'    => (int)$row['id_nivel_acesso'],
                        'tela'     => (int)$row['tela'],
                        'super'    => (int)$row['super'],
                        'situacao' => (int)$row['situacao'],
                        'ano'      => date('Y')
                    ]
                ];
            } else {
                $dados = [
                    'existe'  => false,
                    'success' => false,
                    'message' => 'Matrícula ou senha incorretos.'
                ];
            }
        }

        echo json_encode($dados);
        exit;
    } else {
        http_response_code(500);
        echo json_encode([
            'existe'  => false,
            'success' => false,
            'erro'    => 'Falha interna no servidor de autenticação.'
        ]);
        exit;
    }
}

// Caso o endpoint seja chamado sem nenhum parâmetro reconhecido
http_response_code(400);
echo json_encode([
    'existe'  => false,
    'success' => false,
    'erro'    => 'Requisição inválida ou parâmetros ausentes.'
]);
exit;