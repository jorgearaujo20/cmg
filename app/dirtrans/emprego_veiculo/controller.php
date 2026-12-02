<?php 

    session_start(); 
    include_once __DIR__ . '/../../../config/config.php';
    include_once __DIR__ . '/../../../config/connect.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    // =========================================================================
    // 1. REQUISIÇÃO DO PAINEL DE FROTAS (KPI: Pico de Veículos na Rua)
    // =========================================================================
    if (isset($_GET['data_inicio']) && isset($_GET['data_fim'])) {
        
        // Define o cabeçalho estritamente como JSON para o jQuery ler corretamente
        header('Content-Type: application/json; charset=utf-8');

        $data_inicio = trim($_GET['data_inicio']);
        $data_fim    = trim($_GET['data_fim']);

        // Validação de segurança no backend
        if (empty($data_inicio) || empty($data_fim)) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Período não informado ao servidor.']);
            exit; // Interrompe para não carregar mais nada
        }

        // ATENÇÃO: Substitua '$conn' abaixo pelo nome da variável de conexão 
        // usada dentro do seu arquivo 'connect.php' (ex: $conn, $link, etc.)
        $data_inicio_segura = mysqli_real_escape_string($conn, $data_inicio);
        $data_fim_segura    = mysqli_real_escape_string($conn, $data_fim);

        // A Query refatorada com filtro dinâmico de datas (BETWEEN)
        $sql = "SELECT 
                    DATE(created) AS dia_com_mais_saidas_pendentes,
                    COUNT(DISTINCT id_veiculo) AS quantidade_veiculos
                FROM km_veiculos
                WHERE DATE(created) BETWEEN '$data_inicio_segura' AND '$data_fim_segura'
                  AND (DATE(updated) > DATE(created) OR updated IS NULL)
                GROUP BY DATE(created)
                ORDER BY quantidade_veiculos DESC
                LIMIT 1";

        $resultado = mysqli_query($conn, $sql);

        if ($resultado) {
            $dados = mysqli_fetch_assoc($resultado);
            
            if ($dados) {
                // Converte a data de (AAAA-MM-DD) para (DD/MM/AAAA)
                $data_formatada = date('d/m/Y', strtotime($dados['dia_com_mais_saidas_pendentes']));
                
                echo json_encode([
                    'status' => 'sucesso',
                    'dia' => $data_formatada,
                    'quantidade' => (int)$dados['quantidade_veiculos']
                ]);
            } else {
                // Caso não haja NENHUM veículo na rua no período pesquisado
                echo json_encode([
                    'status' => 'sucesso',
                    'dia' => 'Nenhum registro',
                    'quantidade' => 0
                ]);
            }
        } else {
            // Tratamento de erro do banco de dados
            echo json_encode([
                'status' => 'erro',
                'mensagem' => 'Erro interno na query: ' . mysqli_error($conn)
            ]);
        }
        
        // O exit() é OBRIGATÓRIO aqui. Ele impede que o restante do controller.php
        // envie códigos HTML da função de listagem para o painel, o que quebraria o JSON.
        exit;
    }
    // =========================================================================
    // FIM DA REQUISIÇÃO DO PAINEL DE FROTAS
    // =========================================================================



    // =========================================================================
    // 2. RESTANTE DO SEU CÓDIGO (Listagem, Cadastro, Edição, etc)
    // =========================================================================
    
    // Provavelmente o código da sua variável url (axios.get(url+`?lista&pesquisa=${pesquisa}`)) começa aqui.
    if (isset($_GET['lista'])) {
        // ... seu código original da listagem ...
    }

?>