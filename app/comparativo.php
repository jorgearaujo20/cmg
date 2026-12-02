<?php
// controller_relatorio_locacao.php
// Inclui o arquivo de conexão existente que fornece a variável $conn
    include_once __DIR__ . '/../config/config.php';
    include_once __DIR__ . '/../config/connect.php';

function obter_estatisticas_deslocamento_valido($conexao_banco, $id_tipo_patrimonio, $ano_inicial, $ano_final) {
    // Consulta SQL parametrizada aplicando a regra de negócio para ignorar anomalias de KM
    $sql_relatorio_frota = "
        SELECT 
            YEAR(k.created) AS ano_operacao,
            MONTH(k.created) AS mes_operacao,
            COUNT(k.id_deslocamento) AS total_veiculos_movimentados,
            SUM(k.km_chegada - k.km_saida) AS quilometragem_total_rodada
        FROM km_veiculos k
        INNER JOIN veiculos v ON v.id = k.id_veiculo
        WHERE v.id_tipo_patrimonio = ?
          AND k.km_chegada IS NOT NULL
          /* Regra de Negócio: Excluir inconsistências (diferença > 5000 ou saída > chegada) */
          AND k.km_saida <= k.km_chegada
          AND (k.km_chegada - k.km_saida) <= 5000
          AND (
              (YEAR(k.created) = ? AND MONTH(k.created) BETWEEN 1 AND 6)
              OR 
              (YEAR(k.created) = ? AND MONTH(k.created) BETWEEN 1 AND 6)
          )
        GROUP BY YEAR(k.created), MONTH(k.created)
        ORDER BY YEAR(k.created) ASC, MONTH(k.created) ASC
    ";

    $statement_relatorio = mysqli_prepare($conexao_banco, $sql_relatorio_frota);
    
    // Tratamento de erro mantendo previsibilidade da matriz de retorno
    if (!$statement_relatorio) {
        return array('2025' => array(), '2026' => array()); 
    }

    mysqli_stmt_bind_param($statement_relatorio, "iii", $id_tipo_patrimonio, $ano_inicial, $ano_final);
    mysqli_stmt_execute($statement_relatorio);
    $resultado_dados_frota = mysqli_stmt_get_result($statement_relatorio);

    // Inicialização da estrutura de dados previsível para injeção na View
    $matriz_deslocamentos = array(
        '2025' => array(),
        '2026' => array()
    );

    for ($indice_mes = 1; $indice_mes <= 6; $indice_mes++) {
        $matriz_deslocamentos['2025'][$indice_mes] = array('veiculos' => 0, 'km_rodados' => 0.0);
        $matriz_deslocamentos['2026'][$indice_mes] = array('veiculos' => 0, 'km_rodados' => 0.0);
    }

    if ($resultado_dados_frota) {
        while ($registro_operacao = mysqli_fetch_assoc($resultado_dados_frota)) {
            $ano = (string)$registro_operacao['ano_operacao'];
            $mes = (int)$registro_operacao['mes_operacao'];
            
            if (isset($matriz_deslocamentos[$ano][$mes])) {
                $matriz_deslocamentos[$ano][$mes]['veiculos'] = (int)$registro_operacao['total_veiculos_movimentados'];
                $matriz_deslocamentos[$ano][$mes]['km_rodados'] = (float)$registro_operacao['quilometragem_total_rodada'];
            }
        }
    }

    mysqli_stmt_close($statement_relatorio);

    return $matriz_deslocamentos;
}

// Configuração dos delimitadores de domínio
$identificador_locacao_eventual = 2;
$ano_referencia_inicial = 2025;
$ano_referencia_final = 2026;

// Injeção de dependência procedural no Controller
$estatisticas_locacao = obter_estatisticas_deslocamento_valido(
    $conn, 
    $identificador_locacao_eventual, 
    $ano_referencia_inicial, 
    $ano_referencia_final
);

// Processamento dos totais consolidados
$total_km_acumulado_2025 = 0.0;
$total_km_acumulado_2026 = 0.0;

