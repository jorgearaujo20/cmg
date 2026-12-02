<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';
    include_once __DIR__ . '/_layout.php';

    $id_veiculo = (int) ($_GET['id'] ?? 0);
    $impressao  = $_GET['print'] ?? 2;   // 1 = completa (com deslocamentos) | 2 = simples

    $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,s.nome status,
                                      l.nome tipo_patrimonio
                               FROM veiculos v
                                      INNER JOIN categorias c ON c.id = v.id_categoria
                                      INNER JOIN pertences p ON p.id = v.id_pertence
                                      INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                      INNER JOIN status s ON s.id = v.id_status
                               WHERE v.id = '$id_veiculo'");
    $veiculo = mysqli_fetch_assoc($sql);

    if (!$veiculo) {
        http_response_code(404);
        exit('Veículo não encontrado.');
    }

    $id_tipo_patrimonio = $veiculo['id_tipo_patrimonio'];
    $locadora = (int) $veiculo['locadora'];

    //###################################################################################################
    function veiculoSubstituto($conn, $id_locacao_entrada){
        if (empty($id_locacao_entrada)) return '';
        $id_locacao_entrada = (int) $id_locacao_entrada;

        $sql = mysqli_query($conn,"SELECT lvs.id,lvs.data,lvs.hora,v.placa,v.modelo
                                   FROM locacao_veiculo_substitutos lvs
                                          INNER JOIN veiculos v ON v.id = lvs.id_veiculo
                                   WHERE lvs.id_locacao = '$id_locacao_entrada'");
        if (mysqli_num_rows($sql) <= 0) return '';

        $row = mysqli_fetch_assoc($sql);
        return '
        <div class="secao">
            <div class="secao-titulo">Veículo substituto</div>
            <div class="aviso">Este veículo precisou ser substituído durante a locação.</div>
            <table class="tabela">
                <thead><tr><th>Placa</th><th>Modelo</th><th>Data</th><th>Hora</th></tr></thead>
                <tbody>
                    <tr>
                        <td><strong>' . pdf_e($row['placa']) . '</strong></td>
                        <td>' . pdf_e($row['modelo']) . '</td>
                        <td>' . date('d/m/Y', strtotime($row['data'])) . '</td>
                        <td>' . date('H:i', strtotime($row['hora'])) . '</td>
                    </tr>
                </tbody>
            </table>
        </div>';
    }

    // ----------------------------------------------------------------------
    // 1. Dados do veículo
    // ----------------------------------------------------------------------
    $html = pdf_destaque($veiculo, pdf_selo_status($veiculo['id_status'], $veiculo['status']));

    $html .= '
    <div class="secao">
        <div class="secao-titulo">Dados do veículo</div>
        ' . pdf_campos([
            'Categoria'          => pdf_v($veiculo['categoria']),
            'Patrimônio'         => pdf_v($veiculo['patrimonio']),
            'Tipo de patrimônio' => pdf_v($veiculo['tipo_patrimonio']),
            'Situação'           => pdf_v($veiculo['status']),
            'Renavam'            => pdf_v($veiculo['renavam']),
            'Cor'                => pdf_v($veiculo['cor']),
            'Ano'                => pdf_v($veiculo['ano']),
            'Abastecimento'      => pdf_v($veiculo['abastecimento']),
        ]) . '
    </div>';

    // ----------------------------------------------------------------------
    // 2. Deslocamentos (somente impressão completa)
    // ----------------------------------------------------------------------
    if ($impressao == 1) {

        $sql = mysqli_query($conn,"SELECT id id_km,km_saida,km_chegada,created,updated,id_deslocamento
                                   FROM km_veiculos
                                   WHERE id_veiculo = '$id_veiculo'
                                   ORDER BY id DESC");

        $linhas = '';
        $i = 0;
        while ($row = mysqli_fetch_assoc($sql)) {

            $deslocamento = '';
            $missao = '';

            switch ($row['id_deslocamento']) {
                case 1:
                    $deslocamento = 'SERVIÇO ORDINÁRIO';
                    $sql0 = mysqli_query($conn,"SELECT d.nome diretoria FROM missao_motoristas mm
                                                    INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                                    INNER JOIN diretorias d ON d.id = e.id_diretoria
                                                    INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                WHERE km.id = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $missao = $row0['diretoria'] ?? '';
                    break;
                case 2:
                    $sql0 = mysqli_query($conn,"SELECT os.id,os.numero_ordem,os.created,c.nome cidade FROM missao_motoristas mm
                                                       INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                                                       INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                       INNER JOIN cidades c ON c.id = os.id_cidade
                                                WHERE mm.id_km_veiculo = '".$row['id_km']."' AND
                                                lmvo.id_veiculo = '$id_veiculo'");
                    if (mysqli_num_rows($sql0) <= 0) {
                        $deslocamento = 'ORDEM DE SERVIÇO';
                        $missao = 'ORDEM DE SERVIÇO';
                    } else {
                        $row0 = mysqli_fetch_assoc($sql0);
                        $deslocamento = 'ORDEM SERVIÇO DT/'.$row0['numero_ordem'].'/'.date('Y',strtotime($row0['created']));
                        $missao = strtoupper($row0['cidade']);
                    }
                    break;
                case 3:
                    $deslocamento = 'OFICINA';
                    $missao = 'MANUTENÇÃO';
                    break;
                case 4:
                    $sql0 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                WHERE id_km_veiculo = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $deslocamento = 'OUTROS';
                    $missao = $row0['observacao'] ?? '';
                    break;
                case 5:
                    $sql0 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                       INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                WHERE id_km_veiculo = '".$row['id_km']."'");
                    $deslocamento = 'EMPRÉSTIMO';
                    $missao = mysqli_num_rows($sql0) <= 0 ? 'EMPRÉSTIMO' : (mysqli_fetch_assoc($sql0)['nome'] ?? '');
                    break;
                case 6:
                    $deslocamento = 'LOCADORA';
                    $missao = 'MANUTENÇÃO';
                    break;
            }

            $sql_motorista = mysqli_query($conn,"SELECT e.nome efetivo,pg.sigla,e.code FROM missao_motoristas mm
                                                        INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                 WHERE mm.id_km_veiculo = '".$row['id_km']."'");
            $mot = mysqli_fetch_assoc($sql_motorista) ?: [];

            $aberto = $row['km_chegada'] == '';
            $kmChegada   = $aberto ? '<span class="aberto">Não entregue</span>' : pdf_e($row['km_chegada']);
            $dataChegada = $aberto ? '<span class="aberto">Não entregue</span>' : date('d/m/Y H:i', strtotime($row['updated']));

            $linhas .= '
                <tr' . ($i++ % 2 ? ' class="par"' : '') . '>
                    <td><strong>' . pdf_e($deslocamento) . '</strong><br><span class="muted">' . pdf_e($missao) . '</span></td>
                    <td>' . pdf_e(trim(($mot['sigla'] ?? '') . ' ' . ($mot['efetivo'] ?? ''))) . '</td>
                    <td class="centro">' . pdf_e($mot['code'] ?? '') . '</td>
                    <td class="num">' . pdf_e($row['km_saida']) . '</td>
                    <td class="centro">' . date('d/m/Y H:i', strtotime($row['created'])) . '</td>
                    <td class="num">' . $kmChegada . '</td>
                    <td class="centro">' . $dataChegada . '</td>
                </tr>';
        }

        $html .= '
        <div class="secao">
            <div class="secao-titulo">Histórico de deslocamentos (' . $i . ')</div>
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="width:24%;">Deslocamento / missão</th>
                        <th>Motorista</th>
                        <th class="centro">Matrícula</th>
                        <th class="num">KM saída</th>
                        <th class="centro">Data saída</th>
                        <th class="num">KM chegada</th>
                        <th class="centro">Data chegada</th>
                    </tr>
                </thead>
                <tbody>' . ($linhas !== '' ? $linhas : '<tr><td colspan="7" class="centro muted">Nenhum deslocamento registrado.</td></tr>') . '</tbody>
            </table>
        </div>';
    }

    // ----------------------------------------------------------------------
    // 3. Locação eventual
    // ----------------------------------------------------------------------
    if ($id_tipo_patrimonio == 2) {

        $sql0 = mysqli_query($conn,"SELECT * FROM locadoras WHERE id = '$locadora'");
        $loc = mysqli_fetch_assoc($sql0) ?: [];

        $html .= '
        <div class="secao">
            <div class="secao-titulo">Locação</div>
            ' . pdf_campos([
                'Locadora' => pdf_v($loc['nome'] ?? ''),
                'Contrato' => pdf_v($loc['numero_contrato'] ?? ''),
            ]) . '
        </div>';

        // Tabela de valores da locadora (mesma regra de antes)
        $valorArray = [];
        $sql3 = mysqli_query($conn,"SELECT * FROM locadora_valores WHERE id_locadora = '$locadora'");
        while ($row3 = mysqli_fetch_array($sql3)) {
            for ($n = $row3['de']; $n <= $row3['ate']; $n++) {
                $valorArray[] = ['qtn' => $n, 'valor' => $row3['valor']];
            }
        }

        $id_locacao_entrada = null;
        $linhas = '';
        $totalGeral = 0;
        $i = 0;

        $sql1 = mysqli_query($conn,"SELECT id,data,hora FROM locacao_entrada_veiculos
                                    WHERE id_veiculo = '$id_veiculo'
                                    ORDER BY id DESC");
        while ($row1 = mysqli_fetch_assoc($sql1)) {

            $id_locacao_entrada = $row1['id'];
            $data_in = $row1['data'] . ' ' . $row1['hora'];

            $sql2 = mysqli_query($conn,"SELECT data,hora FROM locacao_saida_veiculos
                                        WHERE id_locacao_entrada = '".$row1['id']."'");
            $classe = $i++ % 2 ? ' class="par"' : '';

            if (mysqli_num_rows($sql2) <= 0) {
                $linhas .= '<tr' . $classe . '>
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
                $totalGeral += $valor;

                $linhas .= '<tr' . $classe . '>
                                <td class="centro">' . date('d/m/Y H:i', strtotime($data_in)) . '</td>
                                <td class="centro">' . date('d/m/Y H:i', strtotime($data_out)) . '</td>
                                <td class="centro">' . (int) $qnt_dias . '</td>
                                <td class="num">R$ ' . number_format($valor, 2, ',', '.') . '</td>
                            </tr>';
            }
        }

        if ($linhas !== '') {
            $html .= '
            <div class="secao">
                <div class="secao-titulo">Períodos de locação</div>
                <table class="tabela">
                    <thead><tr><th class="centro">Entrada</th><th class="centro">Saída</th><th class="centro">Dias</th><th class="num">Valor</th></tr></thead>
                    <tbody>' . $linhas . '</tbody>
                    <tfoot><tr><td colspan="3" style="text-align:right;">Total das locações encerradas</td><td class="num">R$ ' . number_format($totalGeral, 2, ',', '.') . '</td></tr></tfoot>
                </table>
            </div>';
        }

        $html .= veiculoSubstituto($conn, $id_locacao_entrada);
    }

    $titulo = $impressao == 1 ? 'Relatório completo do veículo' : 'Ficha do veículo';
    pdf_enviar(pdf_documento($titulo, 'Placa ' . $veiculo['placa'], $html), 'Veiculo_' . $veiculo['placa'] . '.pdf');
