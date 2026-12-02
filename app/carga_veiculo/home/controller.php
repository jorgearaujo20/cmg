<?php
    session_start(); 
    include_once __DIR__ . '/../../../config/config.php';
    include_once __DIR__ . '/../../../config/connect.php'; 
    include_once __DIR__ . '/../../componentes/selects/select.php';
    include_once __DIR__ . '/../../../lib/lib_upload_img_resize.php';
    include_once __DIR__ . '/../../../lib/lib_upload_file.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');    

// ============================================================================
// 1. CAMADA DE REPOSITÓRIO (INFRAESTRUTURA / BANCO DE DADOS)
// ============================================================================

function repo_get_cnh($conn, $id_efetivo) {
    $sql = mysqli_query($conn, "SELECT vencimento_cnh FROM efetivo_detalhes WHERE id_efetivo = '$id_efetivo'");
    return (mysqli_num_rows($sql) > 0) ? mysqli_fetch_assoc($sql) : null;
}

function repo_get_permuta_recebida($conn, $id_efetivo) {
    $sql = mysqli_query($conn, "SELECT id, solicitacao, autorizacao FROM efetivo_lista_permuta WHERE id_permutante = '$id_efetivo' AND ciente_permutante = 0");
    return (mysqli_num_rows($sql) > 0) ? mysqli_fetch_assoc($sql) : null;
}

function repo_get_permuta_enviada($conn, $id_efetivo) {
    $sql = mysqli_query($conn, "SELECT solicitacao, autorizacao FROM efetivo_lista_permuta WHERE id_permutado = '$id_efetivo' AND ciente_permutado = 0");
    return (mysqli_num_rows($sql) > 0) ? mysqli_fetch_assoc($sql) : null;
}

function repo_check_ciencia_abastecimento($conn, $id_efetivo) {
    $sql = mysqli_query($conn, "SELECT id FROM ciencia_abastecimentos WHERE id_efetivo = '$id_efetivo'");
    return (mysqli_num_rows($sql) > 0);
}

