<?php
// Cabeçalhos obrigatórios para API consumida via Axios / React Native
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Responde imediatamente às requisições preflight (OPTIONS) do Axios
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Inclui o arquivo de configuração e a conexão procedural ($conn via mysqli)
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../config/connect.php';
require_once __DIR__ . '/../../../lib/lib_upload_file.php';

// ============================================================================
// 4. ORQUESTRADOR PRINCIPAL (CONTROLLER) - ADAPTADO PARA API REST / REACT NATIVE
// ============================================================================

// ============================================================================
// 1. CAMADA DE REPOSITÓRIO (INFRAESTRUTURA / BANCO DE DADOS)
// ============================================================================
// As funções desta camada permanecem inalteradas, pois já buscam os dados puros.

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
// -> REFATORADA: Agora retorna Arrays Estruturados (JSON-friendly) e não HTML.
// ============================================================================

function domain_analisar_cnh($data_vencimento) {
    if (!$data_vencimento) return null;
    
    $date_current = strtotime(date('Y-m-d'));
    $date_sistem = strtotime($data_vencimento);
    
    if ($date_sistem <= $date_current) {
        return ['tipo' => 'danger', 'mensagem' => 'Sua Habilitação perdeu a validade.'];
    } 
    
    $dias = floor(($date_sistem - $date_current) / 86400);
    if ($dias <= 30) {
        return ['tipo' => 'warning', 'mensagem' => 'Habilitação faltando ' . $dias . ' dias para perder a validade.'];
    }
    
    return null;
}

function domain_analisar_permuta_recebida($permuta) {
    if (!$permuta) return null;
    
    if ($permuta['solicitacao'] == 0) {
        return ['tipo' => 'warning', 'mensagem' => 'Você tem uma solicitação de Permuta pendente.'];
    } elseif ($permuta['solicitacao'] == 1) {
        if ($permuta['autorizacao'] == 0) return ['tipo' => 'success', 'mensagem' => 'Solicitação de permuta aceita.'];
        if ($permuta['autorizacao'] == 1) return ['tipo' => 'success', 'mensagem' => 'Permuta DEFERIDA pela Diretoria.'];
        return ['tipo' => 'danger', 'mensagem' => 'Permuta INDEFERIDA pela Diretoria.'];
    }
    return ['tipo' => 'danger', 'mensagem' => 'Solicitação de permuta Negada.'];
}

function domain_analisar_permuta_enviada($permuta) {
    if (!$permuta || $permuta['solicitacao'] != 1) return null;
    
    if ($permuta['autorizacao'] == 0) return ['tipo' => 'success', 'mensagem' => 'Permutante aceitou sua solicitação.'];
    if ($permuta['autorizacao'] == 1) return ['tipo' => 'success', 'mensagem' => 'Permuta DEFERIDA pela Diretoria.'];
    
    return ['tipo' => 'danger', 'mensagem' => 'Permuta INDEFERIDA pela Diretoria.'];
}

function domain_definir_status_veiculo($km_chegada, $checklist) {
    // Removemos as propriedades CSS (style/border) e deixamos apenas a cor de referência nativa
    if (!empty($km_chegada)) {
        return [
            'situacao' => 'DEVOLVIDO',
            'cor'   => '#166534',
            'has_carguear' => false,
            'id_checklist' => null
        ];
    }
    
    if (!$checklist) {
        return [
            'situacao' => 'AGUARDANDO',
            'cor'   => '#dc2626',
            'has_carguear' => true,
            'id_checklist' => null
        ];
    }

    return [
        'situacao' => 'CARGUEADO',
        'cor'   => '#d97706',
        'has_carguear' => false,
        'id_checklist' => $checklist['id']
    ];
}

// ============================================================================
// 3. CAMADA DE APRESENTAÇÃO (VIEW / UI BUILDER)
// -> COMPLETAMENTE REMOVIDA.
// Funções view_render_lista_vazia() e view_render_item_veiculo() deletadas.
// A interface será inteiramente desenhada pelos componentes do React Native.
// ============================================================================

