<?php
// Configurações de cabeçalho RESTful estrito
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . '/../../../config/config.php';
include_once __DIR__ . '/../../../config/connect.php';

// Validação do Método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["alertas" => null, "lista_veiculos" => [], "mensagem" => "Método não permitido. Utilize GET."]);
    exit;
}

// Recebe os parâmetros do Axios via GET[cite: 3]
$efetivo_id = isset($_GET['efetivo_id']) ? filter_var($_GET['efetivo_id'], FILTER_SANITIZE_NUMBER_INT) : 0;
$busca = isset($_GET['busca']) ? trim(filter_var($_GET['busca'], FILTER_SANITIZE_STRING)) : '';

if (!$efetivo_id) {
    http_response_code(400);
    echo json_encode(["mensagem" => "Identificação do efetivo ausente."]);
    exit;
}

// =========================================================================
// 1. CONSTRUÇÃO DOS ALERTAS DA CAMADA DE DOMÍNIO
// =========================================================================
$alertas = [
    "profile" => true,
    "ciente" => false,
    "alert_hab" => "",
    "alert_permuta" => "",
    "alert_logistica" => 1
];

// Regra de Negócio: Verificação de termo 'ciente' utilizando a tabela mapeada (id, id_efetivo, ciente)[cite: 2]
$query_ciente = "SELECT ciente FROM ciencia_abastecimentos WHERE id_efetivo = ? ORDER BY id DESC LIMIT 1";
$stmt_ciente = mysqli_prepare($conn, $query_ciente);
if ($stmt_ciente) {
    mysqli_stmt_bind_param($stmt_ciente, "i", $efetivo_id);
    mysqli_stmt_execute($stmt_ciente);
    $result_ciente = mysqli_stmt_get_result($stmt_ciente);
    if ($row_ciente = mysqli_fetch_assoc($result_ciente)) {
        $alertas['ciente'] = (bool)$row_ciente['ciente'];
    }
    mysqli_stmt_close($stmt_ciente);
}

// =========================================================================
// 2. CONSTRUÇÃO DA LISTA DE VEÍCULOS
// =========================================================================
$lista_veiculos = [];

// Query baseada estritamente nas colunas existentes: tabela veiculo[cite: 2], 
// cruzada com tabelas de missao/carga e devolucao para determinar status_situacao e data_carga[cite: 2].
$query_veiculos = "
    SELECT 
        v.id, 
        v.placa, 
        v.modelo, 
        v.abastecimento,
        os.data AS data_carga,
        CASE 
            WHEN dev.devolucao = 1 THEN 'DEVOLVIDO'
            WHEN missao.id IS NOT NULL THEN 'CARGUEADO'
            ELSE 'AGUARDANDO'
        END AS status_situacao,
        missao.id AS identificador_checklist
    FROM veiculo v
    LEFT JOIN os_veiculo os ON v.id = os.id_veiculo AND os.id_efetivo = ? 
    LEFT JOIN missao_veiculo missao ON v.id = missao.id_veiculo AND missao.status = 1
    LEFT JOIN devolucao dev ON v.id = dev.id_veiculo
    WHERE v.id_status = 1
";

// Lógica para motor de busca (Axios Params)
if (!empty($busca)) {
    $query_veiculos .= " AND (v.placa LIKE ? OR v.modelo LIKE ?)";
}
$query_veiculos .= " ORDER BY v.modelo ASC";

$stmt_veic = mysqli_prepare($conn, $query_veiculos);

if ($stmt_veic) {
    if (!empty($busca)) {
        $termo_busca = "%" . $busca . "%";
        // 'i' para efetivo_id, 's' para as strings de busca
        mysqli_stmt_bind_param($stmt_veic, "iss", $efetivo_id, $termo_busca, $termo_busca);
    } else {
        mysqli_stmt_bind_param($stmt_veic, "i", $efetivo_id);
    }

    mysqli_stmt_execute($stmt_veic);
    $result_veic = mysqli_stmt_get_result($stmt_veic);

    while ($row = mysqli_fetch_assoc($result_veic)) {
        $lista_veiculos[] = [
            "id" => (int)$row['id'],
            "placa" => $row['placa'],
            "modelo" => $row['modelo'],
            "abastecimento" => $row['abastecimento'] ?? 'Não Informado',
            "data_carga" => $row['data_carga'],
            "status_situacao" => $row['status_situacao'],
            "identificadores" => [
                "checklist_id" => $row['identificador_checklist']
            ]
        ];
    }
    mysqli_stmt_close($stmt_veic);
}

// =========================================================================
// 3. RETORNO JSON PURO
// =========================================================================
http_response_code(200);
echo json_encode([
    "alertas" => $alertas,
    "lista_veiculos" => $lista_veiculos
]);

mysqli_close($conn);
?>