<?php


   if (isset($_GET['lista'])) {

    $pesquisa = !empty($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
    $dados['lista'] = '';

    // ⚡ OTIMIZAÇÃO MAXIMA: Agrupamos os dados usando LEFT JOIN para trazer tudo em uma única tacada
    // Usamos MAX(lmv.status) para determinar o estado atual se houver mais de um veículo atrelado
    $sqlBase = "SELECT m.id, m.nome, m.created,
                       COUNT(lmv.id) AS total_veiculos,
                       MAX(lmv.status) AS status_veiculo
                FROM missoes m
                LEFT JOIN lista_missao_veiculos lmv ON lmv.id_missao = m.id
                WHERE m.tipo_missao = 1 ";

    // Montagem dinâmica e segura da Query com Prepared Statements
    if ($pesquisa !== '') {
        $sqlBase .= "AND m.nome LIKE ? GROUP BY m.id ORDER BY m.id DESC";
        $stmt = mysqli_prepare($conn, $sqlBase);
        $paramPesquisa = "%" . $pesquisa . "%";
        mysqli_stmt_bind_param($stmt, "s", $paramPesquisa);
    } else {
        $sqlBase .= "GROUP BY m.id ORDER BY m.id DESC";
        $stmt = mysqli_prepare($conn, $sqlBase);
    }

    // Execução segura
    if ($stmt) {
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            
            // 🎨 Definição de Badges e Botões no padrão Premium SaaS
            if ($row['total_veiculos'] == 0) {
                $status = '<span class="badge bg-light-info text-info" style="font-weight:800; padding: 6px 12px; border-radius: 6px;"><i class="fas fa-link" style="margin-right: 4px;"></i> Nenhum Veículo</span>';
                $btn_visual = '<button type="button" class="btn-premium-icon btn-info-premium btn-sm btn-atrelar" data-id="'.$row['id'].'" style="height: 32px; padding: 0 12px; font-size: 11px !important;"><i class="fas fa-plus"></i> Atrelar Veículo</button>';
            } else {
                if ($row['status_veiculo'] == 0) {
                    $status = '<span class="badge bg-light-warning text-warning" style="font-weight:800; padding: 6px 12px; border-radius: 6px;"><i class="fas fa-clock" style="margin-right: 4px;"></i> Aguardando Autorização</span>';
                    $btn_visual = '<button type="button" class="btn-premium-icon btn-warning-premium btn-sm btn-autorizar" data-id="'.$row['id'].'" style="height: 32px; padding: 0 12px; font-size: 11px !important; background: #ea580c !important; color:#fff !important;"><i class="fas fa-user-check"></i> Autorizar</button>';
                } else {
                    $status = '<span class="badge bg-light-success text-success" style="font-weight:800; padding: 6px 12px; border-radius: 6px;"><i class="fas fa-paper-plane" style="margin-right: 4px;"></i> Encaminhado</span>';
                    $btn_visual = '<button type="button" class="btn-premium-icon btn-primary-premium btn-sm btn-visualizar" data-id="'.$row['id'].'" style="height: 32px; padding: 0 12px; font-size: 11px !important; background: #4f46e5 !important; color:#fff !important;"><i class="fas fa-eye"></i> Visualizar</button>';
                }
            }

            // Formatação amigável de data
            $dataCriacao = date('d/m/Y', strtotime($row['created']));

            // Montagem das colunas em perfeita sintonia com o Grid que refatoramos
            $dados['lista'] .= '<tr>
                                    <td style="font-weight: 700; color: #0f172a; padding-left: 16px;">'.$row['nome'].'</td>
                                    <td class="text-center">'.$status.'</td>
                                    <td class="text-center" style="color: #64748b; font-weight: 700;">'.$dataCriacao.'</td>
                                    <td class="text-center" style="padding-right: 16px;">
                                        <div class="d-flex justify-content-center gap-2">
                                            '.$btn_visual.'
                                        </div>
                                    </td>
                                </tr>';
        }
        mysqli_stmt_close($stmt);
    }

    // Retorno JSON limpo para consumo do seu Axios
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados);
    exit;
}
//############################################################################################################################
//############################################################################################################################
/**
 * 📊 FUNÇÃO UNIFICADA: GERA A SITUAÇÃO OPERACIONAL DA FROTA (PADRÃO PREMIUM SaaS)
 * Consolida tráfego geral, pesquisas textuais, períodos e buscas por cidade alvo.
 */