// ============================================================================
// 4. ORQUESTRADOR PRINCIPAL (CONTROLLER REST API)
// ============================================================================

if (isset($_GET['lista'])) {
    
    // Configura os cabeçalhos para o aplicativo Mobile (Evita erros de CORS no Axios)
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json; charset=utf-8');

    // Inicialização do array de resposta para o Frontend Mobile
    $dados = [
        'veiculos' => [], // Lista nativa de objetos e não mais string HTML
        'alert' => 0,
        'alert_descricao' => '',
        'id_km' => null,
        'id_missao_motorista' => null,
        'profile' => false,
        'alert_hab' => null,
        'alert_permuta' => null,
        'ciente' => false
    ];

    $termo_pesquisa = $_GET['pesquisa'] ?? '';
    $id_usuario_sistema = $_GET['id'] ?? '';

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
    
    if (!empty($missoes)) {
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

            // Mapeando diretamente para o array em vez de concatenar String
            $dados['veiculos'][] = [
                'id' => $id_usuario_sistema,
                'id_missao' => $missao['id'],
                'id_km' => $missao['id_km'],
                'id_missao_motorista' => $missao['id'],
                'placa' => htmlspecialchars($missao['placa'], ENT_QUOTES, 'UTF-8'),
                'modelo' => htmlspecialchars($missao['modelo'], ENT_QUOTES, 'UTF-8'),
                'abastecimento' => htmlspecialchars($missao['abastecimento'], ENT_QUOTES, 'UTF-8'),
                'data_carga' => date('d/m/Y', strtotime($missao['created'])),
                'status' => $status_veiculo['situacao'],
                'cor_borda' => $status_veiculo['cor'],
                'has_carguear' => $status_veiculo['has_carguear'],
                'id_checklist' => $status_veiculo['id_checklist']
            ];
        }
    }

    echo json_encode($dados);
    exit;
}
// =========================================================================
if(isset($_GET['ciente-abastecimento'])){
    
        $id_usuario_sistema = $_GET['id'] ?? '';

        mysqli_query($conn,"INSERT INTO ciencia_abastecimentos (id_efetivo) VALUES ('$id_usuario_sistema')");

}
// =========================================================================================
    // SUB-ROTINA DE ARQUIVOS: CÓPIA RECURSIVA DE DIRETÓRIOS FLUIDA
    // =========================================================================================
    if (!function_exists('copiarPasta')) {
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
        $id_usuario_sistema = 0;
        $sql = "SELECT km_final, id_efetivo_recebendo FROM passagem_cargas WHERE id_km = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $id_km);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($row = mysqli_fetch_assoc($result)) {
                $km_final = $row['km_final'];
                $id_usuario_sistema = $row['id_efetivo_recebendo'];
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
                // TRAVA DE SEGURANÇA CONTRA LOOP INFINITO: 
                // Só tenta copiar se os diretórios tiverem um ID numérico válido maior que zero
                if ($id_km > 0 && $id_km_new > 0) {                    
                    // Insere as fotos associando-as ao novo ID de missão ($id_mm)
                    $sqlInsertCheck = "INSERT INTO checklist_motoristas (id_missao_motorista, lista_item, nivel_combustivel, foto_veiculo) VALUES (?, 'Tudo Ok', 'Cheio', ?)";
                    if ($stmtCheck = mysqli_prepare($conn, $sqlInsertCheck)) {
                        mysqli_stmt_bind_param($stmtCheck, "is", $id_mm, $foto_veiculo_str);
                        mysqli_stmt_execute($stmtCheck);
                        mysqli_stmt_close($stmtCheck);
                    } 
                    // Trâmite físico dos arquivos no storage do servidor
                    $origem  = '../../../app/carga_veiculo/foto_veiculo/' . $id_km . '/';
                    $destino = '../../../app/carga_veiculo/foto_veiculo/' . $id_km_new . '/';
                    $copia_status = copiarPasta($origem, $destino);
                    $debug['banco_dados']['copia_fisica_diretorio_status'] = $copia_status ? 'sucesso' : 'falha_ou_inexistente';                
                } else {
                    $debug['banco_dados']['copia_fisica_diretorio_status'] = 'abortado_ids_invalidos';
                }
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

//#################################################################################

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
        $destiny = '../../../app/carga_veiculo/foto_veiculo/' . $id_km . '/';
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
// =================================================================================
// ENDPOINT API REACT NATIVE: Retorna os dados da Vistoria/Carga em formato JSON
// Rota acionada: veiculos/controller.php?visualizar-detalhes-app=1&id=XX
// =================================================================================
if (isset($_GET['visualizar-detalhes-app'])) {
    header('Content-Type: application/json; charset=utf-8');

    $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://www.appscmg.com.br" : "http://192.168.0.105/cmg";
    
    $id_missao_motorista = (int)$_GET['id'];
    $payload = [
        'success' => false,
        'message' => 'Veículo não encontrado.',
        'dados' => null
    ];

    if ($id_missao_motorista > 0) {
        
        // 1. DADOS PRINCIPAIS DO VEÍCULO E MISSÃO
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
            $row = mysqli_fetch_assoc($sql);
            mysqli_stmt_close($stmt);
        }

        if ($row) {
            $id_km = $row['id_km_veiculo'];

            // 2. BUSCAR GIROFLEX
            $giroflex = 'SEM GIROFLEX';
            $sqlGiro = "SELECT g.numeracao FROM giroflex_pagamentos gp
                        INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                        WHERE gp.id_km_veiculo = ?";
            if ($stmtGiro = mysqli_prepare($conn, $sqlGiro)) {
                mysqli_stmt_bind_param($stmtGiro, "i", $id_km);
                mysqli_stmt_execute($stmtGiro);
                $resGiro = mysqli_stmt_get_result($stmtGiro);
                if (mysqli_num_rows($resGiro) > 0) {
                    $rowGiro = mysqli_fetch_assoc($resGiro);
                    $giroflex = trim($rowGiro['numeracao']);
                }
                mysqli_stmt_close($stmtGiro);
            }

            // 3. BUSCAR CHECKLIST (Itens e Fotos)
            $checklist = [
                'itens_alterados' => [],
                'fotos' => [],
                'observacao' => ''
            ];
            $sqlCheck = "SELECT lista_item, foto_veiculo, observacao FROM checklist_motoristas WHERE id_missao_motorista = ?";
            if ($stmtCheck = mysqli_prepare($conn, $sqlCheck)) {
                mysqli_stmt_bind_param($stmtCheck, "i", $id_missao_motorista);
                mysqli_stmt_execute($stmtCheck);
                $resCheck = mysqli_stmt_get_result($stmtCheck);
                if (mysqli_num_rows($resCheck) > 0) {
                    $rowCheck = mysqli_fetch_assoc($resCheck);
                    
                    // Converte string CSV para array
                    if (!empty($rowCheck['lista_item'])) {
                        $checklist['itens_alterados'] = array_map('trim', explode(',', $rowCheck['lista_item']));
                    }
                    
                    // Monta URLs completas para o App baixar as imagens
                    if (!empty($rowCheck['foto_veiculo'])) {
                        $fotosArray = array_map('trim', explode(',', $rowCheck['foto_veiculo']));
                        // ATENÇÃO: Ajuste a URL BASE abaixo para o domínio/IP correto do seu servidor PHP
                        //$baseUrlFotos = "https://www.appscmg.com.br/app/carga_veiculo/foto_veiculo/{$id_km}/"; 
                        $baseUrlFotos = "{$url}/app/carga_veiculo/foto_veiculo/{$id_km}/";
                        foreach ($fotosArray as $foto) {
                            $checklist['fotos'][] = $baseUrlFotos . $foto;
                        }
                    }
                    $checklist['observacao'] = $rowCheck['observacao'];
                }
                mysqli_stmt_close($stmtCheck);
            }

            // 3.5. BUSCAR SINISTRO / OCORRÊNCIA DE TRÂNSITO
            $sinistro = [
                'tem_sinistro' => false,
                'id' => null,
                'anexo_doc' => [],
                'sinistro' => '',
                'observacao' => '',
                'created' => '',
                'data_sinistro' => '',
                'anexos_url' => []
            ];

            $sqlSinistro = "SELECT id, sinistro, anexo_doc, observacao, created
                            FROM sinistros
                            WHERE id_km_veiculo = ?
                            LIMIT 1";

            if ($stmtSinistro = mysqli_prepare($conn, $sqlSinistro)) {
                mysqli_stmt_bind_param($stmtSinistro, "i", $id_km);
                mysqli_stmt_execute($stmtSinistro);
                $resSinistro = mysqli_stmt_get_result($stmtSinistro);

                if ($resSinistro && mysqli_num_rows($resSinistro) > 0) {
                    $rowSinistro = mysqli_fetch_assoc($resSinistro);

                    $sinistro['tem_sinistro'] = true;
                    $sinistro['id'] = (int) $rowSinistro['id'];
                    $sinistro['sinistro'] = $rowSinistro['sinistro'] ?? '';
                    $sinistro['observacao'] = $rowSinistro['observacao'] ?? '';
                    $sinistro['created'] = $rowSinistro['created'] ?? '';

                    if (!empty($rowSinistro['created'])) {
                        $sinistro['data_sinistro'] = date(
                            'd/m/Y H:i',
                            strtotime($rowSinistro['created'])
                        );
                    }
                    // anexo_doc armazena nomes separados por vírgula.
                    if (!empty($rowSinistro['anexo_doc'])) {
                        $anexos = array_filter(
                            array_map('trim', explode(',', $rowSinistro['anexo_doc'])),
                            static function ($anexo) {
                                return $anexo !== '';
                            }
                        );

                        $sinistro['anexo_doc'] = array_values($anexos);
                        // Segue a mesma estrutura usada para as fotos da lataria:
                        // /app/carga_veiculo/foto_sinistro/{id_km}/{arquivo}
                        $baseUrlSinistro = "{$url}/app/carga_veiculo/foto_sinistro/{$id_km}/";

                        foreach ($sinistro['anexo_doc'] as $anexo) {
                            $sinistro['anexos_url'][] = $baseUrlSinistro . rawurlencode($anexo);
                        }
                    }
                }

                mysqli_stmt_close($stmtSinistro);
            }

            // 4. BUSCAR AVARIAS DE LATARIA
            $avaria = [
                'tem_avaria' => false,
                'descricao' => '',
                'foto_url' => ''
            ];
            $sqlAvaria = "SELECT descricao, foto FROM avaria_veiculos WHERE id_km_veiculo = ? LIMIT 1";
            if ($stmtAv = mysqli_prepare($conn, $sqlAvaria)) {
                mysqli_stmt_bind_param($stmtAv, "i", $id_km);
                mysqli_stmt_execute($stmtAv);
                $resAv = mysqli_stmt_get_result($stmtAv);
                if (mysqli_num_rows($resAv) > 0) {
                    $rowAv = mysqli_fetch_assoc($resAv);
                    $avaria['tem_avaria'] = true;
                    $avaria['descricao'] = $rowAv['descricao'];
                    //$avaria['foto_url'] = "https://www.appscmg.com.br/app/carga_veiculo/foto_avaria/{$id_km}/" . $rowAv['foto'];
                    $avaria['foto_url'] = "{$url}/app/carga_veiculo/foto_avaria/{$id_km}/" . $rowAv['foto'];
                }
                mysqli_stmt_close($stmtAv);
            }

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
                $passagem_carga = [
                    'status' => 'livre'
                ];
            }else{
                
                $row_pc = mysqli_fetch_assoc($sql_pc);
                $passagem_carga = [
                    'nome' => $row_pc['nome'],
                    'sigla' => $row_pc['sigla'],
                    'data_envio' => date('d/m/Y H:i', strtotime($row_pc['created'])),
                    'data_recebimento' => empty($row_pc['updated']) ? 'Aguardando...' : date('d/m/Y H:i', strtotime($row_pc['updated'])),
                    'status' => 'andamento'
                ];
            }

            // MONTAGEM DO PAYLOAD FINAL EM JSON
            $payload['success'] = true;
            $payload['message'] = 'Dados carregados com sucesso.';
            $payload['dados'] = [
                'id_km_veiculo' => $id_km,
                'id_veiculo' => $row['id_veiculo'],
                'id_deslocamento' => $row['id_deslocamento'],
                'veiculo' => [
                    'placa' => $row['placa'],
                    'modelo' => $row['modelo'],
                    'abastecimento' => $row['abastecimento'],
                    'giroflex' => $giroflex,
                    'deslocamento' => $row['deslocamento'],
                    'data_saida' => date('d/m/Y H:i', strtotime($row['created'])),
                    'km_saida' => $row['km_saida'],
                    'data_retorno' => empty($row['updated']) ? 'Não Entregue' : date('d/m/Y H:i', strtotime($row['updated'])),
                    'km_chegada' => empty($row['km_chegada']) ? '--' : $row['km_chegada']
                ],
                'passagem_carga' => $passagem_carga,
                'checklist' => $checklist,
                'sinistro' => $sinistro,
                'avaria' => $avaria
            ];
        }
    }

    echo json_encode($payload);
    exit;
}

