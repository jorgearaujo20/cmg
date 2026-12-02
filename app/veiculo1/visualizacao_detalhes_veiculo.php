<?php
// ========================
// Database access functions (Infrastructure)
// ========================

/**
 * Fetch vehicle data by ID.
 */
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
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Fetch locadora details by ID.
 */
function getLocadoraById($conn, $id)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM locadoras WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Fetch locacao entries for a vehicle.
 */
function getLocacaoEntradas($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT id, created, data, hora FROM locacao_entrada_veiculos
                                   WHERE id_veiculo = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $entradas = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $entradas[] = $row;
    }
    return $entradas;
}

/**
 * Fetch substitute vehicle for a locacao.
 */
function getSubstitutoForLocacao($conn, $id_locacao)
{
    $stmt = mysqli_prepare($conn, "SELECT lvs.id, v.placa, v.modelo FROM locacao_veiculo_substitutos lvs
                                   INNER JOIN veiculos v ON v.id = lvs.id_veiculo
                                   WHERE lvs.id_locacao = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_locacao);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Fetch saida (exit) for a locacao.
 */
function getLocacaoSaida($conn, $id_locacao_entrada)
{
    $stmt = mysqli_prepare($conn, "SELECT created, data, hora FROM locacao_saida_veiculos
                                   WHERE id_locacao_entrada = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_locacao_entrada);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Fetch payment for a locacao.
 */
function getLocacaoPagamento($conn, $id_locacao_entrada)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM locacao_pagamentos
                                   WHERE id_locacao_entrada = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_locacao_entrada);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

/**
 * Fetch locadora values for a locadora.
 */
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

/**
 * Fetch sinistro for a vehicle.
 */
function getSinistroByVehicle($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM sinistros WHERE id_veiculo = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Fetch avarias for a vehicle.
 */
function getAvariasByVehicle($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT a.descricao, a.created FROM km_veiculos km
                                   INNER JOIN avaria_veiculos a ON a.id_km_veiculo = km.id
                                   WHERE km.id_veiculo = ? ORDER BY km.id DESC");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $avarias = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $avarias[] = $row;
    }
    return $avarias;
}

/**
 * Fetch deslocamento (km) entries for a vehicle.
 */
function getDeslocamentos($conn, $id_veiculo)
{
    $stmt = mysqli_prepare($conn, "SELECT id id_km, km_saida, km_chegada, created, updated, id_deslocamento
                                   FROM km_veiculos 
                                   WHERE id_veiculo = ? 
                                   ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, 'i', $id_veiculo);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $deslocamentos = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $deslocamentos[] = $row;
    }
    return $deslocamentos;
}

/**
 * Fetch mission data for a km entry.
 */