function listarSituacaoVeiculosModalHome($conn, $query_where) {    
    // ⚡ QUERY UNIFICADA DE ALTA PERFORMANCE: Traz apenas o último registro de cada veículo com joins otimizados
    $sqlTxt = "SELECT 
                    km.id, 
                    km.km_saida, 
                    km.created, 
                    km.id_deslocamento,
                    v.placa, 
                    v.modelo, 
                    e.nome AS efetivo,
                    os.numero_ordem, 
                    os.created AS os_created,
                    c.nome AS cidade,
                    obs.observacao,
                    le.nome AS local_emprestimo,
                    d.nome AS diretoria
               FROM km_veiculos km
               INNER JOIN veiculos v ON v.id = km.id_veiculo
               INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
               INNER JOIN efetivos e ON e.id = mm.id_efetivo               
               -- Relacionamento opcional para capturar dados caso o deslocamento seja Ordem de Serviço (id_deslocamento = 2)
               LEFT JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo AND lmvo.id_veiculo = km.id_veiculo
               LEFT JOIN ordem_servicos os ON os.id = lmvo.id_os
               LEFT JOIN cidades c ON c.id = os.id_cidade               
               -- Relacionamentos opcionais para capturar dados de Oficina, Empréstimos ou Diretorias
               LEFT JOIN observacao_veiculos obs ON obs.id_km_veiculo = km.id
               LEFT JOIN emprestimo_veiculos ep ON ep.id_km_veiculo = km.id
               LEFT JOIN local_emprestimos le ON le.id = ep.id_local_emprestimo
               LEFT JOIN diretorias d ON d.id = e.id_diretoria               
               $query_where";

    $sql = mysqli_query($conn, $sqlTxt);
    $dados['lista'] = '';

    if (!$sql) {
        return ['lista' => '<div class="alert alert-danger">Erro na consulta do banco de dados: ' . mysqli_error($conn) . '</div>'];
    }

    while ($row = mysqli_fetch_assoc($sql)) {
        $tipo_deslocamento = 'ORDINÁRIO';
        $deslocamento = 'Serviço Ordinário de Plantão';
        $exibir_cidade = '';
        $badgeStyle = 'background: #e0e7ff; color: #4f46e5; border: 1px solid #c7d2fe;';
        $icon = 'fa-calendar-alt';

        // 🧠 MAPEAMENTO INTELIGENTE DE SEÇÕES BASEADO NO DESLOCAMENTO
        switch ((int)$row['id_deslocamento']) {
            case 2: // 📝 ORDEM DE SERVIÇO
                $tipo_deslocamento = 'ORDEM SERVIÇO';
                $icon = 'fa-truck-moving';
                $badgeStyle = 'background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5;';
                
                if (!empty($row['numero_ordem'])) {
                    $ano_os = date('Y', strtotime($row['os_created']));
                    $deslocamento = '<strong>Ordem Serviço:</strong> DT-' . $row['numero_ordem'] . '/' . $ano_os;
                    $exibir_cidade = !empty($row['cidade']) ? strtoupper($row['cidade']) : 'INDEFINIDA';
                } else {
                    $deslocamento = '<span class="text-danger">VÍNCULO DE O.S NÃO LOCALIZADO</span>';
                }
                break;

            case 3: // 🛠️ OFICINA / MANUTENÇÃO
                $tipo_deslocamento = 'OFICINA';
                $icon = 'fa-tools';
                $badgeStyle = 'background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5;';
                $deslocamento = '<strong>Movimentação:</strong> Manutenção Preventiva/Corretiva';
                break;

            case 4: // ⚙️ OUTROS
                $tipo_deslocamento = 'OUTROS';
                $icon = 'fa-ellipsis-h';
                $badgeStyle = 'background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;';
                $deslocamento = !empty($row['observacao']) ? '<strong>Observação:</strong> ' . $row['observacao'] : 'Sem observações registradas';
                break;

            case 5: // 🤝 EMPRÉSTIMO
                $tipo_deslocamento = 'EMPRÉSTIMO';
                $icon = 'fa-handshake';
                $badgeStyle = 'background: #fef3c7; color: #d97706; border: 1px solid #fde68a;';
                $deslocamento = !empty($row['local_emprestimo']) ? '<strong>Carga Cedida:</strong> ' . $row['local_emprestimo'] : 'Local de empréstimo não informado';
                break;

            default: // 📅 SERVIÇO ORDINÁRIO (FALLBACK)
                if (!empty($row['diretoria'])) {
                    $deslocamento = '<strong>Diretoria Operando:</strong> ' . $row['diretoria'];
                }
                break;
        }

        $data_header = date('d/m/Y', strtotime($row['created']));
        $data_corpo  = date('d/m/Y H:i', strtotime($row['created']));

        // Isolamento visual da cidade alvo na barra superior do Accordion
        $html_cidade = '';
        if (!empty($exibir_cidade)) {
            $html_cidade = '<span class="badge bg-light text-muted d-none d-md-inline-block" style="font-weight: 700; font-size: 11px; border: 1px solid #e2e8f0;">
                                <i class="fas fa-map-marker-alt text-primary"></i> ' . $exibir_cidade . '
                            </span>';
        }

        // 🎨 RENDERIZAÇÃO DO TEMPLATE DESIGN SYSTEM CMG
        $dados['lista'] .= '
        <div class="card mb-3" style="border: 1px solid #e2e8f0 !important; border-radius: 12px !important; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02) !important;">
            
            <div class="card-header d-flex justify-content-between align-items-center" 
                 role="button" data-toggle="collapse" data-target="#panel-body-' . $row['id'] . '" aria-expanded="false"
                 style="background: #ffffff; padding: 14px 20px; border-bottom: none; cursor: pointer; transition: background 0.15s;">
                
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span class="badge" style="' . $badgeStyle . ' font-weight: 800; font-size: 11px; padding: 5px 10px; border-radius: 6px;">
                        <i class="fas ' . $icon . '"></i> ' . $tipo_deslocamento . '
                    </span>
                    <span style="font-size: 14px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.3px;">
                        ' . $row['placa'] . ' <span style="color:#64748b; font-weight:600; font-size:13px; margin-left:4px;">(' . $row['modelo'] . ')</span>
                    </span>
                    ' . $html_cidade . '
                </div>
                
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size: 12px; font-weight: 700; color: #94a3b8;"><i class="fas fa-clock"></i> ' . $data_header . '</span>
                    <i class="fas fa-chevron-down text-muted" style="font-size: 12px; margin-left: 8px;"></i>
                </div>
            </div>

            <div class="collapse" id="panel-body-' . $row['id'] . '" data-parent="#accordion">
                <div class="card-body" style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 20px;">
                    <div class="row g-3">
                        
                        <div class="col-12 col-md-6 col-lg-3">
                            <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Finalidade do Uso</div>
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; margin-top: 4px;">' . $deslocamento . '</div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Motorista Escalado</div>
                            <div style="font-size: 13px; font-weight: 700; color: #334155; margin-top: 4px;"><i class="fas fa-user-shield text-muted" style="font-size:11px;"></i> ' . $row['efetivo'] . '</div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Despacho de Saída</div>
                            <div style="font-size: 13px; font-weight: 700; color: #334155; margin-top: 4px;"><i class="fas fa-history text-muted" style="font-size:11px;"></i> ' . $data_corpo . '</div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Odômetro Inicial</div>
                            <div style="font-size: 13px; font-weight: 800; color: #4f46e5; margin-top: 4px;"><i class="fas fa-tachometer-alt" style="font-size:11px;"></i> ' . $row['km_saida'] . ' KM</div>
                        </div>

                    </div>
                </div>
            </div>

        </div>';
    }

    return $dados;
}

