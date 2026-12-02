<?php
// app/dirtrans/ferias/impressao/gerar_pdf_plano_ferias.php

require_once __DIR__.'/../../../../assets/dompdf/vendor/autoload.php';
require_once __DIR__.'/../../../../config/config.php';
require_once __DIR__.'/../../../../config/connect.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// -------------------------------------------------------------
// 1. CAPTURA E VALIDAÇÃO DOS PARÂMETROS DE FILTRAGEM VIA GET
// -------------------------------------------------------------
$tipo_filtro = isset($_GET['tipo_filtro']) ? trim($_GET['tipo_filtro']) : '';
$valor_filtro = isset($_GET['valor_filtro']) ? trim($_GET['valor_filtro']) : '';

$exercicios_validos = array('2023/2024', '2024/2025', '2025/2026', '2026/2027');
$anos_validos = array('2025', '2026', '2027');

$sql_condicao_extra = "";
$parametro_bind = null;
$tipo_parametro_bind = "";

if ($tipo_filtro === 'exercicio' && in_array($valor_filtro, $exercicios_validos, true)) {
    // No banco 'plano_ferias', o campo 'ano' armazena o ano-base do exercício (ex: '2024' para '2024/2025')
    $partes_exercicio = explode('/', $valor_filtro);
    $parametro_bind = (int)$partes_exercicio[0];
    $tipo_parametro_bind = "i";
    $sql_condicao_extra = " AND pf.ano = ? ";
} elseif ($tipo_filtro === 'ano' && in_array($valor_filtro, $anos_validos, true)) {
    // Filtragem por ano de gozo/fruição contido nas datas aprovadas do campo periodo_aprovado
    $parametro_bind = "%" . $valor_filtro . "%";
    $tipo_parametro_bind = "s";
    $sql_condicao_extra = " AND pf.periodo_aprovado LIKE ? ";
}

// -------------------------------------------------------------
// 2. CONSULTA PROCEDURAL PARAMETRIZADA (PREPARED STATEMENT)
// -------------------------------------------------------------
$sql_query = "SELECT pf.*, e.code, e.nome, pg.sigla, e.id_posto_grad
              FROM plano_ferias pf
              INNER JOIN efetivos e ON e.id = pf.id_efetivo
              INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
              INNER JOIN acessos a ON a.efetivo_id = e.id
              WHERE a.id_status = 1 AND pf.aprovacao = 1 {$sql_condicao_extra}";

$dados = array();

if ($stmt = mysqli_prepare($conn, $sql_query)) {
    if (!empty($sql_condicao_extra) && $parametro_bind !== null) {
        mysqli_stmt_bind_param($stmt, $tipo_parametro_bind, $parametro_bind);
    }
    
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    while ($row = mysqli_fetch_assoc($resultado)) {
        $dados[] = $row;
    }
    
    mysqli_stmt_close($stmt);
} else {
    die("Erro ao preparar consulta: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}

// -------------------------------------------------------------
// 3. FUNÇÕES AUXILIARES DE NEGÓCIO E FORMATAÇÃO
// -------------------------------------------------------------
function mapearFuncao($setor) {
    $mapaFuncoes = array(
        "1" => "Chefe de Operações", 
        "2" => "Vistoriador", 
        "3" => "Auxiliar do Chefe de Operações",
        "4" => "Motorista", 
        "5" => "Higienizador", 
        "6" => "Oficina",
        "7" => "Administração"
    );
    return isset($mapaFuncoes[$setor]) ? $mapaFuncoes[$setor] : 'FUNCIONÁRIO';
}

function nomeMes($numero) {
    $meses = array(
        1  => 'JANEIRO', 
        2  => 'FEVEREIRO', 
        3  => 'MARÇO', 
        4  => 'ABRIL',
        5  => 'MAIO', 
        6  => 'JUNHO', 
        7  => 'JULHO', 
        8  => 'AGOSTO',
        9  => 'SETEMBRO', 
        10 => 'OUTUBRO', 
        11 => 'NOVEMBRO', 
        12 => 'DEZEMBRO'
    );
    return isset($meses[(int)$numero]) ? $meses[(int)$numero] : '';
}

// -------------------------------------------------------------
// 4. PROCESSAMENTO E AGRUPAMENTO POR MÊS/ANO DE GOZO
// -------------------------------------------------------------
$dados_agrupados = array();

foreach ($dados as $registro) {
    if (empty($registro['periodo_aprovado'])) {
        continue;
    }

    $datasAprovadas = array_map('trim', explode(',', $registro['periodo_aprovado']));

    foreach ($datasAprovadas as $dataInicioStr) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataInicioStr)) {
            continue;
        }

        // Se o filtro selecionado foi 'ano', assegura que apenas datas daquele ano sejam exibidas no relatório
        if ($tipo_filtro === 'ano' && !empty($valor_filtro)) {
            $anoDataInicio = substr($dataInicioStr, 0, 4);
            if ($anoDataInicio !== $valor_filtro) {
                continue;
            }
        }

        $data_inicio = new DateTime($dataInicioStr);
        $qtd_dias = (int)$registro['dias'];

        $data_fim = clone $data_inicio;
        $data_fim->modify('+' . ($qtd_dias - 1) . ' days');

        $chave_ordenacao = $data_inicio->format('Ym');
        $label_mes = nomeMes($data_inicio->format('n')) . " - " . $data_inicio->format('Y');

        $ano_base = (int)$registro['ano'];
        $exercicio_formatado = $ano_base . '/' . ($ano_base + 1);

        $item = array(
            'gh'         => $registro['sigla'],
            'nome'       => $registro['nome'],
            'funcao'     => mapearFuncao($registro['setor']),
            'qtd'        => $qtd_dias,
            'inicio'     => $data_inicio->format('d/m'),
            'fim'        => $data_fim->format('d/m'),
            'exercicio'  => $exercicio_formatado,
            'sigla_sort' => (int)$registro['id_posto_grad']
        );

        if (!isset($dados_agrupados[$chave_ordenacao])) {
            $dados_agrupados[$chave_ordenacao] = array(
                'label'     => $label_mes,
                'registros' => array()
            );
        }

        $dados_agrupados[$chave_ordenacao]['registros'][] = $item;
    }
}

