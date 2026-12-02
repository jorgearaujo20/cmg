<?php
    session_start();
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php'; // Fornece a variável global $conn
    include_once __DIR__.'/models/midia_repository.php';

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');

    /**
     * Controller - Módulo MÍDIA APLICATIVO (DIRTRANS)
     * Gerencia imagens/vídeos exibidos em popup na tela principal do app do motorista.
     */
    ini_set('display_errors', 0);
    error_reporting(E_ALL);

    $id_usuario_sistema = $_SESSION['ID'] ?? null;

    function responder(array $dados): void {
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Barreira de autenticação: somente usuários logados no painel
    if (empty($id_usuario_sistema)) {
        http_response_code(401);
        responder(['sucesso' => false, 'erro' => 'Sessão expirada. Faça login novamente.']);
    }

    /** Converte "aaaa-mm-dd" válido ou retorna null */
    function data_ou_null($valor): ?string {
        $valor = trim((string)$valor);
        if ($valor === '') return null;
        $dt = DateTime::createFromFormat('Y-m-d', $valor);
        return ($dt && $dt->format('Y-m-d') === $valor) ? $valor : null;
    }

    /** Lê e valida os campos de texto/controle comuns a cadastro e edição */
    function capturar_campos(): array {
        $titulo = trim((string)($_POST['titulo'] ?? ''));
        $campos = [
            'titulo'      => mb_substr($titulo, 0, 150, 'UTF-8'),
            'legenda'     => mb_substr(trim((string)($_POST['legenda'] ?? '')), 0, 500, 'UTF-8'),
            'ordem'       => (int)($_POST['ordem'] ?? 0),
            'ativo'       => !empty($_POST['ativo']) ? 1 : 0,
            'data_inicio' => data_ou_null($_POST['data_inicio'] ?? ''),
            'data_fim'    => data_ou_null($_POST['data_fim'] ?? ''),
        ];

        if ($campos['titulo'] === '') {
            responder(['sucesso' => false, 'erro' => 'Informe o título da mídia.']);
        }
        if ($campos['data_inicio'] && $campos['data_fim'] && $campos['data_fim'] < $campos['data_inicio']) {
            responder(['sucesso' => false, 'erro' => 'A data final não pode ser anterior à data inicial.']);
        }
        return $campos;
    }

    /**
     * Valida e grava o arquivo enviado. Retorna dados do arquivo salvo.
     * Interrompe a requisição com erro em caso de falha.
     */
    function processar_upload(array $file): array {
        $codigoErro = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($codigoErro !== UPLOAD_ERR_OK) {
            $mensagens = [
                UPLOAD_ERR_INI_SIZE   => 'O arquivo excede o limite do servidor.',
                UPLOAD_ERR_FORM_SIZE  => 'O arquivo excede o limite permitido.',
                UPLOAD_ERR_PARTIAL    => 'O envio do arquivo foi interrompido. Tente novamente.',
                UPLOAD_ERR_NO_FILE    => 'Selecione uma imagem ou vídeo.',
            ];
            responder(['sucesso' => false, 'erro' => $mensagens[$codigoErro] ?? 'Falha no envio do arquivo.']);
        }

        // Valida o tipo REAL do conteúdo (não confia na extensão enviada)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);

        if (!isset(MIDIA_APP_TIPOS_PERMITIDOS[$mime])) {
            responder(['sucesso' => false, 'erro' => 'Formato não permitido. Use JPG, PNG, WEBP, MP4 ou WEBM.']);
        }

        $info   = MIDIA_APP_TIPOS_PERMITIDOS[$mime];
        $limite = $info['tipo'] === 'imagem' ? MIDIA_APP_LIMITE_IMAGEM : MIDIA_APP_LIMITE_VIDEO;

        if ($file['size'] > $limite) {
            $mb = $limite / 1024 / 1024;
            responder(['sucesso' => false, 'erro' => ($info['tipo'] === 'imagem' ? 'Imagem' : 'Vídeo') . " acima do limite de {$mb}MB."]);
        }

        $destino = midia_app_dir_arquivos();
        if (!is_dir($destino) && !mkdir($destino, 0755, true)) {
            responder(['sucesso' => false, 'erro' => 'Não foi possível criar a pasta de arquivos.']);
        }

        $nome = 'midia-' . bin2hex(random_bytes(8)) . '.' . $info['ext'];
        if (!move_uploaded_file($file['tmp_name'], $destino . $nome)) {
            responder(['sucesso' => false, 'erro' => 'Falha ao gravar o arquivo no servidor.']);
        }

        return ['arquivo' => $nome, 'tipo' => $info['tipo'], 'mime' => $mime, 'tamanho' => (int)$file['size']];
    }

    function remover_arquivo(?string $arquivo): void {
        if ($arquivo && basename($arquivo) === $arquivo) {
            $caminho = midia_app_dir_arquivos() . $arquivo;
            if (is_file($caminho)) @unlink($caminho);
        }
    }

    function buscar_por_id($conn, int $id): ?array {
        $stmt = mysqli_prepare($conn, "SELECT * FROM midia_app WHERE id = ? LIMIT 1");
        if (!$stmt) return null;
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
        return $row ?: null;
    }

    /** Situação de exibição calculada (ativo + período) */
    function situacao_exibicao(array $row): array {
        $hoje = date('Y-m-d');
        if ((int)$row['ativo'] !== 1)                                 return ['Inativa',   'inativa'];
        if (!empty($row['data_inicio']) && $row['data_inicio'] > $hoje) return ['Agendada',  'agendada'];
        if (!empty($row['data_fim']) && $row['data_fim'] < $hoje)       return ['Expirada',  'expirada'];
        return ['Exibindo', 'exibindo'];
    }

    function formatar_tamanho($bytes): string {
        $bytes = (int)$bytes;
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 1, ',', '.') . ' MB';
        return number_format($bytes / 1024, 0, ',', '.') . ' KB';
    }

    function data_br(?string $data): string {
        return $data ? date('d/m/Y', strtotime($data)) : '';
    }

