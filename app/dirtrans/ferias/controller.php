<?php
    session_start(); 
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php';
    //include_once __DIR__.'/../../../lib/lib_registrar_datas_repetidas_plano_ferias.php'; 

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];
                    
    //#############################################################
    //##################### REQUISÕES GET #########################
    //#############################################################
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
 
// app/dirtrans/ferias/conflitos_ferias.php
    if (isset($_GET['lista-plano-ferias'])) {
            // 1. Determina dinamicamente o ano corrente e o próximo ano para o filtro do planejamento            
            $ano_vigente_exercicio = (int)date('Y');
            $ano_anterior_exercicio = $ano_vigente_exercicio - 1;
            $ano_proximo_exercicio = $ano_vigente_exercicio + 1;

            // 2. Consulta parametrizada restringindo a exibição ao ano atual e ao próximo ano
            $sql_consulta_planos = "SELECT pf.id, pf.id_efetivo, pf.aprovacao, pf.ano, pf.setor, pf.dias, pf.periodo,
                                        e.nome AS efetivo, pg.sigla, t.nome AS reparticao
                                    FROM plano_ferias pf
                                    INNER JOIN efetivos e ON e.id = pf.id_efetivo
                                    INNER JOIN posto_grads pg ON e.id_posto_grad = pg.id
                                    INNER JOIN acessos a ON a.efetivo_id = e.id
                                    INNER JOIN telas t ON t.id = a.id_tela
                                    WHERE e.id_diretoria = 4 AND id_status = 1
                                    AND (pf.ano = ? OR pf.ano = ? OR pf.ano = ?)
                                    ORDER BY e.id_posto_grad ASC, e.nome ASC, pf.ano ASC";

            $dados = array();
            $dados['lista'] = '';
            $dadosServidoresSetor = array();

            if ($stmt_planos = mysqli_prepare($conn, $sql_consulta_planos)) {
                mysqli_stmt_bind_param($stmt_planos, "iii", $ano_vigente_exercicio, $ano_anterior_exercicio, $ano_proximo_exercicio);
                mysqli_stmt_execute($stmt_planos);
                $resultado_planos = mysqli_stmt_get_result($stmt_planos);

                if (mysqli_num_rows($resultado_planos) == 0) {
                    $dados['lista'] .= '<li class="list-group-item text-center text-muted border-0 py-3">Sem Planejamento para ' . $ano_vigente_exercicio . ' / ' . $ano_anterior_exercicio . ' / ' . $ano_proximo_exercicio . '</li>';
                    $dados['dados'] = exibirConflitos(array());
                } else {
                    while ($row = mysqli_fetch_assoc($resultado_planos)) {
                        $status_aprovacao = (int)$row['aprovacao'];

                        // Regra de estilização: Aprovado (1) = Verde; Pendente (0) = Amarelo
                        if ($status_aprovacao === 1) {
                            $classe_status_item = 'list-group-item-success text-dark border-success font-weight-bold';
                            $badge_status_aprovacao = '<span class="badge badge-success text-uppercase ml-2"><i class="fa fa-check mr-1"></i>Aprovado</span>';
                        } else {
                            $classe_status_item = 'list-group-item-warning text-dark border-warning font-weight-bold';
                            $badge_status_aprovacao = '<span class="badge badge-warning text-dark text-uppercase ml-2 border border-warning"><i class="fa fa-clock mr-1"></i>Pendente</span>';
                        }

                        $exercicio_label = (int)$row['ano'] . '/' . ((int)$row['ano'] + 1);

                        // Renderização do item da lista preservando a classe funcional e data-id do JavaScript
                        $dados['lista'] .= '<a href="#" class="list-group-item list-group-item-action ' . $classe_status_item . ' d-flex justify-content-between align-items-center mb-1 rounded-sm shadow-sm btn-detalhes-plano-ferias" data-id="' . (int)$row['id'] . '">
                                                <div class="d-flex align-items-center text-truncate">
                                                    <span>' . htmlspecialchars($row['sigla'], ENT_QUOTES, 'UTF-8') . ' - ' . htmlspecialchars($row['efetivo'], ENT_QUOTES, 'UTF-8') . '</span>
                                                    ' . $badge_status_aprovacao . '
                                                </div>
                                                <span class="badge badge-light border text-dark">' . $exercicio_label . '</span>
                                            </a>';

                        $dadosServidoresSetor[] = array(
                            'id_plano'   => (int)$row['id'],
                            'id_efetivo' => (int)$row['id_efetivo'],
                            'setor'      => (int)$row['setor'],
                            'reparticao' => $row['reparticao'],
                            'nome'       => $row['efetivo'],
                            'sigla'      => $row['sigla'],
                            'ano'        => (int)$row['ano'],
                            'dias'       => (int)$row['dias'],
                            'periodo'    => $row['periodo']
                        );
                    }

                    $conflitos = analisarConflitosFerias($dadosServidoresSetor);
                    $dados['dados'] = exibirConflitos($conflitos);
                }

                mysqli_stmt_close($stmt_planos);
            } else {
                $dados['lista'] = '<li class="list-group-item text-center text-danger border-0">Falha ao carregar planejamento.</li>';
                $dados['dados'] = array('success' => false, 'html' => '<div class="alert alert-danger">Erro operacional na consulta SQL.</div>');
            }
        }

        //######################################################
        // app/dirtrans/ferias/detalhes_plano_ferias.php
        if (isset($_GET['detalhes-plano-ferias'])) {

            // Sanitização e validação do parâmetro recebido via GET
            $id_plano_ferias = isset($_GET['id']) ? (int)$_GET['id'] : 0;

            if ($id_plano_ferias <= 0) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(array(
                    'success' => false,
                    'mensagem' => 'Identificador de plano de férias inválido.'
                ));
                exit();
            }

            // Consulta parametrizada com JOIN para obter dados do plano, sigla da graduação e nome completo
            $sql_detalhes = "SELECT pf.id, pf.id_efetivo, pf.ano, pf.efetivado, pf.setor, 
                                    pf.dias, pf.periodo, pf.periodo_aprovado, pf.aprovacao,
                                    e.nome AS nome_completo, e.code AS matricula,
                                    pg.sigla AS graduacao
                            FROM plano_ferias pf
                            INNER JOIN efetivos e ON e.id = pf.id_efetivo
                            INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                            WHERE pf.id = ?";

            $dados_retorno = array();

            if ($stmt = mysqli_prepare($conn, $sql_detalhes)) {
                mysqli_stmt_bind_param($stmt, "i", $id_plano_ferias);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);

                if ($row = mysqli_fetch_assoc($resultado)) {
                    $dados_retorno = $row;
                    $dados_retorno['success'] = true;
                } else {
                    $dados_retorno = array(
                        'success' => false,
                        'mensagem' => 'Registro de planejamento não encontrado.'
                    );
                }

                mysqli_stmt_close($stmt);
            } else {
                $dados_retorno = array(
                    'success' => false,
                    'mensagem' => 'Erro na preparação da consulta.'
                );
            }

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($dados_retorno);
            exit();
        }

        //###################################################################################
        if(isset($_GET['excluir-planos-ferias'])){
            $id_plano_ferias = $_GET['id'];

            mysqli_query($conn,"DELETE FROM plano_ferias WHERE id = '$id_plano_ferias'");
        }

        //###################################################################################
        if(isset($_GET['aprovar-planos-ferias'])){
            $id_plano_ferias = $_GET['id'];

            mysqli_query($conn,"UPDATE plano_ferias SET aprovacao = 1  WHERE id = '$id_plano_ferias'");
        }

        //###################################################################################
        if(isset($_GET['dados-print-pdf'])){

            $sql = mysqli_query($conn,"SELECT pf.*,e.code,e.nome,pg.sigla
                                       FROM plano_ferias pf
                                              INNER JOIN efetivos e
                                                    ON e.id = pf.id_efetivo
                                              INNER JOIN posto_grads pg
                                                    ON pg.id = e.id_posto_grad");
            while($row = mysqli_fetch_assoc($sql)){
                $dados[] = $row;
            }
        }

        //###################################################################################
        if(isset($_GET['alterar-data-periodo-ferias'])){

            $id_plano_ferias = $_GET['id_plano_ferias'];
            $id_data_periodo = $_GET['id_data_periodo'];
            $data_nova = $_GET['data_nova'];

            $sql = mysqli_query($conn,"SELECT * FROM plano_ferias
                                       WHERE id = '$id_plano_ferias'");
            $row = mysqli_fetch_assoc($sql);
            $datas_do_banco = $row['periodo'];

            $datas_array_do_banco = explode(',', $datas_do_banco);

            // Converter para array simples (remover os colchetes)
                $datas_array = array_map(function($data) {
                    // Remover os colchetes [ e ]
                    return trim($data, '[]');
                }, $datas_array_do_banco);

                // Validar se o índice existe (subtrair 1 porque arrays começam em 0)
                $indice = (int)$id_data_periodo - 1;

                if ($indice >= 0 && $indice < count($datas_array)) {
                // Atualizar a data no array
                $datas_array[$indice] = $data_nova;
    
                // Voltar ao formato original com colchetes
                $datas_atualizadas = array_map(function($data) {
                    return '[' . $data . ']';
                }, $datas_array);

                 $datas_para_salvar = implode(',', $datas_atualizadas);

                mysqli_query($conn,"UPDATE plano_ferias SET 
                                           periodo = '$datas_para_salvar',
                                           periodo_aprovado = '$data_nova'
                                    WHERE id = '$id_plano_ferias'");
            }            

            $sql = mysqli_query($conn,"SELECT id,ano,efetivado,setor,
                                              dias,periodo,periodo_aprovado
                                       FROM plano_ferias 
                                       WHERE id = '$id_plano_ferias'");
            $row = mysqli_fetch_assoc($sql);

            $dados = $row;
        }
//################################################################################################################

        if (isset($_GET['pesquisar-efetivo-ferias'])) {

            $termo_pesquisa = isset($_GET['termo']) ? trim($_GET['termo']) : '';

            // Retorna lista vazia caso o termo tenha menos de 2 caracteres
            if (mb_strlen($termo_pesquisa, 'UTF-8') < 2) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(array(
                    'success'  => false,
                    'efetivos' => array()
                ));
                exit();
            }

            /**
             * Função pura de domínio para buscar efetivos da Diretoria de Transportes (id_diretoria = 4)
             * filtrando por matrícula (code) ou nome e juntando com posto_grads (sigla).
             */
            function buscarEfetivosDiretoriaTransporte($conexao_db, $termo_busca) {
                $id_diretoria_transporte = 4;
                $parametro_like = "%" . $termo_busca . "%";
                $lista_efetivos = array();

                $sql_pesquisa = "SELECT e.id, e.code, e.id_posto_grad, e.nome, e.id_diretoria, pg.sigla
                                FROM efetivos e
                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                WHERE e.id_diretoria = ?
                                AND (e.nome LIKE ? OR e.code LIKE ?)
                                ORDER BY e.id_posto_grad ASC, e.nome ASC
                                LIMIT 25";

                if ($stmt = mysqli_prepare($conexao_db, $sql_pesquisa)) {
                    mysqli_stmt_bind_param($stmt, "iss", $id_diretoria_transporte, $parametro_like, $parametro_like);
                    mysqli_stmt_execute($stmt);
                    $resultado = mysqli_stmt_get_result($stmt);

                    while ($row = mysqli_fetch_assoc($resultado)) {
                        $lista_efetivos[] = array(
                            'id'            => (int)$row['id'],
                            'code'          => htmlspecialchars($row['code'], ENT_QUOTES, 'UTF-8'),
                            'id_posto_grad' => (int)$row['id_posto_grad'],
                            'nome'          => htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8'),
                            'id_diretoria'  => (int)$row['id_diretoria'],
                            'sigla'         => htmlspecialchars($row['sigla'], ENT_QUOTES, 'UTF-8')
                        );
                    }

                    mysqli_stmt_close($stmt);
                }

                return $lista_efetivos;
            }

            $efetivos_encontrados = buscarEfetivosDiretoriaTransporte($conn, $termo_pesquisa);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array(
                'success'  => count($efetivos_encontrados) > 0,
                'efetivos' => $efetivos_encontrados
            ));
            exit();
        }

        //###################################################################################
        // Pesquisa dinâmica: efetivos (DIRTRANS) que possuem plano de férias + todas as férias de cada um
        if (isset($_GET['pesquisar-ferias-efetivo'])) {

            $termo_pesquisa = isset($_GET['termo']) ? trim($_GET['termo']) : '';
            header('Content-Type: application/json; charset=utf-8');

            if (mb_strlen($termo_pesquisa, 'UTF-8') < 2) {
                echo json_encode(array('success' => false, 'efetivos' => array()));
                exit();
            }

            $parametro_like = '%' . $termo_pesquisa . '%';

            $sql_pesquisa_ferias = "SELECT pf.id, pf.id_efetivo, pf.ano, pf.efetivado, pf.setor, pf.dias,
                                           pf.periodo, pf.periodo_aprovado, pf.aprovacao,
                                           e.nome, e.code AS matricula, pg.sigla
                                    FROM plano_ferias pf
                                    INNER JOIN efetivos e ON e.id = pf.id_efetivo
                                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE e.id_diretoria = 4
                                      AND (e.nome LIKE ? OR e.code LIKE ?)
                                    ORDER BY e.id_posto_grad ASC, e.nome ASC, pf.ano DESC";

            $efetivos_ferias = array();

            if ($stmt = mysqli_prepare($conn, $sql_pesquisa_ferias)) {
                mysqli_stmt_bind_param($stmt, "ss", $parametro_like, $parametro_like);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);

                while ($row = mysqli_fetch_assoc($resultado)) {
                    $id_efetivo = (int)$row['id_efetivo'];

                    if (!isset($efetivos_ferias[$id_efetivo])) {
                        $efetivos_ferias[$id_efetivo] = array(
                            'id'        => $id_efetivo,
                            'nome'      => $row['nome'],
                            'matricula' => $row['matricula'],
                            'sigla'     => $row['sigla'],
                            'ferias'    => array()
                        );
                    }

                    $efetivos_ferias[$id_efetivo]['ferias'][] = array(
                        'id'               => (int)$row['id'],
                        'ano'              => (int)$row['ano'],
                        'efetivado'        => $row['efetivado'],
                        'setor'            => obterNomeSetor((int)$row['setor']),
                        'dias'             => (int)$row['dias'],
                        'periodo'          => $row['periodo'],
                        'periodo_aprovado' => $row['periodo_aprovado'],
                        'aprovacao'        => (int)$row['aprovacao']
                    );
                }

                mysqli_stmt_close($stmt);
            }

            // Limita a quantidade de efetivos retornados para manter a resposta leve
            $efetivos_ferias = array_slice(array_values($efetivos_ferias), 0, 20);

            echo json_encode(array(
                'success'  => count($efetivos_ferias) > 0,
                'efetivos' => $efetivos_ferias
            ));
            exit();
        }


    }//FIM GET #########################################################################################################

    /**
 * Mapeamento das nomenclaturas dos setores da Diretoria de Transportes
 */
