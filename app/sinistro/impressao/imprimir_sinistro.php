<?php
session_start();

// Configurações do seu ecossistema
include_once '../../../config/config.php';
include_once '../../../config/connect.php'; 

// Importação do DOMPDF (ajuste o caminho do autoload conforme seu projeto)
require_once '../../../assets/dompdf/vendor/autoload.php'; 

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Higienização de Entrada (Proteção Front-end / Back-end)
$termo_busca = trim($_POST['termo_busca'] ?? '');
$data_inicio = trim($_POST['data_inicio'] ?? '');
$data_fim    = trim($_POST['data_fim'] ?? '');

// 2. Core Logic - SQL Otimizado com a nova tabela de 'diretorias'
$sql = "SELECT 
            s.created AS data_sinistro,
            s.sinistro AS descricao_sinistro,
            e.nome AS nome_motorista, 
            pg.sigla AS sigla_posto,
            d.nome AS nome_diretoria
        FROM sinistros s
        INNER JOIN veiculos v ON s.id_veiculo = v.id
        LEFT JOIN km_veiculos km ON s.id_km_veiculo = km.id
        LEFT JOIN missao_motoristas mm ON km.id = mm.id_km_veiculo
        LEFT JOIN efetivos e ON mm.id_efetivo = e.id
        LEFT JOIN posto_grads pg ON e.id_posto_grad = pg.id
        LEFT JOIN diretorias d ON e.id_diretoria = d.id
        WHERE s.acidente = 1";

$tipos_bind = "";
$parametros_bind = [];

// Filtros Dinâmicos (Prepared Statements)
if (!empty($termo_busca)) {
    $sql .= " AND (v.placa LIKE ? OR e.nome LIKE ? OR e.code = ?)";
    $termo_like = "%" . $termo_busca . "%";
    $tipos_bind .= "sss";
    $parametros_bind[] = $termo_like;
    $parametros_bind[] = $termo_like;
    $parametros_bind[] = $termo_busca;
}

if (!empty($data_inicio) && !empty($data_fim)) {
    $sql .= " AND s.created BETWEEN ? AND ?";
    $tipos_bind .= "ss";
    $parametros_bind[] = $data_inicio . " 00:00:00";
    $parametros_bind[] = $data_fim . " 23:59:59";
} elseif (!empty($data_inicio)) {
    $sql .= " AND s.created >= ?";
    $tipos_bind .= "s";
    $parametros_bind[] = $data_inicio . " 00:00:00";
}

$sql .= " ORDER BY s.created DESC LIMIT 200"; 

$stmt = mysqli_prepare($conn, $sql);

if (!empty($tipos_bind)) {
    mysqli_stmt_bind_param($stmt, $tipos_bind, ...$parametros_bind);
}

mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

// 3. Renderização Dinâmica e Segura das Linhas
$html_linhas_tabela = "";
$quantidade = 1; // Contador de registros

while ($row = mysqli_fetch_assoc($resultado)) {
    $data_formatada = !empty($row['data_sinistro']) ? date('d/m/Y H:i', strtotime($row['data_sinistro'])) : 'N/D';
    
    // Mitigação de XSS (Segurança em Front-end/View)
    $motorista = htmlspecialchars(($row['sigla_posto'] ?? '') . ' ' . ($row['nome_motorista'] ?? ''), ENT_QUOTES, 'UTF-8');
    $diretoria = htmlspecialchars($row['nome_diretoria'] ?? 'Não vinculada', ENT_QUOTES, 'UTF-8');
    
    // Tratamento da descrição: Limite de caracteres para não quebrar a tabela, se necessário
    $descricao_bruta = htmlspecialchars($row['descricao_sinistro'] ?? 'Sem descrição.', ENT_QUOTES, 'UTF-8');
    $descricao_formatada = nl2br($descricao_bruta); // Mantém quebras de linha

    // Zebragem das linhas (background-color alternado via CSS inline no DOMPDF)
    $cor_fundo = ($quantidade % 2 == 0) ? "#f8fafc" : "#ffffff";

    $html_linhas_tabela .= "
        <tr style='background-color: {$cor_fundo};'>
            <td style='text-align: center; font-weight: bold; color: #64748b;'>{$quantidade}</td>
            <td style='font-weight: 500; color: #0f172a;'>{$motorista}</td>
            <td>{$diretoria}</td>
            <td style='text-align: center;'>{$data_formatada}</td>
            <td style='font-size: 11px; line-height: 1.4; color: #475569;'>{$descricao_formatada}</td>
        </tr>
    ";
    $quantidade++;
}
mysqli_stmt_close($stmt);

