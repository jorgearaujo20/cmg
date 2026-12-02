<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';
    include_once __DIR__ . '/_layout.php';

    $id_veiculo = (int) ($_GET['id'] ?? 0);

    $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,s.nome statuss,
                                      l.nome tipo_patrimonio
                               FROM veiculos v
                                      INNER JOIN categorias c ON c.id = v.id_categoria
                                      INNER JOIN pertences p ON p.id = v.id_pertence
                                      INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                      INNER JOIN status s ON s.id = v.id_status
                               WHERE v.id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    if (!$row) {
        http_response_code(404);
        exit('Veículo não encontrado.');
    }

    $html = pdf_destaque($row, pdf_selo_status($row['id_status'], $row['statuss']));

    $html .= '
    <div class="secao">
        <div class="secao-titulo">Dados do veículo</div>
        ' . pdf_campos([
            'Categoria'          => pdf_v($row['categoria']),
            'Patrimônio'         => pdf_v($row['patrimonio']),
            'Tipo de patrimônio' => pdf_v($row['tipo_patrimonio']),
            'Situação'           => pdf_v($row['statuss']),
            'Renavam'            => pdf_v($row['renavam']),
            'Cor'                => pdf_v($row['cor']),
            'Ano'                => pdf_v($row['ano']),
            'Abastecimento'      => pdf_v($row['abastecimento']),
        ]) . '
    </div>

    <div class="secao">
        <div class="secao-titulo">Registro da entrega</div>
        ' . pdf_campos([
            'Data'          => '<span class="muted">____/____/________</span>',
            'Horário'       => '<span class="muted">____:____</span>',
            'KM'            => '<span class="muted">________________</span>',
            'Combustível'   => '<span class="muted">________________</span>',
        ]) . '
    </div>

    <table class="assinatura">
        <tr>
            <td><div class="linha">Responsável pela entrega<br><span class="cargo">Nome / matrícula</span></div></td>
            <td><div class="linha">Responsável pelo recebimento<br><span class="cargo">Nome / documento</span></div></td>
        </tr>
    </table>';

    pdf_enviar(pdf_documento('Termo de entrega de veículo', 'Placa ' . $row['placa'], $html), 'Termo_entrega_' . $row['placa'] . '.pdf');