// ====================================================================
// 🗂️ ROUTER CENTRALIZADO DE ENTRADA DO AJAX (Axios)
// ====================================================================
if (isset($_GET['lista-situacao-veiculo'])) {
    
    // 🧠 GATILHO SEGURO DA SUBQUERY: Isola apenas a movimentação mais recente de cada id_veiculo
    $travaUltimoRegistro = "WHERE km.id IN (SELECT MAX(km_sub.id) FROM km_veiculos km_sub GROUP BY km_sub.id_veiculo)";

    // 1. Caso 1: Sem parâmetros ativos -> Ano corrente em aberto limitado a 20 registros
    if (empty($_GET['pesquisa']) && empty($_GET['data']) && empty($_GET['cidade'])) {
        $query = $travaUltimoRegistro . " 
                    AND km.km_chegada IS NULL 
                    AND YEAR(km.created) = YEAR(NOW()) 
                  ORDER BY km.id DESC LIMIT 20";
    } 
    // 2. Caso 2: Pesquisa textual por Placa ou Modelo -> Restrito ao ano corrente e sem repetição
    elseif (!empty($_GET['pesquisa']) && empty($_GET['data']) && empty($_GET['cidade'])) {
        $pesquisa = mysqli_real_escape_string($conn, $_GET['pesquisa']);
        $query = $travaUltimoRegistro . " 
                    AND km.km_chegada IS NULL 
                    AND YEAR(km.created) = YEAR(NOW()) 
                    AND (v.placa LIKE '%" . $pesquisa . "%' OR v.modelo LIKE '%" . $pesquisa . "%') 
                  ORDER BY km.id DESC";
    } 
    // 3. Caso 3: Filtro por Período Customizado (Ignora a trava de ano atual para respeitar o período escolhido)
    elseif (empty($_GET['pesquisa']) && !empty($_GET['data']) && empty($_GET['cidade'])) {
        $data = explode(',', $_GET['data']);
        $data1 = mysqli_real_escape_string($conn, $data[0]);
        $data2 = mysqli_real_escape_string($conn, $data[1]);
        $query = $travaUltimoRegistro . " 
                    AND km.km_chegada IS NULL 
                    AND DATE(km.created) BETWEEN '{$data1}' AND '{$data2}' 
                  ORDER BY km.id DESC";
    } 
    // 4. Caso 4: Filtrando por Cidade Alvo -> Consome o mapeamento sem duplicar registros
    elseif (empty($_GET['pesquisa']) && empty($_GET['data']) && !empty($_GET['cidade'])) {
        $cidade = (int)$_GET['cidade'];
        $query = $travaUltimoRegistro . " 
                    AND km.km_chegada IS NULL 
                    AND os.id_cidade = {$cidade} 
                    AND YEAR(km.created) = YEAR(NOW()) 
                  ORDER BY km.id DESC";
    }

    // Executa a única função unificada passando a regra montada e limpa
    $dados = listarSituacaoVeiculosModalHome($conn, $query);

    // Garante a mensagem padrão de pátio limpo se o retorno for zerado
    if (!isset($dados['lista']) || empty($dados['lista'])) {
        $dados['lista'] = '<div class="text-center p-4 text-muted font-weight-bold"><i class="fas fa-check-circle text-success"></i> Todas as viaturas do ano atual estão recolhidas na base.</div>';
    }

    // Alimenta o select dinâmico de cidades
    $sqlCidades = mysqli_query($conn, "SELECT id, nome FROM cidades ORDER BY nome ASC");
    $dados['select'] = '<option value="">Pesquise Cidade</option>';
    while ($rowCidade = mysqli_fetch_assoc($sqlCidades)) {
        $selected = (!empty($_GET['cidade']) && (int)$_GET['cidade'] == $rowCidade['id']) ? 'selected' : '';
        $dados['select'] .= '<option value="' . $rowCidade['id'] . '" ' . $selected . '>' . $rowCidade['nome'] . '</option>';
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados);
    exit;
}

