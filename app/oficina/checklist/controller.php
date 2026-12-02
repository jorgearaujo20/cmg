<?php

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    /* if(isset($_GET['list-car'])){

        $query = empty($_GET['search']) ? 'ORDER BY cm.id DESC LIMIT 20' : 'WHERE (v.placa LIKE "%'.$_GET['search'].'%" OR v.modelo LIKE "%'.$_GET['search'].'%") ORDER BY cm.id DESC';

        $sql = mysqli_query($conn,"SELECT cm.id,cm.created,v.placa,v.modelo,e.nome efetivo,pg.sigla 
                                   FROM checklist_motoristas cm
                                          INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                          INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   $query");
            $dados = '';

        if(mysqli_num_rows($sql) <= 0){

        }else{
            while($row = mysqli_fetch_assoc($sql)){
                $dados .= '<tr>
                              <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                              <td>'.$row['sigla'].' - '.$row['efetivo'].'</td>
                              <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                              <td>
                                 <a href="#" class="btn btn-info btn-sm btn-views-details" data-id="'.$row['id'].'">VISUALIZAR</a>
                              </td>
                           </tr>';
            }
        }
    } */
   /**
     * Sub-módulo: Provedor de Dados - Histórico de CheckLists de Motoristas
     * Diretrizes: Clean Architecture, PHP 8.1, Prepared Statements, UI Adaptativa Híbrida.
     */

    if (isset($_GET['list-car'])) {
        // 1. CAPTURA E HIGIENIZAÇÃO DO TERMO DE BUSCA
        $search = trim($_GET['search'] ?? '');
        // Query Base estruturada do domínio logístico
        $sqlBase = "SELECT cm.id, cm.created, v.placa, v.modelo, e.nome AS efetivo, pg.sigla 
                    FROM checklist_motoristas cm
                    INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                    INNER JOIN km_veiculos km        ON km.id = mm.id_km_veiculo
                    INNER JOIN veiculos v           ON v.id = km.id_veiculo
                    INNER JOIN efetivos e           ON e.id = mm.id_efetivo
                    INNER JOIN posto_grads pg       ON pg.id = e.id_posto_grad";
        // 2. COMPILAÇÃO DA INSTRUÇÃO SEGURA (Prepared Statement)
        if (empty($search)) {
            $sqlFinal = $sqlBase . " ORDER BY cm.id DESC LIMIT 20";
            $stmt = mysqli_prepare($conn, $sqlFinal);
        } else {
            $sqlFinal = $sqlBase . " WHERE (v.placa LIKE ? OR v.modelo LIKE ?) ORDER BY cm.id DESC";
            $stmt = mysqli_prepare($conn, $sqlFinal);
            $paramLike = "%{$search}%";
            mysqli_stmt_bind_param($stmt, "ss", $paramLike, $paramLike);
        }
        // Execução atômica no banco de dados
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        // Inicialização dos acumuladores de interface (DTO)
        $htmlDesktop = '';
        $htmlMobile  = '';
        // 3. ECOSSISTEMA DE RENDERIZAÇÃO DAS VIEWS
        while ($row = mysqli_fetch_assoc($result)) {            
            // Formatação e higienização de strings para a View (XSS Defense)
            $veiculo   = htmlspecialchars($row['modelo'] . ' — ' . $row['placa'], ENT_QUOTES, 'UTF-8');
            $motorista = htmlspecialchars($row['sigla'] . ' ' . $row['efetivo'], ENT_QUOTES, 'UTF-8');
            $dataCria  = !empty($row['created']) ? date('d/m/Y', strtotime($row['created'])) : 'N/A';
            $idReg     = (int)$row['id'];
            // Buffer A: Componente Desktop (Estrutura de Linha de Tabela Premium)
            $htmlDesktop .= '
            <tr class="align-middle">
                <td class="Text-Vehicle-Bold text-uppercase">' . $veiculo . '</td>
                <td class="Text-Driver-Medium">' . $motorista . '</td>
                <td class="text-center text-muted font-weight-medium">' . $dataCria . '</td>
                <td class="text-center">
                    <button type="button" 
                            class="btn btn-light text-info btn-views-details d-inline-flex align-items-center justify-content-center" 
                            data-id="' . $idReg . '" 
                            style="border-radius: 8px; border: 1px solid #e2e8f0; padding: 6px 14px; font-size: 12px; font-weight: 600; gap: 4px;"
                            title="Visualizar Checklist">
                        <i class="fas fa-file-alt" style="font-size:11px;"></i> Detalhes
                    </button>
                </td>
            </tr>';
            // Buffer B: Componente Mobile (Estrutura de Card Fluido e Empilhado)
            $htmlMobile .= '
            <div class="ui-logistica-card shadow-sm">
                <div class="card-row-item">
                    <span class="value-meta Text-Vehicle-Bold text-uppercase">' . $veiculo . '</span>
                </div>
                <div class="card-row-item">
                    <span class="value-meta Text-Driver-Medium">' . $motorista . '</span>
                </div>
                <div class="card-row-item">
                    <span class="label-meta">Data Registro</span>
                    <span class="value-meta text-muted font-weight-medium">' . $dataCria . '</span>
                </div>
                <div class="mt-3">
                    <button type="button" 
                            class="btn btn-light text-info btn-block btn-views-details py-2 font-weight-bold d-flex align-items-center justify-content-center" 
                            data-id="' . $idReg . '" 
                            style="border-radius:8px; border: 1px solid #e2e8f0; font-size:13px; gap:6px;">
                        <i class="fas fa-eye"></i> Analisar Dossiê Completo
                    </button>
                </div>
            </div>';
        }
        // 4. TRATAMENTO DE EMPTY STATE (UX de Fronteira)
        if (mysqli_num_rows($result) === 0) {
            $emptyTemplate = '
            <div class="text-center text-muted py-5 w-100">
                <i class="fas fa-clipboard-list mb-2" style="font-size: 28px; color: #cbd5e1; display:block;"></i>
                Nenhum checklist localizado para os critérios informados.
            </div>';
            
            $htmlDesktop = '<tr><td colspan="4" class="text-center py-5">' . $emptyTemplate . '</td></tr>';
            $htmlMobile  = $emptyTemplate;
        }
        // Liberação de recursos do servidor de banco de dados
        mysqli_stmt_close($stmt);
        // 5. RETORNO CONTEXTUAL FORMATADO PARA O AXIOS
        header('Content-Type: application/json');
        echo json_encode([
            'desktop' => $htmlDesktop,
            'mobile'  => $htmlMobile
        ]);
        exit;
    }

    //#########################################################################################################
    /* if(isset($_GET['views-details-checklist'])){

        $id_checklist = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT cm.id,cm.created,v.placa,v.modelo,e.nome efetivo,pg.sigla,
                                          d.nome diretoria,cm.foto_veiculo,km.id id_km,cm.observacao
                                   FROM checklist_motoristas cm
                                          INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                          INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                          INNER JOIN diretorias d ON d.id = e.id_diretoria
                                   WHERE cm.id = '$id_checklist'");
        $row = mysqli_fetch_assoc($sql);
        $dados['fotos'] = '';
        $observacaoCheckList = empty($row['observacao']) ? 'Sem Observação' : $row['observacao'];

        if(!empty($row['foto_veiculo'])){
                $fotos = explode(',',$row['foto_veiculo']);    
                
                $dados['fotos'] = $fotos;
                $dados['id_km_veiculo'] = $row['id_km'];
                
             foreach ($foto_veiculo as $key => $value) {
                $dados['photo'] .= '<div class="col-xs-12 col-sm-12 col-md-12"><img class="img-responsive thumbnail" src="app/carga_veiculo/foto_veiculo/'.$row['id_km'].'/'.$value.'" alt=""></div>';            
            } 
        } 
        
        $sql0 = mysqli_query($conn,"SELECT observacao,created FROM sinistros 
                                    WHERE id_km_veiculo = '".$row['id_km']."'
                                    AND situacao = 0");
        if(mysqli_num_rows($sql0) <= 0){
            $observacao = 'Sem Relato';
            $data = '';
        }else{
            $row0 = mysqli_fetch_assoc($sql0);
            $observacao = $row0['observacao'];
            $data = date('d/m/Y',strtotime($row0['created']));
        }
        
        
        $dados['dados'] = '<div class="form-group col-md-12">
                                <label class="text-danger">Veículo:</label>
                                <h6><strong>'.$row['placa'].' - '.$row['modelo'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Motorista:</label>
                                <h6><strong>'.$row['sigla'].' - '.$row['efetivo'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Diretoria:</label>
                                <h6><strong>'.$row['diretoria'].'</strong></h6>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Observação CheckList:</label>
                                <p>'.$observacaoCheckList.'</p>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="text-danger">Descrição Avaria:</label>
                                <label class="text-info">'.$data.'</label>
                                <p>'.$observacao.'</p>
                            </div>';

    } */

    /**
     * Sub-módulo: Hydrator de Dados - Dossiê de Detalhes do Checklist
     * Diretrizes: Clean Architecture (SoC), Resolução de Queries N+1, Segurança Máxima.
     */

    if (isset($_GET['views-details-checklist'])) {

        // 1. CAPTURA E HIGIENIZAÇÃO DO ID DE OPERAÇÃO
        $idChecklist = (int)($_GET['id'] ?? 0);

        // Inicialização do DTO de Resposta Estruturada
        $dados = [
            'fotos' => [],
            'id_km_veiculo' => 0,
            'dados' => ''
        ];

        if ($idChecklist > 0) {
            // 2. QUERY ATÔMICA UNIFICADA (System Design: Zero consultas extras em loop)
            $sqlQuery = "SELECT cm.id, cm.created, v.placa, v.modelo, e.nome AS efetivo, pg.sigla,
                                d.nome AS diretoria, cm.foto_veiculo, km.id AS id_km, cm.observacao AS obs_checklist,
                                -- Resolução N+1: Dados de Sinistro/Avaria agregados nativamente
                                s.observacao AS obs_sinistro, s.created AS data_sinistro
                        FROM checklist_motoristas cm
                        INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                        INNER JOIN km_veiculos km        ON km.id = mm.id_km_veiculo
                        INNER JOIN veiculos v           ON v.id = km.id_veiculo
                        INNER JOIN efetivos e           ON e.id = mm.id_efetivo
                        INNER JOIN posto_grads pg       ON pg.id = e.id_posto_grad
                        INNER JOIN diretorias d         ON d.id = e.id_diretoria
                        LEFT JOIN sinistros s           ON s.id_km_veiculo = km.id AND s.situacao = 0
                        WHERE cm.id = ? 
                        LIMIT 1";

            if ($stmt = mysqli_prepare($conn, $sqlQuery)) {
                mysqli_stmt_bind_param($stmt, "i", $idChecklist);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);
            }

            if ($row) {
                // 3. ISOLAMENTO E PREPARAÇÃO DE ARRAYS DE MÍDIA (Para a Galeria JS)
                if (!empty($row['foto_veiculo'])) {
                    $dados['fotos'] = explode(',', $row['foto_veiculo']);
                }
                $dados['id_km_veiculo'] = (int)$row['id_km'];

                // 4. DEFESA XSS & HIGIENIZAÇÃO VISUAL
                $veiculo      = htmlspecialchars($row['modelo'] . ' — ' . $row['placa'], ENT_QUOTES, 'UTF-8');
                $motorista    = htmlspecialchars($row['sigla'] . ' ' . $row['efetivo'], ENT_QUOTES, 'UTF-8');
                $diretoria    = htmlspecialchars($row['diretoria'], ENT_QUOTES, 'UTF-8');
                
                $obsChecklist = !empty(trim($row['obs_checklist'])) 
                    ? htmlspecialchars($row['obs_checklist'], ENT_QUOTES, 'UTF-8') 
                    : '<span class="text-muted font-weight-normal">Nenhuma observação registrada pelo condutor.</span>';
                    
                $obsSinistro  = !empty(trim($row['obs_sinistro'])) 
                    ? htmlspecialchars($row['obs_sinistro'], ENT_QUOTES, 'UTF-8') 
                    : '<span class="text-muted font-weight-normal">Sem relatos de avarias pendentes para este fluxo.</span>';
                    
                $dataSinistro = !empty($row['data_sinistro']) 
                    ? ' <span class="badge bg-soft-info text-info font-weight-bold ml-1" style="font-size:10px; padding:3px 6px; border-radius:4px;">' . date('d/m/Y', strtotime($row['data_sinistro'])) . '</span>' 
                    : '';

                // 5. COMPONENTE DE APRESENTAÇÃO MODULAR (Alinhado com o Data-Details-Wrapper do Modal)
                $dados['dados'] = '
                <div class="d-flex flex-column w-100" style="gap: 2px;">
                    
                    <div class="Data-List-Item">
                        <span class="Value-Token text-dark">' . $veiculo . '</span>
                    </div>
                    
                    <div class="Data-List-Item">
                        <span class="Value-Token text-dark">' . $motorista . '</span>
                    </div>
                    
                    <div class="Data-List-Item">
                        <span class="Label-Token"><i class="fas fa-building mr-1"></i> Diretoria Atribuída</span>
                        <span class="Value-Token text-secondary">' . $diretoria . '</span>
                    </div>
                    
                    <div class="Data-List-Item flex-column align-items-start my-2 p-3 rounded-lg" style="background-color: #f8fafc; border: 1px solid #e2e8f0; width:100%;">
                        <span class="Label-Token text-info font-weight-bold mb-2" style="font-size: 10px; letter-spacing:0.5px;">
                            <i class="fas fa-comment-alt mr-1"></i> OBSERVAÇÃO DO CHECKLIST
                        </span>
                        <div class="w-100 text-dark" style="font-size: 12px; line-height: 1.5; font-weight: 500;">
                            ' . $obsChecklist . '
                        </div>
                    </div>
                    
                    <div class="Data-List-Item flex-column align-items-start p-3 rounded-lg" style="background-color: #fff5f5; border: 1px solid #fecaca; width:100%;">
                        <span class="Label-Token text-danger font-weight-bold mb-2 d-flex align-items-center justify-content-between w-100" style="font-size: 10px; letter-spacing:0.5px;">
                            <span><i class="fas fa-exclamation-circle mr-1"></i> DESCRIÇÃO DE AVARIA / SINISTRO</span>
                            ' . $dataSinistro . '
                        </span>
                        <div class="w-100 text-dark" style="font-size: 12px; line-height: 1.5; font-weight: 500;">
                            ' . $obsSinistro . '
                        </div>
                    </div>

                </div>';
            }
        }

        // Retorno limpo no formato de transferência de objeto para a requisição Axios
        header('Content-Type: application/json');
        echo json_encode($dados);
        exit;
    }                        

?>