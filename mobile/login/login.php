<?php

    include_once __DIR__ . '/../../config/config.php';
    include_once __DIR__ . '/../../config/connect.php';
    include_once __DIR__ . '/../../lib/lib_clean_url.php';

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

        $rawInput = file_get_contents('php://input');
        $payload = json_decode($rawInput, true);
        if (!is_array($payload)) {
            $payload = $_POST;
        }

        $matricula = trim((string)($payload['matricula'] ?? $payload['code'] ?? ''));
        $senha = trim((string)($payload['senha'] ?? $payload['password'] ?? ''));

        if ($matricula === '' || $senha === '') {
            echo json_encode([
                'success' => false,
                'message' => 'Matrícula e senha são obrigatórias.',
            ]);
            exit;
        }

        $sql = 'SELECT a.efetivo_id, a.id_status, a.acesso, a.senha, a.id_tipo_acesso, a.id_nivel_acesso, a.id_tela
                FROM acessos a
                INNER JOIN efetivos e ON e.id = a.efetivo_id
                WHERE e.code = ? OR a.acesso = ?
                LIMIT 1';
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

        mysqli_stmt_bind_param($stmt, 'ss', $matricula, $matricula);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$user) {
            mysqli_close($conn);
            echo json_encode([
                'success' => false,
                'message' => 'Matrícula ou senha inválidas.',
            ]);
            exit;
        }

        $senhaValida = password_verify($senha, $user['senha']) || hash_equals($user['senha'], $senha);
        if (!$senhaValida) {
            mysqli_close($conn);
            echo json_encode([
                'success' => false,
                'message' => 'Matrícula ou senha inválidas.',
            ]);
            exit;
        }

        if ((int)$user['id_status'] === 2) {
            mysqli_close($conn);
            echo json_encode([
                'success' => false,
                'message' => 'Motorista com status 2 não pode ter acesso.',
            ]);
            exit;
        }

        $token = bin2hex(random_bytes(16));

        echo json_encode([
            'success' => true,
            'message' => 'Acesso autorizado.',
            'data' => [
                'token' => $token,
                'nome' => $user['acesso'],
                'id_status' => (int)$user['id_status'],
                'efetivo_id' => (int)$user['efetivo_id'],
                'id_tipo_acesso' => (int)$user['id_tipo_acesso'],
                'id_nivel_acesso' => (int)$user['id_nivel_acesso'],
                'id_tela' => (int)$user['id_tela'],
                'acesso' => $user['acesso'],
            ],
        ]);

        mysqli_close($conn);

    /* //############################################################ 
    if(isset($_POST['form-login'])){
        $code = mysqli_real_escape_string($conn,$_POST['code']); 
        $code = cleanUrl($code);       
        $senha = $_POST['senha'];

        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla,a.id_status situacao,
                                          a.senha,a.acesso 
                                   FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE e.code = '$code' AND a.id_status = 1");

        if(mysqli_num_rows($sql) <= 0){
            $dados = ['situacao'=>'code'];//verificação se o usuário existe ou não
        }else{
            $row = mysqli_fetch_assoc($sql);
           
                if(password_verify($senha, $row['senha'])){ 
                    $dados = ['situacao'=>'existe','id'=>$row['id'],'efetivo'=>$row['sigla'].' - '.$row['nome']];//senha está ok
                }else{
                    $dados = ['situacao'=>'senha'];//senha errada
                }         
        }
    }

    //######################################################################################
    if(isset($_GET['senha-nova'])){

        $id = $_GET['id'];
        $senha = password_hash($_GET['senha'],PASSWORD_DEFAULT);

        mysqli_query($conn,"UPDATE acessos SET
                                   senha = '$senha',
                                   acesso = 1
                            WHERE efetivo_id = '$id'");

    }

    //#####################################################################################################################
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

    echo json_encode($dados); */
?>