//Situação dos veículos 
if(isset($_GET['situacao-veiculo'])){

    $situacao = $_GET['situacao'];

    if($situacao == 1){

        $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,
                                          l.nome tipo_patrimonio,lo.nome locadora,lo.numero_contrato
                                   FROM veiculos v
                                        INNER JOIN categorias c ON c.id = v.id_categoria
                                        INNER JOIN pertences p ON p.id = v.id_pertence
                                        INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                        INNER JOIN locadoras lo ON lo.id = v.locadora
                                   WHERE v.id_status = 2");

        $dados = '<table class="table table-hover">
                    <thead>
                        <th>Placa</th>
                        <th>Modelo</th>
                        <th>Situação</th>
                        <th>Patrimônio</th>
                        <th>Tipo Locação</th>
                        <th>Locadora</th>
                    </thead>
                    <tbody>';

        while($row = mysqli_fetch_assoc($sql)){

            $dados .= '<tr>
                        <td>'.$row['placa'].'</td>
                        <td>'.$row['modelo'].'</td>
                        <td>INATIVO</td>
                        <td>'.$row['patrimonio'].'</td>
                        <td>'.$row['tipo_patrimonio'].'</td>
                        <td>'.$row['locadora'].' - '.$row['numero_contrato'].'</td>
                      </tr>';
        }

        $dados .= '</tbody>
                </table>';

    }else{

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,d.nome deslocamento,mi.nome missao,km.id 
                                   FROM veiculos v
                                          INNER JOIN km_veiculos km ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                          LEFT JOIN missao_veiculos mv ON mv.id_km_veiculo = km.id
                                          LEFT JOIN missoes mi ON mi.id = mv.id_missao
                                   WHERE km_chegada IS NULL");
        
        $dados = '<table class="table table-hover">
                    <thead>
                        <th>Placa</th>
                        <th>Modelo</th>
                        <th>Disposição</th>
                        <th>Deslocamento</th>
                     </thead>
                    <tbody>';

        while($row = mysqli_fetch_assoc($sql)){

            if($row['deslocamento'] == 'ORDEM SERVIÇO'){
                $deslocamento = '- '.$row['missao'];
            }elseif($row['deslocamento'] == 'OUTROS'){
                $sql_deslocamneto = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                        WHERE id_km_veiculo = '".$row['id']."'");
                $row_deslocamento = mysqli_fetch_assoc($sql_deslocamneto);
                $deslocamento = '- '.$row_deslocamento['observacao'];
            }elseif('EMPRESTIMO'){
                $sql_emprestimo = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ep
                                                             INNER JOIN local_emprestimos le ON le.id = ep.id_local_emprestimo
                                                      WHERE id_km_veiculo = '".$row['id']."'");
                $row_emprestimo = mysqli_fetch_assoc($sql_emprestimo);
                $deslocamento = '- '.$row_emprestimo['nome'];
            }else{
                $deslocamento = '';
            }

                    $dados .= '<tr>
                                    <td>'.$row['placa'].'</td>
                                    <td>'.$row['modelo'].'</td>
                                    <td>INDISPONÍVEL</td>
                                    <td>'.$row['deslocamento'].' '.$deslocamento.'</td>
                                  </tr>';
                    }
            
                $dados .= '</tbody>
                        </table>';
    }
}


