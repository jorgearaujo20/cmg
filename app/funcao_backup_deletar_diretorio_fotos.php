<?php
function compactarDiretorio($dirOrigem, $arquivoDestinoZip) {
    $zip = new ZipArchive();
    if ($zip->open($arquivoDestinoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        return false;
    }

    $dirOrigem = realpath($dirOrigem);

    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dirOrigem),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $nome => $file) {
        if (!$file->isDir()) {
            $caminhoArquivo = $file->getRealPath();
            $caminhoRelativo = substr($caminhoArquivo, strlen($dirOrigem) + 1);
            $zip->addFile($caminhoArquivo, $caminhoRelativo);
        }
    }

    return $zip->close();
}

function apagarDiretorioRecursivo($dir) {
    $itens = array_diff(scandir($dir), ['.', '..']);
    foreach ($itens as $item) {
        $caminho = "$dir/$item";
        is_dir($caminho) ? apagarDiretorioRecursivo($caminho) : unlink($caminho);
    }
    return rmdir($dir);
}

function backupEDeletarDiretoriosAntigos($caminhoBase, $meses = 4, $caminhoBackup = __DIR__ . "/backups") {
    if (!is_dir($caminhoBase)) return;

    $limiteTimestamp = strtotime("-$meses months");
    $pastas = scandir($caminhoBase);

    if (!is_dir($caminhoBackup)) mkdir($caminhoBackup, 0755, true);

    foreach ($pastas as $pasta) {
        if ($pasta === '.' || $pasta === '..') continue;

        $caminhoCompleto = $caminhoBase . DIRECTORY_SEPARATOR . $pasta;

        if (is_dir($caminhoCompleto)) {
            $modificadoEm = filemtime($caminhoCompleto);

            if ($modificadoEm < $limiteTimestamp) {
                $arquivoZip = $caminhoBackup . DIRECTORY_SEPARATOR . $pasta . '.zip';

                // Compacta antes de apagar
                if (compactarDiretorio($caminhoCompleto, $arquivoZip)) {
                    echo "Backup criado: $arquivoZip\n";
                    apagarDiretorioRecursivo($caminhoCompleto);
                    echo "Diretório apagado: $caminhoCompleto\n";
                } else {
                    echo "Erro ao compactar: $caminhoCompleto\n";
                }
            }
        }
    }
}

// USO
$diretoriosOrigem = __DIR__ . '/diretorios_antigos';
backupEDeletarDiretoriosAntigos($diretoriosOrigem);
?>
