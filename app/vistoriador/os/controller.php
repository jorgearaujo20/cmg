<?php

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');

    /**
     * Provedor de Dados: lista-sinistro
     * Diretrizes: PHP 8.1, Prepared Statements, Abordagem DTO JSON, Badges Soft.
     */
if (isset($_GET['lista-sinistro'])) {

        $pesquisa = trim($_GET['pesquisa'] ?? '');

        // Query Base higienizada usando junções relacionais indexadas
        $sqlBase = "SELECT oso.id, oso.numero_os, oso.created, v.placa, v.modelo,s.situacao situacao_sinistro,
                        c.nome AS categoria, oso.situacao, p.nome AS patrimonio, v.id_pertence
                    FROM ordem_servico_sinistros oso
                    INNER JOIN sinistros s    ON s.id = oso.id_sinistro
                    INNER JOIN veiculos v     ON v.id = s.id_veiculo  
                    INNER JOIN categorias c   ON c.id = v.id_categoria
                    INNER JOIN pertences p    ON p.id = v.id_pertence";

        // Compilação Segura com Tratamento de Overload (LIMIT 30 padrão no estado inicial)
        if (empty($pesquisa)) {
            $sqlFinal = $sqlBase . " ORDER BY oso.id DESC LIMIT 10";
            $stmt = mysqli_prepare($conn, $sqlFinal);
        } else {
            $sqlFinal = $sqlBase . " WHERE (v.placa LIKE ? OR v.modelo LIKE ? OR c.nome LIKE ? OR oso.numero_os LIKE ?) ORDER BY oso.id DESC";
            $stmt = mysqli_prepare($conn, $sqlFinal);
            $paramLike = "%{$pesquisa}%";
            mysqli_stmt_bind_param($stmt, "ssss", $paramLike, $paramLike, $paramLike, $paramLike);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $htmlDesktop = '';
        $htmlMobile  = '';

        while ($row = mysqli_fetch_assoc($result)) {

            // 1. Processamento Analítico de Estados Visuais e Permissões
            if ((int)$row['situacao_sinistro'] === 0) {
                $situacaoBadge = '<span class="badge bg-soft-warning text-warning font-weight-bold" style="padding:5px 10px; border-radius:6px; font-size:11px;">AGUARDANDO</span>';
                $btnAction = '<button type="button" class="btn btn-light text-info btn-sm btn-visual-os-sinistro font-weight-bold" data-id="'.$row['id'].'" data-tipo="1" style="border-radius:6px; border:1px solid #e2e8f0; padding:5px 12px; font-size:12px;"><i class="fas fa-eye mr-1"></i> Visualizar</button>';
            } else {
                $situacaoBadge = '<span class="badge bg-soft-success text-success font-weight-bold" style="padding:5px 10px; border-radius:6px; font-size:11px;">ENCAMINHADO</span>';
                $btnAction = '<button type="button" class="btn btn-light text-info btn-sm btn-visual-os-sinistro font-weight-bold" data-id="'.$row['id'].'" data-tipo="1" style="border-radius:6px; border:1px solid #e2e8f0; padding:5px 12px; font-size:12px;"><i class="fas fa-eye mr-1"></i> Visualizar</button>';
            }

            // 2. Defesa Contra Injeção XSS
            $codigoOs        = 'OF-' . htmlspecialchars($row['numero_os'], ENT_QUOTES, 'UTF-8') . '/' . date('Y');
            $veiculoCompleto = htmlspecialchars($row['modelo'] . ' — ' . $row['placa'], ENT_QUOTES, 'UTF-8');
            $patrimonioText  = htmlspecialchars($row['patrimonio'], ENT_QUOTES, 'UTF-8');
            $dataRegistro    = !empty($row['created']) ? date('d/m/Y', strtotime($row['created'])) : 'N/A';

            // 3. Montagem do Buffer 01 (Tabela Desktop)
            $htmlDesktop .= '
            <tr class="align-middle">
                <td class="Text-Os-Number">' . $codigoOs . '</td>
                <td class="Text-Vehicle-Bold text-uppercase">' . $veiculoCompleto . '</td>
                <td class="text-muted font-weight-medium">' . $patrimonioText . '</td>
                <td class="text-center">' . $situacaoBadge . '</td>
                <td class="text-center text-secondary">' . $dataRegistro . '</td>
                <td class="text-center">' . $btnAction . '</td>
            </tr>';

            // 4. Montagem do Buffer 02 (Cards Fluídos Mobile)
            $htmlMobile .= '
            <div class="ui-vistoria-card shadow-sm">
                <div class="card-row-item">
                    <span class="label-meta">Código O.S</span>
                    <span class="value-meta Text-Os-Number">' . $codigoOs . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Ativo / Veículo</span>
                    <span class="value-meta Text-Vehicle-Bold text-uppercase">' . $veiculoCompleto . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Vínculo Patrimonial</span>
                    <span class="value-meta text-muted font-weight-medium">' . $patrimonioText . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Data Abertura</span>
                    <span class="value-meta text-secondary" style="font-size:12px;">' . $dataRegistro . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Status Vistoria</span>
                    <span class="value-meta">' . $situacaoBadge . '</span>
                </div>
                <div class="mt-3">
                    ' . str_replace('btn-sm', 'btn-block py-2', $btnAction) . '
                </div>
            </div>';
        }

        // UX de Fronteira: Tratamento de Empty State
        if (mysqli_num_rows($result) === 0) {
            $emptyHtml = '
            <div class="text-center text-muted py-5 w-100">
                <i class="fas fa-search-minus mb-2" style="font-size: 26px; color: #cbd5e1; display:block;"></i>
                Nenhuma Ordem de Serviço de sinistro localizada nesta base.
            </div>';
            $htmlDesktop = '<tr><td colspan="6" class="text-center py-5">' . $emptyHtml . '</td></tr>';
            $htmlMobile  = $emptyHtml;
        }

        mysqli_stmt_close($stmt);

        // 5. Retorno do Objeto DTO Formatado em JSON
        header('Content-Type: application/json');
        echo json_encode([
            'desktop' => $htmlDesktop,
            'mobile'  => $htmlMobile
        ]);
        exit;
    }

    //#############################################################################
    /**
     * Sub-módulo: Hydrator de Dados - Visualização Completa de O.S.
     * Diretrizes: Clean Architecture, Prepared Statements, Prevenção N+1 e Proteção XSS.
     */

    if (isset($_GET['visualizar-os'])) {

        $idSinistro = (int)($_GET['id'] ?? 0);

        // DTO estruturado padrão de resposta rápida
        $response = [
            'success'        => false,
            'numero_os'      => '---',
            'situacao_badge' => '',
            'dados_fluxo'    => '',
            'anexos_html'    => '',
            'message'        => ''
        ];

        if ($idSinistro > 0) {
            // Query unificada de alta performance trazendo todo o ecossistema relacionado à O.S.
            $sqlQuery = "SELECT s.id, s.anexo_doc, s.situacao, s.acidente, s.created AS data_sinistro, s.observacao AS obs_sinistro,
                                v.placa, v.modelo,oso.numero_os, oso.created, 
                                e.nome AS efetivo, pg.sigla,
                                km.id AS id_km
                        FROM ordem_servico_sinistros oso 
                        INNER JOIN sinistros s           ON s.id = oso.id_sinistro
                        INNER JOIN km_veiculos km        ON km.id = s.id_km_veiculo
                        INNER JOIN veiculos v           ON v.id = km.id_veiculo
                        INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                        INNER JOIN efetivos e           ON e.id = mm.id_efetivo
                        INNER JOIN posto_grads pg       ON pg.id = e.id_posto_grad
                        WHERE oso.id = ? 
                        LIMIT 1";

            if ($stmt = mysqli_prepare($conn, $sqlQuery)) {
                mysqli_stmt_bind_param($stmt, "i", $idSinistro);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);
            }

            if ($row) {
                $response['success']   = true;
                $response['numero_os'] = $row['numero_os'];

                // 1. Defesa XSS & Sanitização
                $veiculo   = htmlspecialchars($row['modelo'] . ' — ' . $row['placa'], ENT_QUOTES, 'UTF-8');
                $motorista = htmlspecialchars($row['sigla'] . ' ' . $row['efetivo'], ENT_QUOTES, 'UTF-8');
                $dataOs    = !empty($row['created']) ? date('d/m/Y H:i', strtotime($row['created'])) : date('d/m/Y H:i');
                $obs       = !empty($row['obs_sinistro']) ? htmlspecialchars($row['obs_sinistro'], ENT_QUOTES, 'UTF-8') : 'Nenhuma observação registrada.';

                // 2. Badge semântica de Situação
                $response['situacao_badge'] = ((int)$row['situacao'] === 0)
                    ? '<span class="badge bg-soft-warning text-warning font-weight-bold px-3 py-2 w-100 text-center" style="font-size:12px; border-radius:6px;">AGUARDANDO MANUTENÇÃO</span>'
                    : '<span class="badge bg-soft-success text-success font-weight-bold px-3 py-2 w-100 text-center" style="font-size:12px; border-radius:6px;">ENCAMINHADA PARA OFICINA</span>';

                // 3. Montagem dos Dados do Fluxo Operacional (Grid de Leitura Limpa)
                $response['dados_fluxo'] = '
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <span class="d-block text-muted font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase;">Veículo</span>
                        <span class="font-weight-bold text-dark text-uppercase">' . $veiculo . '</span>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <span class="d-block text-muted font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase;">Motorista</span>
                        <span class="font-weight-bold text-secondary">' . $motorista . '</span>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <span class="d-block text-muted font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase;">Data de Abertura</span>
                        <span class="text-dark font-weight-medium">' . $dataOs . '</span>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <span class="d-block text-muted font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase;">Classificação de Risco</span>
                        ' . (((int)$row['acidente'] === 1) ? '<span class="text-danger font-weight-bold"><i class="fas fa-exclamation-triangle"></i> Consta Acidente de Trânsito</span>' : '<span class="text-muted">Avaria operacional regular</span>') . '
                    </div>
                    <div class="col-12 mt-2">
                        <span class="d-block text-muted font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase;">Laudo Inicial / Observações</span>
                        <div class="p-3 bg-light rounded" style="border: 1px solid #e2e8f0; border-radius: 8px; line-height: 1.5; color: #334155;">' . $obs . '</div>
                    </div>
                </div>';

                // 4. Processamento dos Documentos Anexos (Geração de Cards de Mídia)
                $anexosHtml = '';
                if (!empty($row['anexo_doc'])) {
                    $arquivos = explode(',', $row['anexo_doc']);
                    $tiposDoc = ['CNH do Condutor', 'Boletim de Ocorrência', 'Ficha Clínica do Ativo'];
                    
                    foreach ($arquivos as $index => $nomeArquivo) {
                        $labelDoc = $tiposDoc[$index] ?? 'Documento Adicional';
                        $caminhoArquivo = "../../app/carga_veiculo/documentos/" . $row['id_km'] . "/" . trim($nomeArquivo);
                        
                        $anexosHtml .= '
                        <a href="' . $caminhoArquivo . '" target="_blank" class="Document-Card-Link shadow-sm">
                            <i class="fas fa-file-pdf"></i>
                            <div class="d-flex flex-column">
                                <span style="font-size:13px; color:#1e293b;">' . $labelDoc . '</span>
                                <small class="text-muted" style="font-size:10px; font-weight:500;">Clique para abrir <i class="fas fa-external-link-alt ml-1" style="font-size:9px;"></i></small>
                            </div>
                        </a>';
                    }
                } else {
                    // Empty state amigável de anexos
                    $anexosHtml = '
                    <div class="text-center text-muted py-4 col-12" style="grid-column: 1 / -1;">
                        <i class="fas fa-folder-open mb-2" style="font-size: 24px; color:#cbd5e1; display:block;"></i>
                        Nenhum documento legal ou anexo foi enviado para este sinistro.
                    </div>';
                }
                $response['anexos_html'] = $anexosHtml;
            } else {
                $response['message'] = 'Registro operacional de sinistro não localizado na base.';
            }
        } else {
            $response['message'] = 'Identificador numérico fornecido é inválido.';
        }

        // 5. Retorno no formato atômico DTO JSON
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

/**
 * Sub-módulo: Renderização Adaptativa em Linhas Expandidas (Collapse UI)
 * Diretrizes: Clean Architecture, Zero Modais, Otimização de Espaço de Tela.
 */

if (isset($_GET['lista-avaria'])) {

    $search = trim($_GET['pesquisa'] ?? '');

    // Query Base estruturada
    $sqlBase = "SELECT osa.id, osa.numero_os, osa.created, v.placa, v.modelo,
                       c.nome AS categoria, osa.situacao, p.nome AS patrimonio, v.id_pertence,
                       av.descricao AS descricao_avaria
                FROM ordem_servico_avarias osa
                INNER JOIN avaria_veiculos av ON av.id = osa.id_avaria
                INNER JOIN km_veiculos km     ON km.id = av.id_km_veiculo
                INNER JOIN veiculos v        ON v.id = km.id_veiculo  
                INNER JOIN categorias c      ON c.id = v.id_categoria
                INNER JOIN pertences p       ON p.id = v.id_pertence";

    if (empty($search)) {
        $sqlFinal = $sqlBase . " ORDER BY osa.id DESC LIMIT 30";
        $stmt = mysqli_prepare($conn, $sqlFinal);
    } else {
        $sqlFinal = $sqlBase . " WHERE (v.placa LIKE ? OR v.modelo LIKE ? OR c.nome LIKE ? OR osa.numero_os LIKE ?) ORDER BY osa.id DESC";
        $stmt = mysqli_prepare($conn, $sqlFinal);
        $paramLike = "%{$search}%";
        mysqli_stmt_bind_param($stmt, "ssss", $paramLike, $paramLike, $paramLike, $paramLike);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $htmlDesktop = '';
    $htmlMobile  = '';

    while ($row = mysqli_fetch_assoc($result)) {
        $idReg = (int)$row['id'];

        // Separação Semântica das Badges de Estado
        if ((int)$row['situacao'] === 0) {
            $statusBadge = '<span class="badge bg-soft-warning text-warning font-weight-bold" style="padding:5px 10px; border-radius:6px; font-size:11px;">AGUARDANDO</span>';
        } else {
            $statusBadge = '<span class="badge bg-soft-success text-success font-weight-bold" style="padding:5px 10px; border-radius:6px; font-size:11px;">ENCAMINHADO</span>';
        }

        // MUDANÇA AQUI: Transformação do botão em trigger nativo de Collapse do Bootstrap
        $btnAction = '<button type="button" 
                              class="btn btn-light text-info btn-sm font-weight-bold btn-toggle-collapse-avaria" 
                              data-toggle="collapse" 
                              data-target="#collapse-avaria-' . $idReg . '" 
                              aria-expanded="false" 
                              aria-controls="collapse-avaria-' . $idReg . '"
                              style="border-radius:6px; border:1px solid #e2e8f0; padding:5px 12px; font-size:12px; gap:4px;">
                        <i class="fas fa-eye mr-1"></i> <span class="txt-btn-collapse">Visualizar</span>
                      </button>';

        $codigoOs        = 'OF — ' . htmlspecialchars($row['numero_os'], ENT_QUOTES, 'UTF-8') . '/' . date('Y');
        $veiculoCompleto = htmlspecialchars($row['modelo'] . ' — ' . $row['placa'], ENT_QUOTES, 'UTF-8');
        $patrimonioText  = htmlspecialchars($row['patrimonio'], ENT_QUOTES, 'UTF-8');
        $dataReg         = !empty($row['created']) ? date('d/m/Y', strtotime($row['created'])) : 'N/A';
        $descricaoAvaria = !empty($row['descricao_avaria']) ? htmlspecialchars($row['descricao_avaria'], ENT_QUOTES, 'UTF-8') : 'Nenhuma descrição detalhada informada.';

        // --- VISÃO DESKTOP (Linhas Acopladas na Tabela) ---
        $htmlDesktop .= '
        <tr class="align-middle">
            <td class="Text-Os-Number">' . $codigoOs . '</td>
            <td class="Text-Vehicle-Bold text-uppercase">' . $veiculoCompleto . '</td>
            <td class="text-muted font-weight-medium">' . $patrimonioText . '</td>
            <td class="text-center">' . $statusBadge . '</td>
            <td class="text-center text-secondary">' . $dataReg . '</td>
            <td class="text-center">' . $btnAction . '</td>
        </tr>
        <tr class="bg-light shadow-inner">
            <td colspan="6" class="p-0 border-0">
                <div class="collapse collapse-body-wrapper" id="collapse-avaria-' . $idReg . '">
                    <div class="p-4" style="background-color: #f8fafc; border-left: 4px solid #6366f1; margin: 10px 20px; border-radius: 4px 8px 8px 4px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                        <span class="d-block text-muted font-weight-bold mb-2" style="font-size:10px; letter-spacing:0.5px; text-transform:uppercase;">
                            <i class="fas fa-align-left text-primary mr-1"></i> Relato Técnico da Avaria Física
                        </span>
                        <div class="text-dark font-weight-medium" style="font-size:13px; line-height:1.6; white-space: pre-wrap;">' . $descricaoAvaria . '</div>
                    </div>
                </div>
            </td>
        </tr>';

        // --- VISÃO MOBILE (Painel Interno Sanfona) ---
        $htmlMobile .= '
        <div class="ui-vistoria-card shadow-sm">
            <div class="card-row-item">
                <span class="label-meta">Código O.S</span>
                <span class="value-meta Text-Os-Number">' . $codigoOs . '</span>
            </div>
            <div class="card-row-item">
                <span class="label-meta">Ativo / Frota</span>
                <span class="value-meta Text-Vehicle-Bold text-uppercase">' . $veiculoCompleto . '</span>
            </div>
            <div class="card-row-item">
                <span class="label-meta">Vínculo</span>
                <span class="value-meta text-muted font-weight-medium">' . $patrimonioText . '</span>
            </div>
            <div class="card-row-item">
                <span class="label-meta">Status O.S</span>
                <span class="value-meta">' . $statusBadge . '</span>
            </div>
            <div class="mt-3">
                ' . $btnAction . '
            </div>
            <div class="collapse mt-3" id="collapse-avaria-' . $idReg . '">
                <div class="p-3 bg-light rounded" style="border: 1px solid #e2e8f0; background-color: #f8fafc;">
                    <span class="d-block text-muted font-weight-bold mb-1" style="font-size:9px; text-transform:uppercase;">Descrição da Avaria</span>
                    <div class="text-dark font-weight-medium" style="font-size:12px; line-height:1.5;">' . $descricaoAvaria . '</div>
                </div>
            </div>
        </div>';
    }

    if (mysqli_num_rows($result) === 0) {
        $emptyHtml = '<div class="text-center text-muted py-5 w-100"><i class="fas fa-search mb-2" style="font-size: 26px; color: #cbd5e1; display:block;"></i> Nenhuma O.S. de avarias localizada.</div>';
        $htmlDesktop = '<tr><td colspan="6" class="text-center py-5">' . $emptyHtml . '</td></tr>';
        $htmlMobile  = $emptyHtml;
    }

    mysqli_stmt_close($stmt);

    header('Content-Type: application/json');
    echo json_encode(['desktop' => $htmlDesktop, 'mobile' => $htmlMobile]);
    exit;
}

/**
 * Sub-módulo: Renderização Adaptativa - O.S de Revisões (Collapse UI)
 * Diretrizes: PHP 8.1, Prepared Statements, Separação de Camadas, Proteção XSS.
 */

if (isset($_GET['lista-revisao'])) {

    // Capture e higienize o parâmetro de busca antes da validação de fluxo
    $search = trim($_GET['pesquisa'] ?? '');

    // Query de Domínio robusta trazendo o KM e o tipo de revisão associado
    $sqlBase = "SELECT osr.id, osr.numero_os, osr.created, osr.tipo, v.placa, v.modelo,
                       c.nome AS categoria, osr.situacao, p.nome AS patrimonio, v.id_pertence,
                       km.km_chegada
                FROM ordem_servico_revisoes osr
                INNER JOIN lista_veiculo_revisoes lvr ON lvr.id = osr.id_lista_veiculo
                INNER JOIN km_veiculos km             ON km.id = lvr.id_km
                INNER JOIN veiculos v                ON v.id = km.id_veiculo  
                INNER JOIN categorias c              ON c.id = v.id_categoria
                INNER JOIN pertences p               ON p.id = v.id_pertence";

    // Compilação Segura da Instrução SQL
    if (empty($search)) {
        $sqlFinal = $sqlBase . " ORDER BY osr.id DESC LIMIT 30";
        $stmt = mysqli_prepare($conn, $sqlFinal);
    } else {
        $sqlFinal = $sqlBase . " WHERE (v.placa LIKE ? OR v.modelo LIKE ? OR c.nome LIKE ? OR osr.numero_os LIKE ?) ORDER BY osr.id DESC";
        $stmt = mysqli_prepare($conn, $sqlFinal);
        $paramLike = "%{$search}%";
        mysqli_stmt_bind_param($stmt, "ssss", $paramLike, $paramLike, $paramLike, $paramLike);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $htmlDesktop = '';
    $htmlMobile  = '';

    while ($row = mysqli_fetch_assoc($result)) {
        $idReg = (int)$row['id'];

        // 1. Definição Semântica das Badges de Situação
        if ((int)$row['situacao'] === 0) {
            $statusBadge = '<span class="badge bg-soft-danger text-danger font-weight-bold" style="padding:5px 10px; border-radius:6px; font-size:11px;">PENDENTE</span>';
            $btnAction = '<button type="button" class="btn btn-warning btn-sm btn-resolver-os-revisao font-weight-bold" data-id="'.$idReg.'" data-patrimonio="'.$row['id_pertence'].'" style="border-radius:6px; border:1px solid #fcd34d; padding:5px 12px; font-size:12px;"><i class="fas fa-wrench mr-1"></i> Resolver</button>';
        } else {
            $statusBadge = '<span class="badge bg-soft-success text-success font-weight-bold" style="padding:5px 10px; border-radius:6px; font-size:11px;">RESOLVIDO</span>';
            
            // Gatilho Collapse Nativo do Bootstrap para a visualização limpa
            $btnAction = '<button type="button" 
                                  class="btn btn-light text-info btn-sm font-weight-bold btn-toggle-collapse-revisao" 
                                  data-toggle="collapse" 
                                  data-target="#collapse-revisao-' . $idReg . '" 
                                  aria-expanded="false" 
                                  aria-controls="collapse-revisao-' . $idReg . '"
                                  style="border-radius:6px; border:1px solid #e2e8f0; padding:5px 12px; font-size:12px; gap:4px;">
                            <i class="fas fa-eye mr-1"></i> <span class="txt-btn-collapse">Visualizar</span>
                          </button>';
        }

        // 2. Higienização de Strings contra ataques XSS
        $codigoOs        = 'OF — ' . htmlspecialchars($row['numero_os'], ENT_QUOTES, 'UTF-8') . '/' . date('Y');
        $veiculoCompleto = htmlspecialchars($row['modelo'] . ' — ' . $row['placa'], ENT_QUOTES, 'UTF-8');
        $patrimonioText  = htmlspecialchars($row['patrimonio'], ENT_QUOTES, 'UTF-8');
        $kmChegada       = number_format((float)$row['km_chegada'], 0, ',', '.');
        $dataReg         = !empty($row['created']) ? date('d/m/Y', strtotime($row['created'])) : 'N/A';
        
        // Tratamento Descritivo do Tipo de Revisão Cadastrado
        $tipoRevisaoText = !empty($row['tipo']) ? htmlspecialchars($row['tipo'], ENT_QUOTES, 'UTF-8') : 'Geral Preventiva';

        // 3. VISÃO DESKTOP (Linhas Inteligentes Acopladas)
        $htmlDesktop .= '
        <tr class="align-middle">
            <td class="Text-Os-Number">' . $codigoOs . '</td>
            <td class="Text-Vehicle-Bold text-uppercase">' . $veiculoCompleto . '</td>
            <td class="text-muted font-weight-medium">' . $patrimonioText . '</td>
            <td class="text-center">' . $statusBadge . '</td>
            <td class="text-center text-secondary">' . $dataReg . '</td>
            <td class="text-center">' . $btnAction . '</td>
        </tr>
        <tr class="bg-light border-0">
            <td colspan="7" class="p-0 border-0">
                <div class="collapse" id="collapse-revisao-' . $idReg . '">
                    <div class="p-4" style="background-color: #f8fafc; border-left: 4px solid #10b981; margin: 10px 20px; border-radius: 4px 8px 8px 4px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <span class="d-block text-muted font-weight-bold mb-1" style="font-size:10px; letter-spacing:0.5px; text-transform:uppercase;">
                                    <i class="fas fa-history text-success mr-1"></i> Tipo de Plano de Revisão Aplicado
                                </span>
                                <span class="badge bg-soft-success text-success font-weight-bold px-3 py-2" style="font-size:12px; border-radius:6px;">' . $tipoRevisaoText . '</span>
                            </div>
                            <div class="col-12 col-md-6 mt-2 mt-md-0">
                                <span class="d-block text-muted font-weight-bold mb-1" style="font-size:10px; letter-spacing:0.5px; text-transform:uppercase;">
                                    <i class="fas fa-tachometer-alt text-muted mr-1"></i> Odômetro Registrado no Check-In
                                </span>
                                <div class="font-weight-bold text-dark" style="font-size:14px;">' . $kmChegada . ' KM Rodados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>';

        // 4. VISÃO MOBILE (Cards com Sanfona Embutida)
        $htmlMobile .= '
        <div class="ui-vistoria-card shadow-sm">
            <div class="card-row-item">
                <span class="label-meta">Código O.S</span>
                <span class="value-meta Text-Os-Number">' . $codigoOs . '</span>
            </div>
            <div class="card-row-item">
                <span class="label-meta">Ativo / Frota</span>
                <span class="value-meta Text-Vehicle-Bold text-uppercase">' . $veiculoCompleto . '</span>
            </div>
            <div class="card-row-item">
                <span class="label-meta">Vínculo</span>
                <span class="value-meta text-muted font-weight-medium">' . $patrimonioText . '</span>
            </div>
            <div class="card-row-item">
                <span class="label-meta">Status O.S</span>
                <span class="value-meta">' . $statusBadge . '</span>
            </div>
            <div class="mt-3">
                ' . $btnAction . '
            </div>
            <div class="collapse mt-3" id="collapse-revisao-' . $idReg . '">
                <div class="p-3 rounded" style="border: 1px solid #e2e8f0; background-color: #f8fafc;">
                    <span class="d-block text-muted font-weight-bold mb-1" style="font-size:9px; text-transform:uppercase;">Tipo de Procedimento</span>
                    <div class="text-success font-weight-bold mb-2" style="font-size:13px;"><i class="fas fa-check mr-1"></i> ' . $tipoRevisaoText . '</div>
                    <span class="d-block text-muted font-weight-bold mb-1" style="font-size:9px; text-transform:uppercase;">Métrica do Odômetro</span>
                    <div class="text-dark font-weight-medium" style="font-size:12px;">' . $kmChegada . ' KM Registrados</div>
                </div>
            </div>
        </div>';
    }

    // UX Fallback: Mensagem de estado vazio estruturada
    if (mysqli_num_rows($result) === 0) {
        $emptyHtml = '<div class="text-center text-muted py-5 w-100"><i class="fas fa-search-minus mb-2" style="font-size: 26px; color: #cbd5e1; display:block;"></i> Nenhuma O.S. de revisão localizada para este critério.</div>';
        $htmlDesktop = '<tr><td colspan="7" class="text-center py-5">' . $emptyHtml . '</td></tr>';
        $htmlMobile  = $emptyHtml;
    }

    mysqli_stmt_close($stmt);

    header('Content-Type: application/json');
    echo json_encode(['desktop' => $htmlDesktop, 'mobile' => $htmlMobile]);
    exit;
}

?>