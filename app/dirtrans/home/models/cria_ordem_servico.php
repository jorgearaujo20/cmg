<?php

if (isset($_GET['lista-ordem-servico'])) {
    try {
        // Garantia de Sessão Ativa para Captura do Efetivo Logado
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Sanitização e captura dos parâmetros de entrada
        $solicitante = !empty($_GET['solicitante']) ? trim($_GET['solicitante']) : '';
        $cidade      = !empty($_GET['cidade']) ? (int)$_GET['cidade'] : 0;
        $data_start  = !empty($_GET['data-start']) ? trim($_GET['data-start']) : '';
        $data_end    = !empty($_GET['data-end']) ? trim($_GET['data-end']) : '';
        
        $pagina_atual = !empty($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        $limite_por_pagina = 10;
        $offset = ($pagina_atual - 1) * $limite_por_pagina;

        $query = " WHERE 1=1 ";
        $params = [];
        $types = "";

        // Trava Operacional Temporal (Ano Corrente)
        $query .= " AND YEAR(os.created) = YEAR(NOW()) ";

        // 2. Montagem das cláusulas dinâmicas de busca combinadas
        if ($solicitante !== '') {
            if (preg_match('/^"(.*)"$/', $solicitante, $matches)) {
                $query .= " AND (os.numero_ordem = ? OR os.solicitante = ?) ";
                $params[] = $matches[1]; $params[] = $matches[1]; $types .= "ss";
            } else {
                $query .= " AND (os.numero_ordem LIKE ? OR os.solicitante LIKE ?) ";
                $likeVal = "%" . $solicitante . "%";
                $params[] = $likeVal; $params[] = $likeVal; $types .= "ss";
            }
        }

        if ($cidade > 0) {
            $query .= " AND os.id_cidade = ? ";
            $params[] = $cidade; $types .= "i";
        }

        if ($data_start !== '' && $data_end !== '') {
            $query .= " AND DATE(os.created) BETWEEN ? AND ? ";
            $params[] = $data_start; $params[] = $data_end; $types .= "ss";
            $orderBy = " ORDER BY os.id ASC ";
        } else {
            if ($solicitante === '' && $cidade === 0) {
                $query .= " AND os.status IN(0,1,2,3) ";
            }
            $orderBy = " ORDER BY os.status ASC, os.id DESC ";
        }

        // 3. Contagem Total de Registros
        $sqlTotal = "SELECT COUNT(os.id) AS total FROM ordem_servicos os INNER JOIN cidades c ON c.id = os.id_cidade " . $query;
        $stmtTotal = mysqli_prepare($conn, $sqlTotal);
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmtTotal, $types, ...$params);
        }
        mysqli_stmt_execute($stmtTotal);
        $resTotal = mysqli_stmt_get_result($stmtTotal);
        $rowTotal = mysqli_fetch_assoc($resTotal);
        $total_registros = $rowTotal['total'] ?? 0;
        $dados['total'] = $total_registros;
        mysqli_stmt_close($stmtTotal);

        // 4. Execução da busca limitada para paginação
        $sqlLista = "SELECT os.id, os.numero_ordem, os.status, os.created, os.solicitante, os.data_inicio, os.data_fim, c.nome 
                     FROM ordem_servicos os 
                     INNER JOIN cidades c ON c.id = os.id_cidade " . $query . $orderBy . " LIMIT ? OFFSET ?";
                     
        $types_lista = $types . "ii";
        $params_lista = $params;
        $params_lista[] = $limite_por_pagina;
        $params_lista[] = $offset;

        $stmtLista = mysqli_prepare($conn, $sqlLista);
        mysqli_stmt_bind_param($stmtLista, $types_lista, ...$params_lista);
        mysqli_stmt_execute($stmtLista);
        $resLista = mysqli_stmt_get_result($stmtLista);

        $dados['lista'] = '';     
        
        /* if (mysqli_num_rows($resLista) <= 0) {
            $dados['lista'] .= '<tr><td colspan="8" class="text-center text-danger" style="font-weight:700; padding:20px;"><i class="fas fa-exclamation-circle"></i> NENHUM REGISTRO ENCONTRADO</td></tr>';
        } else {   
            while ($row = mysqli_fetch_assoc($resLista)) {
                // Resolução Estética do Status da OS
                switch ($row['status']) {
                    case 0: $status = '<span class="badge bg-light-warning text-warning" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-clock"></i> AGUARDANDO</span>'; break;
                    case 1: $status = '<span class="badge bg-light-info text-info" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-sync-alt"></i> ANDAMENTO</span>'; break;
                    case 2: $status = '<span class="badge bg-light-success text-success" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-check-circle"></i> REALIZADA</span>'; break;
                    default: $status = '<span class="badge bg-light-danger text-danger" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-times-circle"></i> ENCERRADA</span>'; break;
                }                

                $data_inicio = date('d/m/Y', strtotime($row['data_inicio']));
                $data_fim    = ($row['data_fim'] == '0000-00-00' || empty($row['data_fim'])) ? 'INDEFINIDA' : date('d/m/Y', strtotime($row['data_fim']));
                $ano_os      = date('Y', strtotime($row['created']));

                // 🧠 RESOLUÇÃO DA ASSINATURA: Otimizado usando Prepared Statements Isolados (Anti-Pattern N+1 Mitigado)
                $sqlAssinatura = "SELECT osa.autorizacao,e.nome AS efetivo, pg.sigla,osa.visualizado,osa.updated 
                                  FROM ordem_servico_assinaturas osa
                                  INNER JOIN efetivos e ON e.id = osa.id_efetivo
                                  INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                                  WHERE osa.id_os = ? LIMIT 1";
                
                $stmtAss = mysqli_prepare($conn, $sqlAssinatura);
                mysqli_stmt_bind_param($stmtAss, "i", $row['id']);
                mysqli_stmt_execute($stmtAss);
                $resAss = mysqli_stmt_get_result($stmtAss);
                
                if (mysqli_num_rows($resAss) <= 0) {
                    // Estado 1: Tabela Vazia -> Botão interativo de autorização mandatória
                    $assinatura = '<button type="button" class="btn btn-warning btn-sm btn-action-assinatura" data-id="'.$row['id'].'" data-modo="novo" style="font-weight:800; padding: 4px 12px; border-radius: 6px; font-size:11px;"><i class="fas fa-clock"></i> AGUARDANDO</button>';
                } else {
                    $rowAss = mysqli_fetch_assoc($resAss);
                    // 1. Captura e formatação da data/hora (verifique se o nome da coluna é 'updated')
                    $dataVisualizacao = !empty($rowAss['updated']) ? date('d/m/Y H:i', strtotime($rowAss['updated'])) : 'Data indisponível';

                    // 2. Montagem do Badge com o title dinâmico
                    $badgeVisualizado = ((int)$rowAss['visualizado'] === 1) 
                        ? '<span title="Visualizado pelo Chefe em: ' . $dataVisualizacao . '" 
                                class="indicator-read-status" 
                                style="margin-left: 6px; cursor: help; color: #3b82f6;">
                            <i class="fas fa-check-double" style="font-size: 10px;"></i>
                        </span>' 
                        : '';
                    // 2. Use-a dentro do seu HTML de "ASSINADO"
                    if ((int)$rowAss['autorizacao'] === 0) {
                        // Botão de corrigir
                        $assinatura = '<button type="button" class="btn btn-danger btn-sm btn-action-assinatura" data-id="'.$row['id'].'" data-modo="corrigir">CORRIGIR</button>';
                    } else {
                        // AQUI VOCÊ INSERE A VARIÁVEL:
                        $assinatura = '<div style="line-height:1.2; text-align:center;">
                                            <span class="text-success" style="font-weight:800; font-size:12px;">
                                                <i class="fas fa-check-circle"></i> ASSINADO' . $badgeVisualizado . '
                                            </span><br>
                                            <small class="text-muted" style="font-size:10px; font-weight:600;">'.$rowAss['sigla'].' '.$rowAss['efetivo'].'</small>
                                    </div>';
                    }
                }
                mysqli_stmt_close($stmtAss);

                // Adicionado a Coluna de Assinatura mantendo o grid alinhado perfeitamente (8 Colunas)
                $dados['lista'] .= '<tr>
                                        <td class="text-left" style="font-weight: 700; color: #0f172a;">DT-'.$row['numero_ordem'].'/'.$ano_os.'</td>
                                        <td class="text-center d-none d-md-table-cell">'.$status.'</td>
                                        <td class="text-center d-none d-md-table-cell">'.$assinatura.'</td>
                                        <td class="text-center d-none d-md-table-cell" style="color: #475569; font-weight: 600;">'.$row['solicitante'].'</td>
                                        <td class="text-center d-none d-md-table-cell" style="color: #475569; font-weight: 600;">'.$row['nome'].'</td>
                                        <td class="text-center d-none d-md-table-cell" style="color: #64748b; font-weight: 700;">'.$data_inicio.'</td>
                                        <td class="text-center d-none d-md-table-cell" style="color: #64748b; font-weight: 700;">'.$data_fim.'</td>
                                        <td class="text-center">
                                            <button type="button" class="btn-premium-icon btn-info-premium btn-sm btn-visual" data-id="'.$row['id'].'" style="height: 30px; padding: 0 12px; font-size: 11px !important;"><i class="fas fa-eye"></i> Visualizar</button>
                                        </td>
                                    </tr>';
            }
        } */
       if (mysqli_num_rows($resLista) <= 0) {
    // ── PC: linha vazia na tabela ──
    $dados['lista'] .= '<tr><td colspan="8" class="text-center text-danger" style="font-weight:700; padding:20px;"><i class="fas fa-exclamation-circle"></i> NENHUM REGISTRO ENCONTRADO</td></tr>';
    // ── Mobile: card vazio ──
    $dados['cards'] = '<div class="os-card-empty"><i class="fas fa-exclamation-circle"></i> NENHUM REGISTRO ENCONTRADO</div>';

} else {

    $dados['lista']  = '';
    $dados['cards']  = '';

    while ($row = mysqli_fetch_assoc($resLista)) {

        // ── Status ──
        switch ($row['status']) {
            case 0:
                $status = '<span class="badge bg-light-warning text-warning" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-clock"></i> AGUARDANDO</span>';
                $statusCard = '<span class="os-card-badge bg-warning text-white"><i class="fas fa-clock"></i> AGUARDANDO</span>';
                $barraClasse = 'aguardando';
                break;
            case 1:
                $status = '<span class="badge bg-light-info text-info" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-sync-alt"></i> ANDAMENTO</span>';
                $statusCard = '<span class="os-card-badge bg-info text-white"><i class="fas fa-sync-alt"></i> ANDAMENTO</span>';
                $barraClasse = 'andamento';
                break;
            case 2:
                $status = '<span class="badge bg-light-success text-success" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-check-circle"></i> REALIZADA</span>';
                $statusCard = '<span class="os-card-badge bg-success text-white"><i class="fas fa-check-circle"></i> REALIZADA</span>';
                $barraClasse = 'realizada';
                break;
            default:
                $status = '<span class="badge bg-light-danger text-danger" style="font-weight:800; padding: 4px 10px; border-radius: 6px;"><i class="fas fa-times-circle"></i> ENCERRADA</span>';
                $statusCard = '<span class="os-card-badge bg-danger text-white"><i class="fas fa-times-circle"></i> ENCERRADA</span>';
                $barraClasse = 'encerrada';
                break;
        }

        $data_inicio = date('d/m/Y', strtotime($row['data_inicio']));
        $data_fim    = ($row['data_fim'] == '0000-00-00' || empty($row['data_fim'])) ? 'INDEFINIDA' : date('d/m/Y', strtotime($row['data_fim']));
        $ano_os      = date('Y', strtotime($row['created']));

        // ── Assinatura (comum PC e Mobile) ──
        $sqlAssinatura = "SELECT osa.autorizacao, e.nome AS efetivo, pg.sigla, osa.visualizado, osa.updated 
                          FROM ordem_servico_assinaturas osa
                          INNER JOIN efetivos e ON e.id = osa.id_efetivo
                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                          WHERE osa.id_os = ? LIMIT 1";

        $stmtAss = mysqli_prepare($conn, $sqlAssinatura);
        mysqli_stmt_bind_param($stmtAss, "i", $row['id']);
        mysqli_stmt_execute($stmtAss);
        $resAss = mysqli_stmt_get_result($stmtAss);

        if (mysqli_num_rows($resAss) <= 0) {
            $assinatura     = '<button type="button" class="btn btn-warning btn-sm btn-action-assinatura" data-id="'.$row['id'].'" data-modo="novo" style="font-weight:800; padding: 4px 12px; border-radius: 6px; font-size:11px;"><i class="fas fa-clock"></i> AGUARDANDO</button>';
            $assinaturaCard = '<span class="os-card-badge bg-warning text-white"><i class="fas fa-clock"></i> AGUARDANDO</span>';
        } else {
            $rowAss = mysqli_fetch_assoc($resAss);
            $dataVisualizacao = !empty($rowAss['updated']) ? date('d/m/Y H:i', strtotime($rowAss['updated'])) : 'Data indisponível';
            $badgeVisualizado = ((int)$rowAss['visualizado'] === 1)
                ? '<span title="Visualizado pelo Chefe em: ' . $dataVisualizacao . '" class="indicator-read-status" style="margin-left: 6px; cursor: help; color: #3b82f6;"><i class="fas fa-check-double" style="font-size: 10px;"></i></span>'
                : '';

            if ((int)$rowAss['autorizacao'] === 0) {
                $assinatura     = '<button type="button" class="btn btn-danger btn-sm btn-action-assinatura" data-id="'.$row['id'].'" data-modo="corrigir" style="font-weight:800; padding: 4px 12px; border-radius: 6px; font-size:11px;">CORRIGIR</button>';
                $assinaturaCard = '<span class="os-card-badge bg-danger text-white"><i class="fas fa-times"></i> CORRIGIR</span>';
            } else {
                $assinatura = '<div style="line-height:1.3; text-align:center;">
                    <span class="text-success" style="font-weight:800; font-size:12px;">
                        <i class="fas fa-check-circle"></i> ASSINADO' . $badgeVisualizado . '
                    </span><br>
                    <small class="text-muted" style="font-size:10px; font-weight:600;">'.$rowAss['sigla'].' '.$rowAss['efetivo'].'</small>
                </div>';
                $assinaturaCard = '<div class="os-card-assinatura">
                    <span class="assinado-titulo"><i class="fas fa-check-circle"></i> ASSINADO '.$badgeVisualizado.'</span>
                    <span class="assinado-nome">'.$rowAss['sigla'].' '.$rowAss['efetivo'].'</span>
                </div>';
            }
        }
        mysqli_stmt_close($stmtAss);

        // ════════════════════════════════════════════
        // PC — Linha da tabela (INALTERADA do original)
        // ════════════════════════════════════════════
        $dados['lista'] .= '<tr>
            <td class="text-left" style="font-weight: 700; color: #0f172a;">DT-'.$row['numero_ordem'].'/'.$ano_os.'</td>
            <td class="text-center">'.$status.'</td>
            <td class="text-center">'.$assinatura.'</td>
            <td class="text-center" style="color: #475569; font-weight: 600;">'.$row['solicitante'].'</td>
            <td class="text-center" style="color: #475569; font-weight: 600;">'.$row['nome'].'</td>
            <td class="text-center" style="color: #64748b; font-weight: 700;">'.$data_inicio.'</td>
            <td class="text-center" style="color: #64748b; font-weight: 700;">'.$data_fim.'</td>
            <td class="text-center">
                <button type="button" class="btn-premium-icon btn-info-premium btn-sm btn-visual" data-id="'.$row['id'].'" style="height: 30px; padding: 0 12px; font-size: 11px !important;"><i class="fas fa-eye"></i> Visualizar</button>
            </td>
        </tr>';

        // ════════════════════════════════════════════
        // MOBILE — Card dedicado
        // ════════════════════════════════════════════
        $dados['cards'] .= '
        <div class="os-card-item">
            <div style="display: flex;">
                <div class="os-card-bar '.$barraClasse.'"></div>
                <div style="flex: 1; min-width: 0;">
                    <div class="os-card-header">
                        <span class="os-card-numero">DT-'.$row['numero_ordem'].'/'.$ano_os.'</span>
                        <button type="button" class="os-card-btn-visual btn-visual" data-id="'.$row['id'].'">
                            <i class="fas fa-eye"></i> Visualizar
                        </button>
                    </div>
                    <div class="os-card-body">
                        <div class="os-card-linha">
                            <span class="os-card-label">Pagamento</span>
                            <span class="os-card-valor">'.$statusCard.'</span>
                        </div>
                        <div class="os-card-linha">
                            <span class="os-card-label">Assinatura</span>
                            <span class="os-card-valor">'.$assinaturaCard.'</span>
                        </div>
                        <div class="os-card-linha">
                            <span class="os-card-label">Solicitante</span>
                            <span class="os-card-valor" style="color: #475569; font-weight: 700;">'.$row['solicitante'].'</span>
                        </div>
                        <div class="os-card-linha">
                            <span class="os-card-label">Cidade</span>
                            <span class="os-card-valor" style="color: #475569; font-weight: 700;">'.$row['nome'].'</span>
                        </div>
                        <div class="os-card-linha">
                            <span class="os-card-label">Início</span>
                            <span class="os-card-valor" style="color: #64748b; font-weight: 700;">'.$data_inicio.'</span>
                        </div>
                        <div class="os-card-linha">
                            <span class="os-card-label">Fim</span>
                            <span class="os-card-valor" style="color: #64748b; font-weight: 700;">'.$data_fim.'</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
    }
}
        mysqli_stmt_close($stmtLista);

        // 5. GERAÇÃO DO HTML DA PAGINAÇÃO PREMIUM DINÂMICA
        $total_paginas = ceil($total_registros / $limite_por_pagina);
        if ($total_paginas <= 0) $total_paginas = 1;
        
        $registro_inicial = ($total_registros == 0) ? 0 : $offset + 1;
        $registro_final   = (($offset + $limite_por_pagina) > $total_registros) ? $total_registros : $offset + $limite_por_pagina;

        $htmlPag = '<div class="pagination-info-text">
                        Exibindo <span style="color:#0f172a; font-weight:700;">'.$registro_inicial.'-'.$registro_final.'</span> de <span style="color:#0f172a; font-weight:700;">'.$total_registros.'</span> registros
                    </div>
                    <ul class="pagination-pages-list" style="display: flex; flex-wrap: wrap; gap: 4px; padding: 0; margin: 0;">';
        
        $classeVoltar = ($pagina_atual <= 1) ? 'disabled' : '';
        $pagAnterior  = $pagina_atual - 1;
        $htmlPag .= '<li class="pagination-page-item '.$classeVoltar.'" data-page="'.$pagAnterior.'"><a href="#"><i class="fas fa-chevron-left"></i></a></li>';

        $max_botoes_visiveis = 5;
        $inicio_bloco = max(1, $pagina_atual - floor($max_botoes_visiveis / 2));
        $fim_bloco = min($total_paginas, $inicio_bloco + $max_botoes_visiveis - 1);

        if (($fim_bloco - $inicio_bloco + 1) < $max_botoes_visiveis) {
            $inicio_bloco = max(1, $fim_bloco - $max_botoes_visiveis + 1);
        }

        if ($inicio_bloco > 1) {
            $htmlPag .= '<li class="pagination-page-item" data-page="1"><a href="#">1</a></li>';
            if ($inicio_bloco > 2) {
                $htmlPag .= '<li class="pagination-page-item disabled"><a href="#">...</a></li>';
            }
        }

        for ($i = $inicio_bloco; $i <= $fim_bloco; $i++) {
            $classeAtiva = ($i == $pagina_atual) ? 'active' : '';
            $htmlPag .= '<li class="pagination-page-item '.$classeAtiva.'" data-page="'.$i.'"><a href="#">'.$i.'</a></li>';
        }

        if ($fim_bloco < $total_paginas) {
            if ($fim_bloco < $total_paginas - 1) {
                $htmlPag .= '<li class="pagination-page-item disabled"><a href="#">...</a></li>';
            }
            $htmlPag .= '<li class="pagination-page-item" data-page="'.$total_paginas.'"><a href="#">'.$total_paginas.'</a></li>';
        }

        $classeAvancar = ($pagina_atual >= $total_paginas) ? 'disabled' : '';
        $pagProxima    = $pagina_atual + 1;
        $htmlPag .= '<li class="pagination-page-item '.$classeAvancar.'" data-page="'.$pagProxima.'"><a href="#"><i class="fas fa-chevron-right"></i></a></li></ul>';
        
        $dados['paginacao'] = $htmlPag;

        // 6. Lista de Cidades
        $sqlCidades = mysqli_query($conn, "SELECT id, nome FROM cidades ORDER BY nome ASC");
        $dados['select'] = '<option value="">Pesquise Cidade</option>';
        $whileCidade = true;
        while ($rowCidade = mysqli_fetch_assoc($sqlCidades)) {
            $selected = ($cidade == $rowCidade['id']) ? 'selected' : '';
            $dados['select'] .= '<option value="'.$rowCidade['id'].'" '.$selected.'>'.$rowCidade['nome'].'</option>';
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados);
        exit;

    } catch (Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(['erro' => $e->getMessage()]);
        exit;
    }
}

