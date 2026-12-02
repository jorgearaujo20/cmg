<?php

    require '../config/config.php';
    require '../config/connect.php';

function buscarRegistrosParaLimpeza(mysqli $conn, int $ano, array $meses): mysqli_result {
    $listaMeses = implode(',', $meses);
    // Prepared statements para System Design seguro
    $stmt = $conn->prepare("SELECT id FROM km_veiculos WHERE YEAR(created) = ? AND MONTH(created) IN ($listaMeses)");
    $stmt->bind_param("i", $ano);
    $stmt->execute();
    return $stmt->get_result();
}

function contarVinculosNoBanco(mysqli $conn, string $tabela, int $id_km): int {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM $tabela WHERE id_km_veiculo = ?");
    $stmt->bind_param("i", $id_km);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return (int)$res['total'];
}

function removerDiretorioRecursivo(string $dir): bool {
    if (!is_dir($dir)) return false;

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($iterator as $file) {
        $file->isDir() ? rmdir($file->getRealPath()) : unlink($file->getRealPath());
    }
    return rmdir($dir);
}   

/**
 * Princípio do DDD: Especificação de Negócio.
 * Define se um registro é elegível para deleção de mídia.
 */
function podeRemoverArquivosVeiculo(mysqli $conn, int $id_km): bool {
    // Regra: Não pode haver sinistros vinculados
    if (contarVinculosNoBanco($conn, 'sinistros', $id_km) > 0) {
        return false;
    }

    // Regra: Não pode haver avarias vinculadas
    if (contarVinculosNoBanco($conn, 'avaria_veiculos', $id_km) > 0) {
        return false;
    }

    return true;
}

// Configurações (Config as Code)
$config = [
    'diretorio_base' => './carga_veiculo/foto_veiculo',
    'ano_alvo' => (int)date('Y'),
    'meses_alvo' => [11, 12]
];

/**
 * Fluxo Principal (Use Case)
 */
function executarLimpezaMidiaVeiculos(mysqli $conn, array $config): void {
    $registros = buscarRegistrosParaLimpeza($conn, $config['ano_alvo'], $config['meses_alvo']);

    while ($veiculo = $registros->fetch_assoc()) {
        $id = (int)$veiculo['id'];
        
        // Aplica Regra de Negócio (Camada de Domínio)
        if (podeRemoverArquivosVeiculo($conn, $id)) {
            $caminhoPasta = "{$config['diretorio_base']}/$id";
            
            if (is_dir($caminhoPasta)) {
                $sucesso = removerDiretorioRecursivo($caminhoPasta);
                echo $sucesso 
                    ? "[LOG] Sucesso: Pasta $id removida.\n" 
                    : "[ERRO] Falha ao remover pasta $id.\n";
            }
        } else {
            echo "[LOG] Ignorado: Veículo $id possui pendências (Sinistro/Avaria).\n";
        }
    }
}

// Início do processo
executarLimpezaMidiaVeiculos($conn, $config);