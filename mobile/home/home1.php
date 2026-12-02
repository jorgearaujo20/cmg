<?php

    include_once __DIR__ . '/../../config/config.php';
    include_once __DIR__ . '/../../config/connect.php';
    include_once __DIR__ . '/../../lib/lib_clean_url.php';

    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

    // Tratamento de preflight (CORS)
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    // A requisição no React Native foi feita com api.get(), então esperamos um GET
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['message' => 'Método não permitido. Utilize GET.']);
        exit;
    }

    /**
     * 1. AUTENTICAÇÃO
     * Aqui você pegaria o Token enviado no cabeçalho pelo React Native
     * e faria um SELECT para descobrir qual é o motorista logado.
     * Exemplo: $headers = apache_request_headers(); $token = $headers['Authorization'];
     */

    /**
     * 2. BUSCA NO BANCO DE DADOS (SIMULAÇÃO)
     * Substitua as variáveis abaixo pelos resultados reais do seu banco (mysqli_fetch_assoc).
     */

    $id_efetivo = $_GET['userId']; // Simulação: ID do motorista logado

    $sql = mysqli_query($conn, "SELECT e.id, e.nome, e.code matricula, i.nome instituicao,
                                       pg.sigla posto_grad, d.nome diretoria,ed.cpf, 
                                       ed.cnh, ed.vencimento_cnh, ed.categoria, ed.telefone 
                                FROM efetivos e 
                                       INNER JOIN instituicoes i ON e.id_instituicao = i.id 
                                       INNER JOIN posto_grads pg ON e.id_posto_grad = pg.id
                                       INNER JOIN diretorias d ON e.id_diretoria = d.id
                                       INNER JOIN efetivo_detalhes ed ON e.id = ed.id_efetivo
                                WHERE e.id = '".$id_efetivo."'");
    $user = mysqli_fetch_assoc($sql);

    $sql1 = mysqli_query($conn,"SELECT v.placa, v.modelo, v.cor, locadora, v.abastecimento, v.ano, v.renavam,
                                     
                                FROM missao_motoristas mm 
                                       INNER JOIN km_veiculos km ON mm.id_km_veiculo = km.id
                                       INNER JOIN veiculos v ON km.id_veiculo = v.id
                                       INNER JOIN deslocamento_veiculos dv ON dv.id = km.id_deslocamento
                                WHERE mm.id = '".$user['id']."'");
    $carga = mysqli_fetch_assoc($sql1);     

    $motorista = [
        'nome' => $user['nome'],
        'matricula' => $user['matricula'],
        'graduacao' => $user['posto_grad'],
        'posto' => $user['posto_grad'],
        'instituicao' => $user['instituicao']
    ];

    $habilitacao = [
        'situacao' => 'Regular',
        'categoria' => $user['categoria'],
        'validade' => $user['vencimento_cnh'],
        'pontos' => 0
    ];

    $veiculo = [
        'id' => '10',
        'placa' => 'ABC-1234',
        'modelo' => 'Hilux',
        'marca' => 'Toyota',
        'status' => 'Ativo'
    ];

    // Se o motorista não tiver carga, deixe como null.
    $carga = [
        'situacao' => 'Em trânsito',
        'descricao' => 'Materiais de expediente',
        'origem' => 'Base Central',
        'destino' => 'Posto Avançado 02'
    ];

    $alertas = [
        'informacoesPessoaisPendentes' => false,
        'cargaRecebida' => true,
        'mensagens' => ['Dirija com segurança.', 'Revisão do veículo programada para amanhã.']
    ];

    /**
     * 3. MONTAGEM DA RESPOSTA (O contrato com o React Native)
     * Essa estrutura bate perfeitamente com a interface 'HomeData' do seu app.
     */
    $resposta = [
        'motorista' => $motorista,
        'habilitacao' => $habilitacao,
        'situacaoPerfil' => 'completo', // ou 'pendente'
        'informacoesPessoaisPendentes' => false,
        'veiculo' => $veiculo,
        'carga' => $carga,
        'cargaEmAberto' => true,
        'solicitacaoCarga' => null, // null pois não há requisição de carga pendente agora
        'alertas' => $alertas
    ];

    // Retorna HTTP 200 (Sucesso) e os dados em JSON
    http_response_code(200);
    echo json_encode($resposta);

    mysqli_close($conn);