// 4. View / Layout Premium para PDF (Design Moderno e Inovador)
$html_documento = "
<!DOCTYPE html>
<html lang='pt-BR'>
<head>
    <meta charset='UTF-8'>
    <title>Relatório Analítico de Sinistros</title>
    <style>
        @page { margin: 40px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #334155; margin: 0; padding: 0; }
        
        /* Cabeçalho Inovador */
        .header {
            width: 100%;
            border-bottom: 3px solid #6366f1;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header-title {
            font-size: 24px;
            color: #1e293b;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }
        .header-subtitle {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        .filtros-box {
            background-color: #f1f5f9;
            border-left: 4px solid #6366f1;
            padding: 10px 15px;
            margin-bottom: 25px;
            border-radius: 4px;
            font-size: 11px;
            color: #475569;
        }
        
        /* Tabela Moderna (Premium Clean) */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 10px;
            text-align: left;
            border: none;
        }
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            font-style: italic;
        }
        
        /* Rodapé de Página */
        .footer {
            position: fixed;
            bottom: -15px;
            left: 0;
            right: 0;
            height: 20px;
            font-size: 10px;
            color: #94a3b8;
            text-align: right;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
        .page-number:after { content: counter(page); }
    </style>
</head>
<body>

    <div class='footer'>
        Gerado em " . date('d/m/Y H:i') . " | Página <span class='page-number'></span>
    </div>

    <div class='header'>
        <h1 class='header-title'>Relatório de Ocorrências</h1>
        <div class='header-subtitle'>Gestão de Sinistros e Acidentes de Trânsito</div>
    </div>
    
    <div class='filtros-box'>
        <strong>Critérios da Pesquisa:</strong><br>
        Termo: " . ($termo_busca ? htmlspecialchars($termo_busca) : 'Todos') . " &nbsp; | &nbsp;
        Período: " . ($data_inicio ? date('d/m/Y', strtotime($data_inicio)) : 'Início') . " 
        até " . ($data_fim ? date('d/m/Y', strtotime($data_fim)) : 'Atual') . " &nbsp; | &nbsp;
        Total de Registros: " . ($quantidade - 1) . "
    </div>

    <table>
        <thead>
            <tr>
                <th style='width: 5%; text-align: center;'>Qtd</th>
                <th style='width: 20%;'>Motorista</th>
                <th style='width: 15%;'>Diretoria</th>
                <th style='width: 15%; text-align: center;'>Data</th>
                <th style='width: 45%;'>Descrição do Sinistro</th>
            </tr>
        </thead>
        <tbody>
            " . ($html_linhas_tabela !== "" ? $html_linhas_tabela : "<tr><td colspan='5' class='empty-state'>Nenhum registro encontrado com estes filtros.</td></tr>") . "
        </tbody>
    </table>
</body>
</html>
";

// Inicializando DOMPDF
$options = new Options();
$options->set('isRemoteEnabled', true); 
$options->set('isHtml5ParserEnabled', true); // Melhora suporte a CSS3 básico
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html_documento);

// IMPORTANTE: Definido como Paisagem (landscape) porque a descrição ocupará muito espaço lateral
$dompdf->setPaper('A4', 'landscape');

// Renderiza para PDF
$dompdf->render();

// Força a exibição no navegador 
$dompdf->stream('relatorio_sinistros_' . date('Y_m_d_H_i') . '.pdf', array('Attachment' => false));
?>