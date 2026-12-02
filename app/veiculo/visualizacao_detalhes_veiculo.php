<?php
// =============================================================================
// Detalhes do veículo — consultas (infraestrutura) e HTML (apresentação)
// Usado por app/veiculo/controller.php (?visualizar-detalhes-veiculo).
// As classes btn-* e atributos data-* são ganchos do veiculo.js: não renomear.
// =============================================================================

/** Escapa texto para saída HTML. */
function esc($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Formata data/hora; retorna '—' quando vazio. */
function dataBr($valor, string $formato = 'd/m/Y H:i'): string
{
    if (empty($valor) || strpos((string) $valor, '0000-00-00') === 0) return '—';
    $ts = strtotime($valor);
    return $ts ? date($formato, $ts) : '—';
}

// ------------------------------------------------------------------------
// Consultas
// ------------------------------------------------------------------------

function getVehicleById($conn, $id)
{
    $stmt = mysqli_prepare($conn, "SELECT v.*, c.nome categoria, p.nome patrimonio, l.nome tipo_patrimonio
                                   FROM veiculos v
                                   INNER JOIN categorias c ON c.id = v.id_categoria
                                   INNER JOIN pertences p ON p.id = v.id_pertence
                                   INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                   WHERE v.id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getLocadoraById($conn, $id)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM locadoras WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getLocacaoEntradas($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT id, created, data, hora FROM locacao_entrada_veiculos
                                   WHERE id_veiculo = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getSubstitutoForLocacao($conn, $id_locacao)
{
    $stmt = mysqli_prepare($conn, "SELECT lvs.id, v.placa, v.modelo FROM locacao_veiculo_substitutos lvs
                                   INNER JOIN veiculos v ON v.id = lvs.id_veiculo
                                   WHERE lvs.id_locacao = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_locacao);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getLocacaoSaida($conn, $id_locacao_entrada)
{
    $stmt = mysqli_prepare($conn, "SELECT created, data, hora FROM locacao_saida_veiculos
                                   WHERE id_locacao_entrada = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_locacao_entrada);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getLocacaoPagamento($conn, $id_locacao_entrada)
{
    $stmt = mysqli_prepare($conn, "SELECT id FROM locacao_pagamentos WHERE id_locacao_entrada = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_locacao_entrada);
    mysqli_stmt_execute($stmt);
    return mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

function getLocadoraValores($conn, $id_locadora)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM locadora_valores WHERE id_locadora = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_locadora);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $valores = [];
    while ($row = mysqli_fetch_assoc($result)) {
        for ($i = $row['de']; $i <= $row['ate']; $i++) {
            $valores[$i] = $row['valor'];
        }
    }
    return $valores;
}

function getSinistroByVehicle($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM sinistros WHERE id_veiculo = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getAvariasByVehicle($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT a.descricao, a.created FROM km_veiculos km
                                   INNER JOIN avaria_veiculos a ON a.id_km_veiculo = km.id
                                   WHERE km.id_veiculo = ? ORDER BY km.id DESC");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

/**
 * Deslocamentos do veículo (mais recente primeiro), já com o nome do motorista
 * (subconsulta substitui uma consulta extra por linha).
 */
function getDeslocamentos($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT km.id id_km, km.km_saida, km.km_chegada, km.created, km.updated, km.id_deslocamento,
                                          (SELECT e.nome FROM missao_motoristas mm
                                             INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                            WHERE mm.id_km_veiculo = km.id LIMIT 1) AS motorista
                                   FROM km_veiculos km
                                   WHERE km.id_veiculo = ?
                                   ORDER BY km.id DESC");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

/** Descrição do deslocamento/missão conforme o tipo (regras inalteradas). */
function getMissaoData($conn, $id_km, $id_veiculo, $created, $id_deslocamento = null)
{
    if ($id_deslocamento === null) {
        $stmt = mysqli_prepare($conn, "SELECT id_deslocamento FROM km_veiculos WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id_km);
        mysqli_stmt_execute($stmt);
        $km = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$km) return ['deslocamento' => '', 'missao' => ''];
        $id_deslocamento = $km['id_deslocamento'];
    }

    $um = function ($sql, $types, ...$params) use ($conn) {
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    };

    switch ((int) $id_deslocamento) {
        case 1:
            $row = $um("SELECT d.nome diretoria FROM missao_motoristas mm
                        INNER JOIN efetivos e ON e.id = mm.id_efetivo
                        INNER JOIN diretorias d ON d.id = e.id_diretoria
                        WHERE mm.id_km_veiculo = ?", 'i', $id_km);
            return ['deslocamento' => 'SERVIÇO ORDINÁRIO', 'missao' => $row['diretoria'] ?? ''];
        case 2:
            $data = date('Y-m-d', strtotime($created));
            $row = $um("SELECT os.numero_ordem, os.created, c.nome cidade FROM missao_motoristas mm
                        INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                        INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                        INNER JOIN cidades c ON c.id = os.id_cidade
                        WHERE mm.id_km_veiculo = ? AND lmvo.id_veiculo = ? AND lmvo.data = ?", 'iis', $id_km, $id_veiculo, $data);
            if ($row) {
                return [
                    'deslocamento' => 'ORDEM SERVIÇO DT/' . $row['numero_ordem'] . '/' . date('Y', strtotime($row['created'])),
                    'missao'       => strtoupper($row['cidade'])
                ];
            }
            return ['deslocamento' => 'ORDEM SERVIÇO ' . date('d-m-Y', strtotime($created)), 'missao' => 'PASSAGEM CARGA'];
        case 3:
            return ['deslocamento' => 'OFICINA', 'missao' => 'MANUTENÇÃO'];
        case 4:
            $row = $um("SELECT observacao FROM observacao_veiculos WHERE id_km_veiculo = ?", 'i', $id_km);
            return ['deslocamento' => 'OUTROS', 'missao' => $row['observacao'] ?? ''];
        case 5:
            $row = $um("SELECT le.nome FROM emprestimo_veiculos ev
                        INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                        WHERE ev.id_km_veiculo = ?", 'i', $id_km);
            return ['deslocamento' => 'EMPRÉSTIMO', 'missao' => $row['nome'] ?? 'PASSAGEM CARGA'];
        case 6:
            return ['deslocamento' => 'LOCADORA', 'missao' => 'MANUTENÇÃO'];
        default:
            return ['deslocamento' => '', 'missao' => ''];
    }
}

// ------------------------------------------------------------------------
// Apresentação
// ------------------------------------------------------------------------

/** Campo da grade de detalhes. */
function campo(string $rotulo, string $valorHtml, bool $largo = false): string
{
    return '<div' . ($largo ? ' class="is-wide"' : '') . '><dt>' . $rotulo . '</dt><dd>' . ($valorHtml !== '' ? $valorHtml : '—') . '</dd></div>';
}

/** Painel esquerdo do modal de detalhes. */
function renderDetalheVeiculo($conn, array $v): string
{
    $id = (int) $v['id'];

    // Status cadastral e disponibilidade (mesma regra da lista)
    $deslocamentos = getDeslocamentos($conn, $id);
    $ultimo = $deslocamentos[0] ?? null;
    $disp = disponibilidadeVeiculo(
        (int) $v['id_status'],
        $ultimo ? (int) $ultimo['id_km'] : null,
        $ultimo['km_chegada'] ?? null,
        $ultimo['id_deslocamento'] ?? null
    );
    $pillStatus = (int) $v['id_status'] === 1
        ? '<span class="cmg-pill cmg-pill--realizada">Ativo</span>'
        : '<span class="cmg-pill cmg-pill--inativo">Inativo</span>';
    $pillDisp = (int) $v['id_status'] === 1
        ? '<span class="cmg-pill cmg-pill--' . $disp['classe'] . '">' . $disp['texto'] . ($disp['motivo'] ? ' · ' . esc($disp['motivo']) : '') . '</span>'
        : '';

    // Locadora
    $locadoraData = getLocadoraById($conn, $v['locadora']);
    $locadora = $locadoraData ? esc($locadoraData['nome'] . ' ' . $locadoraData['numero_contrato']) : '';

    $html = '
        <div class="cmg-section cmg-section--muted">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                <div class="cmg-vehicle">
                    <span class="cmg-plate" style="font-size:18px;">' . esc($v['placa']) . '</span>
                    <span class="cmg-vehicle__model" style="font-size:12px;">' . esc($v['modelo']) . '</span>
                </div>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">' . $pillStatus . $pillDisp . '</div>
            </div>
        </div>

        <div class="cmg-section">
            <h6 class="cmg-section__title"><i class="fas fa-id-card"></i> Dados do veículo</h6>
            <dl class="cmg-dl">
                ' . campo('Categoria', esc($v['categoria'])) . '
                ' . campo('Patrimônio', esc($v['patrimonio'])) . '
                ' . campo('Tipo de patrimônio', esc($v['tipo_patrimonio'])) . '
                ' . campo('Abastecimento', esc($v['abastecimento'])) . '
                ' . ($locadora !== '' ? campo('Locadora', $locadora, true) : '') . '
                ' . campo('Cor', esc($v['cor'])) . '
                ' . campo('Ano', esc($v['ano'])) . '
                ' . campo('Renavam', '<span class="tnum">' . esc($v['renavam']) . '</span>') . '
                ' . campo('Nº cartão', '<span class="tnum">' . esc($v['numero_cartao']) . '</span>') . '
            </dl>
        </div>

        <div class="cmg-section">
            <h6 class="cmg-section__title"><i class="fas fa-clipboard-check"></i> Situação e documentos</h6>
            <dl class="cmg-dl">
                ' . campo('Sinistro', getSinistroHtml($conn, $id)) . '
                ' . campo('CRLV', getCrlvHtml($v)) . '
                ' . campo('Problemas / avarias', getAvariaHtml($conn, $id), true) . '
            </dl>
        </div>';

    // Locação eventual
    if ((int) $v['id_tipo_patrimonio'] === 2) {
        $loc = getLocacaoInfo($conn, $id, $v['locadora']);
        $html .= '
        <div class="cmg-section">
            <div class="cmg-section__head">
                <h6 class="cmg-section__title"><i class="fas fa-file-contract"></i> Locação eventual</h6>
                <div style="display:flex; gap:12px; align-items:center;">
                    <a href="#" class="cmg-link cmg-link--muted procedimento-veiculo-substituto"><i class="fas fa-question-circle"></i> Substituir veículo?</a>
                    ' . $loc['abrir_locacao'] . '
                </div>
            </div>
            ' . ($loc['tipo_eventual'] !== '' ? $loc['tipo_eventual'] : '<p class="cmg-text-muted" style="margin:0;">Nenhuma locação registrada.</p>') . '
        </div>';
    }

    return $html;
}

/** Barra de ações do veículo (mesmos ganchos JS de antes). */
function renderAcoesVeiculo(array $v): string
{
    $id = (int) $v['id'];
    $ativo = (int) $v['id_status'] === 1;
    $btnStatus = $ativo
        ? '<a href="#" class="btn cmg-btn cmg-btn--ghost btn-ativar-inativar-veiculo" data-id="' . $id . '" data-status="INATIVAR"><i class="fas fa-eye-slash"></i> Inativar</a>'
        : '<a href="#" class="btn cmg-btn cmg-btn--outline-success btn-ativar-inativar-veiculo" data-id="' . $id . '" data-status="ATIVAR"><i class="fas fa-eye"></i> Ativar</a>';

    return '
        <a href="#" class="btn cmg-btn cmg-btn--primary btn-editar-veiculo" data-id="' . $id . '"><i class="fas fa-pencil-alt"></i> Editar</a>
        ' . $btnStatus . '
        <a href="#" class="btn cmg-btn cmg-btn--ghost btn-impressao-veiculo" data-id="' . $id . '"><i class="fas fa-print"></i> Imprimir</a>
        <a href="#" class="btn cmg-btn cmg-btn--outline-danger btn-delete-veiculo" data-id="' . $id . '" style="margin-left:auto;"><i class="fas fa-trash"></i> Excluir</a>';
}

/** Cartões de locação eventual (regras de dias/valor/pagamento inalteradas). */
function getLocacaoInfo($conn, $id_veiculo, $id_locadora)
{
    $btnAbrir = '<a href="#" class="btn cmg-btn cmg-btn--gold cmg-btn--sm btn-abrir-locacao" data-id="' . (int) $id_veiculo . '"><i class="fas fa-plus"></i> Abrir locação</a>';

    $entradas = getLocacaoEntradas($conn, $id_veiculo);
    if (empty($entradas)) {
        return ['abrir_locacao' => $btnAbrir, 'tipo_eventual' => ''];
    }

    $tipo_eventual = '';
    $abrir_locacao = '';

    foreach ($entradas as $entrada) {
        $id_locacao = (int) $entrada['id'];
        $data_in = ($entrada['data'] == '0000-00-00' || $entrada['hora'] == '00:00:00') ? $entrada['created'] : $entrada['data'] . ' ' . $entrada['hora'];

        $substituto = '';
        $sub = getSubstitutoForLocacao($conn, $id_locacao);
        if ($sub) {
            $substituto = campo('Substituto',
                '<span class="cmg-plate" style="font-size:12px;">' . esc($sub['placa']) . '</span> <span class="cmg-text-muted">' . esc($sub['modelo']) . '</span>
                 <a href="#" class="cmg-icon-btn is-delete btn-del-substituto-locacao" data-id="' . (int) $sub['id'] . '" title="Remover substituto"><i class="fas fa-trash"></i></a>', true);
        }

        $saida = getLocacaoSaida($conn, $id_locacao);

        if (!$saida) {
            // Locação aberta
            $tipo_eventual .= '
            <div class="cmg-rent">
                <div class="cmg-rent__head">
                    <span class="cmg-pill cmg-pill--aguardando">Locação aberta</span>
                    <div class="cmg-rent__tools">
                        <a href="#" class="cmg-icon-btn is-edit btn-editar-locacao-entrada" data-id="' . $id_locacao . '" data-data="' . esc($entrada['data']) . '" data-hora="' . esc($entrada['hora']) . '" title="Editar entrada"><i class="fas fa-pencil-alt"></i></a>
                        <a href="#" class="cmg-icon-btn is-add btn-add-locacao-substituto" data-id="' . $id_locacao . '" title="Adicionar substituto"><i class="fas fa-plus"></i></a>
                        <a href="#" class="cmg-icon-btn is-delete btn-del-locacao" data-id="' . $id_locacao . '" title="Excluir locação"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                <dl class="cmg-dl">
                    ' . campo('Entrada', '<span class="tnum">' . dataBr($data_in) . '</span>') . '
                    ' . campo('Saída', '<span class="cmg-text-muted">Aguardando</span>') . '
                    ' . $substituto . '
                </dl>
                <div class="cmg-rent__footer">
                    <span></span>
                    <a href="#" class="btn cmg-btn cmg-btn--danger cmg-btn--sm btn-devolucao-veiculo-locadora" data-id="' . $id_locacao . '" title="Devolução para a locadora"><i class="fas fa-undo"></i> Fechar locação</a>
                </div>
            </div>';
        } else {
            // Locação encerrada: dias e valor
            $abrir_locacao = $btnAbrir;

            $data_out = ($saida['data'] == '0000-00-00' || $saida['hora'] == '00:00:00') ? $saida['created'] : $saida['data'] . ' ' . $saida['hora'];

            $dias = ceil((strtotime($data_out) - strtotime($data_in)) / 86400);
            if ($dias < 1) $dias = 1;
            if ($dias > 30) $dias = 30;

            $valores = getLocadoraValores($conn, $id_locadora);
            $valor = isset($valores[$dias]) ? $valores[$dias] * $dias : 0;

            $pago = getLocacaoPagamento($conn, $id_locacao);
            $rodape = $pago
                ? '<span class="cmg-pill cmg-pill--realizada">Pagamento realizado</span>'
                : '<a href="#" class="btn cmg-btn cmg-btn--success cmg-btn--sm btn-locacao-pagamento" data-id="' . $id_locacao . '" data-id-veiculo="' . (int) $id_veiculo . '" title="Efetuar pagamento da locação"><i class="fas fa-check"></i> Confirmar pagamento</a>';

            $tipo_eventual .= '
            <div class="cmg-rent is-closed">
                <div class="cmg-rent__head">
                    <span class="cmg-pill cmg-pill--realizada">Locação encerrada</span>
                    <div class="cmg-rent__tools">
                        <a href="#" class="cmg-icon-btn is-edit btn-editar-locacao" data-id="' . $id_locacao . '" title="Editar datas"><i class="fas fa-pencil-alt"></i></a>
                        <a href="#" class="cmg-icon-btn is-print btn-print-locacao-individual" data-id="' . $id_locacao . '" title="Imprimir ficha"><i class="fas fa-print"></i></a>
                        <a href="#" class="cmg-icon-btn is-add btn-add-locacao-substituto" data-id="' . $id_locacao . '" title="Adicionar substituto"><i class="fas fa-plus"></i></a>
                        <a href="#" class="cmg-icon-btn is-delete btn-del-locacao" data-id="' . $id_locacao . '" title="Excluir locação"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                <dl class="cmg-dl">
                    ' . campo('Entrada', '<span class="tnum">' . dataBr($data_in) . '</span>') . '
                    ' . campo('Saída', '<span class="tnum">' . dataBr($data_out) . '</span>') . '
                    ' . campo('Quantidade de dias', '<span class="tnum">' . (int) $dias . '</span>') . '
                    ' . $substituto . '
                </dl>
                <div class="cmg-rent__footer">
                    <span class="cmg-rent__value">R$ ' . number_format($valor, 2, ',', '.') . '</span>
                    ' . $rodape . '
                </div>
            </div>';
        }
    }

    return ['abrir_locacao' => $abrir_locacao, 'tipo_eventual' => $tipo_eventual];
}

function getSinistroHtml($conn, $id_veiculo)
{
    if (!getSinistroByVehicle($conn, $id_veiculo)) {
        return '<span class="cmg-pill cmg-pill--neutro">Não possui</span>';
    }
    return '<a href="#" class="btn-modal-detalhe-sinistro cmg-pill cmg-pill--perigo" data-id="' . (int) $id_veiculo . '">Possui · Detalhe</a>';
}

function getAvariaHtml($conn, $id_veiculo)
{
    $avarias = getAvariasByVehicle($conn, $id_veiculo);
    if (empty($avarias)) {
        return '<span class="cmg-text-muted">Sem registro</span>';
    }
    $itens = '';
    foreach ($avarias as $a) {
        $itens .= '<li style="padding:6px 0; border-bottom:1px solid var(--line);">
                      <span class="cmg-field__sub tnum">' . dataBr($a['created'], 'd/m/Y') . '</span>
                      <span style="color: var(--cmg-red); font-weight:600;">' . esc($a['descricao']) . '</span>
                   </li>';
    }
    return '<a class="cmg-link" data-toggle="collapse" href="#collapseAvaria" role="button" aria-expanded="false" aria-controls="collapseAvaria">
                <i class="fas fa-exclamation-triangle"></i> ' . count($avarias) . ' registro(s) · ver detalhes
            </a>
            <div class="collapse" id="collapseAvaria">
                <ul class="list-unstyled" style="margin:8px 0 0;">' . $itens . '</ul>
            </div>';
}

function getCrlvHtml($row)
{
    if (empty($row['imagem'])) {
        return '<a href="#" class="cmg-link cmg-link--danger btn-imagem-crlv" data-id="' . (int) $row['id'] . '" data-img="edit"><i class="fas fa-paperclip"></i> Anexar</a>';
    }
    return '<a href="#" class="cmg-link btn-imagem-crlv" data-id="' . (int) $row['id'] . '" data-img="print" data-anexo="' . esc($row['imagem']) . '" data-placa="' . esc($row['placa']) . '"><i class="fas fa-file-alt"></i> Ver CRLV</a>
            <a href="#" class="cmg-icon-btn is-edit btn-edit-crlv" data-id="' . (int) $row['id'] . '" title="Substituir CRLV"><i class="fas fa-pencil-alt"></i></a>';
}

/** Histórico de deslocamentos em linha do tempo (5 mais recentes + "ver mais"). */
function getDeslocamentoHtml($conn, $id_veiculo)
{
    $deslocamentos = getDeslocamentos($conn, $id_veiculo);
    if (empty($deslocamentos)) {
        return '<div class="cmg-empty" style="text-align:center; padding:32px 0;">
                    <div class="cmg-empty__icon"><i class="fas fa-route"></i></div>
                    <div class="cmg-empty__title">Sem deslocamentos</div>
                    <div class="cmg-empty__text">Este veículo ainda não teve saídas registradas.</div>
                </div>';
    }

    $visiveis = 5;
    $itens = '';
    $extras = '';

    foreach ($deslocamentos as $i => $km) {
        $missao = getMissaoData($conn, $km['id_km'], $id_veiculo, $km['created'], $km['id_deslocamento']);
        $aberto = $km['km_chegada'] === null || $km['km_chegada'] === '';

        // Obs.: o botão de sinistro (btn-cad-sinistro) segue oculto, como no código original.
        $item = '
            <li class="' . ($aberto ? 'is-open' : '') . '">
                <div class="cmg-trip">
                    <div class="cmg-trip__head">
                        <div>
                            <span class="cmg-trip__title">' . esc($missao['deslocamento']) . '</span>
                            <span class="cmg-trip__sub">' . esc($missao['missao']) . '</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:4px;">
                            ' . ($aberto ? '<span class="cmg-pill cmg-pill--aguardando">Em aberto</span>' : '') . '
                            <a href="#" class="cmg-icon-btn is-edit btn-edit-missao-veiculo" data-id_km="' . (int) $km['id_km'] . '" title="Editar saída/chegada"><i class="fas fa-pencil-alt"></i></a>
                        </div>
                    </div>
                    <div class="cmg-trip__grid">
                        <span class="is-wide" style="grid-column:1/-1;">Motorista: <strong>' . esc($km['motorista'] ?: '—') . '</strong></span>
                        <span>Saída: <strong>' . dataBr($km['created']) . '</strong></span>
                        <span>KM saída: <strong>' . esc($km['km_saida']) . '</strong></span>
                        <span>Chegada: <strong>' . ($aberto ? 'Não entregue' : dataBr($km['updated'])) . '</strong></span>
                        <span>KM chegada: <strong>' . ($aberto ? 'Não entregue' : esc($km['km_chegada'])) . '</strong></span>
                    </div>
                </div>
            </li>';

        if ($i < $visiveis) {
            $itens .= $item;
        } else {
            $extras .= $item;
        }
    }

    $html = '<ul class="cmg-timeline">' . $itens . '</ul>';
    if ($extras !== '') {
        $qtd = count($deslocamentos) - $visiveis;
        $html .= '<div class="collapse" id="cmg-historico-mais"><ul class="cmg-timeline" style="margin-top:14px;">' . $extras . '</ul></div>
                  <a class="cmg-more" data-toggle="collapse" href="#cmg-historico-mais" role="button" aria-expanded="false" aria-controls="cmg-historico-mais">
                      <i class="fas fa-chevron-down"></i> Ver mais ' . $qtd . ' deslocamento(s)
                  </a>';
    }
    return $html;
}