function obterNomeSetor($id_setor) {
    $setores = array(
        1 => 'Chefe de Operações',
        2 => 'Vistoriador',
        3 => 'Auxiliar do Chefe de Operações',
        4 => 'Motorista',
        5 => 'Higienizador',
        6 => 'Oficina',
        7 => 'Administração'
    );
    return isset($setores[$id_setor]) ? $setores[$id_setor] : 'Setor Operacional (' . $id_setor . ')';
}

/**
 * Nomes dos meses em língua portuguesa
 */
function obterNomeMesExtenso($mesNumero) {
    $meses = array(
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    );
    return isset($meses[(int)$mesNumero]) ? $meses[(int)$mesNumero] : '';
}

/**
 * Converte a string de períodos cadastrada no banco no formato [YYYY-MM-DD],[YYYY-MM-DD]
 * em objetos de data com início, fim (somando os dias de férias) e intervalo de timestamps.
 */
function extrairIntervalosFerias($stringPeriodo, $quantidadeDias) {
    $intervalos = array();
    $diasFruicao = ($quantidadeDias > 0) ? $quantidadeDias : 30;

    $limpa = str_replace(array('[', ']'), '', $stringPeriodo);
    $datasBrutas = explode(',', $limpa);

    foreach ($datasBrutas as $dataIso) {
        $dataIso = trim($dataIso);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataIso)) {
            $inicio = DateTime::createFromFormat('Y-m-d', $dataIso);
            if ($inicio) {
                $inicio->setTime(0, 0, 0);
                $fim = clone $inicio;
                $fim->modify('+' . ($diasFruicao - 1) . ' days');
                $fim->setTime(23, 59, 59);

                $intervalos[] = array(
                    'inicio'           => $inicio,
                    'fim'              => $fim,
                    'ano_mes'          => $inicio->format('Y-m'),
                    'mes'              => (int)$inicio->format('m'),
                    'ano'              => (int)$inicio->format('Y'),
                    'dias_solicitados' => $diasFruicao
                );
            }
        }
    }

    return $intervalos;
}

