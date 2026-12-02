<?php
    require_once '../../../../assets/dompdf/vendor/autoload.php'; // Certifique-se de ter o DomPdf instalado via Composer
    use Dompdf\Dompdf;
    use Dompdf\Options;

    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php'; 

    $pesquisa = $_GET['pesquisa'] ?? '';
    $data_inicio = $_GET['data_inicio'] ?? '';
    $data_termino = $_GET['data_termino'] ?? '';

    // --- Lógica de dados (A mesma que usamos no seu sistema) ---
    // Supondo que você já tenha a variável $html preenchida com o conteúdo da tabela
     $html = carregarDadosParaPdf($conn, $pesquisa, $data_inicio, $data_termino); 

       function carregarDadosParaPdf($conn, $pesquisa, $data_inicio, $data_termino) {
            $query_parts = ["v.id_tipo_patrimonio = 2"]; // Iniciamos com o filtro fixo
            $params = [];
            $types = "";

            // 1. Query Base com JOIN obrigatório em categorias e locação
            $sql = "SELECT v.id, v.placa, v.modelo, c.nome AS categoria, v.id_status 
                    FROM veiculos v 
                    INNER JOIN categorias c ON c.id = v.id_categoria
                    INNER JOIN locacao_entrada_veiculos lev ON lev.id_veiculo = v.id";

            // 2. Filtro de Pesquisa (Placa/Modelo)
            if (!empty($pesquisa)) {
                $query_parts[] = "(v.placa LIKE ? OR v.modelo LIKE ?)";
                $term = "%$pesquisa%";
                array_push($params, $term, $term);
                $types .= "ss";
            }

            // 3. Lógica de Datas: Período Específico vs. Ano Atual
            if (!empty($data_inicio) && !empty($data_termino)) {
                // Filtra pelo período informado
                $query_parts[] = "lev.data BETWEEN ? AND ?";
                // Garante que pegamos apenas o registro mais recente dentro desse período
                $query_parts[] = "lev.id = (SELECT MAX(id) FROM locacao_entrada_veiculos WHERE id_veiculo = v.id AND data BETWEEN ? AND ?)";
                
                array_push($params, $data_inicio, $data_termino, $data_inicio, $data_termino);
                $types .= "ssss";
            } else {
                // --- AJUSTE AQUI: Filtro para Ano Atual ---
                $query_parts[] = "YEAR(lev.data) = YEAR(CURDATE())";
                // Garante que pegamos apenas o registro mais recente do ano atual
                $query_parts[] = "lev.id = (SELECT MAX(id) FROM locacao_entrada_veiculos WHERE id_veiculo = v.id AND YEAR(data) = YEAR(CURDATE()))";
            }

            // 4. Agrupamento e Ordenação
            $sql .= " WHERE " . implode(" AND ", $query_parts) . " GROUP BY v.id ORDER BY v.placa ASC LIMIT 50";

            // 5. Execução com Prepared Statement
            $stmt = mysqli_prepare($conn, $sql);
            if (!empty($params)) {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            }
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $html = '';
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $disponibilidade = empregoVeiculo($conn, $row['id']);
                    
                    // Passamos as datas para a função de detalhes; 
                    // se vazias, ela também deve filtrar pelo ano atual internamente.
                    $detalheLocacao = detalhesEntradaSaidaLocacao($conn, $row['id'], $data_inicio, $data_termino);

                    $html .= "
                        <tr style='background-color: #f2f2f2;'>
                            <td><b>{$row['placa']}</b></td>
                            <td>{$row['modelo']}</td>
                            <td class='text-center'>{$row['categoria']}</td>
                            <td class='text-center'>$disponibilidade</td>
                        </tr>
                        <tr>
                            <td colspan='4' style='padding: 0;'>$detalheLocacao</td>
                        </tr>";
                }
            } else {
                $html = '<tr><td colspan="4" class="text-center text-danger"><br>Nenhuma locação encontrada para os critérios selecionados.<br><br></td></tr>';
            }

            return $html;
        }

    function detalhesEntradaSaidaLocacao($conn, $id_veiculo, $inicio, $fim) {
        $locadoraId = obterIdLocadora($conn, $id_veiculo);

        $sql = "SELECT lev.id, lev.data AS data_in, lev.hora AS hora_in, 
                    lsv.data AS data_out, lsv.hora AS hora_out 
                FROM locacao_entrada_veiculos lev
                LEFT JOIN locacao_saida_veiculos lsv ON lsv.id_locacao_entrada = lev.id
                WHERE lev.id_veiculo = ?
                -- Exclude entries that already have a payment record
                AND NOT EXISTS (
                    SELECT 1 FROM locacao_pagamentos lp 
                    WHERE lp.id_locacao_entrada = lev.id
                )";
        
        $params = [$id_veiculo];
        $types = "i";

        // Apply date filter (if provided, else current year)
        if (!empty($inicio) && !empty($fim)) {
            $sql .= " AND lev.data BETWEEN ? AND ?";
            $params[] = $inicio;
            $params[] = $fim;
            $types .= "ss";
        } else {
            $sql .= " AND YEAR(lev.data) = YEAR(CURDATE())";
        }

        $sql .= " ORDER BY lev.data ASC, lev.hora ASC";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $table = '<table class="table table-sm table-bordered m-0" style="background: #f9f9f9; width: 100%;">
                    <thead>
                        <tr class="table-secondary text-center small">
                            <th>Data Entrada</th>
                            <th>Data Saída</th>
                            <th>Dias</th>
                            <th>Valor Diária</th>
                            <th>Valor Total</th>
                        </tr>
                    </thead>
                    <tbody>';

        $totalGeral = 0;

        while ($row = mysqli_fetch_assoc($result)) {
            // Check if still on mission (no exit record)
            $estaEmMissao = is_null($row['data_out']);
            
            $dataTerminoCalculo = $estaEmMissao ? date('Y-m-d') : $row['data_out'];
            $horaTerminoCalculo = $estaEmMissao ? date('H:i:s') : $row['hora_out'];

            // Calculate number of days
            $dias = calcularQuantidadeDias($row['data_in'], $row['hora_in'], $dataTerminoCalculo, $horaTerminoCalculo);
            
            $valorDiaria = obterValorDiaria($conn, $locadoraId, $dias);
            $totalFinanceiro = $dias * $valorDiaria;
            $totalGeral += $totalFinanceiro;

            // Format output
            $dataEntradaFmt = date('d/m/Y', strtotime($row['data_in']));
            $dataSaidaFmt = $estaEmMissao 
                ? '<span style="color: #d39e00; font-weight: bold;">Em Missão</span>' 
                : date('d/m/Y', strtotime($row['data_out']));

            $table .= "<tr class='text-center small'>
                        <td>$dataEntradaFmt</td>
                        <td>$dataSaidaFmt</td>
                        <td>$dias</td>
                        <td>R$ " . number_format($valorDiaria, 2, ',', '.') . "</td>
                        <td>R$ " . number_format($totalFinanceiro, 2, ',', '.') . "</td>
                    </tr>";
        }

        $table .= "
                    </tbody>
                    <tfoot style='background-color: #eee;'>
                        <tr>
                            <td colspan='4' style='text-align: right;'><strong>TOTAL DO VEÍCULO:</strong></td>
                            <td class='text-center' style='color: #d39e00;'>
                                <strong>R$ " . number_format($totalGeral, 2, ',', '.') . "</strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>";

        return $table;
    }

        /** * Lógica de Negócio isolada: Cálculo de Dias
         */
        function calcularQuantidadeDias($dataIn, $horaIn, $dataOut, $horaOut) {
            if (!$dataOut) return 1; // Se ainda está em missão, conta-se o início

            $inicio = new DateTime("$dataIn $horaIn");
            $fim = new DateTime("$dataOut $horaOut");
            $intervalo = $inicio->diff($fim);
            
            // Se houver diferença de horas/minutos, arredonda para cima (ceil)
            $dias = $intervalo->days;
            if ($intervalo->h > 0 || $intervalo->i > 0) $dias++;

            return ($dias <= 0) ? 1 : $dias;
        }

        /**
         * Lógica de Banco isolada: Busca valor correto sem loops infinitos
         */
        function obterValorDiaria($conn, $locadoraId, $qnt_dias) {
            $sql = "SELECT valor FROM locadora_valores 
                    WHERE id_locadora = ? AND ? BETWEEN de AND ate LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ii", $locadoraId, $qnt_dias);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($res);
            
            return $row['valor'] ?? 0;
        }

        function obterIdLocadora($conn, $id_veiculo) {
            $sql = "SELECT locadora FROM veiculos WHERE id = ? LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id_veiculo);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($res);
            return $row['locadora'];
        }
        /**
         * Função Auxiliar para emprego do veículo
         */
        function empregoVeiculo($conn, $id_veiculo) {
            $stmt = mysqli_prepare($conn, "SELECT 1 FROM km_veiculos WHERE id_veiculo = ? AND km_chegada IS NOT NULL LIMIT 1");
            mysqli_stmt_bind_param($stmt, "i", $id_veiculo);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            return mysqli_num_rows($result) > 0 
                ? '<strong class="text-success">Disponível</strong>' 
                : '<strong class="text-muted">Sem Histórico</strong>';
        }

        /**
         * Função Auxiliar para Limpar a lógica de status (Clean Code)
         */
        function definirStatusDisponibilidade($veiculo) {
            if ($veiculo['id_status'] != 1) {
                return '<strong class="text-danger">Inativo</strong>';
            }
            
            // Se o km_chegada for nulo no último registro, significa que está na rua
            if ($veiculo['ultimo_km_chegada'] === null) {
                return '<strong class="text-danger">Indisponível</strong>';
            }
            
            return '<strong class="text-success">Disponível</strong>';
        }

    // Configurações do DomPdf
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true); // Permite carregar imagens ou CSS externos

    $dompdf = new Dompdf($options);

    // Iniciamos o buffer de saída para capturar o HTML
    ob_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        /* CSS focado em PDF */
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header-relatorio { text-align: center; margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd; font-weight: bold; }
        td { padding: 6px; border: 1px solid #ddd; vertical-align: middle; }
        
        /* Evita que uma linha da tabela de detalhes seja cortada entre páginas */
        tr { page-break-inside: avoid; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-warning { color: #856404; background-color: #fff3cd; padding: 2px 5px; }
        .total-row { background-color: #eee; font-weight: bold; color: #007bff; }
    </style>
</head>
<body>

    <div class="header-relatorio">
        <h2>Relatório de Locação de Veículos</h2>
        <p>Filtros: <?= !empty($pesquisa) ? "Pesquisa: $pesquisa | " : "" ?> 
           Período: <?= date('d/m/Y', strtotime($data_inicio)) ?> à <?= date('d/m/Y', strtotime($data_termino)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Placa</th>
                <th width="25%">Modelo</th>
                <th width="20%">Categoria</th>
                <th width="40%">Resumo das Locações</th>
            </tr>
        </thead>
        <tbody>
            <?php echo $html; ?>
        </tbody>
    </table>

</body>
</html>

<?php
    $html_final = ob_get_clean(); // Captura o conteúdo do buffer e limpa

    $dompdf->loadHtml($html_final);
    // (Opcional) Define o papel
    $dompdf->setPaper('A4', 'portrait');
    // Renderiza o PDF
    $dompdf->render();
    // Envia o PDF para o navegador (Stream)
    $dompdf->stream("relatorio_locacao_" . date('Ymd') . ".pdf", ["Attachment" => false]); 
    // Attachment false abre no navegador, true faz o download imediato
?>