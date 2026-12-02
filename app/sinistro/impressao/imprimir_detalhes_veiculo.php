<?php
session_start();
require_once __DIR__ . '/../../../config/config.php'; // Ajuste o caminho
require_once __DIR__ . '/../../../config/connect.php'; // Ajuste o caminho
require_once __DIR__ . '/../../../assets/dompdf/vendor/autoload.php'; // Ajuste o caminho do DomPDF

use Dompdf\Dompdf;
use Dompdf\Options;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("ID inválido.");
}

// Busca os dados do Sinistro unindo com os dados completos da tabela VEICULOS
// (Ajuste os nomes das tabelas/colunas conforme seu banco de dados)
$sql = "SELECT s.*, v.placa, v.modelo, v.ano, v.cor, dv.nome AS deslocamento, mm.id_efetivo, e.nome AS motorista, pg.sigla AS posto_grad 
        FROM sinistros s 
        INNER JOIN veiculos v ON s.id_veiculo = v.id 
        INNER JOIN km_veiculos km ON s.id_km_veiculo = km.id
        INNER JOIN deslocamento_veiculos dv ON km.id_deslocamento = dv.id
        INNER JOIN missao_motoristas mm ON km.id = mm.id_km_veiculo
        INNER JOIN efetivos e ON mm.id_efetivo = e.id
        INNER JOIN posto_grads pg ON e.id_posto_grad = pg.id
        WHERE s.id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$dados = mysqli_fetch_assoc($result);

if (!$dados) {
    die("Registro não encontrado.");
}

// Montagem do HTML do PDF com um design corporativo e limpo
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Sinistro</title>
    <style>
        body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; color: #333; font-size: 13px; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #c62828; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #c62828; font-size: 22px; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 12px; }
        
        .section-title { background: #f8f9fa; color: #c62828; padding: 8px 12px; font-weight: bold; font-size: 14px; border-left: 4px solid #c62828; margin-top: 20px; margin-bottom: 15px; text-transform: uppercase; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border: 1px solid #e0e0e0; text-align: left; }
        th { background: #f1f1f1; width: 30%; font-size: 12px; color: #555; text-transform: uppercase; }
        td { font-weight: bold; color: #222; }
        
        .footer { position: fixed; bottom: -20px; left: 0; right: 0; font-size: 10px; color: #999; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Relatório Oficial de Sinistro</h1>
        <p>Documento gerado em: ' . date('d/m/Y \à\s H:i:s') . '</p>
    </div>

    <div class="section-title">Dados do Veículo Envolvido</div>
    <table>
        <tr>
            <th>Marca / Modelo</th>
            <td>' . htmlspecialchars($dados['marca'] . ' / ' . $dados['modelo']) . '</td>
        </tr>
        <tr>
            <th>Placa</th>
            <td style="text-transform: uppercase;">' . htmlspecialchars($dados['placa']) . '</td>
        </tr>
        <tr>
            <th>Ano</th>
            <td>' . htmlspecialchars($dados['ano']) . '</td>
        </tr>
        <tr>
            <th>Cor</th>
            <td>' . htmlspecialchars($dados['cor']) . '</td>
        </tr>
    </table>

    <div class="section-title">Detalhes da Ocorrência</div>
    <table>
        <tr>
            <th>Motorista</th>
            <td>'.$dados['posto_grad'].' - '. htmlspecialchars($dados['motorista'] ?? 'Não informado') . '</td>
        </tr>
        <tr>
            <th>Deslocamento</th>
            <td>' . htmlspecialchars($dados['deslocamento'] ?? 'Não informado') . '</td>
        </tr>
        <tr>
            <th>Data do Registro</th>
            <td>' . date('d/m/Y H:i', strtotime($dados['created'])) . '</td>
        </tr>
        <tr>
            <th>Relato</th>
            <td>' . htmlspecialchars($dados['observacao'] ?? 'Não informado') . '</td>
        </tr>
    </table>

    <div class="footer">
        Relatório gerado pelo Sistema de Gestão de Frotas - ' . date('Y') . '
    </div>

</body>
</html>';

// Instanciação do DOMPDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Despacha o PDF para visualização no navegador
$dompdf->stream("Relatorio_Sinistro_" . strtoupper($dados['placa']) . ".pdf", array("Attachment" => false));
exit;