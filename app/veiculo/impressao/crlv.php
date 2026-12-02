<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';
    include_once __DIR__ . '/_layout.php';

    $id_veiculo = (int) ($_GET['id'] ?? 0);

    $sql = mysqli_query($conn,"SELECT placa,modelo,imagem FROM veiculos WHERE id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    if (!$row) {
        http_response_code(404);
        exit('Veículo não encontrado.');
    }

    $temArquivo = !empty($row['imagem']);

    $html = pdf_destaque($row, $temArquivo
        ? '<span class="selo selo-ok">CRLV anexado</span>'
        : '<span class="selo selo-err">Sem CRLV</span>');

    $html .= '
    <div class="secao">
        <div class="secao-titulo">Documento CRLV</div>
        ' . pdf_campos([
            'Placa'   => pdf_v($row['placa']),
            'Arquivo' => $temArquivo ? pdf_e($row['imagem']) : '<span class="muted">Nenhum arquivo anexado</span>',
        ]) . '
    </div>';

    pdf_enviar(pdf_documento('Documento CRLV', 'Placa ' . $row['placa'], $html), 'CRLV_' . $row['placa'] . '.pdf');
