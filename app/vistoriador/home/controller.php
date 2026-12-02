<?php
    session_start(); 
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php';
    include_once __DIR__.'/../../../lib/lib_upload_file.php'; 
    include_once __DIR__.'/../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');

    function permissionUserAll($conn,$id_user){            
        $sql = mysqli_query($conn,"SELECT e.id,a.id FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                   WHERE e.id = '$id_user' AND a.id_super_usuario = 1");
        if(mysqli_num_rows($sql) > 0){
            return true;
        }else{
            return false;
        }
    }


//Lista de devolução de pagamento dos veículos
    /* if(isset($_GET['lista-devolucao-veiculos'])){

        $pesquisa = $_GET['pesquisa'];

        $query = empty($pesquisa) ? 'ORDER BY km.id DESC' : 'AND (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%")';

        $sql = mysqli_query($conn,"SELECT v.id id_veiculo,v.placa,v.modelo,v.ano,v.id_tipo_patrimonio,
                                          km.id id_km,km.id_deslocamento,
                                          km.created data_saida 
                                   FROM km_veiculos km
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                   WHERE km_chegada IS NULL $query");
            $dados['lista'] = '';
        while($row = mysqli_fetch_assoc($sql)){ 
            
            if($row['id_tipo_patrimonio'] == 1){
                $ficha = false;
            }else{
                $ficha = true;
            }

            $id_os = '';

            switch ($row['id_deslocamento']) {
                case 1:
                    $deslocamento = 'SERVIÇO ORDINÁRIO';
                    $sql0 = mysqli_query($conn,"SELECT d.nome diretoria FROM missao_motoristas mm
                                                       INNER JOIN efetivos e ON e.id = mm.id_efetivo 
                                                       INNER JOIN diretorias d ON d.id = e.id_diretoria
                                                       INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                WHERE km.id = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $missao = $row0['diretoria'];
                    break;
                case 2:
                    $sql0 = mysqli_query($conn,"SELECT os.id,os.numero_ordem,os.created,c.nome cidade FROM missao_motoristas mm
                                                       INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                                                       INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                       INNER JOIN cidades c ON c.id = os.id_cidade
                                                WHERE mm.id_km_veiculo = '".$row['id_km']."' AND 
                                                lmvo.id_veiculo = '".$row['id_veiculo']."'");
                    if(mysqli_num_rows($sql0) <= 0){                        
                        $deslocamento = 'ORDEM SERVIÇO';
                        $missao = 'ORDEM SERVIÇO';
                    }else{
                        $row0 = mysqli_fetch_assoc($sql0);
                        $deslocamento = 'DT/'.$row0['numero_ordem'].'/'.date('Y',strtotime($row0['created']));
                        $missao = strtoupper($row0['cidade']);
                        $id_os = $row0['id'];
                    }                    
                    break;
                case 3:
                     $deslocamento = 'OFICINA';
                    $missao = 'MANUTENÇÃO';
                    break;
                case 4:
                    $sql0 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $deslocamento = 'OUTROS';
                    $missao = !empty($row0['observacao']) ? strtoupper($row0['observacao']) : 'SEM INFORMAÇÕES';
                    break;                
                 case 5:
                    $sql0 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                       INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                WHERE id_km_veiculo = '".$row['id_km']."'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $deslocamento = 'EMPRESTIMO';
                        $missao = 'EMPRESTIMO';
                    }else{
                        $row0 = mysqli_fetch_assoc($sql0);
                        $deslocamento = 'EMPRESTIMO';
                        $missao = $row0['nome'];
                    }                    
                    break;
                case 6:
                    $sql0 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                WHERE id_km_veiculo = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $deslocamento = 'LOCADORA';
                    $missao = 'MANUNTENÇÃO';
                    break;
            }

            $sql0 = mysqli_query($conn,"SELECT mm.id FROM checklist_motoristas cm
                                               INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                               INNER JOIN km_veiculos km ON km.id = id_km_veiculo
                                        WHERE km.id = '".$row['id_km']."'");
            $row0 = mysqli_fetch_assoc($sql0);
            $cheklist = mysqli_num_rows($sql0) <= 0 ? '<span class="text-warning">AGUARDANDO</span>' : '<span class="text-info"><a href="#" class="text-success btn-checklist" data-id="'.$row0['id'].'">EFETUADO</a></span>';

            $dados['lista'] .= '<tr>
                                    <td>'.$row['modelo'].' - '.$row['placa'].'</td>
                                    <td class="text-center">'.$cheklist.'</td> 
                                    <td class="d-none d-md-table-cell">'.$deslocamento.'</td>                                    
                                    <td class="d-none d-md-table-cell">'.$missao.'</td>
                                    <td class="text-center">'.date('d/m/Y H:i',strtotime($row['data_saida'])).'</td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-warning btn-devolucao-veiculo" data-id="'.$row['id_km'].'">
                                            Devolução
                                        </a>     
                                    </td>
                                </tr>';

        }

    } */ 

    if (isset($_GET['lista-devolucao-veiculos'])) {
        // 1. CAPTURA E SEGURANÇA DE PARÂMETROS
        $pesquisa = trim($_GET['pesquisa'] ?? '');        
        // Query Base utilizando LEFT JOINs estratégicos para carregar dados correlacionados em uma única viagem ao banco
        $sqlBase = "SELECT v.id AS id_veiculo, v.placa, v.modelo, v.ano, v.id_tipo_patrimonio,
                        km.id AS id_km, km.id_deslocamento, km.created AS data_saida,
                        -- Resolução N+1: Dados de Diretoria (Caso Deslocamento = 1)
                        dir.nome AS diretoria,
                        -- Resolução N+1: Dados de Ordem de Serviço (Caso Deslocamento = 2)
                        os.id AS os_id, os.numero_ordem AS os_numero, os.created AS os_data, cid.nome AS os_cidade,
                        -- Resolução N+1: Dados de Observação (Caso Deslocamento = 4 ou 6)
                        obs.observacao,
                        -- Resolução N+1: Dados de Empréstimo (Caso Deslocamento = 5)
                        le.nome AS local_emprestimo,
                        -- Resolução N+1: Verificação de Checklist existente
                        (SELECT cm.id FROM checklist_motoristas cm WHERE cm.id_missao_motorista = mm.id LIMIT 1) AS id_checklist
                    FROM km_veiculos km
                    INNER JOIN veiculos v ON v.id = km.id_veiculo
                    INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                    LEFT JOIN missao_motoristas mm ON km.id = mm.id_km_veiculo
                    LEFT JOIN efetivos e ON e.id = mm.id_efetivo
                    LEFT JOIN diretorias dir ON dir.id = e.id_diretoria
                    LEFT JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo AND lmvo.id_veiculo = v.id
                    LEFT JOIN ordem_servicos os ON os.id = lmvo.id_os
                    LEFT JOIN cidades cid ON cid.id = os.id_cidade
                    LEFT JOIN observacao_veiculos obs ON obs.id_km_veiculo = km.id
                    LEFT JOIN emprestimo_veiculos ev ON ev.id_km_veiculo = km.id
                    LEFT JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                    WHERE km.km_chegada IS NULL";
        // 2. FILTRAGEM DINÂMICA COM PREPARED STATEMENTS
        if (empty($pesquisa)) {
            $sqlFinal = $sqlBase . " ORDER BY km.id DESC";
            $stmt = mysqli_prepare($conn, $sqlFinal);
        } else {
            $sqlFinal = $sqlBase . " AND (v.placa LIKE ? OR v.modelo LIKE ?) ORDER BY km.id DESC";
            $stmt = mysqli_prepare($conn, $sqlFinal);
            $paramLike = "%{$pesquisa}%";
            mysqli_stmt_bind_param($stmt, "ss", $paramLike, $paramLike);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        // 3. REGRAS DE DOMÍNIO ISOLADAS (Domain Rules)
        $processarContextoMissao = function(array $row) : array {
            switch ((int)$row['id_deslocamento']) {
                case 1:
                    return ['deslocamento' => 'SERVIÇO ORDINÁRIO', 'missao' => $row['diretoria'] ?? 'DIRETORIA NÃO INFORMADA'];
                case 2:
                    if (empty($row['os_id'])) {
                        return ['deslocamento' => 'ORDEM SERVIÇO', 'missao' => 'ORDEM SERVIÇO'];
                    }
                    $anoOs = !empty($row['os_data']) ? date('Y', strtotime($row['os_data'])) : date('Y');
                    return [
                        'deslocamento' => "DT/{$row['os_numero']}/{$anoOs}",
                        'missao' => strtoupper($row['os_cidade'] ?? '')
                    ];
                case 3:
                    return ['deslocamento' => 'OFICINA', 'missao' => 'MANUTENÇÃO'];
                case 4:
                    return ['deslocamento' => 'OUTROS', 'missao' => !empty($row['observacao']) ? strtoupper($row['observacao']) : 'SEM INFORMAÇÕES'];
                case 5:
                    return ['deslocamento' => 'EMPRÉSTIMO', 'missao' => $row['local_emprestimo'] ?? 'EMPRÉSTIMO'];
                case 6:
                    return ['deslocamento' => 'LOCADORA', 'missao' => 'MANUTENÇÃO'];
                default:
                    return ['deslocamento' => 'N/A', 'missao' => 'N/A'];
            }
        };
        // Inicialização dos buffers de saída da arquitetura
        $htmlDesktop = '';
        $htmlMobile  = '';
        // 4. RENDERIZAÇÃO MATRICIAL DA VIEW (HÍBRIDA)
        while ($row = mysqli_fetch_assoc($result)) {            
            // Executa a regra de negócio do contexto de missão de forma pura
            $contexto = $processarContextoMissao($row);            
            // Tratamento visual do componente Checklist
            $checklistBadge = empty($row['id_checklist']) 
                ? '<span class="badge bg-soft-warning text-warning font-weight-bold" style="padding:5px 10px; border-radius:6px; font-size:11px;">AGUARDANDO</span>' 
                : '<a href="#" class="btn btn-success btn-checklist" data-id="'.htmlspecialchars($row['id_checklist'], ENT_QUOTES, 'UTF-8').'" style="padding:5px 10px; border-radius:6px; font-size:11px;">EFETUADO</a>';
            // Sanitização contra ataques XSS
            $veiculoCompleto = htmlspecialchars($row['modelo'] . ' — ' . $row['placa'], ENT_QUOTES, 'UTF-8');
            $deslocamentoText= htmlspecialchars($contexto['deslocamento'], ENT_QUOTES, 'UTF-8');
            $missaoText      = htmlspecialchars($contexto['missao'], ENT_QUOTES, 'UTF-8');
            $dataSaidaFormed = !empty($row['data_saida']) ? date('d/m/Y H:i', strtotime($row['data_saida'])) : 'N/A';
            // Buffer 1: Estrutura Otimizada para Computadores (Tabela Premium)
            $htmlDesktop .= '
            <tr class="align-middle">
                <td class="Text-Vehicle-Bold">' . $veiculoCompleto . '</td>
                <td class="text-center">' . $checklistBadge . '</td>
                <td>' . $deslocamentoText . '</td>
                <td class="text-muted">' . $missaoText . '</td>
                <td class="text-center text-secondary">' . $dataSaidaFormed . '</td>
                <td class="text-center">
                    <button type="button" class="btn btn-light text-warning btn-devolucao-veiculo font-weight-bold" data-id="' . $row['id_km'] . '" style="border-radius: 8px; border: 1px solid #e2e8f0; padding: 6px 12px; font-size:12px;">
                        <i class="fas fa-undo-alt mr-1"></i> Receber
                    </button>
                </td>
            </tr>';
            // Buffer 2: Estrutura Baseada em Cards Premium para Smartphones (Mobile UX)
            $htmlMobile .= '
            <div class="ui-devolucao-card shadow-sm">
                <div class="card-row-item">
                    <span class="value-meta Text-Vehicle-Bold">' . $veiculoCompleto . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Estado Checklist</span>
                    <span class="value-meta">' . $checklistBadge . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Deslocamento</span>
                    <span class="value-meta text-muted">' . $deslocamentoText . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Destino / Missão</span>
                    <span class="value-meta">' . $missaoText . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Data de Saída</span>
                    <span class="value-meta text-secondary" style="font-size:12px;">' . $dataSaidaFormed . '</span>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn btn-warning btn-block btn-devolucao-veiculo py-2 font-weight-bold" data-id="' . $row['id_km'] . '" style="border-radius:8px; font-size:13px; box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);">
                        <i class="fas fa-box-open mr-1"></i> Confirmar Devolução
                    </button>
                </div>
            </div>';
        }

        // Tratamento de Empty State (Se não houver registros de saída no momento)
        if (mysqli_num_rows($result) === 0) {
            $emptyHtml = '<div class="text-center text-muted py-5 w-100"><i class="fas fa-truck-loading mb-2" style="font-size: 28px; color: #cbd5e1; display:block;"></i> Nenhum veículo ativo em trânsito no momento.</div>';
            $htmlDesktop = '<tr><td colspan="6" class="text-center text-muted py-5">' . $emptyHtml . '</td></tr>';
            $htmlMobile  = $emptyHtml;
        }

        mysqli_stmt_close($stmt);
        // 5. RESPOSTA NO FORMATO ARQUITETURAL DTO (JSON)
        header('Content-Type: application/json');
        echo json_encode([
            'desktop' => $htmlDesktop,
            'mobile'  => $htmlMobile
        ]);
        exit;
    }

    //Visualizar detalhes do veículo
