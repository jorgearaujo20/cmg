<?php 

    session_start();
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php'; // Fornece a variável global $conn

    $id_usuario_sistema = $_SESSION['ID'] ?? null;
    $ano = $_SESSION['ANO'] ?? null;

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');

    /**
     * Controller Territorial Procedural - Módulo de Multas
     * Alinhado com Clean Architecture e tratamento robusto de erros para evitar HTTP 500
     */
    ini_set('display_errors', 0); 
    error_reporting(E_ALL);

try {

    // =========================================================================
    // CASO DE USO 1: PERSISTÊNCIA DE NOVA MULTA (MUTATION ENDPOINT)
    // =========================================================================
    if (isset($_POST['salvar_nova_multa'])) {    
        // Captura e higieniza dados de entrada (Fail-Fast Validation)
        $ord = !empty($_POST['ord']) ? (int)$_POST['ord'] : null;
        $empresa = trim((string)$_POST['empresa']);
        $numero_doc = trim((string)$_POST['numero_doc']);
        $data_chegada = !empty($_POST['data_chegada_nai_dt']) ? $_POST['data_chegada_nai_dt'] : null;
        $data_envio = trim((string)$_POST['data_envio_nai_dt']);
        $setor = trim((string)$_POST['setor']);
        $numero_notificacao = trim((string)$_POST['numero_notificacao']);
        $tipo_infracao = trim((string)$_POST['tipo_infracao']);
        
        // Higienização financeira: Transforma "R$ 130,16" em 130.16
        $valor_bruto = str_replace(['R$', ' ', '.'], '', (string)$_POST['valor']);
        $valor_bruto = str_replace(',', '.', $valor_bruto);
        $valor = is_numeric($valor_bruto) ? (float)$valor_bruto : 0.00;

        $data_infracao = !empty($_POST['data_infracao']) ? $_POST['data_infracao'] : null;
        
        // Higienização de Placa e Modelo (Imposição de Caixa Alta Sem Espaços para Placa)
        $placa = str_replace(' ', '', mb_strtoupper(trim((string)$_POST['placa']), 'UTF-8'));
        $modelo = mb_strtoupper(trim((string)$_POST['modelo']), 'UTF-8');
        
        $grad = trim((string)$_POST['grad']);
        $condutor = trim((string)$_POST['condutor']);
        $matricula = str_replace('.', '', trim((string)$_POST['matricula']));
        
        $prazo_resposta = !empty($_POST['prazo_resposta']) ? $_POST['prazo_resposta'] : null;
        $retorno_nai = !empty($_POST['retorno_nai']) ? $_POST['retorno_nai'] : null;
        $prazo_apresentacao = !empty($_POST['prazo_apresentacao_condutor']) ? $_POST['prazo_apresentacao_condutor'] : null;
        $solicitou_nip = trim((string)$_POST['condutor_solicitou_nip']);
        
        $pagamento = trim((string)$_POST['pagamento']);
        $procedimentos = trim((string)$_POST['procedimentos']);
        $procedimentos2 = trim((string)$_POST['procedimentos2']);
        $observacao = trim((string)$_POST['observacao']);
        $outros = trim((string)$_POST['outros']);

        // Montagem do Statement Preparado mapeando as colunas reais do multas.sql
        $sqlInsert = "INSERT INTO multas (
            ord, empresa, data_chegada_nai_dt, numero_doc, data_envio_nai_dt, setor, 
            numero_notificacao, tipo_infracao, valor, data_infracao, placa, modelo, 
            grad, condutor, matricula, data_prazo_resposta, data_retorno_nai, data_prazo_apresentacao_condutor, 
            condutor_solicitou_nip, procedimentos, procedimentos2, observacao, pagamento, outros
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sqlInsert);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isssssssdsssssssssssssss", 
                $ord, $empresa, $data_chegada, $numero_doc, $data_envio, $setor,
                $numero_notificacao, $tipo_infracao, $valor, $data_infracao, $placa, $modelo,
                $grad, $condutor, $matricula, $prazo_resposta, $retorno_nai, $prazo_apresentacao,
                $solicitou_nip, $procedimentos, $procedimentos2, $observacao, $pagamento, $outros
            );

            if (mysqli_stmt_execute($stmt)) {
                echo json_encode(['sucesso' => true]);
            } else {
                echo json_encode(['sucesso' => false, 'erro' => 'Falha física de gravação: ' . mysqli_stmt_error($stmt)]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(['sucesso' => false, 'erro' => 'Falha de compilação SQL no cadastro: ' . mysqli_error($conn)]);
        }
        exit;
    }

    // =========================================================================
    // CASO DE USO 2: RECUPERAÇÃO ATÔMICA POR ID (QUERY INDIVIDUAL ENDPOINT)
    // =========================================================================
    if (isset($_GET['detalhe_individual'])) {    
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id <= 0) {
            echo json_encode([
                'sucesso' => false, 
                'erro' => 'Identificador numérico inválido ou zerado fornecido pelo sistema cliente.'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $sqlSelect = "SELECT * FROM multas WHERE id = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sqlSelect);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($resultado)) {
                $formatarDataParaTela = function($dataIso) {
                    if (empty($dataIso) || $dataIso === '0000-00-00') return '';
                    return date('d/m/Y', strtotime($dataIso));
                };

                $registroFormatado = $row;
                
                // CORREÇÃO VISUAL: Mapeado com os nomes exatos das colunas do seu banco
                $registroFormatado['data_chegada_nai_dt']              = $formatarDataParaTela($row['data_chegada_nai_dt'] ?? '');
                $registroFormatado['data_infracao']                     = $formatarDataParaTela($row['data_infracao'] ?? '');
                $registroFormatado['data_prazo_resposta']               = $formatarDataParaTela($row['data_prazo_resposta'] ?? '');
                $registroFormatado['data_retorno_nai']                  = $formatarDataParaTela($row['data_retorno_nai'] ?? '');
                $registroFormatado['data_prazo_apresentacao_condutor']  = $formatarDataParaTela($row['data_prazo_apresentacao_condutor'] ?? '');

                echo json_encode([
                    'sucesso' => true,
                    'registro' => $registroFormatado
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'sucesso' => false, 
                    'erro' => "O registro ID de número {$id} não foi localizado na tabela física do banco."
                ], JSON_UNESCAPED_UNICODE);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode([
                'sucesso' => false, 
                'erro' => 'Falha crítica de compilação SQL na consulta individual: ' . mysqli_error($conn)
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // =========================================================================
    // CASO DE USO 3: BUSCA DINÂMICA FILTRADA (LIST ENDPOINT)
    // =========================================================================
    if (isset($_GET['lista'])) {
        $pesquisa = isset($_GET['pesquisa']) ? trim((string)$_GET['pesquisa']) : '';
        $criterio = isset($_GET['criterio']) ? trim((string)$_GET['criterio']) : 'geral';
        $data_ini = isset($_GET['data_inicio']) ? trim((string)$_GET['data_inicio']) : '';
        $data_fim = isset($_GET['data_fim']) ? trim((string)$_GET['data_fim']) : '';
        
        $dados = [
            'sucesso' => true,
            'lista' => ''
        ];

        if ($criterio === 'datas') {
            $sqlTexto = "SELECT * FROM multas WHERE data_infracao BETWEEN ? AND ? ORDER BY id DESC";
            $stmt = mysqli_prepare($conn, $sqlTexto);
            if (!$stmt) {
                throw new Exception("Falha ao preparar statement de datas: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, "ss", $data_ini, $data_fim);
        } else {
            $campoBanco = match($criterio) {
                'empresa'   => 'empresa',
                'documento' => 'numero_doc',
                'veiculo'   => 'placa', 
                'setor'     => 'setor',
                'condutor'  => 'condutor', 
                default     => 'condutor'
            };
            
            if ($pesquisa === '') {
                $sqlTexto = "SELECT * FROM multas ORDER BY id DESC LIMIT 10";
                $stmt = mysqli_prepare($conn, $sqlTexto);
                if (!$stmt) {
                    throw new Exception("Falha ao preparar statement padrão limpo: " . mysqli_error($conn));
                }
            } else {
                $sqlTexto = "SELECT * FROM multas WHERE $campoBanco LIKE ? ORDER BY id DESC";
                $stmt = mysqli_prepare($conn, $sqlTexto);
                if (!$stmt) {
                    throw new Exception("Falha ao preparar statement relacional ($campoBanco): " . mysqli_error($conn));
                }
                $termoLike = "%{$pesquisa}%";
                mysqli_stmt_bind_param($stmt, "s", $termoLike);
            }            
        }

        if ($stmt) {
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Falha na execução do statement: " . mysqli_stmt_error($stmt));
            }
            
            $resultadoQuery = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($resultadoQuery) === 0) {
                $dados['lista'] = '<tr>
                    <td colspan="8" class="text-center text-muted" style="padding: 30px;">
                        <i class="fas fa-folder-open" style="display:block; font-size:24px; margin-bottom:10px; color:#cbd5e1;"></i>
                        Nenhum registro de multa localizado no sistema.
                    </td>
                </tr>';
            } else {
                while ($row = mysqli_fetch_assoc($resultadoQuery)) {
                    $placa = !empty($row['placa']) ? trim($row['placa']) : 'S/P';
                    $modelo = !empty($row['modelo']) ? trim($row['modelo']) : 'N/A';
                    $data_exibicao = !empty($row['data_chegada_nai_dt']) ? date('d/m/Y', strtotime($row['data_chegada_nai_dt'])) : 'N/A';
                    $data_infracao = !empty($row['data_infracao']) ? date('d/m/Y', strtotime($row['data_infracao'])) : 'N/A';

                    $dados['lista'] .= '<tr class="align-middle">
                        <td class="fw-semibold text-dark">' . htmlspecialchars($row['empresa'], ENT_QUOTES, 'UTF-8') . '</td>
                        <td class="text-muted">' . $data_exibicao . '</td>
                        <td><span class="badge bg-light text-info border">' . htmlspecialchars($row['numero_doc'], ENT_QUOTES, 'UTF-8') . '</span></td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-uppercase" style="letter-spacing:0.5px; font-size:11px;">' . htmlspecialchars($placa, ENT_QUOTES, 'UTF-8') . '</span>
                                <small class="text-muted" style="font-size:11px;">' . htmlspecialchars($modelo, ENT_QUOTES, 'UTF-8') . '</small>
                            </div>
                        </td>
                        <td><span class="badge bg-soft-info text-info">' . htmlspecialchars($row['setor'], ENT_QUOTES, 'UTF-8') . '</span></td>
                        <td class="text-monospace fw-medium">' . htmlspecialchars($row['numero_notificacao'], ENT_QUOTES, 'UTF-8') . '</td>
                        <td class="text-muted">' . $data_infracao . '</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-modern-action btn-info btn-visual" data-id="' . $row['id'] . '" data-bs-toggle="tooltip" title="Visualizar Detalhes Multas.">DETALHES
                            </button>
                        </td>
                    </tr>';
                }
            }
            mysqli_stmt_close($stmt);
        }

        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // =========================================================================
    // CASO DE USO EXTRA: ATUALIZAÇÃO SÍNCRONA DE DADOS (UPDATE MUTATION ENDPOINT)
    // =========================================================================
    if (isset($_POST['atualizar_multa'])) {
        
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if ($id <= 0) {
            echo json_encode(['sucesso' => false, 'erro' => 'Identificador ID primário ausente na requisição.']);
            exit;
        }

        // Captura, sanitiza e prepara dados enviados pela interface cliente
        $ord = !empty($_POST['ord']) ? (int)$_POST['ord'] : null;
        $empresa = trim((string)$_POST['empresa']);
        $numero_doc = trim((string)$_POST['numero_doc']);
        $data_chegada = !empty($_POST['data_chegada_nai_dt']) ? $_POST['data_chegada_nai_dt'] : null;
        $data_envio = trim((string)$_POST['data_envio_nai_dt']);
        $setor = trim((string)$_POST['setor']);
        $numero_notificacao = trim((string)$_POST['numero_notificacao']);
        $tipo_infracao = trim((string)$_POST['tipo_infracao']);
        
        // Desmembra a máscara monetária "R$ 130,16" para ponto flutuante real (130.16)
        $valor_bruto = str_replace(['R$', ' ', '.'], '', (string)$_POST['valor']);
        $valor_bruto = str_replace(',', '.', $valor_bruto);
        $valor = is_numeric($valor_bruto) ? (float)$valor_bruto : 0.00;

        $data_infracao = !empty($_POST['data_infracao']) ? $_POST['data_infracao'] : null;
        
        $placa = str_replace(' ', '', mb_strtoupper(trim((string)$_POST['placa']), 'UTF-8'));
        $modelo = mb_strtoupper(trim((string)$_POST['modelo']), 'UTF-8');
        
        $grad = trim((string)$_POST['grad']);
        $condutor = trim((string)$_POST['condutor']);
        $matricula = str_replace('.', '', trim((string)$_POST['matricula']));
        
        $prazo_resposta = !empty($_POST['prazo_resposta']) ? $_POST['prazo_resposta'] : null;
        $retorno_nai = !empty($_POST['retorno_nai']) ? $_POST['retorno_nai'] : null;
        $prazo_apresentacao = !empty($_POST['prazo_apresentacao_condutor']) ? $_POST['prazo_apresentacao_condutor'] : null;
        $solicitou_nip = trim((string)$_POST['condutor_solicitou_nip']);
        
        $pagamento = trim((string)$_POST['pagamento']);
        $procedimentos = trim((string)$_POST['procedimentos']);
        $procedimentos2 = trim((string)$_POST['procedimentos2']);
        $observacao = trim((string)$_POST['observacao']);
        $outros = trim((string)$_POST['outros']);

        // Executa o script de modificação mapeando com exatidão as colunas físicas (multas.sql)
        $sqlUpdate = "UPDATE multas SET 
            ord = ?, empresa = ?, data_chegada_nai_dt = ?, numero_doc = ?, data_envio_nai_dt = ?, setor = ?, 
            numero_notificacao = ?, tipo_infracao = ?, valor = ?, data_infracao = ?, placa = ?, modelo = ?, 
            grad = ?, condutor = ?, matricula = ?, data_prazo_resposta = ?, data_retorno_nai = ?, data_prazo_apresentacao_condutor = ?, 
            condutor_solicitou_nip = ?, procedimentos = ?, procedimentos2 = ?, observacao = ?, pagamento = ?, outros = ?
        WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sqlUpdate);
        
        if ($stmt) {
            // Vincula 24 variáveis + 1 ID de controle ao final ("...sssssssssssssssssssssssi")
            mysqli_stmt_bind_param($stmt, "isssssssdsssssssssssssssi", 
                $ord, $empresa, $data_chegada, $numero_doc, $data_envio, $setor,
                $numero_notificacao, $tipo_infracao, $valor, $data_infracao, $placa, $modelo,
                $grad, $condutor, $matricula, $prazo_resposta, $retorno_nai, $prazo_apresentacao,
                $solicitou_nip, $procedimentos, $procedimentos2, $observacao, $pagamento, $outros,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                echo json_encode(['sucesso' => true]);
            } else {
                echo json_encode(['sucesso' => false, 'erro' => 'Erro físico ao atualizar dados: ' . mysqli_stmt_error($stmt)]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(['sucesso' => false, 'erro' => 'Falha interna na compilação do driver SQL de modificação: ' . mysqli_error($conn)]);
        }
        exit;
    }

    // =========================================================================
    // CASO DE USO EXTRA: REMOÇÃO FÍSICA DE REGISTRO (DELETE MUTATION ENDPOINT)
    // =========================================================================
    if (isset($_POST['deletar_multa'])) {
        
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if ($id <= 0) {
            echo json_encode([
                'sucesso' => false, 
                'erro' => 'Identificador inválido fornecido para a rotina de descarte.'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Statement Preparado para segurança estrita de integridade contra injeções destrutivas
        $sqlDelete = "DELETE FROM multas WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sqlDelete);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if (mysqli_stmt_execute($stmt)) {
                // Verifica se alguma linha física foi realmente afetada no banco
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo json_encode(['sucesso' => true]);
                } else {
                    echo json_encode([
                        'sucesso' => false, 
                        'erro' => 'O registro não foi excluído pois já não constava na base.'
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                echo json_encode([
                    'sucesso' => false, 
                    'erro' => 'Falha de execução no driver do MariaDB: ' . mysqli_stmt_error($stmt)
                ], JSON_UNESCAPED_UNICODE);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode([
                'sucesso' => false, 
                'erro' => 'Falha interna na compilação do compilador SQL de exclusão: ' . mysqli_error($conn)
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    echo json_encode(['sucesso' => false, 'erro' => 'Operação de escopo desconhecido.']);

} catch (Exception $excecaoInesperada) {
    http_response_code(200); 
    echo json_encode([
        'sucesso' => false,
        'lista' => "<tr><td colspan='8' class='text-center text-danger' style='padding: 20px;'><i class='fas fa-exclamation-triangle'></i> Erro de Processamento Interno (PHP): " . htmlspecialchars($excecaoInesperada->getMessage(), ENT_QUOTES, 'UTF-8') . "</td></tr>"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

?>