// ====================================================================
// 🎯 ENDPOINT LEVE DE CHECAGEM DE STATUS (HEARTBEAT)
// ====================================================================
if (isset($_GET['checar-novas-os'])) {
    header('Content-Type: application/json');    
    // Conta APENAS se existe alguma OS homologada que o Chefe ainda não viu
    $sql = "SELECT COUNT(os.id) AS total_nao_lidas 
            FROM ordem_servicos os 
            INNER JOIN ordem_servico_assinaturas osa ON osa.id_os = os.id 
            WHERE os.status IN(0,1) AND osa.autorizacao = 1 AND osa.visualizado = 1";            
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);    
    // Retorna apenas um número inteiro minúsculo (ex: {"nao_lidas": 2})
    echo json_encode(['nao_lidas' => (int)$row['total_nao_lidas']]);
    exit;
}


// ====================================================================
// 🎯 NOVO ENDPOINT DE PROCESSAMENTO DA ASSINATURA (COMMAND PATTERN)
// ====================================================================
if (isset($_POST['processar-assinatura-os'])) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Validação de Segurança de Identidade do Domínio
        $id_efetivo = $_SESSION['ID'] ?? null;
        if (!$id_efetivo) {
            throw new Exception("Sessão expirada. Efetue o login novamente.");
        }

        $id_os = !empty($_POST['id_os']) ? (int)$_POST['id_os'] : 0;
        $acao  = !empty($_POST['acao']) ? trim($_POST['acao']) : '';
        $motivo = !empty($_POST['motivo']) ? trim($_POST['motivo']) : null;

        if ($id_os <= 0 || !in_array($acao, ['autorizar', 'ajustar'])) {
            throw new Exception("Parâmetros de assinatura inválidos.");
        }

        $autorizacao_valor = ($acao === 'autorizar') ? 1 : 0;
        // Se a ação for autorizar, limpamos o motivo para consistência da base de dados
        $observacao_valor = ($acao === 'autorizar') ? null : $motivo;
        // Remove qualquer assinatura ou pendência anterior daquela OS para evitar duplicidade na base
        $sqlDelete = "DELETE FROM ordem_servico_assinaturas WHERE id_os = ?";
        $stmtDel = mysqli_prepare($conn, $sqlDelete);
        mysqli_stmt_bind_param($stmtDel, "i", $id_os);
        mysqli_stmt_execute($stmtDel);
        mysqli_stmt_close($stmtDel);

        // Insere o novo estado de conformidade da OS (Se for ajustar, pode salvar o motivo em coluna própria caso possua, ou apenas registrar)
        $sqlInsert = "INSERT INTO ordem_servico_assinaturas (id_os, id_efetivo, autorizacao, observacao) VALUES (?, ?, ?, ?)";
        $stmtIns = mysqli_prepare($conn, $sqlInsert);
        mysqli_stmt_bind_param($stmtIns, "iiis", $id_os, $id_efetivo, $autorizacao_valor, $observacao_valor);
        
        if (mysqli_stmt_execute($stmtIns)) {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Operação de assinatura registrada com sucesso.']);
        } else {
            throw new Exception("Falha ao salvar assinatura no banco de dados.");
        }
        mysqli_stmt_close($stmtIns);
        exit;

    } catch (Exception $e) {
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        exit;
    }
}