/* if(isset($_GET['visualizar-detalhes'])){
    // 1. Segurança: Proteção contra SQL Injection
    $id_missao_motorista = mysqli_real_escape_string($conn, trim($_GET['id']));
    // Query Principal
    $sql = mysqli_query($conn,"SELECT v.placa, v.modelo, d.nome AS deslocamento, km.id AS id_km_veiculo, 
                                      v.abastecimento, km.km_chegada, km.km_saida, km.created, km.updated, v.id AS id_veiculo
                               FROM missao_motoristas mm
                               INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                               INNER JOIN veiculos v ON v.id = km.id_veiculo
                               INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                               WHERE mm.id = '$id_missao_motorista'");
                               
    $row = mysqli_fetch_assoc($sql);
    // Variável crucial mantida
    $dados['id_km_veiculo'] = $row['id_km_veiculo'];
    // 2. Missão
    $sql1 = mysqli_query($conn,"SELECT m.nome AS missao FROM missao_veiculos mv
                                INNER JOIN missoes m ON m.id = mv.id_missao
                                WHERE mv.id_km_veiculo = '".$row['id_km_veiculo']."'");
    
    $missaoInfo = (mysqli_num_rows($sql1) > 0) ? mysqli_fetch_assoc($sql1)['missao'] : 'Sem missão vinculada';
    // 3. Giroflex
    $sql0 = mysqli_query($conn,"SELECT g.numeracao FROM giroflex_pagamentos gp
                                INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                                WHERE gp.id_km_veiculo = '".$row['id_km_veiculo']."'");
                                
    $giroflex = (mysqli_num_rows($sql0) > 0) ? mysqli_fetch_assoc($sql0)['numeracao'] : 'SEM GIROFLEX';
    // Tratamento de Datas
    $descarga = empty($row['updated']) ? '<span class="badge badge-warning">Aguardando</span>' : date('d/m/Y H:i',strtotime($row['updated']));    $cargaData = date('d/m/Y H:i',strtotime($row['created']));

    // =========================================================================
    // CONSTRUÇÃO DO VISUAL 1 (Info Geral + Checklist) - Agora usando Grid CSS
    // =========================================================================
    $dados['visual_1'] = '
    <div class="section-card">
        <div class="section-title"><i class="fas fa-info-circle"></i> Informações da Movimentação</div>
        <div class="info-grid">
            <div class="info-box"><span class="info-label">Placa</span><span class="info-value">'.$row['placa'].'</span></div>
            <div class="info-box"><span class="info-label">Modelo</span><span class="info-value">'.$row['modelo'].'</span></div>
            <div class="info-box"><span class="info-label">Abastecimento</span><span class="info-value">'.$row['abastecimento'].'</span></div>
            <div class="info-box"><span class="info-label">Giroflex</span><span class="info-value">'.$giroflex.'</span></div>
            <div class="info-box"><span class="info-label">Deslocamento</span><span class="info-value">'.$row['deslocamento'].'</span></div>
            <div class="info-box"><span class="info-label">Missão</span><span class="info-value text-primary">'.$missaoInfo.'</span></div>
            <div class="info-box"><span class="info-label">Data Carga</span><span class="info-value">'.$cargaData.'</span></div>
            <div class="info-box"><span class="info-label">Data Descarga</span><span class="info-value">'.$descarga.'</span></div>
            <div class="info-box"><span class="info-label">KM Saída</span><span class="info-value text-success">'.$row['km_saida'].'</span></div>
            <div class="info-box"><span class="info-label">KM Chegada</span><span class="info-value text-danger">'.($row['km_chegada'] ?: '--').'</span></div>
        </div>
    </div>';
    // Checklist e Fotos
    $sql_checklist = mysqli_query($conn,"SELECT lista_item, foto_veiculo, observacao FROM checklist_motoristas
                                         WHERE id_missao_motorista = '$id_missao_motorista'");
                                         
    if(mysqli_num_rows($sql_checklist) > 0){
        $row_check = mysqli_fetch_assoc($sql_checklist);
        $lista_item = explode(",", $row_check['lista_item']);
        
        $dados['visual_1'] .= '<div class="section-card"><div class="section-title"><i class="fas fa-list-check"></i> Itens do Checklist</div><div class="d-flex flex-wrap gap-2" style="gap: 8px;">';
        foreach ($lista_item as $value) {
            $dados['visual_1'] .= '<span class="badge badge-light border"><i class="fas fa-check text-success"></i> '.trim($value).'</span>';
        }
        $dados['visual_1'] .= '</div></div>';
        // Prepara Array de fotos para o JS
        $dados['fotos'] = explode(',', $row_check['foto_veiculo']);        
        // Inicia o Visual 2 com a Observação
        $dados['visual_2'] = '<div class="section-card"><div class="section-title"><i class="fas fa-comment-dots"></i> Observação do Checklist</div>
                              <p class="mb-0 text-muted">'.nl2br($row_check['observacao']).'</p></div>';
    } else {
        $dados['visual_2'] = ''; // Inicia vazio se não houver checklist
    } 
    // =========================================================================
    // CONSTRUÇÃO DO VISUAL 2 (Passagem de Cargas e Sinistros)
    // =========================================================================
    
    // Passagem de Cargas - Chefe
    $dados['visual_2'] .= '<div class="section-card"><div class="section-title"><i class="fas fa-exchange-alt"></i> Controle de Passagem de Carga</div>';
    
    $sql_passagem1 = mysqli_query($conn,"SELECT e.nome AS efetivo, pg.sigla FROM passagem_cargas pc
                                         INNER JOIN km_veiculos km ON km.id = pc.id_km
                                         INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                         WHERE km.id = '".$row['id_km_veiculo']."' AND km.id_veiculo = '".$row['id_veiculo']."'"); 
    
    if(mysqli_num_rows($sql_passagem1) <= 0){
        $dados['visual_2'] .= '<div class="mb-2"><i class="fas fa-arrow-right text-muted"></i> Passada pelo Chefe de Operações</div>';
    }else{
        $row_p1 = mysqli_fetch_assoc($sql_passagem1);
        $dados['visual_2'] .= '<div class="mb-2"><i class="fas fa-arrow-right text-success"></i> Passada por: <strong>'.$row_p1['sigla'].' '.$row_p1['efetivo'].'</strong></div>';
    }

    // Passagem de Cargas - Transferência
    $sql_passagem2 = mysqli_query($conn,"SELECT e.nome, pg.sigla, pc.created, pc.updated, pc.status 
                                         FROM passagem_cargas pc
                                         INNER JOIN efetivos e ON e.id = pc.id_efetivo_recebendo
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                         WHERE pc.id_km = '".$row['id_km_veiculo']."'");
                                         
    if(mysqli_num_rows($sql_passagem2) <= 0){
        if(empty($row['km_chegada'])){
            $dados['visual_2'] .= '<div class="mt-3 p-3 bg-light rounded text-center border">
                                    <p class="text-muted mb-2" style="font-size:11px">A Passagem de veículo só será realizada quando o outro motorista aceitar. Se rejeitada, a carga permanece contigo.</p>
                                    <button class="btn btn-sm btn-outline-success btn-passar-carga" data-id="'.$id_missao_motorista.'"><i class="fas fa-car"></i> Iniciar Passagem de Veículo</button>
                                   </div>';
        }
    }else{
        $row_p2 = mysqli_fetch_assoc($sql_passagem2);
        $transferida = empty($row_p2['updated']) ? '<span class="badge badge-warning">Aguardando Aceite</span>' : date('d/m/Y',strtotime($row_p2['updated'])); 
        $dados['visual_2'] .= '<div class="p-3 bg-light rounded border mt-2">
                                  <strong>Destino da Carga:</strong> '.$row_p2['sigla'].' '.$row_p2['nome'].'<br>
                                  <strong>Data Solicitação:</strong> '.date('d/m/Y',strtotime($row_p2['created'])).'<br>
                                  <strong>Status:</strong> '.$transferida.'
                               </div>';
    }                    
    $dados['visual_2'] .= '</div>'; // Fecha section-card de passagem

    // Sinistros / Acidentes
    $sql_sinistro = mysqli_query($conn,"SELECT anexo_doc, observacao, created FROM sinistros
                                        WHERE id_km_veiculo = '".$row['id_km_veiculo']."'");
                                        
    $dados['visual_2'] .= '<div class="section-card"><div class="section-title text-danger"><i class="fas fa-car-burst"></i> Registro de Sinistro / Acidente</div>';
    
    if(mysqli_num_rows($sql_sinistro) <= 0){
        $dados['visual_2'] .= '<span class="badge badge-success px-3 py-2"><i class="fas fa-shield-alt"></i> Nenhuma ocorrência registrada</span>';
    }else{
        $row_sinistro = mysqli_fetch_assoc($sql_sinistro);
        $documentos = explode(',', $row_sinistro['anexo_doc']);
        
        $dados['visual_2'] .= '<strong>Data do Ocorrido:</strong> '.date('d/m/Y H:i',strtotime($row_sinistro['created'])).'<br>';
        $dados['visual_2'] .= '<div class="mt-2 text-danger bg-white p-2 border rounded">'.nl2br($row_sinistro['observacao']).'</div>';
        
        $dados['visual_2'] .= '<div class="mt-3"><strong>Documentos Anexados:</strong><br>';
        foreach ($documentos as $documento) {
            if(trim($documento) != ''){
                $name_file = explode('-', $documento);
                $dados['visual_2'] .= '<a href="#" class="btn btn-xs btn-outline-danger mt-1 link-show-anexos" data-arquivo="'.$documento.'" data-id_km="'.$row['id_km_veiculo'].'"><i class="fas fa-paperclip"></i> '.strtoupper($name_file[0]).'</a> ';
            }
        }
        $dados['visual_2'] .= '</div>';
    }
    $dados['visual_2'] .= '</div>'; // Fecha section-card sinistro
    // =========================================================================
    // VARIÁVEIS EXTRAS (Avarias)
    // =========================================================================
    $sql_avaria = mysqli_query($conn,"SELECT descricao FROM avaria_veiculos WHERE id_km_veiculo = '".$row['id_km_veiculo']."'");
    if(mysqli_num_rows($sql_avaria) > 0){
        $dados['detalhes_problema'] = mysqli_fetch_assoc($sql_avaria)['descricao'];
    }else{
        $dados['detalhes_problema'] = 'NENHUMA AVARIA OU PROBLEMA RELATADO PELO MOTORISTA';
    }  
    
    // Parecer do Vistoriador
    $sql_vistoria = mysqli_query($conn,"SELECT rav.descricao, rav.imagem,e.nome, pg.sigla 
                                        FROM relato_avaria_vistoriadores rav
                                        INNER JOIN efetivos e ON e.id = rav.id_efetivo
                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                                        WHERE rav.id_km = '".$row['id_km_veiculo']."'");
    if(mysqli_num_rows($sql_vistoria) > 0){
        $row_vist = mysqli_fetch_assoc($sql_vistoria);
        $dados['avaria_vistoriador'] = $row_vist['descricao'];
        $dados['vistoriador'] = 'Parecer emitido por: <strong>'.$row_vist['sigla'].' '.$row_vist['nome'].'</strong>';
        $dados['foto_vistoriador'] = $row_vist['imagem'];       
    }else{
        $dados['avaria_vistoriador'] = '';
        $dados['vistoriador'] = ''; // Pode deixar vazio se o JS tratar, ou colocar "Aguardando Vistoria"
    }

} */
// Certifique-se de que a conexão $conn está disponível no escopo

