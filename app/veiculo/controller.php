<?php
    session_start();
    include_once __DIR__.'/../../config/config.php';
    include_once __DIR__.'/../../config/connect.php';
    include_once __DIR__.'/../componentes/selects/select.php';
    include_once __DIR__.'/../../lib/lib_upload_file.php';
    include_once __DIR__.'/visualizacao_detalhes_veiculo.php';
    header('Content-Type: application/json');

    $id_usuario_sistema = $_SESSION['ID'] ?? null;
    $ano = $_SESSION['ANO'] ?? date('Y');
    $dados = null;

// =============================================================================
// HELPERS DE INFRAESTRUTURA
// =============================================================================

    /**
     * Executa uma consulta preparada (proteção contra SQL injection).
     * Retorna o mysqli_result em SELECT, ou true/false em INSERT/UPDATE/DELETE.
     * Obs.: parâmetros 's' preservam o comportamento das queries antigas,
     * que enviavam todos os valores entre aspas.
     */
    function db_exec($conn, string $sql, string $types = '', array $params = [])
    {
        $stmt = mysqli_prepare($conn, $sql);
        if ($types !== '') {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        $ok  = mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        return $res === false ? $ok : $res;
    }

    /** Primeira linha de um SELECT preparado (ou null). */
    function db_row($conn, string $sql, string $types = '', array $params = []): ?array
    {
        $res = db_exec($conn, $sql, $types, $params);
        return ($res instanceof mysqli_result) ? (mysqli_fetch_assoc($res) ?: null) : null;
    }

    /** Nome de arquivo seguro para upload (sem caminhos do tipo ../). */
    function nome_arquivo_seguro(string $nome): string
    {
        return basename(str_replace('\\', '/', $nome));
    }

// =============================================================================
// REGRA DE DISPONIBILIDADE
// =============================================================================

    /**
     * REGRA DE NEGÓCIO (inalterada): o veículo fica INDISPONÍVEL quando o último
     * registro em km_veiculos ainda não tem km_chegada (pagamento em aberto).
     * Correção: km_chegada é INT NULL no banco; antes apenas '' era considerado
     * e todos os veículos em missão apareciam como "Disponível".
     */
    function disponibilidadeVeiculo(int $idStatus, ?int $ultimoKmId, $kmChegada, $idDeslocamento): array
    {
        if ($idStatus !== 1) {
            return ['classe' => 'inativo', 'texto' => 'Inativo', 'motivo' => ''];
        }
        $emAberto = $ultimoKmId !== null && ($kmChegada === null || $kmChegada === '');
        if (!$emAberto) {
            return ['classe' => 'disponivel', 'texto' => 'Disponível', 'motivo' => ''];
        }
        // Apenas informativo: motivo conforme o tipo de deslocamento em aberto
        $motivos = [3 => 'Na oficina', 5 => 'Emprestado', 6 => 'Na locadora'];
        return [
            'classe' => 'indisponivel',
            'texto'  => 'Indisponível',
            'motivo' => $motivos[(int) $idDeslocamento] ?? 'Em missão'
        ];
    }

    // Último registro de km de cada veículo (mesmo critério de antes: maior id)
    $SQL_ULTIMO_KM = "LEFT JOIN km_veiculos ku ON ku.id = (SELECT MAX(k2.id) FROM km_veiculos k2 WHERE k2.id_veiculo = v.id)";

// =============================================================================
// LISTAGEM
// =============================================================================

    if (isset($_GET['lista'])) {
        $pesquisa = trim($_GET['pesquisa'] ?? '');

        $sqlBase = "SELECT v.id, v.placa, v.modelo, c.nome AS categoria, p.nome AS patrimonio,
                           l.nome AS tipo_patrimonio, v.id_status, v.abastecimento,
                           ku.id AS ultimo_km_id, ku.km_chegada AS ultimo_km_chegada,
                           ku.id_deslocamento AS ultimo_deslocamento
                    FROM veiculos v
                    INNER JOIN categorias c ON c.id = v.id_categoria
                    INNER JOIN pertences p ON p.id = v.id_pertence
                    INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                    $SQL_ULTIMO_KM";

        if ($pesquisa === '') {
            $result = db_exec($conn, $sqlBase . " ORDER BY v.id DESC LIMIT 10");
        } else {
            $like = "%{$pesquisa}%";
            $result = db_exec($conn, $sqlBase . " WHERE (v.placa LIKE ? OR v.modelo LIKE ? OR c.nome LIKE ? OR l.nome LIKE ?)",
                              'ssss', [$like, $like, $like, $like]);
        }

        $dados['lista'] = '';

        while ($row = mysqli_fetch_assoc($result)) {
            $disp = disponibilidadeVeiculo(
                (int) $row['id_status'],
                $row['ultimo_km_id'] !== null ? (int) $row['ultimo_km_id'] : null,
                $row['ultimo_km_chegada'],
                $row['ultimo_deslocamento']
            );
            $motivo = $disp['motivo'] !== ''
                ? '<span class="cmg-vehicle__model" style="display:block;margin-top:4px;">' . esc($disp['motivo']) . '</span>'
                : '';

            $dados['lista'] .= '
            <tr>
                <td>
                    <div class="cmg-vehicle">
                        <span class="cmg-plate">' . esc($row['placa']) . '</span>
                        <span class="cmg-vehicle__model">' . esc($row['modelo']) . '</span>
                    </div>
                </td>
                <td class="d-none d-md-table-cell"><span class="cmg-tag">' . esc($row['categoria']) . '</span></td>
                <td class="d-none d-md-table-cell cmg-text-strong">' . esc($row['patrimonio'] . ' - ' . $row['tipo_patrimonio']) . '</td>
                <td class="d-none d-md-table-cell cmg-text-strong">
                    <i class="fas fa-gas-pump" style="color: var(--ink-400); margin-right: 6px;"></i>' . esc($row['abastecimento'] ?? 'N/A') . '
                </td>
                <td>
                    <span class="cmg-pill cmg-pill--' . $disp['classe'] . '">' . $disp['texto'] . '</span>' . $motivo . '
                </td>
                <td class="text-right">
                    <a href="#" class="btn-visual cmg-btn-ver" data-id="' . (int) $row['id'] . '"><i class="fas fa-eye"></i> Ver</a>
                </td>
            </tr>';
        }
    }

    // Resumo da frota para os KPIs (somente leitura; mesma regra da lista)
    if (isset($_GET['resumo-frota'])) {
        $row = db_row($conn, "SELECT
                    SUM(v.id_status = 1)  AS ativos,
                    SUM(v.id_status <> 1) AS inativos,
                    SUM(v.id_status = 1 AND ku.id IS NOT NULL AND ku.km_chegada IS NULL) AS indisponiveis
                FROM veiculos v
                $SQL_ULTIMO_KM");
        $ativos        = (int) ($row['ativos'] ?? 0);
        $indisponiveis = (int) ($row['indisponiveis'] ?? 0);
        $dados = [
            'ativos'        => $ativos,
            'inativos'      => (int) ($row['inativos'] ?? 0),
            'indisponiveis' => $indisponiveis,
            'disponiveis'   => $ativos - $indisponiveis
        ];
    }

// =============================================================================
// SELECTS (marca / modelo / categoria / patrimônio / locadora)
// =============================================================================

    if (isset($_GET['select_marca'])) {
        $res = db_exec($conn, "SELECT id, nome FROM veiculo_marcas");
        $dados['marca'] = '<option selected>Selecione</option>';
        while ($row = mysqli_fetch_assoc($res)) {
            $dados['marca'] .= '<option value="' . (int) $row['id'] . '">' . esc($row['nome']) . '</option>';
        }
        $res = db_exec($conn, "SELECT id, nome FROM veiculo_modelos");
        $dados['modelo'] = '<option selected>Selecione</option>';
        while ($row = mysqli_fetch_assoc($res)) {
            $dados['modelo'] .= '<option value="' . (int) $row['id'] . '">' . esc($row['nome']) . '</option>';
        }
    }

    if (isset($_GET['modelo-referencia'])) {
        $res = db_exec($conn, "SELECT id, nome FROM veiculo_modelos WHERE id_marca = ?", 's', [$_GET['id'] ?? '']);
        if (mysqli_num_rows($res) == 0) {
            $dados = '<option selected>Sem Modelos</option>';
        } else {
            $dados = '<option selected>Selecione</option>';
            while ($row = mysqli_fetch_assoc($res)) {
                $dados .= '<option value="' . (int) $row['id'] . '">' . esc($row['nome']) . '</option>';
            }
        }
    }

    if (isset($_GET['select'])) {
        $dados = ['categoria'  => selectsId($conn, 'categorias', 1),
                  'patrimonio' => selectsId($conn, 'pertences', 1),
                  'locadora'   => selectsId($conn, 'locadoras', 1)
                 ];
    }

    // Adicionando modelo de veículo
    if (isset($_GET['adicionar-modelo-veiculo'])) {
        $nomeModelo = ucfirst(strtolower($_GET['modelo'] ?? ''));
        db_exec($conn, "INSERT INTO veiculo_modelos (id_marca, nome) VALUES (?, ?)", 'ss', [$_GET['id'] ?? '', $nomeModelo]);
    }

// =============================================================================
// CADASTRO / EDIÇÃO / EXCLUSÃO DE VEÍCULO
// =============================================================================

    if (isset($_POST['form-adicionar-veiculo'])) {
        $placa = str_replace([" ", "-"], "", strtoupper($_POST['placa'] ?? ''));

        $marca           = $_POST['marca'] ?? '';
        $modelo          = $_POST['modelo'] ?? '';
        $categoria       = $_POST['categoria'] ?? '';
        $patrimonio      = $_POST['patrimonio'] ?? '';
        $abastecimento   = $_POST['abastecimento'] ?? '';
        $renavam         = $_POST['renavam'] ?? '';
        $cor             = strtoupper($_POST['cor'] ?? '');
        $ano             = $_POST['ano'] ?? '';
        $cartao          = $_POST['cartao'] ?? '';
        $locadora        = empty($_POST['locadora']) ? 0 : $_POST['locadora'];
        $tipo_patrimonio = empty($_POST['tipo_patrimonio']) ? 1 : $_POST['tipo_patrimonio'];

        if (empty($placa) || empty($marca) || empty($modelo) || empty($abastecimento)) {
            $dados = ['sucesso' => false, 'erro' => 'Placa, marca, modelo e abastecimento são obrigatórios!'];
        } elseif (strlen($placa) != 7) {
            $dados = ['sucesso' => false, 'erro' => 'A placa deve conter exatamente 7 caracteres (Ex: ABC1234 ou ABC1D23).'];
        } else {
            $rowM = db_row($conn, "SELECT ma.nome AS marca, mo.nome AS modelo
                                   FROM veiculo_marcas ma
                                   INNER JOIN veiculo_modelos mo ON ma.id = mo.id_marca
                                   WHERE ma.id = ? AND mo.id = ?", 'ii', [$marca, $modelo]);

            if (!$rowM) {
                $dados = ['sucesso' => false, 'erro' => 'Marca ou Modelo inválidos.'];
            } else {
                $modelo_marca = strtoupper($rowM['marca'] . '/' . $rowM['modelo']);

                if (db_row($conn, "SELECT id FROM veiculos WHERE placa = ?", 's', [$placa])) {
                    $dados = ['sucesso' => false, 'erro' => 'Esta placa já está cadastrada!'];
                } else {
                    $nome_imagem = null;
                    $upload_ok   = true;

                    if (!empty($_FILES['crlv']['name'])) {
                        $nomeArquivo = nome_arquivo_seguro($_FILES['crlv']['name']);
                        if (upload($_FILES['crlv'], 'crlv/' . $placa . '/', $nomeArquivo)) {
                            $nome_imagem = $nomeArquivo;
                        } else {
                            $upload_ok = false;
                            $dados = ['sucesso' => false, 'erro' => 'Falha ao enviar arquivo CRLV.'];
                        }
                    }

                    if ($upload_ok) {
                        $stmtI = mysqli_prepare($conn, "INSERT INTO veiculos (placa, modelo, cor, id_pertence, id_tipo_patrimonio, locadora, id_categoria, abastecimento, ano, renavam, numero_cartao, imagem)
                                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        mysqli_stmt_bind_param($stmtI, "sssiiiisssss",
                            $placa, $modelo_marca, $cor, $patrimonio, $tipo_patrimonio,
                            $locadora, $categoria, $abastecimento, $ano, $renavam, $cartao, $nome_imagem
                        );

                        if (mysqli_stmt_execute($stmtI)) {
                            $dados = ['sucesso' => true, 'id_veiculo' => mysqli_insert_id($conn)];
                        } else {
                            $dados = ['sucesso' => false, 'erro' => 'Erro ao salvar no banco: ' . mysqli_error($conn)];
                        }
                    }
                }
            }
        }
    }

    // Visualização de detalhes do veículo
    if (isset($_GET['visualizar-detalhes-veiculo'])) {
        $id_veiculo = (int) $_GET['id'];
        $vehicle = getVehicleById($conn, $id_veiculo);

        if (!$vehicle) {
            $dados['lista'] = '<div class="alert alert-danger">Veículo não encontrado.</div>';
            $dados['btn'] = '';
            $dados['lista_deslocamento'] = '';
        } else {
            $dados['lista']              = renderDetalheVeiculo($conn, $vehicle);
            $dados['btn']                = renderAcoesVeiculo($vehicle);
            $dados['lista_deslocamento'] = getDeslocamentoHtml($conn, $id_veiculo);
        }
    }

    // Editar veículo: carrega dados para o modal
    if (isset($_GET['editar-veiculo'])) {
        $row = db_row($conn, "SELECT * FROM veiculos WHERE id = ?", 'i', [$_GET['id'] ?? 0]);

        if ($row) {
            // Separação MARCA / MODELO / DESCRIÇÃO a partir de "MARCA/MODELO - DESCRIÇÃO"
            $partesBarra = explode('/', $row['modelo']);
            $nome_marca  = trim($partesBarra[0] ?? '');
            $resto       = trim($partesBarra[1] ?? '');

            // Modelos que contêm hífen e não devem ser "quebrados"
            $modelosComHifen = ['T-CROSS', 'COROLLA-CROSS', 'HB-20', 'FIAT-500', 'ZR-V'];

            $nome_modelo = '';
            $descricao   = '';
            $encontrouProtegido = false;

            foreach ($modelosComHifen as $protegido) {
                if (stripos($resto, $protegido) === 0) {
                    $nome_modelo = $protegido;
                    $descricao   = ltrim(trim(substr($resto, strlen($protegido))), '- ');
                    $encontrouProtegido = true;
                    break;
                }
            }

            if (!$encontrouProtegido) {
                if (strpos($resto, '-') !== false) {
                    $partesHifen = explode('-', $resto, 2);
                    $nome_modelo = trim($partesHifen[0]);
                    $descricao   = trim($partesHifen[1]);
                } else {
                    $nome_modelo = $resto;
                }
            }

            $id_marca = 0;
            if ($nome_marca !== '') {
                $m = db_row($conn, "SELECT id FROM veiculo_marcas WHERE nome = ? LIMIT 1", 's', [$nome_marca]);
                $id_marca = $m['id'] ?? 0;
            }

            $id_modelo_db = 0;
            if ($nome_modelo !== '') {
                $mod = db_row($conn, "SELECT id FROM veiculo_modelos WHERE nome = ? AND id_marca = ? LIMIT 1", 'si', [$nome_modelo, $id_marca]);
                $id_modelo_db = $mod['id'] ?? 0;
            }

            $row['id_marca_veiculo']  = $id_marca;
            $row['id_modelo_veiculo'] = $id_modelo_db;
            $row['veiculo_descricao'] = $descricao;

            $dados = $row;
        }
    }

    // Formulário de edição de veículo
    if (isset($_POST['form-editar-veiculo'])) {
        $id_veiculo = $_POST['id'] ?? '';
        $placa      = str_replace([" ", "-"], "", strtoupper($_POST['placa'] ?? ''));

        $marca           = $_POST['marca'] ?? '';
        $modelo          = $_POST['modelo'] ?? '';
        $descricao       = strtoupper($_POST['descricao'] ?? '');
        $categoria       = $_POST['categoria'] ?? '';
        $patrimonio      = $_POST['patrimonio'] ?? '';
        $abastecimento   = $_POST['abastecimento'] ?? '';
        $renavam         = $_POST['renavam'] ?? '';
        $cor             = strtoupper($_POST['cor'] ?? '');
        $ano             = $_POST['ano'] ?? '';
        $cartao          = $_POST['cartao'] ?? '';
        $locadora        = empty($_POST['locadora']) ? 0 : $_POST['locadora'];
        $tipo_patrimonio = empty($_POST['tipo_patrimonio']) ? 1 : $_POST['tipo_patrimonio'];

        if (empty($id_veiculo) || empty($placa) || empty($marca) || empty($modelo)) {
            $dados = ['sucesso' => false, 'erro' => 'Campos obrigatórios ausentes!'];
        } elseif (strlen($placa) != 7) {
            $dados = ['sucesso' => false, 'erro' => 'A placa deve conter 7 caracteres.'];
        } else {
            $rowM = db_row($conn, "SELECT ma.nome AS marca, mo.nome AS modelo
                                   FROM veiculo_marcas ma
                                   INNER JOIN veiculo_modelos mo ON ma.id = mo.id_marca
                                   WHERE ma.id = ? AND mo.id = ?", 'ii', [$marca, $modelo]);

            if (!$rowM) {
                $dados = ['sucesso' => false, 'erro' => 'Marca ou Modelo inválidos.'];
            } else {
                $modelo_marca = strtoupper($rowM['marca'] . '/' . $rowM['modelo']);
                if (!empty($descricao)) {
                    $modelo_marca .= ' - ' . $descricao;
                }

                if (db_row($conn, "SELECT id FROM veiculos WHERE placa = ? AND id <> ?", 'si', [$placa, $id_veiculo])) {
                    $dados = ['sucesso' => false, 'erro' => 'Esta placa já pertence a outro veículo!'];
                } else {
                    $stmtU = mysqli_prepare($conn, "UPDATE veiculos SET
                                                        placa = ?, modelo = ?, cor = ?, id_pertence = ?, id_tipo_patrimonio = ?,
                                                        locadora = ?, id_categoria = ?, abastecimento = ?, ano = ?, renavam = ?,
                                                        numero_cartao = ?
                                                    WHERE id = ?");
                    mysqli_stmt_bind_param($stmtU, "sssiiiissssi",
                        $placa, $modelo_marca, $cor, $patrimonio, $tipo_patrimonio,
                        $locadora, $categoria, $abastecimento, $ano, $renavam, $cartao,
                        $id_veiculo
                    );

                    if (mysqli_stmt_execute($stmtU)) {
                        $dados = ['sucesso' => true, 'mensagem' => 'Veículo atualizado com sucesso!', 'id_veiculo' => $id_veiculo];
                    } else {
                        $dados = ['sucesso' => false, 'erro' => 'Erro ao atualizar: ' . mysqli_error($conn)];
                    }
                }
            }
        }
    }

    // Excluir veículo (somente se nunca teve movimentação)
    if (isset($_GET['excluir-veiculo'])) {
        $id_veiculo = $_GET['id'] ?? '';
        $dados = true;

        if (!db_row($conn, "SELECT id FROM km_veiculos WHERE id_veiculo = ? LIMIT 1", 's', [$id_veiculo])) {
            db_exec($conn, "DELETE FROM veiculos WHERE id = ?", 's', [$id_veiculo]);
        } else {
            $dados = false;
        }
    }

    // Ativar / inativar veículo (botão do modal de detalhes)
    if (isset($_GET['ativar-inativar-veiculo'])) {
        $status = ($_GET['status'] ?? '') == 'ATIVAR' ? 1 : 2;
        db_exec($conn, "UPDATE veiculos SET id_status = ? WHERE id = ?", 'is', [$status, $_GET['id'] ?? '']);
    }

    // Mudar status (rota legada, mantida por compatibilidade)
    if (isset($_GET['mudar-status-veiculo'])) {
        $status = ($_GET['status'] ?? '') == 1 ? 2 : 1;
        db_exec($conn, "UPDATE veiculos SET id_status = ? WHERE id = ?", 'is', [$status, $_GET['id'] ?? '']);
    }

// =============================================================================
// CRLV
// =============================================================================

    if (isset($_GET['editar-anexo-crlv'])) {
        $dados = db_row($conn, "SELECT * FROM veiculos WHERE id = ?", 's', [$_GET['id'] ?? '']);
    }

    if (isset($_POST['form-imagem-crlv'])) {
        $id_veiculo = $_POST['id'] ?? '';
        $row = db_row($conn, "SELECT placa FROM veiculos WHERE id = ?", 's', [$id_veiculo]);

        if ($row && !empty($_FILES['crlv']['name'])) {
            $nomeArquivo = nome_arquivo_seguro($_FILES['crlv']['name']);
            if (upload($_FILES['crlv'], 'crlv/' . $row['placa'] . '/', $nomeArquivo)) {
                db_exec($conn, "UPDATE veiculos SET imagem = ? WHERE id = ?", 'ss', [$nomeArquivo, $id_veiculo]);
            }
        }
    }

    if (isset($_POST['form-edit-imagem-crlv'])) {
        $id_veiculo = $_POST['id'] ?? '';
        $row = db_row($conn, "SELECT placa, imagem FROM veiculos WHERE id = ?", 's', [$id_veiculo]);

        if ($row && !empty($_FILES['crlv']['name'])) {
            // Remove o arquivo anterior somente se ele existir (evita warning no JSON)
            $antigo = 'crlv/' . $row['placa'] . '/' . nome_arquivo_seguro((string) $row['imagem']);
            if (!empty($row['imagem']) && is_file($antigo)) {
                unlink($antigo);
            }

            $nomeArquivo = nome_arquivo_seguro($_FILES['crlv']['name']);
            if (upload($_FILES['crlv'], 'crlv/' . $row['placa'] . '/', $nomeArquivo)) {
                db_exec($conn, "UPDATE veiculos SET imagem = ? WHERE id = ?", 'ss', [$nomeArquivo, $id_veiculo]);
            }
        }
    }

// =============================================================================
// SAÍDA / DEVOLUÇÃO (km_veiculos)
// =============================================================================

    if (isset($_GET['dados-saida-devolucao-veiculo'])) {
        $row = db_row($conn, "SELECT created, updated, km_saida, km_chegada FROM km_veiculos WHERE id = ?", 'i', [$_GET['id'] ?? 0]);

        if ($row) {
            $data_saida = '';
            $horario_saida = '';
            if (!empty($row['created'])) {
                $partes_saida  = explode(' ', $row['created']);
                $data_saida    = $partes_saida[0];
                $horario_saida = $partes_saida[1] ?? '';
            }

            $data_chegada = '';
            $horario_chegada = '';
            if (!empty($row['updated']) && $row['km_chegada'] !== null) {
                $partes_chegada  = explode(' ', $row['updated']);
                $data_chegada    = $partes_chegada[0];
                $horario_chegada = $partes_chegada[1] ?? '';
            }

            $dados = [
                'data_saida'      => $data_saida,
                'horario_saida'   => $horario_saida,
                'data_chegada'    => $data_chegada,
                'horario_chegada' => $horario_chegada,
                'km_saida'        => $row['km_saida'],
                'km_chegada'      => $row['km_chegada'],
                'em_transito'     => empty($data_chegada)
            ];
        } else {
            $dados = ['erro' => 'Registro não encontrado'];
        }
    }

    if (isset($_GET['editar-saida-devolucao-veiculo'])) {
        $id_km = (int) $_GET['id'];
        // Ordem: 0:DataS, 1:HoraS, 2:DataC, 3:HoraC, 4:KmS, 5:KmC
        $dados_form = explode(',', $_GET['dados'] ?? '');

        $montarData = function ($data, $hora) {
            if (empty($data) || empty($hora)) return null;
            $data = trim($data);
            $hora = trim($hora);
            $dt = DateTime::createFromFormat('Y-m-d H:i', $data . ' ' . $hora)
               ?: DateTime::createFromFormat('Y-m-d H:i:s', $data . ' ' . $hora);
            return $dt ? $dt->format('Y-m-d H:i:s') : null;
        };

        $created    = $montarData($dados_form[0] ?? '', $dados_form[1] ?? '');
        $updated    = $montarData($dados_form[2] ?? '', $dados_form[3] ?? '');
        $km_saida   = !empty($dados_form[4]) ? (float) $dados_form[4] : 0;
        $km_chegada = (!empty($dados_form[5]) && $dados_form[5] !== 'null') ? (float) $dados_form[5] : null;

        $ok = db_exec($conn, "UPDATE km_veiculos SET km_saida = ?, km_chegada = ?, created = ?, updated = ? WHERE id = ?",
                      'ddssi', [$km_saida, $km_chegada, $created, $updated, $id_km]);

        if ($ok) {
            $row_v = db_row($conn, "SELECT id_veiculo FROM km_veiculos WHERE id = ?", 'i', [$id_km]);
            $dados = $row_v['id_veiculo'] ?? false;
        } else {
            $dados = false;
        }
    }

// =============================================================================
// LOCAÇÃO EVENTUAL
// =============================================================================

    if (isset($_GET['excluir-locacao-entrada'])) {
        $id = $_GET['id'] ?? '';
        $row = db_row($conn, "SELECT id_veiculo FROM locacao_entrada_veiculos WHERE id = ?", 's', [$id]);
        $dados = $row['id_veiculo'] ?? null;
        db_exec($conn, "DELETE FROM locacao_entrada_veiculos WHERE id = ?", 's', [$id]);
    }

    if (isset($_GET['delete-veiculo-substituto'])) {
        $id = $_GET['id'] ?? '';
        $row = db_row($conn, "SELECT lev.id_veiculo FROM locacao_veiculo_substitutos lvs
                              INNER JOIN locacao_entrada_veiculos lev ON lev.id = lvs.id_locacao
                              WHERE lvs.id = ?", 's', [$id]);
        $dados = $row['id_veiculo'] ?? null;
        db_exec($conn, "DELETE FROM locacao_veiculo_substitutos WHERE id = ?", 's', [$id]);
    }

    if (isset($_GET['busca-veiculo-substituto-locacao'])) {
        $res = db_exec($conn, "SELECT id, placa, modelo FROM veiculos WHERE placa LIKE ?", 's', ['%' . ($_GET['placa'] ?? '') . '%']);
        $dados = '';
        if (mysqli_num_rows($res) <= 0) {
            $dados .= '<a href="#" class="list-group-item list-group-item-action text-danger">Veículo não encontrado!</a>';
        } else {
            while ($row = mysqli_fetch_assoc($res)) {
                $dados .= '<a href="#" class="list-group-item list-group-item-action btn-keep-veiculo" data-id="' . (int) $row['id'] . '">' . esc($row['placa'] . ' ' . $row['modelo']) . '</a>';
            }
        }
    }

    if (isset($_POST['form-inserir-veiculo-substituto'])) {
        $id_locacao = $_POST['id_locacao'] ?? '';
        db_exec($conn, "INSERT INTO locacao_veiculo_substitutos (id_veiculo, id_locacao, data, hora) VALUES (?, ?, ?, ?)",
                'ssss', [$_POST['id_veiculo'] ?? '', $id_locacao, $_POST['data'] ?? '', $_POST['hora'] ?? '']);
        $row = db_row($conn, "SELECT id_veiculo FROM locacao_entrada_veiculos WHERE id = ?", 's', [$id_locacao]);
        $dados = $row['id_veiculo'] ?? null;
    }

    if (isset($_POST['edita-so-locacao-entrada'])) {
        $id = $_POST['id'] ?? '';
        db_exec($conn, "UPDATE locacao_entrada_veiculos SET data = ?, hora = ? WHERE id = ?",
                'sss', [$_POST['data'] ?? '', $_POST['hora'] ?? '', $id]);
        $row = db_row($conn, "SELECT id_veiculo FROM locacao_entrada_veiculos WHERE id = ?", 's', [$id]);
        $dados = $row['id_veiculo'] ?? null;
    }

    if (isset($_GET['editar-dados-locacao-entrada'])) {
        $row  = db_row($conn, "SELECT id, data, hora FROM locacao_entrada_veiculos WHERE id = ?", 's', [$_GET['id'] ?? '']);
        $row0 = $row ? db_row($conn, "SELECT id, data, hora FROM locacao_saida_veiculos WHERE id_locacao_entrada = ?", 's', [$row['id']]) : null;

        $dados = ['id_in'    => $row['id'] ?? null,
                  'data_in'  => $row['data'] ?? null,
                  'hora_in'  => $row['hora'] ?? null,
                  'id_out'   => $row0['id'] ?? null,
                  'data_out' => $row0['data'] ?? null,
                  'hora_out' => $row0['hora'] ?? null
                 ];
    }

    if (isset($_POST['form-editar-dados-locacao'])) {
        $id_in  = $_POST['id_locacao_entrada'] ?? '';
        $id_out = $_POST['id_locacao_saida'] ?? '';
        try {
            db_exec($conn, "UPDATE locacao_entrada_veiculos SET data = ?, hora = ? WHERE id = ?",
                    'sss', [$_POST['data_in'] ?? '', $_POST['hora_in'] ?? '', $id_in]);
            db_exec($conn, "UPDATE locacao_saida_veiculos SET data = ?, hora = ? WHERE id = ?",
                    'sss', [$_POST['data_out'] ?? '', $_POST['hora_out'] ?? '', $id_out]);
            $row = db_row($conn, "SELECT id_veiculo FROM locacao_entrada_veiculos WHERE id = ?", 's', [$id_in]);
            $dados = $row['id_veiculo'] ?? null;
        } catch (\Exception $e) {
            $dados = ['erro' => $e->getMessage()];
        }
    }

    // Abrindo ficha de locação do veículo
    if (isset($_GET['abrir-ficha-locacao'])) {
        $row = db_row($conn, "SELECT l.nome FROM veiculos v
                              INNER JOIN locadoras l ON l.id = v.locadora
                              WHERE v.id = ?", 's', [$_GET['id'] ?? '']);
        $dados = $row['nome'] ?? null;
    }

    // Inserção da ficha de locação do veículo
    if (isset($_POST['form-cadastrar-ficha-locacao'])) {
        $id_veiculo = $_POST['id_veiculo'] ?? '';
        $dados['msg'] = true;
        try {
            db_exec($conn, "INSERT INTO locacao_entrada_veiculos (id_veiculo, locadora, data, hora, km, combustivel, observacao, id_usuario_sistema)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 'ssssssss', [
                $id_veiculo, $_POST['locadora'] ?? '', $_POST['data'] ?? '', $_POST['horario'] ?? '',
                $_POST['km'] ?? '', $_POST['combustivel'] ?? '', $_POST['observacao'] ?? '', $id_usuario_sistema
            ]);
            $dados['id_veiculo'] = $id_veiculo;
        } catch (\Exception $e) {
            $dados['error'] = $e->getMessage();
        }
    }

    // Dados da locadora na entrada da ficha
    if (isset($_GET['dados-locadora-veiculo-entrada'])) {
        $row = db_row($conn, "SELECT id, locadora, data, hora, km FROM locacao_entrada_veiculos WHERE id = ?", 's', [$_GET['id'] ?? '']);
        $dados = ['id'       => $row['id'] ?? null,
                  'locadora' => $row['locadora'] ?? null,
                  'data'     => $row['data'] ?? null,
                  'hora'     => $row['hora'] ?? null,
                  'km'       => $row['km'] ?? null
                 ];
    }

    // Devolução da ficha para a locadora
    if (isset($_POST['form-devolucao-ficha-locacao'])) {
        $id_locacao_entrada = $_POST['id_locacao_entrada'] ?? '';
        $checklist = empty($_POST['checklist']) ? '' : implode(",", $_POST['checklist']);

        db_exec($conn, "INSERT INTO locacao_saida_veiculos (id_locacao_entrada, data, hora, km, combustivel, checklist, observacao, id_usuario_sistema)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 'ssssssss', [
            $id_locacao_entrada, $_POST['data'] ?? '', $_POST['horario'] ?? '', $_POST['km'] ?? '',
            $_POST['combustivel'] ?? '', $checklist, $_POST['observacao'] ?? '', $id_usuario_sistema
        ]);

        $row = db_row($conn, "SELECT id_veiculo FROM locacao_entrada_veiculos WHERE id = ?", 's', [$id_locacao_entrada]);

        // Regra mantida: veículo devolvido à locadora fica inativo
        db_exec($conn, "UPDATE veiculos SET id_status = 2 WHERE id = ?", 's', [$row['id_veiculo'] ?? '']);
        db_exec($conn, "UPDATE locacao_entrada_veiculos SET devolucao = 1 WHERE id = ?", 's', [$id_locacao_entrada]);
    }

    // Confirmação de pagamento da locação
    if (isset($_GET['confirmacao-pagamento-locacao'])) {
        db_exec($conn, "INSERT INTO locacao_pagamentos (id_locacao_entrada) VALUES (?)", 's', [$_GET['id'] ?? '']);
    }

// =============================================================================
// SINISTRO / OFICINA
// =============================================================================

    if (isset($_GET['mostrar-relato-problema-veiculo'])) {
        $row = db_row($conn, "SELECT created, descricao FROM descricao_problema_veiculos
                              WHERE id_km_veiculo = ? AND situacao = 0", 's', [$_GET['id'] ?? '']);
        $dados = $row ? date('d/m/Y', strtotime($row['created'])) . ' - ' . esc($row['descricao']) : 'Sem Registro';
    }

    if (isset($_POST['form-sinistro-veiculo'])) {
        $id_veiculo = $_POST['id_veiculo'] ?? '';
        $id_km      = $_POST['id_km'] ?? '';

        $row = db_row($conn, "SELECT descricao FROM descricao_problema_veiculos WHERE id_km_veiculo = ?", 's', [$id_km]);
        $sinistro = $row['descricao'] ?? '';

        db_exec($conn, "INSERT INTO sinistros (id_veiculo, id_km_veiculo, sinistro) VALUES (?, ?, ?)", 'sss', [$id_veiculo, $id_km, $sinistro]);
        $id_os_oficina = mysqli_insert_id($conn);

        // Correção: próximo número = maior número existente + 1 (antes pegava a primeira linha)
        $rowNum = db_row($conn, "SELECT MAX(numero_os) AS ultimo FROM ordem_servico_oficinas");
        $numero_os = ((int) ($rowNum['ultimo'] ?? 0)) + 1;

        db_exec($conn, "INSERT INTO ordem_servico_oficinas (numero_os, id_sinistro, encaminhamento, observacao) VALUES (?, ?, ?, ?)",
                'ssss', [$numero_os, $id_os_oficina, $_POST['encaminhamento'] ?? '', $_POST['observacao'] ?? '']);

        db_exec($conn, "UPDATE veiculos SET id_status = 2 WHERE id = ?", 's', [$id_veiculo]);

        $dados = $id_os_oficina;
    }

    if (isset($_GET['abertura-os-ofinica'])) {
        $dados = db_row($conn, "SELECT oso.id, oso.numero_os, s.sinistro, e.nome efetivo, pg.nome grad,
                                       v.placa, v.modelo, oso.created, oso.encaminhamento, oso.observacao
                                FROM ordem_servico_oficinas oso
                                INNER JOIN sinistros s ON s.id = oso.id_sinistro
                                INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
                                INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                WHERE s.id = ?", 's', [$_GET['id'] ?? '']);
    }

    if (isset($_GET['detalhe-sinistro-veiculo'])) {
        $row = db_row($conn, "SELECT sinistro, created FROM sinistros WHERE id_veiculo = ?", 's', [$_GET['id'] ?? '']);
        $sinistro = $row ? esc($row['sinistro']) . ' - ' . date('d/m/Y', strtotime($row['created'])) : 'Sem registro';
        $dados = ['sinistro' => $sinistro];
    }

// =============================================================================
// VEÍCULOS EM MISSÃO / DISPONÍVEIS (modal) e ANÁLISE DE PICO
// =============================================================================

    if (isset($_GET['disponibilidade-veiculo'])) {
        $disponibilidade = $_GET['disponibilidade'] ?? '';

        // Regra mantida: último registro de cada veículo, ignorando empréstimos (deslocamento 5)
        $condicao = $disponibilidade == 1
            ? 'kv.km_chegada IS NOT NULL AND kv.id_deslocamento <> 5'
            : 'kv.km_chegada IS NULL AND kv.id_deslocamento <> 5';

        $res = db_exec($conn, "SELECT kv.id_veiculo, v.placa, v.modelo
                               FROM km_veiculos kv
                               INNER JOIN veiculos v ON v.id = kv.id_veiculo AND v.id_status = 1
                               WHERE kv.id = (SELECT MAX(kv2.id) FROM km_veiculos kv2 WHERE kv2.id_veiculo = kv.id_veiculo)
                                 AND $condicao
                               ORDER BY kv.id DESC");

        $situacao = $disponibilidade == 1 ? 'Disponível' : 'Indisponível';
        $cor      = $disponibilidade == 1 ? 'text-success' : 'text-danger';

        $dados = ['lista' => [], 'total' => 0];
        while ($row = mysqli_fetch_assoc($res)) {
            $dados['lista'][] = ['id'       => $row['id_veiculo'],
                                 'veiculo'  => $row['placa'] . ' - ' . $row['modelo'],
                                 'placa'    => $row['placa'],
                                 'modelo'   => $row['modelo'],
                                 'situacao' => $situacao,
                                 'cor'      => $cor
                                ];
        }
        $dados['total'] = count($dados['lista']);
    }

    if (isset($_GET['analise_pico']) && isset($_GET['data_inicio']) && isset($_GET['data_fim'])) {
        $data_inicio = trim($_GET['data_inicio']);
        $data_fim    = trim($_GET['data_fim']);

        if (empty($data_inicio) || empty($data_fim)) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'O período precisa ser informado corretamente.']);
            exit;
        }

        $res = db_exec($conn, "SELECT DATE(created) AS dia_com_mais_saidas_pendentes,
                                      COUNT(DISTINCT id_veiculo) AS quantidade_veiculos
                               FROM km_veiculos
                               WHERE DATE(created) BETWEEN ? AND ?
                                 AND (DATE(updated) > DATE(created) OR updated IS NULL)
                               GROUP BY DATE(created)
                               ORDER BY quantidade_veiculos DESC
                               LIMIT 1", 'ss', [$data_inicio, $data_fim]);

        if ($res instanceof mysqli_result) {
            $linha = mysqli_fetch_assoc($res);
            if ($linha) {
                echo json_encode([
                    'status'     => 'sucesso',
                    'dia'        => date('d/m/Y', strtotime($linha['dia_com_mais_saidas_pendentes'])),
                    'quantidade' => (int) $linha['quantidade_veiculos']
                ]);
            } else {
                echo json_encode(['status' => 'sucesso', 'dia' => 'Sem Registros', 'quantidade' => 0]);
            }
        } else {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Erro interno na base de dados.']);
        }
        exit;
    }

    echo json_encode($dados);
