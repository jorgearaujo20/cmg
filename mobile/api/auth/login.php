<?php
// Configurações de cabeçalho para CORS e retorno em JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Inclusão da conexão com o banco de dados (presumindo variável $conn do mysqli)
include_once __DIR__ . '/../../../config/config.php';
include_once __DIR__ . '/../../../config/connect.php';

// Verifica se o método HTTP é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => 0, "mensagem" => "Método não permitido. Utilize POST."]);
    exit;
}

// Captura o payload da requisição JSON
$data = json_decode(file_get_contents("php://input"));

// Validação de tipos e existência dos parâmetros
if (!isset($data->matricula) || !isset($data->senha)) {
    http_response_code(400);
    echo json_encode(["status" => 0, "mensagem" => "Dados incompletos. Matrícula e senha são obrigatórios."]);
    exit;
}

// A matrícula (code) é definida no banco como int(11)[cite: 3]. Validando o tipo.
$matricula = filter_var($data->matricula, FILTER_SANITIZE_NUMBER_INT);
$senha_input = trim($data->senha);

if (empty($matricula) || empty($senha_input)) {
    http_response_code(400);
    echo json_encode(["status" => 0, "mensagem" => "Formato de dados inválido."]);
    exit;
}

// Query SQL respeitando rigorosamente o schema e relacionamentos[cite: 3].
// Relaciona a tabela acessos (que possui efetivo_id, id_status, acesso e senha)
// com a tabela efetivos (que possui a matrícula 'code' e o 'nome').
$query = "SELECT e.id, a.efetivo_id, a.id_status, a.senha, e.nome 
          FROM acessos a 
          INNER JOIN efetivos e ON a.efetivo_id = e.id 
          WHERE e.code = ? 
          LIMIT 1";

// Preparação do statement para evitar SQL Injection
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    // Bind do parâmetro (i = integer, pois code é int(11))[cite: 3]
    mysqli_stmt_bind_param($stmt, "i", $matricula);
    
    // Execução da query
    mysqli_stmt_execute($stmt);
    
    // Obtenção dos resultados
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        
        // Verificação do hash da senha
        if (password_verify($senha_input, $row['senha'])) {         
            
                    $mensagem = "Motorista ACESSO permitido com sucesso";
            // Regra de Negócio: Bloqueio de usuário (status = 2)
            // Avaliando pela coluna de 'id_status'[cite: 3]
            if ((int)$row['id_status'] === 2) {
                    $mensagem = "Motorista INATIVO sem acesso ao sistema";
            }            
            // Regra de Negócio: Restrição Operacional (status = 3)
            // Avaliando pela coluna 'id_status' (Presumindo que status 1 seja o ativo padrão)[cite: 3]
            if ((int)$row['id_status'] === 3) {
                    $mensagem = "Motorista IMPEDIDO de efetuar carga de veículo";
            }
            
            // Regra de Negócio: Autenticação Correta (status = 1)
            // Geração de token de sessão simplificado
            $token_payload = [
                "iat" => time(),
                "exp" => time() + (60 * 60 * 8), // 8 horas
                "data" => [
                    "id" => $row['id'],
                    "efetivo_id" => $row['efetivo_id'],
                    "nome" => $row['nome']
                ]
            ];
            $token = base64_encode(json_encode($token_payload));
            
            http_response_code(200);
            echo json_encode([
                "status" => $row['id_status'],
                "mensagem" => $mensagem,
                "nome" => $row['nome'], // Nome enviado para a exibição no app[cite: 3]
                "token" => $token
            ]);
            
        } else {
            http_response_code(401);
            echo json_encode(["status" => 0, "mensagem" => "Credenciais inválidas."]);
        }
    } else {
        http_response_code(401);
        echo json_encode(["status" => 0, "mensagem" => "Credenciais inválidas ou usuário não encontrado."]);
    }
    
    // Fechamento do statement
    mysqli_stmt_close($stmt);
} else {
    http_response_code(500);
    echo json_encode(["status" => 0, "mensagem" => "Erro interno na preparação da query."]);
}

// Fechamento da conexão
mysqli_close($conn);
?>