//################################################################################
function gerarNomeArquivo($prefixo, $nomeOriginal)
    {
        // Pega a extensão do arquivo e converte para minúsculo por segurança
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));        
        // Gera uma string contendo apenas números (AnoMesDiaHoraMinutoSegundo + 4 números aleatórios)
        $numeracaoUnica = date('YmdHis') . rand(1000, 9999);
        // Retorna o formato limpo: prefixo-numeracao.extensao
        return "{$prefixo}-{$numeracaoUnica}.{$extensao}";
    }

//##################################################################################
if (isset($_POST['form-descricao-problema'])) {

    $id_veiculo          = $_POST['id_veiculo'];
    $id_km               = $_POST['id_km'];
    $id_missao_motorista = $_POST['id_missao_motorista'];
    $descricao           = trim($_POST['descricao']); 
    $destiny             = '../../../app/carga_veiculo/documentos/' . $id_km . '/';
    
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

    $unlink = "../../../app/carga_veiculo/documentos/".$row['id_km_veiculo']."/".$anexo;
    $upload = "../../../app/carga_veiculo/documentos/".$row['id_km_veiculo']."/";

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

//formulário de envio da descrição do problema do veículo
if (isset($_POST['form-cad-problema-veiculo'])) {

    $id_km_veiculo    = $_POST['id_km_veiculo'];
    $detalhe_problema = trim($_POST['report_problem_car']);
    $destiny          = '../../../app/carga_veiculo/foto_avaria/' . $id_km_veiculo . '/';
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
        $id_efetivo_passando  = 0; // Pega o ID de quem está logado e passando

        // CORREÇÃO APP MOBILE: Se a sessão web não existir, busca quem é o dono do veículo direto no banco
        if ($id_km_veiculo > 0) {
            $sqlDono = mysqli_query($conn, "SELECT id_efetivo FROM missao_motoristas WHERE id_km_veiculo = '$id_km_veiculo' LIMIT 1");
            if ($rowDono = mysqli_fetch_assoc($sqlDono)) {
                $id_efetivo_passando = (int)$rowDono['id_efetivo'];
            }
        }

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
//################################################################################
if(isset($_GET['delete-passagem-carga'])){

    $id_km_veiculo = $_GET['id'];

    mysqli_query($conn,"DELETE FROM passagem_cargas WHERE id_km = '$id_km_veiculo'");

    $sql = mysqli_query($conn,"SELECT id FROM missao_motoristas
                               WHERE id_km_veiculo = '$id_km_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    $dados = $row['id'];
}