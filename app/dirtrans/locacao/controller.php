<?php
    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

// ==============================================
// Helper functions (data access / business logic)
// ==============================================

/**
 * Returns the SQL for listing vehicles with unpaid locacoes,
 * along with parameters and types for prepared statement.
 *
 * @param string $pesquisa Search term (placa/modelo)
 * @param string $data_inicio Start date (Y-m-d)
 * @param string $data_termino End date (Y-m-d)
 * @return array ['sql' => string, 'params' => array, 'types' => string]
 */
function buildVehicleListQuery($pesquisa, $data_inicio, $data_termino)
{
    // Start with the core join to locacao_entrada_veiculos
    $sql = "SELECT v.id, v.placa, v.modelo, c.nome AS categoria, v.id_status 
            FROM veiculos v 
            INNER JOIN categorias c ON c.id = v.id_categoria
            INNER JOIN locacao_entrada_veiculos lev ON lev.id_veiculo = v.id";

    $conditions = ["v.id_tipo_patrimonio = 2"]; // fixed condition
    $params = [];
    $types = "";

    // 1. Search filter (placa or modelo)
    if (!empty($pesquisa)) {
        $conditions[] = "(v.placa LIKE ? OR v.modelo LIKE ?)";
        $term = "%$pesquisa%";
        $params[] = $term;
        $params[] = $term;
        $types .= "ss";
    }

    // 2. Date filter (period or current year)
    if (!empty($data_inicio) && !empty($data_termino)) {
        // Restrict to entries within the given period
        $conditions[] = "lev.data BETWEEN ? AND ?";
        $params[] = $data_inicio;
        $params[] = $data_termino;
        $types .= "ss";

        // Ensure we pick the latest entry inside that period
        $conditions[] = "lev.id = (
            SELECT MAX(id) 
            FROM locacao_entrada_veiculos lev2 
            WHERE lev2.id_veiculo = v.id 
              AND lev2.data BETWEEN ? AND ?
        )";
        $params[] = $data_inicio;
        $params[] = $data_termino;
        $types .= "ss";
    } else {
        // Default: current year
        $conditions[] = "YEAR(lev.created) = YEAR(CURDATE())";
        $conditions[] = "lev.id = (
            SELECT MAX(id) 
            FROM locacao_entrada_veiculos lev2 
            WHERE lev2.id_veiculo = v.id 
              AND YEAR(lev2.created) = YEAR(CURDATE())
        )";
    }

    // 3. Exclude vehicles whose latest locacao has already been paid
    // The subquery uses the same date logic to ensure we check the same record.
    $conditions[] = "NOT EXISTS (
        SELECT 1 
        FROM locacao_pagamentos lp 
        WHERE lp.id_locacao_entrada = lev.id
    )";

    // Combine conditions
    $sql .= " WHERE " . implode(" AND ", $conditions);
    $sql .= " GROUP BY v.id ORDER BY v.placa ASC LIMIT 10";

    return ['sql' => $sql, 'params' => $params, 'types' => $types];
}

/**
 * Returns HTML for a vehicle's locacao details (entrada/saida).
 * This function mirrors the original detalhesEntradaSaidaLocacao logic.
 *
 * @param mysqli $conn Database connection
 * @param int $id_veiculo Vehicle ID
 * @param string $data_inicio Start date (optional)
 * @param string $data_termino End date (optional)
 * @return string HTML block
 */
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

/**
 * Returns HTML for the vehicle list table.
 *
 * @param mysqli $conn Database connection
 * @param string $pesquisa Search term
 * @param string $data_inicio Start date
 * @param string $data_termino End date
 * @return string HTML table rows
 */
