<?php
    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');
      
    ////Formulário de cadastramento da ficha da locadora de veiculos eventuais
        if (isset($_POST['form-cadastrar-ficha-locacao'])) {
            // 1. Configura o MySQLi para lançar exceções em caso de erro
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $id_veiculo      = $_POST['id_veiculo'] ?? null;
            $id_os           = $_POST['id_os'] ?? null;
            $tipo_solic      = $_POST['tipo_solicitacao'] ?? null;
            $id_list_mv      = $_POST['id_list_mv'] ?? null;
            
            $locadora        = strtoupper(trim($_POST['locadora'] ?? ''));
            $data            = $_POST['data'] ?? date('Y-m-d');
            $hora            = $_POST['horario'] ?? date('H:i:s');
            $km_cadastrado   = (int)($_POST['km'] ?? 0); // Garantindo tipo inteiro
            $combustivel     = $_POST['combustivel'] ?? '';
            $observacao      = trim($_POST['observacao'] ?? '');
            $checklist       = !empty($_POST['checklist']) ? implode(",", $_POST['checklist']) : '';

            mysqli_begin_transaction($conn);

            try {
                if (!$id_veiculo) throw new Exception("Veículo não identificado.");
                // --- INÍCIO DA VALIDAÇÃO DE KM ---
                // 1. Busca o último registro de KM de chegada para este veículo
                $sqlCheck = "SELECT km_chegada FROM km_veiculos 
                             WHERE id_veiculo = ? 
                             ORDER BY id DESC LIMIT 1";
                
                $stmtCheck = mysqli_prepare($conn, $sqlCheck);
                mysqli_stmt_bind_param($stmtCheck, "i", $id_veiculo);
                mysqli_stmt_execute($stmtCheck);
                $resCheck = mysqli_stmt_get_result($stmtCheck);
                $ultimoRegistro = mysqli_fetch_assoc($resCheck);

                // 2. Se houver histórico e o KM atual for menor, lança exceção (o catch fará o rollback)
                if ($ultimoRegistro && $km_cadastrado < (int)$ultimoRegistro['km_chegada']) {
                    $kmAnterior = $ultimoRegistro['km_chegada'];
                    throw new Exception("Bloqueio de Odômetro: O KM inicial ($km_cadastrado) não pode ser menor que o último KM de chegada registrado ($kmAnterior).");
                }
                // --- FIM DA VALIDAÇÃO DE KM ---
                // 3. Query preparada para o INSERT
                $sql = "INSERT INTO locacao_entrada_veiculos 
                        (id_veiculo, locadora, data, hora, km, combustivel, checklist, observacao, id_usuario_sistema) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);                
                // "isssssssi"
                mysqli_stmt_bind_param($stmt, "isssssssi", 
                    $id_veiculo, 
                    $locadora, 
                    $data, 
                    $hora, 
                    $km_cadastrado, 
                    $combustivel, 
                    $checklist, 
                    $observacao, 
                    $id_usuario_sistema
                );

                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Falha ao gravar ficha de locação no banco de dados.");
                }

                mysqli_commit($conn);

                $dados = [
                    'situacao'   => true,
                    'mensagem'   => 'Ficha cadastrada com sucesso!',
                    'id_os'      => $id_os,
                    'tipo'       => $tipo_solic,
                    'id_veiculo' => $id_veiculo,
                    'id_list_mv' => $id_list_mv
                ];

            } catch (Exception $e) {
                mysqli_rollback($conn);
                $dados = [
                    'situacao' => false,
                    'mensagem' => $e->getMessage() // Removemos o prefixo genérico para exibir o erro do throw diretamente
                ];
            }
        }
//############################################################################################################################################
//############################################################################################################################################
//################################################## lista de veículos pagamento individual #############################################
//############################################################################################################################################
    //Lista do modal de pagamento individual de veículo
    /**
 * Define qual botão exibir e se a linha deve ser ocultada (d-none)
 */
    function obterBotaoEAcaoVeiculo($conn, $veiculo) {
        $idVeiculo = $veiculo['id_veiculo'];
        $idTipo = $veiculo['id_tipo_patrimonio'];
        
        // Dados para o JSON (Novo padrão solicitado)
        $dadosJson = htmlspecialchars(json_encode([
            'id_veiculo' => $idVeiculo,
            'tipo' => $idTipo,
            'modelo' => $veiculo['modelo']
        ]), ENT_QUOTES, 'UTF-8');

        // 1. Verifica KM (Se está na rua)
        $stmtKm = mysqli_prepare($conn, "SELECT km_chegada FROM km_veiculos WHERE id_veiculo = ? ORDER BY id DESC LIMIT 1");
        mysqli_stmt_bind_param($stmtKm, "i", $idVeiculo);
        mysqli_stmt_execute($stmtKm);
        $resKm = mysqli_stmt_get_result($stmtKm);
        $km = mysqli_fetch_assoc($resKm);
        
        $dnone = ($km && empty($km['km_chegada'])) ? 'd-none' : '';

        // 2. Define Botão (Fixa ou Eventual)
        if ($idTipo == 2) { // Eventual
            $stmtLoc = mysqli_prepare($conn, "SELECT devolucao FROM locacao_entrada_veiculos WHERE id_veiculo = ? ORDER BY id DESC LIMIT 1");
            mysqli_stmt_bind_param($stmtLoc, "i", $idVeiculo);
            mysqli_stmt_execute($stmtLoc);
            $resLoc = mysqli_stmt_get_result($stmtLoc);
            $loc = mysqli_fetch_assoc($resLoc);

            if (!$loc || $loc['devolucao'] == 1) {
                $btn = "<a href='#' class='btn btn-warning btn-cad-ficha-locadora' data-dados='{$dadosJson}'>Ficha</a>";
                return ['btn' => $btn, 'dnone' => $dnone];
            }
        }

        // Botão padrão (Pagar)
        $btn = "<a href='#' class='btn btn-success btn-pag-individual' data-dados='{$dadosJson}'>Pagar</a>";
        return ['btn' => $btn, 'dnone' => $dnone];
    }

    /**
     * Verifica sinistros ativos
     */
    function obterStatusSinistro($conn, $idVeiculo) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM sinistros WHERE id_veiculo = ? AND situacao = 0 LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $idVeiculo);
        mysqli_stmt_execute($stmt);
        
        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
            return "<a href='#' class='btn-modal-detalhe-sinistro text-info' data-id='{$idVeiculo}'>Detalhe</a>";
        }
        return "<span class='text-warning'>Não</span>";
    }