function repo_get_passagem_carga($conn, $id_efetivo) {
    $sql = mysqli_query($conn, "SELECT e.nome as efetivo, v.placa, v.modelo, pg.sigla, pc.id_km 
                                FROM passagem_cargas pc
                                INNER JOIN km_veiculos km ON km.id = pc.id_km
                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                WHERE pc.id_efetivo_recebendo = '$id_efetivo' AND pc.status = 0");
    return (mysqli_num_rows($sql) > 0) ? mysqli_fetch_assoc($sql) : null;
}

function repo_get_missoes($conn, $id_efetivo, $termo_pesquisa) {
    $filtro = '';
    if (!empty($termo_pesquisa)) {
        $termo_seguro = mysqli_real_escape_string($conn, $termo_pesquisa);
        $filtro = "AND (v.placa LIKE '%{$termo_seguro}%' OR v.modelo LIKE '%{$termo_seguro}%')";
    } else {
        $filtro = "ORDER BY mm.id DESC";
    }

    $sql = mysqli_query($conn, "SELECT mm.id, v.placa, v.modelo, km.km_chegada, km.created, 
                                       mm.id_km_veiculo as id_km, v.abastecimento 
                                FROM missao_motoristas mm
                                INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                WHERE mm.id_efetivo = '$id_efetivo' $filtro");
    $missoes = [];
    while ($row = mysqli_fetch_assoc($sql)) {
        $missoes[] = $row;
    }
    return $missoes;
}

function repo_get_checklist($conn, $id_missao) {
    $sql = mysqli_query($conn, "SELECT id FROM checklist_motoristas WHERE id_missao_motorista = '$id_missao'");
    return (mysqli_num_rows($sql) > 0) ? mysqli_fetch_assoc($sql) : null;
}


// ============================================================================
// 2. CAMADA DE DOMÍNIO (REGRAS DE NEGÓCIO E CASOS DE USO)
// ============================================================================

function domain_analisar_cnh($data_vencimento) {
    if (!$data_vencimento) return '';
    
    $date_current = strtotime(date('Y-m-d'));
    $date_sistem = strtotime($data_vencimento);
    
    if ($date_sistem <= $date_current) {
        return '<div class="alert alert-danger" role="alert">Sua Habilitação perdeu a validade</div>';
    } 
    
    $dias = floor(($date_sistem - $date_current) / 86400);
    if ($dias <= 30) {
        return '<div class="alert alert-warning" role="alert">Habilitação Faltando '.$dias.' para perder a validade</div>';
    }
    
    return '';
}

function domain_analisar_permuta_recebida($permuta) {
    if (!$permuta) return '';
    
    if ($permuta['solicitacao'] == 0) {
        return '<div class="alert alert-warning"><a href="carga_veiculo.php?link=3">Você Tem uma solicitação de Permuta, CLIQUE AQUI</a></div>';
    } elseif ($permuta['solicitacao'] == 1) {
        if ($permuta['autorizacao'] == 0) return '<div class="alert alert-success"><a href="carga_veiculo.php?link=3">Solicitação de permuta aceita, CLIQUE AQUI</a></div>';
        if ($permuta['autorizacao'] == 1) return '<div class="alert alert-success"><a href="carga_veiculo.php?link=3">Permuta DEFERIDA pela Diretoria, CLIQUE AQUI</a></div>';
        return '<div class="alert alert-danger"><a href="carga_veiculo.php?link=3">Permuta INDEFERIDA pela Diretoria, CLIQUE AQUI</a></div>';
    }
    return '<div class="alert alert-danger"><a href="carga_veiculo.php?link=3">Solicitação de permuta Negada, CLIQUE AQUI</a></div>';
}

function domain_analisar_permuta_enviada($permuta) {
    if (!$permuta || $permuta['solicitacao'] != 1) return '';
    
    if ($permuta['autorizacao'] == 0) return '<div class="alert alert-success"><a href="carga_veiculo.php?link=3">Permutante aceitou sua solicitação, CLIQUE AQUI</a></div>';
    if ($permuta['autorizacao'] == 1) return '<div class="alert alert-success"><a href="carga_veiculo.php?link=3">Permuta DEFERIDA pela Diretoria, CLIQUE AQUI</a></div>';
    
    return '<div class="alert alert-danger"><a href="carga_veiculo.php?link=3">Permuta INDEFERIDA pela Diretoria, CLIQUE AQUI</a></div>';
}

function domain_definir_status_veiculo($km_chegada, $checklist) {
    if (!empty($km_chegada)) {
        return [
            'situacao' => 'DEVOLVIDO',
            'style'    => 'background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0;',
            'border'   => '#166534',
            'has_carguear' => false,
            'id_checklist' => null
        ];
    }
    
    if (!$checklist) {
        return [
            'situacao' => 'AGUARDANDO',
            'style'    => 'background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2;',
            'border'   => '#dc2626',
            'has_carguear' => true,
            'id_checklist' => null
        ];
    }

    return [
        'situacao' => 'CARGUEADO',
        'style'    => 'background: #fffbeb; color: #d97706; border: 1px solid #fef3c7;',
        'border'   => '#d97706',
        'has_carguear' => false,
        'id_checklist' => $checklist['id']
    ];
}


// ============================================================================
// 3. CAMADA DE APRESENTAÇÃO (VIEW / UI BUILDER)
// ============================================================================

function view_render_lista_vazia() {
    return '
    <div class="card">
        <div class="card-body">
            <h3 class="text-danger text-center">Lista Vazia de Veículo Cargueado</h3>
        </div>
    </div>';
}

function view_render_item_veiculo($missao, $status) {
    // Higienização para evitar quebra de layout
    $modeloClean = htmlspecialchars($missao['modelo'], ENT_QUOTES, 'UTF-8');
    $placaClean  = htmlspecialchars($missao['placa'], ENT_QUOTES, 'UTF-8');
    $abastClean  = htmlspecialchars($missao['abastecimento'], ENT_QUOTES, 'UTF-8');
    $dataCarga   = date('d/m/Y', strtotime($missao['created']));
    
    // Controles de Ações
    $btn_visual = '';
    $btn_carguear = '';

    if ($status['situacao'] === 'AGUARDANDO') {
        $btn_carguear = '<a href="#" class="btn btn-sm btn-carguear btn-success" data-id="'.$missao['id'].'" data-id_km="'.$missao['id_km'].'" data-toggle="tooltip" title="Carguear Veículo.">CARGUEAR</a>';
    } elseif ($status['situacao'] === 'CARGUEADO') {
        $btn_visual = '<a href="#" class="btn btn-sm btn-visual btn-info" data-id="'.$missao['id'].'" data-toggle="tooltip" title="Detalhes Veículo.">VIZUALIZAR</a>';
        /* $btn_carguear = '<a href="#" class="btn btn-sm btn-delete-carguear btn-success" data-id="'.$status['id_checklist'].'" data-toggle="tooltip" title="Excluir Check-list Veículo.">CARGUEAR</a>'; */
    } else {
        // DEVOLVIDO
        $btn_visual = '<a href="#" class="btn btn-sm btn-visual btn-info" data-id="'.$missao['id'].'" data-toggle="tooltip" title="Detalhes Veículo.">VIZUALIZAR</a>';
    }

    $label_situacao = '<strong><span>' . $status['situacao'] . '</span></strong>';

    return '
    <li class="animate__animated animate__fadeIn mb-3" style="list-style: none;">
        <div style="background: #ffffff; border: 1px solid #94a3b8; border-left: 4px solid ' . $status['border'] . '; border-radius: 16px; padding: 16px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.015); transition: transform 0.2s ease, box-shadow 0.2s ease; position: relative;">
            
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                <div style="min-width: 0; flex: 1;">
                    <span style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        ' . $modeloClean . '
                    </span>
                    <span style="font-size: 20px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; display: block; margin-top: 2px;">
                        ' . $placaClean . '
                    </span>
                </div>
                
                <div style="flex-shrink: 0;">
                    <span style="font-size: 10.5px; font-weight: 800; letter-spacing: 0.3px; padding: 6px 12px; border-radius: 8px; text-transform: uppercase; display: inline-block; ' . $status['style'] . '">
                        ' . $label_situacao . '
                    </span>
                </div>
            </div>

            <div style="height: 1px; background-color: #f1f5f9; width: 100%; margin-bottom: 12px;"></div>

            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                <div style="display: flex; flex-direction: column; gap: 2px;">
                    <div style="display: flex; align-items: center; gap: 4px; color: #7c3aed; font-size: 11.5px; font-weight: 700;">
                        <i class="fas fa-gas-pump" style="font-size: 10px;"></i>
                        <span>' . $abastClean . '</span>
                    </div>
                    <div style="color: #64748b; font-size: 11px; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                        <i class="far fa-calendar-alt" style="font-size: 10px;"></i>
                        <span>Carga: ' . $dataCarga . '</span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                    ' . $btn_visual . '
                    ' . $btn_carguear . '
                </div>
            </div>
        </div>
    </li>';
}


// ============================================================================
// 4. ORQUESTRADOR PRINCIPAL (CONTROLLER)
// ============================================================================

if (isset($_GET['lista'])) {

    // Inicialização do array de resposta para o Frontend
    $dados = [
        'lista' => '',
        'mobile_lista' => '',
        'alert' => 0,
        'profile' => false,
        'alert_hab' => '',
        'alert_permuta' => '',
        'ciente' => false
    ];

    $termo_pesquisa = $_GET['pesquisa'] ?? '';

    // 1. Processar CNH
    $cnhData = repo_get_cnh($conn, $id_usuario_sistema);
    if ($cnhData) {
        $dados['profile'] = true;
        $dados['alert_hab'] = domain_analisar_cnh($cnhData['vencimento_cnh']);
    }

    // 2. Processar Permutas
    $permutaRecebida = repo_get_permuta_recebida($conn, $id_usuario_sistema);
    if ($permutaRecebida) {
        $dados['alert_permuta'] = domain_analisar_permuta_recebida($permutaRecebida);
    } else {
        $permutaEnviada = repo_get_permuta_enviada($conn, $id_usuario_sistema);
        $dados['alert_permuta'] = domain_analisar_permuta_enviada($permutaEnviada);
    }

    // 3. Processar Ciência de Abastecimento
    $dados['ciente'] = repo_check_ciencia_abastecimento($conn, $id_usuario_sistema);

    // 4. Processar Passagem de Carga
    $passagemCarga = repo_get_passagem_carga($conn, $id_usuario_sistema);
    if ($passagemCarga) {
        $dados['alert'] = 2; // Alerta de carga do colega
        $dados['alert_descricao'] = $passagemCarga['sigla'] . ' - ' . $passagemCarga['efetivo'] . ' está passando uma carga do ' . $passagemCarga['placa'] . ', ACEITA CARGA?';
        $dados['id_km'] = $passagemCarga['id_km'];
    }

    // 5. Construir Lista de Veículos
    $missoes = repo_get_missoes($conn, $id_usuario_sistema, $termo_pesquisa);
    
    if (empty($missoes)) {
        $dados['lista'] = view_render_lista_vazia();
    } else {
        $dados['lista'] = '<ul class="p-0">';
        
        foreach ($missoes as $missao) {
            $checklist = repo_get_checklist($conn, $missao['id']);
            $status_veiculo = domain_definir_status_veiculo($missao['km_chegada'], $checklist);
            
            // Se está aguardando, ativa alerta de carga do chefe de operações
            // Importante: Só ativa se o alerta já não for 2 (Passagem de carga do colega tem prioridade)
            if ($status_veiculo['situacao'] === 'AGUARDANDO' && $dados['alert'] !== 2) {
                $dados['alert'] = 1;
            }

            if(isset($passagemCarga) && $passagemCarga['id_km'] == $missao['id_km']){
                $dados['id_missao_motorista'] = $missao['id'];
            }

            $dados['lista'] .= view_render_item_veiculo($missao, $status_veiculo);
        }
        
        $dados['lista'] .= '</ul>';
    }
}  

    //======================================================================================================================
    /**
 * Subsistema: Core API — Processamento Direto de Carga e Upload de Mídias Compactadas
 * Arquivo: controller.php
 * Diretrizes: Upload Simultâneo de Array, Prepared Statements, Prevenção anti-XSS.
 */

if (isset($_GET['salvar-carga-veiculo-direto'])) {
    $response = ['success' => false, 'message' => '', 'debug_info' => []];

    // Captura os dados textuais normais enviados via multipart/form-data
    $id_missao_motorista = (int)($_POST['id_missao_motorista'] ?? 0);
    $id_km               = (int)($_POST['id_km'] ?? 0);
    $combustivel         = trim($_POST['combustivel'] ?? '');
    $observacao          = trim($_POST['observacao'] ?? '');
    
    // Processamento do array de itens de verificação (switches)
    $itensArray = isset($_POST['verificacao']) && is_array($_POST['verificacao']) ? $_POST['verificacao'] : [];
    $lista_item = !empty($itensArray) ? implode(",", $itensArray) : 'Tudo Ok';

    // DEBUG BACK-END LOG: Alimenta a análise do desenvolvedor
    $response['debug_info'] = [
        'id_missao' => $id_missao_motorista,
        'id_km' => $id_km,
        'combustivel' => $combustivel,
        'fotos_recebidas' => isset($_FILES['fotos_checklist']) ? count($_FILES['fotos_checklist']['name']) : 0
    ];

    if ($id_missao_motorista > 0 && $id_km > 0 && !empty($combustivel) && isset($_FILES['fotos_checklist'])) {
        
        $arquivosFotos = $_FILES['fotos_checklist'];
        $nomesArquivosSalvos = [];
        
        // Isola e cria o diretório físico final por ID da quilometragem
        $destiny = '../foto_veiculo/' . $id_km . '/';
        if (!is_dir($destiny)) {
            mkdir($destiny, 0755, true);
        }

        $uploadSucesso = true;

        // Loop linear seguro para iterar as fotos contidas na pilha enviada pelo Axios
        for ($i = 0; $i < count($arquivosFotos['name']); $i++) {
            if ($arquivosFotos['error'][$i] === UPLOAD_ERR_OK) {
                
                // Gerador de nome limpo anti-colisão com timestamp individual
                $foto_name = 'chk_dir_' . uniqid() . "_{$i}_" . time() . '.jpg';

                // Como as imagens já vêm otimizadas e leves do Canvas do celular,
                // movemos direto para o diretório final sem forçar processamento GD no servidor PHP
                if (move_uploaded_file($arquivosFotos['tmp_name'][$i], $destiny . $foto_name)) {
                    $nomesArquivosSalvos[] = $foto_name;
                } else {
                    $uploadSucesso = false;
                    break;
                }
            }
        }

        if ($uploadSucesso && count($nomesArquivosSalvos) === 4) {
            
            // Transforma o array de nomes de arquivos em string CSV para salvar em coluna única
            $fotoStringFinal = implode(',', $nomesArquivosSalvos);

            // Abre uma transação linear para gravação e limpeza atômica
            mysqli_begin_transaction($conn);

            try {
                // 1. GRAVAÇÃO DIRETA: Insere tudo na tabela principal checklist_motoristas
                $sqlInsertCheck = "INSERT INTO checklist_motoristas 
                                         (id_missao_motorista, lista_item, nivel_combustivel, foto_veiculo, observacao) 
                                  VALUES (?, ?, ?, ?, ?)";
                
                $stmtC = mysqli_prepare($conn, $sqlInsertCheck);
                mysqli_stmt_bind_param($stmtC, "issss", $id_missao_motorista, $lista_item, $combustivel, $fotoStringFinal, $observacao);
                mysqli_stmt_execute($stmtC);
                mysqli_stmt_close($stmtC);

                // 2. ATUALIZAÇÃO DE STATUS: Consolida o recebimento da carga caso venha de colega
                $sqlUpdatePass = "UPDATE passagem_cargas SET status = 1 WHERE id_km = ? AND status = 0";
                $stmtU = mysqli_prepare($conn, $sqlUpdatePass);
                mysqli_stmt_bind_param($stmtU, "i", $id_km);
                mysqli_stmt_execute($stmtU);
                mysqli_stmt_close($stmtU);

                // Efetiva a transação no MySQL
                mysqli_commit($conn);
                $response['success'] = true;
                $response['message'] = 'Checklist operacional registrado e carga iniciada com sucesso!';

            } catch (Exception $e) {
                mysqli_rollback($conn);
                $response['message'] = 'Erro crítico interno ao registrar transação unificada.';
            }
        } else {
            $response['message'] = 'Falha crítica ao receber ou processar o pacote de 4 imagens.';
        }
    } else {
        $response['message'] = 'Por favor, preencha todos os dados obrigatórios e as 4 fotos requeridas.';
    }

    // Retorna a resposta JSON incluindo a camada de análise técnica (debug)
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


    //#################################################################################
    if(isset($_GET['ciente-abastecimento'])){

        mysqli_query($conn,"INSERT INTO ciencia_abastecimentos (id_efetivo) VALUES ('$id_usuario_sistema')");

    }

    //################################################################################
    if (isset($_GET['fotos-veiculo-passagem-carga'])) {

    $id_km = (int)$_GET['id'];
    
    // Proteção com Prepared Statement
    $sql = "SELECT cm.foto_veiculo FROM km_veiculos km
            INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
            INNER JOIN checklist_motoristas cm ON cm.id_missao_motorista = mm.id
            WHERE km.id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_km);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $dados = '';

    if ($row = mysqli_fetch_assoc($result)) {
        // Se a string de fotos não estiver vazia
        if (!empty($row['foto_veiculo'])) {
            
            // Container principal com CSS Grid moderno (Auto-fit garante o alinhamento perfeito)
            $dados .= '<div style="margin: 15px 0 5px 0; text-align: left;">';
            $dados .= '  <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;"><i class="fas fa-images"></i> Imagens registradas no último check-list:</span>';
            $dados .= '  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(75px, 1fr)); gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; max-height: 200px; overflow-y: auto;">';

            $fotos = explode(',', $row['foto_veiculo']);

            foreach ($fotos as $value) {
                $value = trim($value);
                if ($value != '') {
                    // Moldura premium individual para cada foto com efeito hover
                    $dados .= '
                    <div class="wrapper-foto-checklist" style="position: relative; aspect-ratio: 4/3; border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <img src="app/carga_veiculo/foto_veiculo/'.$id_km.'/'.$value.'" 
                             style="width: 100%; height: 100%; object-fit: cover; display: block;" 
                             alt="Checklist">
                    </div>';
                }
            }
            
            $dados .= '  </div>';
            $dados .= '</div>';
        } else {
            $dados .= '<div style="padding: 15px; font-size: 13px; color: #94a3b8; font-weight: 600; text-align: center; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1; margin-top: 10px;"><i class="fas fa-camera-retro"></i> Nenhuma foto anexada a este check-list.</div>';
        }
    } else {
        $dados .= '<div style="padding: 15px; font-size: 13px; color: #ef4444; font-weight: 600; text-align: center; background: #fef2f2; border-radius: 12px; border: 1px solid #fee2e2; margin-top: 10px;"><i class="fas fa-times-circle"></i> Registro de check-list não localizado.</div>';
    }

    echo $dados;
    exit;
}

    //#################################################################################
    if (isset($_GET['aceitando-carga-veiculo'])) { 

    $id_km  = (int)$_GET['id'];
    $choose = (int)$_GET['choose'];
    $fotos  = (int)$_GET['fotos'];

    // Objeto DTO para mapeamento e resposta do debug ao Axios
    $debug = [
        'modulo'         => 'Logística — Sistema CMG',
        'acao'           => 'Aceitando Carga Veículo',
        'parametros_get' => ['id_km' => $id_km, 'choose' => $choose, 'fotos' => $fotos],
        'etapas'         => [],
        'banco_dados'    => [],
        'status_final'   => 'pendente'
    ];

    if ($choose == 1) {
        $debug['etapas'][] = 'Iniciou fluxo de ACEITE de carga (choose = 1).';

        // 1. Busca os dados da passagem de carga atual
        $km_final = 0;
        $sql = "SELECT km_final FROM passagem_cargas WHERE id_km = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $id_km);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($row = mysqli_fetch_assoc($result)) {
                $km_final = $row['km_final'];
            }
            mysqli_stmt_close($stmt);
        }
        $debug['banco_dados']['km_final_localizado'] = $km_final;

        // 2. Atualiza o status da tabela passagem_cargas para 1
        $sqlUpdatePC = "UPDATE passagem_cargas SET status = 1 WHERE id_km = ?";
        if ($stmt = mysqli_prepare($conn, $sqlUpdatePC)) {
            mysqli_stmt_bind_param($stmt, "i", $id_km);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $debug['banco_dados']['passagem_cargas_status_1'] = true;
        }

        // 3. Atualiza o km_chegada na tabela km_veiculos antiga
        $sqlUpdateKV = "UPDATE km_veiculos SET km_chegada = ? WHERE id = ?";
        if ($stmt = mysqli_prepare($conn, $sqlUpdateKV)) {
            mysqli_stmt_bind_param($stmt, "ii", $km_final, $id_km);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $debug['banco_dados']['km_veiculos_antigo_fechado'] = ['id' => $id_km, 'km_chegada' => $km_final];
        }

        // 4. Busca os metadados do km_veiculo antigo para duplicar a viagem
        $id_veiculo = 0;
        $id_deslocamento = 0;
        $sql0 = "SELECT id_veiculo, id_deslocamento FROM km_veiculos WHERE id = ?";
        if ($stmt = mysqli_prepare($conn, $sql0)) {
            mysqli_stmt_bind_param($stmt, "i", $id_km);
            mysqli_stmt_execute($stmt);
            $result0 = mysqli_stmt_get_result($stmt);
            if ($row0 = mysqli_fetch_assoc($result0)) {
                $id_veiculo      = $row0['id_veiculo'];
                $id_deslocamento = $row0['id_deslocamento'];
            }
            mysqli_stmt_close($stmt);
        }
        $debug['banco_dados']['metadados_viagem_antiga'] = ['id_veiculo' => $id_veiculo, 'id_deslocamento' => $id_deslocamento];

        // 5. Insere o novo cartão de KM para o motorista recebedor
        $id_km_new = 0;
        $sqlInsertKV = "INSERT INTO km_veiculos (id_veiculo, id_deslocamento, km_saida) VALUES (?, ?, ?)";
        if ($stmt = mysqli_prepare($conn, $sqlInsertKV)) {
            mysqli_stmt_bind_param($stmt, "iii", $id_veiculo, $id_deslocamento, $km_final);
            mysqli_stmt_execute($stmt);
            $id_km_new = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            $debug['banco_dados']['novo_km_veiculo_gerado_id'] = $id_km_new;
        }

        // 6. Vincula o novo motorista à missão (id_usuario_sistema vem da sua sessão global)
        $id_mm = 0;
        $sqlInsertMM = "INSERT INTO missao_motoristas (id_efetivo, id_km_veiculo) VALUES (?, ?)";
        if ($stmt = mysqli_prepare($conn, $sqlInsertMM)) {
            mysqli_stmt_bind_param($stmt, "ii", $id_usuario_sistema, $id_km_new);
            mysqli_stmt_execute($stmt);
            $id_mm = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            $debug['banco_dados']['nova_missao_motorista_id'] = $id_mm;
            $debug['banco_dados']['motorista_recebedor_id'] = $id_usuario_sistema;
        }

        // 7. REGRA DAS FOTOS: Se o Chefe de Operações confirmou MANTER no SweetAlert
        if ($fotos == 1) {
            $debug['etapas'][] = 'Gatilho de reaproveitamento de fotos ativo (fotos = 1).';
            $foto_veiculo_str = '';
            $sqlFotos = "SELECT cm.foto_veiculo FROM km_veiculos km
                        INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                        INNER JOIN checklist_motoristas cm ON cm.id_missao_motorista = mm.id
                        WHERE km.id = ?";
            
            if ($stmt = mysqli_prepare($conn, $sqlFotos)) {
                mysqli_stmt_bind_param($stmt, "i", $id_km);
                mysqli_stmt_execute($stmt);
                $resultFotos = mysqli_stmt_get_result($stmt);
                if ($rowFotos = mysqli_fetch_assoc($resultFotos)) {
                    $foto_veiculo_str = $rowFotos['foto_veiculo'];
                }
                mysqli_stmt_close($stmt);
            }
            $debug['banco_dados']['string_fotos_localizada'] = $foto_veiculo_str;

            if (!empty($foto_veiculo_str)) {
                // Insere as fotos associando-as ao novo ID de missão ($id_mm)
                $sqlInsertCheck = "INSERT INTO checklist_motoristas (id_missao_motorista, lista_item, nivel_combustivel, foto_veiculo) VALUES (?, 'Tudo Ok', 'Cheio', ?)";
                if ($stmtCheck = mysqli_prepare($conn, $sqlInsertCheck)) {
                    mysqli_stmt_bind_param($stmtCheck, "is", $id_mm, $foto_veiculo_str);
                    mysqli_stmt_execute($stmtCheck);
                    mysqli_stmt_close($stmtCheck);
                }                                            
                // Trâmite físico dos arquivos no storage do servidor
                $origem  = '../foto_veiculo/' . $id_km . '/';
                $destino = '../foto_veiculo/' . $id_km_new . '/';
                $copia_status = copiarPasta($origem, $destino);
                $debug['banco_dados']['copia_fisica_diretorio_status'] = $copia_status ? 'sucesso' : 'falha_ou_inexistente';
            }
        } else {
            $debug['etapas'][] = 'Gatilho de fotos inativo ou descartado pelo operador (fotos = 0).';
        }

        // 8. Trata as sub-regras de negócio baseadas no Tipo de Deslocamento
        $debug['etapas'][] = "Entrando na análise de regras de deslocamento (tipo: {$id_deslocamento}).";
        switch ($id_deslocamento) {
            case 2: // CASO: Viagem vinculada a Ordem de Serviço (OS)
                $id_os = 0;
                $sqlOS = "SELECT id_os FROM pagamento_veiculo_os WHERE id_km_veiculo = ?";
                if ($stmt = mysqli_prepare($conn, $sqlOS)) {
                    mysqli_stmt_bind_param($stmt, "i", $id_km);
                    mysqli_stmt_execute($stmt);
                    $resOS = mysqli_stmt_get_result($stmt);
                    if ($row1 = mysqli_fetch_assoc($resOS)) {
                        $id_os = $row1['id_os'];
                    }
                    mysqli_stmt_close($stmt);
                }
                $debug['banco_dados']['id_os_localizado'] = $id_os;

                if ($id_os > 0) {
                    $sqlInsPag = "INSERT INTO pagamento_veiculo_os (id_km_veiculo, id_os) VALUES (?, ?)";
                    if ($stmt = mysqli_prepare($conn, $sqlInsPag)) {
                        mysqli_stmt_bind_param($stmt, "ii", $id_km_new, $id_os);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                    }

                    $sqlInsList = "INSERT INTO lista_motorista_veiculo_os (id_os, id_veiculo, id_efetivo, data) VALUES (?, ?, ?, NOW())";
                    if ($stmt = mysqli_prepare($conn, $sqlInsList)) {
                        mysqli_stmt_bind_param($stmt, "iii", $id_os, $id_veiculo, $id_usuario_sistema);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                        $debug['banco_dados']['vinculo_lista_motorista_veiculo_os'] = true;
                    }
                }
                break;

            case 4: // CASO: Veículo sob observação técnica
                $observacao = '';
                $sqlObs = "SELECT observacao FROM observacao_veiculos WHERE id_km_veiculo = ?";
                if ($stmt = mysqli_prepare($conn, $sqlObs)) {
                    mysqli_stmt_bind_param($stmt, "i", $id_km);
                    mysqli_stmt_execute($stmt);
                    $resObs = mysqli_stmt_get_result($stmt);
                    if ($row1 = mysqli_fetch_assoc($resObs)) {
                        $observacao = $row1['observacao'];
                    }
                    mysqli_stmt_close($stmt);
                }

                $sqlInsObs = "INSERT INTO observacao_veiculos (id_km_veiculo, observacao) VALUES (?, ?)";
                if ($stmt = mysqli_prepare($conn, $sqlInsObs)) {
                    mysqli_stmt_bind_param($stmt, "is", $id_km_new, $observacao);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $debug['banco_dados']['observacao_tecnica_duplicada'] = true;
                }
                break;            

            case 5: // CASO: Empréstimo de veículo para setor/base externa
                $id_local_emprestimo = 0;
                $sqlEmp = "SELECT id_local_emprestimo FROM emprestimo_veiculos WHERE id_km_veiculo = ?";
                if ($stmt = mysqli_prepare($conn, $sqlEmp)) {
                    mysqli_stmt_bind_param($stmt, "i", $id_km);
                    mysqli_stmt_execute($stmt);
                    $resEmp = mysqli_stmt_get_result($stmt);
                    if ($row1 = mysqli_fetch_assoc($resEmp)) {
                        $id_local_emprestimo = $row1['id_local_emprestimo'];
                    }
                    mysqli_stmt_close($stmt);
                }

                $sqlInsEmp = "INSERT INTO emprestimo_veiculos (id_km_veiculo, id_local_emprestimo) VALUES (?, ?)";
                if ($stmt = mysqli_prepare($conn, $sqlInsEmp)) {
                    mysqli_stmt_bind_param($stmt, "ii", $id_km_new, $id_local_emprestimo);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $debug['banco_dados']['local_emprestimo_duplicado_id'] = $id_local_emprestimo;
                }
                break;
                
            default:
                $debug['etapas'][] = 'Nenhuma sub-regra específica executada no switch (deslocamento padrão).';
                break;
        }

        $debug['status_final'] = 'sucesso_aceite';

    } else {
        // Se a carga foi recusada ($choose == 0), remove o pedido de passagem
        $debug['etapas'][] = 'Iniciou fluxo de REJEIÇÃO de carga (choose != 1).';
        
        $sqlDelete = "DELETE FROM passagem_cargas WHERE id_km = ?";
        if ($stmt = mysqli_prepare($conn, $sqlDelete)) {
            mysqli_stmt_bind_param($stmt, "i", $id_km);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $debug['banco_dados']['pedido_passagem_excluido'] = true;
        }

        $debug['status_final'] = 'sucesso_rejeicao';
    }

    // Configura o cabeçalho HTTP para responder em JSON limpo e encerra a execução
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($debug);
    exit;
}

    // =========================================================================================
    // SUB-ROTINA DE ARQUIVOS: CÓPIA RECURSIVA DE DIRETÓRIOS FLUIDA
    // =========================================================================================
    function copiarPasta($origem, $destino) {
        if (!is_dir($origem)) {
            return false;
        }

        if (!is_dir($destino)) {
            mkdir($destino, 0755, true);
        }

        $arquivos = scandir($origem);

        foreach ($arquivos as $arquivo) {
            if ($arquivo === '.' || $arquivo === '..') {
                continue;
            }

            $origemArquivo  = $origem . '/' . $arquivo;
            $destinoArquivo = $destino . '/' . $arquivo;

            if (is_dir($origemArquivo)) {
                copiarPasta($origemArquivo, $destinoArquivo);
            } else {
                copy($origemArquivo, $destinoArquivo);
            }
        }

        return true;
    }

    //##################################################################################
    if(isset($_GET['verificar-sinistro-veiculo'])){

        $id_km = $_GET['id_km'];

        $sql = mysqli_query($conn,"SELECT * FROM sinistros 
                                   WHERE id_km_veiculo = '$id_km'
                                   AND situacao = 0");
        if(mysqli_num_rows($sql) <= 0){
            $dados = false;
        }else{
            $row = mysqli_fetch_assoc($sql);
            $dados = $row['sinistro'];
        }

    }

    //##################################################################################
    if(isset($_GET['visualizacao-foto-modal-checklist'])){

        $id_km = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT id,foto,created FROM checklist_fotos
                                   WHERE id_km_veiculo = '$id_km'");
            $dados['lista'] = '';
            $cont = 0;
        if(mysqli_num_rows($sql) <= 0){
            $dados['lista'] = '';
        }else{
          while($row = mysqli_fetch_assoc($sql)){
                $dados['lista'] .= '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                <img class="img-responsive thumbnail" src="app/carga_veiculo/foto_veiculo/'.$id_km.'/'.$row['foto'].'" alt="">
                                <a href="#" class="btn-delete-photo" data-id="'.$row['id'].'"><i class="fas fa-trash text-danger"></i></a>
                            </div>';
                $cont++;     
            }
            $dados['cont'] = $cont;
        }

    }

    //Delete phot the list 
    if(isset($_GET['delete-photo-list'])){

        $id_list_photo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT id_km_veiculo,foto FROM checklist_fotos
                                   WHERE id = '$id_list_photo'");
        $row = mysqli_fetch_assoc($sql);

        unlink('../foto_veiculo/'.$row['id_km_veiculo'].'/'.$row['foto']);

        mysqli_query($conn,"DELETE FROM checklist_fotos WHERE id = '$id_list_photo'");

        $dados = $row['id_km_veiculo'];
    }
    //Visualizar detalhes do veículo
/**
 * Subsistema: Core API — Dossiê Detalhado e Análise de Estrutura da Frota
 * Diretrizes: Prepared Statements, Preservação de Variáveis, HTML Otimizado Clean.
 */

if (isset($_GET['visualizar-detalhes'])) {

        $id_missao_motorista = $_GET['id'];

        // Utilização de Prepared Statements mantendo as atribuições e variáveis originais
        $sqlStr = "SELECT v.placa, v.modelo, d.nome AS deslocamento, km.id AS id_km_veiculo, v.abastecimento,
                          km.km_chegada, km.km_saida, km.created, km.updated, v.id AS id_veiculo, km.id_deslocamento
                   FROM missao_motoristas mm
                   INNER JOIN km_veiculos km          ON km.id = mm.id_km_veiculo
                   INNER JOIN veiculos v              ON v.id = km.id_veiculo
                   INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                   WHERE mm.id = ? LIMIT 1";

        if ($stmt = mysqli_prepare($conn, $sqlStr)) {
            mysqli_stmt_bind_param($stmt, "i", $id_missao_motorista);
            mysqli_stmt_execute($stmt);
            $sql = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);
        }
                                   
        $row = mysqli_fetch_assoc($sql);

        $dados['id_km_veiculo'] = $row['id_km_veiculo'];
        
        $sql0Str = "SELECT g.numeracao FROM giroflex_pagamentos gp
                    INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                    WHERE gp.id_km_veiculo = ?";
        
        if ($stmt0 = mysqli_prepare($conn, $sql0Str)) {
            mysqli_stmt_bind_param($stmt0, "i", $row['id_km_veiculo']);
            mysqli_stmt_execute($stmt0);
            $sql0 = mysqli_stmt_get_result($stmt0);
            mysqli_stmt_close($stmt0);
        }

        if (mysqli_num_rows($sql0) <= 0) {
            $giroflex = 'SEM GIROFLEX';
        } else {
            $row0 = mysqli_fetch_assoc($sql0);
            $giroflex = htmlspecialchars($row0['numeracao'], ENT_QUOTES, 'UTF-8');
        }

        $descarga = empty($row['updated']) ? 'Não Entregue' : date('d/m/Y H:i', strtotime($row['updated']));
        $placaFmt = htmlspecialchars($row['placa'], ENT_QUOTES, 'UTF-8');
        $modeloFmt = htmlspecialchars($row['modelo'], ENT_QUOTES, 'UTF-8');
        $abastFmt = htmlspecialchars($row['abastecimento'], ENT_QUOTES, 'UTF-8');
        $deslocFmt = htmlspecialchars($row['deslocamento'], ENT_QUOTES, 'UTF-8');
        $cargaFmt = date('d/m/Y H:i', strtotime($row['created']));

        // RENDERIZADOR MATRICIAL EM FICHA TÉCNICA (Substituído as tags <li> por cartões CSS Grid Modernos)
        $dados['visual'] = '
        <div class="dossie-meta-grid">
            <div class="dossie-meta-item" style="border-left: 4px solid #4f46e5;"><span class="dossie-meta-label">Placa do Veículo</span><span class="dossie-meta-value" style="color:#4f46e5; font-size:16px;">' . $placaFmt . '</span></div>
            <div class="dossie-meta-item"><span class="dossie-meta-label">Modelo / Marca</span><span class="dossie-meta-value">' . $modeloFmt . '</span></div>
            <div class="dossie-meta-item"><span class="dossie-meta-label">Abastecimento</span><span class="dossie-meta-value" style="color:#7c3aed;"><i class="fas fa-gas-pump"></i> ' . $abastFmt . '</span></div>
            <div class="dossie-meta-item"><span class="dossie-meta-label">Giroflex</span><span class="dossie-meta-value" style="color:#0284c7;"><i class="fas fa-lightbulb"></i> ' . $giroflex . '</span></div>
            <div class="dossie-meta-item"><span class="dossie-meta-label">Deslocamento</span><span class="dossie-meta-value">' . $deslocFmt . '</span></div>            
            <div class="dossie-meta-item"><span class="dossie-meta-label">Data de Saída</span><span class="dossie-meta-value">' . $cargaFmt . '</span></div>
            <div class="dossie-meta-item"><span class="dossie-meta-label">KM Saída</span><span class="dossie-meta-value">' . $row['km_saida'] . '</span></div>
            <div class="dossie-meta-item"><span class="dossie-meta-label">Data de Retorno</span><span class="dossie-meta-value">' . $descarga . '</span></div>
            <div class="dossie-meta-item"><span class="dossie-meta-label">KM Chegada</span><span class="dossie-meta-value">' . $row['km_chegada'] . '</span></div>
        </div>';

        $sqlChStr = "SELECT lista_item, foto_veiculo, observacao FROM checklist_motoristas WHERE id_missao_motorista = ?";
        if ($stmtCh = mysqli_prepare($conn, $sqlChStr)) {
            mysqli_stmt_bind_param($stmtCh, "i", $id_missao_motorista);
            mysqli_stmt_execute($stmtCh);
            $sql1 = mysqli_stmt_get_result($stmtCh);
            mysqli_stmt_close($stmtCh);
        }

        if (mysqli_num_rows($sql1) > 0) {
            $row1 = mysqli_fetch_assoc($sql1);

            $dados['visual'] .= '<label style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 6px;">Itens Verificados Com Alterações</label>
                                 <div class="checklist-badge-container">';
            
            $lista_item = explode(",", $row1['lista_item']);
            foreach ($lista_item as $value) {
                $dados['visual'] .= '<span class="checklist-badge-item"><i class="fas fa-times-circle"></i> ' . htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8') . '</span>';
            }                     
            $dados['visual'] .= '</div>';

            $dados['visual'] .= '<label style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-top:14px; margin-bottom: 6px;">Evidências Fotográficas do Veículo</label>
                                 <div class="dossie-gallery-2x2">'; // CORREÇÃO: Aplica a nova classe de Grid 2x2 sem conflitos Bootstrap

            if (!empty($row1['foto_veiculo'])) {
                $fotos = explode(',', $row1['foto_veiculo']);
                foreach ($fotos as $value) {                     
                    $dados['visual'] .= '<div>
                                            <img src="app/carga_veiculo/foto_veiculo/' . $row['id_km_veiculo'] . '/' . htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8') . '" alt="Vistoria">
                                         </div>';               
                }
            }
            $dados['visual'] .= '</div>';

            if (!empty($row1['observacao'])) {
                $dados['visual'] .= '<div style="margin-top:12px; background:#f8fafc; border:1px solid #e2e8f0; padding:10px 14px; border-radius:10px; font-size:12px; font-weight:500; color:#475569;"><strong>Obs do Motorista:</strong> ' . htmlspecialchars($row1['observacao'], ENT_QUOTES, 'UTF-8') . '</div>';
            }
        }              

        // =========================================================================
        // BLOCO INTERMEDIÁRIO: HISTÓRICO E COMPORTAMENTO DE PASSAGEM DE CARGA
        // =========================================================================
        $dados['visual'] .= '<div style="margin-top:16px; font-size:12px; font-weight:600; text-align:left;"><strong>Status de Transferência (Passar Carga):</strong>';

        $sql_pcStr = "SELECT e.nome, pg.sigla, pc.created, pc.updated, pc.status 
                      FROM passagem_cargas pc
                      INNER JOIN efetivos e     ON e.id = pc.id_efetivo_recebendo
                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                      WHERE pc.id_km = ? LIMIT 1";

        if ($stmtPc = mysqli_prepare($conn, $sql_pcStr)) {
            mysqli_stmt_bind_param($stmtPc, "i", $row['id_km_veiculo']);
            mysqli_stmt_execute($stmtPc);
            $sql_pc = mysqli_stmt_get_result($stmtPc);
            mysqli_stmt_close($stmtPc);
        }

        if (mysqli_num_rows($sql_pc) <= 0) {
            // REGRA DE NEGÓCIO: Só exibe o botão se o KM de chegada estiver vazio (veículo retido em turno)
            if (empty($row['km_chegada'])) {
                $dados['visual'] .= '
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 12px; border-radius: 12px; margin-top: 6px;">
                    <span style="color: #166534; font-size: 11px; display: block; margin-bottom: 8px; font-weight: 500; line-height: 1.4;">
                        <i class="fas fa-info-circle"></i> A passagem só será efetivada quando o motorista recebedor aceitar. Se for rejeitada, a responsabilidade permanece com você.
                    </span>
                    <button type="button" class="btn btn-sm btn-success btn-passar-carga font-weight-bold" 
                            data-id-missao="' . $id_missao_motorista . '"
                            data-id-km="' . $row['id_km_veiculo'] . '"
                            data-id-veiculo="' . $row['id_veiculo'] . '"
                            data-id-deslocamento="' . $row['id_deslocamento'] . '"
                            style="border-radius: 8px; font-size: 11.5px; box-shadow: 0 2px 6px rgba(34,197,94,0.15);">
                        <i class="fas fa-share-square mr-1"></i> Passar Carga do Veículo
                    </button>
                </div>';
            } else {
                $dados['visual'] .= '<div style="color: #64748b; font-size: 11.5px; margin-top: 4px; font-weight: 500;"><i class="fas fa-lock"></i> Viatura Devolvida. Repasse indisponível para missões encerradas.</div>';
            }
        } else {
            $row_pc = mysqli_fetch_assoc($sql_pc);
            $transferida = empty($row_pc['updated']) ? 'Aguardando...' : date('d/m/Y', strtotime($row_pc['updated'])); 
            $btn_delete = empty($row_pc['updated']) ? '<a href="#" class="delete-carga ms-2" data-id="' . $row['id_km_veiculo'] . '"><i class="fas fa-trash text-danger" style="font-size: 12px;"></i></a>' : '';
            
            $dados['visual'] .= '
            <div style="background: #fffbeb; border: 1px solid #fef3c7; padding: 12px; border-radius: 12px; margin-top: 6px; color: #92400e; font-size: 12px; line-height: 1.4;">
                <span style="display:block; font-weight:700;"><i class="fas fa-clock"></i> Transferência em Andamento:</span>
                <span style="display:block;">• <strong>Destinatário:</strong> ' . $row_pc['sigla'] . ' - ' . htmlspecialchars($row_pc['nome'], ENT_QUOTES, 'UTF-8') . '</span>
                <span style="display:block;">• <strong>Data de Envio:</strong> ' . date('d/m/Y', strtotime($row_pc['created'])) . '</span>
                <span style="display:block;">• <strong>Efetivação:</strong> ' . $transferida . $btn_delete . '</span>
            </div>';
        }
        $dados['visual'] .= '</div>';

        // =========================================================================
        // BLOCO FINAL: GERENCIAMENTO DE ACIDENTES DE TRÂNSITO (SINISTROS)
        // =========================================================================
        $dados['visual'] .= '<div style="margin-top:16px; font-size:12px; font-weight:600; text-align:left;"><strong>Ocorrências e Sinistros de Trânsito:</strong>';

        $sql_problemaStr = "SELECT id, anexo_doc, observacao, created FROM sinistros WHERE id_km_veiculo = ? LIMIT 1";
        if ($stmtProb = mysqli_prepare($conn, $sql_problemaStr)) {
            mysqli_stmt_bind_param($stmtProb, "i", $row['id_km_veiculo']);
            mysqli_stmt_execute($stmtProb);
            $sql_problema = mysqli_stmt_get_result($stmtProb);
            mysqli_stmt_close($stmtProb);
        }

        if (mysqli_num_rows($sql_problema) <= 0) {
            $dados['visual'] .= '
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 12px; margin-top: 6px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                <span style="color: #64748b; font-size: 11.5px; font-weight: 500;"><i class="fas fa-shield-alt text-success"></i> Nenhuma ocorrência crítica registrada neste turno.</span>
                <button type="button" class="btn btn-sm btn-outline-danger btn-problema-veiculo font-weight-bold" 
                        data-id_mm="' . $id_missao_motorista . '" 
                        data-id_veiculo="' . $row['id_veiculo'] . '" 
                        data-id_km="' . $row['id_km_veiculo'] . '" 
                        style="border-radius: 8px; font-size: 11px; white-space: nowrap;">
                    <i class="fas fa-car-crash"></i> Anexar Ocorrência
                </button>
            </div>';
        } else {
            $row_problema = mysqli_fetch_assoc($sql_problema);
            $dados['visual'] .= '
            <div style="background: #fef2f2; border: 1px solid #fecaca; padding: 12px; border-radius: 12px; margin-top: 6px; text-align: left;">
                <span style="display: block; font-weight: 800; color: #991b1b; font-size: 12.5px;"><i class="fas fa-exclamation-circle"></i> Ocorrência de Acidente / Sinistro Registrada</span>
                <small style="color: #dc2626; font-weight: 600; display: block; margin-bottom: 6px;">Relatado em: ' . date('d/m/Y H:i', strtotime($row_problema['created'])) . '</small>
                <p style="color: #7f1d1d; font-size: 12px; margin-bottom: 8px; background: #ffffff; padding: 8px 12px; border-radius: 8px; border: 1px solid #fca5a5; line-height: 1.4;">' . htmlspecialchars($row_problema['observacao'], ENT_QUOTES, 'UTF-8') . '</p>
                <div style="display: flex; flex-direction: column; gap: 4px; margin-top: 6px;">';

            if (!empty($row_problema['anexo_doc'])) {
                $documentos = explode(',', $row_problema['anexo_doc']);
                foreach ($documentos as $documento) {
                    $name_file = explode('-', $documento);
                    $dados['visual'] .= '
                    <div style="display: flex; align-items: center; justify-content: space-between; background: #ffffff; padding: 6px 12px; border-radius: 6px; border: 1px solid #fca5a5;">
                        <a href="#" class="link-show-anexos text-info font-weight-bold" data-arquivo="' . htmlspecialchars(trim($documento), ENT_QUOTES, 'UTF-8') . '" data-id_km="' . $row['id_km_veiculo'] . '" style="font-size: 11.5px;">
                            <i class="fas fa-paperclip"></i> Anexo: ' . strtoupper(htmlspecialchars(trim($name_file[0]), ENT_QUOTES, 'UTF-8')) . '
                        </a>
                        <a href="#" class="text-warning btn-edit-anexos" data-id="' . $row_problema['id'] . '" data-anexo="' . htmlspecialchars(trim($documento), ENT_QUOTES, 'UTF-8') . '">
                            <i class="fas fa-pencil-alt" style="font-size: 11px;"></i>
                        </a>
                    </div>';
                }
            }
            $dados['visual'] .= '</div></div>';
        }
        $dados['visual'] .= '</div>';

        // =========================================================================
        // CONSULTA DE AVARIAS DE LATARIA (MANTER VARIÁVEIS DO SEU CODIGO ORIGINAL)
        // =========================================================================
        $sql2Str = "SELECT * FROM avaria_veiculos WHERE id_km_veiculo = ?";
        if ($stmtAv = mysqli_prepare($conn, $sql2Str)) {
            mysqli_stmt_bind_param($stmtAv, "i", $row['id_km_veiculo']);
            mysqli_stmt_execute($stmtAv);
            $sql2 = mysqli_stmt_get_result($stmtAv);
            mysqli_stmt_close($stmtAv);
        }

        if (mysqli_num_rows($sql2) > 0) {
            $row2 = mysqli_fetch_assoc($sql2);
            $dados['detalhes_problema'] = htmlspecialchars($row2['descricao'], ENT_QUOTES, 'UTF-8');
            $dados['foto_avaria'] = '<div style="width:140px; border-radius:10px; overflow:hidden; border:1px solid #cbd5e1; background:#f8fafc; margin-top:8px;">
                                        <img src="app/carga_veiculo/foto_avaria/' . $row['id_km_veiculo'] . '/' . $row2['foto'] . '" style="width:100%; height:95px; object-fit:cover; display:block;">
                                     </div>';
        } else {
            $dados['detalhes_problema'] = '';
            $dados['foto_avaria'] = '';
        }

        header('Content-Type: application/json');
        echo json_encode($dados);
        exit;
}
/**
 * Subsistema: Core API — Rotinas de Repasse de Carga e Busca Dinâmica
 * Arquivo: controller.php
 */
