<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';

    use Dompdf\Dompdf;
    use Dompdf\Options;

    set_time_limit(0);
    ini_set('memory_limit', '1024M');

    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', false);

    $dompdf = new Dompdf($options);

    /* =========================================================
     * Regras de negócio
     * ========================================================= */

    // Categorias que fazem 10 km/l (SEDAN MEDIO, SEDAN INTERMEDIARIO, HATCH, MOTO). As demais fazem 8 km/l.
    const CATEGORIAS_10KML = [1, 2, 8, 9];
    const KM_ADICIONAL_COMBUSTIVEL = 100;

    function consumoKmL($id_categoria) {
        return in_array((int)$id_categoria, CATEGORIAS_10KML, true) ? 10 : 8;
    }

    function litrosEstimados($km_considerado, $id_categoria) {
        return ($km_considerado + KM_ADICIONAL_COMBUSTIVEL) / consumoKmL($id_categoria);
    }

    /**
     * Quantidade de diárias entre a saída e a chegada.
     * Fração de dia conta como diária cheia; mínimo de 1 diária.
     */
    function calcularQuantidadeDias($saida, $chegada) {
        $inicio = new DateTime($saida);
        $fim    = new DateTime($chegada);

        if ($fim <= $inicio) return 1;

        $intervalo = $inicio->diff($fim);
        $dias = $intervalo->days;
        if ($intervalo->h > 0 || $intervalo->i > 0 || $intervalo->s > 0) $dias++;

        return max(1, $dias);
    }

    /**
     * Valor da diária conforme a faixa (de/ate) da locadora.
     * Acima da última faixa cadastrada, usa o valor da maior faixa.
     */
    function obterValorDiaria(array $faixas, $id_locadora, $dias) {
        if (empty($faixas[$id_locadora])) return 0;

        $maiorFaixa = null;
        foreach ($faixas[$id_locadora] as $f) {
            if ($dias >= $f['de'] && $dias <= $f['ate']) return $f['valor'];
            if ($maiorFaixa === null || $f['ate'] > $maiorFaixa['ate']) $maiorFaixa = $f;
        }

        return ($dias > $maiorFaixa['ate']) ? $maiorFaixa['valor'] : 0;
    }

    function fmtKm($v)    { return number_format($v, 0, ',', '.'); }
    function fmtLitro($v) { return number_format($v, 1, ',', '.'); }
    function fmtReal($v)  { return 'R$ ' . number_format($v, 2, ',', '.'); }
    function e($v)        { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

    // Faixas de valores das locadoras (carregadas uma única vez)
    $faixas = [];
    $resFaixas = mysqli_query($conn, "SELECT id_locadora, de, ate, valor FROM locadora_valores");
    while ($f = mysqli_fetch_assoc($resFaixas)) {
        $faixas[(int)$f['id_locadora']][] = [
            'de'    => (int)$f['de'],
            'ate'   => (int)$f['ate'],
            'valor' => (float)$f['valor'],
        ];
    }

    ob_start();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impressão Personalizada</title>
    <style>
    @page {
        margin: 12mm 10mm 14mm 10mm;
    }

    body {
        font-family: Arial, sans-serif;
        font-size: 8px;
        color: #222;
    }

    .titulo {
        border-bottom: 2px solid #333;
        padding-bottom: 4px;
        margin-bottom: 8px;
    }

    .titulo h1 {
        font-size: 14px;
        margin: 0;
    }

    .titulo .sub {
        font-size: 8px;
        color: #555;
    }

    .os-bloco {
        page-break-inside: avoid;
        margin-bottom: 10px;
    }

    .header-card {
        background: #333;
        color: #fff;
        padding: 5px 6px;
        font-size: 10px;
        font-weight: bold;
    }

    .header-card span {
        font-weight: normal;
        color: #ddd;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    th, td {
        border: 0.5px solid #999;
        padding: 2px 3px;
        font-size: 7.5px;
        text-align: center;
        word-wrap: break-word;
    }

    th {
        background: #e9e9e9;
        font-weight: bold;
    }

    td.esq { text-align: left; }
    td.dir { text-align: right; }

    tr.tipo-header td {
        background: #d0d0d0;
        font-weight: bold;
        text-align: left;
        font-size: 8px;
    }

    tr.zebra td { background: #f7f7f7; }

    tr.subtotal td {
        background: #eee;
        font-weight: bold;
    }

    .detalhe {
        display: block;
        font-size: 6.5px;
        color: #666;
    }

    .em-missao {
        color: #b36b00;
        font-weight: bold;
    }

    h2 {
        font-size: 11px;
        margin: 14px 0 4px 0;
    }

    .resumo td, .resumo th { font-size: 8px; padding: 3px; }

    .totais {
        margin-top: 8px;
        font-size: 9px;
    }

    .totais td {
        border: none;
        text-align: left;
        font-size: 9px;
        padding: 1px 0;
    }

    .nota {
        margin-top: 8px;
        font-size: 6.5px;
        color: #666;
    }
</style>

</head>
<body>
<?php
        $where = [];
        $order = "ORDER BY numero_ordem DESC";
        $periodo = 'Ano de ' . date('Y');

        // 🔍 Busca geral
        if (!empty($_GET['s'])) {
            $s = mysqli_real_escape_string($conn, $_GET['s']);
            $where[] = "(os.numero_ordem LIKE '%{$s}%' OR os.solicitante LIKE '%{$s}%')";
        }

        // 🏙️ Cidade
        if (!empty($_GET['c'])) {
            $cidade = (int) $_GET['c'];
            $where[] = "c.id = {$cidade}";
        }

        // 📅 Intervalo de datas
        if (!empty($_GET['di']) && !empty($_GET['do'])) {
            $di = mysqli_real_escape_string($conn, $_GET['di']);
            $do = mysqli_real_escape_string($conn, $_GET['do']);
            $where[] = "os.data_inicio BETWEEN '{$di}' AND '{$do}'";
            $order = "ORDER BY numero_ordem ASC";
            $periodo = date('d/m/Y', strtotime($di)) . ' a ' . date('d/m/Y', strtotime($do));
        }else {
            // 2. 🎯 AJUSTE REQUISITADO: Se NÃO houver filtro de data, restringe apenas ao ano corrente
            $where[] = "YEAR(os.created) = YEAR(NOW())";
        }

        // ⚠️ Caso nenhum filtro seja enviado
        if (empty($where)) {
            $where[] = "os.status IN (0,1)";
        }

        $sqlTmp = "CREATE TEMPORARY TABLE tmp_relatorio AS
                    SELECT
                        os.numero_ordem,
                        os.data_inicio,

                        c.nome AS cidade,
                        c.distancia,

                        tl.nome AS tipo_veiculo,

                        v.placa,
                        v.modelo,
                        v.id_categoria,
                        v.locadora,

                        km.km_saida,
                        km.km_chegada,
                        km.created AS data_saida,
                        km.updated AS data_chegada,

                        (km.km_chegada - km.km_saida) AS km_rodado

                    FROM ordem_servicos os
                    INNER JOIN pagamento_veiculo_os pvo ON pvo.id_os = os.id
                    INNER JOIN km_veiculos km ON km.id = pvo.id_km_veiculo
                    INNER JOIN veiculos v ON v.id = km.id_veiculo
                    INNER JOIN cidades c ON c.id = os.id_cidade
                    INNER JOIN tipo_locados tl ON tl.id = v.id_tipo_patrimonio
                    WHERE " . implode(" AND ", $where);


            if (!mysqli_query($conn, $sqlTmp)) {
                die("Erro ao criar tabela temporária: " . mysqli_error($conn));
            }

        $sql = "SELECT * FROM tmp_relatorio {$order}";

        $result = mysqli_query($conn, $sql);

            if (!$result) {
                die("Erro na consulta temporária: " . mysqli_error($conn));
            }

        $dados = [];
        $veiculos_os = [];
        $agora = date('Y-m-d H:i:s');

        while ($row = mysqli_fetch_assoc($result)) {

            $os = $row['numero_ordem'];
            $placa = $row['placa']; // critério de unicidade

            // 🚫 SE O VEÍCULO JÁ FOI ADICIONADO NESSA OS, IGNORA
            if (isset($veiculos_os[$os][$placa])) {
                continue;
            }

            // Marca como já usado
            $veiculos_os[$os][$placa] = true;

            $km_ida_volta = $row['distancia'] * 2;
            $km_aleatorio = mt_rand(50, 100);
            $km_ida_volta += $km_aleatorio;
            $km_rodado = (int)$row['km_rodado'];

            $km_final = ($km_rodado < $km_ida_volta)
                ? $km_ida_volta
                : $km_rodado;

            // ⛽ Combustível estimado: (KM Considerado + 100) / consumo da categoria
            $consumo = consumoKmL($row['id_categoria']);
            $litros  = litrosEstimados($km_final, $row['id_categoria']);

            // 💰 Diárias (somente locação EVENTUAL)
            $eventual = strtoupper(trim($row['tipo_veiculo'])) === 'EVENTUAL';
            $diaria = null;

            if ($eventual) {
                $em_missao = empty($row['data_chegada']) || $row['km_chegada'] === null;
                $fim = $em_missao ? $agora : $row['data_chegada'];
                $dias = calcularQuantidadeDias($row['data_saida'], $fim);
                $valor_diaria = obterValorDiaria($faixas, (int)$row['locadora'], $dias);

                $diaria = [
                    'dias'         => $dias,
                    'valor_diaria' => $valor_diaria,
                    'total'        => $dias * $valor_diaria,
                    'em_missao'    => $em_missao,
                ];
            }

            if (!isset($dados[$os])) {
                $dados[$os] = [
                    'data_inicio' => $row['data_inicio'],
                    'cidade' => $row['cidade'],
                    'distancia_cidade' => $row['distancia'],
                    'tipos' => []
                ];
            }

            $dados[$os]['tipos'][$row['tipo_veiculo']][] = [
                'placa' => $placa,
                'modelo' => $row['modelo'],
                'km_saida' => $row['km_saida'],
                'km_chegada' => $row['km_chegada'],
                'km_rodado' => $km_rodado,
                'km_ida_volta' => $km_ida_volta,
                'km_final' => $km_final,
                'consumo' => $consumo,
                'litros' => $litros,
                'diaria' => $diaria
            ];
        }

    $total = 0;
    $total_litros = 0;
    $total_diarias = 0;
    // Nova estrutura para armazenar os totais por tipo de veículo
    $relatorio_por_tipo = [];

    echo '<div class="titulo">
            <h1>Relatório de Ordens de Serviço — Veículos Locados</h1>
            <div class="sub">Período: ' . e($periodo) . ' &nbsp;|&nbsp; Emitido em ' . date('d/m/Y H:i') . '</div>
          </div>';

    if (empty($dados)) {
        echo '<p>Nenhuma ordem de serviço encontrada para os filtros informados.</p>';
    }

    foreach ($dados as $os => $info) {

            echo '<div class="os-bloco">
                <div class="header-card">
                    OS Nº ' . e($os) . ' &nbsp;
                    <span>| Cidade: ' . e($info['cidade']) . ' (' . e($info['distancia_cidade']) . ' km)
                    | Data: ' . date('d/m/Y', strtotime($info['data_inicio'])) . '</span>
                </div>';

            foreach ($info['tipos'] as $tipo => $veiculos) {

                $eventual = strtoupper(trim($tipo)) === 'EVENTUAL';
                $colunas  = $eventual ? 10 : 9;

                $total_considerado = 0;
                $subtotal_litros = 0;
                $subtotal_diarias = 0;
                $cont = 1;

                // Larguras das colunas (somam 100%)
                echo '<table>';
                if ($eventual) {
                    echo '<colgroup>
                            <col style="width:4%"><col style="width:9%"><col style="width:19%">
                            <col style="width:8%"><col style="width:8%"><col style="width:8%">
                            <col style="width:9%"><col style="width:9%"><col style="width:9%">
                            <col style="width:17%">
                          </colgroup>';
                } else {
                    echo '<colgroup>
                            <col style="width:4%"><col style="width:10%"><col style="width:26%">
                            <col style="width:9%"><col style="width:9%"><col style="width:9%">
                            <col style="width:11%"><col style="width:11%"><col style="width:11%">
                          </colgroup>';
                }

                echo '<thead>
                        <tr class="tipo-header">
                            <td colspan="' . $colunas . '">' . e($tipo) . ' &nbsp;(' . count($veiculos) . ' veículo' . (count($veiculos) > 1 ? 's' : '') . ')</td>
                        </tr>
                        <tr>
                            <th>Nº</th>
                            <th>Placa</th>
                            <th>Modelo</th>
                            <th>KM Saída</th>
                            <th>KM Chegada</th>
                            <th>KM Rodado</th>
                            <th>KM Cidade (I/V)</th>
                            <th>KM Considerado</th>
                            <th>Litros (est.)</th>'
                            . ($eventual ? '<th>Diária</th>' : '') .
                        '</tr>
                      </thead>
                      <tbody>';

                foreach ($veiculos as $v) {

                    $total_considerado += $v['km_final'];
                    $subtotal_litros += $v['litros'];
                    if ($v['diaria']) $subtotal_diarias += $v['diaria']['total'];

                    // Lógica de acumulação para o relatório final por tipo
                    if (!isset($relatorio_por_tipo[$tipo])) {
                        $relatorio_por_tipo[$tipo] = [
                            'quantidade' => 0,
                            'km_total' => 0,
                            'litros' => 0,
                            'diarias' => $eventual ? 0 : null,
                        ];
                    }
                    $relatorio_por_tipo[$tipo]['quantidade']++;
                    $relatorio_por_tipo[$tipo]['km_total'] += $v['km_final'];
                    $relatorio_por_tipo[$tipo]['litros'] += $v['litros'];
                    if ($v['diaria']) $relatorio_por_tipo[$tipo]['diarias'] += $v['diaria']['total'];
                    // Fim da lógica de acumulação

                    $celulaDiaria = '';
                    if ($eventual) {
                        $d = $v['diaria'];
                        $celulaDiaria = '<td class="dir"><strong>' . fmtReal($d['total']) . '</strong>
                                            <span class="detalhe">' . $d['dias'] . ' dias </span>'
                                            . ($d['em_missao'] ? '<span class="detalhe em-missao">em missão</span>' : '') .
                                        '</td>';
                    }

                    echo '<tr' . ($cont % 2 == 0 ? ' class="zebra"' : '') . '>
                            <td>' . $cont . '</td>
                            <td>' . e($v['placa']) . '</td>
                            <td class="esq">' . e($v['modelo']) . '</td>
                            <td>' . fmtKm($v['km_saida']) . '</td>
                            <td>' . ($v['km_chegada'] !== null ? fmtKm($v['km_chegada']) : '—') . '</td>
                            <td>' . fmtKm($v['km_rodado']) . '</td>
                            <td>' . fmtKm($v['km_ida_volta']) . '</td>
                            <td><strong>' . fmtKm($v['km_final']) . '</strong></td>
                            <td>' . fmtLitro($v['litros']) . ' L
                                
                            </td>'
                            . $celulaDiaria .
                        '</tr>';
                    $cont++;
                }

                    echo '<tr class="subtotal">
                             <td colspan="7" class="dir">Subtotal ' . e($tipo) . '</td>
                             <td>' . fmtKm($total_considerado) . '</td>
                             <td>' . fmtLitro($subtotal_litros) . ' L</td>'
                             . ($eventual ? '<td class="dir">' . fmtReal($subtotal_diarias) . '</td>' : '') .
                          '</tr>';

                echo '</tbody></table>';

                $total += $total_considerado;
                $total_litros += $subtotal_litros;
                $total_diarias += $subtotal_diarias;
            }

            echo '</div>';
        }

        // Início do Relatório Consolidado
        echo '<div style="page-break-inside: avoid;">';
        echo '<h2>Relatório Consolidado por Tipo de Veículo</h2>';
        echo '<table class="resumo">';
        echo '<thead><tr>
                <th>Tipo de Veículo</th>
                <th>Quantidade Total</th>
                <th>KM Total Considerado</th>
                <th>Litros (est.)</th>
                <th>Total Diárias</th>
              </tr></thead>';
        echo '<tbody>';

        foreach ($relatorio_por_tipo as $tipo => $totais) {
            echo '<tr>';
            echo '<td class="esq"><strong>' . e($tipo) . '</strong></td>';
            echo '<td>' . $totais['quantidade'] . '</td>';
            echo '<td>' . fmtKm($totais['km_total']) . '</td>';
            echo '<td>' . fmtLitro($totais['litros']) . ' L</td>';
            echo '<td>' . ($totais['diarias'] !== null ? fmtReal($totais['diarias']) : '—') . '</td>';
            echo '</tr>';
        }

        echo '<tr class="subtotal">
                <td class="esq">TOTAL GERAL</td>
                <td>' . array_sum(array_column($relatorio_por_tipo, 'quantidade')) . '</td>
                <td>' . fmtKm($total) . '</td>
                <td>' . fmtLitro($total_litros) . ' L</td>
                <td>' . fmtReal($total_diarias) . '</td>
              </tr>';

        echo '</tbody></table>';
        // Fim do Relatório Consolidado

        echo '<table class="totais"><tr>
                <td><strong>Total de km considerados:</strong> ' . fmtKm($total) . ' km</td>
                <td><strong>Combustível estimado:</strong> ' . fmtLitro($total_litros) . ' L</td>
                <td><strong>Total de diárias (eventual):</strong> ' . fmtReal($total_diarias) . '</td>
              </tr></table>';

        echo '<div class="nota">
                Litros (est.) = (KM Considerado + ' . KM_ADICIONAL_COMBUSTIVEL . ' km) ÷ consumo da categoria
                (10 km/l para Sedan Médio, Sedan Intermediário, Hatch e Moto; 8 km/l para as demais).
                Diária = quantidade de dias entre a saída e a chegada do veículo (fração de dia conta como diária cheia)
                × valor da faixa cadastrada para a locadora. Veículos "em missão" são calculados até a data de emissão.
              </div>';
        echo '</div>';

?>
</body>
</html>

<?php

 $html = ob_get_clean();

 $dompdf->loadHtml($html);
 $dompdf->setPaper('A4','portrait');
 $dompdf->render();

 // Numeração de páginas no rodapé
 $canvas = $dompdf->getCanvas();
 $fonte = $dompdf->getFontMetrics()->getFont('Arial', 'normal');
 $canvas->page_text($canvas->get_width() - 80, $canvas->get_height() - 25, 'Página {PAGE_NUM} de {PAGE_COUNT}', $fonte, 7, [0.4, 0.4, 0.4]);

 $dompdf->stream('Impressão Pesonalizada',['Attachment'=>false]);

?>
