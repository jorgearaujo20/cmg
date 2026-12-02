<?php    
    
    session_start();
    include_once __DIR__ . '/../../config/config.php';
    include_once __DIR__ . '/../../config/connect.php'; 
    include_once __DIR__ . '/../../lib/lib_clean_url.php'; 
    include_once __DIR__ . '/../componentes/selects/select.php'; 

if(isset($_GET['confirma-code'])){
//var_dump($_GET);

    $code = $_GET['code'];
    $code = mysqli_real_escape_string($conn,$code);
    $code = cleanUrl($code);

    $sql = mysqli_query($conn,"SELECT e.code,a.efetivo_id,a.acesso FROM efetivos e 
                                      INNER JOIN acessos a ON a.efetivo_id = e.id
                               WHERE e.code = '$code'");    

    if(mysqli_num_rows($sql) <= 0){

        $dados = ['id'=>false];//Usuário não existe no sistema

    }else{
        $row = mysqli_fetch_assoc($sql);
        
        $dados = ['id'=>$row['efetivo_id'],'acesso'=>$row['acesso']];//usuário existe e talvez precise configurar uma senha
    }
}
   // Mudamos de $_GET para $_POST por segurança e suporte a caracteres especiais
    // Verificação adaptada para aceitar a chamada via GET (URL trigger) ou POST (Corpo)
if (isset($_POST['senha-nova']) || isset($_GET['senha-nova']) || (strpos($_SERVER['REQUEST_METHOD'], 'POST') !== false && isset($_GET['senha-nova']))) {

    // Inicializa o array DTO de resposta que o Axios vai ler no console
    $dados_update = [
        'sucesso'   => false,
        'erro'      => '',
        'php_debug' => [] // Camada de diagnóstico embutida
    ];

    // Salva o estado atual das superglobais originais para análise no console do navegador
    $dados_update['php_debug']['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'];
    $dados_update['php_debug']['RAW_POST']       = $_POST;
    $dados_update['php_debug']['RAW_GET']        = $_GET;

    // CAPTURA INTELIGENTE PARA AXIOS: Se o $_POST estiver vazio, lê o corpo de entrada bruto do JSON
    $inputRaw = file_get_contents('php://input');
    $dados_update['php_debug']['INPUT_STREAM_RAW'] = $inputRaw;
    
    $jsonData = json_decode($inputRaw, true);
    if (is_array($jsonData)) {
        $dados_update['php_debug']['INPUT_STREAM_DECODED'] = $jsonData;
        // Mescla os dados do Axios para que o script consiga usá-los normalmente
        $_POST = array_merge($_POST, $jsonData);
    }

    // Processamento de variáveis conforme suas atribuições originais legadas
    $id         = $_POST['id'] ?? $_GET['id'] ?? 0;
    $senha_crua = $_POST['senha'] ?? $_GET['senha'] ?? '';

    $dados_update['php_debug']['IDENTIFICADORES_CAPTURADOS'] = [
        'id_detectado'          => $id,
        'tamanho_da_senha_crua' => strlen($senha_crua)
    ];

    if ($id > 0 && !empty($senha_crua)) {
        
        // password_hash gera a string criptografada estável de 60 caracteres
        $senha_hash = password_hash($senha_crua, PASSWORD_DEFAULT);
        $dados_update['php_debug']['HASH_GERADO'] = $senha_hash;

        // Query protegida com Prepared Statement
        $sqlUpdate = "UPDATE acessos SET senha = ?, acesso = 1 WHERE efetivo_id = ?";

        if ($stmtUpdate = mysqli_prepare($conn, $sqlUpdate)) {
            mysqli_stmt_bind_param($stmtUpdate, "si", $senha_hash, $id);
            
            if (mysqli_stmt_execute($stmtUpdate)) {
                // Consolida as alterações
                $dados_update['sucesso'] = true;
                $dados_update['erro']    = null;
            } else {
                $dados_update['erro'] = 'Erro de banco: O MySQL recusou a execução da instrução UPDATE.';
                $dados_update['php_debug']['mysql_stmt_error'] = mysqli_stmt_error($stmtUpdate);
            }
            mysqli_stmt_close($stmtUpdate);
        } else {
            $dados_update['erro'] = 'Erro de compilação: O driver MySQL falhou ao preparar a query de atualização.';
            $dados_update['php_debug']['mysql_error'] = mysqli_error($conn);
        }
    } else {
        $dados_update['erro'] = 'Inconsistência de dados: O ID do efetivo ou o texto da senha chegaram vazios ao servidor.';
    }

    // Retorna a resposta limpa em JSON estruturado para o Axios interpretar
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados_update);
    exit;
}