//=========================================================================================================================================================
    if (isset($_GET['lista-pagamento-veiculos'])) {
        $pesquisa = $_GET['pesquisa'] ?? '';
        
        // Construção da Query Segura
        $sqlBase = "SELECT v.id AS id_veiculo, v.placa, v.modelo, t.nome AS tipo_locacao, 
                        p.nome AS pertence, c.nome AS categoria, v.id_tipo_patrimonio, v.abastecimento 
                    FROM veiculos v
                    INNER JOIN tipo_locados t ON t.id = v.id_tipo_patrimonio
                    INNER JOIN pertences p ON p.id = v.id_pertence
                    INNER JOIN categorias c ON c.id = v.id_categoria
                    WHERE v.id_status = 1";

        if (!empty($pesquisa)) {
            $sqlBase .= " AND (v.placa LIKE ? OR v.modelo LIKE ? OR c.nome LIKE ?)";
            $stmt = mysqli_prepare($conn, $sqlBase . " ORDER BY v.modelo ASC");
            $term = "%$pesquisa%";
            mysqli_stmt_bind_param($stmt, "sss", $term, $term, $term);
        } else {
            $stmt = mysqli_prepare($conn, $sqlBase . " ORDER BY v.modelo ASC");
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $html = '';

        if (mysqli_num_rows($result) <= 0) {
            $html = '<tr class="text-danger"><td colspan="8" class="text-center">VEÍCULO INATIVO OU NÃO ENCONTRADO</td></tr>';
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                // Configurações de exibição
                $configAcao = obterBotaoEAcaoVeiculo($conn, $row);
                $sinistro   = obterStatusSinistro($conn, $row['id_veiculo']);
                
                $classeLocacao = ($row['id_tipo_patrimonio'] == 2) ? 'text-warning' : 'text-info';
                $labelLocacao  = ($row['id_tipo_patrimonio'] == 2) ? 'Eventual' : 'Fixa';

                $html .= "
                    <tr class='{$configAcao['dnone']}'>
                        <td>{$row['modelo']} - {$row['placa']}</td>
                        <td class='d-none d-md-table-cell'>{$row['pertence']}</td>
                        <td class='d-none d-md-table-cell {$classeLocacao}'>{$labelLocacao}</td>
                        <td class='d-none d-md-table-cell'>{$row['categoria']}</td>
                        <td class='d-none d-md-table-cell'>{$row['abastecimento']}</td>
                        <td class='d-none d-md-table-cell'>{$sinistro}</td>
                        <td class='text-center'>{$configAcao['btn']}</td>
                    </tr>";
            }
        }
        $dados['lista'] = $html;
    }    
    //#######################################################################################
    if(isset($_GET['detalhe-sinistro-veiculo'])){
        $id_veiculo = $_GET['id'];
        $sql = mysqli_query($conn,"SELECT sinistro FROM sinistros
                                    WHERE id_veiculo = '$id_veiculo'");
        $row = mysqli_fetch_assoc($sql);
        $dados = $row['sinistro'];
    }
    //################################################################################################################
    //####################################  Devolução de Veículos ####################################################
    //################################################################################################################
    //Lista de devolução de pagamento dos veículos
    if (isset($_GET['lista-devolucao-veiculos'])) {
        $pesquisa = $_GET['pesquisa'] ?? '';
        $dados['lista'] = '';

        // Query Base Protegida
        $sqlBase = "SELECT v.id as id_veiculo, v.placa, v.modelo, v.id_tipo_patrimonio,
                        km.id as id_km, km.id_deslocamento, km.created as data_saida 
                    FROM km_veiculos km
                    INNER JOIN veiculos v ON v.id = km.id_veiculo
                    WHERE km.km_chegada IS NULL";

        if (!empty($pesquisa)) {
            $sqlBase .= " AND (v.placa LIKE ? OR v.modelo LIKE ?)";
            $stmt = mysqli_prepare($conn, $sqlBase . " ORDER BY km.id DESC");
            $term = "%$pesquisa%";
            mysqli_stmt_bind_param($stmt, "ss", $term, $term);
        } else {
            $stmt = mysqli_prepare($conn, $sqlBase . " ORDER BY km.id DESC");
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            // 1. Resolve Ficha e Missão
            $detalhes = obterDetalhesMissao($conn, $row);
            $ficha = ($row['id_tipo_patrimonio'] != 1);

            // 2. Verifica Checklist (Separado para clareza)
            $stmtCheck = mysqli_prepare($conn, "SELECT cm.id FROM checklist_motoristas cm 
                INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista 
                WHERE mm.id_km_veiculo = ? LIMIT 1");
            mysqli_stmt_bind_param($stmtCheck, "i", $row['id_km']);
            mysqli_stmt_execute($stmtCheck);
            $hasChecklist = mysqli_num_rows(mysqli_stmt_get_result($stmtCheck)) > 0;
            
            $statusChecklist = $hasChecklist 
                ? '<span class="badge badge-info">EFETUADO</span>' 
                : '<span class="badge badge-warning">AGUARDANDO</span>';

            // 3. Prepara JSON para o Botão (Clean Code)
            $payload = [
                'id' => $row['id_km'],
                'id_veiculo' => $row['id_veiculo'],
                'ficha' => $ficha,
                'id_os' => $detalhes['id_os']
            ];
            $jsonDados = htmlspecialchars(json_encode($payload), ENT_QUOTES, 'UTF-8');

            // 4. Monta a linha (Template)
            $dataSaida = date('d/m/Y H:i', strtotime($row['data_saida']));
            
            $dados['lista'] .= "
                <tr>
                    <td><strong>{$row['modelo']}</strong><br><h6>{$row['placa']}</h6></td>
                    <td class='d-none d-md-table-cell'>{$statusChecklist}</td> 
                    <td class='d-none d-md-table-cell'>{$detalhes['deslocamento']}</td> 
                    <td class='d-none d-md-table-cell'>{$detalhes['missao']}</td>
                    <td class='d-none d-md-table-cell'>{$dataSaida}</td>
                    <td class='text-center'>
                        <a href='#' class='btn btn-warning btn-devolucao-veiculo' data-dados='{$jsonDados}'>
                            Devolução
                        </a> 
                    </td>
                </tr>";
        }
    }
//=========================================================================================================================
   /**
 * Determina o nome do deslocamento, a missão e o ID da OS baseados no tipo.
 */
    function obterDetalhesMissao($conn, $row) {
        $id_km = $row['id_km'];
        $id_veiculo = $row['id_veiculo'];
        $data_saida = $row['data_saida'];
        
        $retorno = [
            'deslocamento' => 'NÃO IDENTIFICADO',
            'missao' => 'SEM INFORMAÇÕES',
            'id_os' => ''
        ];

        switch ($row['id_deslocamento']) {
            case 1: // SERVIÇO ORDINÁRIO
                $retorno['deslocamento'] = 'SERVIÇO ORDINÁRIO';
                $stmt = mysqli_prepare($conn, "SELECT d.nome FROM missao_motoristas mm 
                    INNER JOIN efetivos e ON e.id = mm.id_efetivo 
                    INNER JOIN diretorias d ON d.id = e.id_diretoria 
                    WHERE mm.id_km_veiculo = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "i", $id_km);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $retorno['missao'] = $res['nome'] ?? 'GERAL';
                break;

            case 2: // ORDEM DE SERVIÇO
                $data_formatada = date('Y-m-d', strtotime($data_saida));
                $stmt = mysqli_prepare($conn, "SELECT os.id, os.numero_ordem, os.created, c.nome as cidade 
                    FROM missao_motoristas mm
                    INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                    INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                    INNER JOIN cidades c ON c.id = os.id_cidade
                    WHERE mm.id_km_veiculo = ? AND lmvo.id_veiculo = ? AND lmvo.data = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "iis", $id_km, $id_veiculo, $data_formatada);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

                if ($res) {
                    $retorno['deslocamento'] = "DT/{$res['numero_ordem']}/" . date('Y', strtotime($res['created']));
                    $retorno['missao'] = strtoupper($res['cidade']);
                    $retorno['id_os'] = $res['id'];
                } else {
                    $retorno['deslocamento'] = "ORDEM SERVIÇO " . date('d/m/Y', strtotime($data_saida));
                    $retorno['missao'] = "{$id_km} {$id_veiculo} {$data_formatada}PASSAGEM CARGA";
                }
                break;

            case 3: $retorno['deslocamento'] = 'OFICINA'; $retorno['missao'] = 'MANUTENÇÃO'; break;
            
            case 4: case 6: // OUTROS / LOCADORA
                $retorno['deslocamento'] = ($row['id_deslocamento'] == 4) ? 'OUTROS' : 'LOCADORA';
                $stmt = mysqli_prepare($conn, "SELECT observacao FROM observacao_veiculos WHERE id_km_veiculo = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "i", $id_km);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $retorno['missao'] = !empty($res['observacao']) ? strtoupper($res['observacao']) : 'MANUTENÇÃO';
                break;

            case 5: // EMPRÉSTIMO
                $retorno['deslocamento'] = 'EMPRÉSTIMO';
                $stmt = mysqli_prepare($conn, "SELECT le.nome FROM emprestimo_veiculos ev 
                    INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo 
                    WHERE id_km_veiculo = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "i", $id_km);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $retorno['missao'] = $res['nome'] ?? 'EMPRÉSTIMO';
                break;
        }
        return $retorno;
    }
//==============================================================================================================================================
          
//#######################################################################
    //função de listagem do select deslocamento para lista de pagamento de veiculos
    function listadeslocamentoSelectPagamentoIndividual($conn){
        $sql1 = mysqli_query($conn,"SELECT id,nome FROM deslocamento_veiculos");
        $select = '<select name="deslocamento" class="form-control" required>
                    <option value="">Selecione</options>';
        while($row1 = mysqli_fetch_assoc($sql1)){
            $select .= '<option value="'.$row1['id'].'">'.$row1['nome'].'</option>';
          }
          $select .= '</select>';
        return $select;
    } 
    //Function list numbering gyroflex form paying car
    function numeracaoGiroflex($conn){
        $sql = mysqli_query($conn,"SELECT * FROM giroflexs");
         $select = '<select name="giroflex" class="form-control">
                    <option value="">SEM GIROFLEX</options>';
        while($row = mysqli_fetch_assoc($sql)){
            $select .= '<option value="'.$row['id'].'">'.$row['numeracao'].'</option>';
        }
        $select .= '</select>';
      return $select;
    }
    //Selecionando uma OS para o pagamento do veiculo
    if(isset($_GET['selecionar-os-pagamento-veiculo'])){
        $sql = mysqli_query($conn,"SELECT id,numero_ordem FROM ordem_servicos
                                   WHERE status IN(0,1) AND YEAR(created) = '".date('Y')."' ORDER BY id DESC");
            $dados = '<select class="form-control" id="select_os">';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<option value="'.$row['id'].'">Dt-'.$row['numero_ordem'].'/'.date('Y').'</option>';
        }
            $dados .= '</select>';
    }
    //#######################################################################
    //Dados veículo para preenchimento do modal de pagamento individual do veículo
   /*if(isset($_GET['dados-preenchimento-pag-individual'])){
        $id_veiculo = $_GET['id'];
        $sql = mysqli_query($conn,"SELECT * FROM veiculos
                                   WHERE id = '$id_veiculo'"); 
        $dados['lista'] = '';
        while($row = mysqli_fetch_assoc($sql)){
            $sql_km = mysqli_query($conn,"SELECT km_saida,km_chegada FROM km_veiculos
                                          WHERE id_veiculo = '".$row['id']."'
                                          ORDER BY id DESC LIMIT 1");
            if(mysqli_num_rows($sql_km) <= 0){
                $km = '';
                if($row['id_tipo_patrimonio'] == 2){
                    $sql_ficha = mysqli_query($conn,"SELECT km FROM locacao_entrada_veiculos
                                                     WHERE id_veiculo = '$id_veiculo'");
                    $row_ficha = mysqli_fetch_assoc($sql_ficha);
                        $km = $row_ficha['km'];
                }
            }else{
                $row_km = mysqli_fetch_assoc($sql_km);
                $km = $row_km['km_chegada'];
                    if($row_km['km_saida'] == 0){
                        if($row['id_tipo_patrimonio'] == 2){
                            $sql_ficha = mysqli_query($conn,"SELECT km FROM locacao_entrada_veiculos
                                                             WHERE id_veiculo = '$id_veiculo'");
                            $row_ficha = mysqli_fetch_assoc($sql_ficha);
                                $km = $row_ficha['km'];
                        }
                    }
            }
            $sql_sisnistro = mysqli_query($conn,"SELECT * FROM sinistros 
                                                 WHERE id_veiculo = '$id_veiculo'
                                                 AND situacao = 0");
                if(mysqli_num_rows($sql_sisnistro) <= 0){
                    $sinistro = '<h6><strong>Não Possui</strong></h6>';
                }else{
                    $sinistro = '<h6><strong>Possui</strong></h6>';
                }
            $dados['lista'] .= '<div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Placa:</label>
                                        <h6><strong>'.$row['placa'].'</strong></h6>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Modelo:</label>
                                        <h6><strong>'.$row['modelo'].'</strong></h6>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Abastecimento:</label>
                                        <h6><strong>'.$row['abastecimento'].'</strong></h6>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Sinistro:</label>
                                              '.$sinistro.'
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label>Km Saída:</label>
                                        <input type="text" class="form-control" name="km_saida" value="'.$km.'" required>
                                        <input type="hidden" name="id_veiculo" value="'.$id_veiculo.'">
                                    </div>
                                    <div class="form-group col-md-3">
                                       <label>Deslocamento:</label>';
              $dados['lista'] .= listadeslocamentoSelectPagamentoIndividual($conn);            
              $dados['lista'] .= '</div>
                                    <div class="form-group col-md-4">
                                       <label>Motorista:</label>
                                       <input type="text" id="nome-lista-motorista" class="form-control" placeholder="Matrícula ou Nome">
                                       <input type="hidden" id="lista-motorista" name="efetivo">
                                       <div class="list-group" id="lista-busca-motorista-os"></div>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Giroflex:</label>';
              $dados['lista'] .= numeracaoGiroflex($conn);                                
              $dados['lista'] .= '</div>
                                    <div class="form-group col-md-12 d-none" id="lista-observacao">
                                        <label>Observação:</label>
                                        <input type="text" class="form-control" id="obs-pagamento-individual" name="observacao">
                                    </div>
                               </div>';
         }        
    }*/

if (isset($_GET['dados-preenchimento-pag-individual'])) {
    // 1. INFRASTRUCTURE LAYER: Sanitização e Captura Estrita do ID
    $id_veiculo = intval($_GET['id']);
    $dados['lista'] = '';

    // 2. DOMAIN LAYER: Consulta Preparada e Segura de Veículos
    $stmt_veiculo = mysqli_prepare($conn, "SELECT id, placa, modelo, abastecimento, id_tipo_patrimonio FROM veiculos WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt_veiculo, "i", $id_veiculo);
    mysqli_stmt_execute($stmt_veiculo);
    $res_veiculo = mysqli_stmt_get_result($stmt_veiculo);

    while ($row = mysqli_fetch_assoc($res_veiculo)) {
        $km = '';

        // 3. REPOSITORY LAYER: Busca otimizada do último KM cadastrado
        $stmt_km = mysqli_prepare($conn, "SELECT km_saida, km_chegada FROM km_veiculos WHERE id_veiculo = ? ORDER BY id DESC LIMIT 1");
        mysqli_stmt_bind_param($stmt_km, "i", $row['id']);
        mysqli_stmt_execute($stmt_km);
        $res_km = mysqli_stmt_get_result($stmt_km);

        if (mysqli_num_rows($res_km) <= 0) {
            // Se não houver KM cadastrado, verifica tipo de patrimônio locado
            if (intval($row['id_tipo_patrimonio']) === 2) {
                $km = obterKmFichaLocacao($conn, $id_veiculo);
            }
        } else {
            $row_km = mysqli_fetch_assoc($res_km);
            $km = $row_km['km_chegada'];

            // Defesa de integridade: se a saída foi zero, busca na ficha de locação inicial
            if (intval($row_km['km_saida']) === 0 && intval($row['id_tipo_patrimonio']) === 2) {
                $km = obterKmFichaLocacao($conn, $id_veiculo);
            }
        }
        mysqli_stmt_close($stmt_km);

        // 4. BUSINESS RULE: Verificação de Sinistros Ativos (Regulação de Danos)
        $stmt_sinistro = mysqli_prepare($conn, "SELECT id FROM sinistros WHERE id_veiculo = ? AND situacao = 0 LIMIT 1");
        mysqli_stmt_bind_param($stmt_sinistro, "i", $id_veiculo);
        mysqli_stmt_execute($stmt_sinistro);
        $res_sinistro = mysqli_stmt_get_result($stmt_sinistro);

        if (mysqli_num_rows($res_sinistro) <= 0) {
            $sinistroBadge = '<span class="label label-success" style="padding: 6px 12px; font-weight: 700; border-radius: 4px; display: inline-block;">NÃO POSSUI</span>';
        } else {
            $sinistroBadge = '<span class="label label-danger animated pulse infinite" style="padding: 6px 12px; font-weight: 700; border-radius: 4px; display: inline-block;">POSSUI RESTRIÇÃO</span>';
        }
        mysqli_stmt_close($stmt_sinistro);

        // 5. PRESENTATION LAYER: Geração de Grid Executivo para o Modal de Pagamento
        $dados['lista'] .= '
            <div style="background: #ffffff; padding: 20px; border-radius: 8px; border: 1px solid #eef2f7;">
                <div class="row" style="margin-bottom: 20px; background: #fafbfe; padding: 15px 5px; border-radius: 6px; border: 1px solid #f1f4f9;">
                    <div class="col-xs-6 col-sm-3" style="margin-bottom: 10px;">
                        <label style="color: #718096; font-weight: 600; font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 4px;">Placa</label>
                        <span style="font-size: 15px; font-weight: 700; color: #1e3c72; font-family: monospace;">' . htmlspecialchars($row['placa']) . '</span>
                    </div>
                    <div class="col-xs-6 col-sm-3" style="margin-bottom: 10px;">
                        <label style="color: #718096; font-weight: 600; font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 4px;">Modelo</label>
                        <span style="font-size: 14px; font-weight: 700; color: #2d3748;">' . htmlspecialchars($row['modelo']) . '</span>
                    </div>
                    <div class="col-xs-6 col-sm-3" style="margin-bottom: 10px;">
                        <label style="color: #718096; font-weight: 600; font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 4px;">Abastecimento</label>
                        <span style="font-size: 14px; font-weight: 700; color: #2d3748;">' . htmlspecialchars($row['abastecimento']) . '</span>
                    </div>
                    <div class="col-xs-6 col-sm-3" style="margin-bottom: 10px;">
                        <label style="color: #718096; font-weight: 600; font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 4px;">Status de Sinistro</label>
                        <div>' . $sinistroBadge . '</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12 col-sm-3 style="margin-bottom: 15px;">
                        <label style="color: #4a5568; font-weight: 600; font-size: 12px; margin-bottom: 6px; display: block;">KM de Saída atual <span style="color:#e53e3e;">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="km_saida" value="' . htmlspecialchars($km) . '" style="height: 40px; font-weight: 700; border-color: #cbd5e0; text-align: center;" required>
                            <span class="input-group-addon" style="background: #edf2f7; font-weight: 600; font-size: 11px;">KM</span>
                        </div>
                        <input type="hidden" name="id_veiculo" value="' . $id_veiculo . '">
                    </div>
                    
                    <div class="col-xs-12 col-sm-4" style="margin-bottom: 15px;">
                        <label style="color: #4a5568; font-weight: 600; font-size: 12px; margin-bottom: 6px; display: block;">Percurso de Deslocamento <span style="color:#e53e3e;">*</span></label>
                        ' . listadeslocamentoSelectPagamentoIndividual($conn) . '
                    </div>

                    <div class="col-xs-12 col-sm-5" style="margin-bottom: 15px;">
                        <label style="color: #4a5568; font-weight: 600; font-size: 12px; margin-bottom: 6px; display: block;">Motorista Designado <span style="color:#e53e3e;">*</span></label>
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background: #ffffff; border-color: #cbd5e0;"><i class="fa fa-user"></i></span>
                            <input type="text" id="nome-lista-motorista" class="form-control" placeholder="Digite Matrícula ou Nome..." style="height: 40px; border-color: #cbd5e0;">
                        </div>
                        <input type="hidden" id="lista-motorista" name="efetivo">
                        <div class="list-group" id="lista-busca-motorista-os" style="margin-top: 2px; position: absolute; width: 91%; z-index: 10; box-shadow: 0 4px 10px rgba(0,0,0,0.1);"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12 col-sm-4" style="margin-bottom: 15px;">
                        <label style="color: #4a5568; font-weight: 600; font-size: 12px; margin-bottom: 6px; display: block;">Equipamento Giroflex</label>
                        ' . numeracaoGiroflex($conn) . '
                    </div>

                    <div class="col-xs-12 col-sm-8 d-none" id="lista-observacao" style="margin-bottom: 5px;">
                        <label style="color: #4a5568; font-weight: 600; font-size: 12px; margin-bottom: 6px; display: block;">Notas / Observações Administrativas</label>
                        <input type="text" class="form-control" id="obs-pagamento-individual" name="observacao" placeholder="Insira notas de rodagem adicionais se houver..." style="height: 40px; border-color: #cbd5e0;">
                    </div>
                </div>
            </div>';
    }
    mysqli_stmt_close($stmt_veiculo);
}
/**
 * Helper de Domínio: Encapsula a query secundária da tabela locacao_entrada_veiculos
 * Mantém o princípio Single Responsibility Principle (SRP)
 */
function obterKmFichaLocacao($conn, $id_veiculo) {
    $stmt = mysqli_prepare($conn, "SELECT km FROM locacao_entrada_veiculos WHERE id_veiculo = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $id_veiculo);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    return $row['km'] ?? '';
}
    //Get do nome motorista para preencher na lista de pagamento individual do veículo
    if(isset($_GET['nome-motorista-pagamento-individual'])){
        $id_efetivo =$_GET['efetivo'];
        $sql = mysqli_query($conn,"SELECT e.nome,pg.nome grad FROM efetivos e 
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                  WHERE e.id = '$id_efetivo'");
        $row = mysqli_fetch_assoc($sql);
        $nome = explode(' ',$row['nome']);
        $dados = $nome[0].' '.$nome[1];
    }
    //Dados para preenchimento do modal de devolução do veículo
    if(isset($_GET['dados-preenchimento-dev-individual'])){
        $id_km_veiculo = $_GET['id'];
        $sql = mysqli_query($conn,"SELECT km.id,km.km_chegada,km.km_saida,e.nome efetivo,v.id id_veiculo,pg.sigla,
                                        v.placa,v.modelo,d.nome deslocamento,km.id_deslocamento,e.id id_efetivo,
                                        km.created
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
                        $sql1 = mysqli_query($conn,"SELECT os.id,os.numero_ordem,os.created,c.nome cidade FROM missao_motoristas mm
                                                       INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                                                       INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                       INNER JOIN cidades c ON c.id = os.id_cidade
                                                WHERE mm.id_km_veiculo = '$id_km_veiculo' AND 
                                                lmvo.id_veiculo = '".$row['id_veiculo']."' AND lmvo.data = '".date('Y-m-d',strtotime($row['created']))."'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-6">
                                                    <i class="fas fa-folder-open text-muted me-2"></i> <small class="text-muted">Detalhes:</small>
                                                    <h6><strong>DT-'.$row1['numero_ordem'].'/'.date('Y').'</strong></h6>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <i class="fas fa-map-marker-alt text-muted me-2"></i> <small class="text-muted">Cidade:</small>
                                                    <h6><strong>'.$row1['cidade'].'</strong></h6>
                                                </div>';
                        break;
                    case 3:
                        $detalheDeslocamento = '';
                        break;
                    case 4:
                        $sql1 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '$id_km_veiculo'");
                         if(mysqli_num_rows($sql1) <= 0){
                            $detalheDeslocamento = '<div class="form-group col-md-12">
                                                        <i class="fas fa-book text-muted me-2"></i> <small class="text-muted">Detalhes:</small>
                                                        <h6><strong>SEM INFORMAÇÕES</strong></h6>
                                                    </div>';
                         }else{
                            $row1 = mysqli_fetch_assoc($sql1);
                            $detalheDeslocamento = '<div class="form-group col-md-12">
                                                        <i class="fas fa-book text-muted me-2"></i> <small class="text-muted">Detalhes:</small>
                                                        <h6><strong>'.$row1['observacao'].'</strong></h6>
                                                    </div>';
                         }
                         break;
                    case 5:
                        $sql1 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                           INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                    WHERE ev.id_km_veiculo = '$id_km_veiculo'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-6">
                                                    <i class="fas fa-book text-muted me-2"></i> <small class="text-muted">Detalhes:</small>
                                                    <h6><strong>'.$row1['nome'].'</strong></h6>
                                                </div>
                                                <div class="form-group col-md-6">
                                                </div>';
                        break;
                    case 6:
                            $sql1 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '$id_km_veiculo'");
                            $row1 = mysqli_fetch_assoc($sql1);
                           $detalheDeslocamento = '<div class="form-group col-md-12">
                                                    <i class="fas fa-file-signature text-muted me-2"></i> <small class="text-muted">Detalhes:</small>
                                                    <h6><strong>'.$row1['observacao'].'</strong></h6>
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
        $dados['lista'] = '
                  <div class="card border-light mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label><i class="fas fa-file-signature text-muted me-2"></i> <small class="text-muted">Placa:</small></label>
                                <h5><strong>'.$row['placa'].'</strong></h5>
                            </div>
                            <div class="form-group col-md-6">
                                <label><i class="fas fa-car text-muted me-2"></i> <small class="text-muted">Modelo:</small></label>
                                <h6><strong>'.$row['modelo'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-6">
                                <label><i class="fas fa-route text-muted me-2"></i> <small class="text-muted">Deslocamento:</small></label>                                
                                <h6><strong>'.$row['deslocamento'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-6">
                                <label><i class="fas fa-user text-muted me-2"></i> <small class="text-muted">Motorista:</small></label>
                                <h6><strong>'.formatarNomeMilitar(motorista($conn,$row['id_efetivo'])).'<br><small class="text-muted"><i class="fas fa-phone me-1"></i> '.$telefone.' 
                                   </small></strong>
                                </h6>
                            </div>
                            '.$detalheDeslocamento.'
                        </div>
                    </div>
                  </div>

                  <div class="card border-light mb-4 shadow-sm">
                    <div class="card-body">
                       <div class="form-row">                          
                            <div class="form-group col-md-4">
                                <label><i class="fas fa-road text-muted me-2"></i> <small class="text-muted">km Saída:</small></label>
                                <h6><strong>'.$row['km_saida'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-4">
                                <label><i class="fas fa-podcast text-muted me-2"></i> <small class="text-muted">Giroflex:</small></label>
                                <h6><strong>'.$giroflex.'</strong></h6>
                            </div>
                            <div class="form-group col-md-4">
                                <label><i class="fas fa-car-side text-muted me-2"></i> <small class="text-muted">km Chegada:</small></label>
                                <input type="text" class="form-control" name="km_chegada" required>
                                <input type="hidden" name="id_km_veiculo" value="'.$row['id'].'">
                            </div>
                       </div>
                    </div>
                  </div>';

        $dados['btn'] = '<div class="d-flex flex-row mb-3">
                             <div class="p-2"><a href="#" class="btn btn-sm btn-edit-modal-devolucao" data-id="'.$row['id'].'"><i class="fas fa-pen text-warning"></i></a></div>
                             <div class="p-2"><a href="#" class="btn btn-sm btn-del-modal-devolucao" data-id="'.$row['id'].'"><i class="fas fa-trash text-danger"></i></a></div>
                          </div>';
    }
//Editar Devolução do veículo
if(isset($_GET['editar-modal-devolucao'])){
    $id_km_veiculo = $_GET['id'];
        $sql = mysqli_query($conn,"SELECT km.id,km.km_chegada,km.km_saida,e.nome efetivo,v.id id_veiculo,pg.sigla,
                                        v.placa,v.modelo,d.nome deslocamento,km.id_deslocamento,
                                        e.id id_efetivo,o.observacao,o.id id_observacao,ev.id id_emprestimo
                                    FROM km_veiculos km
                                        INNER JOIN veiculos v On v.id = km.id_veiculo
                                        INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                        INNER JOIN missao_motoristas m ON km.id = m.id_km_veiculo
                                        INNER JOIN efetivos e ON e.id = m.id_efetivo
                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                        LEFT JOIN observacao_veiculos o ON o.id_km_veiculo = km.id
                                        LEFT JOIN emprestimo_veiculos ev ON ev.id_km_veiculo = km.id
                                    WHERE km.id = '$id_km_veiculo'");
        $row = mysqli_fetch_assoc($sql);
        $dados = $row;
        $dados['motorista'] = $row['sigla'].' - '.$row['efetivo'];
        $sql0 = mysqli_query($conn,"SELECT g.id,g.numeracao FROM giroflex_pagamentos gp
                                          INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                                    WHERE gp.id_km_veiculo = '$id_km_veiculo'");
            if(mysqli_num_rows($sql0) <= 0){
                $giroflex = 'SEM GIROFLEX';
                $sql1 = mysqli_query($conn,"SELECT * FROM giroflexs");
                    $dados['select_giroflex'] = '<option value="">SEM GIROFLEX</option>';
                while($row1 = mysqli_fetch_assoc($sql1)){
                    $dados['select_giroflex'] .= '<option value="'.$row1['id'].'">'.$row1['numeracao'].'</option>';
                }
            }else{
                $row0 = mysqli_fetch_assoc($sql0);
            $sql1 = mysqli_query($conn,"SELECT * FROM giroflexs");
                 $dados['select_giroflex'] = '<option value="'.$row0['id'].'">'.$row0['numeracao'].'</option>
                                              <option value="">SEM GIROFLEX</option>';
               while($row1 = mysqli_fetch_assoc($sql1)){
                 $dados['select_giroflex'] .= '<option value="'.$row1['id'].'">'.$row1['numeracao'].'</option>';
               }
            }  
            switch ($row['id_deslocamento']) {
                case 2:
                    $sql = mysqli_query($conn,"SELECT km.id_veiculo,mm.id_efetivo,date(km.created) data FROM km_veiculos km 
                                                      INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                               WHERE km.id = '$id_km_veiculo'");
                    $row = mysqli_fetch_assoc($sql);
                    $sql = mysqli_query($conn,"SELECT id FROM lista_motorista_veiculo_os
                                               WHERE id_veiculo = '".$row['id_veiculo']."' AND id_efetivo = '".$row['id_efetivo']."'
                                               AND data = '".$row['data']."'");
                    $row = mysqli_fetch_assoc($sql);
                    $dados['id_lista_mot_vei_os'] = $row['id'];
                    break;
            }
}
//#############################################################################
if(isset($_POST['form-editar-devolucao-veiculo'])){
    $id_km = $_POST['id_km'];
    $deslocamento = $_POST['deslocamento'];
    $km_saida = $_POST['km_saida'];
    $giroflex = $_POST['giroflex'];
        mysqli_query($conn,"UPDATE km_veiculos SET
                                   km_saida = '$km_saida'
                            WHERE id = '$id_km'");
        if(!empty($giroflex)){
            mysqli_query($conn,"INSERT INTO giroflex_pagamentos (id_km_veiculo,id_giroflex) 
                                       VALUES ('$id_km','$giroflex')");
        }else{
            $sql = mysqli_query($conn,"SELECT id FROM giroflex_pagamentos
                                       WHERE id_km_veiculo = '$id_km'");
             if(mysqli_num_rows($sql) > 0){
                mysqli_query($conn,"DELETE FROM giroflex_pagamentos WHERE id_km_veiculo = '$id_km'");
             }
        }
}
//##################################################################################################
if(isset($_GET['excluir-devolucao-veiculo'])){
    $id_km_veiculo = $_GET['id'];
    $sql = mysqli_query($conn,"SELECT mm.id FROM missao_motoristas mm
                                      INNER JOIN checklist_motoristas cm 
                                      ON cm.id_missao_motorista = mm.id
                               WHERE mm.id_km_veiculo = '$id_km_veiculo'");
    if(mysqli_num_rows($sql) > 0){
        $dados = true;
    }else{
        $dados = false;
        mysqli_query($conn,"DELETE FROM km_veiculos WHERE id = '$id_km_veiculo'");
    }
}  
//Detalhando relato de problema do veículo
    if(isset($_GET['mostrar-relato-problema-veiculo'])){
        $id_km = $_GET['id'];
        $sql = mysqli_query($conn,"SELECT * FROM descricao_problema_veiculos
                                WHERE id_km_veiculo = '$id_km'
                                AND situacao = 0");
            if(mysqli_num_rows($sql) <= 0){
                $dados = 'Sem Registro';
            }else{
                $row = mysqli_fetch_assoc($sql);
                $dados = date('d/m/Y',strtotime($row['created'])).' - '.$row['descricao'];
            }    
    }  

//Formulário de pagamento de veículo individual
    if(isset($_POST['form-pagamento-individual-veiculo'])){
        $id_veiculo = $_POST['id_veiculo'];
        $id_os = $_POST['id_os'];
        $efetivo = $_POST['efetivo'];
        $km_saida = $_POST['km_saida'];
        $deslocamento = $_POST['deslocamento'];
        $observacao = $_POST['observacao'];
        $local_emprestimo = $_POST['local_emprestimo'];
        $giroflex = $_POST['giroflex'];
        $data = date('Y-m-d');       
        $dados = []; 
        //$dados = [$id_veiculo,$id_os,$efetivo,$km_saida,$deslocamento,$observacao,$loca_emprestimo];
        if(!empty($efetivo) && !empty($km_saida) && !empty($deslocamento)){
            
            mysqli_begin_transaction($conn);

            try {
                // 1. Insert principal: KM Veículos
                $query_km = "INSERT INTO km_veiculos (id_veiculo, id_deslocamento, km_saida) 
                            VALUES ('$id_veiculo', '$deslocamento', '$km_saida')";
                if (!mysqli_query($conn, $query_km)) throw new Exception("Erro ao inserir KM");
                
                $id_km_veiculo = mysqli_insert_id($conn);

                // 2. Condicional: Ordem de Serviço
                if (!empty($id_os)) {
                    $query_list = "INSERT INTO lista_motorista_veiculo_os (id_os, id_veiculo, id_efetivo, data) 
                                VALUES ('$id_os', '$id_veiculo', '$efetivo', '$data')";
                    if (!mysqli_query($conn, $query_list)) throw new Exception("Erro na lista de motorista");

                    $query_pag = "INSERT INTO pagamento_veiculo_os (id_km_veiculo, id_os) 
                                VALUES ('$id_km_veiculo', '$id_os')";
                    if (!mysqli_query($conn, $query_pag)) throw new Exception("Erro no pagamento");
                }

                // 3. Missão Motoristas
                $query_missao = "INSERT INTO missao_motoristas (id_efetivo, id_km_veiculo) 
                                VALUES ('$efetivo', '$id_km_veiculo')";
                if (!mysqli_query($conn, $query_missao)) throw new Exception("Erro na missão");

                // 4. Observação (respeitando as quebras de linha que discutimos)
                if (!empty($observacao)) {
                    $query_obs = "INSERT INTO observacao_veiculos (id_km_veiculo, observacao) 
                                VALUES ('$id_km_veiculo', '$observacao')";
                    if (!mysqli_query($conn, $query_obs)) throw new Exception("Erro na observação");
                }

                // 5. Empréstimo
                if (!empty($local_emprestimo)) {
                    $query_emp = "INSERT INTO emprestimo_veiculos (id_km_veiculo, id_local_emprestimo) 
                                VALUES ('$id_km_veiculo', '$local_emprestimo')";
                    if (!mysqli_query($conn, $query_emp)) throw new Exception("Erro no empréstimo");
                }

                // 6. Giroflex
                if (!empty($giroflex)) {
                    $query_gir = "INSERT INTO giroflex_pagamentos (id_km_veiculo, id_giroflex) 
                                VALUES ('$id_km_veiculo', '$giroflex')";
                    if (!mysqli_query($conn, $query_gir)) throw new Exception("Erro no giroflex");
                }

                // Se chegou aqui sem erros, confirma tudo no banco
                mysqli_commit($conn);

                $dados['status'] = 'success';
                $dados['message'] = 'Pagamento realizado com sucesso!';
                $dados['id_km'] = $id_km_veiculo;

            } catch (Exception $e) {
                // Se algo deu errado, desfaz tudo que foi feito nesta tentativa
                mysqli_rollback($conn);
                $dados['status'] = 'error';
                $dados['message'] = $e->getMessage();
            }

        } else {
            $dados['status'] = 'error';
            $dados['message'] = 'Campos obrigatórios (Efetivo, KM Saída ou Deslocamento) não preenchidos.';
        }
    }
//##############################################################################
    function contarDigitosNumero($n) {
        return strlen((string)abs((int)$n));
    }

if(isset($_POST['form-devolucao-individual-veiculo'])){
        $id_os = $_POST['id_os'];
        $id_km_veiculo = $_POST['id_km_veiculo'];
        $km_chegada = $_POST['km_chegada'];
        
        $km = false;
        $giroflex = false;
        $erro_trigger = ""; 

        // 1. Busca KM de saída e a data de criação
        $stmt = mysqli_prepare($conn, "SELECT km_saida, created FROM km_veiculos WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_km_veiculo);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        
        if ($row) {
            $km_saida = $row['km_saida'];
            $data_criacao = $row['created'];

            // 2. Invoca a validação das regras de negócio do Domínio
            $validacaoKm = verificarRegrasControleKm($data_criacao, $km_saida, $km_chegada);

            if (!$validacaoKm['valido']) {
                if ($validacaoKm['mensagem'] === 'km_menor') {
                    $km = true;
                } else {
                    $erro_trigger = $validacaoKm['mensagem'];
                }
            }

            // 3. Se passou nas validações, prossegue
            if (!$km && empty($erro_trigger)) {
                
                // Verifica Giroflex
                $stmtG = mysqli_prepare($conn, "SELECT id FROM giroflex_pagamentos WHERE id_km_veiculo = ?");
                mysqli_stmt_bind_param($stmtG, "i", $id_km_veiculo);
                mysqli_stmt_execute($stmtG);
                if(mysqli_num_rows(mysqli_stmt_get_result($stmtG)) > 0){
                    $giroflex = true;
                }

                // 4. Executa o UPDATE limpando os dígitos textuais indesejados
                $km_chegada_sanitizado = (int)$km_chegada;
                
                $stmtUp = mysqli_prepare($conn, "UPDATE km_veiculos SET km_chegada = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmtUp, "ii", $km_chegada_sanitizado, $id_km_veiculo);

                if(!mysqli_stmt_execute($stmtUp)){
                    $erro_trigger = mysqli_stmt_error($stmtUp);
                    error_log("Erro de Trigger na Devolução: " . $erro_trigger);
                }
            }
        }

        // Retorna a resposta limpa sem a chave 'cont'
        $dados = [
            'km' => $km, 
            'giroflex' => $giroflex, 
            'erro_trigger' => $erro_trigger
        ];
    }
//###############################################   
/**
 * Domínio - Regra de Negócio de Quilometragem Progressiva (Máx 1500 km por dia)
 * @return array ['valido' => bool, 'mensagem' => string]
 */
    function verificarRegrasControleKm(string $createdStr, mixed $kmSaidaStr, mixed $kmChegadaStr): array {
        // Força a conversão para inteiros para garantir a precisão matemática
        $kmSaida = (int)$kmSaidaStr;
        $kmChegada = (int)$kmChegadaStr;

        if ($kmChegada < $kmSaida) {
            return ['valido' => false, 'mensagem' => 'km_menor'];
        }

        // 1. CÁLCULO DO TEMPO
        $dataSaida = new DateTime($createdStr);
        $dataChegada = new DateTime(); // Data/hora atual do retorno
        $intervalo = $dataSaida->diff($dataChegada);
        
        // Pegamos o total de dias corridos
        $diasPassados = $intervalo->days;
        $kmRodado = $kmChegada - $kmSaida;

        // 2. CÁLCULO DINÂMICO DO LIMITE MATEMÁTICO
        // Se rodou no mesmo dia (0 dias), o fator multiplicador assume 1 dia inteiro para permitir até 1500km.
        // Se passou de 1 dia, usamos a quantidade real de dias.
        $diasParaCalculo = ($diasPassados == 0) ? 1 : $diasPassados;
        $limiteMaximoPermitido = $diasParaCalculo * 1500;

        // 3. VALIDAÇÃO DA REGRA PROGRESSIVA
        if ($kmRodado > $limiteMaximoPermitido) {
            // Monta um texto explicativo amigável para o operador do sistema
            $tempoTexto = ($diasPassados == 0) ? "menos de 1 dia" : "{$diasPassados} dias";
            
            return [
                'valido' => false, 
                'mensagem' => "Alerta de segurança: O veículo rodou {$kmRodado} km em {$tempoTexto}. Baseado no limite de 1500 km por dia, o máximo permitido para este período seria {$limiteMaximoPermitido} km."
            ];
        }

        return [
            'valido' => true, 
            'mensagem' => 'Sucesso'
        ];
    }
//#############################################################################
    if(isset($_POST['form-devolucao-individual-veiculo-km-acima'])){

        $id_km_veiculo = $_POST['id_km_veiculo'];
        $km_chegada = $_POST['km_chegada'];

        mysqli_query($conn,"UPDATE km_veiculos SET
                                   km_chegada = '$km_chegada'
                            WHERE id = '$id_km_veiculo'");

    }
    //Pegando o nome da locadora da entrada da ficha
    if(isset($_GET['dados-locadora-veiculo-entrada'])){
        $id_veiculo = $_GET['id'];
        $sql = mysqli_query($conn,"SELECT id,locadora,data,hora,km FROM locacao_entrada_veiculos
                                   WHERE id_veiculo = '$id_veiculo' 
                                   ORDER BY id DESC LIMIT 1");
        $row = mysqli_fetch_assoc($sql);
        $dados = ['id'=>$row['id'],
                  'locadora'=>$row['locadora'],
                  'data'=>$row['data'],
                  'hora'=>$row['hora'],
                  'km'=>$row['km']
                ];
    } 
    //Formulário de cadastro na devolução da ficha da locadora 
    if(isset($_POST['form-devolucao-ficha-locacao'])){
        $id_locacao_entrada = $_POST['id_locacao_entrada'];
        $id_km_veiculo = $_POST['id_km_veiculo'];
        $combustivel = $_POST['combustivel'];
        $data = $_POST['data'];
        $km = $_POST['km'];
        $observacao = $_POST['observacao'];
        $checklist = empty($_POST['checklist']) ? '' : implode(",",$_POST['checklist']);
        $hora = $_POST['horario'];
        mysqli_query($conn,"INSERT INTO locacao_saida_veiculos (id_locacao_entrada,data,hora,km,combustivel,checklist,observacao,id_usuario_sistema)
                                   VALUES ('$id_locacao_entrada','$data','$hora','$km','$combustivel','$checklist','$observacao','$id_usuario_sistema')");
        mysqli_query($conn,"UPDATE km_veiculos SET
                                   km_chegada = '$km' 
                            WHERE id = '$id_km_veiculo'");
        $sql = mysqli_query($conn,"SELECT id_veiculo FROM locacao_entrada_veiculos
                                   WHERE id = '$id_locacao_entrada'");
        $row = mysqli_fetch_assoc($sql);
        mysqli_query($conn,"UPDATE veiculos SET
                                   id_status = 2
                            WHERE id = '".$row['id_veiculo']."'");
        mysqli_query($conn,"UPDATE locacao_entrada_veiculos SET
                                   devolucao = 1
                            WHERE id = '$id_locacao_entrada'");
    }
    //Lista do selec do local para carreegamento do modal de pagamento individual
    if(isset($_GET['lista-select-local-pagamento-individual'])){
        $sql = mysqli_query($conn,"SELECT * FROM local_emprestimos");
        while($row = mysqli_fetch_assoc($sql)){
            $dados[] = $row;
        }
    }
//########################################################################################################################//
//######################################################### Criar Ordem de Serviço #######################################//
//########################################################################################################################//
//Verificação de inicialização do sistema
    if(isset($_GET['verificar-msg-inicio-sistema'])){
        $dados = $_SESSION['PRIMEIRO_ACESSO'] ? true : false;
    }
//Destroi de inicialização do sistema
    if(isset($_GET['destroi-msg-inicio-sistema'])){
       $dados = $_SESSION['PRIMEIRO_ACESSO'] = false;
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
//###############################################################################################################################
//Pesquisando motorista
    if(isset($_GET['selecionar-motorista-atrelar-veiculo'])){
        $id_os = $_GET['id'];
        $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.nome posto,pg.sigla FROM efetivos e
                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                WHERE id_posto_grad > 6 ORDER BY pg.id,e.nome ASC");        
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
            $dados .= '<option value="'.$row['id'].'" class="'.$dnone.'">'.$row['sigla'].' - '.$row['nome'].'</option>';
        }
        $dados .= '</select>';
    }
    //Lista das Ordens de Serviços cadastradas
    
//##############################################################################################################################
//###########################################  TELA PRINCIPAL DA VISUALIZAÇÃO ORDEM DE SERVIÇO #################################
//##############################################################################################################################
//################################################################################################################
//###################################   TUDO ORDEM DE SERVIÇO    #################################################
//################################################################################################################
/**
     * Retorna a configuração de cor e texto do status da OS
     */
    function getStatusFormatado($statusId) {
        $config = [
            0 => ['classe' => 'text-warning', 'label' => '<span class="badge badge-warning">AGUARDANDO</span>'],
            1 => ['classe' => 'text-info',    'label' => '<span class="badge badge-info">ANDAMENTO</span>'],
            2 => ['classe' => 'text-success', 'label' => '<span class="badge badge-success">REALIZADA</span>']
        ];

        $res = $config[$statusId] ?? ['classe' => 'text-danger', 'label' => 'ENCERRADA'];
        return "<span class='{$res['classe']}'>{$res['label']}</span>";
    }

    /**
     * Define a cor da data de término baseada no prazo
     */
    function getCorPrazo($dataFim) {
        if (empty($dataFim) || $dataFim == '0000-00-00') return '';

        $hoje = new DateTime('today');
        $fim  = new DateTime($dataFim);

        if ($hoje == $fim) return 'text-warning'; // Vence hoje
        if ($hoje > $fim)  return 'text-danger';  // Atrasado
        return 'text-success'; // No prazo
    }

    /**
     * Busca as ordens de serviço com filtros
     */
    function buscarOrdensServico($conn, $pesquisa = '') {
        $dados = [];
        
        if (empty($pesquisa)) {
            $sql = "SELECT * FROM ordem_servicos WHERE status IN(0,1) ORDER BY status, id DESC";
            $stmt = mysqli_prepare($conn, $sql);
        } else {
            $sql = "SELECT * FROM ordem_servicos 
                    WHERE (numero_ordem LIKE ? OR solicitante LIKE ?) 
                    ORDER BY id DESC";
            $stmt = mysqli_prepare($conn, $sql);
            $term = "%$pesquisa%";
            mysqli_stmt_bind_param($stmt, "ss", $term, $term);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        while ($row = mysqli_fetch_assoc($result)) {
            $dados[] = $row;
        }
        return $dados;
    }
    //========================================================================================================================
    if (isset($_GET['lista-ordem-servico'])) {
            $termoPesquisa = $_GET['pesquisa'] ?? '';
            $ordens = buscarOrdensServico($conn, $termoPesquisa);
            
            $htmlLista = '';

            foreach ($ordens as $os) {
                // Formatação de Dados
                $statusHtml = getStatusFormatado($os['status']);
                $classeCor  = getCorPrazo($os['data_fim']);
                
                $anoCriacao = date('Y', strtotime($os['created']));
                $dataInicio = date('d/m/Y', strtotime($os['data_inicio']));
                
                $dataFimFormatada = ($os['data_fim'] == '0000-00-00' || empty($os['data_fim'])) 
                    ? 'INDEFINIDA' 
                    : date('d/m/Y', strtotime($os['data_fim']));

                // Construção da Linha (Template)
                $htmlLista .= "
                    <tr>
                        <td class='text-left'>DT-{$os['numero_ordem']}/{$anoCriacao}</td>
                        <td>{$statusHtml}</td>
                        <td class='text-center d-none d-md-table-cell'>{$os['solicitante']}</td>
                        <td class='text-center d-none d-md-table-cell'>{$dataInicio}</td>
                        <td class='text-center d-none d-md-table-cell {$classeCor}'>{$dataFimFormatada}</td>
                        <td class='text-center'>
                            <a href='#' class='btn btn-primary btn-sm btn-icon icon-left btn-visual' data-id='{$os['id']}'>
                                <i class='fas fa-eye'></i> Visualizar
                            </a>
                        </td>
                    </tr>";
            }
            
            $dados['lista'] = $htmlLista;
    }

    //Visualizar dados para o modal de visualização da ordem de serviço
    if(isset($_GET['visualizar-ordem-servico'])){
            $id_os = $_GET['id'];

            $sql = mysqli_query($conn,"SELECT * FROM ordem_servicos
                                    WHERE id = '$id_os'");
            $row = mysqli_fetch_assoc($sql);
            $dados = $row;
            $dados['numero_ordem'] = 'DT-'.$row['numero_ordem'].'/'.date('Y',strtotime($row['created']));
            $dados['data_fim'] = $row['data_fim'] == '0000-00-00' ? 'Não Determinada' : $row['data_fim'];
            $dados['horario_saida'] = $row['horario_saida'] == '00:00:00' ? 'Não Determinado' : $row['horario_saida'];
            $dados['horario_fim'] = $row['horario_fim'] == '00:00:00' ? 'Não Determinado' : $row['horario_fim'];
            $dados['local_apresentacao'] = $row['local_apresentacao'] == '' ? 'Não Informado' : $row['local_apresentacao'];
            $dados['voo_inicio'] = $row['voo_inicio'] == '' ? 'Não Informado' : $row['voo_inicio'];
            $dados['voo_fim'] = $row['voo_fim'] == '' ? 'Não Informado' : $row['voo_fim'];
            $dados['coordenador'] = $row['coordenador'] == '' ? 'Não Informado' : $row['coordenador'];
            $dados['observacao'] = $row['observacao'] == '' ? 'Sem Informações' : $row['observacao'];  
            $dados['cidade'] = nomeCidade($conn,$row['id_cidade']);          

    }/* visualizar-ordem-servico */
    //===========================================================================
    function nomeCidade($conn,$idCidade){
        $sql = mysqli_query($conn,"SELECT nome FROM cidades
                                   WHERE id = '$idCidade'");
        $row = mysqli_fetch_assoc($sql);

        return $row['nome'];
    }

    //Excluir motorista veiculo da lista da ordem de serviço
    if(isset($_GET['excluir-motorista-veiculo-os'])){
        $id_km = $_GET['id'];
        mysqli_query($conn,"DELETE FROM km_veiculos WHERE id = '$id_km'");
    }
//############################################################################################################################################################### 
   
//############################################################################################################################################################### 
    //Verifica se o veículo que locado eventual já tem a ficha da locadora preenchida
    if(isset($_GET['verifica-locacao-eventual-veiculo'])){
        $id_veiculo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT v.id,v.id_tipo_patrimonio,l.nome FROM veiculos v
                                          INNER JOIN locadoras l ON l.id = v.locadora
                                   WHERE v.id = '$id_veiculo'");
        $row = mysqli_fetch_assoc($sql);
        $dados = $row['nome'];
    }
//###############################################################################################################################################################   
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
                $posto_nome = '<a href="#" class="btn btn-sm btn-success btn-add-motorista" data-id="'.$row['id_km'].'" data-id_os="'.$_GET['id'].'">Adicionar</a>';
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
    //Buscando os dados para pagar o veículo dentro do modal visualizar ordem de serviço
    /**
     * Define o input de KM para veículos de frota fixa
     */
    function obterBotaoKmFixa($conn, $idVeiculo, $idEfetivo, $idOs) {
        $sql = "SELECT id, km_saida, km_chegada FROM km_veiculos 
                WHERE id_veiculo = ? ORDER BY id DESC LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idVeiculo);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);

        $name = "km_chegada[{$idVeiculo}][{$idEfetivo}]";

        if (!$row) {
            return "<input type='number' class='form-control' name='{$name}'><input type='hidden' value='{$idOs}'>";
        }

        if (!empty($row['km_chegada'])) {
            return "<input type='number' class='form-control' name='{$name}' value='{$row['km_chegada']}'><input type='hidden' value='{$idOs}'>";
        }

        // Caso o veículo ainda esteja na rua (sem KM de chegada registrado)
        return "<input type='number' class='form-control' name='{$name}' value='{$row['km_saida']}' disabled>
                <input type='hidden' name='id_km' value='{$row['id']}'>";
    }
    /**
     * Define o botão ou input para veículos de locação eventual
     */
    function obterBotaoLocacao($conn, $idVeiculo, $idEfetivo, $idOs, $idListaMv) {
        $sql = "SELECT id, km, devolucao FROM locacao_entrada_veiculos 
                WHERE id_veiculo = ? ORDER BY id DESC LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idVeiculo);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);

        $payload = [
            'id_veiculo' => $idVeiculo,
            'id_os'      => $idOs,
            'tipo'       => 3,
            'id_list_mv' => $idListaMv
        ];

        $jsonDados = htmlspecialchars(json_encode($payload), ENT_QUOTES, 'UTF-8');

        $btnFicha = "<a href='#' class='btn btn-warning btn-cad-ficha-locadora' 
                        data-dados='{$jsonDados}'>Preencher Ficha</a>";

        if (!$row || $row['devolucao'] == 1) {
            return $btnFicha;
        }

        $name = "km_chegada[{$idVeiculo}][{$idEfetivo}]";

        return "<input type='number' class='form-control' name='{$name}' value='{$row['km']}'>
                <input type='hidden' value='{$idOs}'>";
    }
    //==========================================================================================================
    
    if (isset($_GET['buscar-dados-pagar-veiculo-os'])) {
        // Verifica se o parâmetro 'buscar-dados-pagar-veiculo-os' foi enviado via GET        
        $idOs = $_GET['id'];
        $idListaMv = $_GET['id-lista-mv'];
        
        $sql = "SELECT v.placa, v.modelo, e.nome AS efetivo, pg.sigla, v.abastecimento,
                    v.id_tipo_patrimonio, lmvo.id_veiculo, lmvo.id_efetivo 
                FROM lista_motorista_veiculo_os lmvo
                INNER JOIN veiculos v ON v.id = lmvo.id_veiculo
                INNER JOIN efetivos e ON e.id = lmvo.id_efetivo
                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                WHERE lmvo.id = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idListaMv);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $html = '';

        $row = mysqli_fetch_assoc($result);
            // 1. Define tipo de locação
            $tipoLocacao = ($row['id_tipo_patrimonio'] == 2) ? 'Eventual' : 'Fixa';

            // 2. Define o componente de ação (Input KM ou Botão Ficha)
            if ($row['id_tipo_patrimonio'] == 2) {
                $btnAcao = obterBotaoLocacao($conn, $row['id_veiculo'], $row['id_efetivo'], $idOs, $idListaMv);
            } else {
                $btnAcao = obterBotaoKmFixa($conn, $row['id_veiculo'], $row['id_efetivo'], $idOs);
            }

            // 3. Verifica Sinistro (Simplificado com Query Direta)
            $sqlSinistro = "SELECT id FROM sinistros WHERE id_veiculo = ? AND situacao = 0 LIMIT 1";
            $stmtS = mysqli_prepare($conn, $sqlSinistro);
            mysqli_stmt_bind_param($stmtS, "i", $row['id_veiculo']);
            mysqli_stmt_execute($stmtS);
            $temSinistro = mysqli_num_rows(mysqli_stmt_get_result($stmtS)) > 0;
            $labelSinistro = $temSinistro ? 'Sim' : 'Não';

            // 4. Formata o nome do militar (usando a lógica que criamos antes)
            $nomeMilitar = "{$row['sigla']} - " . formatarNomeMilitar($row['efetivo']);

            // 5. Gera a linha da tabela
            $html .= "
                <tr>                    
                    <td class='text-center'>{$btnAcao}</td>
                    <td>" . selectGiroflex($conn) . "</td>
                </tr>";
        
        $dados['html'] = $html;
        $dados['dados'] = [
            'nome'=>$nomeMilitar,
            'veiculo'=>($row['placa'].' '.$row['modelo']),
            'abastecimento'=>$row['abastecimento'],
            'sinistro'=>$labelSinistro
        ]; 
    }
//############################################################################################################
    function selectGiroflex($conn){
        $sql = mysqli_query($conn,"SELECT * FROM giroflexs");
        $select = '<select class="form-control" name="giroflex">
                    <option value="">SEM GIROFLEX</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $select .= '<option value="'.$row['id'].'">'.$row['numeracao'].'</option>';
        }
        $select .= '</select>';
        return $select;
    }
//=====================================================================================================================
   //Formulário de pagamaneto do veículo dentro do modal de pagar veículo na orde de serviço
   
     if (isset($_POST['form-pagar-veiculo-os'])) { //$dados = $_POST;
        // 1. Configura o MySQLi para lançar exceções automaticamente em caso de erro de query
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $id_os = $_POST['id_os'] ?? null;
        $giroflex = $_POST['giroflex'] ?? null;
        $id_km_existente = $_POST['id_km'] ?? null;

        mysqli_begin_transaction($conn);

        try {
            if (!$id_os) throw new Exception("ID da Ordem de Serviço não informado.");

            // CENÁRIO 1: O KM já existe
            if (empty($_POST['km_chegada']) && !empty($id_km_existente)) {
                $sqlPag = "INSERT INTO pagamento_veiculo_os (id_km_veiculo, id_os) VALUES (?, ?)";
                $stmtPag = mysqli_prepare($conn, $sqlPag);
                if (!mysqli_stmt_execute($stmtPag, [$id_km_existente, $id_os])) {
                    throw new Exception("Falha ao registrar pagamento para KM existente.");
                }
            } 
            
            // CENÁRIO 2: Novo registro de KM
            else if (!empty($_POST['km_chegada'])) {
                foreach ($_POST['km_chegada'] as $id_veiculo => $efetivos) {
                    foreach ($efetivos as $id_efetivo => $km_valor) {
                        
                        if (empty($id_veiculo) || empty($id_efetivo) || empty($km_valor)) continue;

                        // 1. Inserir KM do Veículo
                        $sqlKm = "INSERT INTO km_veiculos (id_veiculo, id_deslocamento, km_saida) VALUES (?, 2, ?)";
                        $stmtKm = mysqli_prepare($conn, $sqlKm);
                        mysqli_stmt_bind_param($stmtKm, "is", $id_veiculo, $km_valor);
                        if (!mysqli_stmt_execute($stmtKm)) {
                            throw new Exception("Erro ao inserir KM do veículo (Placa ID: $id_veiculo).");
                        }
                        $id_km_gerado = mysqli_insert_id($conn);

                        // 2. Vincular Motorista
                        $sqlMot = "INSERT INTO missao_motoristas (id_efetivo, id_km_veiculo) VALUES (?, ?)";
                        $stmtMot = mysqli_prepare($conn, $sqlMot);
                        mysqli_stmt_bind_param($stmtMot, "ii", $id_efetivo, $id_km_gerado);
                        if (!mysqli_stmt_execute($stmtMot)) {
                            throw new Exception("Erro ao vincular motorista (ID: $id_efetivo) à missão.");
                        }

                        // 3. Registrar Pagamento
                        $sqlPag = "INSERT INTO pagamento_veiculo_os (id_km_veiculo, id_os) VALUES (?, ?)";
                        $stmtPag = mysqli_prepare($conn, $sqlPag);
                        mysqli_stmt_bind_param($stmtPag, "ii", $id_km_gerado, $id_os);
                        if (!mysqli_stmt_execute($stmtPag)) {
                            throw new Exception("Erro ao vincular o pagamento à Ordem de Serviço.");
                        }

                        // 4. Giroflex
                        if (!empty($giroflex)) {
                            $sqlGiro = "INSERT INTO giroflex_pagamentos (id_km_veiculo, id_giroflex) VALUES (?, ?)";
                            $stmtGiro = mysqli_prepare($conn, $sqlGiro);
                            mysqli_stmt_bind_param($stmtGiro, "ii", $id_km_gerado, $giroflex);
                            if (!mysqli_stmt_execute($stmtGiro)) {
                                throw new Exception("Erro ao registrar uso do Giroflex.");
                            }
                        }
                    }
                }
            }

            // 5. Atualizar Status da OS
            $sqlStatus = "UPDATE ordem_servicos SET status = 1 WHERE id = ?";
            $stmtStatus = mysqli_prepare($conn, $sqlStatus);
            mysqli_stmt_bind_param($stmtStatus, "i", $id_os);
            if (!mysqli_stmt_execute($stmtStatus)) {
                throw new Exception("Erro ao atualizar status da Ordem de Serviço.");
            }

            mysqli_commit($conn);
            $dados = ['situacao' => true, 'mensagem' => 'Pagamento realizado com sucesso!'];

        } catch (Exception $e) {
            mysqli_rollback($conn);
            // Retorna a mensagem específica da exceção lançada
            $dados = [
                'situacao' => false, 
                'mensagem' => 'Falha na Operação: ' . $e->getMessage()
            ];
        }
    }
//###################################################################################################################################################################
//Busca automatica do motorista dentro da modal de busca motorista
    /*if(isset($_GET['busca-automatica-motorista'])){
       $pesquisa = $_GET['pesquisa'];
       $sql = mysqli_query($conn,"SELECT e.id,e.nome,e.code,pg.nome grad,pg.sigla FROM efetivos e
                                         INNER JOIN acessos a ON a.efetivo_id = e.id
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                  WHERE a.id_status = 1 AND (e.code LIKE '%$pesquisa%' OR
                                  e.nome LIKE '%$pesquisa%')");
            $dados = '';
       while($row = mysqli_fetch_assoc($sql)){ 
            $sql0 = mysqli_query($conn,"SELECT vencimento_cnh FROM efetivo_detalhes
                                       WHERE id_efetivo = '".$row['id']."'");
                $not_pay = 0;
            if(mysqli_num_rows($sql0) > 0){
                $row0 = mysqli_fetch_assoc($sql0);
                $date_current = strtotime(date('Y-m-d'));
                $date_sistem = strtotime($row0['vencimento_cnh']);
                $data_acres_30 = strtotime('+30 day',$date_sistem);
                $not_pay = $data_acres_30 <= $date_current ? 1 : 2;//1 se estiver vencida a habilitação
            }
            $dados .= '<a href="#" class="list-group-item list-group-item-action btn-escolha-motorista" data-id="'.$row['id'].'" data-not-pay="'.$not_pay.'">'.$row['code'].' - '.$row['sigla'].' '.$row['nome'].'
                       </a>';
       }
    }*/
/**
 * Sistema CMG - Busca Automática de Motoristas
 * Padrão: Clean Architecture | DDD | High Performance Query
 */
if (isset($_GET['busca-automatica-motorista'])) {
    header('Content-Type: application/json');
    
    $pesquisa = filter_input(INPUT_GET, 'pesquisa', FILTER_SANITIZE_SPECIAL_CHARS);
    $escola_id = (int)$_SESSION['usuarioEscola']; // Contexto de isolamento
    
    // 1. System Design: Single Query Strategy (JOIN para evitar N+1)
    // Buscamos dados do efetivo, graduação e detalhes da CNH em uma única viagem ao banco
    $sql = "SELECT e.id, e.nome, e.code, pg.sigla, ed.vencimento_cnh, a.id_status
            FROM efetivos e
            INNER JOIN acessos a ON a.efetivo_id = e.id
            INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
            LEFT JOIN efetivo_detalhes ed ON ed.id_efetivo = e.id
            WHERE (e.code LIKE ? OR e.nome LIKE ?)
            LIMIT 10";

    $stmt = mysqli_prepare($conn, $sql);
    $termo = "%$pesquisa%";
    mysqli_stmt_bind_param($stmt, "ss", $termo, $termo);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $html = '';
    $data_hoje = new DateTime();

    while ($row = mysqli_fetch_assoc($result)) {
        
        // 2. Regra de Domínio: Validação de CNH (Lógica de Negócio)
        $not_pay = 0; // 0: Sem info, 1: Vencida, 2: Ok
        if (!empty($row['vencimento_cnh'])) {
            $vencimento = new DateTime($row['vencimento_cnh']);
            // Adiciona carência de 30 dias conforme CTB
            $vencimento_com_carencia = clone $vencimento;
            $vencimento_com_carencia->modify('+30 days');

            $not_pay = ($vencimento_com_carencia <= $data_hoje) ? 1 : 2;
        }

        // 3. UI/UX: Definição de Estados Visuais
        // Se id_status for 1 (Ativo), cor padrão, senão perigo (Bloqueado)
        $status_cor = ($row['id_status'] == 1) ? 'info' : 'danger';
        $is_disabled = ($row['id_status'] != 1) ? 'disabled' : '';
        
        // Alerta visual de CNH vencida
        $alerta_cnh = ($not_pay === 1) ? ' <span class="label label-danger text-danger"><strong>CNH-VENCIDA</strong></span>' : '';
        $alerta_inativo = ($row['id_status'] == 2) ? ' <span class="label label-danger text-danger"><strong>INATIVO</strong></span>' : '';

        // Montagem da Camada de Apresentação
        $nome_formatado = mb_strtoupper($row['sigla'] . ' ' . $row['nome'], 'UTF-8');
        
        $impedimento = ($row['id_status'] != 1 || $not_pay === 1);
        
        $html .= '
            <a href="#" 
               class="list-group-item list-group-item-action btn-escolha-motorista text-'.$status_cor.' '.$is_disabled.'" 
               data-id="'.$row['id'].'" 
               data-not-pay="'.$not_pay.'"
               style="border-left: 4px solid '.($impedimento ? "#d9534f" : "#5cb85c").'">
                <div class="display-flex" style="justify-content: space-between; align-items: center;">
                    <span><strong>'.$row['code'].'</strong> - '.$nome_formatado.'</span> 
                    '.$alerta_cnh.' '.$alerta_inativo.'
                </div>
            </a>';
    }

    if (empty($html)) {
        $html = '<div class="list-group-item text-muted">Nenhum motorista localizado.</div>';
    }

    $dados = $html;
}
//#####################################################################################################################
    function diaDaSemana($data){
        $data_1 = date('d/m/Y',strtotime($data));
        $dia = date('D',strtotime($data));
        $semana = ['Sun'=>'Domingo','Mon'=>'Segunda','Tue'=>'Terça','Wed'=>'Quarta','Thu'=>'Quinta','Fri'=>'Sexta','Sat'=>'Sábado'];
        return $data_1.' - (<span class="text-danger">'.$semana[$dia].'</span>)';
    }
//###############################################################################
        function motorista($conn,$id_efetivo){
            $sql = mysqli_query($conn,"SELECT e.nome,pg.sigla FROM efetivos e
                                              INNER JOIN posto_grads pg
                                                    ON pg.id = e.id_posto_grad
                                       WHERE e.id = '$id_efetivo'");
            $row = mysqli_fetch_assoc($sql);
            return $row['sigla'].' - '.$row['nome'];
        }
//###############################################################################
        function veiculo($conn,$id_veiculo){
            $sql = mysqli_query($conn,"SELECT modelo,placa FROM veiculos
                                       WHERE id = '$id_veiculo'");
            $row = mysqli_fetch_assoc($sql);
            return $row['placa'].' - '.$row['modelo'];
        }
//###################################################################################
        function formatarNomeMilitar($stringCompleta) {
                // 1. Divide o Posto do Nome (Separador " - ")
                $partesPosto = explode(' - ', $stringCompleta);

                // Se não houver o separador " - ", define o posto como vazio e usa a string como nome
                if (count($partesPosto) < 2) {
                    $posto = "";
                    $nomeCompleto = trim($stringCompleta);
                } else {
                    $posto = trim($partesPosto[0]);
                    $nomeCompleto = trim($partesPosto[1]);
                }

                // 2. Transforma o nome em array e define as partículas a serem removidas
                $partesNome = explode(' ', $nomeCompleto);
                $conectores = ['de', 'da', 'do', 'das', 'dos'];

                // 3. Filtra o nome: remove espaços vazios e os conectores
                $nomeFiltrado = array_filter($partesNome, function($parte) use ($conectores) {
                    $parteBaixa = mb_strtolower($parte, 'UTF-8');
                    return !empty($parte) && !in_array($parteBaixa, $conectores);
                });

                // Reindexa o array para garantir que as posições 0, 1, 2 existam
                $nomeFiltrado = array_values($nomeFiltrado);
                $totalPartes = count($nomeFiltrado);

                // 4. Lógica de extração (Primeiro, Meio e Último)
                if ($totalPartes >= 3) {
                    // Pega o primeiro, o segundo (nome do meio) e o último
                    $resultadoNome = $nomeFiltrado[0] . " " . $nomeFiltrado[1] . " " . $nomeFiltrado[$totalPartes - 1];
                } elseif ($totalPartes == 2) {
                    // Caso tenha apenas dois nomes após o filtro
                    $resultadoNome = $nomeFiltrado[0] . " " . $nomeFiltrado[1];
                } else {
                    // Caso tenha apenas um nome
                    $resultadoNome = $nomeFiltrado[0] ?? "";
                }

                // 5. Retorno formatado
                return !empty($posto) ? "{$posto} - {$resultadoNome}" : $resultadoNome;
            }

        /**
         * Função auxiliar para extrair apenas o primeiro e o último nome
         */
        function extrairPrimeiroUltimoNome($nome) {
            $nomes = array_values(array_filter(explode(' ', trim($nome))));
            $total = count($nomes);

            if ($total <= 1) {
                return $nome;
            }

            $primeiro = $nomes[0];
            $ultimo   = $nomes[$total - 1];

            return "{$primeiro} {$ultimo}";
        }
//======================================================================================================
        if(isset($_GET['lista-motorista-veiculo-os'])){
            $id_os = $_GET['id'];
            $dados = '<ul>';
            $sql = mysqli_query($conn,"SELECT data FROM lista_motorista_veiculo_os
                                    WHERE id_os = '$id_os' GROUP BY data");
                if(mysqli_num_rows($sql) <= 0){
                    $dados .= '<li class="text-danger">NÃO FOI INCLUÍDO NENHUM MOTORISTA NEM VEÍCULO</li>';
                }else{
                    while($row = mysqli_fetch_assoc($sql)){ 
                            $dados .= '<li>'.diaDaSemana($row['data']).'</li>';
                            $dados .= '<table class="table" style="font-size:12px">';
                        foreach (listaMotoristaVeiculoOs($conn,$id_os,$row['data']) as $value) {
                            $dados .= '<tr>
                                        <td class="text-left">'.$value['motorista'].' '.btnDeleteMotorista($conn,$id_os,$value['id_lista'],$value['sit_mot']).'</td>
                                        <td class="text-left">'.$value['veiculo'].' '.btnDeleteVeiculo($conn,$id_os,$value['id_lista'],$value['sit_vei']).'</td>
                                        <td class="text-center">'.btnsPagamento($conn,$id_os,$value['id_lista'],$value['sit_mot'],$value['sit_vei'],$row['data']).'</td>
                                    </tr>';                        
                            }
                        $dados .= '</table>';
                    }
                }
                $dados .= '</ul>';
            }
//========================================================================================
        function listaMotoristaVeiculoOs($conn,$id_os,$data){
            $sql = mysqli_query($conn,"SELECT * FROM lista_motorista_veiculo_os
                                       WHERE id_os = '$id_os' AND data = '$data'");
            while($row = mysqli_fetch_assoc($sql)){
                switch (true) {
                    case $row['id_efetivo'] == '' && $row['id_veiculo'] == '':
                        $motorista = '<a href="#" class="btn-escolher-motorista text-danger" data-id="'.$row['id'].'" data-id_os="'.$id_os.'">SEM MOTORISTA</a>';
                        $veiculo = '<a href="#" class="btn-escolher-veiculo text-danger" data-id="'.$row['id'].'" data-id_os="'.$id_os.'">SEM VEÍCULO</a>';
                        $sit_motorista = false;
                        $sit_veiculo = false;
                        break;
                    case $row['id_efetivo'] != '' && $row['id_veiculo'] == '':
                        $motorista = formatarNomeMilitar(motorista($conn,$row['id_efetivo']));
                        $veiculo = '<a href="#" class="btn-escolher-veiculo text-danger" data-id="'.$row['id'].'" data-id_os="'.$id_os.'">SEM VEÍCULO</a>';
                        $sit_motorista = true;
                        $sit_veiculo = false;
                        break;
                    case $row['id_efetivo'] == '' && $row['id_veiculo'] != '':
                        $motorista = '<a href="#" class="btn-escolher-motorista text-danger" data-id="'.$row['id'].'" data-id_os="'.$id_os.'">SEM MOTORISTA</a>';
                        $veiculo = veiculo($conn,$row['id_veiculo']);
                        $sit_motorista = false;
                        $sit_veiculo = true;
                        break;
                    default:
                        $motorista = formatarNomeMilitar(motorista($conn,$row['id_efetivo']));
                        $veiculo = veiculo($conn,$row['id_veiculo']);
                        $sit_motorista = true;
                        $sit_veiculo = true;
                        break;
                }
                $dados[] = [
                    'motorista'=>$motorista,
                    'veiculo'=>$veiculo,
                    'sit_mot'=>$sit_motorista,
                    'sit_vei'=>$sit_veiculo,
                    'id_lista'=>$row['id']
                ];
            }
            return $dados;
        }
    //========================================================================================
        function btnDeleteMotorista($conn,$id_os,$id_lista,$motorista){
            switch (true) {
                    case $motorista:
                          $btn = verificacaoPagamentoOs($conn,$id_lista) == 'PAGAR' ? '<a href="#" class="btn-excluir-motorista-veiculo-os" data-id="'.$id_lista.'" data-tipo="motorista" data-id_os="'.$id_os.'"><i class="fas fa-trash text-danger"></i></a>' : (analisandoEfetivoPlantao($conn,$id_lista) ? '<a href="#" class="btn-excluir-motorista-veiculo-os" data-id="'.$id_lista.'" data-tipo="motorista" data-id_os="'.$id_os.'"><i class="fas fa-trash text-danger"></i></a>' : '');
                        break;   
                    default:
                        $btn = '';
                        break;
                }
            return $btn;
        }
    //========================================================================================
    function analisandoEfetivoPlantao($conn, $id_lista) {
        // 1. Busca dados da primeira tabela (Lista OS)
        $queryOs = "SELECT id_efetivo, data FROM lista_motorista_veiculo_os WHERE id = '$id_lista'";
        $resOs = mysqli_query($conn, $queryOs);
        $dadosOs = mysqli_fetch_assoc($resOs);

        if (!$dadosOs) return false;
        // 2. Busca dados da segunda tabela (Livro Efetivos) - Importante selecionar o 'created' aqui
        $id_efetivo = $dadosOs['id_efetivo'];
        $queryLivro = "SELECT created FROM livro_efetivos WHERE id_efetivo = '$id_efetivo' ORDER BY id DESC LIMIT 1";
        $resLivro = mysqli_query($conn, $queryLivro);
        $dadosLivro = mysqli_fetch_assoc($resLivro);

        if (!$dadosLivro) return false;
        // 3. Processamento das datas de hoje e amanhã para ambas as tabelas
        $datasOs = gerarDatasPlantao($dadosOs['data']);
        $datasLivro = gerarDatasPlantao($dadosLivro['created']);

        // 4. Verificação de Equivalência
        $hojeIgual = ($datasOs['hoje'] === $datasLivro['hoje']);
        $amanhaIgual = ($datasOs['amanha'] === $datasLivro['amanha']);

        return ($hojeIgual && $amanhaIgual);
    }
    /**
     * Função auxiliar para evitar repetição de código (DRY)
     * Extrai a data e calcula o dia seguinte
     */
    function gerarDatasPlantao($timestamp) {
        $objData = new DateTime($timestamp);
        $hoje = $objData->format('Y-m-d');
        
        $objData->modify('+1 day');
        $amanha = $objData->format('Y-m-d');

        return [
            'hoje' => $hoje,
            'amanha' => $amanha
        ];
    }
    //========================================================================================
        function btnDeleteVeiculo($conn,$id_os,$id_lista,$veiculo){
            switch (true) {
                    case $veiculo:
                         $btn = verificacaoPagamentoOs($conn,$id_lista) == 'PAGAR' ? '<a href="#" class="btn-excluir-motorista-veiculo-os" data-id="'.$id_lista.'" data-tipo="veiculo" data-id_os="'.$id_os.'"><i class="fas fa-trash text-danger"></i></a>' : (analisandoEfetivoPlantao($conn,$id_lista) ? '<a href="#" class="btn-excluir-motorista-veiculo-os" data-id="'.$id_lista.'" data-tipo="veiculo" data-id_os="'.$id_os.'"><i class="fas fa-trash text-danger"></i></a>' : '');
                        break;   
                    default:
                         $btn = '';
                        break;
                }
            return $btn;
        }
    //========================================================================================
        function btnsPagamento($conn,$id_os,$id_lista,$motorista,$veiculo,$data){
            if(date('Y-m-d') == $data){
                switch (true) {
                    case !$motorista && !$veiculo:
                        $btn = '<span class="text-danger">FALTA CONDUTOR & VEÍCULO</span>';
                        break;
                    case $motorista && !$veiculo:
                        $btn = '<span class="text-danger">FALTA VEÍCULO</span>';
                        break;
                    case !$motorista && $veiculo:
                        $btn = '<span class="text-danger">FALTA CONDUTOR</span>';
                        break;    
                    default:
                        $btn = verificacaoPagamentoOs($conn,$id_lista) == 'PAGAR' ? '<a href="#" class="btn-pagamento-os btn btn-outline-success btn-sm" data-id="'.$id_lista.'" data-tipo="motorista" data-id_os="'.$id_os.'">PAGAR</a>' : verificacaoPagamentoOs($conn,$id_lista);
                        break;
                }
            }else{
                if(verificacaoPagamentoOs($conn,$id_lista) == 'PAGAR'){
                    if(date('Y-m-d') <= $data){
                        $btn = '<a href="#" class="btn-pagamento-os btn btn-outline-success btn-sm" data-id="'.$id_lista.'" data-tipo="motorista" data-id_os="'.$id_os.'">PAGAR</a>';
                    }else{
                        $btn = '<span class="text-danger">FORA DA DATA</span>';
                    }
                }else{
                    $btn = verificacaoPagamentoOs($conn,$id_lista);
                }
            }
            return $btn;
        }
    //========================================================================================
        function verificacaoPagamentoOs($conn,$id_lista){
            $sql = mysqli_query($conn,"SELECT * FROM lista_motorista_veiculo_os
                                       WHERE id = '$id_lista'");
            $row = mysqli_fetch_assoc($sql);

            $sql0 = mysqli_query($conn,"SELECT km.id,km.km_chegada FROM km_veiculos km
                                               INNER JOIN missao_motoristas mm
                                                     ON mm.id_km_veiculo = km.id 
                                        WHERE km.id_veiculo = '".$row['id_veiculo']."'
                                        AND mm.id_efetivo = '".$row['id_efetivo']."'
                                        ORDER BY id DESC LIMIT 1");
              if(mysqli_num_rows($sql0) <= 0){
                $btn = 'PAGAR';
              }else{
                $row0 = mysqli_fetch_assoc($sql0);

                $sql1 = mysqli_query($conn,"SELECT * FROM pagamento_veiculo_os
                                            WHERE id_km_veiculo = '".$row0['id']."'
                                            AND id_os = '".$row['id_os']."'");
                if(mysqli_num_rows($sql1) <= 0){
                        $btn = 'PAGAR';
                    }else{
                        if(empty($row0['km_chegada'])){
                            $btn = '<span class="text-warning">EM MISSÃO</span>';
                        }else{
                            $btn = '<span class="text-success">DEVOLVIDO</span>';
                        } 
                    }
              }            

            return $btn;
        }

//##########################################################################################################################
    if (isset($_GET['excluir-item-lista-os'])) {
        $id_lista_os = mysqli_real_escape_string($conn, $_GET['id_lista_os']);
        $tipo = mysqli_real_escape_string($conn, $_GET['tipo']);

        if ($tipo === 'motorista') {
            removerMotoristaDaLista($conn, $id_lista_os);
        } elseif ($tipo === 'veiculo') {
            removerVeiculoDaLista($conn, $id_lista_os);
        }
    }

/**
 * Remove o vínculo do motorista (id_efetivo) na lista da OS
 */
    function removerMotoristaDaLista($conn, $id_lista) {
        $query = "UPDATE lista_motorista_veiculo_os SET id_efetivo = NULL WHERE id = '$id_lista'";
        return mysqli_query($conn, $query);
    }

/**
 * Remove o veículo da lista e tenta limpar registros de KM, 
 * garantindo que o vínculo na OS seja removido sempre.
 */
    function removerVeiculoDaLista($conn, $id_lista) {
        $id_lista_esc = mysqli_real_escape_string($conn, $id_lista);
        
        // 1. Busca os dados para o Delete
        $res = mysqli_query($conn, "SELECT id_veiculo, data FROM lista_motorista_veiculo_os WHERE id = '$id_lista_esc'");
        
        if ($res && mysqli_num_rows($res) > 0) {
            $dados = mysqli_fetch_assoc($res);
            $id_veiculo = $dados['id_veiculo'];
            $data_os    = $dados['data'];

            // 2. O BLOCO TRY/CATCH: Ele captura o Fatal Error e não deixa o sistema travar
            try {
                $queryKm = "DELETE FROM km_veiculos 
                            WHERE id_veiculo = '$id_veiculo' 
                            AND km_chegada IS NULL 
                            AND DATE(created) = '$data_os'";
                
                mysqli_query($conn, $queryKm);
            } catch (mysqli_sql_exception $e) {
                // Aqui o PHP entra se houver o erro de Chave Estrangeira (Checklist vinculado)
                // Não fazemos nada aqui, apenas deixamos o script continuar para o Update
            }
        }

        // 3. EXECUÇÃO GARANTIDA: Agora o PHP chegará aqui sem erro fatal
        $queryUpdate = "UPDATE lista_motorista_veiculo_os SET id_veiculo = NULL WHERE id = '$id_lista_esc'";
        return mysqli_query($conn, $queryUpdate);
    }
//#########################################################################################################################  
    if (isset($_GET['list-driver-car-modal-views-os'])) {
        $pesquisa = $_GET['pesquisa'] ?? '';
        $id_os    = $_GET['id_os'] ?? 0;
        $hoje     = date('Y-m-d');

        $dados['driver'] = [];
        $dados['car']    = [];

        // --- 1. BUSCA DE MOTORISTAS (EFETIVOS) ---
        $sqlDriver = "SELECT e.id, e.nome, e.code, pg.sigla 
                    FROM efetivos e
                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                    WHERE pg.id > 1 
                    AND (e.nome LIKE ? OR e.code LIKE ?)
                    ORDER BY e.nome ASC";
        
        $stmtD = mysqli_prepare($conn, $sqlDriver);
        $termD = "%$pesquisa%";
        mysqli_stmt_bind_param($stmtD, "ss", $termD, $termD);
        mysqli_stmt_execute($stmtD);
        $resD = mysqli_stmt_get_result($stmtD);

        while ($row = mysqli_fetch_assoc($resD)) {
            // Usamos a função de formatar nome que criamos antes para manter o padrão
            $nomeCurto = formatarNomeMilitar($row['nome']); 
            $dados['driver'][] = [
                'id'    => $row['id'],
                'code'  => $row['code'],
                'sigla' => $row['sigla'],
                'nome'  => $nomeCurto
            ];
        }
        // --- 2. BUSCA DE VEÍCULOS (COM VERIFICAÇÃO DE DISPONIBILIDADE) ---
        // Usamos um LEFT JOIN para saber se o veículo já está na lista da OS hoje
        $sqlCar = "SELECT v.id, v.placa, v.modelo, lm.id AS id_na_os
                    FROM veiculos v
                    LEFT JOIN lista_motorista_veiculo_os lm ON lm.id_veiculo = v.id 
                            AND lm.data = ? 
                            AND lm.id_os = ?
                    WHERE v.id_status = 1 
                    AND (v.placa LIKE ? OR v.modelo LIKE ?)
                    ORDER BY v.placa ASC";

        $stmtC = mysqli_prepare($conn, $sqlCar);
        $termC = "%$pesquisa%";
        mysqli_stmt_bind_param($stmtC, "siss", $hoje, $id_os, $termC, $termC);
        mysqli_stmt_execute($stmtC);
        $resC = mysqli_stmt_get_result($stmtC);

        if (mysqli_num_rows($resC) > 0) {
            while ($row = mysqli_fetch_assoc($resC)) {
                // Se id_na_os não for nulo, significa que o JOIN encontrou registro (veículo já ocupado na OS)
                $situacao = is_null($row['id_na_os']) ? 'ok' : 'os';
                
                $dados['car'][] = [
                    'situacao' => $situacao,
                    'id'       => $row['id'],
                    'placa'    => $row['placa'],
                    'modelo'   => $row['modelo']
                ];
            }
        }
    }
//###########################################################################################################################
    if(isset($_GET['select-motorista-os'])){
        $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.sigla FROM efetivos e
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE pg.id > 1
                                   ORDER BY e.nome ASC");
            $dados = '<option value="">SELECIONE</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<option value="'.$row['id'].'">'.$row['nome'].' - '.$row['sigla'].'</option>';
        }
    }
//###########################################################################################################################
    if(isset($_GET['select-veiculo-os'])){
        $sql = mysqli_query($conn,"SELECT id,placa,modelo FROM veiculos
                                   ORDER BY placa ASC");
            $dados = '<option value="">SELECIONE</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<option value="'.$row['id'].'">'.$row['placa'].' - '.$row['modelo'].'</option>';
        }
    }
//####################################################################################################################
    if(isset($_GET['inserir-motorista-lista-os'])){
        $id_lista_os = $_GET['id_lista_os'];
        $id_efetivo = $_GET['id_efetivo'];

        $sql = mysqli_query($conn,"SELECT km.id_veiculo FROM km_veiculos km
                                          INNER JOIN missao_motoristas mm
                                                ON mm.id_km_veiculo = km.id
                                          INNER JOIN livro_efetivos le
                                                ON le.id_efetivo = mm.id_efetivo
                                   WHERE mm.id_efetivo = '$id_efetivo' AND
                                   km.km_chegada IS NULL ORDER BY km.id DESC
                                   LIMIT 1");
            if(mysqli_num_rows($sql) <= 0){
                mysqli_query($conn,"UPDATE lista_motorista_veiculo_os SET
                                           id_efetivo = '$id_efetivo'
                                    WHERE id = '$id_lista_os'");
            }else{
                $row = mysqli_fetch_assoc($sql);
                mysqli_query($conn,"UPDATE lista_motorista_veiculo_os SET
                                           id_efetivo = '$id_efetivo',
                                           id_veiculo = '".$row['id_veiculo']."'
                                    WHERE id = '$id_lista_os'");
            }       
    }
//########################################################################################################################
    if(isset($_GET['inserir-veiculo-lista-os'])){
        $id_lista_os = $_GET['id_lista_os'];
        $id_veiculo = $_GET['id_veiculo'];

        mysqli_query($conn,"UPDATE lista_motorista_veiculo_os SET
                                   id_veiculo = '$id_veiculo'
                            WHERE id = '$id_lista_os'");
    }

//##########################################################################################################################
    if(isset($_GET['finalizar-os'])){
        $id_os = $_GET['id'];
        $obs = $_GET['obs'];
    //$dados = [$id_os,$obs];
        if(empty($obs)){
            mysqli_query($conn,"UPDATE ordem_servicos SET status = 2 WHERE id = '$id_os'");
        }else{
            mysqli_query($conn,"UPDATE ordem_servicos SET status = 3 WHERE id = '$id_os'");
            mysqli_query($conn,"INSERT INTO ordem_servico_situacao_finalizadas (id_os,situacao)
                                    VALUES ('$id_os','$obs')");
        }
    }
    echo json_encode($dados);
?>