//Verificando o numero de uma ordem de serviço já existente
if(isset($_GET['verifica-existencia-os'])){
    
    $sql = mysqli_query($conn,"SELECT numero_ordem FROM ordem_servicos ORDER BY id DESC LIMIT 1");
    if(mysqli_num_rows($sql) <= 0){
        $dados = 0;
    }else{
        $row = mysqli_fetch_assoc($sql);

        $dados = $row['numero_ordem'] + 1;
    }
}

//Carregamento select das cidades
if(isset($_GET['carregamento-select-cidade'])){

    $sql = mysqli_query($conn,"SELECT * FROM cidades");
        $dados = '<option value="">Selecione</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
    }

}

//Formulário de cadastramento da ordem de serviço
    if (isset($_POST['form-cad-os'])) {

        // 1. Coleta e Sanitização Básica
        $numero_os_desejado = (int)$_POST['numero_os'];
        $cidade = $_POST['cidade'];    

        // Sanitização de strings (Princípio de Clean Code/DDD)
        $objetivo = strtoupper(str_replace(['`', '_'], '', $_POST['objetivo']));
        $local_apresentacao = strtoupper(mysqli_real_escape_string($conn, $_POST['local_apresentacao']));
        $horario_saida_motorista = $_POST['horario_saida_motorista'];

        $data_inicio = $_POST['data_inicio'];
        $horario_inicio = $_POST['horario_inicio'];
        $local_inicio = !empty($_POST['local_inicio']) ? strtoupper($_POST['local_inicio']) : 'A CONFIRMAR';
        $voo_inicio = $_POST['voo_inicio'];

        $data_fim = $_POST['data_fim'];
        $horario_fim = $_POST['horario_fim'];
        $local_fim = !empty($_POST['local_fim']) ? strtoupper($_POST['local_fim']) : 'A CONFIRMAR';
        $voo_fim = $_POST['voo_fim'];

        $solicitante = strtoupper(mysqli_real_escape_string($conn, $_POST['solicitante']));
        $referencia = strtoupper(mysqli_real_escape_string($conn, $_POST['referencia']));
        $coordenador = strtoupper(mysqli_real_escape_string($conn, $_POST['coordenador'])); 
        $formato_a = '`';
        $formato_b = '_';
        $conteudo_ct = strtr($_POST['observacao'], $formato_a, $formato_b);
        $conteudo_br = str_ireplace('_','', $conteudo_ct);
        $observacao = strtoupper($conteudo_br);  
        //$observacao = mysqli_real_escape_string($conn, $_POST['observacao']);
        /**
         * 2. LÓGICA DE VERIFICAÇÃO DE UNICIDADE (System Design)
         * Verificamos se o número enviado já existe em QUALQUER registro da tabela.
         */
        $check_sql = mysqli_query($conn, "SELECT id FROM ordem_servicos WHERE numero_ordem = '$numero_os_desejado'");
        
        if (mysqli_num_rows($check_sql) > 0) {
            // Busca o número da ÚLTIMA O.S. cadastrada cronologicamente
            $sql_ultimo = mysqli_query($conn, "SELECT numero_ordem FROM ordem_servicos ORDER BY id DESC LIMIT 1");
            $row_ultimo = mysqli_fetch_assoc($sql_ultimo);
            
            // Se a tabela estiver vazia, recomeça do número desejado, senão incrementa o último
            $numero_final = ($row_ultimo) ? (int)$row_ultimo['numero_ordem'] + 1 : $numero_os_desejado;
        } else {
            $numero_final = $numero_os_desejado;
        }
        /**
         * 3. INSERÇÃO NO BANCO (Arquitetura Segura)
         * Utilizando o número final validado.
         */
        $query_insert = "INSERT INTO ordem_servicos 
            (numero_ordem, id_cidade, objetivo, local_apresentacao, horario_saida, data_inicio, horario_inicio, local_inicio, voo_inicio, data_fim, horario_fim, local_fim, voo_fim, solicitante, referencia_doc, coordenador, observacao) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query_insert);        
        // Vinculação de parâmetros (Segurança Máxima)
        mysqli_stmt_bind_param($stmt, "iisssssssssssssss", 
            $numero_final, $cidade, $objetivo, $local_apresentacao, $horario_saida_motorista, 
            $data_inicio, $horario_inicio, $local_inicio, $voo_inicio, 
            $data_fim, $horario_fim, $local_fim, $voo_fim, 
            $solicitante, $referencia, $coordenador, $observacao
        );

        if (mysqli_stmt_execute($stmt)) {
            $dados = mysqli_insert_id($conn); // Retorna o ID da nova O.S.
        } else {
            // Erro ao cadastrar
            $dados = false;
        }
    }