function renderVehicleList($conn, $pesquisa, $data_inicio, $data_termino)
{
    $query = buildVehicleListQuery($pesquisa, $data_inicio, $data_termino);
    $stmt = mysqli_prepare($conn, $query['sql']);
    if (!empty($query['params'])) {
        mysqli_stmt_bind_param($stmt, $query['types'], ...$query['params']);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 0) {
        return '<tr><td colspan="4" class="text-center text-danger"><br>Nenhuma locação pendente de pagamento encontrada para os critérios selecionados.<br><br></td></tr>';
    }

    $html = '';
    while ($row = mysqli_fetch_assoc($result)) {
        $disponibilidade = empregoVeiculo($conn, $row['id']);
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
    return $html;
}


//##################################################################################################################
//#######################################  METHOD GET ##############################################################
  if($_SERVER['REQUEST_METHOD'] === 'GET'){
    //####################################################
    if (isset($_GET['lista-veiculos'])) {
        $pesquisa = $_GET['pesquisa'] ?? '';
        $data_inicio = $_GET['data_inicio'] ?? '';
        $data_termino = $_GET['data_termino'] ?? '';

        $dados = renderVehicleList($conn, $pesquisa, $data_inicio, $data_termino);
    }

    /* if (isset($_GET['lista-veiculos'])) {
        $pesquisa = $_GET['pesquisa'] ?? '';
        $data_inicio = $_GET['data_inicio'] ?? '';
        $data_termino = $_GET['data_termino'] ?? '';

        $params = [];
        $types = "";

        // 1. Query Base com LEFT JOIN em pagamentos
        // Usamos o LEFT JOIN para tentar encontrar um pagamento. 
        // Se lp.id_locacao_entrada for NULL, significa que NÃO foi pago.
        $sql = "SELECT v.id, v.placa, v.modelo, c.nome AS categoria, v.id_status, lev.id as id_entrada
                FROM veiculos v 
                INNER JOIN categorias c ON c.id = v.id_categoria
                INNER JOIN locacao_entrada_veiculos lev ON lev.id_veiculo = v.id
                LEFT JOIN locacao_pagamentos lp ON lp.id_locacao_entrada = lev.id";

        // 2. Filtros de Regra de Negócio (Camada de Domínio)
        // Regra: Somente patrimônio 2 E onde o pagamento NÃO exista (IS NULL)
        $query_parts = ["v.id_tipo_patrimonio = 2", "lp.id_locacao_entrada IS NULL"];

        // 3. Filtro de Pesquisa (Placa/Modelo)
        if (!empty($pesquisa)) {
            $query_parts[] = "(v.placa LIKE ? OR v.modelo LIKE ?)";
            $term = "%$pesquisa%";
            array_push($params, $term, $term);
            $types .= "ss";
        }

        // 4. Lógica de Datas (Filtro Temporal)
        if (!empty($data_inicio) && !empty($data_termino)) {
            $query_parts[] = "lev.data BETWEEN ? AND ?";
            // Garante que pegamos a última entrada desse veículo no período
            $query_parts[] = "lev.id = (SELECT MAX(id) FROM locacao_entrada_veiculos WHERE id_veiculo = v.id AND data BETWEEN ? AND ?)";
            array_push($params, $data_inicio, $data_termino, $data_inicio, $data_termino);
            $types .= "ssss";
        } else {
            // Filtro para Ano Atual se datas não forem informadas
            $query_parts[] = "YEAR(lev.created) = YEAR(CURDATE())";
            $query_parts[] = "lev.id = (SELECT MAX(id) FROM locacao_entrada_veiculos WHERE id_veiculo = v.id AND YEAR(created) = YEAR(CURDATE()))";
        }

        // 5. Montagem Final da SQL (Ordenação e Agrupamento)
        $sql .= " WHERE " . implode(" AND ", $query_parts) . " GROUP BY v.id ORDER BY v.placa ASC LIMIT 10";

        // 6. Execução Segura (Prepared Statements)
        $stmt = mysqli_prepare($conn, $sql);
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // 7. Renderização da View (HTML)
        $html = '';
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // Chamada de funções de apoio (Serviços externos)
                $disponibilidade = empregoVeiculo($conn, $row['id']);                    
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
            $html = '<tr><td colspan="4" class="text-center text-danger"><br>Nenhum veículo com pagamento pendente encontrado.<br><br></td></tr>';
        }

        $dados = $html;
    } */

    /* if (isset($_GET['lista-veiculos'])) {
        $pesquisa = $_GET['pesquisa'] ?? '';
        $data_inicio = $_GET['data_inicio'] ?? '';
        $data_termino = $_GET['data_termino'] ?? '';

        // Centralizamos a query para evitar repetição (DRY)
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
                $query_parts[] = "YEAR(lev.created) = YEAR(CURDATE())";
                // Garante que pegamos apenas o registro mais recente do ano atual
                $query_parts[] = "lev.id = (SELECT MAX(id) FROM locacao_entrada_veiculos WHERE id_veiculo = v.id AND YEAR(created) = YEAR(CURDATE()))";
            }

            // 4. Agrupamento e Ordenação
            $sql .= " WHERE id_tipo_patrimonio = 2 AND " . implode(" AND ", $query_parts) . " GROUP BY v.id ORDER BY v.placa ASC LIMIT 10";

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

        $dados = $html;
    }*/ //==================================================


  }//#### FIM GET #########


//##################################################################################################################
//#######################################  METHOD POST #############################################################
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
  } 
     