try {

    // =========================================================================
    // LISTAGEM (cards)
    // =========================================================================
    if (isset($_GET['lista'])) {
        $pesquisa = trim((string)($_GET['pesquisa'] ?? ''));
        $filtro   = trim((string)($_GET['filtro'] ?? 'todos'));

        if ($pesquisa !== '') {
            $stmt = mysqli_prepare($conn, "SELECT * FROM midia_app WHERE titulo LIKE ? OR legenda LIKE ? ORDER BY ordem ASC, id DESC");
            $termo = "%{$pesquisa}%";
            mysqli_stmt_bind_param($stmt, 'ss', $termo, $termo);
        } else {
            $stmt = mysqli_prepare($conn, "SELECT * FROM midia_app ORDER BY ordem ASC, id DESC");
        }
        if (!$stmt) {
            throw new Exception('Tabela midia_app indisponível. Execute o script app/dirtrans/midia_app/sql/midia_app.sql. ' . mysqli_error($conn));
        }
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        $html = '';
        $contagem = ['total' => 0, 'exibindo' => 0, 'imagem' => 0, 'video' => 0];

        while ($row = mysqli_fetch_assoc($resultado)) {
            [$rotuloSituacao, $classeSituacao] = situacao_exibicao($row);

            $contagem['total']++;
            $contagem[$row['tipo']]++;
            if ($classeSituacao === 'exibindo') $contagem['exibindo']++;

            if ($filtro !== 'todos' && $filtro !== $row['tipo'] && $filtro !== $classeSituacao) {
                continue;
            }

            $id       = (int)$row['id'];
            $titulo   = htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8');
            $legenda  = htmlspecialchars($row['legenda'] ?? '', ENT_QUOTES, 'UTF-8');
            $src      = htmlspecialchars(midia_app_caminho_web($row['arquivo']), ENT_QUOTES, 'UTF-8');
            $ehVideo  = $row['tipo'] === 'video';
            $checked  = (int)$row['ativo'] === 1 ? 'checked' : '';

            $preview = $ehVideo
                ? '<video src="' . $src . '#t=0.5" muted preload="metadata" playsinline></video><span class="midia-play"><i class="fas fa-play"></i></span>'
                : '<img src="' . $src . '" alt="' . $titulo . '" loading="lazy">';

            if ($row['data_inicio'] || $row['data_fim']) {
                $periodo = ($row['data_inicio'] ? data_br($row['data_inicio']) : 'Sempre')
                         . ' <i class="fas fa-arrow-right mx-1" style="font-size:9px;"></i> '
                         . ($row['data_fim'] ? data_br($row['data_fim']) : 'Sem fim');
            } else {
                $periodo = 'Exibição contínua';
            }

            $html .= '
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">
                <div class="midia-card">
                    <div class="midia-thumb btn-preview-midia" data-id="' . $id . '" role="button" title="Pré-visualizar">
                        ' . $preview . '
                        <span class="midia-badge-tipo ' . ($ehVideo ? 'video' : 'imagem') . '">
                            <i class="fas ' . ($ehVideo ? 'fa-film' : 'fa-image') . '"></i> ' . ($ehVideo ? 'Vídeo' : 'Imagem') . '
                        </span>
                        <span class="midia-ordem" title="Ordem de exibição">#' . (int)$row['ordem'] . '</span>
                    </div>
                    <div class="midia-body">
                        <div class="d-flex justify-content-between align-items-start" style="gap:10px;">
                            <h6 class="midia-titulo" title="' . $titulo . '">' . $titulo . '</h6>
                            <span class="midia-status ' . $classeSituacao . '">' . $rotuloSituacao . '</span>
                        </div>
                        <p class="midia-legenda">' . ($legenda !== '' ? $legenda : '<em>Sem legenda</em>') . '</p>
                        <div class="midia-meta">
                            <span><i class="far fa-calendar-alt"></i> ' . $periodo . '</span>
                            <span><i class="far fa-hdd"></i> ' . formatar_tamanho($row['tamanho']) . '</span>
                        </div>
                    </div>
                    <div class="midia-footer">
                        <label class="midia-switch" title="Ativar / desativar exibição">
                            <input type="checkbox" class="toggle-ativo-midia" data-id="' . $id . '" ' . $checked . '>
                            <span class="midia-slider"></span>
                            <span class="midia-switch-label">' . ($checked ? 'Ativa' : 'Inativa') . '</span>
                        </label>
                        <div class="d-flex" style="gap:6px;">
                            <button type="button" class="midia-btn-icon btn-editar-midia" data-id="' . $id . '" title="Editar"><i class="fas fa-pen"></i></button>
                            <button type="button" class="midia-btn-icon perigo btn-excluir-midia" data-id="' . $id . '" data-titulo="' . $titulo . '" title="Excluir"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
            </div>';
        }
        mysqli_stmt_close($stmt);

        if ($html === '') {
            $html = '
            <div class="col-12">
                <div class="midia-vazio">
                    <i class="fas fa-photo-video"></i>
                    <h6>Nenhuma mídia encontrada</h6>
                    <p>Cadastre imagens ou vídeos para exibir no aplicativo do motorista.</p>
                </div>
            </div>';
        }

        responder(['sucesso' => true, 'lista' => $html, 'contagem' => $contagem]);
    }

    // =========================================================================
    // DETALHE INDIVIDUAL
    // =========================================================================
    if (isset($_GET['detalhe'])) {
        $row = buscar_por_id($conn, (int)($_GET['id'] ?? 0));
        if (!$row) {
            responder(['sucesso' => false, 'erro' => 'Mídia não localizada.']);
        }
        [$rotulo] = situacao_exibicao($row);
        $row['url']       = midia_app_caminho_web($row['arquivo']);
        $row['situacao']  = $rotulo;
        $row['tamanho_f'] = formatar_tamanho($row['tamanho']);
        responder(['sucesso' => true, 'registro' => $row]);
    }

    // =========================================================================
    // CADASTRO
    // =========================================================================
    if (isset($_POST['salvar_midia'])) {
        $campos  = capturar_campos();
        $arquivo = processar_upload($_FILES['arquivo'] ?? []);

        $stmt = mysqli_prepare($conn, "INSERT INTO midia_app
            (titulo, legenda, tipo, arquivo, mime, tamanho, ativo, ordem, data_inicio, data_fim, id_usuario)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            remover_arquivo($arquivo['arquivo']);
            throw new Exception('Falha ao preparar cadastro: ' . mysqli_error($conn));
        }

        $id_usuario = (int)$id_usuario_sistema;
        mysqli_stmt_bind_param($stmt, 'sssssiiissi',
            $campos['titulo'], $campos['legenda'], $arquivo['tipo'], $arquivo['arquivo'], $arquivo['mime'],
            $arquivo['tamanho'], $campos['ativo'], $campos['ordem'], $campos['data_inicio'], $campos['data_fim'],
            $id_usuario
        );

        if (!mysqli_stmt_execute($stmt)) {
            remover_arquivo($arquivo['arquivo']);
            responder(['sucesso' => false, 'erro' => 'Falha ao gravar: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
        responder(['sucesso' => true]);
    }

    // =========================================================================
    // ATUALIZAÇÃO (arquivo opcional)
    // =========================================================================
    if (isset($_POST['atualizar_midia'])) {
        $id    = (int)($_POST['id'] ?? 0);
        $atual = buscar_por_id($conn, $id);
        if (!$atual) {
            responder(['sucesso' => false, 'erro' => 'Mídia não localizada.']);
        }

        $campos = capturar_campos();

        $novoArquivo = null;
        if (!empty($_FILES['arquivo']) && ($_FILES['arquivo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $novoArquivo = processar_upload($_FILES['arquivo']);
        }

        $arquivo = $novoArquivo ?? [
            'arquivo' => $atual['arquivo'], 'tipo' => $atual['tipo'],
            'mime'    => $atual['mime'],    'tamanho' => (int)$atual['tamanho'],
        ];

        $stmt = mysqli_prepare($conn, "UPDATE midia_app SET
            titulo = ?, legenda = ?, tipo = ?, arquivo = ?, mime = ?, tamanho = ?,
            ativo = ?, ordem = ?, data_inicio = ?, data_fim = ?
            WHERE id = ?");

        if (!$stmt) {
            if ($novoArquivo) remover_arquivo($novoArquivo['arquivo']);
            throw new Exception('Falha ao preparar atualização: ' . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, 'sssssiiissi',
            $campos['titulo'], $campos['legenda'], $arquivo['tipo'], $arquivo['arquivo'], $arquivo['mime'],
            $arquivo['tamanho'], $campos['ativo'], $campos['ordem'], $campos['data_inicio'], $campos['data_fim'],
            $id
        );

        if (!mysqli_stmt_execute($stmt)) {
            if ($novoArquivo) remover_arquivo($novoArquivo['arquivo']);
            responder(['sucesso' => false, 'erro' => 'Falha ao atualizar: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);

        // Arquivo substituído: remove o antigo do disco
        if ($novoArquivo) remover_arquivo($atual['arquivo']);

        responder(['sucesso' => true]);
    }

    // =========================================================================
    // ATIVAR / DESATIVAR
    // =========================================================================
    if (isset($_POST['alternar_status'])) {
        $id    = (int)($_POST['id'] ?? 0);
        $ativo = !empty($_POST['ativo']) ? 1 : 0;

        $stmt = mysqli_prepare($conn, "UPDATE midia_app SET ativo = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ii', $ativo, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        responder($ok ? ['sucesso' => true, 'ativo' => $ativo] : ['sucesso' => false, 'erro' => 'Não foi possível alterar o status.']);
    }

    // =========================================================================
    // EXCLUSÃO (registro + arquivo)
    // =========================================================================
    if (isset($_POST['deletar_midia'])) {
        $id    = (int)($_POST['id'] ?? 0);
        $atual = buscar_por_id($conn, $id);
        if (!$atual) {
            responder(['sucesso' => false, 'erro' => 'Mídia não localizada.']);
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM midia_app WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) remover_arquivo($atual['arquivo']);
        responder($ok ? ['sucesso' => true] : ['sucesso' => false, 'erro' => 'Não foi possível excluir a mídia.']);
    }

    responder(['sucesso' => false, 'erro' => 'Operação desconhecida.']);

} catch (Throwable $e) {
    error_log('midia_app controller: ' . $e->getMessage());
    responder([
        'sucesso' => false,
        'erro'    => $e->getMessage(),
        'lista'   => '<div class="col-12"><div class="midia-vazio text-danger"><i class="fas fa-exclamation-triangle"></i><h6>Erro de processamento</h6><p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p></div></div>',
    ]);
}