/**
 * Analisa os conflitos considerando:
 * 1. Mesmo setor
 * 2. Mesmo ano e mesmo mês
 * 3. Choque de intervalo ou dias em comum dentro do mesmo mês
 */
function analisarConflitosFerias($dadosServidores) {
    $conflitosIdentificados = array();
    $totalRegistros = count($dadosServidores);

    if ($totalRegistros < 2) {
        return $conflitosIdentificados;
    }

    for ($i = 0; $i < $totalRegistros; $i++) {
        for ($j = $i + 1; $j < $totalRegistros; $j++) {
            $servidorA = $dadosServidores[$i];
            $servidorB = $dadosServidores[$j];

            if ($servidorA['setor'] !== $servidorB['setor']) {
                continue;
            }

            $intervalosA = extrairIntervalosFerias($servidorA['periodo'], $servidorA['dias']);
            $intervalosB = extrairIntervalosFerias($servidorB['periodo'], $servidorB['dias']);

            foreach ($intervalosA as $pA) {
                foreach ($intervalosB as $pB) {
                    if ($pA['ano_mes'] === $pB['ano_mes']) {
                        $inicioMax = ($pA['inicio'] > $pB['inicio']) ? $pA['inicio'] : $pB['inicio'];
                        $fimMin = ($pA['fim'] < $pB['fim']) ? $pA['fim'] : $pB['fim'];

                        if ($inicioMax <= $fimMin) {
                            $diff = $inicioMax->diff($fimMin);
                            $diasChocando = $diff->days + 1;

                            $chaveUnica = min($servidorA['id_plano'], $servidorB['id_plano']) . '_' . 
                                          max($servidorA['id_plano'], $servidorB['id_plano']) . '_' . 
                                          $pA['ano_mes'] . '_' . $inicioMax->format('d') . '_' . $fimMin->format('d');

                            $conflitosIdentificados[$chaveUnica] = array(
                                'setor_id'             => $servidorA['setor'],
                                'setor_nome'           => obterNomeSetor($servidorA['setor']),
                                'reparticao'           => $servidorA['reparticao'],
                                'mes'                  => $pA['mes'],
                                'ano'                  => $pA['ano'],
                                'mes_ano_formatado'    => mb_strtoupper(obterNomeMesExtenso($pA['mes']), 'UTF-8') . ' / ' . $pA['ano'],
                                'servidor1'            => array(
                                    'id'      => $servidorA['id_efetivo'],
                                    'sigla'   => $servidorA['sigla'],
                                    'nome'    => $servidorA['nome'],
                                    'periodo' => $pA['inicio']->format('d/m/Y') . ' a ' . $pA['fim']->format('d/m/Y'),
                                    'dias'    => $pA['dias_solicitados']
                                ),
                                'servidor2'            => array(
                                    'id'      => $servidorB['id_efetivo'],
                                    'sigla'   => $servidorB['sigla'],
                                    'nome'    => $servidorB['nome'],
                                    'periodo' => $pB['inicio']->format('d/m/Y') . ' a ' . $pB['fim']->format('d/m/Y'),
                                    'dias'    => $pB['dias_solicitados']
                                ),
                                'data_inicio_choque'   => $inicioMax->format('d/m/Y'),
                                'data_fim_choque'      => $fimMin->format('d/m/Y'),
                                'dias_sobrepostos'     => $diasChocando
                            );
                        }
                    }
                }
            }
        }
    }

    return array_values($conflitosIdentificados);
}

