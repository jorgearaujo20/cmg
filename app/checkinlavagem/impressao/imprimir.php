<?php
session_start();
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../config/connect.php';
// Inclusão do Autoload nativo do DOMPDF
require_once __DIR__ . '/../../../assets/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Força o canal a conversar em UTF-8 nativo para o motor do PDF ler acentos sem quebras
//mysqli_set_charset($conn, "utf8mb4");

// 1. Captura dos parâmetros do filtro
$pesquisa    = isset($_GET['pesquisa']) ? trim((string)$_GET['pesquisa']) : '';
$criterio    = isset($_GET['criterio']) ? trim((string)$_GET['criterio']) : 'geral';
$data_inicio = isset($_GET['data_inicio']) ? trim((string)$_GET['data_inicio']) : '';
$data_fim    = isset($_GET['data_fim']) ? trim((string)$_GET['data_fim']) : '';

// ==============================================================================
// LÓGICA PARA EXIBIÇÃO AMIGÁVEL DO FILTRO NO CABEÇALHO DO PDF
// ==============================================================================
$textoFiltro = "Geral (Últimos registros)";

if ($criterio === 'datas' && !empty($data_inicio) && !empty($data_fim)) {
    $ini_br = date('d/m/Y', strtotime($data_inicio));
    $fim_br = date('d/m/Y', strtotime($data_fim));
    $textoFiltro = "Período: {$ini_br} até {$fim_br}";
} elseif (!empty($pesquisa)) {
    switch ($criterio) {
        case 'placa':
            $textoFiltro = "Placa: " . strtoupper($pesquisa);
            break;
        case 'modelo':
            $textoFiltro = "Modelo: " . strtoupper($pesquisa);
            break;
        case 'categoria':
            $textoFiltro = "Categoria: " . strtoupper($pesquisa);
            break;
        default:
            $textoFiltro = ucfirst($criterio) . ": " . strtoupper($pesquisa);
            break;
    }
}

// 2. Construção SQL trazendo a coluna 'data' e os preços dinâmicos
$sql = "SELECT 
            cl.id, 
            cl.created,
            cl.data, 
            v.placa, 
            v.modelo, 
            c.nome,
            COALESCE(cvl.valor, 0.00) AS custo_lavagem
        FROM checkin_lavagens cl
        INNER JOIN veiculos v ON cl.id_veiculo = v.id
        INNER JOIN categorias c ON cl.id_categoria = c.id
        LEFT JOIN checkin_valor_lavagens cvl ON cl.id_categoria = cvl.id_categoria";

if ($criterio === 'datas') {
    $sql .= " WHERE cl.created BETWEEN ? AND ? ORDER BY c.nome ASC, cl.created DESC";
    $stmt = mysqli_prepare($conn, $sql);
    $ini = $data_inicio . " 00:00:00";
    $fim = $data_fim . " 23:59:59";
    mysqli_stmt_bind_param($stmt, "ss", $ini, $fim);
} else if ($pesquisa === '') {
    $sql .= " ORDER BY c.nome ASC, cl.created DESC LIMIT 50";
    $stmt = mysqli_prepare($conn, $sql);
} else {
    $campo = match($criterio) {
        'placa'     => 'v.placa',
        'modelo'    => 'v.modelo',
        'categoria' => 'c.nome',
        default     => 'v.placa'
    };
    $sql .= " WHERE $campo LIKE ? ORDER BY c.nome ASC, cl.created DESC";
    $stmt = mysqli_prepare($conn, $sql);
    $like = "%{$pesquisa}%";
    mysqli_stmt_bind_param($stmt, "s", $like);
}

$dadosAgrupados = [];
$valorTotalGeralGlobal = 0.00;
$totalVeiculosGlobal = 0; 
$primeiroRegistro = null; // NOVO: Variável para guardar o primeiro registro retornado

if ($stmt) {
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    
    // Agrupa os registros por nome_categoria
    while ($row = mysqli_fetch_assoc($res)) {
        // Captura o primeiro registro para extrair placa, modelo e categoria reais
        if (!$primeiroRegistro) {
            $primeiroRegistro = $row;
        }

        $cat = $row['nome'];
        if (!isset($dadosAgrupados[$cat])) {
            $dadosAgrupados[$cat] = [];
        }
        $dadosAgrupados[$cat][] = $row;
        $valorTotalGeralGlobal += (float)$row['custo_lavagem'];
        $totalVeiculosGlobal++;
    }
    mysqli_stmt_close($stmt);
}
// ==============================================================================
// LÓGICA PARA EXIBIÇÃO AMIGÁVEL DO FILTRO (AGORA USANDO OS DADOS REAIS DO BANCO)
// ==============================================================================
$textoFiltro = "Geral (Últimos registros)";

