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


if(isset($_GET['lista-plano-ferias'])){
        
        $id_usuario_sistema = (int)$_GET['id']; // Pegando o ID enviado pelo app

        $sql = mysqli_query($conn,"SELECT pf.*, e.id_diretoria FROM plano_ferias pf
                                   INNER JOIN efetivos e ON e.id = pf.id_efetivo
                                   WHERE e.id = '$id_usuario_sistema'
                                   AND e.id_diretoria = 4 
                                   ORDER BY pf.id DESC");
        
        $dados = [
            'lista' => [],
            'ano' => false
        ];

        if(mysqli_num_rows($sql) > 0){
            while($row = mysqli_fetch_assoc($sql)){
                // Adiciona os dados como um array no lugar do HTML
                $dados['lista'][] = [
                    'id' => $row['id'],
                    'ano' => $row['ano'],
                    'aprovacao' => $row['aprovacao']
                ];
                $dados['ano'] = $row['ano'];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados);
        exit;
    }

//######################################################################################################
    if (isset($_POST['form-cad-plano-ferias'])) {
        // 1. Pega o ID enviado pelo app via FormData
        $id_usuario_sistema = (int)$_POST['id_efetivo'];
        
        $efetivacao = $_POST['efetivacao'];
        $ano = $_POST['ano'];
        $setor = $_POST['setor'];
        $qtn_dias = $_POST['qtn_dias'];
        $dados = true;
        $values = []; // Inicializa a variável para evitar erros

        // Usa ?? [] para evitar alertas caso o React Native não envie a chave vazia
        if (!empty(array_filter($_POST['data10_1'] ?? []))) {

            for ($i = 0; $i < count($_POST['data10_1']); $i++) { 
                $periodo_string = "[" . implode(",", [$_POST['data10_1'][$i]]) . "]";
                $values[] = mysqli_real_escape_string($conn, $periodo_string);
            }
            $periodo = implode(',', $values);

        } elseif (!empty(array_filter($_POST['data15_1'] ?? []))) {

            for ($i = 0; $i < count($_POST['data15_1']); $i++) { 
                $periodo_string = "[" . implode(",", [$_POST['data15_1'][$i]]) . "]";
                $values[] = mysqli_real_escape_string($conn, $periodo_string);
            }
            $periodo = implode(',', $values);

        } else {

            $datas = array_filter($_POST['data30'] ?? []); // remove datas vazias
            $duplicadas = array_diff_assoc($datas, array_unique($datas));                

            if (!empty($duplicadas) && $setor <= 4) {
                $dados = false;
                
                // Retorna o erro imediatamente em JSON
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($dados);
                exit;
            }

            // Reindexa o array para garantir que o for() não quebre após o array_filter
            $datas = array_values($datas); 
            
            for ($i = 0; $i < count($datas); $i++) { 
                $periodo_string = "[" . implode(",", [$datas[$i]]) . "]";
                $values[] = mysqli_real_escape_string($conn, $periodo_string);
            }
            $periodo = implode(',', $values);
        }     
           
        if ($dados) {
            mysqli_query($conn, "INSERT INTO plano_ferias (id_efetivo, ano, efetivado, setor, dias, periodo)
                                 VALUES ('$id_usuario_sistema', '$ano', '$efetivacao', '$setor', '$qtn_dias', '$periodo')");
        }

        // 2. Retorna a resposta para o Axios do React Native ler
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados);
        exit;
    }

    //######################################################################################################

    if (isset($_GET['detalhes-plano-ferias'])) {
        
        // Captura o ID do plano enviado pelo aplicativo
        $id_plano = (int)$_GET['id'];
        
        $sql = mysqli_query($conn, "SELECT pf.* 
                                    FROM plano_ferias pf 
                                    WHERE pf.id = '$id_plano'");
                                    
        if (mysqli_num_rows($sql) > 0) {
            $dados = mysqli_fetch_assoc($sql);
            
            // Prevenção de erro: Se não houver período aprovado ainda (NULL no banco), devolve vazio
            if (empty($dados['periodo_aprovado'])) {
                $dados['periodo_aprovado'] = "";
            }
        } else {
            $dados = false;
        }

        // Retorna os dados em JSON para o Axios do React Native
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados);
        exit;
    }