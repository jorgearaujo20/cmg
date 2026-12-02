<?php
require_once '../../../../assets/dompdf/vendor/autoload.php';
require_once '../../../../config/config.php';
require_once '../../../../config/connect.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// ------------------------------------------
// 1. DADOS DE ENTRADA (O Array JSON/PHP que você forneceu)
// Substitua isso pelo seu array processado
// ------------------------------------------

$dados = [ /* ... seu array de 9 objetos ... */ ];

// ------------------------------------------
// 2. PROCESSAMENTO E AGRUPAMENTO DOS DADOS (SIMPLIFICADO PARA O ESCOPO)
// ------------------------------------------

$dados_agrupados = [];



foreach ($dados as $registro) {
    if (empty($registro['periodo_aprovado'])) {
        continue; // Ignora registros não aprovados
    }

    // Extrai a primeira data e a quantidade de dias
    $primeira_data_str = explode(',', $registro['periodo_aprovado'])[0];
    $qtd_dias = (int)$registro['dias'];

    // Cria objetos DateTime para manipular datas
    $data_inicio = new DateTime($primeira_data_str);
    $data_fim = clone $data_inicio;
    // Adiciona dias (subtrai 1, pois o dia de início conta como o 1º dia)
    $data_fim->modify('+'.($qtd_dias - 1).' days'); 
    
    // Formato para agrupamento (Ex: JANEIRO - 2025)
    $mes_ano_key = strtoupper($data_inicio->format('F')) . ' - ' . $data_inicio->format('Y');

    // Monta o registro formatado
    $registro_formatado = [
        'gh' => $registro['sigla'],
        'nome' => $registro['nome'],
        'funcao' => $registro['setor'],
        'qtd_dias' => $qtd_dias,
        'inicio' => $data_inicio->format('d/m'),
        'a_usufruir' => $data_fim->format('d/m'),
        'exercicio' => $registro['ano'],
        'status' => $registro['aprovacao'] == '1' ? 'APROVADO' : 'PENDENTE', // Exemplo
        'ordenacao' => $registro['sigla'] // Para ordenar posteriormente
    ];

    $dados_agrupados[$mes_ano_key][] = $registro_formatado;
}

// Ordena os grupos pela sigla (G.H.)
foreach ($dados_agrupados as $mes_ano => &$registros) {
    usort($registros, function($a, $b) {
        return strcmp($a['ordenacao'], $b['ordenacao']);
    });
}
unset($registros); // Desreferenciar após o loop

// ------------------------------------------
// 3. MONTAGEM DO HTML
// ------------------------------------------

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Plano de Férias</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        .cabecalho { text-align: center; margin-bottom: 20px; }
        .cabecalho h1 { font-size: 14px; margin: 0; }
        .cabecalho p { font-size: 12px; margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f2f2f2; font-size: 11px; }
        .titulo-mes { background-color: #ddd; font-weight: bold; font-size: 12px; padding: 8px; text-align: center; }
        .data-inicio { text-align: left; }
    </style>
</head>
<body>
    <div class="cabecalho">
                <p>CASA MILITAR DO GOVERNADOR</p>
        <p>DIRETORIA DE TRANSPORTES</p>
        <h1>PLANO DE FÉRIAS - ' . $registro['ano'] . '</h1> 
    </div>
';

$num_global = 1;

foreach ($dados_agrupados as $mes_ano => $registros) {
    $html .= '<div class="titulo-mes">' . $mes_ano . '</div>';
    
    // Tabela
    $html .= '
    <table>
        <thead>
            <tr>
                <th width="3%">Nº</th>
                <th width="5%">G. H.</th>
                <th width="20%">NOME</th>
                <th width="15%">FUNÇÃO</th>
                <th width="8%">QTD. DIAS</th>
                <th width="12%">INÍCIO</th>
                <th width="12%">A USUFRUIR</th>
                <th width="10%">EXERCÍCIO</th>
                <th width="15%">STATUS - OBSERVAÇÃO</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($registros as $dado) {
        // Cálculo do período de usufruto formatado: DD/MM a DD/MM
        $inicio_fim = $dado['inicio'] . ' a ' . $dado['a_usufruir'];

        $html .= '
            <tr>
                <td>' . $num_global++ . '</td>
                <td>' . htmlspecialchars($dado['gh']) . '</td>
                <td class="data-inicio">' . htmlspecialchars($dado['nome']) . '</td>
                <td>' . htmlspecialchars($dado['funcao']) . '</td>
                <td>' . htmlspecialchars($dado['qtd_dias']) . '</td>
                <td>' . htmlspecialchars($dado['inicio']) . '</td>
                <td>' . htmlspecialchars($dado['a_usufruir']) . '</td>
                <td>' . htmlspecialchars($dado['exercicio']) . '</td>
                <td>' . htmlspecialchars($dado['status']) . '</td>
            </tr>';
    }

    $html .= '</tbody></table>';
}

$html .= '
</body>
</html>';

// ------------------------------------------
// 4. GERAÇÃO DO PDF
// ------------------------------------------

// Configuração opcional do Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true); // Necessário se usar imagens externas/base64

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait'); // Define o tamanho e orientação do papel
$dompdf->render();

// Envia o PDF para o navegador ou salva em um arquivo
$dompdf->stream("plano_ferias_" . date('Ymd') . ".pdf", ["Attachment" => true]);
?>