//Atrelar veículo na missão 
    if(isset($_GET['atrelar-veiculo-missao'])){

        $id_missao = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT m.nome missao,e.nome efetivo,et.nome tipo
                                   FROM missoes m 
                                        INNER JOIN missao_efetivos me ON me.id_missao = m.id
                                        INNER JOIN efetivos e ON e.id = me.id_efetivo
                                        INNER JOIN efetivo_tipos et ON et.id = me.id_tipo
                                    WHERE m.id = '$id_missao'");

            $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){
            $dados['lista'] .= '<li>
                                  '.$row['efetivo'].' - '.$row['tipo'].'
                                </li>';

            $dados['dados'] = $row['missao']; 
        }

        $dados['btn_separar_veiculo'] = '<button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button><button type="button" class="btn btn-success btn_separar_veiculo" data-id="'.$id_missao.'">Separar Veículo</button>';

    }



    //pesquisa de veículo para separação da missão
    if(isset($_GET['pesquisa-veiculo-missao'])){

        $veiculo = $_GET['veiculo'];
        $id_missao = $_GET['id_missao'];

        $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria FROM veiculos v
                                          INNER JOIN categorias c ON c.id = v.id_categoria
                                   WHERE v.id_status = 1 AND (placa LIKE '%$veiculo%' OR modelo LIKE '%$veiculo%'
                                   OR c.nome LIKE '%$veiculo%')");

            $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

                $sql1 = mysqli_query($conn,"SELECT id FROM lista_missao_veiculos
                                            WHERE id_veiculo = '".$row['id']."'
                                            AND id_missao = '$id_missao'");
                if(mysqli_num_rows($sql1) <= 0){

                    $sql2 = mysqli_query($conn,"SELECT km_saida,km_chegada FROM km_veiculos
                                                WHERE id_veiculo = '".$row['id']."'");
                    $row2 = mysqli_fetch_assoc($sql);

                    if(mysqli_num_rows($sql2) <= 0){
                        $dados['lista'] .= '<li class="list-group-item">
                                <a href="#" class="btn-selcionar-veiculo-missao"
                                    data-id="'.$row['id'].'" data-placa="'.$row['placa'].'" data-modelo="'.$row['modelo'].'">'.$row['placa'].' - '.$row['modelo'].'
                                </a>
                            </li>';
                    }elseif(!empty($row2['km_saida']) && !empty($row2['km_chegada'])){
                        $dados['lista'] .= '<li class="list-group-item">
                                <a href="#" class="btn-selcionar-veiculo-missao"
                                    data-id="'.$row['id'].'" data-placa="'.$row['placa'].'" data-modelo="'.$row['modelo'].'">'.$row['placa'].' - '.$row['modelo'].'
                                </a>
                            </li>';
                    }                   
                }         

        }
    }

    //pegando o nome da missão para ser inserida na modal de separação do veículo da missão
    if(isset($_GET['pegar-missao-separar-veiculo-missao'])){

        $id_missao = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT id,nome FROM missoes
                                   WHERE id = '$id_missao'");

        $dados = mysqli_fetch_assoc($sql);
    }



    //Incluindo os veículos escolhidos na lista de atrelagem 
    if(isset($_POST['form-lista-veiculo-escolhido'])){

        $id_missao = $_POST['id_missao'];

        foreach ($_POST['veiculo'] as $id_veiculo) {
            mysqli_query($conn,"INSERT INTO lista_missao_veiculos (id_missao,id_veiculo,id_usuario_sistema) 
                                       VALUES ('$id_missao','$id_veiculo','$id_usuario_sistema')");
        }       

    }

    //Carregammento de select
    if(isset($_GET['select'])){

        $dados = ['regiao'=>selectsId($conn,'regioes',1),
                  'unidade'=>selectsId($conn,'unidades',1),
                  'cidade'=>selectsNome($conn,'cidades',1)
                 ];

    }    

    //lista de veiculos pra autorizacao de entrega para o chefe de operação
    if(isset($_GET['lista-autorizacao-veiculo'])){

        $id_missao = $_GET['id'];
        $dados['id_missao'] = $id_missao;

        $sql = mysqli_query($conn,"SELECT m.nome missao,v.placa,v.modelo,p.nome patrimonio,l.id,
                                          t.nome tipo_patrimonio,l.status 
                                   FROM lista_missao_veiculos l
                                          INNER JOIN missoes m ON m.id = l.id_missao
                                          INNER JOIN veiculos v ON v.id = l.id_veiculo
                                          INNER JOIN pertences p ON p.id = v.id_pertence
                                          INNER JOIN tipo_locados t ON t.id = v.id_tipo_patrimonio
                                    WHERE l.id_missao = '$id_missao'");
            $dados['lista'] = '';
            
        while($row = mysqli_fetch_assoc($sql)){

            if($row['status'] == 0){
                $btn_deletar = '<a href="#" class="btn-delete-lista-autorizacao" data-id="'.$row['id'].'" data-missao="'.$id_missao.'">
                                        <i class="fas fa-trash text-danger"></i>
                                </a>';
                $btn_adicionar = '<a href="#" class="btn-adicionar-lista-autorizacao" data-missao="'.$id_missao.'">
                                        <i class="fas fa-plus text-success"></i><i class="fas fa-car text-success"></i>
                                  </a>';

                    $sql_os = mysqli_query($conn,"SELECT id FROM ordem_servico_missoes
                                                  WHERE id_missao = '$id_missao'");
                    if(mysqli_num_rows($sql_os) <= 0){

                        $dados['autoriza'] = false;
                        $dados['btnImpressao'] = '<button type="button" class="btn btn-success" data-toggle="modal" data-target="#gerarOrdemServicoMissaoModal">Gerar Ordem Serviço</button>';
                    } else{

                        $dados['autoriza'] = true;
                        $dados['btnImpressao'] = '';

                    }                           
                
                
            }else{
                $btn_deletar = '';
                $btn_adicionar = '';
                $dados['autoriza'] = false;
                $dados['btnImpressao'] = '<a href="app/dirtrans/impressao/ordem_servico.php?id='.$id_missao.'" class="btn btn-warning" target="_blank">Imprimir</a>';
            }

            $dados['lista'] .= '<tr>
                                  <td>'.$row['placa'].'</td>
                                  <td>'.$row['modelo'].'</td>
                                  <td>'.$row['patrimonio'].'</td>
                                  <td>'.$row['tipo_patrimonio'].'</td>
                                  <input type="hidden" name="id[]" value="'.$row['id'].'">
                                  <td class="text-center">
                                    '.$btn_deletar.'
                                  </td>
                                </tr>';
            $dados['missao'] = $row['missao'];
        }   
            $dados['lista'] .= '<tr>
                                   <td></td>
                                   <td></td>
                                   <td></td>
                                   <td></td>
                                   <td class="text-center">
                                      '.$btn_adicionar.'
                                   </td>
                                </tr>';

        $sql = mysqli_query($conn,"SELECT descricao FROM descricao_autorizacao_veiculos
                                   WHERE id_missao = '$id_missao'");
        $row = mysqli_fetch_assoc($sql);

        $dados['descricao'] = !empty($row['descricao']) ? $row['descricao'] : '';

    }

    //Formulário de cadastramento da ordem de serviço
    if(isset($_POST['form-ordem-servico'])){

       $id_missao = $_POST['id_missao'];
       $numero_os = strtoupper($_POST['numero_os']);
       $objetivo_missao = strtoupper($_POST['objetivo_missao']);
       $data_inicio = $_POST['data_inicio'];
       $hora_inicio = $_POST['hora_inicio'];
       $local_apresentacao = strtoupper($_POST['local_apresentacao']);
       $referencia_doc = strtoupper($_POST['referencia_doc']);
       $solicitante = strtoupper($_POST['solicitante']);
       $observacao = strtoupper($_POST['observacao']);

       mysqli_query($conn,"INSERT INTO ordem_servico_missoes (id_missao,numero_ordem,objetivo,local_apresentacao,solicitante,data_inicio,horario,tipo_solicitacao,observacao) VALUES ('$id_missao','$numero_os','$objetivo_missao','$local_apresentacao','$solicitante','$data_inicio','$hora_inicio','$referencia_doc','$observacao')");

       $dados = $id_missao;

    }

    //Confirmação de usuário para autorização dos veículos
    if(isset($_GET['confirmacao-login-senha-autorizacao-veiculo'])){

        $code = $_GET['code'];
        $senha = $_GET['senha'];

        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,a.acesso,a.id_tela tela,id_super_usuario super,
                                          a.id_nivel_acesso,a.senha,a.id_status situacao 
                                   FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                   WHERE e.code = '$code' AND a.id_status = 1");

                if(mysqli_num_rows($sql) <= 0){
                    $dados = ['situacao'=>false];//verificação se o usuário existe ou não
                }else{
                    $row = mysqli_fetch_assoc($sql);

                    if(password_verify($senha, $row['senha'])){                                      

                        $dados = ['id_usuario'=>$row['id'],'situacao'=>true];//senha está ok
                    }else{

                        $dados = ['situacao'=>false];//senha errada
                    }
                }
    }

    //Formulário de autorização dos veículos para a chefia de transporte
    if(isset($_POST['form-autorizacao-veiculo-escolhido'])){

        $id_usuario_liberacao = $_POST['id_usuario'];
        $descricao = !empty($_POST['descricao']) ? $_POST['descricao'] : '';
        
        foreach ($_POST['id'] as $id_lista_missao_veiculo) {
            mysqli_query($conn,"UPDATE lista_missao_veiculos SET
                                       status = 1,
                                       id_usuario_liberacao = '$id_usuario_liberacao'
                                WHERE id = '$id_lista_missao_veiculo'");
        }

        if($descricao != ''){

            $sql = mysqli_query($conn,"SELECT id_missao FROM lista_missao_veiculos
                                       WHERE id = '".$_POST['id'][0]."'");
            $row = mysqli_fetch_assoc($sql);

            mysqli_query($conn,"INSERT INTO descricao_autorizacao_veiculos (id_missao,descricao) 
                                VALUES ('".$row['id_missao']."','$descricao')");

        }
    }

    //Lista de autorização do modal da missão distrans
    if(isset($_GET['autorizacao-veiculos-missao-distrans'])){

        $id_missao = $_GET['id_missao'];
        $id_usuario_liberacao = $_GET['id_usuario'];
        $descricao = $_GET['descricao'];
        
        mysqli_query($conn,"UPDATE lista_missao_veiculos SET
                                    status = 1,
                                    id_usuario_liberacao = '$id_usuario_liberacao'
                            WHERE id_missao = '$id_missao'");

        if(!empty($descricao)){
            mysqli_query($conn,"INSERT INTO descricao_autorizacao_veiculos (id_missao,descricao) 
                                VALUES ('$id_missao','$descricao')");
        }

    }

    //Deletar veículo da lista de autorização
    if(isset($_GET['delete-veiculo-lista-autorizacao'])){
        
        $id_lista_missao_veiculo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM lista_missao_veiculos WHERE id = '$id_lista_missao_veiculo'");
    }

    //Função de chamada da lista da missão distrans
    if(isset($_GET['lista-missao-distrans'])){

        $query = empty($_GET['pesquisa']) ? 'WHERE tipo_missao = 2 ORDER BY m.id DESC' : 'WHERE (m.nome LIKE "%'.$_GET['pesquisa'].'%" OR c.nome LIKE "%'.$_GET['pesquisa'].'%") AND tipo_missao = 2';

        $sql = mysqli_query($conn,"SELECT m.id,m.nome missao,m.status,m.created,c.nome cidade 
                                          FROM missoes m 
                                          INNER JOIN cidades c ON c.id = m.id_cidade 
                                   $query");

            $dados['lista_distrans'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $sql1 = mysqli_query($conn,"SELECT status FROM lista_missao_veiculos
                                        WHERE id_missao = '".$row['id']."'");
            if(mysqli_num_rows($sql1) <= 0){
                $status = 'Nenhum Veículo';
                $color = 'info';
            }else{
                $row1 = mysqli_fetch_assoc($sql1);

                if($row1['status'] == 0){
                    $status = 'Aguardando Autorização';
                    $color = 'warning';
                }else{
                    $status = 'Encaminhado';
                    $color = 'success';
                }
            }   

            $dados['lista_distrans'] .= '<tr>
                                            <td>'.$row['missao'].'</td>
                                            <td>'.$row['cidade'].'</td>
                                            <td class="text-center text-'.$color.'"><strong>'.$status.'</strong></td>
                                            <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                            <td class="text-center"><a href="#" class="btn btn-sm btn-info btn-visualizar-missao-distrans" data-id="'.$row['id'].'">VISUALIZAR</a></td>
                                        </tr>';

        }

    }

    //Select de preenchimento do modal cadastramento da missão distrans
    if(isset($_GET['select-preenchimento-modal-cad-missao'])){

        $sql = mysqli_query($conn,"SELECT * FROM cidades");
            $dados['cidade'] = '<option value="">Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['cidade'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

        $sql = mysqli_query($conn,"SELECT e.id,e.nome,p.nome posto FROM efetivos e
                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad");
            $dados['efetivo'] = '<option value="">Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['efetivo'] .= '<option value="'.$row['id'].'">'.$row['nome'].' - '.$row['posto'].'</option>';
        }

    }

    //formulário de cadastramento da missão da distrans
    if(isset($_POST['form-cad-missao-distrans'])){

        $id_cidade = $_POST['cidade'];
        $nome_missao = strtoupper($_POST['nome_missao']);
        $tipo_missao = 2;

        mysqli_query($conn,"INSERT INTO missoes (id_cidade,nome,status,ano,tipo_missao,id_usuario_sistema) 
                            VALUES ('$id_cidade','$nome_missao',0,'$ano','$tipo_missao','$id_usuario_sistema')");

        $dados = mysqli_insert_id($conn);
                            
    }

    //cadastrando efetivo da missão distrans
    if(isset($_GET['cad-efetivo-missao-distrans'])){

        $id_missao = $_GET['id_missao'];
        $id_efetivo = $_GET['id'];
        $id_tipo = $_GET['tipo'];

        //$dados = [$id_missao,$id_efetivo,$id_tipo];

        mysqli_query($conn,"INSERT INTO missao_efetivos (id_efetivo,id_missao,id_tipo) 
                            VALUES ('$id_efetivo','$id_missao','$id_tipo')");   
                            
        $dados = $id_missao;

    }

    //Função de chamada da lista de policiais da missão distrans
    if(isset($_GET['lista-escolhido-missao-distrans'])){

        $id_missao = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT m.id,e.nome efetivo,p.nome posto,t.nome tipo FROM missao_efetivos m
                                          INNER JOIN efetivos e ON e.id = m.id_efetivo
                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad
                                          INNER JOIN efetivo_tipos t ON t.id = m.id_tipo
                                   WHERE m.id_missao = '$id_missao'");
            $dados = '';
        while($row = mysqli_fetch_assoc($sql)){
            $nome = explode(" ",$row['efetivo']);
            $dados .= '<li>'.$row['posto'].' - '.$nome[0].' - '.$row['tipo'].' <a href="#" class="btn-excluir-efetivo" data-id="'.$row['id'].'" data-id_missao="'.$id_missao.'"><i class="fas fa-trash text-danger"></i></a></li>';
        }

    }

    //Exclusão de um policial da missão distrans
    if(isset($_GET['exluindo-policial-lista-escolhido'])){

        $id_missao_efetivo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM missao_efetivos WHERE id = '$id_missao_efetivo'");
    }

    //Modal de visualização dos detalhes da missão distrans
    if(isset($_GET['chamada-detalhes-missao-distrans'])){

        $id_missao = $_GET['id'];
        $existe_efetivo = false;
        $existe_veiculo = false;

        $sql = mysqli_query($conn,"SELECT m.id,m.nome missao,m.status,c.nome cidade
                                    FROM missoes m
                                          INNER JOIN cidades c On c.id = m.id_cidade
                                   WHERE m.id = '$id_missao'");
        $row = mysqli_fetch_assoc($sql);

        $status = $row['status'] == 0 ? 'AGUARDANDO' : 'ENCAMINHADO';

        $dados['missao'] = '<li><strong>Missão:</strong> <span class="text-danger">'.$row['missao'].'</span></li>
                            <li><strong>Cidade:</strong> <span class="text-danger">'.$row['cidade'].'</span></li>
                            <li><strong>Status:</strong> <span class="text-danger">'.$status.'</span></li>';

        $sql = mysqli_query($conn,"SELECT me.id,e.nome efetivo,et.nome tipo,pg.nome posto
                                   FROM missao_efetivos me
                                         INNER JOIN efetivos e ON e.id = me.id_efetivo
                                         INNER JOIN efetivo_tipos et ON et.id = me.id_tipo
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE me.id_missao = '$id_missao'");
            $dados['efetivo'] = '';

        if(mysqli_num_rows($sql) > 0){$existe_efetivo = true;}

        while($row = mysqli_fetch_assoc($sql)){

            $dados['efetivo'] .= '<li>'.$row['posto'].' - '.$row['efetivo'].' '.$row['tipo'].'
                                  <a href="#" class="btn-excluir-efetivo-modal-visualizar" data-id="'.$row['id'].'" data-id_missao="'.$id_missao.'"><i class="fas fa-trash text-danger"></i></a></li>';

            $dados['btn_add_efetivo'] = '<a href="#" class="btn-modal-visualizar-add-efetivo" data-id="'.$id_missao.'"><i class="fas fa-user-check text-success"></i></ul>';
        }

        $sql = mysqli_query($conn,"SELECT lmv.id,v.placa,v.modelo FROM lista_missao_veiculos lmv
                                          INNER JOIN veiculos v ON v.id = lmv.id_veiculo
                                   WHERE lmv.id_missao = '$id_missao'");
            $dados['veiculo'] = '';

        if(mysqli_num_rows($sql) > 0){$existe_veiculo = true;}

        while($row = mysqli_fetch_assoc($sql)){
            $dados['veiculo'] .= '<li>'.$row['placa'].' - '.$row['modelo'].'
                                  <a href="#" class="btn-excluir-veiculo-modal-visualizar" data-id="'.$row['id'].'" data-id_missao="'.$id_missao.'"><i class="fas fa-trash text-danger"></i></a></li>';
        }

        if($existe_efetivo && $existe_veiculo){
            $sql = mysqli_query($conn,"SELECT id FROM ordem_servico_missoes
                                       WHERE id_missao = '$id_missao'");
            if(mysqli_num_rows($sql) <= 0){
                $dados['btn_autorizar'] = '';
                $dados['btn_gerar_os'] = '<button type="button" class="btn btn-success btn-gerar-os-veiculo-missao" data-id="'.$id_missao.'">Gerar O.S</button>';
            }else{
                $dados['btn_gerar_os'] = '';

                $sql = mysqli_query($conn,"SELECT status FROM lista_missao_veiculos
                                           WHERE id_missao = '$id_missao'");
                $row = mysqli_fetch_assoc($sql);
                if($row['status'] == 1){
                    $dados['btn_autorizar'] = '<a href="app/dirtrans/impressao/ordem_servico.php?id='.$id_missao.'" class="btn btn-warning" target="_blank">Imprimir</a>';
                }else{
                    $dados['btn_autorizar'] = '<button type="button" class="btn btn-success btn-autorizar-veiculo-missao" data-id="'.$id_missao.'">Autorizar</button>';
                }                                
            }
            
        }

        $dados['btn_funcao'] = '<a href="#" class="btn-modal-visualizar-editar" data-id="'.$id_missao.'"><i class="fas fa-eye text-warning"></i></a> &nbsp;&nbsp;<a href="#" class="btn-modal-visualizar-excluir" data-id="'.$id_missao.'"><i class="fas fa-trash text-danger"></i></a>';
    }

    //Excluindo membro do efetivo da missão distrans
    if(isset($_GET['excluir-efetivo-lista-missao'])){
        $id_missao_efetivo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM missao_efetivos WHERE id = '$id_missao_efetivo'");

    }

    //botão de puxar dados para o formulário editar no modal missão distrans
    if(isset($_GET['btn-editar-missao-distrans'])){
        $id_missao = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT m.id id_missao,m.nome missao,c.id id_cidade
                                          FROM missoes m 
                                          INNER JOIN cidades c ON c.id = m.id_cidade
                                   WHERE m.id = '$id_missao'");
        $dados = mysqli_fetch_assoc($sql);

    }

    //Formulário de submissão do modal de editar missão distrans
    if(isset($_POST['form-editar-missao-distrans'])){

        $id_cidade = $_POST['cidade'];
        $nome_missao = $_POST['nome_missao'];
        $id_missao = $_POST['id_missao'];

        mysqli_query($conn,"UPDATE missoes SET
                                   id_cidade = '$id_cidade',
                                   nome = '$nome_missao'
                            WHERE id = '$id_missao'");

        $dados = $id_missao;

    }

    //Excluindo a missão distrans do modal de visualização
    if(isset($_GET['excluir-missao-modal-visualizar'])){
        $id_missao = $_GET['id'];

        mysqli_query($conn,"DELETE FROM missoes WHERE id = '$id_missao'");

    }

    //Excluir o veiculo da lista de veiculo da missão
    if(isset($_GET['excluir-veiculo-lista-missao'])){
        $id_lista_veiculo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM lista_missao_veiculos WHERE id = '$id_lista_veiculo'");

    }

    //########################################################################################################################//
    //######################################################### Criar Ordem de Serviço #######################################//
    //########################################################################################################################//

    


?>