// --- ROTA 1: BUSCA DINÂMICA DE MOTORISTAS COM CHECAGEM DE ENTRADAS EM ABERTO (ANTI N+1) ---
if (isset($_GET['pesquisa-motorista-passagem-carga'])) {
    $pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
    
    $response = ['success' => false, 'motoristas' => []];

    // Query unificada de alta performance com subquery agregada para descobrir cargas abertas de uma só vez
    $sqlDrivers = "SELECT e.id AS efetivo_id, e.nome AS efetivo_nome, pg.sigla,
                          (SELECT COUNT(mm.id) 
                           FROM missao_motoristas mm
                           INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                           WHERE mm.id_efetivo = e.id AND km.km_chegada IS NULL) AS cargas_abertas
                   FROM efetivos e
                   INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                   WHERE pg.id > 2";

    if (!empty($pesquisa)) {
        $sqlDrivers .= " AND (e.nome LIKE ? OR e.code LIKE ?)";
    }
    $sqlDrivers .= " ORDER BY pg.id ASC, e.nome ASC LIMIT 15";

    if ($stmt = mysqli_prepare($conn, $sqlDrivers)) {
        if (!empty($pesquisa)) {
            $paramBusca = "%{$pesquisa}%";
            mysqli_stmt_bind_param($stmt, "ss", $paramBusca, $paramBusca);
        }
        
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            $response['motoristas'][] = [
                'id'          => (int)$row['efetivo_id'],
                'nome_completo'=> $row['sigla'] . ' - ' . htmlspecialchars($row['efetivo_nome'], ENT_QUOTES, 'UTF-8'),
                'disponivel'  => ((int)$row['cargas_abertas'] === 0)
            ];
        }
        $response['success'] = true;
        mysqli_stmt_close($stmt);
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// --- ROTA 2: PROCESSAMENTO DIRETO DA TRANSFERÊNCIA DE CARGA (POST JSON) ---
if (isset($_GET['efetivar-passagem-carga'])) {
    $response = ['success' => false, 'message' => ''];
    $requestData = json_decode(file_get_contents('php://input'), true);

    if (!empty($requestData)) {
        $id_km_veiculo        = (int)($requestData['id_km_veiculo'] ?? 0);
        $km_final             = (int)($requestData['km_final'] ?? 0);
        $id_efetivo_recebendo = (int)($requestData['id_efetivo_recebendo'] ?? 0);
        $id_efetivo_passando  = (int)($id_usuario_sistema ?? 0); // Pega o ID de quem está logado e passando

        if ($id_km_veiculo > 0 && $km_final > 0 && $id_efetivo_recebendo > 0 && $id_efetivo_passando > 0) {
            
            $sqlInsertPass = "INSERT INTO passagem_cargas (id_km, km_final, id_efetivo_passando, id_efetivo_recebendo) 
                              VALUES (?, ?, ?, ?)";

            if ($stmtP = mysqli_prepare($conn, $sqlInsertPass)) {
                mysqli_stmt_bind_param($stmtP, "iiii", $id_km_veiculo, $km_final, $id_efetivo_passando, $id_efetivo_recebendo);
                
                if (mysqli_stmt_execute($stmtP)) {
                    $response['success'] = true;
                    $response['message'] = 'Solicitação de passagem de carga enviada com sucesso ao destinatário!';
                } else {
                    $response['message'] = 'Falha técnica ao persistir registro de transferência.';
                }
                mysqli_stmt_close($stmtP);
            }
        } else {
            $response['message'] = 'Dados inconsistentes informados para transferência de carga.';
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
//Delete da passagem de carga do veículo
if(isset($_GET['delete-passagem-carga'])){

    $id_km_veiculo = $_GET['id'];

    mysqli_query($conn,"DELETE FROM passagem_cargas WHERE id_km = '$id_km_veiculo'");

    $sql = mysqli_query($conn,"SELECT id FROM missao_motoristas
                               WHERE id_km_veiculo = '$id_km_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    $dados = $row['id'];
}

//Formulário de alteração dos dados de anexos de sinistro
if(isset($_POST['form-edit-anexos-sinistro'])){
    $id_sinistro = $_POST['id'];
    $anexo = $_POST['anexo']; // Nome do arquivo antigo que veio do form

    $sql = mysqli_query($conn,"SELECT id_km_veiculo, anexo_doc 
                                 FROM sinistros
                                WHERE id = '$id_sinistro'");
    $row = mysqli_fetch_assoc($sql);
    // Separa o prefixo (tipo_doc) usando o nome do arquivo antigo
    $documento = explode('-', $anexo);
    $tipo_doc = $documento[0];

    $unlink = "../documentos/".$row['id_km_veiculo']."/".$anexo;
    $upload = "../documentos/".$row['id_km_veiculo']."/";

    $arquivo = $_FILES['arquivo'];    
    // ========================================================
    // ✅ IMPLEMENTAÇÃO DA NOVA FUNÇÃO AQUI
    // Passamos o prefixo recuperado e o nome do novo arquivo
    // ========================================================
    $nomeArquivo = gerarNomeArquivo($tipo_doc, $arquivo['name']);
    
    $caminhoCompleto = $upload . $nomeArquivo;

    // Remove o arquivo anterior de forma segura (verifica se ele existe no HD primeiro)
    if (file_exists($unlink) && is_file($unlink)) {
        unlink($unlink);
    } 
    // Substitui o nome antigo pelo novo nome limpo na string do banco de dados
    $documento_bd = explode(',', $row['anexo_doc']);    
    foreach ($documento_bd as $index => $value) {
        if($value === $anexo){
            $documento_bd[$index] = $nomeArquivo;
        }
    }
    $documento_bd_new = implode(',', $documento_bd);
    // Move o novo arquivo para o servidor usando o novo nome gerado
    if (move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        
        mysqli_query($conn,"UPDATE sinistros SET
                                   anexo_doc = '$documento_bd_new'
                             WHERE id = '$id_sinistro'");
                             
    } else {
        //echo "Erro ao substituir o arquivo.";
    }
}

//Passar carga do veículo para outro motorista
    if(isset($_GET['passar-carga-veiculo'])){

        $id_missao_motorista = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,dv.nome deslocamento,km.id id_km_veiculo,
                                          km.id_deslocamento,v.id id_veiculo 
                                   FROM missao_motoristas mm
                                          INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos dv ON dv.id = km.id_deslocamento
                                   WHERE mm.id = '$id_missao_motorista'");
        $row = mysqli_fetch_assoc($sql);

        $dados['lista'] = '<div class="form-row">
                      <div class="form-group col-md-6">
                        <label><strong>VEÍCULO:</strong> <span class="text-danger">'.$row['placa'].' / '.$row['modelo'].'</span></label> 
                      </div>
                      <div class="form-group col-md-6">
                        <label><strong>DESLOCAMENTO:</strong> <span class="text-danger">'.$row['deslocamento'].'</span></label> 
                      </div>
                                            
                 </div>';

            $dados['lista'] .= '
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label><strong>Km Final:</strong></label> 
                                <input type="number" class="form-control" name="km_final" required>
                                <input type="hidden" name="id_km_veiculo" value="'.$row['id_km_veiculo'].'">
                                <input type="hidden" name="id_motorista" value="'.$id_usuario_sistema.'">
                                <input type="hidden" name="id_veiculo" value="'.$row['id_veiculo'].'">
                                <input type="hidden" name="id_deslocamento" value="'.$row['id_deslocamento'].'">
                            </div>
                            <div class="form-group col-md-6">
                                <label><strong>Motorista:</strong></label>
                                <input type="text" class="form-control" id="pesquisa-motorista-passar-carga" placeholder="Pesquise pelo nome ou matricula">
                                <input type="hidden" id="value_id_efetivo" name="id_efetivo">
                                <div class="list-group" id="lista-pesquisa-motorista">
                                </div>'; 
            
        $dados['lista'] .= '</div>
                         </div>';

    }

    //formulário de passagem de carga de veículo
    if(isset($_POST['form-passar-carga'])){

        $id_km_veiculo = $_POST['id_km_veiculo'];
        $id_veiculo = $_POST['id_veiculo'];
        $km_final = $_POST['km_final'];
        $id_deslocamento = $_POST['id_deslocamento'];
        $id_efetivo_recebendo = $_POST['id_efetivo'];
        $id_efetivo_passando = $_POST['id_motorista'];
        //$dados = $_POST;

        mysqli_query($conn,"INSERT INTO passagem_cargas (id_km,km_final,id_efetivo_passando,id_efetivo_recebendo)
                                    VALUES ('$id_km_veiculo','$km_final','$id_efetivo_passando','$id_efetivo_recebendo')");

    }

    //###########################################################################################
    function nomeSeguro($nomeOriginal)
    {
        // Remove acentos
        $nome = iconv('UTF-8', 'ASCII//TRANSLIT', $nomeOriginal);
        // Remove caracteres especiais
        $nome = preg_replace('/[^a-zA-Z0-9._-]/', '_', $nome);
        // Remove múltiplos underscores
        $nome = preg_replace('/_+/', '_', $nome);

        return strtolower($nome);
    }
    //-------------------------------------------------------------------------------------------
    function gerarNomeArquivo($prefixo, $nomeOriginal)
    {
        // Pega a extensão do arquivo e converte para minúsculo por segurança
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
        
        // Gera uma string contendo apenas números (AnoMesDiaHoraMinutoSegundo + 4 números aleatórios)
        $numeracaoUnica = date('YmdHis') . rand(1000, 9999);

        // Retorna o formato limpo: prefixo-numeracao.extensao
        return "{$prefixo}-{$numeracaoUnica}.{$extensao}";
    }

//formulário de envio da descrição do problema do veículo
if (isset($_POST['form-descricao-problema'])) {

    $id_veiculo          = $_POST['id_veiculo'];
    $id_km               = $_POST['id_km'];
    $id_missao_motorista = $_POST['id_missao_motorista'];
    $descricao           = trim($_POST['descricao']); 
    $destiny             = '../documentos/' . $id_km . '/';
    
    // Garante de forma segura que a pasta física exista no servidor
    if (!is_dir($destiny)) {
        mkdir($destiny, 0755, true);
    }

    $cnh            = $_FILES['cnh-sinistro'];
    $ocorrencia     = $_FILES['ocorrencia-sinistro'];
    $ficha_sinistro = $_FILES['ficha-sinistro']; 
    $foto_veiculo   = $_FILES['foto-veiculo'];
    
    // Geração de nomes seguros usando as suas funções nativas
    $nomeCnh        = gerarNomeArquivo('cnh', $cnh['name']);
    $nomeOcorrencia = gerarNomeArquivo('ocorrencia', $ocorrencia['name']);
    $nomeFicha      = gerarNomeArquivo('ficha', $ficha_sinistro['name']);
    $nomeFoto       = gerarNomeArquivo('foto', $foto_veiculo['name']);

    // Executa o upload físico dos arquivos para a pasta documentos/
    upload($cnh, $destiny, $nomeCnh);
    upload($ocorrencia, $destiny, $nomeOcorrencia);
    upload($ficha_sinistro, $destiny, $nomeFicha);
    upload($foto_veiculo, $destiny, $nomeFoto);

    // Junta os nomes dos arquivos separados por vírgula para salvar em uma única coluna
    $name_doc = implode(',', [
        $nomeCnh,
        $nomeOcorrencia,
        $nomeFicha,
        $nomeFoto
    ]);
    
    // Protegendo a Query com Prepared Statements para aceitar qualquer texto na descrição sem dar erro
    $sqlInsert = "INSERT INTO sinistros (id_veiculo, id_km_veiculo, anexo_doc, observacao) VALUES (?, ?, ?, ?)";
    
    if ($stmt = mysqli_prepare($conn, $sqlInsert)) {
        // "iiss" significa: inteiro (id_veiculo), inteiro (id_km), string (name_doc), string (descricao)
        mysqli_stmt_bind_param($stmt, "iiss", $id_veiculo, $id_km, $name_doc, $descricao);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    // Retorna o id_missao_motorista como resposta pura do servidor
    // Isso alimenta diretamente o "resp.data" que o seu Axios está esperando no front-end
    echo $id_missao_motorista;
    exit;
}
// ==========================================================================================================================
// 7. ENVIO ASSÍNCRONO GLOBAL PROTOCOLO VIA AXIOS API
// ==========================================================================================================================
//#####################################################################
//formulário de envio da descrição do problema do veículo
if (isset($_POST['form-cad-problema-veiculo'])) {

    $id_km_veiculo    = $_POST['id_km_veiculo'];
    $detalhe_problema = trim($_POST['report_problem_car']);
    $destiny          = '../foto_avaria/' . $id_km_veiculo . '/';
    $foto_avaria      = $_FILES['foto-avaria'];  
    
    // Garante de forma segura que a pasta física de avarias exista no servidor
    if (!is_dir($destiny)) {
        mkdir($destiny, 0755, true);
    }
    
    // Geração de nome seguro usando as rotinas globais do sistema
    $nomeFotoAvaria = gerarNomeArquivo('foto', $foto_avaria['name']);
    upload($foto_avaria, $destiny, $nomeFotoAvaria);
    
    // 1. INSERÇÃO SEGURA COM PREPARED STATEMENTS (Protege contra aspas simples na descrição)
    $sqlInsert = "INSERT INTO avaria_veiculos (id_km_veiculo, descricao, foto) VALUES (?, ?, ?)";
    if ($stmtInsert = mysqli_prepare($conn, $sqlInsert)) {
        // iss = inteiro (id_km_veiculo), string (detalhe_problema), string (nomeFotoAvaria)
        mysqli_stmt_bind_param($stmtInsert, "iss", $id_km_veiculo, $detalhe_problema, $nomeFotoAvaria);
        mysqli_stmt_execute($stmtInsert);
        mysqli_stmt_close($stmtInsert);
    }
    
    // 2. BUSCA DO ID DA MISSÃO DO MOTORISTA
    $id_missao_motorista = 0;
    $sqlSelect = "SELECT id FROM missao_motoristas WHERE id_km_veiculo = ? LIMIT 1";
    if ($stmtSelect = mysqli_prepare($conn, $sqlSelect)) {
        mysqli_stmt_bind_param($stmtSelect, "i", $id_km_veiculo);
        mysqli_stmt_execute($stmtSelect);
        $result = mysqli_stmt_get_result($stmtSelect);
        
        if ($row = mysqli_fetch_assoc($result)) {
            $id_missao_motorista = $row['id'];
        }
        mysqli_stmt_close($stmtSelect);
    }

    // CORREÇÃO: Dá o eco no ID da missão para responder diretamente ao Axios
    // Isso alimenta perfeitamente o "resp.data" no front-end para rodar o visualDetalheVeiculo()
    echo $id_missao_motorista;
    exit;
}
    
    echo json_encode($dados);
?>