if (isset($_GET['visualizar-detalhes'])) {    
    // ====================================================================================
    // 1. INFRASTRUCTURE LAYER (Acesso a Dados / Repositórios)
    // ====================================================================================    
    function obterDadosMovimentacao($conn, $idMissaoMotorista) {
        $idSeguro = mysqli_real_escape_string($conn, trim($idMissaoMotorista));
        $query = "SELECT v.placa, v.modelo, d.nome AS deslocamento, km.id AS id_km_veiculo, 
                         v.abastecimento, km.km_chegada, km.km_saida, km.created, km.updated, v.id AS id_veiculo
                  FROM missao_motoristas mm
                  INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                  INNER JOIN veiculos v ON v.id = km.id_veiculo
                  INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                  WHERE mm.id = '$idSeguro'";
                  
        $resultado = mysqli_query($conn, $query);
        return $resultado ? mysqli_fetch_assoc($resultado) : null;
    }

    function obterMissaoVinculada($conn, $idKmVeiculo) {
        $query = "SELECT m.nome AS missao FROM missao_veiculos mv
                  INNER JOIN missoes m ON m.id = mv.id_missao
                  WHERE mv.id_km_veiculo = '$idKmVeiculo'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado)['missao'] : 'Sem missão vinculada';
    }

    function obterGiroflex($conn, $idKmVeiculo) {
        $query = "SELECT g.numeracao FROM giroflex_pagamentos gp
                  INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                  WHERE gp.id_km_veiculo = '$idKmVeiculo'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado)['numeracao'] : 'SEM GIROFLEX';
    }

    function obterChecklist($conn, $idMissaoMotorista) {
        $query = "SELECT lista_item, foto_veiculo, observacao FROM checklist_motoristas
                  WHERE id_missao_motorista = '$idMissaoMotorista'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado) : null;
    }

    function obterPassagemChefe($conn, $idKmVeiculo, $idVeiculo) {
        $query = "SELECT e.nome AS efetivo, pg.sigla FROM passagem_cargas pc
                  INNER JOIN km_veiculos km ON km.id = pc.id_km
                  INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                  INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                  WHERE km.id = '$idKmVeiculo' AND km.id_veiculo = '$idVeiculo'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado) : null;
    }

    function obterPassagemTransferencia($conn, $idKmVeiculo) {
        $query = "SELECT e.nome, pg.sigla, pc.created, pc.updated, pc.status 
                  FROM passagem_cargas pc
                  INNER JOIN efetivos e ON e.id = pc.id_efetivo_recebendo
                  INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                  WHERE pc.id_km = '$idKmVeiculo'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado) : null;
    }

    function obterSinistros($conn, $idKmVeiculo) {
        $query = "SELECT anexo_doc, observacao, created FROM sinistros
                  WHERE id_km_veiculo = '$idKmVeiculo'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado) : null;
    }

    function obterAvariaMotorista($conn, $idKmVeiculo) {
        $query = "SELECT descricao,foto FROM avaria_veiculos WHERE id_km_veiculo = '$idKmVeiculo'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado) : null;
    }

    function obterParecerVistoriador($conn, $idKmVeiculo) {
        $query = "SELECT rav.descricao, rav.imagem, e.nome, pg.sigla 
                  FROM relato_avaria_vistoriadores rav
                  INNER JOIN efetivos e ON e.id = rav.id_efetivo
                  INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                  WHERE rav.id_km = '$idKmVeiculo'";
        $resultado = mysqli_query($conn, $query);
        return (mysqli_num_rows($resultado) > 0) ? mysqli_fetch_assoc($resultado) : null;
    }

    // ====================================================================================
    // 2. PRESENTATION LAYER (Construtores de Visual / UI)
    // ====================================================================================

    function construirVisualInformacoesGerais($movimentacao, $missao, $giroflex) {
        $descarga = empty($movimentacao['updated']) ? '<span class="badge badge-warning">Aguardando</span>' : date('d/m/Y H:i', strtotime($movimentacao['updated']));
        $cargaData = date('d/m/Y H:i', strtotime($movimentacao['created']));
        $kmChegada = $movimentacao['km_chegada'] ?: '--';

        return '
        <div class="section-card">
            <div class="section-title"><i class="fas fa-info-circle"></i> Informações da Movimentação</div>
            <div class="info-grid">
                <div class="info-box"><span class="info-label">Placa: </span><strong><span class="info-value text-info">'.$movimentacao['placa'].'</span></strong></div>
                <div class="info-box"><span class="info-label">Modelo: </span><strong><span class="info-value text-info">'.$movimentacao['modelo'].'</span></strong></div>
                <div class="info-box"><span class="info-label">Abastecimento: </span><strong><span class="info-value text-info">'.$movimentacao['abastecimento'].'</span></strong></div>
                <div class="info-box"><span class="info-label">Giroflex: </span><strong><span class="info-value text-info">'.$giroflex.'</span></strong></div>
                <div class="info-box"><span class="info-label">Deslocamento: </span><strong><span class="info-value text-info">'.$movimentacao['deslocamento'].'</span></strong></div>
                <div class="info-box"><span class="info-label">Missão: </span><span class="info-value text-primary">'.$missao.'</span></div>
                <div class="info-box"><span class="info-label">Data Carga: </span><span class="info-value text-success">'.$cargaData.'</span></div>
                <div class="info-box"><span class="info-label">Data Descarga: </span><span class="info-value text-danger">'.$descarga.'</span></div>
                <div class="info-box"><span class="info-label">KM Saída: </span><span class="info-value text-success">'.$movimentacao['km_saida'].'</span></div>
                <div class="info-box"><span class="info-label">KM Chegada: </span><span class="info-value text-danger">'.$kmChegada.'</span></div>
            </div>
        </div>';
    }

    function construirVisualChecklist($checklist) {
        if (!$checklist) return '';

        $listaItens = explode(",", $checklist['lista_item']);
        $html = '<div class="section-card"><div class="section-title"><i class="fas fa-list-check"></i> Itens do Checklist</div><div class="d-flex flex-wrap gap-2" style="gap: 8px;">';
        
        foreach ($listaItens as $item) {
            $html .= '<span class="badge badge-light border"><i class="fas fa-check text-success"></i> '.trim($item).'</span>';
        }
        $html .= '</div></div>';
        
        $html .= '
        <div class="section-card">
            <div class="section-title"><i class="fas fa-comment-dots"></i> Observação do Checklist</div>
            <p class="mb-0 text-muted">'.nl2br($checklist['observacao']).'</p>
        </div>';

        return $html;
    }

    function construirVisualPassagemCarga($passagemChefe, $passagemTransf, $idMissaoMotorista) {
        $html = '<div class="section-card"><div class="section-title"><i class="fas fa-exchange-alt"></i> Controle de Passagem de Carga</div>';
        
        // Passagem Chefe
        if (!$passagemChefe) {
            $html .= '<div class="mb-2"><i class="fas fa-arrow-right text-muted"></i> Passada pelo Chefe de Operações</div>';
        } else {
            $html .= '<div class="mb-2"><i class="fas fa-arrow-right text-success"></i> Passada por: <strong>'.$passagemChefe['sigla'].' '.$passagemChefe['efetivo'].'</strong></div>';
        }

        // Passagem Transferência
        if (!$passagemTransf) {
            $html .= '';
        } else {
            $transferida = empty($passagemTransf['updated']) ? '<span class="badge badge-warning">Aguardando Aceite</span>' : 'Aceito em '.date('d/m/Y', strtotime($passagemTransf['updated'])); 
            $dataSolicitacao = date('d/m/Y', strtotime($passagemTransf['created']));
            
            $html .= '<div class="p-3 bg-light rounded border mt-2">
                        <strong>Destino da Carga:</strong> '.$passagemTransf['sigla'].' '.$passagemTransf['nome'].'<br>
                        <strong>Data Solicitação:</strong> '.$dataSolicitacao.'<br>
                        <strong>Status:</strong> '.$transferida.'
                      </div>';
        }
        $html .= '</div>';
        return $html;
    }

    function construirVisualSinistros($sinistro, $idKmVeiculo) {
        $html = '<div class="section-card"><div class="section-title text-danger"><i class="fas fa-car-burst"></i> Registro de Sinistro / Acidente</div>';
        
        if (!$sinistro) {
            $html .= '<span class="badge badge-success px-3 py-2"><i class="fas fa-shield-alt"></i> Nenhuma ocorrência registrada</span>';
        } else {
            $dataOcorrido = date('d/m/Y H:i', strtotime($sinistro['created']));
            $documentos = explode(',', $sinistro['anexo_doc']);
            
            $html .= '<strong>Data do Ocorrido:</strong> '.$dataOcorrido.'<br>';
            $html .= '<div class="mt-2 text-danger bg-white p-2 border rounded">'.nl2br($sinistro['observacao']).'</div>';
            $html .= '<div class="mt-3"><strong>Documentos Anexados:</strong><br>';
            
            foreach ($documentos as $documento) {
                if (trim($documento) !== '') {
                    $nomeArquivo = explode('-', $documento)[0];
                    $html .= '<a href="#" class="btn btn-xs btn-outline-danger mt-1 link-show-anexos" data-arquivo="'.$documento.'" data-id_km="'.$idKmVeiculo.'"><i class="fas fa-paperclip"></i> '.strtoupper($nomeArquivo).'</a> ';
                }
            }
            $html .= '</div>';
        }
        $html .= '</div>';
        return $html;
    }

    // ====================================================================================
    // 3. APPLICATION LAYER (Controlador / Fluxo Principal)
    // ====================================================================================
    
    $idMissaoMotorista = $_GET['id'];
    $movimentacao = obterDadosMovimentacao($conn, $idMissaoMotorista);

    if (!$movimentacao) {
        echo json_encode(['error' => true, 'message' => 'Movimentação não encontrada.']);
        exit;
    }

    $idKmVeiculo = $movimentacao['id_km_veiculo'];
    $idVeiculo = $movimentacao['id_veiculo'];

    // Obtenção dos Agregados (Domain)
    $missaoInfo = obterMissaoVinculada($conn, $idKmVeiculo);
    $giroflexInfo = obterGiroflex($conn, $idKmVeiculo);
    $checklistDados = obterChecklist($conn, $idMissaoMotorista);
    $passagemChefeDados = obterPassagemChefe($conn, $idKmVeiculo, $idVeiculo);
    $passagemTransfDados = obterPassagemTransferencia($conn, $idKmVeiculo);
    $sinistrosDados = obterSinistros($conn, $idKmVeiculo);
    $avariaMotorista = obterAvariaMotorista($conn, $idKmVeiculo);
    $parecerVistoriador = obterParecerVistoriador($conn, $idKmVeiculo);

    // Montagem do Payload Visual (View Models)
    $visual1  = construirVisualInformacoesGerais($movimentacao, $missaoInfo, $giroflexInfo);
    $visual1 .= construirVisualChecklist($checklistDados);

    $visual2  = construirVisualPassagemCarga($passagemChefeDados, $passagemTransfDados, $idMissaoMotorista);
    $visual2 .= construirVisualSinistros($sinistrosDados, $idKmVeiculo);

    // Estruturação da Resposta
    $response = [
        'id_km_veiculo'      => $idKmVeiculo,
        'visual_1'           => $visual1,
        'visual_2'           => $visual2,
        'detalhes_problema'  => $avariaMotorista ?: 'NENHUMA AVARIA OU PROBLEMA RELATADO PELO MOTORISTA',
        'avaria_vistoriador' => $parecerVistoriador ? $parecerVistoriador['descricao'] : '',
        'vistoriador'        => $parecerVistoriador ? "Parecer emitido por: <strong>{$parecerVistoriador['sigla']} {$parecerVistoriador['nome']}</strong>" : '',
        'fotos'              => $checklistDados && !empty($checklistDados['foto_veiculo']) ? explode(',', $checklistDados['foto_veiculo']) : [],
        'imagem_avaria'      => $avariaMotorista && !empty($avariaMotorista['foto']) ? $avariaMotorista['foto'] : null,
        'imagem_vistoriador'  => $parecerVistoriador && !empty($parecerVistoriador['imagem']) ? $parecerVistoriador['imagem'] : null
    ];

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
//### formulario de cadastramento da avaria relatada pelo motorista ########
    function gerarNomeArquivo($prefixo, $nomeOriginal){
        // Pega a extensão do arquivo e converte para minúsculo por segurança
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));        
        // Gera uma string contendo apenas números (AnoMesDiaHoraMinutoSegundo + 4 números aleatórios)
        $numeracaoUnica = date('YmdHis') . rand(1000, 9999);
        // Retorna o formato limpo: prefixo-numeracao.extensao
        return "{$prefixo}-{$numeracaoUnica}.{$extensao}";
    }
