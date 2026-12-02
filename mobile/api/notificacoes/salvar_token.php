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

// --- Lê JSON ---
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

$userId = $data['user_id'] ?? null;
$token  = trim($data['expo_push_token'] ?? '');

echo json_encode(['success' => false, 'dados' => $data['user_id'] . ' - ' . $data['expo_push_token']]);
exit;

// --- Validações ---
/* if (!$userId || $token === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'user_id e expo_push_token são obrigatórios.']);
    exit;
}

// Formato esperado: ExponentPushToken[xxxx] ou ExpoPushToken[xxxx]
if (!preg_match('/^Expo(nent)?PushToken\[.+\]$/', $token)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Token inválido.']);
    exit;
} */