if ($criterio === 'datas' && !empty($data_inicio) && !empty($data_fim)) {
    $ini_br = date('d/m/Y', strtotime($data_inicio));
    $fim_br = date('d/m/Y', strtotime($data_fim));
    $textoFiltro = "Período: {$ini_br} até {$fim_br}";

} elseif (!empty($pesquisa)) {
    
    if ($primeiroRegistro) {
        // Se encontrou dados no banco, formata com as informações reais
        if ($criterio === 'placa' || $criterio === 'modelo') {
            $textoFiltro = "Veículo: " . strtoupper($primeiroRegistro['placa']) . " - " . strtoupper($primeiroRegistro['modelo']);
        } elseif ($criterio === 'categoria') {
            $textoFiltro = "Categoria: " . strtoupper($primeiroRegistro['nome']);
        } else {
            $textoFiltro = ucfirst($criterio) . ": " . strtoupper($pesquisa);
        }
    } else {
        // Fallback: Se a pesquisa não retornar nada, exibe o que o usuário digitou
        $textoFiltro = ucfirst($criterio) . " não encontrado: " . strtoupper($pesquisa);
    }
}
// 3. Montagem estruturada do HTML/CSS otimizado para renderização no motor PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório Gerencial de Lavagens</title>
    <style>
        body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; color: #2d3748; font-size: 11px; line-height: 1.4; margin: 0; padding: 0; }
        .header { border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        .titulo { font-size: 18px; font-weight: bold; color: #1a202c; margin: 0; text-transform: uppercase; }
        .sub { font-size: 11px; color: #718096; margin-top: 5px; font-weight: bold; }
        .secao-categoria { margin-bottom: 25px; page-break-inside: avoid; }
        .titulo-categoria { background: #ebf8ff; color: #2b6cb0; padding: 6px 10px; font-size: 12px; font-weight: bold; border-left: 4px solid #3182ce; margin-bottom: 8px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        th { background: #f7fafc; color: #4a5568; text-transform: uppercase; font-size: 9px; font-weight: bold; padding: 6px 8px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #edf2f7; color: #4a5568; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .subtotal-box { background: #f7fafc; padding: 8px; border-top: 1px solid #cbd5e1; color: #2d3748; font-size: 11px; }
        .subtotal-flex { width: 100%; }
        .subtotal-flex td { border: none; padding: 0; font-weight: bold; }
        .total-geral-box { background: #2d3748; color: #ffffff; padding: 12px; border-radius: 6px; font-size: 13px; font-weight: bold; margin-top: 30px; text-transform: uppercase; letter-spacing: 0.5px; }
        .total-geral-box table { width: 100%; border: none; margin: 0; }
        .total-geral-box td { color: #ffffff; border: none; padding: 0; font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <table style="width: 100%; border: none; margin: 0;">
            <tr style="border: none;">
                <td style="border: none; padding: 0;">
                    <div class="titulo">DIRTRANS - Relatório de Lavagens</div>
                    <div class="sub">Filtro aplicado: ' . htmlspecialchars($textoFiltro, ENT_QUOTES, 'UTF-8') . '</div>
                </td>
                <td style="border: none; padding: 0; text-align: right; vertical-align: top; color: #718096;">
                    Emissão: ' . date('d/m/Y H:i') . '
                </td>
            </tr>
        </table>
    </div>';

if (empty($dadosAgrupados)) {
    $html .= '<p style="text-align:center; padding: 30px; color:#718096; font-size:13px;">Nenhum registro localizado para os parâmetros informados.</p>';
} else {
    // Varre as chaves agregadoras calculando os subtotais por bloco de categoria
    foreach ($dadosAgrupados as $nomeCategoria => $veiculos) {
        $html .= '
        <div class="secao-categoria">
            <div class="titulo-categoria">' . htmlspecialchars($nomeCategoria, ENT_QUOTES, 'UTF-8') . '</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 8%;">Qtd</th>
                        <th style="width: 17%;">Placa</th>
                        <th style="width: 35%;">Modelo do Veículo</th>
                        <th style="width: 20%;" class="text-center">Data da Lavagem</th>
                        <th style="width: 20%;" class="text-right">Custo Unitário</th>
                    </tr>
                </thead>
                <tbody>';
        
        $subtotalCategoria = 0.00;
        $contadorItem = 1; // Contador interno sequencial por categoria

        foreach ($veiculos as $v) {
            $custo = (float)$v['custo_lavagem'];
            $subtotalCategoria += $custo;
            
            // Verifica se a data existe para formatá-la
            $dataLavagem = (!empty($v['data']) && $v['data'] != '0000-00-00') ? date('d/m/Y', strtotime($v['data'])) : '-';
            
            $html .= '
                    <tr>
                        <td>' . $contadorItem . '</td>
                        <td style="font-weight:bold; text-transform:uppercase;">' . htmlspecialchars($v['placa'], ENT_QUOTES, 'UTF-8') . '</td>
                        <td style="text-transform:uppercase;">' . htmlspecialchars($v['modelo'], ENT_QUOTES, 'UTF-8') . '</td>
                        <td class="text-center">' . $dataLavagem . '</td>
                        <td class="text-right">R$ ' . number_format($custo, 2, ',', '.') . '</td>
                    </tr>';
            
            $contadorItem++;
        }
        
        $html .= '
                </tbody>
            </table>
            <div class="subtotal-box">
                <table class="subtotal-flex">
                    <tr>
                        <td>Total de Veículos na Categoria: ' . count($veiculos) . '</td>
                        <td class="text-right">Subtotal Financeiro: R$ ' . number_format($subtotalCategoria, 2, ',', '.') . '</td>
                    </tr>
                </table>
            </div>
        </div>';
    }

    // Injeção do bloco final com o balanço consolidado
    $html .= '
    <div class="total-geral-box">
        <table>
            <tr>
                <td>Total Geral de Veículos Processados: ' . $totalVeiculosGlobal . '</td>
                <td class="text-right">Valor Consolidado Total Geral: R$ ' . number_format($valorTotalGeralGlobal, 2, ',', '.') . '</td>
            </tr>
        </table>
    </div>';
}

$html .= '
</body>
</html>';

// 4. Instanciação e disparo do buffer do DOMPDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);

// Define papel A4 em modo Retrato (Portrait)
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Despacha o PDF inline abrindo direto no visualizador nativo do navegador
$dompdf->stream("relatorio_lavagens_dirtrans.pdf", array("Attachment" => false));
exit;