//Pesquisando veículo para cadastramento da OS
if(isset($_GET['pesquisa-veiculo-os'])){

    $pesquisa = $_GET['pesquisa'];
    $id_os = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos 
                               WHERE id_status = 1 AND (modelo LIKE '%$pesquisa%' 
                               OR placa LIKE '%$pesquisa%') 
                               ORDER BY modelo ASC");
        $dados = '';
        $dnone = 'd-none';
    while($row = mysqli_fetch_assoc($sql)){

        $sql0 = mysqli_query($conn,"SELECT id,km_saida,km_chegada FROM km_veiculos
                                    WHERE id_veiculo = '".$row['id']."'
                                    ORDER BY id DESC LIMIT 1");        
            if(mysqli_num_rows($sql0) <= 0){
                $dnone = '';
            }else{   
                $row0 = mysqli_fetch_assoc($sql0);
                //if()
                    $sql1 = mysqli_query($conn,"SELECT id FROM lista_motorista_veiculo_os
                                                WHERE id_km_veiculo = '".$row0['id']."'");
                        if(mysqli_num_rows($sql1) <= 0){                              
                            if($row0['km_chegada'] != ''){
                                $dnone = '';
                            }
                        }else{                            
                            if($row0['km_chegada'] != ''){
                                $dnone = '';
                            }
                        }
            }
                $dados .= '<li class="'.$dnone.'"><a href="#" class="link-pesquisa-veiculo-os" data-id="'.$row['id'].'" data-id_os="'.$id_os.'">
                                    '.$row['placa'].' - '.$row['modelo'].'
                                </a>
                            </li>';
    }
}

//Pesquisando motorista
if(isset($_GET['selecionar-motorista-atrelar-veiculo'])){

    $id_os = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.nome posto,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE pg.id > 2 ORDER BY pg.id,e.nome ASC");        
       
        $dados = '<select class="form-control" name="motorista" id="id_efetivo">
                    <option value="">Selecione</option>';
    while($row = mysqli_fetch_assoc($sql)){

        $sql0 = mysqli_query($conn,"SELECT * FROM missao_motoristas
                                    WHERE id_efetivo = '".$row['id']."'");
            if(mysqli_num_rows($sql0) <= 0){
                $dnone = '';
            }else{
                $row0 = mysqli_fetch_assoc($sql0);

                $sql1 = mysqli_query($conn,"SELECT id FROM lista_motorista_veiculo_os
                                            WHERE id_km_veiculo = '".$row0['id_km_veiculo']."'");
                    if(mysqli_num_rows($sql1) > 0){
                        $dnone = 'd-none';
                    }else{
                        $sql2 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos
                                                    WHERE id = '".$row0['id_km_veiculo']."'");
                        $row2 = mysqli_fetch_assoc($sql2);
                            if($row2['km_chegada'] != ''){
                                $dnone = '';
                            } else{
                                $dnone = 'd-none';
                            }   
                    }
            }
            
        $dados .= '<option value="'.$row['id'].'" class="'.$dnone.'">'.$row['nome'].' - '.$row['sigla'].'</option>';
    }

      $dados .= '</select>';
}

//Atrelar motorista no veículo na ordem de serviço
if(isset($_GET['atrelar-motorista-veiculo-os'])){

    $id_efetivo = $_GET['efetivo'];
    $id_veiculo = $_GET['veiculo'];
    $id_os = $_GET['id_os'];

    mysqli_query($conn,"INSERT INTO km_veiculos (id_veiculo,id_deslocamento,km_saida) 
                               VALUES ('$id_veiculo',2,0)");

        $id_km_veiculo = mysqli_insert_id($conn);

    mysqli_query($conn,"INSERT INTO missao_motoristas (id_efetivo,id_km_veiculo) 
                               VALUES ('$id_efetivo','$id_km_veiculo')");

    mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_km_veiculo) 
                               VALUES ('$id_os','$id_km_veiculo')");

}

//Atrelar somente veículo na ordem de serviço
if(isset($_GET['atrelar-veiculo-os'])){

    $id_veiculo = $_GET['veiculo'];
    $id_os = $_GET['id_os'];

    mysqli_query($conn,"INSERT INTO km_veiculos (id_veiculo,id_deslocamento,km_saida) 
                               VALUES ('$id_veiculo',2,0)");

        $id_km_veiculo = mysqli_insert_id($conn);

    mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_km_veiculo) 
                               VALUES ('$id_os','$id_km_veiculo')");

}

//Lista de motorista com veículo para tabela de escolhidos na ordem de serviço
if(isset($_GET['lista-tabela-motorista-veiculo'])){

    $sql = mysqli_query($conn,"SELECT lmvo.id,v.placa,v.modelo,km.id id_km FROM lista_motorista_veiculo_os lmvo
                                      INNER JOIN km_veiculos km ON km.id = lmvo.id_km_veiculo
                                      INNER JOIN veiculos v ON v.id = km.id_veiculo
                               WHERE lmvo.id_os = '".$_GET['id']."'");
        $dados = '';
    while($row = mysqli_fetch_assoc($sql)){

        $sql0 = mysqli_query($conn,"SELECT e.nome,pg.nome posto FROM missao_motoristas mm
                                           INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                    WHERE mm.id_km_veiculo = '".$row['id_km']."'");
            if(mysqli_num_rows($sql0) <= 0){
                $posto_nome = '';
            }else{
                $row0 = mysqli_fetch_assoc($sql0);
                $posto_nome = $row0['posto'].' - '.$row0['nome'];
            }

        $dados .= '<tr>
                    <td class="text-left">'.$row['modelo'].' - '.$row['placa'].'</td>
                     <td class="text-left">'.$posto_nome.'</td>                     
                     <td class="text-center">
                        <a href="#" class="btn-excluir-motorista-veiculo" data-id="'.$row['id_km'].'" data-id_os="'.$_GET['id'].'">
                            <i class="fas fa-trash text-danger"></i>
                        </a>
                     </td>
                   </tr>';
    }

}

//Excluir motorista veiculo da lista da ordem de serviço
if(isset($_GET['excluir-motorista-veiculo-os'])){

    $id_km = $_GET['id'];

    mysqli_query($conn,"DELETE FROM km_veiculos WHERE id = '$id_km'");

}

//Visualizar dados para o modal de visualização da ordem de serviço
if(isset($_GET['visualizar-ordem-servico'])){

    $id_os = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT os.*,ossf.situacao,osa.observacao obs_ajuste FROM ordem_servicos os
                                      LEFT JOIN ordem_servico_situacao_finalizadas ossf ON ossf.id_os = os.id
                                      LEFT JOIN ordem_servico_assinaturas osa ON osa.id_os = os.id
                               WHERE os.id = '$id_os'");
    $dados = mysqli_fetch_assoc($sql);
}

//Formulário de edição da ordem de serviço 
if(isset($_POST['form-edit-os'])){

    $id_os = $_POST['id_os'];
    $numero_os = $_POST['numero_os'];
    $cidade = $_POST['cidade'];
    
    $formato_a = '`';
    $formato_b = '_';
    $conteudo_ct = strtr($_POST['objetivo'], $formato_a, $formato_b);
    $conteudo_br = str_ireplace('_','', $conteudo_ct);
    $objetivo = strtoupper($conteudo_br);

    $local_apresentacao = strtoupper($_POST['local_apresentacao']);
    $horario_saida_motorista = $_POST['horario_saida_motorista'];

    $data_inicio = $_POST['data_inicio'];
    $horario_inicio = $_POST['horario_inicio'];
    $local_inicio = strtoupper($_POST['local_inicio']);
    $voo_inicio = strtoupper($_POST['voo_inicio']);

    $data_fim = $_POST['data_fim'];
    $horario_fim = $_POST['horario_fim'];
    $local_fim = strtoupper($_POST['local_fim']);
    $voo_fim = strtoupper($_POST['voo_fim']);

    $solicitante = strtoupper($_POST['solicitante']);
    $referencia = strtoupper($_POST['referencia']);
    $coordenador = strtoupper($_POST['coordenador']);

    $formato_a = '`';
    $formato_b = '_';
    $conteudo_ct = strtr($_POST['observacao'], $formato_a, $formato_b);
    $conteudo_br = str_ireplace('_','', $conteudo_ct);
    $observacao = strtoupper($conteudo_br);

    mysqli_query($conn,"UPDATE ordem_servicos SET
                                numero_ordem = '$numero_os',
                                id_cidade = '$cidade',
                                objetivo = '$objetivo',
                                local_apresentacao = '$local_apresentacao',
                                horario_saida = '$horario_saida_motorista',
                                data_inicio = '$data_inicio',
                                horario_inicio = '$horario_inicio',
                                local_inicio = '$local_inicio',
                                voo_inicio = '$voo_inicio',
                                data_fim = '$data_fim',
                                horario_fim = '$horario_fim',
                                local_fim = '$local_fim',
                                voo_fim = '$voo_fim',
                                solicitante = '$solicitante',
                                referencia_doc = '$referencia',
                                coordenador = '$coordenador',
                                observacao = '$observacao'
                        WHERE id = '$id_os'");

    mysqli_query($conn,"UPDATE ordem_servico_assinaturas SET visualizado = 0, id_efetivo = '$id_usuario_sistema' WHERE id_os = '$id_os'");

}

//Excluir modal da visualização da ordem de serviço por completo
if(isset($_GET['excluir-modal-visual-os'])){

    $id_os = $_GET['id'];

    mysqli_query($conn,"DELETE FROM ordem_servicos WHERE id = '$id_os'");

}

//Listando veículos para atrelar ao motorista
if(isset($_GET['lista-selecao-veiculo'])){

    $id_os = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos ORDER BY modelo");

        $dados = '<select class="form-control" name="veiculo" id="id_veiculo">
                    <option value="">Selecione</option>';

    while($row = mysqli_fetch_assoc($sql)){//array_push($dados,$row);
        $sql0 = mysqli_query($conn,"SELECT id FROM lista_motorista_veiculo_os
                                    WHERE id_os = '$id_os'");
          if(mysqli_num_rows($sql0) <= 0){
            $sql1 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos
                                        WHERE id_veiculo = '".$row['id']."' ORDER BY id DESC LIMIT 1");
              if(mysqli_num_rows($sql1) <= 0){
                    $dados .= '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
              }else{
                $row1 = mysqli_fetch_assoc($sql1);
                  if($row1['km_chegada'] != ''){
                    $dados .= '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
                  }
              }
          }else{

            $sql1 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos
                                        WHERE id_veiculo = '".$row['id']."' ORDER BY id DESC LIMIT 1");
              if(mysqli_num_rows($sql1) <= 0){
                    $dados .= '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
              }else{
                $row1 = mysqli_fetch_assoc($sql1);
                  if($row1['km_chegada'] != ''){
                    $dados .= '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
                  }
              }
          }           
    }

      $dados .= '</select>';
}

//Inserindo motorista com veiculo na lista da ordem de serviço
if(isset($_GET['inserir-motorista-lista'])){

    $id_efetivo = $_GET['id'];
    $id_veiculo = $_GET['veiculo'];
    $id_os = $_GET['os'];

    mysqli_query($conn,"INSERT INTO km_veiculos (id_veiculo,id_deslocamento,km_saida) 
                               VALUES ('$id_veiculo',2,0)");

        $id_km_veiculo = mysqli_insert_id($conn);

    mysqli_query($conn,"INSERT INTO missao_motoristas (id_efetivo,id_km_veiculo) 
                               VALUES ('$id_efetivo','$id_km_veiculo')");

    mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_km_veiculo) 
                               VALUES ('$id_os','$id_km_veiculo')");

}




 //#################################################################################################
//############################################  MODAL CRIAR ORDEM DE SERVIÇO  #####################
//#################################################################################################



//#########################################################################################################################
function selectMotorista($conn){
    $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                WHERE pg.id > 2
                                ORDER BY e.nome ASC");
        $dados = '<select class="form-control" name="motorista_select_os" id="inputCadSelectVeiculoOs">
                   <option value="">SEM MOTORISTA</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados .= '<option value="'.$row['id'].'">'.$row['nome'].' - '.$row['sigla'].'</option>';
    }
    $dados .= '</select>';

    return $dados;
}

//###########################################################################################################################
if(isset($_GET['select-motorista-os'])){
    $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                WHERE pg.id > 2
                                ORDER BY e.nome ASC");
        $dados = '<option value="">SEM MOTORISTA</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados .= '<option value="'.$row['id'].'">'.$row['nome'].' - '.$row['sigla'].'</option>';
    }
}

//#########################################################################################################################
function selectVeiculo($conn){
    $sql = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos");
        $dados = '<select class="form-control" name="veiculo_select_os" id="inputCadSelectVeiculoOs">
                  <option value="">SEM VEÍCULO</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados .= '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
    }
       $dados .= '</select>';

    return $dados;
}

//###########################################################################################################################
if(isset($_GET['select-veiculo-os'])){
    $sql = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos");
        $dados = '<option value="">SEM VEÍCULO</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados .= '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
    }
}

//#####################################################################################################################
function diaDaSemana($data){
    $data_1 = date('d/m/Y',strtotime($data));
    $dia = date('D',strtotime($data));

    $semana = ['Sun'=>'Domingo','Mon'=>'Segunda','Tue'=>'Terça','Wed'=>'Quarta','Thu'=>'Quinta','Fri'=>'Sexta','Sat'=>'Sábado'];

    return $data_1.' - (<span class="text-danger">'.$semana[$dia].'</span>)';
}

//##############################################################################################################################
if(isset($_POST['form-add-motorista-veiculo'])){

    $id_os = $_POST['id_os'];
    $data_cad_os = $_POST['data'];
    $motorista_cad_os = $_POST['id_efetivo'];
    $veiculo_cad_os = $_POST['id_veiculo'];

    if(!empty($motorista_cad_os) && empty($veiculo_cad_os)){
        mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_efetivo,data) 
                                   VALUES ('$id_os','$motorista_cad_os','$data_cad_os')");
    }elseif(!empty($veiculo_cad_os) && empty($motorista_cad_os)){
        mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_veiculo,data) 
                                   VALUES ('$id_os','$veiculo_cad_os','$data_cad_os')");
    }elseif(!empty($motorista_cad_os) && !empty($veiculo_cad_os)){
        mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_veiculo,id_efetivo,data) 
                                   VALUES ('$id_os','$veiculo_cad_os','$motorista_cad_os','$data_cad_os')");
    }else{
        mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,data) 
                                   VALUES ('$id_os','$data_cad_os')");
    }
    $dados = $id_os;
}

//###################################################################################################################################
if(isset($_GET['lista-motorista-veiculo-os'])){

    $id_os = $_GET['id'];
    $dados = '';

    $sql = mysqli_query($conn,"SELECT data FROM lista_motorista_veiculo_os
                               WHERE id_os = '$id_os' GROUP BY data");
        if(mysqli_num_rows($sql) <= 0){

            
        }else{
                $dados .= '<ul>';
            while($row = mysqli_fetch_assoc($sql)){

                $sql0 = mysqli_query($conn,"SELECT v.placa,v.modelo,e.nome efetivo,pg.sigla,lmvo.data,
                                                   lmvo.id_veiculo,lmvo.id_efetivo,lmvo.id 
                                            FROM lista_motorista_veiculo_os lmvo
                                                    LEFT JOIN veiculos v ON v.id = lmvo.id_veiculo
                                                    LEFT JOIN efetivos e ON e.id = lmvo.id_efetivo
                                                    LEFT JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                            WHERE lmvo.data = '".$row['data']."' AND lmvo.id_os = '$id_os'");

                $dados .= '<li><label>'.diaDaSemana($row['data']).'</label>
                                <table class="table table-hover" style="font-size:11px;">';

                 $cont = 1;
                while($row0 = mysqli_fetch_assoc($sql0)){

                    $motorista = $row0['id_efetivo'] == '' ? '<a href="#" class="btn-escolher-motorista text-danger" data-id="'.$row0['id'].'" data-id_os="'.$id_os.'">SEM MOTORISTA</a>':$row0['sigla'].' - '.$row0['efetivo'];
                    $veiculo = $row0['id_veiculo'] == '' ? '<a href="#" class="btn-escolher-veiculo text-danger" data-id="'.$row0['id'].'" data-id_os="'.$id_os.'">SEM VEÍCULO</a>':$row0['placa'].' - '.$row0['modelo'];

                    $dados .= '<tr>
                                    <td class="text-left">'.$cont.'</td>
                                    <td class="text-left">'.$motorista.'</td>
                                    <td class="text-center">'.$veiculo.'</td>
                                    <td class="text-center">
                                    <a href="#" class="btn-excluir-motorista-veiculo-os" data-id="'.$row0['id'].'" data-id_os="'.$id_os.'">
                                        <i class="fas fa-trash text-danger"></i>
                                    </a>
                                    </td>
                                </tr>'; 
                    $cont++;                   
                } 
                
                $dados .= '</table>
                        </li>';
            }
            $dados .= '</ul>';
        }
}

//#########################################################################################################################
if(isset($_GET['pesquisar-motorista-modal-os'])){

    $motorista = $_GET['motorista'];
    $id_lista_os = $_GET['id_lista_os'];

    $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg 
                                            ON pg.id = e.id_posto_grad
                               WHERE e.nome LIKE '%".$motorista."%' OR 
                               e.code LIKE '%".$motorista."%'
                               ORDER BY e.nome ASC");
            $dados = '';
      if(mysqli_num_rows($sql) <= 0){
        $dados .= '<strong><span class="list-group-item list-group-item-action text-danger text-center">Motorista não encontrado!</span></strong>'; 
      }else{
        while($row = mysqli_fetch_assoc($sql)){
            
            $sql0 = mysqli_query($conn,"SELECT * FROM lista_motorista_veiculo_os
                                        WHERE id = '$id_lista_os'");
            $row0 = mysqli_fetch_assoc($sql0);

            if(buscandoMotoristaDataOs($conn,$row0['data'],$row['id'])){
                $dados .= '<strong><span class="list-group-item list-group-item-action text-danger text-center">'.$row['sigla'].' - '.$row['nome'].' (em Missão nesta data)</span></strong>';
            }else{
                $dados .= '<a href="#" class="list-group-item list-group-item-action link-escolher-motorista-modal" data-id_lista_os="'.$id_lista_os.'" data-id_efetivo="'.$row['id'].'">'.$row['sigla'].' - '.$row['nome'].'</a>';
            }
        }
      }      
}
//###########################################################################################################################
if(isset($_GET['inserir-motorista-pesquisa-modal'])){
    $id_efetivo = $_GET['id_efetivo'];
    $id_lista_os= $_GET['id_lista_os'];

    mysqli_query($conn,"UPDATE lista_motorista_veiculo_os SET
                               id_efetivo = '$id_efetivo'
                        WHERE id = '$id_lista_os'");
}
//###########################################################################################################################
function buscandoMotoristaDataOs($conn,$data,$id_efetivo){
    $sql = mysqli_query($conn,"SELECT * FROM lista_motorista_veiculo_os
                                WHERE data = '$data' AND 
                                id_efetivo = '$id_efetivo'");
    if(mysqli_num_rows($sql) <= 0){
        return false;
    }else{
        return true;
    }    
}

//#########################################################################################################################
if(isset($_GET['pesquisar-veiculo-modal-os'])){

    $veiculo = $_GET['veiculo'];
    $id_lista_os = $_GET['id_lista_os'];

    
     $sql = mysqli_query($conn,"SELECT * FROM veiculos
                                WHERE placa LIKE '%".$veiculo."%'
                                OR modelo LIKE '%".$veiculo."%'
                                ORDER BY id ASC");
        $dados = '';
      if(mysqli_num_rows($sql) <= 0){
        $dados .= '<strong><span class="list-group-item list-group-item-action text-danger text-center">Veículo não Encontrado!</span></strong>';
      }else{
        while($row = mysqli_fetch_assoc($sql)){
            
            $sql0 = mysqli_query($conn,"SELECT * FROM lista_motorista_veiculo_os
                                        WHERE id = '$id_lista_os'");
            $row0 = mysqli_fetch_assoc($sql0);

            if(buscandoVeiculoDataOs($conn,$row0['data'],$row['id'])){
                $dados .= '<strong><span class="list-group-item list-group-item-action text-danger text-center">Veículo em missão nesta data!</span></strong>';
            }else{
                $dados .= '<a href="#" class="list-group-item list-group-item-action link-escolher-veiculo-modal" data-id_lista_os="'.$id_lista_os.'" data-id_veiculo="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</a>';
                /* $sql2 = mysqli_query($conn,"SELECT * FROM km_veiculos
                                            WHERE id_veiculo = '".$row['id']."'
                                            ORDER BY id DESC LIMIT 1");
                    if(mysqli_num_rows($sql2) <= 0){
                        $dados .= '<a href="#" class="list-group-item list-group-item-action link-escolher-veiculo-modal" data-id_lista_os="'.$id_lista_os.'" data-id_veiculo="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</a>';
                    }else{
                        $row2 = mysqli_fetch_assoc($sql2);
                        if(empty($row2['km_chegada'])){
                            $dados .= '<strong><span class="list-group-item list-group-item-action text-danger text-center">Veículo em MISSÃO!</span></strong>';
                        }else{
                            $dados .= '<a href="#" class="list-group-item list-group-item-action link-escolher-veiculo-modal" data-id_lista_os="'.$id_lista_os.'" data-id_veiculo="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</a>';
                        }
                    } */
            }
        }
      } 
}
//###########################################################################################################################
function buscandoVeiculoDataOs($conn,$data,$veiculo){
    $sql = mysqli_query($conn,"SELECT * FROM lista_motorista_veiculo_os
                                WHERE data = '$data'");
    while($row = mysqli_fetch_assoc($sql)){
                if($row['id_veiculo'] == $veiculo){
                    $dados = true;
                }else{
                    $dados = false;
                }
            }
    return $dados;
}
//###########################################################################################################################
if(isset($_GET['inserir-veiculo-pesquisa-modal'])){

    $id_lista_os = $_GET['id_lista_os'];
    $id_veiculo = $_GET['id_veiculo'];

    mysqli_query($conn,"UPDATE lista_motorista_veiculo_os SET
                               id_veiculo = '$id_veiculo'
                        WHERE id = '$id_lista_os'");
}

//###########################################################################################################################
/* if(isset($_GET['abrindo-modal-inserir-motorista-veiculo'])){

    $sql = mysqli_query($conn,"SELECT id,placa,modelo,id_status FROM veiculos
                               ORDER BY placa,modelo");
        $dados['veiculo'] = '<option value="">SEM VEÍCULO</option>';
    while($row = mysqli_fetch_assoc($sql)){
        if($row['id_status'] == 2){
            $option = '<option value="" class="text-danger">'.$row['placa'].' - '.$row['modelo'].' - INATIVO</option>';
        }else{
            $sql0 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos 
                                        WHERE id_veiculo = '".$row['id']."'
                                        ORDER BY id DESC");
            if(mysqli_num_rows($sql0) <= 0){
                $sql1 = mysqli_query($conn,"SELECT id FROM lista_motorista_veiculo_os
                                            WHERE id_veiculo = '".$row['id']."'
                                            AND data = '".$_GET['data']."'");
                    if(mysqli_num_rows($sql1) <= 0){
                        $option = '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
                    }else{
                        $option = '<option value="" class="text-danger">'.$row['placa'].' - EM MISSÃO NESSA DATA</option>';
                    }                
            }else{
                $row0 = mysqli_fetch_assoc($sql0);
                if(!empty($row0['km_chegada'])){
                    $sql1 = mysqli_query($conn,"SELECT id FROM lista_motorista_veiculo_os
                                            WHERE id_veiculo = '".$row['id']."'
                                            AND data = '".$_GET['data']."'");
                    if(mysqli_num_rows($sql1) <= 0){
                        $option = '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
                    }
                }else{
                    $option = '<option value="" class="text-danger">'.$row['placa'].' - EM MISSÃO</option>';
                }
            }
        }
        $dados['veiculo'] .= $option;
    } 
}*/

/* //####################################################################################################################
if(isset($_GET['inserir-motorista-lista-os'])){

    $id_lista_os = $_GET['id_lista_os'];
    $id_efetivo = $_GET['id_efetivo'];

    mysqli_query($conn,"UPDATE lista_motorista_veiculo_os SET
                               id_efetivo = '$id_efetivo'
                        WHERE id = '$id_lista_os'");
}

if(isset($_GET['inserir-veiculo-lista-os'])){

    $id_lista_os = $_GET['id_lista_os'];
    $id_veiculo = $_GET['id_veiculo'];

    mysqli_query($conn,"UPDATE lista_motorista_veiculo_os SET
                               id_veiculo = '$id_veiculo'
                        WHERE id = '$id_lista_os'");
} */

//##########################################################################################################################
if(isset($_GET['excluir-item-lista-os'])){

    $id_lista_os = $_GET['id_lista_os'];
    
    mysqli_query($conn,"DELETE FROM lista_motorista_veiculo_os WHERE id = '$id_lista_os'");
}

//###########################################################################################################################
if(isset($_GET['finalizar-os'])){

    $id_os = $_GET['id'];
    $situacao = $_GET['situacao'];
    $dados = true;

    $sql = mysqli_query($conn,"SELECT status FROM ordem_servicos
                               WHERE id = '$id_os'");
    $row = mysqli_fetch_assoc($sql);

    if($row['status'] == 0){
        mysqli_query($conn,"UPDATE ordem_servicos SET 
                                   status = 3 
                            WHERE id = '$id_os'");

        mysqli_query($conn,"INSERT INTO ordem_servico_situacao_finalizadas (id_os,situacao)
                                   VALUES ('$id_os','$situacao')");

       /*  mysqli_query($conn,"DELETE FROM lista_motorista_veiculo_os
                            WHERE id_os = '$id_os'"); */
    }else{
        $dados = false;
    }
}

//#########################################################################################################################
if (isset($_GET['inserir-veiculo-os'])) {
    // Ativa o relatório de exceções rígido do MySQL para evitar falhas silenciosas
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $pesquisa = !empty($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
        $data      = !empty($_GET['data']) ? trim($_GET['data']) : date('Y-m-d');
        $dados     = '';

        // ⚡ MÁXIMA PERFORMANCE: LEFT JOINs inteligentes que trazem KM e Conflito de OS em uma única consulta
        $sqlBase = "SELECT v.id, v.modelo, v.placa, v.id_status,
                           km.km_chegada AS ultimo_km_chegada,
                           km.id AS tem_registro_km,
                           escala.ja_escalado,
                           escala.numero_ordem
                    FROM veiculos v
                    
                    -- Subquery indexada: Resgata apenas o ÚLTIMO registro de KM de cada veículo
                    LEFT JOIN (
                        SELECT k1.id_veiculo, k1.id, k1.km_chegada 
                        FROM km_veiculos k1
                        INNER JOIN (
                            SELECT id_veiculo, MAX(id) AS max_id 
                            FROM km_veiculos 
                            GROUP BY id_veiculo
                        ) k2 ON k2.max_id = k1.id
                    ) km ON km.id_veiculo = v.id
                    
                    -- Subquery indexada: Verifica escala na data e traz o número da O.S vinculado
                    LEFT JOIN (
                        SELECT lmvo.id_veiculo, COUNT(lmvo.id) AS ja_escalado, os.numero_ordem
                        FROM lista_motorista_veiculo_os lmvo
                        LEFT JOIN ordem_servicos os ON os.id = lmvo.id_os
                        WHERE lmvo.data = ?
                        GROUP BY lmvo.id_veiculo
                    ) escala ON escala.id_veiculo = v.id
                    
                    WHERE (v.modelo LIKE ? OR v.placa LIKE ?)";

        $stmt = mysqli_prepare($conn, $sqlBase);

        if ($stmt) {
            $paramPesquisa = "%" . $pesquisa . "%";
            // Vincula de forma segura a data e os parâmetros de busca textual
            mysqli_stmt_bind_param($stmt, "sss", $data, $paramPesquisa, $paramPesquisa);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) <= 0) {
                $dados .= '<div class="list-group-item text-center text-muted" style="font-size: 12px; font-weight: 600; padding: 12px;">
                            <i class="fas fa-search" style="margin-right: 6px;"></i> Veículo não Encontrado!
                           </div>';
            } else {
                while ($row = mysqli_fetch_assoc($result)) {
                    
                    $bloqueado = false;
                    $badgeStatus = '';
                    $motivoBloqueio = '';

                    // 🔍 1. Validação de Status (1 = Ativo, 2 = Inativo)
                    if ((int)$row['id_status'] == 2) {
                        $bloqueado = true;
                        $motivoBloqueio = 'INATIVO';
                        $badgeStatus = '<span class="badge" style="background: #f1f5f9; color: #94a3b8; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #cbd5e1;"><i class="fas fa-ban"></i> INATIVO</span>';
                    }
                    
                    // 🔍 2. Verificação de Missão em Andamento (Último KM de chegada em aberto no sistema)
                    if (!$bloqueado && (int)$row['tem_registro_km'] > 0 && empty($row['ultimo_km_chegada'])) {
                        $bloqueado = true;
                        $motivoBloqueio = 'EM MISSÃO (RETORNO PENDENTE)';
                        $badgeStatus = '<span class="badge" style="background: #fff7ed; color: #ea580c; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #ffedd5;"><i class="fas fa-route"></i> EM MISSÃO</span>';
                    }

                    // 🔍 3. Conflito de Agenda na Data (Já escalado em outra O.S do mesmo dia)
                    if (!$bloqueado && (int)$row['ja_escalado'] > 0) {
                        $bloqueado = true;
                        
                        // Captura o número da OS dinâmica ou seta o padrão caso nulo
                        $numOs = !empty($row['numero_ordem']) ? $row['numero_ordem'] : 'N/D';
                        $motivoBloqueio = "EM MISSÃO NESTAS DATA (O.S Nº {$numOs})";
                        
                        $badgeStatus = '<span class="badge" style="background: #fee2e2; color: #ef4444; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #fca5a5;"><i class="fas fa-calendar-times"></i> OS: '.$numOs.'</span>';
                    }

                    // 🟢 CÓDIGO LIBERADO: Se passou por todas as travas, a viatura está pronta para rodar
                    if (!$bloqueado) {
                        $badgeStatus = '<span class="badge" style="background: #f0fdf4; color: #16a34a; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #bbf7d0;"><i class="fas fa-check"></i> DISPONÍVEL</span>';
                    }

                    // 🎨 Formatação do Layout do Dropdown no padrão System CMG
                    $styleLinha = "display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; border: none; border-bottom: 1px solid #f1f5f9; transition: all 0.15s ease; text-decoration: none;";
                    $classeElemento = "list-group-item list-group-item-action link-veiculo-chose";

                    if ($bloqueado) {
                        $styleLinha .= " opacity: 0.65; background: #fafafa; cursor: not-allowed;";
                        $classeElemento = "list-group-item list-group-item-action disabled-car-option";
                    }

                    $dados .= '<a href="#" class="'.$classeElemento.'" 
                                  data-id="'.$row['id'].'" 
                                  data-bloqueado="'.($bloqueado ? '1' : '0').'"
                                  data-motivo="'.$motivoBloqueio.'"
                                  data-placamodelo="'.$row['placa'].'-'.$row['modelo'].'" 
                                  style="'.$styleLinha.'">
                                    <div style="display: flex; flex-direction: column; gap: 2px;">
                                        <span style="font-size: 12.5px; font-weight: 700; color: #0f172a; text-transform: uppercase;">
                                            '.$row['placa'].'
                                        </span>
                                        <span style="font-size: 11.5px; font-weight: 600; color: #64748b;">
                                            '.$row['modelo'].'
                                        </span>
                                    </div>
                                    <div style="display: flex; gap: 6px; align-items: center;">
                                        '.$badgeStatus.'
                                    </div>
                               </a>';
                }
            }
            mysqli_stmt_close($stmt);
            echo $dados;
            exit;
        }

    } catch (Exception $e) {
        header('HTTP/1.1 200 OK');
        echo '<div class="list-group-item list-group-item-danger" style="font-size:11px; font-family:monospace; padding:12px; background:#fef2f2; color:#b91c1c; border:1px solid #fca5a5;">';
        echo '<b>[ERRO CRÍTICO VEÍCULOS]:</b> ' . $e->getMessage();
        echo '</div>';
        exit;
    }
}

//##########################################################################################################################
if (isset($_GET['inserir-motorista-os'])) {
    // Força o PHP a reportar erros internos do MySQL em vez de dar tela branca/500
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $pesquisa = !empty($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
        $dados = ''; 

        // Query Unificada de Alta Performance
        $sqlBase = "SELECT e.id, e.nome, e.code, a.id_status, pg.nome AS grad, pg.sigla, ed.vencimento_cnh
                    FROM efetivos e
                    INNER JOIN acessos a ON a.efetivo_id = e.id
                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                    LEFT JOIN efetivo_detalhes ed ON ed.id_efetivo = e.id
                    WHERE (e.code LIKE ? OR e.nome LIKE ?)";

        $stmt = mysqli_prepare($conn, $sqlBase);

        if ($stmt) {
            $paramPesquisa = "%" . $pesquisa . "%";
            mysqli_stmt_bind_param($stmt, "ss", $paramPesquisa, $paramPesquisa);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) <= 0) {
                $dados .= '<div class="list-group-item text-center text-muted" style="font-size: 12px; font-weight: 600; padding: 12px;">
                            <i class="fas fa-search" style="margin-right: 6px;"></i> Nenhum motorista localizado
                           </div>';
            } else {
                while ($row = mysqli_fetch_assoc($result)) {
                    
                    // Validação CNH
                    $not_pay = 0;
                    $badgeCnh = '';
                    if (!empty($row['vencimento_cnh']) && $row['vencimento_cnh'] !== '0000-00-00') {
                        $date_current  = strtotime(date('Y-m-d'));
                        $date_system   = strtotime($row['vencimento_cnh']);
                        $data_acres_30 = strtotime('+30 day', $date_system);

                        if ($data_acres_30 <= $date_current) {
                            $not_pay = 1;
                            $badgeCnh = '<span class="badge" style="background: #fee2e2; color: #ef4444; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #fca5a5;"><i class="fas fa-id-card"></i> CNH VENCIDA</span>';
                        } else {
                            $not_pay = 2;
                            $badgeCnh = '<span class="badge" style="background: #f0fdf4; color: #16a34a; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #bbf7d0;"><i class="fas fa-id-card"></i> CNH OK</span>';
                        }
                    } else {
                        $badgeCnh = '<span class="badge" style="background: #f1f5f9; color: #64748b; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px;"><i class="fas fa-exclamation-triangle"></i> SEM CNH</span>';
                    }

                    // Validação Status (Ativo/Inativo)
                    $is_inativo = false;
                    if ((int)$row['id_status'] == 2) {
                        $is_inativo = true;
                        $badgeStatus = '<span class="badge" style="background: #f1f5f9; color: #94a3b8; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #cbd5e1;"><i class="fas fa-user-slash"></i> INATIVO</span>';
                    } else {
                        $badgeStatus = '<span class="badge" style="background: #e0e7ff; color: #4f46e5; font-size: 10px; font-weight: 800; padding: 3px 6px; border-radius: 4px; border: 1px solid #c7d2fe;"><i class="fas fa-user-check"></i> ATIVO</span>';
                    }

                    $styleLinha = "display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; border: none; border-bottom: 1px solid #f1f5f9; transition: all 0.15s ease; text-decoration: none;";
                    if ($is_inativo) {
                        $styleLinha .= " opacity: 0.6; background: #fafafa; cursor: not-allowed;";
                    }

                    $dados .= '<a href="#" class="list-group-item list-group-item-action link-driver-chose" 
                                  data-id="'.$row['id'].'" 
                                  data-not-pay="'.$not_pay.'" 
                                  data-status="'.$row['id_status'].'"
                                  data-nome="'.$row['nome'].'" 
                                  style="'.$styleLinha.'">
                                    <div style="display: flex; flex-direction: column; gap: 2px;">
                                        <span style="font-size: 12.5px; font-weight: 700; color: #0f172a;">
                                            '.$row['code'].' - '.$row['sigla'].' '.$row['nome'].'
                                        </span>
                                        <span style="font-size: 11px; font-weight: 500; color: #64748b;">
                                            '.$row['grad'].'
                                        </span>
                                    </div>
                                    <div style="display: flex; gap: 6px; align-items: center;">
                                        '.$badgeStatus.'
                                        '.$badgeCnh.'
                                    </div>
                               </a>';
                }
            }
            mysqli_stmt_close($stmt);
            echo $dados;
            exit;
        }

    } catch (Exception $e) {
        // 🎯 CAPTURA O ERRO REAL: Altera o cabeçalho para avisar o front e cospe o texto do erro
        header('HTTP/1.1 200 OK'); // Força o Axios a ler a mensagem em vez de estourar o catch genérico
        echo '<div class="list-group-item list-group-item-danger" style="font-size:11px; font-family:monospace; white-space:pre-wrap; padding:12px; background:#fef2f2; color:#b91c1c; border:1px solid #fca5a5;">';
        echo '<b>[ERRO DE BANCO CMG]:</b> ' . $e->getMessage();
        echo '</div>';
        exit;
    }
}

?>