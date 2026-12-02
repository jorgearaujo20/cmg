<?php
// Cabeçalhos obrigatórios para API consumida via Axios / React Native
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-cache, must-revalidate");

// Responde imediatamente às requisições preflight (OPTIONS) do Axios
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../config/connect.php';
require_once __DIR__ . '/../../../app/dirtrans/midia_app/models/midia_repository.php';

// ============================================================================
// MÍDIAS DO APLICATIVO - popup da tela principal do motorista
// GET mobile/api/midia/controller.php?lista-midias
//
// Resposta:
// {
//   "success": true,
//   "total": 2,
//   "midias": [
//     { "id": 3, "titulo": "...", "legenda": "...", "tipo": "imagem"|"video",
//       "mime": "image/jpeg", "url": "https://.../app/dirtrans/midia_app/arquivos/midia-xxx.jpg" }
//   ]
// }
// Somente mídias ativas e dentro do período, na ordem definida no DIRTRANS.
// ============================================================================

if (isset($_GET['lista-midias'])) {

    // URL base absoluta (funciona em localhost/cmg e na raiz do domínio de produção)
    $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $raiz      = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'], 4)), '/');
    $baseUrl   = $protocolo . '://' . $_SERVER['HTTP_HOST'] . $raiz . '/';

    $midias = array_map(function ($m) use ($baseUrl) {
        return [
            'id'      => (int)$m['id'],
            'titulo'  => $m['titulo'],
            'legenda' => $m['legenda'] ?? '',
            'tipo'    => $m['tipo'],
            'mime'    => $m['mime'],
            'url'     => $baseUrl . midia_app_caminho_web($m['arquivo']),
        ];
    }, midia_app_listar_exibicao($conn));

    echo json_encode(['success' => true, 'total' => count($midias), 'midias' => $midias], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Operação desconhecida.']);
