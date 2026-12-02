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
require_once __DIR__ . '/../../../lib/lib_upload_file.php';

// ============================================================================
// 4. ORQUESTRADOR PRINCIPAL (CONTROLLER) - ADAPTADO PARA API REST / REACT NATIVE
// ============================================================================


    if(isset($_GET['data-profile'])){
        // 1. Segurança: Força o ID a ser um número inteiro
        $id_usuario_sistema = (int)$_GET['id'];
        $dados = []; // Inicializa o array para evitar erros
        $sql = mysqli_query($conn,"SELECT e.id,e.nome,e.code,pg.nome pg,i.nome instituicao
                                   FROM efetivos e 
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                          INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                   WHERE e.id = '$id_usuario_sistema'");
        
        // Verifica se encontrou o usuário
        if ($row = mysqli_fetch_assoc($sql)) {
            $dados['data'] = $row;

            $sqlDetalhes = mysqli_query($conn,"SELECT cpf,cnh,vencimento_cnh,categoria,telefone
                                       FROM efetivo_detalhes
                                       WHERE id_efetivo = '".$row['id']."'");
            
            if(mysqli_num_rows($sqlDetalhes) <= 0){
                $dados['details'] = false;
            }else{
                $rowDetalhes = mysqli_fetch_assoc($sqlDetalhes);
                $rowDetalhes['vencimento_cnh'] = date('d/m/Y',strtotime($rowDetalhes['vencimento_cnh']));
                $dados['details'] = $rowDetalhes;
            }
        } else {
            // Se o ID for inválido ou não existir, devolve vazio
            $dados['data'] = false;
            $dados['details'] = $id_usuario_sistema;
        }
        // 2. Transforma o resultado em JSON e devolve para o aplicativo
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados);
        exit; // Encerra a execução para não misturar com HTML de outras partes do arquivo
    }
//######################################################################################################
if (isset($_GET['dados-profile-modal'])) {
    // Inicializa o buffer de logs para depuração no console
    $id_usuario_sistema = (int)$_GET['id'];

    /* $dados['debug_server'] = [
        'modulo' => 'Perfil Modal — Sistema CMG',
        'etapas' => ['Disparou gatilho: dados-profile-modal'],
        'banco_dados' => []
    ]; */
    // Query otimizada que traz dados do efetivo e seus detalhes em um único disparo seguro
    $sql = "SELECT e.id, e.nome, e.code, pg.id AS pg, i.id AS instituicao,
                   ed.cpf, ed.cnh, ed.vencimento_cnh, ed.categoria, ed.telefone
            FROM efetivos e 
            INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
            INNER JOIN instituicoes i ON i.id = e.id_instituicao
            LEFT JOIN efetivo_detalhes ed ON ed.id_efetivo = e.id
            WHERE e.id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id_usuario_sistema);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($result)) {
            // Separa os nós exatamente no formato esperado pelo seu jQuery original
            $dados['data'] = [
                'id'          => $row['id'],
                'nome'        => $row['nome'],
                'code'        => $row['code'],
                'pg'          => $row['pg'],
                'instituicao' => $row['instituicao']
            ];

            // Verifica se a tabela efetivo_detalhes possui CNH preenchida
            if (!empty($row['cnh'])) {
                $dados['details'] = [
                    'cpf'            => $row['cpf'],
                    'cnh'            => $row['cnh'],
                    'data_cnh'       => $row['vencimento_cnh'],
                    'vencimento_cnh' => date('d/m/Y', strtotime($row['vencimento_cnh'])),
                    'categoria'      => $row['categoria'],
                    'telefone'       => $row['telefone']
                ];
                //$dados['debug_server']['banco_dados']['status_detalhes'] = 'Possui registro de CNH';
            } else {
                $dados['details'] = false;
                //$dados['debug_server']['banco_dados']['status_detalhes'] = 'Militar sem CNH cadastrada';
            }
        } else {
            //$dados['debug_server']['banco_dados']['status_detalhes'] = 'Efetivo não localizado';
        }
        mysqli_stmt_close($stmt);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados);
        exit;
    }
}

//########################################################################################################
if (isset($_POST['form-edit-profile'])) {
    // Extração e higienização inicial das variáveis recebidas por POST
    $id_efetivo  = (int)$_POST['id_efetivo'];
    $nome        = strtoupper(trim($_POST['nome']));
    $graduacao   = (int)$_POST['graduacao'];
    $instituicao = (int)$_POST['instituicao'];       
    $telefone    = trim($_POST['telefone']);
    $cpf         = preg_replace('/[^0-9]/', '', $_POST['cpf']); // Remove máscaras se houver
    $cnh         = preg_replace('/[^0-9]/', '', $_POST['cnh']); // Remove máscaras se houver
    $data        = $_POST['data'];
    $categoria        = $_POST['categoria'];
    // Validação de consistência do tamanho dos documentos obrigatórios
    if (strlen($cpf) < 11 || strlen($cnh) < 11) {
        $dados = false;
    } else {
        // Resposta padrão de sucesso esperada pelo Axios/jQuery
        $dados = true;
        // 🔍 Passo 1: Verifica de forma segura se o registro estendido já existe
        $existe_detalhe = false;
        $sqlCheck = "SELECT id FROM efetivo_detalhes WHERE id_efetivo = ?";
        
        if ($stmt = mysqli_prepare($conn, $sqlCheck)) {
            mysqli_stmt_bind_param($stmt, "i", $id_efetivo);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $existe_detalhe = true;
            }
            mysqli_stmt_close($stmt);
        }
        // 📝 Passo 2: Persistência na tabela efetivo_detalhes (INSERT ou UPDATE)
        if (!$existe_detalhe) {
            $sqlIns = "INSERT INTO efetivo_detalhes (id_efetivo, cpf, cnh, vencimento_cnh, categoria, telefone) 
                       VALUES (?, ?, ?, ?, ?, ?)";
            
            if ($stmt = mysqli_prepare($conn, $sqlIns)) {
                mysqli_stmt_bind_param($stmt, "isssss", $id_efetivo, $cpf, $cnh, $data, $categoria, $telefone);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $sqlUpd = "UPDATE efetivo_detalhes SET 
                            cpf = ?, 
                            cnh = ?, 
                            vencimento_cnh = ?, 
                            categoria = ?, 
                            telefone = ? 
                       WHERE id_efetivo = ?";
            
            if ($stmt = mysqli_prepare($conn, $sqlUpd)) {
                mysqli_stmt_bind_param($stmt, "sssssi", $cpf, $cnh, $data, $categoria, $telefone, $id_efetivo);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
        // 🪖 Passo 3: Atualização cadastral na tabela principal (efetivos)
        $sqlUpdPai = "UPDATE efetivos SET 
                        nome = ?, 
                        id_posto_grad = ?, 
                        id_instituicao = ? 
                      WHERE id = ?";
        
        if ($stmt = mysqli_prepare($conn, $sqlUpdPai)) {
            mysqli_stmt_bind_param($stmt, "siii", $nome, $graduacao, $instituicao, $id_efetivo);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados);
    exit;
}