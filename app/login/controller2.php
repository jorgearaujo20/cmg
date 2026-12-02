<?php
// Configurações de segurança de Sessão antes de iniciar
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

include_once __DIR__ . '/../../config/config.php';
include_once __DIR__ . '/../../config/connect.php';
include_once __DIR__ . '/../../lib/lib_clean_url.php';
include_once __DIR__ . '/../componentes/selects/select.php';

header('Content-Type: application/json; charset=utf-8');
$dados = [];

// 1. CONFIRMAÇÃO DE MATRÍCULA (Com Prepared Statement)
if (isset($_GET['confirma-code'])) {
    $code = trim($_GET['code'] ?? '');
    if (function_exists('cleanUrl')) {
        $code = cleanUrl($code);
    }

    $sql = "SELECT e.code, a.efetivo_id, a.acesso 
            FROM efetivos e 
            INNER JOIN acessos a ON a.efetivo_id = e.id 
            WHERE e.code = ? LIMIT 1";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Se o usuário precisa criar a primeira senha (acesso == 0), autoriza na sessão
            if ((int)$row['acesso'] === 0) {
                $_SESSION['ID_PENDENTE_SENHA'] = (int)$row['efetivo_id'];
            }
            $dados = [
                'id'     => (int)$row['efetivo_id'],
                'acesso' => (int)$row['acesso']
            ];
        } else {
            $dados = ['id' => false];
        }
        mysqli_stmt_close($stmt);
    } else {
        $dados = ['id' => false];
    }
    echo json_encode($dados);
    exit;
}

// 2. DEFINIÇÃO DE PRIMEIRA SENHA (Blindado contra Account Takeover)
if (isset($_POST['senha-nova']) || isset($_GET['senha-nova'])) {
    $dados_update = ['sucesso' => false, 'erro' => ''];

    $inputRaw = file_get_contents('php://input');
    $jsonData = json_decode($inputRaw, true);
    if (is_array($jsonData)) {
        $_POST = array_merge($_POST, $jsonData);
    }

    $id_enviado = (int)($_POST['id'] ?? 0);
    $senha_crua = $_POST['senha'] ?? '';
    $id_sessao  = (int)($_SESSION['ID_PENDENTE_SENHA'] ?? 0);

    // Trava de Segurança 1: Só permite se o ID enviado for o mesmo autorizado na sessão
    if ($id_enviado <= 0 || $id_enviado !== $id_sessao) {
        $dados_update['erro'] = 'Sessão de validação expirada ou inválida. Digite a matrícula novamente.';
    } elseif (strlen($senha_crua) < 6) {
        $dados_update['erro'] = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        $senha_hash = password_hash($senha_crua, PASSWORD_DEFAULT);

        // Trava de Segurança 2: "AND acesso = 0" garante que NUNCA sobrescreva quem já tem senha
        $sqlUpdate = "UPDATE acessos SET senha = ?, acesso = 1 WHERE efetivo_id = ? AND acesso = 0";

        if ($stmtUpdate = mysqli_prepare($conn, $sqlUpdate)) {
            mysqli_stmt_bind_param($stmtUpdate, "si", $senha_hash, $id_sessao);

            if (mysqli_stmt_execute($stmtUpdate) && mysqli_stmt_affected_rows($stmtUpdate) > 0) {
                $dados_update['sucesso'] = true;
                unset($_SESSION['ID_PENDENTE_SENHA']); // Limpa a autorização após o uso
            } else {
                $dados_update['erro'] = 'Este usuário já possui senha configurada ou não pôde ser atualizado.';
            }
            mysqli_stmt_close($stmtUpdate);
        } else {
            $dados_update['erro'] = 'Erro interno ao processar a atualização.';
        }
    }

    echo json_encode($dados_update);
    exit;
}

