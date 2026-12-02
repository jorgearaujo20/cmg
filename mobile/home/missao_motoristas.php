<?php
include_once __DIR__ . '/../../config/config.php';
include_once __DIR__ . '/../../config/connect.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// 🔒 Sanitização de entrada
$id_usuario_sistema = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
$pesquisa = mysqli_real_escape_string($conn, $_GET['pesquisa'] ?? '');

// Estrutura base da resposta que o TypeScript (MissionsResponse) espera
$response = [
    'success' => false,
    'message' => '',
    'data' => [
        'profile' => false,
        'alert_hab' => false,
        'alert' => 0,
        'lista' => []
    ]
];

try {
    if (empty($id_usuario_sistema)) {
        throw new Exception("ID do usuário não fornecido.");
    }

    // =========================================================================
    // 1️⃣ VERIFICAÇÃO DA CNH (HABILITAÇÃO)
    // =========================================================================
    $sql3 = mysqli_query($conn, "SELECT vencimento_cnh FROM efetivo_detalhes WHERE id_efetivo = '$id_usuario_sistema'");
    
    if (mysqli_num_rows($sql3) > 0) {
        $row3 = mysqli_fetch_assoc($sql3);
        $date_current = strtotime(date('Y-m-d'));
        $date_sistem = strtotime($row3['vencimento_cnh']);                
        
        $response['data']['profile'] = true;

        if ($date_sistem <= $date_current) {
            $response['data']['alert_hab'] = 'Sua Habilitação perdeu a validade';
        } else {
            $dias = floor(($date_sistem - $date_current) / 86400);
            if ($dias <= 30) {
                $response['data']['alert_hab'] = "Habilitação Faltando {$dias} dias para perder a validade";
            }
        }
    }

    // =========================================================================
    // 2️⃣ VERIFICAÇÃO DE PASSAGEM DE CARGA (Alerta Global do Motorista)
    // =========================================================================
    // Executado apenas UMA vez (fora do laço) para alta performance
    $sql2 = mysqli_query($conn, "SELECT e.nome as efetivo, pg.sigla, pc.id_km 
                                 FROM passagem_cargas pc
                                 INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                                 INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                 WHERE pc.id_efetivo_recebendo = '$id_usuario_sistema' AND pc.status = 0 LIMIT 1");
    
    if ($sql2 && mysqli_num_rows($sql2) > 0) {
        $row2 = mysqli_fetch_assoc($sql2);
        $response['data']['alert'] = 2; // Tem uma carga do colega
        $response['data']['alert_descricao'] = $row2['sigla'] . ' - ' . $row2['efetivo'] . ' está passando uma carga. ACEITAR?';
        $response['data']['id_km'] = (int) $row2['id_km'];
        $response['data']['id_missao_motorista'] = (int) $id_usuario_sistema;
    }

    // =========================================================================
    // 3️⃣ BUSCA DA LISTA DE MISSÕES/VEÍCULOS DO MOTORISTA
    // =========================================================================
    $filtro_pesquisa = "";
    if (!empty($pesquisa)) {
        $filtro_pesquisa = " AND (v.placa LIKE '%$pesquisa%' OR v.modelo LIKE '%$pesquisa%') ";
    }

    $queryStr = "SELECT mm.id, v.placa, v.modelo, km.km_chegada, km.created,
                        mm.id_km_veiculo AS id_km, v.abastecimento
                 FROM missao_motoristas mm
                 INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                 INNER JOIN veiculos v ON v.id = km.id_veiculo
                 WHERE mm.id_efetivo = '$id_usuario_sistema' 
                 $filtro_pesquisa
                 ORDER BY mm.id DESC";

    $sql = mysqli_query($conn, $queryStr);

    if (!$sql) {
        throw new Exception("Erro ao consultar veículos.");
    }

    $response['success'] = true;

    while ($row = mysqli_fetch_assoc($sql)) {
        $id_missao = $row['id'];
        $checklist_exists = false;

        // Se a viatura AINDA NÃO CHEGOU, verificamos o Checklist
        if (empty($row['km_chegada'])) {
            $sql1 = mysqli_query($conn, "SELECT id FROM checklist_motoristas WHERE id_missao_motorista = '$id_missao'");
            
            if (mysqli_num_rows($sql1) > 0) {
                $checklist_exists = true;
            } else {
                // Se não tem checklist e o alerta atual não for o "2" (Passagem de carga é prioridade), pede pra Carguear
                if ($response['data']['alert'] === 0) {
                    $response['data']['alert'] = 1; 
                }
            }
        }else{
            // Se a viatura JÁ CHEGOU, o checklist não é mais obrigatório, então consideramos como "existe" para liberar a visualização
            $checklist_exists = true;
        }

        // Formatação exata para o TypeScript: MissionVehicle[]
        $response['data']['lista'][] = [
            'id' => (int) $row['id'],
            'placa' => $row['placa'],
            'marca_modelo' => $row['modelo'],
            'tipo_abastecimento' => $row['abastecimento'],
            'abastecimento' => $row['abastecimento'],
            'data_hora_carga' => date('d/m/Y', strtotime($row['created'])),
            'km_chegada' => !empty($row['km_chegada']) ? $row['km_chegada'] : null,
            'checklist_exists' => $checklist_exists,
            'id_km' => (int) $row['id_km'],
            'created' => $row['created']
        ];
    }

    echo json_encode($response);
    exit;

} catch (Exception $e) {
    // Caso caia em algum erro, devolve no formato que o Axios consegue ler
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    echo json_encode($response);
    exit;
}