//O usuário não existe no sistema precisa se cadastrar no formulário de cadastro


    //Formulário de login para acessar o sistema 
    if (isset($_POST['form-login'])) {
        // O Prepared Statement já limpa e protege contra SQL Injection nativamente.
        // Use apenas o trim para tirar espaços acidentais que o usuário digitar no início/fim.
        $code = trim($_POST['code']); 
        if (function_exists('cleanUrl')) {
            $code = cleanUrl($code);       
        }
        $senha = $_POST['senha'];
        
        // 1. Prepara a Query com o marcador "?"
        $sql = "SELECT e.id, e.code, e.nome, a.acesso, a.id_tela AS tela, 
                    a.id_super_usuario AS super, a.id_nivel_acesso, 
                    a.senha, a.id_status AS situacao 
                FROM efetivos e
                INNER JOIN acessos a ON a.efetivo_id = e.id
                WHERE e.code = ? AND a.id_status = 1 LIMIT 1";

        // 2. Inicializa e prepara a execução
        $stmt = mysqli_prepare($conn, $sql);
        
        if ($stmt) {
            // 3. Vincula o parâmetro (s = string)
            mysqli_stmt_bind_param($stmt, "s", $code);
            
            // 4. Executa a query
            mysqli_stmt_execute($stmt);
            
            // 5. Obtém o resultado
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) <= 0) {
                $dados = ['existe' => false]; // Usuário não existe ou está inativo
            } else {
                $row = mysqli_fetch_assoc($result);

                // password_verify compara a senha digitada com o hash de 60/255 caracteres do banco
                if (password_verify($senha, $row['senha'])) { 
                    
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }
                    
                    $_SESSION['ID']              = $row['id'];
                    $_SESSION['NOME']            = $row['nome'];
                    $_SESSION['ANO']             = date('Y');
                    $_SESSION['NIVEL']           = $row['id_nivel_acesso']; 
                    $_SESSION['PRIMEIRO_ACESSO'] = true; 
                    $_SESSION['TELA']            = $row['tela'];    
                    
                    $dados = ['existe' => true, 'id_efetivo' => $row['id']]; // Senha correta
                } else {
                    $dados = ['existe' => false]; // Senha incorreta
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $dados = ['existe' => false, 'erro' => 'Falha interna no servidor de autenticação.'];
        }
        
        // Se o seu login for uma requisição AJAX, retorne o cabeçalho JSON:
        // header('Content-Type: application/json');
        // echo json_encode($dados);
        // exit;
    }
    
    //função de acesso ao sistema de acordo com a tela do usuario
    if(isset($_GET['acesso-tela-sistema'])){

        $id_efetivo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT a.id_tela tela,a.id_super_usuario root,
                                          e.id_posto_grad,a.id_tipo_acesso acesso 
                                   FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                   WHERE e.id = '$id_efetivo'");
        $row = mysqli_fetch_assoc($sql);

        $dados = ['pg'=>pg,'super'=>$row['root'],'tela'=>$row['tela'],'posto'=>$row['id_posto_grad'],'acesso'=>$row['acesso']];
    }

    //Selects do formulário
    if(isset($_GET['select_options'])){

        $dados = ['situacao'=>selectsId($conn,'situacoes',1),
                  'instituicao'=>selectsId($conn,'instituicoes',1),
                  'posto_grad'=>selectsId($conn,'posto_grads',1),
                  'tela'=>selectsId($conn,'telas',1),
                  'diretoria'=>selectsId($conn,'diretorias',1)
                 ];
    }

    //Formulário de cadastro do usuário que ainda não tem registro no sistema
    if (isset($_POST['form-cad-usuario'])) {

    // 1. Recebimento e Higienização dos dados principais (Tabela: efetivos)
    $code        = preg_replace('/[^0-9]/', '', $_POST['code']); // Limpa pontos/traços da matrícula
    $situacao    = (int)$_POST['situacao'];
    $instituicao = (int)$_POST['instituicao'];
    $posto_grad  = (int)$_POST['posto_grad'];        
    $diretoria   = (int)$_POST['diretoria'];        
    $senha       = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // Tratamento nativo do Nome (Mantendo sua lógica original de higienização de strings)
    $nome        = strtoupper($_POST['nome']);
    $formato_a   = '`';
    $formato_b   = '-';
    $conteudo_ct = strtr($nome, $formato_a, $formato_b);
    $conteudo_br = str_ireplace("-", "", $conteudo_ct);
    $nome        = strtoupper(trim($conteudo_br));
    
    // 🚀 2. Recebimento dos novos dados do Motorista vindos do Modal Atualizado
    $cpf         = preg_replace('/[^0-9]/', '', $_POST['cpf']);
    $telefone    = trim($_POST['telefone']);
    $cnh         = preg_replace('/[^0-9]/', '', $_POST['cnh']);
    $categoria   = strtoupper(trim($_POST['categoria']));
    $data_venc   = $_POST['data']; // Data de validade da CNH (formato Y-m-d)

    // Definição da regra de negócio para a Tela de Redirecionamento com base na Diretoria
    if ($diretoria == 5) {
        $tela = 1;
    } elseif ($diretoria == 4) {
        $tela = 2;
    } else {
        $tela = 5;
    }

    // Variável padrão de retorno de estado para o Front-end
    $dados = true;

    // 🔒 VALIDAÇÃO A: Verifica via Prepared Statement se a matrícula já existe na base
    $sqlCheck = "SELECT code FROM efetivos WHERE code = ?";
    if ($stmt = mysqli_prepare($conn, $sqlCheck)) {
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $matricula_existe = (mysqli_stmt_num_rows($stmt) > 0);
        mysqli_stmt_close($stmt);
    }

    if (!$matricula_existe) {

        // 🔒 VALIDAÇÃO B: Validação de tamanho seguro do dígito da matrícula
        if (strlen($code) < 8) {
            $dados = 'qtn'; // Quantidade de dígitos menor que 8
        } 
        // 🔒 VALIDAÇÃO C: Validação de consistência documental para o motorista
        elseif (strlen($cpf) < 11 || strlen($cnh) < 11) {
            $dados = 'doc_invalido'; // CPF ou CNH incompletos
        } 
        else {
            
            // 🔄 Início do bloco transacional de persistência
            // PASSO 1: Insere o registro na tabela pai (efetivos)
            $sqlInsEfetivo = "INSERT INTO efetivos (code, id_instituicao, id_situacao, id_posto_grad, id_diretoria, nome) 
                              VALUES (?, ?, ?, ?, ?, ?)";
            
            if ($stmt = mysqli_prepare($conn, $sqlInsEfetivo)) {
                mysqli_stmt_bind_param($stmt, "siiiis", $code, $instituicao, $situacao, $posto_grad, $diretoria, $nome);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            // Captura o ID auto-incremental gerado para vincular às tabelas filhas
            $efetivo_id = mysqli_insert_id($conn);

            if ($efetivo_id > 0) {
                
                // PASSO 2: Insere as credenciais de segurança e nível (Tabela: acessos)
                $sqlInsAcesso = "INSERT INTO acessos (efetivo_id, id_status, acesso, senha, id_tipo_acesso, id_nivel_acesso, id_tela) 
                                 VALUES (?, 1, 1, ?, 3, 3, ?)";
                
                if ($stmt = mysqli_prepare($conn, $sqlInsAcesso)) {
                    mysqli_stmt_bind_param($stmt, "isi", $efetivo_id, $senha, $tela);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }

                // 🚀 PASSO 3: Gravação dos novos dados estendidos do motorista (Tabela: efetivo_detalhes)
                $sqlInsDetalhes = "INSERT INTO efetivo_detalhes (id_efetivo, cpf, cnh, vencimento_cnh, categoria, telefone) 
                                   VALUES (?, ?, ?, ?, ?, ?)";
                
                if ($stmt = mysqli_prepare($conn, $sqlInsDetalhes)) {
                    mysqli_stmt_bind_param($stmt, "isssss", $efetivo_id, $cpf, $cnh, $data_venc, $categoria, $telefone);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
                
                $dados = true; // Todo o ecossistema de tabelas foi populado com sucesso
            } else {
                $dados = false; // Falha grave de gravação na tabela pai
            }
        }
        
    } else {
        $dados = 'existe'; // A matrícula informada já possui cadastro ativo
    }
}

    echo json_encode($dados);