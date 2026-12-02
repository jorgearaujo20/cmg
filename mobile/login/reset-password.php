<?php
include_once __DIR__ . '/../../config/config.php';
include_once __DIR__ . '/../../config/connect.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido. Utilize POST.',
    ]);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$efetivo_id = trim((string)($payload['id_efetivo'] ?? ''));
$senha = trim((string)($payload['nova_senha'] ?? ''));

if ($efetivo_id === '' || $senha === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Matrícula e nova senha são obrigatórias.',
    ]);
    exit;
}

$efetivo_id = preg_replace('/\D/', '', $efetivo_id);
if ($efetivo_id === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Matrícula inválida.',
    ]);
    exit;
}

if (strlen($senha) < 6) {
    echo json_encode([
        'success' => false,
        'message' => 'A nova senha deve ter pelo menos 6 caracteres.',
    ]);
    exit;
}

$dbConnection = null;
if (isset($connection) && $connection) {
    $dbConnection = $connection;
} elseif (isset($conn) && $conn) {
    $dbConnection = $conn;
} elseif (isset($conexao) && $conexao) {
    $dbConnection = $conexao;
} elseif (isset($link) && $link) {
    $dbConnection = $link;
}

if (!$dbConnection) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Não foi possível conectar ao banco de dados.',
    ]);
    exit;
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);
$sql = 'UPDATE acessos SET senha = ?, acesso = 1 WHERE efetivo_id = ? LIMIT 1';
$stmt = mysqli_prepare($dbConnection, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno no servidor. Tente novamente mais tarde.',
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'si', $senhaHash, $efetivo_id);
mysqli_stmt_execute($stmt);
$updatedRows = mysqli_stmt_affected_rows($stmt);

mysqli_stmt_close($stmt);

if ($updatedRows <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Não foi possível atualizar a senha. Verifique a matrícula.',
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Senha atualizada com sucesso.',
]);