// Ordena meses cronologicamente (ex: 202601, 202602)
ksort($dados_agrupados);

// Ordena militares por antiguidade/posto-grad dentro de cada mês
foreach ($dados_agrupados as &$mes) {
    usort($mes['registros'], function($a, $b) {
        return (int)$a['sigla_sort'] <=> (int)$b['sigla_sort'];
    });
}
unset($mes);

// -------------------------------------------------------------
// 5. SUBTÍTULO DO FILTRO SELECIONADO
// -------------------------------------------------------------
$subtitulo_filtro = "";
if ($tipo_filtro === 'exercicio' && !empty($valor_filtro)) {
    $subtitulo_filtro = "EXERCÍCIO: " . htmlspecialchars($valor_filtro, ENT_QUOTES, 'UTF-8');
} elseif ($tipo_filtro === 'ano' && !empty($valor_filtro)) {
    $subtitulo_filtro = "ANO DE GOZO: " . htmlspecialchars($valor_filtro, ENT_QUOTES, 'UTF-8');
}

// -------------------------------------------------------------
// 6. ESTRUTURA HTML E CSS PARA O DOMPDF
// -------------------------------------------------------------
$html = '
<style>
    @page {
        size: A4 landscape;
        margin: 15mm 10mm;
    }
    body { 
        font-family: "Arial", sans-serif; 
        font-size: 9pt;
        margin: 0;
        padding: 0;
    }
    .header { 
        text-align: center; 
        font-weight: bold; 
        margin-bottom: 12pt;
        padding-top: 5pt;
        font-size: 11pt;
        line-height: 1.3;
    }
    .subtitulo-filtro {
        font-size: 10pt;
        color: #222;
        margin-top: 3pt;
        font-weight: bold;
    }
    table { 
        width: 100%; 
        border-collapse: collapse; 
        margin-bottom: 15pt;
        table-layout: fixed;
    }
    th, td { 
        border: 0.75pt solid #000; 
        padding: 4pt 3pt;
        text-align: center;
        line-height: 1.2;
    }
    .mes-row { 
        background: #e0e0e0; 
        font-weight: bold; 
        padding: 6pt;
        text-align: center;
        margin: 12pt 0 6pt 0;
        border: 0.75pt solid #666;
    }
    th { 
        background: #f5f5f5;
        font-weight: bold;
        font-size: 9pt;
    }
    .page-break-before {
        page-break-before: always;
        break-before: page;
    }
    .sem-registros {
        text-align: center;
        padding: 20pt;
        font-size: 11pt;
        font-style: italic;
    }
</style>
<div class="header">
    CASA MILITAR DO GOVERNADOR<br>
    DIRETORIA DE TRANSPORTES<br>
    PLANO DE FÉRIAS' . (!empty($subtitulo_filtro) ? '<div class="subtitulo-filtro">' . $subtitulo_filtro . '</div>' : '') . '
</div>';

$mes_count = 0;

if (empty($dados_agrupados)) {
    $html .= '<div class="sem-registros">Nenhum registro de férias aprovado encontrado para os filtros selecionados.</div>';
} else {
    foreach ($dados_agrupados as $grupo) {
        $mes_count++;
        $page_break_class = ($mes_count > 1) ? 'page-break-before' : '';

        $html .= '<div class="mes-row ' . $page_break_class . '">' . htmlspecialchars($grupo['label'], ENT_QUOTES, 'UTF-8') . '</div>';
        $html .= '<table>
            <thead>
                <tr>
                    <th style="width: 35px;">Nº</th>
                    <th style="width: 70px;">G.H.</th>
                    <th style="width: 260px; text-align: left; padding-left: 6px;">NOME</th>
                    <th style="width: 160px;">FUNÇÃO</th>
                    <th style="width: 50px;">DIAS</th>
                    <th style="width: 110px;">PERÍODO</th>
                    <th style="width: 90px;">EXERCÍCIO</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($grupo['registros'] as $idx => $r) {
            $periodo = $r['inicio'] . ' a ' . $r['fim'];

            $html .= '<tr>
                <td>' . ($idx + 1) . '</td>
                <td>' . htmlspecialchars($r['gh'], ENT_QUOTES, 'UTF-8') . '</td>
                <td style="text-align:left; padding-left: 6px;">' . htmlspecialchars($r['nome'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($r['funcao'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . (int)$r['qtd'] . '</td>
                <td>' . htmlspecialchars($periodo, ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($r['exercicio'], ENT_QUOTES, 'UTF-8') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
    }
}

// ---------------------------------------------
// 7. RENDERIZAÇÃO DO PDF COM DOMPDF
// ---------------------------------------------
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

$dompdf->stream("plano_ferias_" . date('Ymd_His') . ".pdf", array("Attachment" => false));
?>