foreach ($estatisticas_locacao['2025'] as $dados_mensais) {
    $total_km_acumulado_2025 += $dados_mensais['km_rodados'];
}
foreach ($estatisticas_locacao['2026'] as $dados_mensais) {
    $total_km_acumulado_2026 += $dados_mensais['km_rodados'];
}
?>
<!-- view_relatorio_locacao.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operacional - Locação Eventual</title>
    
    <!-- Dependências Bootstrap 4 e Chart.js -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f4f6f8;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #333;
        }
        .dashboard-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid #eaeaea;
        }
        .table-modern {
            margin-bottom: 0;
        }
        .table-modern thead th {
            border-top: none;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        .table-modern tbody td {
            vertical-align: middle;
            color: #555;
        }
        .header-title {
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #1a1a1a;
        }
    </style>
</head>
<body>

<div class="container-fluid py-5">
    <h2 class="text-center mb-5 header-title">Comparativo Semestral: Locação Eventual</h2>

    <div class="row">
        <!-- Coluna 2025 -->
        <div class="col-xl-6 mb-4">
            <div class="dashboard-card">
                <h4 class="mb-4 text-primary font-weight-bold text-center">1º Semestre de 2025</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-modern text-center">
                        <thead>
                            <tr>
                                <th>Mês</th>
                                <th>Veículos Ativos</th>
                                <th>Volume (KM)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $meses_ano = array(
                                1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 
                                4 => 'Abril', 5 => 'Maio', 6 => 'Junho'
                            );
                            
                            foreach ($meses_ano as $indice => $nome_mes): 
                                $dados_mes_2025 = $estatisticas_locacao['2025'][$indice];
                            ?>
                            <tr>
                                <td><strong><?php echo $nome_mes; ?></strong></td>
                                <td><?php echo $dados_mes_2025['veiculos']; ?></td>
                                <td><?php echo number_format($dados_mes_2025['km_rodados'], 2, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Coluna 2026 -->
        <div class="col-xl-6 mb-4">
            <div class="dashboard-card">
                <h4 class="mb-4 text-success font-weight-bold text-center">1º Semestre de 2026</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-modern text-center">
                        <thead>
                            <tr>
                                <th>Mês</th>
                                <th>Veículos Ativos</th>
                                <th>Volume (KM)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            foreach ($meses_ano as $indice => $nome_mes): 
                                $dados_mes_2026 = $estatisticas_locacao['2026'][$indice];
                            ?>
                            <tr>
                                <td><strong><?php echo $nome_mes; ?></strong></td>
                                <td><?php echo $dados_mes_2026['veiculos']; ?></td>
                                <td><?php echo number_format($dados_mes_2026['km_rodados'], 2, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico Comparativo -->
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="dashboard-card">
                <h5 class="text-center mb-4 header-title">Comparativo Global de KM Rodados Válidos (2025 vs 2026)</h5>
                <div style="position: relative; height: 350px;">
                    <canvas id="graficoFrotaConsolidado"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var contextoGrafico = document.getElementById('graficoFrotaConsolidado').getContext('2d');
    var graficoFrota = new Chart(contextoGrafico, {
        type: 'doughnut',
        data: {
            labels: ['Total KM - 2025', 'Total KM - 2026'],
            datasets: [{
                data: [
                    <?php echo json_encode($total_km_acumulado_2025); ?>, 
                    <?php echo json_encode($total_km_acumulado_2026); ?>
                ],
                backgroundColor: [
                    'rgba(0, 123, 255, 0.85)',
                    'rgba(40, 167, 69, 0.85)'
                ],
                borderColor: [
                    '#ffffff',
                    '#ffffff'
                ],
                borderWidth: 3,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            family: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto',
                            size: 14
                        },
                        color: '#333'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let valor = context.parsed || 0;
                            return ' ' + valor.toLocaleString('pt-BR', {minimumFractionDigits: 2}) + ' KM';
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
});
</script>

</body>
</html>