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

$matricula = trim((string)($payload['matricula'] ?? ''));
if ($matricula === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Matrícula é obrigatória.',
    ]);
    exit;
}

$matricula = preg_replace('/\D/', '', $matricula);
if ($matricula === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Matrícula inválida.',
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

$sql = 'SELECT a.efetivo_id, a.id_status, a.acesso, a.senha, a.id_tipo_acesso, a.id_nivel_acesso, a.id_tela
        FROM acessos a
        INNER JOIN efetivos e ON e.id = a.efetivo_id
        WHERE e.code = ?
        LIMIT 1';
$stmt = mysqli_prepare($dbConnection, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno no servidor. Tente novamente mais tarde.',
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $matricula);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$user) {
    echo json_encode([
        'success' => false,
        'message' => 'Matrícula não encontrada.',
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'data' => [
        'acesso' => (string)$user['acesso'],
        'efetivo_id' => (int)$user['efetivo_id'],
    ],
]);