// 1. CORREÇÃO DE TYPO: form-cad-problema-veiculo
if(isset($_POST['form-cad-problema-veiculo'])) { 
    // Higienização e Tipagem de Entrada
    $id_km_veiculo    = (int) $_POST['id_km_veiculo'];
    $detalhe_problema = trim($_POST['descricao']);    
    
    $destiny             = '../imagem_avarias/' . $id_km_veiculo . '/';
    $foto_avaria         = null; 
    $nomeFotoAvaria      = null; 
    $id_missao_motorista = 0;
    // PROCESSAMENTO DE IMAGEM
    if (isset($_FILES['foto_camera']) && $_FILES['foto_camera']['error'] === UPLOAD_ERR_OK) {
        $foto_avaria = $_FILES['foto_camera'];
    } elseif (isset($_FILES['foto_galeria']) && $_FILES['foto_galeria']['error'] === UPLOAD_ERR_OK) {
        $foto_avaria = $_FILES['foto_galeria'];
    }    

    if ($foto_avaria) {
        if (!is_dir($destiny)) {
            mkdir($destiny, 0755, true);
        }
        $nomeFotoAvaria = gerarNomeArquivo('imagem', $foto_avaria['name']);
        upload($foto_avaria, $destiny, $nomeFotoAvaria);    
    } 
    // PERSISTÊNCIA NO BANCO DE DADOS 
    $sqlInsert = "INSERT INTO relato_avaria_vistoriadores (id_km, id_efetivo, descricao, imagem) VALUES (?, ?, ?, ?)";
    
    if ($stmtInsert = mysqli_prepare($conn, $sqlInsert)) {
        mysqli_stmt_bind_param($stmtInsert, "iiss", $id_km_veiculo, $id_usuario_sistema, $detalhe_problema, $nomeFotoAvaria);
        
        if (!mysqli_stmt_execute($stmtInsert)) {
            http_response_code(500);
            echo "Erro ao salvar no banco: " . mysqli_error($conn);
            exit;
        }
        mysqli_stmt_close($stmtInsert);
    }    
    // BUSCA DO ID DA MISSÃO
    $sqlSelect = "SELECT id FROM missao_motoristas WHERE id_km_veiculo = ? ORDER BY id DESC LIMIT 1";
    
    if ($stmtSelect = mysqli_prepare($conn, $sqlSelect)) {
        mysqli_stmt_bind_param($stmtSelect, "i", $id_km_veiculo);
        mysqli_stmt_execute($stmtSelect);
        $result = mysqli_stmt_get_result($stmtSelect);
        
        if ($row = mysqli_fetch_assoc($result)) {
            $id_missao_motorista = $row['id'];
        }
        mysqli_stmt_close($stmtSelect);
    }    
    // RESPOSTA PARA O AXIOS (Front-end)    
    echo $id_missao_motorista;
    exit;
}
    /* if(isset($_POST['form-cad-problema-veiculo'])){

        $id_km_veiculo = $_POST['id_km_veiculo'];
        $descricao = $_POST['descricao'];
        $fotoVistoria = null;

        if (isset($_FILES['foto_camera']) && $_FILES['foto_camera']['error'] === UPLOAD_ERR_OK) {
            $fotoVistoria = $_FILES['foto_camera'];
        } elseif (isset($_FILES['foto_galeria']) && $_FILES['foto_galeria']['error'] === UPLOAD_ERR_OK) {
            $fotoVistoria = $_FILES['foto_galeria'];
        }

        // Se $fotoVistoria não for nulo, você faz o upload (move_uploaded_file)
        if ($fotoVistoria) {
        // ... faz o upload da imagem
        }

        mysqli_query($conn,"INSERT INTO relato_avaria_vistoriadores (id_km,id_efetivo,descricao) 
                            VALUES ('$id_km_veiculo','$id_usuario_sistema','$descricao')");

        mysqli_query($conn,"INSERT INTO avaria_veiculos (id_km_veiculo,descricao,foto) 
                            VALUES ('$id_km_veiculo','$descricao')");

            $sql0 = mysqli_query($conn,"SELECT mm.id FROM checklist_motoristas cm
                                               INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                               INNER JOIN km_veiculos km ON km.id = id_km_veiculo
                                        WHERE km.id = '$id_km_veiculo'");
            $row0 = mysqli_fetch_assoc($sql0);
            $dados = $row0['id']; 
    } */

    //##### chama dados para devolução dos veículos ##################################
    //Dados para preenchimento do modal de devolução do veículo
    /* if(isset($_GET['dados-preenchimento-dev-individual'])){

        $id_km_veiculo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT km.id,km.km_chegada,km.km_saida,e.nome efetivo,v.id id_veiculo,pg.sigla,
                                        v.placa,v.modelo,d.nome deslocamento,km.id_deslocamento,e.id id_efetivo
                                    FROM km_veiculos km
                                        INNER JOIN veiculos v On v.id = km.id_veiculo
                                        INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                        INNER JOIN missao_motoristas m ON km.id = m.id_km_veiculo
                                        INNER JOIN efetivos e ON e.id = m.id_efetivo
                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                WHERE km.id = '$id_km_veiculo'");
        $row = mysqli_fetch_assoc($sql);

        $sql0 = mysqli_query($conn,"SELECT g.numeracao FROM giroflex_pagamentos gp
                                          INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                                    WHERE gp.id_km_veiculo = '$id_km_veiculo'");
            if(mysqli_num_rows($sql0) <= 0){
                $giroflex = 'SEM GIROFLEX';
            }else{
                $row0 = mysqli_fetch_assoc($sql0);
                $giroflex = $row0['numeracao'];
            }
       

                switch ($row['id_deslocamento']) {
                    case 1:
                        $detalheDeslocamento = '';
                        break;
                    case 2:
                        $sql1 = mysqli_query($conn,"SELECT os.numero_ordem,c.nome cidade FROM lista_motorista_veiculo_os lmvo
                                                        INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                        INNER JOIN cidades c ON c.id = os.id_cidade
                                                    WHERE lmvo.id_efetivo = '".$row['id_efetivo']."'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-6">
                                                    <label>Detalhe:</label>
                                                    <p><strong>DT-'.$row1['numero_ordem'].'/'.date('Y').'</strong></p>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label>Cidade:</label>
                                                    <p><strong>'.$row1['cidade'].'</strong></p>
                                                </div>';
                        break;
                    case 3:
                        $detalheDeslocamento = '';
                        break;
                    case 4:
                        $sql1 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '$id_km_veiculo'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-12">
                                                    <label>Detalhe:</label>
                                                    <p><strong>'.$row1['observacao'].'</strong></p>
                                                </div>';
                         break;
                    case 5:
                        $sql1 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                           INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                    WHERE ev.id_km_veiculo = '$id_km_veiculo'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-6">
                                                    <label>Detalhe:</label>
                                                    <p><strong>'.$row1['nome'].'</strong></p>
                                                </div>
                                                <div class="form-group col-md-6">                                                        
                                                </div>';
                        break;
                        case 6:
                            $sql1 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '$id_km_veiculo'");
                            $row1 = mysqli_fetch_assoc($sql1);
                            $detalheDeslocamento = '<div class="form-group col-md-12">
                                                    <label>Detalhe:</label>
                                                    <p><strong>'.$row1['observacao'].'</strong></p>
                                                   </div>';
                            break;
                    }

                    $sql0 = mysqli_query($conn,"SELECT telefone FROM efetivo_detalhes
                                                WHERE id_efetivo = '".$row['id_efetivo']."'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $telefone = 'Não Informado';
                    }else{
                        $row0 = mysqli_fetch_assoc($sql0);
                        $telefone = $row0['telefone'];
                    }

        $dados['lista'] = '<div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Placa:</label>
                                <h5><strong>'.$row['placa'].'</strong></h5>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Modelo:</label>
                                <h5><strong>'.$row['modelo'].'</strong></h5>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Deslocamento:</label>
                                <p><strong>'.$row['deslocamento'].'</strong></p>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Motorista:</label>
                                <p><strong>'.$row['sigla'].' - '.$row['efetivo'].'<br>CONTATO: '.$telefone.'</strong></p>
                            </div>
                                '.$detalheDeslocamento.'
                            <div class="form-group col-md-4">
                                <label>km Saída:</label>
                                <p><strong>'.$row['km_saida'].'</strong></p>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Giroflex:</label>
                                <p><strong>'.$giroflex.'</strong></p>
                            </div>

                            <div class="form-group col-md-4">
                                <label>km Chegada:</label>
                                <input type="text" class="form-control" name="km_chegada" required>
                                <input type="hidden" name="id_km_veiculo" value="'.$row['id'].'">
                            </div>

                        </div>';
    } */

    if (isset($_GET['dados-preenchimento-dev-individual'])) {
            // 1. CAPTURA E HIGIENIZAÇÃO DE PARÂMETROS COM TRATAMENTO DE TIPOS
            $idKmVeiculo = (int)($_GET['id'] ?? 0);
            // 2. QUERY ATÔMICA E UNIFICADA (System Design: Zero Consultas Extras no Switch)
            $sqlQuery = "SELECT 
                            km.id, km.km_chegada, km.km_saida, km.id_deslocamento,
                            v.id AS id_veiculo, v.placa, v.modelo,
                            d.nome AS deslocamento,
                            e.id AS id_efetivo, e.nome AS efetivo,
                            pg.sigla,
                            -- Resolução N+1: Giroflex
                            g.numeracao AS giroflex_numeracao,
                            -- Resolução N+1: Ordem de Serviço (Deslocamento 2)
                            os.numero_ordem AS os_numero, cid.nome AS os_cidade,
                            -- Resolução N+1: Observações (Deslocamento 4 ou 6)
                            obs.observacao,
                            -- Resolução N+1: Empréstimo (Deslocamento 5)
                            le.nome AS local_emprestimo,
                            -- Resolução N+1: Contato do Efetivo
                            ed.telefone
                        FROM km_veiculos km
                        INNER JOIN veiculos v ON v.id = km.id_veiculo
                        INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                        INNER JOIN missao_motoristas m ON km.id = m.id_km_veiculo
                        INNER JOIN efetivos e ON e.id = m.id_efetivo
                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                        LEFT JOIN giroflex_pagamentos gp ON gp.id_km_veiculo = km.id
                        LEFT JOIN giroflexs g ON g.id = gp.id_giroflex
                        LEFT JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = e.id AND lmvo.id_veiculo = v.id
                        LEFT JOIN ordem_servicos os ON os.id = lmvo.id_os
                        LEFT JOIN cidades cid ON cid.id = os.id_cidade
                        LEFT JOIN observacao_veiculos obs ON obs.id_km_veiculo = km.id
                        LEFT JOIN emprestimo_veiculos ev ON ev.id_km_veiculo = km.id
                        LEFT JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                        LEFT JOIN efetivo_detalhes ed ON ed.id_efetivo = e.id
                        WHERE km.id = ? 
                        LIMIT 1";

            if ($stmt = mysqli_prepare($conn, $sqlQuery)) {
                mysqli_stmt_bind_param($stmt, "i", $idKmVeiculo);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);
            }

            if ($row) {
                // 3. DEFESA CONTRA VULNERABILIDADES XSS (Sanitização Absoluta)
                $placa        = htmlspecialchars($row['placa'], ENT_QUOTES, 'UTF-8');
                $modelo       = htmlspecialchars($row['modelo'], ENT_QUOTES, 'UTF-8');
                $deslocamento = htmlspecialchars($row['deslocamento'], ENT_QUOTES, 'UTF-8');
                $motorista    = htmlspecialchars($row['sigla'] . ' ' . $row['efetivo'], ENT_QUOTES, 'UTF-8');
                $telefone     = htmlspecialchars($row['telefone'] ?? 'Não Informado', ENT_QUOTES, 'UTF-8');
                $kmSaida      = htmlspecialchars($row['km_saida'], ENT_QUOTES, 'UTF-8');
                $giroflex     = htmlspecialchars($row['giroflex_numeracao'] ?? 'SEM GIROFLEX', ENT_QUOTES, 'UTF-8');
                // 4. PROCESSAMENTO PURIFICADO DE REGRAS OPERACIONAIS DE DESLOCAMENTO
                $htmlDetalhesContexto = '';
                switch ((int)$row['id_deslocamento']) {
                    case 2:
                        $numOs  = htmlspecialchars($row['os_numero'] ?? '', ENT_QUOTES, 'UTF-8');
                        $cidade = htmlspecialchars($row['os_cidade'] ?? '', ENT_QUOTES, 'UTF-8');
                        $htmlDetalhesContexto = '
                            <div class="col-12 col-md-6 mb-3">
                                <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Ordem de Serviço</span>
                                <span class="value-meta font-weight-bold text-dark">DT-' . $numOs . '/' . date('Y') . '</span>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Cidade de Destino</span>
                                <span class="value-meta font-weight-bold text-dark">' . $cidade . '</span>
                            </div>';
                        break;
                    case 4:
                    case 6:
                        $obs = htmlspecialchars($row['observacao'] ?? 'SEM INFORMAÇÕES', ENT_QUOTES, 'UTF-8');
                        $htmlDetalhesContexto = '
                            <div class="col-12 mb-3">
                                <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Detalhamento da Missão</span>
                                <span class="value-meta font-weight-bold text-dark">' . $obs . '</span>
                            </div>';
                        break;
                    case 5:
                        $local = htmlspecialchars($row['local_emprestimo'] ?? 'NÃO INFORMADO', ENT_QUOTES, 'UTF-8');
                        $htmlDetalhesContexto = '
                            <div class="col-12 mb-3">
                                <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Entidade de Destino</span>
                                <span class="value-meta font-weight-bold text-dark">' . $local . '</span>
                            </div>';
                        break;
                }
                // 5. COMPONENTE VISUAL INTEGRADO (Grid Fluido Baseado em Módulos SaaS)
                $dados['lista'] = '
                <div class="container-fluid p-0" style="font-size: 13px;">
                    
                    <div class="row border-bottom pb-3 mb-3" style="border-color: #f1f5f9 !important;">
                        <div class="col-6 mb-2 mb-md-0">
                            <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Placa</span>
                            <h5 class="m-0 font-weight-bold text-danger text-uppercase" style="letter-spacing:0.5px;">' . $placa . '</h5>
                        </div>
                        <div class="col-6">
                            <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Marca / Modelo</span>
                            <h5 class="m-0 font-weight-bold text-dark">' . $modelo . '</h5>
                        </div>
                    </div>

                    <div class="row border-bottom pb-3 mb-3" style="border-color: #f1f5f9 !important;">
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Condutor Atribuído</span>
                            <span class="value-meta d-block text-dark font-weight-bold">' . $motorista . '</span>
                            <small class="text-muted d-block mt-1"><i class="fas fa-phone-alt mr-1"></i> Contato: ' . $telefone . '</small>
                        </div>
                        <div class="col-12 col-md-6">
                            <span class="label-meta d-block text-muted mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">Atividade Operacional</span>
                            <span class="value-meta d-block text-secondary font-weight-bold">' . $deslocamento . '</span>
                        </div>
                    </div>

                    ' . (!empty($htmlDetalhesContexto) ? '<div class="row border-bottom pb-2 mb-3" style="border-color: #f1f5f9 !important;">' . $htmlDetalhesContexto . '</div>' : '') . '

                    <div class="row align-items-end pt-2">
                        <div class="col-12 col-md-4 mb-3 mb-md-0">
                            <div class="p-3 bg-light rounded-lg text-center" style="border: 1px solid #e2e8f0; border-radius:8px;">
                                <span class="label-meta d-block text-muted mb-1" style="font-size:10px; font-weight:700; text-transform:uppercase;">Métrica de Saída</span>
                                <span class="value-meta font-weight-bold text-dark" style="font-size:16px;">' . $kmSaida . ' <small style="font-size:10px; font-weight:600;">KM</small></span>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3 mb-md-0">
                            <div class="p-3 bg-light rounded-lg text-center" style="border: 1px solid #e2e8f0; border-radius:8px;">
                                <span class="label-meta d-block text-muted mb-1" style="font-size:10px; font-weight:700; text-transform:uppercase;">Equipamento Giroflex</span>
                                <span class="value-meta font-weight-bold text-dark text-uppercase" style="font-size:13px;"><i class="fas fa-lightbulb mr-1 text-warning"></i> ' . $giroflex . '</span>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label class="label-meta font-weight-bold text-danger mb-1" style="font-size:11px; font-weight:700; text-transform:uppercase;">
                                    <i class="fas fa-flag mr-1"></i> Hodômetro Chegada:
                                </label>
                                <input type="number" 
                                    class="form-control text-center font-weight-bold" 
                                    name="km_chegada" 
                                    placeholder="Digite o KM"
                                    min="' . $kmSaida . '"
                                    style="height: 44px; border-radius: 8px; font-size:16px; border: 2px solid #f59e0b; color:#0f172a;" 
                                    required>
                                <input type="hidden" name="id_km_veiculo" value="' . $row['id'] . '">
                            </div>
                        </div>
                    </div>

                </div>';
            }
        }

    //Formulário devolução do veículo
    if(isset($_POST['form-devolucao-individual-veiculo'])){
        
        $id_km_veiculo = $_POST['id_km_veiculo'];
        $km_chegada = $_POST['km_chegada'];
            
        mysqli_query($conn,"UPDATE km_veiculos SET
                                   km_chegada = '$km_chegada'
                            WHERE id = '$id_km_veiculo'");        
    }

    echo json_encode($dados);

    ?>