function getMissaoData($conn, $id_km, $id_veiculo, $created)
{
    $stmt = mysqli_prepare($conn, "SELECT id_deslocamento, km.id FROM km_veiculos km WHERE km.id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_km);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $km = mysqli_fetch_assoc($result);
    if (!$km) return ['deslocamento' => '', 'missao' => ''];

    switch ($km['id_deslocamento']) {
        case 1:
            // Serviço ordinário
            $stmt2 = mysqli_prepare($conn, "SELECT d.nome diretoria FROM missao_motoristas mm
                                            INNER JOIN efetivos e ON e.id = mm.id_efetivo 
                                            INNER JOIN diretorias d ON d.id = e.id_diretoria
                                            WHERE mm.id_km_veiculo = ?");
            mysqli_stmt_bind_param($stmt2, 'i', $id_km);
            mysqli_stmt_execute($stmt2);
            $res2 = mysqli_stmt_get_result($stmt2);
            $row2 = mysqli_fetch_assoc($res2);
            return [
                'deslocamento' => 'SERVIÇO ORDINÁRIO',
                'missao' => $row2 ? $row2['diretoria'] : ''
            ];
        case 2:
            // Ordem de serviço
            $stmt2 = mysqli_prepare($conn, "SELECT os.id, os.numero_ordem, os.created, c.nome cidade FROM missao_motoristas mm
                                            INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                                            INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                            INNER JOIN cidades c ON c.id = os.id_cidade
                                            WHERE mm.id_km_veiculo = ? AND lmvo.id_veiculo = ? AND lmvo.data = ?");
            $data = date('Y-m-d', strtotime($created));
            mysqli_stmt_bind_param($stmt2, 'iis', $id_km, $id_veiculo, $data);
            mysqli_stmt_execute($stmt2);
            $res2 = mysqli_stmt_get_result($stmt2);
            $row2 = mysqli_fetch_assoc($res2);
            if ($row2) {
                $desloc = 'ORDEM SERVIÇO DT/' . $row2['numero_ordem'] . '/' . date('Y', strtotime($row2['created']));
                return [
                    'deslocamento' => $desloc,
                    'missao' => strtoupper($row2['cidade'])
                ];
            } else {
                return [
                    'deslocamento' => 'ORDEM SERVIÇO ' . date('d-m-Y', strtotime($created)),
                    'missao' => 'PASSAGEM CARGA'
                ];
            }
        case 3:
            return ['deslocamento' => 'OFICINA', 'missao' => 'MANUNTENÇÃO'];
        case 4:
            $stmt2 = mysqli_prepare($conn, "SELECT observacao FROM observacao_veiculos WHERE id_km_veiculo = ?");
            mysqli_stmt_bind_param($stmt2, 'i', $id_km);
            mysqli_stmt_execute($stmt2);
            $res2 = mysqli_stmt_get_result($stmt2);
            $row2 = mysqli_fetch_assoc($res2);
            return [
                'deslocamento' => 'OUTROS',
                'missao' => $row2 ? $row2['observacao'] : ''
            ];
        case 5:
            $stmt2 = mysqli_prepare($conn, "SELECT le.nome FROM emprestimo_veiculos ev
                                            INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                            WHERE ev.id_km_veiculo = ?");
            mysqli_stmt_bind_param($stmt2, 'i', $id_km);
            mysqli_stmt_execute($stmt2);
            $res2 = mysqli_stmt_get_result($stmt2);
            $row2 = mysqli_fetch_assoc($res2);
            return [
                'deslocamento' => 'EMPRESTIMO',
                'missao' => $row2 ? $row2['nome'] : 'PASSAGEM CARGA'
            ];
        case 6:
            return ['deslocamento' => 'LOCADORA', 'missao' => 'MANUNTENÇÃO'];
        default:
            return ['deslocamento' => '', 'missao' => ''];
    }
}

/**
 * Fetch motorista for a km entry.
 */
function getMotoristaByKm($conn, $id_km)
{
    $stmt = mysqli_prepare($conn, "SELECT e.nome efetivo FROM missao_motoristas mm
                                   INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                   WHERE mm.id_km_veiculo = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_km);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// ========================
// Business logic / HTML generation functions (Domain/Presentation)
// ========================

/**
 * Generate status button and text.
 */
function getStatusButton($status)
{
    if ($status == 1) {
        return [
            'btn' => '<a href="#" class="text-success btn-ativar-inativar-veiculo btn" data-id="%d" data-status="INATIVAR"><i class="fas fa-eye text-success"></i></a>',
            'status_text' => '<span class="text-success">ATIVO</span>'
        ];
    } else {
        return [
            'btn' => '<a href="#" class="text-danger btn-ativar-inativar-veiculo btn" data-id="%d" data-status="ATIVAR"><i class="fas fa-eye-slash text-danger"></i></a>',
            'status_text' => '<span class="text-danger">INATIVO</span>'
        ];
    }
}

/**
 * Generate locacao info HTML (the big $tipo_eventual part).
 */
function getLocacaoInfo($conn, $id_veiculo, $id_locadora)
{
    $entradas = getLocacaoEntradas($conn, $id_veiculo);
    if (empty($entradas)) {
        // No locacao entries: show "Abrir Locação" button
        $abrir_locacao = '<a href="#" class="btn-abrir-locacao text-success" data-id="' . $id_veiculo . '">Abrir Locação</a>';
        return [
            'abrir_locacao' => $abrir_locacao,
            'tipo_eventual' => '' // No entries
        ];
    }

    $tipo_eventual = '';
    $abrir_locacao = ''; // will be set later if needed

    foreach ($entradas as $entrada) {
        $id_locacao = $entrada['id'];
        $data_in = ($entrada['data'] == '0000-00-00' || $entrada['hora'] == '00:00:00') ? $entrada['created'] : $entrada['data'] . ' ' . $entrada['hora'];
        // Substitute vehicle info
        $substituto = '';
        $sub = getSubstitutoForLocacao($conn, $id_locacao);
        if ($sub) {
            $substituto = '<li><strong>Substituto:</strong><span class="text-primary">
                               <a data-toggle="collapse" href="#substituto_' . $id_locacao . '" role="button">Clique</a>
                           </span> <a href="#" class="text-danger btn-del-substituto-locacao btn" data-id="' . $sub['id'] . '"><i class="fas fas fa-trash"></i></a>
                           <div class="collapse" id="substituto_' . $id_locacao . '">
                              <span class="text-danger"> - ' . $sub['placa'] . ' ' . $sub['modelo'] . '</span>
                           </div>
                           </li>';
        }

        // Check if saida exists
        $saida = getLocacaoSaida($conn, $id_locacao);
        if (!$saida) {
            // No exit yet
            $tipo_eventual .= '<div class="card">
                                <a href="#" class="btn procedimento-veiculo-substituto text-info" style="margin-bottom:-20px">Substituir Veículo?</a>
                                <div class="card-body">
                                    <li><strong>Entrada:</strong> ' . date('d/m/Y H:i', strtotime($data_in)) . '</li>
                                    <li><strong>Saída:</strong> <span class="text-warning">AGUARDANDO</span></li>
                                    ' . $substituto . '
                                    <li>
                                    <div class="d-flex justify-content-between">
                                        <a href="#" class="text-warning btn-editar-locacao-entrada btn" data-id="' . $id_locacao . '" data-data="' . $entrada['data'] . '" data-hora="' . $entrada['hora'] . '"><i class="fas fas fa-pencil-alt"></i></a>
                                        <a href="#" class="text-danger btn-del-locacao btn" data-id="' . $id_locacao . '"><i class="fas fas fa-trash"></i></a>
                                        <a href="#" class="text-success btn-add-locacao-substituto btn" data-id="' . $id_locacao . '"><i class="fas fas fa-plus"></i></a>
                                    </div>
                                    </li>
                                </div>
                                <a href="#" class="btn btn-danger btn-sm btn-devolucao-veiculo-locadora text-white m-1" data-id="' . $id_locacao . '" data-toggle="tooltip" data-placement="top" title="Devolução para Locadora">Fechar Locação</a>
                            </div>';
        } else {
            // Exit exists -> calculate days and value
            $abrir_locacao = '<a href="#" class="btn btn-abrir-locacao text-success" data-id="' . $id_veiculo . '">Abrir Locação</a>';

            $data_out = ($saida['data'] == '0000-00-00' || $saida['hora'] == '00:00:00')
                ? $saida['created']
                : $saida['data'] . ' ' . $saida['hora'];

            $data1 = strtotime($data_in);
            $data2 = strtotime($data_out);
            $dias = ceil(($data2 - $data1) / 86400);
            if ($dias < 1) $dias = 1;
            if ($dias > 30) $dias = 30;

            // Get value from locadora_valores
            $valores = getLocadoraValores($conn, $id_locadora);
            $valor = isset($valores[$dias]) ? $valores[$dias] * $dias : 0;

            $pagamento_exists = getLocacaoPagamento($conn, $id_locacao);
            $situacao_pagamento = $pagamento_exists ? '<li><strong>Pagamento:</strong> <span class="text-success"> Realizado</span></li>' : '';
            $btn_pagamento = $pagamento_exists ? '' : '<a href="#" class="btn btn-success btn-sm btn-locacao-pagamento text-white m-1" data-id="'.$id_locacao.'" data-id-veiculo="'.$id_veiculo.'" data-toggle="tooltip" data-placement="top" title="Efetuar Pagamento Locação">Confirmar Pagamento</a>';

            $tipo_eventual .= '<div class="card">
                                <a href="#" class="btn procedimento-veiculo-substituto text-info" style="margin-bottom:-20px">Substituir Veículo?</a>
                                <div class="card-body">
                                    <li><strong>Entrada:</strong> ' . date('d/m/Y H:i', strtotime($data_in)) . '</li>
                                    <li><strong>Saída:</strong> ' . date('d/m/Y H:i', strtotime($data_out)) . '</li>
                                    <li><strong>Quantidade Dias:</strong> ' . $dias . '</li>
                                    <li><strong>Valor:</strong> ' . number_format($valor, 2, ',', '.') . '</li>
                                    ' . $substituto . '
                                    ' . $situacao_pagamento . '
                                    <li>
                                    <div class="d-flex justify-content-between">
                                        <a href="#" class="text-warning btn-editar-locacao btn" data-id="' . $id_locacao . '"><i class="fas fas fa-pencil-alt"></i></a>
                                        <a href="#" class="text-danger btn-del-locacao btn" data-id="' . $id_locacao . '"><i class="fas fas fa-trash"></i></a>
                                        <a href="#" class="text-info btn-print-locacao-individual btn" data-id="' . $id_locacao . '"><i class="fas fas fa-print"></i></a>
                                        <a href="#" class="text-success btn-add-locacao-substituto btn" data-id="' . $id_locacao . '"><i class="fas fas fa-plus"></i></a>
                                    </div>
                                    </li>
                                </div>
                                ' . $btn_pagamento . '
                            </div>';
        }
    }

    return [
        'abrir_locacao' => $abrir_locacao,
        'tipo_eventual' => $tipo_eventual
    ];
}

/**
 * Generate sinistro HTML.
 */
function getSinistroHtml($conn, $id_veiculo)
{
    $sinistro = getSinistroByVehicle($conn, $id_veiculo);
    if (!$sinistro) {
        return '<span class="text-warning">Não Possui</span>';
    } else {
        return '<a href="#" class="btn-modal-detalhe-sinistro text-info" data-id="' . $id_veiculo . '">Detalhe</a>';
    }
}

/**
 * Generate avaria HTML.
 */
function getAvariaHtml($conn, $id_veiculo)
{
    $avarias = getAvariasByVehicle($conn, $id_veiculo);
    if (empty($avarias)) {
        return 'SEM REGISTRO';
    }
    $html = '<a class="btn btn-primary btn-sm" data-toggle="collapse" href="#collapseAvaria" role="button"
                aria-expanded="false" aria-controls="collapseAvaria">
                Detalhes Avarias
            </a>
            <div class="collapse" id="collapseAvaria">
            <div class="card">
            <div class="card-body">
            <ul class="list-unstyled">';
    foreach ($avarias as $a) {
        $html .= '<li><span class="text-info">Data:</span> <span class="text-danger">' . date('d/m/Y', strtotime($a['created'])) . '</span></li>
                  <li><span class="text-info">Descrição:</span> <span class="text-danger">' . $a['descricao'] . '</span></li>';
    }
    $html .= '</ul></div></div></div>';
    return $html;
}

/**
 * Generate CRLV HTML.
 */
function getCrlvHtml($row)
{
    if (empty($row['imagem'])) {
        return '<a href="#" class="text-danger btn-imagem-crlv" data-id="' . $row['id'] . '" data-img="edit"> ANEXAR</a>';
    } else {
        return '<a href="#" class="text-info btn-imagem-crlv" data-id="' . $row['id'] . '" data-img="print" data-anexo="' . $row['imagem'] . '" data-placa="' . $row['placa'] . '">CRLV</a> 
                <a href="#" class="text-warning btn-edit-crlv" data-id="' . $row['id'] . '"><i class="fas fas fa-pencil-alt"></i></a>';
    }
}

/**
 * Generate deslocamento HTML.
 */
function getDeslocamentoHtml($conn, $id_veiculo)
{
    $deslocamentos = getDeslocamentos($conn, $id_veiculo);
    if (empty($deslocamentos)) {
        return '<div class="alert alert-warning text-center">Sem informações</div>';
    }

    $html = '<a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button"
                aria-expanded="false" aria-controls="collapseExample">
                Detalhe Deslocamento
            </a>';

    foreach ($deslocamentos as $km) {
        $id_km = $km['id_km'];
        $created = $km['created'];
        $updated = $km['updated'];
        $km_saida = $km['km_saida'];
        $km_chegada = $km['km_chegada'];

        $missaoData = getMissaoData($conn, $id_km, $id_veiculo, $created);
        $deslocamento = $missaoData['deslocamento'];
        $missao = $missaoData['missao'];

        $color = empty($km_chegada) ? 'warning' : 'success';
        $km_chegada_display = empty($km_chegada) ? 'Não Entregue' : $km_chegada;
        $data_chegada = empty($km_chegada) ? 'Não Entregue' : '<span>' . date('d/m/Y H:i', strtotime($updated)) . '</span>';

        $btn_editar = '<a href="#" class="text-warning btn-edit-missao-veiculo btn" data-id_km="' . $id_km . '"><i class="fas fas fa-pencil-alt"></i></a>';
        $btn_sinistro = empty($km_chegada) ? '' : '<a href="#" class="text-danger btn-cad-sinistro btn" data-id="' . $id_veiculo . '" data-id_km="' . $id_km . '"><i class="fas fa-car-crash"></i></a>';

        $motorista = getMotoristaByKm($conn, $id_km);
        $motorista_nome = $motorista ? $motorista['efetivo'] : '';

        $html .= '<div class="collapse" id="collapseExample" style="font-size:10px">
                  <div class="card">
                    <div class="card-body">
                      <p class="text-' . $color . ' text-left" style="margin:0">' . $deslocamento . '</p>
                        <ul class="list-unstyled">
                            <li><strong>Missão:</strong> ' . $missao . '</li>
                            <li><strong>Motorista:</strong> ' . $motorista_nome . '</li>
                            <li><strong>Data Saída:</strong> ' . date('d/m/Y H:i', strtotime($created)) . '</li>
                            <li><strong>Km Saída:</strong> ' . $km_saida . '</li>
                            <li><strong>Data Chegada:</strong> ' . $data_chegada . '</li>
                            <li><strong>Km Chegada:</strong> ' . $km_chegada_display . '</li>
                        </ul>  
                        <div class="d-flex flex-row-reverse">
                            ' . $btn_editar . '
                            
                        </div>
                    </div>
                   </div>
                </div>';
    }
    return $html;
}
// ========================

?>