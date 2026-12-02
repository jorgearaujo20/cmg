<?php

    include_once __DIR__ . '/../../config/config.php';
    include_once __DIR__ . '/../../config/connect.php';
    include_once __DIR__ . '/../../lib/lib_clean_url.php';

    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

    /*
     * Tratamento de preflight (CORS)
     */
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
    /*
     * Aceita somente POST
     */
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'success' => false,
            'message' => 'Método não permitido. Utilize POST.',
        ]);

        exit;
    }
    /*
     * Recebe os dados enviados pelo React Native.
     *
     * O Axios está enviando JSON:
     *
     * {
     *     "matricula": "12345",
     *     "senha": "123456"
     * }
     */
    $rawInput = file_get_contents('php://input');

    $payload = json_decode($rawInput, true);
    /*
     * Caso não tenha recebido JSON,
     * tenta utilizar POST tradicional.
     */
    if (!is_array($payload)) {
        $payload = $_POST;
    }
    /*
     * Aceita tanto:
     *
     * matricula
     * ou
     * code
     *
     * senha
     * ou
     * password
     */
    $matricula = trim(
        (string)($payload['matricula'] ?? $payload['code'] ?? '')
    );

    $senha = trim(
        (string)($payload['senha'] ?? $payload['password'] ?? '')
    );

    /*
     * Validação dos dados recebidos.
     */
    if ($matricula === '' || $senha === '') {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Matrícula e senha são obrigatórias.',
        ]);

        exit;
    }

    /*
     * Busca o usuário.
     *
     * A matrícula pode estar em:
     *
     * efetivos.code
     *
     * ou
     *
     * acessos.acesso
     */
    $sql = '
        SELECT
            a.efetivo_id,
            a.id_status,
            a.acesso,
            e.code,
            e.nome,
            a.senha,
            a.id_tipo_acesso,
            a.id_nivel_acesso,
            a.id_tela
        FROM acessos a
        INNER JOIN efetivos e
            ON e.id = a.efetivo_id
        WHERE e.code = ?
           OR a.acesso = ?
        LIMIT 1
    ';

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {

        mysqli_close($conn);

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Erro interno no servidor. Tente novamente mais tarde.',
        ]);

        exit;
    }

    mysqli_stmt_bind_param(
        $stmt,
        'ss',
        $matricula,
        $matricula
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    /*
     * Usuário não encontrado.
     */
    if (!$user) {

        mysqli_close($conn);

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Matrícula ou senha inválidas.',
        ]);

        exit;
    }

    /*
     * Verificação da senha.
     *
     * Primeiro tenta senha com password_hash().
     *
     * Depois mantém compatibilidade com senha
     * armazenada diretamente no banco.
     */
    $senhaValida = false;

    if (!empty($user['senha'])) {

        /*
         * Senha utilizando password_hash()
         */
        if (password_verify($senha, $user['senha'])) {
            $senhaValida = true;
        }

        /*
         * Compatibilidade com senha armazenada
         * diretamente.
         */
        elseif (hash_equals((string)$user['senha'], $senha)) {
            $senhaValida = true;
        }
    }

    /*
     * Senha inválida.
     */
    if (!$senhaValida) {

        mysqli_close($conn);

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Matrícula ou senha inválidas.',
        ]);

        exit;
    }

    /*
     * Usuário bloqueado.
     *
     * Mantendo sua regra atual:
     * id_status = 2
     */
    if ((int)$user['id_status'] === 2) {

        mysqli_close($conn);

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Motorista com status 2 não pode ter acesso.',
        ]);

        exit;
    }

    /*
     * Gera o token.
     *
     * 32 bytes = 64 caracteres hexadecimais.
     */
    $token = bin2hex(random_bytes(32));

    /*
     * Monta a resposta exatamente no formato
     * esperado pelo React Native.
     */
    $resposta = [
        'token' => $token,

        'user' => [
            'matricula' => $matricula,
            'nome' => $user['nome'],

            'id_status' => (int)$user['id_status'],

            'id' => (int)$user['efetivo_id'],

            'id_tipo_acesso' => (int)$user['id_tipo_acesso'],

            'id_nivel_acesso' => (int)$user['id_nivel_acesso'],

            'id_tela' => (int)$user['id_tela']
        ]
    ];

    /*
     * Retorna HTTP 200.
     */
    http_response_code(200);

    echo json_encode(
        $resposta,
        JSON_UNESCAPED_UNICODE
    );

    mysqli_close($conn);

?>