// 3. FORMULÁRIO DE LOGIN (Com Proteção contra Força Bruta e Session Fixation)
if (isset($_POST['form-login'])) {
    // Controle simples de Força Bruta por Sessão (Bloqueia por 2 minutos após 5 erros)
    $_SESSION['tentativas_login'] = $_SESSION['tentativas_login'] ?? 0;
    $_SESSION['bloqueio_tempo']   = $_SESSION['bloqueio_tempo'] ?? 0;

    if ($_SESSION['tentativas_login'] >= 5 && (time() - $_SESSION['bloqueio_tempo']) < 120) {
        echo json_encode(['existe' => false, 'bloqueado' => true]);
        exit;
    }

    $code = trim($_POST['code'] ?? '');
    if (function_exists('cleanUrl')) {
        $code = cleanUrl($code);
    }
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT e.id, e.code, e.nome, a.acesso, a.id_tela AS tela, 
                   a.id_super_usuario AS super, a.id_nivel_acesso, 
                   a.senha, a.id_status AS situacao 
            FROM efetivos e
            INNER JOIN acessos a ON a.efetivo_id = e.id
            WHERE e.code = ? AND a.id_status = 1 LIMIT 1";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if ((int)$row['acesso'] === 1 && password_verify($senha, $row['senha'])) {
                
                // Zera contador de falhas e regenera o ID da sessão (Evita sequestro de sessão)
                $_SESSION['tentativas_login'] = 0;
                session_regenerate_id(true);

                $_SESSION['ID']              = (int)$row['id'];
                $_SESSION['NOME']            = $row['nome'];
                $_SESSION['ANO']             = date('Y');
                $_SESSION['NIVEL']           = (int)$row['id_nivel_acesso'];
                $_SESSION['SUPER']           = (int)$row['super'];
                $_SESSION['PRIMEIRO_ACESSO'] = true;
                $_SESSION['TELA']            = (int)$row['tela'];
                $_SESSION['ULTIMO_ACESSO']   = time();
                $_SESSION['USER_AGENT']      = $_SERVER['HTTP_USER_AGENT'] ?? '';

                $dados = ['existe' => true];
            } else {
                $_SESSION['tentativas_login']++;
                $_SESSION['bloqueio_tempo'] = time();
                $dados = ['existe' => false];
            }
        } else {
            $_SESSION['tentativas_login']++;
            $_SESSION['bloqueio_tempo'] = time();
            $dados = ['existe' => false];
        }
        mysqli_stmt_close($stmt);
    } else {
        $dados = ['existe' => false];
    }

    echo json_encode($dados);
    exit;
}

// 4. ROTEAMENTO DE TELA DE ACESSO (Lê da Sessão em vez da URL e usa Prepared Statement)
if (isset($_GET['acesso-tela-sistema'])) {
    if (empty($_SESSION['ID'])) {
        http_response_code(401);
        echo json_encode(['erro' => 'Não autenticado']);
        exit;
    }

    $id_efetivo = (int)$_SESSION['ID'];

    $sql = "SELECT a.id_tela AS tela, a.id_super_usuario AS root,
                   e.id_posto_grad, a.id_tipo_acesso AS acesso 
            FROM efetivos e
            INNER JOIN acessos a ON a.efetivo_id = e.id
            WHERE e.id = ? LIMIT 1";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id_efetivo);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($result)) {
            $dados = [
                'pg'     => pg,
                'super'  => (int)$row['root'],
                'tela'   => (int)$row['tela'],
                'posto'  => (int)$row['id_posto_grad'],
                'acesso' => (int)$row['acesso']
            ];
        }
        mysqli_stmt_close($stmt);
    }
    echo json_encode($dados);
    exit;
}

// 5. SELECTS DO FORMULÁRIO
if (isset($_GET['select_options'])) {
    $dados = [
        'situacao'    => selectsId($conn, 'situacoes', 1),
        'instituicao' => selectsId($conn, 'instituicoes', 1),
        'posto_grad'  => selectsId($conn, 'posto_grads', 1),
        'tela'        => selectsId($conn, 'telas', 1),
        'diretoria'   => selectsId($conn, 'diretorias', 1)
    ];
    echo json_encode($dados);
    exit;
}

