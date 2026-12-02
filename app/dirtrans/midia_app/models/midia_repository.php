<?php
/**
 * Repositório compartilhado - Módulo MÍDIA APLICATIVO
 * Usado por: painel DIRTRANS (controller), carga_veiculo (popup da home) e API mobile.
 */

// Regras de negócio de upload
const MIDIA_APP_LIMITE_IMAGEM = 2 * 1024 * 1024;   // 2MB
const MIDIA_APP_LIMITE_VIDEO  = 20 * 1024 * 1024;  // 20MB

const MIDIA_APP_TIPOS_PERMITIDOS = [
    'image/jpeg' => ['tipo' => 'imagem', 'ext' => 'jpg'],
    'image/png'  => ['tipo' => 'imagem', 'ext' => 'png'],
    'image/webp' => ['tipo' => 'imagem', 'ext' => 'webp'],
    'video/mp4'  => ['tipo' => 'video',  'ext' => 'mp4'],
    'video/webm' => ['tipo' => 'video',  'ext' => 'webm'],
];

/** Caminho físico da pasta de arquivos */
function midia_app_dir_arquivos(): string {
    return __DIR__ . '/../arquivos/';
}

/** Caminho relativo (a partir da raiz /cmg) usado pelas páginas web */
function midia_app_caminho_web(string $arquivo): string {
    return 'app/dirtrans/midia_app/arquivos/' . rawurlencode($arquivo);
}

/**
 * Lista as mídias que devem ser exibidas agora para o motorista:
 * ativas e dentro do período (datas nulas = sem restrição), na ordem definida.
 */
function midia_app_listar_exibicao($conn): array {
    $sql = "SELECT id, titulo, legenda, tipo, arquivo, mime
            FROM midia_app
            WHERE ativo = 1
              AND (data_inicio IS NULL OR data_inicio <= CURDATE())
              AND (data_fim    IS NULL OR data_fim    >= CURDATE())
            ORDER BY ordem ASC, id DESC";

    $resultado = @mysqli_query($conn, $sql);
    if (!$resultado) {
        // Tabela ainda não criada ou falha: não quebra a tela do motorista
        error_log('midia_app_listar_exibicao: ' . mysqli_error($conn));
        return [];
    }

    $lista = [];
    while ($row = mysqli_fetch_assoc($resultado)) {
        if (!is_file(midia_app_dir_arquivos() . $row['arquivo'])) {
            continue; // ignora registros cujo arquivo foi removido do disco
        }
        $lista[] = $row;
    }
    return $lista;
}
