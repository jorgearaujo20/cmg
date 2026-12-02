<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';
    include_once __DIR__ . '/_layout.php';

    $id_locacao_entrada = (int) ($_GET['id'] ?? 0);

    $sql = mysqli_query($conn,"SELECT lev.id_veiculo,lev.data in_data,lev.hora in_hora,lsv.data out_data,
                                      lsv.hora out_hora,v.locadora
                               FROM  locacao_entrada_veiculos lev
                                      INNER JOIN locacao_saida_veiculos lsv ON lsv.id_locacao_entrada = lev.id
                                      INNER JOIN veiculos v ON v.id = lev.id_veiculo
                                      INNER JOIN locadoras l ON l.id = v.locadora
                               WHERE lev.id = '$id_locacao_entrada'");
    $row = mysqli_fetch_assoc($sql);

    if (!$row) {
        http_response_code(404);
        exit('Locação não encontrada ou ainda não encerrada.');
    }

    $sql0 = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,s.nome status,
                                       l.nome tipo_patrimonio
                                FROM veiculos v
                                        INNER JOIN categorias c ON c.id = v.id_categoria
                                        INNER JOIN pertences p ON p.id = v.id_pertence
                                        INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                        INNER JOIN status s ON s.id = v.id_status
                                WHERE v.id = '".(int) $row['id_veiculo']."'");
    $veiculo = mysqli_fetch_assoc($sql0);
    $locadora = (int) $row['locadora'];

    //###################################################################################################
    function veiculoSubstituto($conn, $id_locacao_entrada){
        $sql = mysqli_query($conn,"SELECT lvs.id,lvs.data,lvs.hora,
                                          v.placa,v.modelo,v.cor,v.ano,v.renavam,
                                          c.nome categoria,p.nome patrimonio,
                                          l.nome tipo_patrimonio
                                   FROM locacao_veiculo_substitutos lvs
                                           INNER JOIN veiculos v ON v.id = lvs.id_veiculo
                                           INNER JOIN categorias c ON c.id = v.id_categoria
                                           INNER JOIN pertences p ON p.id = v.id_pertence
                                           INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                   WHERE lvs.id_locacao = '".(int) $id_locacao_entrada."'");
        return mysqli_fetch_assoc($sql) ?: null;
    }

    $sub = veiculoSubstituto($conn, $id_locacao_entrada);

    // ----------------------------------------------------------------------
    // 1. Veículo
    // ----------------------------------------------------------------------
    $html = pdf_destaque($veiculo, '<span class="selo selo-warn">Locação eventual</span>');

    $html .= '
    <div class="secao">
        <div class="secao-titulo">Dados do veículo</div>
        ' . pdf_campos([
            'Categoria'          => pdf_v($veiculo['categoria']),
            'Patrimônio'         => pdf_v($veiculo['patrimonio']),
            'Tipo de patrimônio' => pdf_v($veiculo['tipo_patrimonio']),
            'Renavam'            => pdf_v($veiculo['renavam']),
            'Cor'                => pdf_v($veiculo['cor']),
            'Ano'                => pdf_v($veiculo['ano']),
        ]) . '
    </div>';

    // ----------------------------------------------------------------------
    // 2. Locadora
    // ----------------------------------------------------------------------
    $sqlL = mysqli_query($conn,"SELECT * FROM locadoras WHERE id = '$locadora'");
    $loc = mysqli_fetch_assoc($sqlL) ?: [];

    $html .= '
    <div class="secao">
        <div class="secao-titulo">Locadora</div>
        ' . pdf_campos([
            'Nome'     => pdf_v($loc['nome'] ?? ''),
            'Contrato' => pdf_v($loc['numero_contrato'] ?? ''),
        ]) . '
    </div>';

    // ----------------------------------------------------------------------
    // 3. Período e valor (mesma regra de antes)
    // ----------------------------------------------------------------------
    $valorArray = [];
    $sql3 = mysqli_query($conn,"SELECT * FROM locadora_valores WHERE id_locadora = '$locadora'");
    while ($row3 = mysqli_fetch_array($sql3)) {
        for ($n = $row3['de']; $n <= $row3['ate']; $n++) {
            $valorArray[] = ['qtn' => $n, 'valor' => $row3['valor']];
        }
    }

    $linhas = '';
    $valorTotal = null;

    $sql1 = mysqli_query($conn,"SELECT id,data,hora FROM locacao_entrada_veiculos WHERE id = '$id_locacao_entrada'");
    while ($row1 = mysqli_fetch_assoc($sql1)) {
        $data_in = $row1['data'] . ' ' . $row1['hora'];

        $sql2 = mysqli_query($conn,"SELECT data,hora FROM locacao_saida_veiculos
                                    WHERE id_locacao_entrada = '".(int) $row1['id']."'");
        if (mysqli_num_rows($sql2) <= 0) {
            $linhas .= '<tr>
                            <td class="centro">' . date('d/m/Y', strtotime($data_in)) . '</td>
                            <td class="centro aberto">Aguardando</td>
                            <td class="centro aberto">Aguardando</td>
                            <td class="num aberto">Aguardando</td>
                        </tr>';
        } else {
            $row2 = mysqli_fetch_assoc($sql2);
            $data_out = $row2['data'] . ' ' . $row2['hora'];

            $dataFinal = (strtotime($data_out) - strtotime($data_in)) / 86400;
            if ($dataFinal < 0) $dataFinal *= -1;
            $qnt_dias = $dataFinal == 0 ? 1 : $dataFinal;
            $qnt_dias = ceil($qnt_dias);

            // Correção: sem faixa correspondente o valor era um array e o PDF quebrava
            $valor = 0;
            foreach ($valorArray as $item) {
                if ($item['qtn'] == $qnt_dias) $valor = $item['qtn'] * $item['valor'];
            }
            $valorTotal = $valor;

            $linhas .= '<tr>
                            <td class="centro">' . date('d/m/Y H:i', strtotime($data_in)) . '</td>
                            <td class="centro">' . date('d/m/Y H:i', strtotime($data_out)) . '</td>
                            <td class="centro">' . (int) $qnt_dias . '</td>
                            <td class="num">R$ ' . number_format($valor, 2, ',', '.') . '</td>
                        </tr>';
        }
    }

    $html .= '
    <div class="secao">
        <div class="secao-titulo">Período e valor da locação</div>
        <table class="tabela">
            <thead><tr><th class="centro">Entrada</th><th class="centro">Saída</th><th class="centro">Dias</th><th class="num">Valor</th></tr></thead>
            <tbody>' . $linhas . '</tbody>
        </table>
        ' . ($valorTotal !== null ? '<p style="text-align:right; margin:8px 0 0;">Valor a pagar: <span class="total">R$ ' . number_format($valorTotal, 2, ',', '.') . '</span></p>' : '') . '
    </div>';

    // ----------------------------------------------------------------------
    // 4. Veículo substituto
    // ----------------------------------------------------------------------
    if ($sub) {
        $html .= '
        <div class="secao">
            <div class="secao-titulo">Veículo substituto</div>
            <div class="aviso">O veículo locado foi substituído durante o período.</div>
            <table class="tabela">
                <thead><tr><th>Placa</th><th>Modelo</th><th>Renavam</th><th>Categoria</th><th>Cor</th><th>Ano</th><th>Data</th><th>Hora</th></tr></thead>
                <tbody>
                    <tr>
                        <td><strong>' . pdf_e($sub['placa']) . '</strong></td>
                        <td>' . pdf_e($sub['modelo']) . '</td>
                        <td>' . pdf_v($sub['renavam']) . '</td>
                        <td>' . pdf_e($sub['categoria']) . '</td>
                        <td>' . pdf_v($sub['cor']) . '</td>
                        <td>' . pdf_v($sub['ano']) . '</td>
                        <td class="centro">' . date('d/m/Y', strtotime($sub['data'])) . '</td>
                        <td class="centro">' . date('H:i', strtotime($sub['hora'])) . '</td>
                    </tr>
                </tbody>
            </table>
        </div>';
    }

    // ----------------------------------------------------------------------
    // 5. Assinatura
    // ----------------------------------------------------------------------
    $html .= '
    <table class="assinatura">
        <tr>
            <td style="width:25%;"></td>
            <td>
                <div class="linha">André Máximo Braga Horácio - Maj PM<br><span class="cargo">Diretor de Transportes</span></div>
            </td>
            <td style="width:25%;"></td>
        </tr>
    </table>';

    pdf_enviar(pdf_documento('Relatório de locação eventual', 'Locação nº ' . $id_locacao_entrada, $html), 'Locacao_' . $id_locacao_entrada . '.pdf');