//##################################################################################################################
/**
 * Função Auxiliar para detalhes do registro de entrada e saida da locação
 */    
   /* function detalhesEntradaSaidaLocacao($conn, $id_veiculo, $inicio, $fim) {
        $locadoraId = obterIdLocadora($conn, $id_veiculo);

        $sql = "SELECT lev.id, lev.data AS data_in, lev.hora AS hora_in, 
                    lsv.data AS data_out, lsv.hora AS hora_out 
                FROM locacao_entrada_veiculos lev
                LEFT JOIN locacao_saida_veiculos lsv ON lsv.id_locacao_entrada = lev.id
                WHERE lev.id_veiculo = ?";
        
        $params = [$id_veiculo];
        $types = "i";

        if (!empty($inicio) && !empty($fim)) {
            $sql .= " AND lev.data BETWEEN ? AND ?";
            array_push($params, $inicio, $fim);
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
                            <th>Data Entrada</th><th>Data Saída</th><th>Dias</th><th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>';

        $totalGeral = 0;

        while ($row = mysqli_fetch_assoc($result)) {
            // --- LÓGICA DE MISSÃO ATIVA ---
            $estaEmMissao = is_null($row['data_out']);
            
            // Se estiver em missão, usamos data e hora atuais para o cálculo
            $dataTerminoCalculo = $estaEmMissao ? date('Y-m-d') : $row['data_out'];
            $horaTerminoCalculo = $estaEmMissao ? date('H:i:s') : $row['hora_out'];

            // Cálculo de dias usando a data real ou a data atual (se em missão)
            $dias = calcularQuantidadeDias($row['data_in'], $row['hora_in'], $dataTerminoCalculo, $horaTerminoCalculo);
            
            $valorDiaria = obterValorDiaria($conn, $locadoraId, $dias);
            $totalFinanceiro = $dias * $valorDiaria;
            $totalGeral += $totalFinanceiro;

            // Formatação visual
            $dataEntradaFmt = date('d/m/Y', strtotime($row['data_in']));
            $dataSaidaFmt = $estaEmMissao 
                ? '<span style="color: #d39e00; font-weight: bold;">Em Missão</span>' 
                : date('d/m/Y', strtotime($row['data_out']));

            $table .= "<tr class='text-center small'>
                        <td>$dataEntradaFmt</td>
                        <td>$dataSaidaFmt</td>
                        <td>$dias</td>
                        <td>R$ " . number_format($totalFinanceiro, 2, ',', '.') . "</td>
                    </tr>";
        }

        $table .= "
                    </tbody>
                    <tfoot style='background-color: #eee;'>
                        <tr>
                            <td colspan='3' style='text-align: right;'><strong>TOTAL DO VEÍCULO:</strong></td>
                            <td class='text-center' style='color: #d39e00;'>
                                <strong>R$ " . number_format($totalGeral, 2, ',', '.') . "</strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>";

        return $table;
    } */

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

     echo json_encode($dados); 
?>