// 6. CADASTRO DE USUÁRIO (Com Transação Atômica MySQLi)
if (isset($_POST['form-cad-usuario'])) {
    $code        = preg_replace('/[^0-9]/', '', $_POST['code'] ?? '');
    $situacao    = (int)($_POST['situacao'] ?? 0);
    $instituicao = (int)($_POST['instituicao'] ?? 0);
    $posto_grad  = (int)($_POST['posto_grad'] ?? 0);
    $diretoria   = (int)($_POST['diretoria'] ?? 0);
    $senha       = password_hash($_POST['senha'] ?? '', PASSWORD_DEFAULT);

    $nome        = strtoupper($_POST['nome'] ?? '');
    $conteudo_ct = strtr($nome, '`', '-');
    $conteudo_br = str_ireplace("-", "", $conteudo_ct);
    $nome        = strtoupper(trim($conteudo_br));

    $cpf         = preg_replace('/[^0-9]/', '', $_POST['cpf'] ?? '');
    $telefone    = trim($_POST['telefone'] ?? '');
    $cnh         = preg_replace('/[^0-9]/', '', $_POST['cnh'] ?? '');
    $categoria   = strtoupper(trim($_POST['categoria'] ?? ''));
    $data_venc   = $_POST['data'] ?? '';

    if ($diretoria == 5) {
        $tela = 1;
    } elseif ($diretoria == 4) {
        $tela = 2;
    } else {
        $tela = 5;
    }

    $matricula_existe = false;
    $sqlCheck = "SELECT code FROM efetivos WHERE code = ? LIMIT 1";
    if ($stmt = mysqli_prepare($conn, $sqlCheck)) {
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $matricula_existe = (mysqli_stmt_num_rows($stmt) > 0);
        mysqli_stmt_close($stmt);
    }

    if (!$matricula_existe) {
        if (strlen($code) < 8) {
            $dados = 'qtn';
        } elseif (strlen($cpf) < 11 || strlen($cnh) < 11) {
            $dados = 'doc_invalido';
        } else {
            // Inicia Transação: ou grava nas 3 tabelas perfeitamente, ou desfaz tudo
            mysqli_begin_transaction($conn);

            try {
                $sqlInsEfetivo = "INSERT INTO efetivos (code, id_instituicao, id_situacao, id_posto_grad, id_diretoria, nome) 
                                  VALUES (?, ?, ?, ?, ?, ?)";
                $stmt1 = mysqli_prepare($conn, $sqlInsEfetivo);
                mysqli_stmt_bind_param($stmt1, "siiiis", $code, $instituicao, $situacao, $posto_grad, $diretoria, $nome);
                mysqli_stmt_execute($stmt1);
                $efetivo_id = mysqli_insert_id($conn);
                mysqli_stmt_close($stmt1);

                $sqlInsAcesso = "INSERT INTO acessos (efetivo_id, id_status, acesso, senha, id_tipo_acesso, id_nivel_acesso, id_tela) 
                                 VALUES (?, 1, 1, ?, 3, 3, ?)";
                $stmt2 = mysqli_prepare($conn, $sqlInsAcesso);
                mysqli_stmt_bind_param($stmt2, "isi", $efetivo_id, $senha, $tela);
                mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);

                $sqlInsDetalhes = "INSERT INTO efetivo_detalhes (id_efetivo, cpf, cnh, vencimento_cnh, categoria, telefone) 
                                   VALUES (?, ?, ?, ?, ?, ?)";
                $stmt3 = mysqli_prepare($conn, $sqlInsDetalhes);
                mysqli_stmt_bind_param($stmt3, "isssss", $efetivo_id, $cpf, $cnh, $data_venc, $categoria, $telefone);
                mysqli_stmt_execute($stmt3);
                mysqli_stmt_close($stmt3);

                mysqli_commit($conn);
                $dados = true;
            } catch (Exception $e) {
                mysqli_rollback($conn);
                error_log("Erro no cadastro de efetivo: " . $e->getMessage());
                $dados = false;
            }
        }
    } else {
        $dados = 'existe';
    }

    echo json_encode($dados);
    exit;
}