/**
 * Renderiza os conflitos em cartões no padrão Bootstrap 4
 */
function exibirConflitos($conflitos) {
    if (empty($conflitos)) {
        $html = '
        <div class="card border-0 shadow-sm rounded-lg my-3">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 56px; height: 56px; background-color: #e6f7ec; color: #28a745;">
                        <i class="fa fa-check-circle fa-2x"></i>
                    </span>
                </div>
                <h5 class="text-dark font-weight-bold mb-1">Nenhum Conflito Identificado</h5>
                <p class="text-muted mb-0 small">Todas as escalas de férias do mesmo setor encontram-se compatíveis e sem sobreposição de dias.</p>
            </div>
        </div>';
        return array('success' => false, 'html' => $html);
    }

    $totalConflitos = count($conflitos);

    $html = '
    <div class="conflitos-container-modern my-2">
        <div class="d-flex justify-content-between align-items-center p-3 mb-3 bg-white rounded-lg shadow-sm border-left border-danger" style="border-left-width: 4px !important;">
            <div>
                <h6 class="text-danger font-weight-bold mb-0 text-uppercase tracking-wider">
                    <i class="fa fa-exclamation-triangle mr-2"></i>Conflitos de Escala Identificados
                </h6>
                <small class="text-muted">Servidores do mesmo setor com choque de períodos no mesmo mês/ano.</small>
            </div>
            <div>
                <span class="badge badge-danger px-3 py-2 font-weight-bold text-uppercase">' . $totalConflitos . ' ' . ($totalConflitos === 1 ? 'Conflito' : 'Conflitos') . '</span>
            </div>
        </div>
        
        <div class="row">';

    foreach ($conflitos as $index => $item) {
        $html .= '
        <div class="col-12 mb-3">
            <div class="card border border-light shadow-sm rounded-lg" style="border-top: 3px solid #dc3545 !important;">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-2 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <span class="badge badge-secondary px-2 py-1 text-uppercase mr-2 font-weight-bold">' . htmlspecialchars($item['setor_nome'], ENT_QUOTES, 'UTF-8') . '</span>
                        <span class="text-dark font-weight-bold"><i class="fa fa-calendar-alt mr-1 text-primary"></i> ' . htmlspecialchars($item['mes_ano_formatado'], ENT_QUOTES, 'UTF-8') . '</span>
                    </div>
                    <div>
                        <span class="badge badge-warning text-dark font-weight-bold py-1 px-2 border border-warning">
                            <i class="fa fa-clock mr-1"></i> Choque de ' . (int)$item['dias_sobrepostos'] . ' ' . ($item['dias_sobrepostos'] == 1 ? 'dia' : 'dias') . '
                        </span>
                    </div>
                </div>

                <div class="card-body py-2">
                    <div class="p-3 mb-3 rounded" style="background-color: #fff5f5; border: 1px dashed #f5c6cb;">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <span class="text-danger font-weight-bold small text-uppercase d-block mb-1">
                                    <i class="fa fa-compress-arrows-alt mr-1"></i> Período Exato do Conflito:
                                </span>
                                <h6 class="text-danger mb-0 font-weight-bold">
                                    ' . htmlspecialchars($item['data_inicio_choque'], ENT_QUOTES, 'UTF-8') . ' até ' . htmlspecialchars($item['data_fim_choque'], ENT_QUOTES, 'UTF-8') . '
                                </h6>
                            </div>
                            <div class="col-md-4 text-md-right mt-2 mt-md-0">
                                <span class="small font-weight-bold text-secondary text-uppercase d-block">Dias em Colisão:</span>
                                <span class="badge badge-danger font-weight-bold" style="font-size: 13px;">' . (int)$item['dias_sobrepostos'] . ' dia(s) simultâneo(s)</span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 border-right mb-2 mb-md-0">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-light border text-dark font-weight-bold mr-2">1</span>
                                <strong class="text-dark text-truncate">' . htmlspecialchars($item['servidor1']['sigla'], ENT_QUOTES, 'UTF-8') . ' - ' . htmlspecialchars($item['servidor1']['nome'], ENT_QUOTES, 'UTF-8') . '</strong>
                            </div>
                            <div class="pl-4">
                                <p class="text-muted small mb-1"><strong>Período Solicitado:</strong> ' . htmlspecialchars($item['servidor1']['periodo'], ENT_QUOTES, 'UTF-8') . '</p>
                                <span class="badge badge-light text-secondary border small">' . (int)$item['servidor1']['dias'] . ' dias solicitados</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-light border text-dark font-weight-bold mr-2">2</span>
                                <strong class="text-dark text-truncate">' . htmlspecialchars($item['servidor2']['sigla'], ENT_QUOTES, 'UTF-8') . ' - ' . htmlspecialchars($item['servidor2']['nome'], ENT_QUOTES, 'UTF-8') . '</strong>
                            </div>
                            <div class="pl-4">
                                <p class="text-muted small mb-1"><strong>Período Solicitado:</strong> ' . htmlspecialchars($item['servidor2']['periodo'], ENT_QUOTES, 'UTF-8') . '</p>
                                <span class="badge badge-light text-secondary border small">' . (int)$item['servidor2']['dias'] . ' dias solicitados</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-top py-2 px-3 text-right">
                    <small class="text-muted">Repartição: <strong>' . htmlspecialchars($item['reparticao'], ENT_QUOTES, 'UTF-8') . '</strong></small>
                </div>
            </div>
        </div>';
    }

    $html .= '
        </div>
    </div>';

    return array('success' => true, 'html' => $html);
}

    //#############################################################
    //##################### REQUISÕES POST #########################
    //#############################################################
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //############################################################################################
        
        if (isset($_POST['form-cad-plano-ferias'])) {
            // 1. Captura e sanitização estrita dos dados básicos do formulário
            $id_efetivo = isset($_POST['id_efetivo']) ? (int)$_POST['id_efetivo'] : (isset($id_usuario_sistema) ? (int)$id_usuario_sistema : 0);
            $efetivacao = isset($_POST['efetivacao']) ? trim($_POST['efetivacao']) : '';
            $setor      = isset($_POST['setor']) ? (int)$_POST['setor'] : 0;
            $ano_base   = isset($_POST['ano']) ? (int)$_POST['ano'] : 0;
            $qtn_dias   = isset($_POST['qtn_dias']) ? trim($_POST['qtn_dias']) : '';
        
            // Validação mínima de integridade dos campos obrigatórios
            if ($id_efetivo <= 0 || empty($efetivacao) || $setor <= 0 || $ano_base <= 0 || empty($qtn_dias)) {
                http_response_code(400);
                exit('Preencha todos os campos obrigatórios para cadastrar o plano de férias.');
            }
        
            $values = array();
        
            // 2. Processamento dos períodos de acordo com a modalidade de dias escolhida
            //    -> Coleta as datas deduplicando para evitar entradas repetidas em $values
        
            if ($qtn_dias === '10' && !empty($_POST['data10_1']) && is_array($_POST['data10_1'])) {
                // Modalidade 10+10+10 (Três parcelas de 10 dias)
                $parcelas_1 = $_POST['data10_1'];
                $parcelas_2 = isset($_POST['data10_2']) && is_array($_POST['data10_2']) ? $_POST['data10_2'] : array();
                $parcelas_3 = isset($_POST['data10_3']) && is_array($_POST['data10_3']) ? $_POST['data10_3'] : array();
        
                $total_iteracoes = max(count($parcelas_1), count($parcelas_2), count($parcelas_3));
                for ($i = 0; $i < $total_iteracoes; $i++) {
                    foreach (array($parcelas_1, $parcelas_2, $parcelas_3) as $arr) {
                        if (isset($arr[$i])) {
                            $d = trim($arr[$i]);
                            if ($d !== '' && !in_array($d, $values, true)) {
                                $values[] = $d;
                            }
                        }
                    }
                }
        
            } elseif ($qtn_dias === '15' && !empty($_POST['data15_1']) && is_array($_POST['data15_1'])) {
                // Modalidade 15+15 (Duas parcelas de 15 dias)
                $parcelas_1 = $_POST['data15_1'];
                $parcelas_2 = isset($_POST['data15_2']) && is_array($_POST['data15_2']) ? $_POST['data15_2'] : array();
        
                $total_iteracoes = max(count($parcelas_1), count($parcelas_2));
                for ($i = 0; $i < $total_iteracoes; $i++) {
                    foreach (array($parcelas_1, $parcelas_2) as $arr) {
                        if (isset($arr[$i])) {
                            $d = trim($arr[$i]);
                            if ($d !== '' && !in_array($d, $values, true)) {
                                $values[] = $d;
                            }
                        }
                    }
                }
        
            } elseif ($qtn_dias === '20_10' && !empty($_POST['data20_1']) && is_array($_POST['data20_1'])) {
                // Modalidade 20+10 (1º período de 20 dias e 2º período de 10 dias)
                $parcelas_1 = $_POST['data20_1'];
                $parcelas_2 = isset($_POST['data20_2']) && is_array($_POST['data20_2'])
                    ? $_POST['data20_2']
                    : (isset($_POST['data10_1']) && is_array($_POST['data10_1']) ? $_POST['data10_1'] : array());
        
                $total_iteracoes = max(count($parcelas_1), count($parcelas_2));
                for ($i = 0; $i < $total_iteracoes; $i++) {
                    foreach (array($parcelas_1, $parcelas_2) as $arr) {
                        if (isset($arr[$i])) {
                            $d = trim($arr[$i]);
                            if ($d !== '' && !in_array($d, $values, true)) {
                                $values[] = $d;
                            }
                        }
                    }
                }
        
            } elseif (!empty($_POST['data30']) && is_array($_POST['data30'])) {
                // Modalidade 30 dias (Opções únicas de 30 dias)
                foreach ($_POST['data30'] as $data_unica) {
                    $data_unica = trim($data_unica);
                    if ($data_unica !== '' && !in_array($data_unica, $values, true)) {
                        $values[] = $data_unica;
                    }
                }
            }
        
            if (empty($values)) {
                http_response_code(400);
                exit('Nenhum período de data válido foi informado para o cadastro de férias.');
            }
        
            // Junta as datas no formato [data1],[data2],[data3]... sem repetição
            $periodo_final_concatenado = '[' . implode('],[', $values) . ']';
        
            // Mapeamento numérico dos dias para gravação na coluna 'dias' da tabela
            $dias_int = 30;
            if ($qtn_dias === '10') {
                $dias_int = 10;
            } elseif ($qtn_dias === '15') {
                $dias_int = 15;
            } elseif ($qtn_dias === '20_10') {
                $dias_int = 20;
            } else {
                $dias_int = (int)$qtn_dias;
                if ($dias_int <= 0) $dias_int = 30;
            }
        
            // 3. Inserção Segura via Prepared Statement (Prevenção contra SQL Injection)
            $sql_insercao = "INSERT INTO plano_ferias (id_efetivo, efetivado, setor, dias, periodo, ano, aprovacao, created)
                            VALUES (?, ?, ?, ?, ?, ?, 0, NOW())";
        
            if ($stmt = mysqli_prepare($conn, $sql_insercao)) {
                // Tipos: i (int), s (string), i (int), i (int), s (string), i (int)
                mysqli_stmt_bind_param($stmt, "isissi", $id_efetivo, $efetivacao, $setor, $dias_int, $periodo_final_concatenado, $ano_base);
        
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header('Location: ../../../index.php?sucesso=cadastro_ferias');
                    exit();
                } else {
                    $erro_sql = mysqli_stmt_error($stmt);
                    mysqli_stmt_close($stmt);
                    http_response_code(500);
                    exit('Erro ao gravar o plano de férias no banco de dados: ' . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8'));
                }
            } else {
                http_response_code(500);
                exit('Erro na preparação da instrução SQL: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
            }
        }

    //############################################################################################
        if(isset($_POST['adicionar-opcao-selecionada'])){

            $dadosJson = $_POST['dados'] ?? null;            

            if ($dadosJson) {
                $result = json_decode($dadosJson, true);
                $id_plano_ferias = $result['dadosGerais']['id'] ?? null;
                // Agora $dados é um array associativo com os dados do objeto
                $periodos = $result['periodos'] ?? [];
                $arrayDatas = [];

                 foreach ($periodos as $periodo) {
                    $id = $periodo['id']; // 1, 2, 3 (opção selecionada)
                    $value = $periodo['value']; // "2026-12-15", "2027-01-15"
                    
                    $arrayDatas[] =  $value;                    
                } 
                
                $datasAprovadas = implode(',',$arrayDatas);

                // Limpa a coluna periodo_aprovado antes de gravar os novos valores
                mysqli_query($conn,"UPDATE plano_ferias SET
                                           periodo_aprovado = NULL
                                    WHERE id = '$id_plano_ferias'");

                mysqli_query($conn,"UPDATE plano_ferias SET
                                           aprovacao = 1,
                                           periodo_aprovado = '$datasAprovadas'
                                    WHERE id = '$id_plano_ferias'");
            }

        }

    }

    echo json_encode($dados);
?>