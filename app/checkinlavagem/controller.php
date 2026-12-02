<?php
session_start();
include_once __DIR__.'/../../config/config.php';
include_once __DIR__.'/../../config/connect.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
ini_set('display_errors', 0);
error_reporting(E_ALL);

$id_usuario = isset($_SESSION['ID']) ? (int)$_SESSION['ID'] : 0;

try {
    // =========================================================================
    // CASO DE USO 1: LISTAGEM DINÂMICA SUPORTANDO FILTRO CRONOLÓGICO DE DATAS
    // =========================================================================
    if (isset($_GET['lista'])) {
        $pesquisa   = isset($_GET['pesquisa']) ? trim((string)$_GET['pesquisa']) : '';
        $criterio   = isset($_GET['criterio']) ? trim((string)$_GET['criterio']) : 'geral';
        $data_inicio = isset($_GET['data_inicio']) ? trim((string)$_GET['data_inicio']) : '';
        $data_fim    = isset($_GET['data_fim']) ? trim((string)$_GET['data_fim']) : '';
        
        $dados = ['sucesso' => true, 'lista_pc' => '', 'lista_mobile' => '', 'btn_cadastro' => false];

        $sqlBase = "SELECT cl.id, cl.id_veiculo, cl.id_categoria, cl.created, v.placa, v.modelo, c.nome 
                    FROM checkin_lavagens cl
                    INNER JOIN veiculos v ON cl.id_veiculo = v.id
                    INNER JOIN categorias c ON cl.id_categoria = c.id";

        if($id_usuario == 1051) $dados['btn_cadastro'] = true;

        if ($criterio === 'datas') {
            // Converte e higieniza as datas injetando limites de horas para abranger o dia final completo
            $inicioFormatado = $data_inicio . " 00:00:00";
            $fimFormatado    = $data_fim . " 23:59:59";
            
            $sqlFinal = $sqlBase . " WHERE cl.created BETWEEN ? AND ? ORDER BY cl.created DESC";
            $stmt = mysqli_prepare($conn, $sqlFinal);
            mysqli_stmt_bind_param($stmt, "ss", $inicioFormatado, $fimFormatado);
        } else if ($pesquisa === '') {
            $sqlFinal = $sqlBase . " ORDER BY cl.created DESC LIMIT 20";
            $stmt = mysqli_prepare($conn, $sqlFinal);
        } else {
            $campoFiltro = match($criterio) {
                'placa'     => 'v.placa',
                'modelo'    => 'v.modelo',
                'categoria' => 'c.nome',
                default     => 'v.placa'
            };
            $sqlFinal = $sqlBase . " WHERE $campoFiltro LIKE ? ORDER BY cl.created DESC";
            $stmt = mysqli_prepare($conn, $sqlFinal);
            $like = "%{$pesquisa}%";
            mysqli_stmt_bind_param($stmt, "s", $like);
        }

        if ($stmt) {
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($res) === 0) {
                $dados['lista_pc'] = '<tr><td colspan="4" class="text-center text-muted">Nenhum check-in localizado.</td></tr>';
                $dados['lista_mobile'] = '<p class="text-center text-muted py-3">Nenhum check-in localizado.</p>';
            } else {
                while ($row = mysqli_fetch_assoc($res)) {
                    $dataReg = date('d/m/Y H:i', strtotime($row['created']));
                    
                    $dados['lista_pc'] .= '<tr class="align-middle">
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-uppercase">'.htmlspecialchars($row['placa']).'</span>
                                <small class="text-muted">'.htmlspecialchars($row['modelo']).'</small>
                            </div>
                        </td>
                        <td><span class="badge bg-light border text-dark">'.htmlspecialchars($row['nome']).'</span></td>
                        <td>'.$dataReg.'</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-modern-action btn-visual-checkin" data-id="'.$row['id'].'">
                                <i class="fas fa-eye"></i> DETALHES
                            </button>
                        </td>
                    </tr>';

                    $dados['lista_mobile'] .= '<div class="card-checkin-item animate__animated animate__fadeIn">
                        <div class="card-checkin-header">
                            <div>
                                <div class="card-checkin-title">'.htmlspecialchars($row['placa']).'</div>
                                <div class="card-checkin-subtitle">'.htmlspecialchars($row['modelo']).'</div>
                            </div>
                            <span class="badge bg-light border text-dark" style="font-size:11px;">'.htmlspecialchars($row['nome_categoria']).'</span>
                        </div>
                        <div class="card-checkin-meta">
                            <div><i class="far fa-clock text-muted mr-1"></i> '.$dataReg.'</div>
                            <div><i class="fas fa-fingerprint text-muted mr-1"></i> ID: #'.$row['id'].'</div>
                        </div>
                        <button type="button" class="btn btn-modern-action btn-visual-checkin" data-id="'.$row['id'].'">
                            <i class="fas fa-eye"></i> EXIBIR DETALHES
                        </button>
                    </div>';
                }
            }
            mysqli_stmt_close($stmt);
        }
        echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    // =========================================================================
    // ENDPOINT REATIVO: BUSCA DINÂMICA DE VEÍCULOS (LIVE SEARCH ENGINE)
    // =========================================================================
    if (isset($_GET['buscar_veiculos_live'])) {
        
        $termo = isset($_GET['termo']) ? trim((string)$_GET['termo']) : '';
        
        $resposta = ['sucesso' => true, 'resultados' => []];

        if (mb_strlen($termo, 'UTF-8') >= 2) {
            // Varre a tabela de veículos buscando trechos parciais de placa ou modelo
            $sql = "SELECT id, placa, modelo FROM veiculos WHERE (placa LIKE ? OR modelo LIKE ?) ORDER BY placa ASC LIMIT 8";
            $stmt = mysqli_prepare($conn, $sql);
            
            if ($stmt) {
                $param = "%{$termo}%";
                mysqli_stmt_bind_param($stmt, "ss", $param, $param);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                
                while ($row = mysqli_fetch_assoc($res)) {
                    $resposta['resultados'][] = [
                        'id'     => (int)$row['id'],
                        'placa'  => mb_strtoupper($row['placa'], 'UTF-8'),
                        'modelo' => mb_strtoupper($row['modelo'], 'UTF-8')
                    ];
                }
                mysqli_stmt_close($stmt);
            }
        }
        echo json_encode($resposta, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // =========================================================================
    // ENDPOINT REATIVO: COMPILADOR DE CATEGORIAS (DROPDOWN FEED ENGINE)
    // =========================================================================
    if (isset($_GET['buscar_categorias_dropdown'])) {
                
        $resposta = ['sucesso' => true, 'categorias' => []];
        
        $sql = "SELECT id, nome FROM categorias ORDER BY nome ASC";
        $res = mysqli_query($conn, $sql);
        
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $resposta['categorias'][] = [
                    'id'             => (int)$row['id'],
                    'nome_categoria' => htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8')
                ];
            }
        } else {
            $resposta['sucesso'] = false;
        }
        echo json_encode($resposta, JSON_UNESCAPED_UNICODE);
        exit;
    }
//###########################################################################################################################
    if (isset($_POST['salvar_novo_checkin'])) {

    $v = isset($_POST['id_veiculo']) ? (int)$_POST['id_veiculo'] : 0; 
    $c = isset($_POST['id_categoria']) ? (int)$_POST['id_categoria'] : 0;
    $id_efetivo = isset($_SESSION['ID']) ? (int)$_SESSION['ID'] : 0;    
    // Recebe e higieniza a data vinda do SweetAlert
    $data_checkin = isset($_POST['data_checkin']) ? trim($_POST['data_checkin']) : '';
    // Barreira defensiva ampliada: verifica também se a data foi enviada
    if ($v <= 0 || $c <= 0 || $id_efetivo <= 0 || empty($data_checkin)) {
        echo json_encode([
            'sucesso' => false, 
            'erro' => 'Sessão expirada, data vazia ou parâmetros inválidos. Por favor, verifique e tente novamente.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    // Query parametrizada com exatamente 4 colunas e 4 placeholders (?)
    $sql = "INSERT INTO checkin_lavagens (id_veiculo, id_categoria, id_efetivo, data) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) { 
        // CORREÇÃO APLICADA: "iiis" (inteiro, inteiro, inteiro, string) mapeando as 4 variáveis perfeitamente!
        mysqli_stmt_bind_param($stmt, "iiis", $v, $c, $id_efetivo, $data_checkin); 
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode([
                'sucesso' => true,
                'id_veiculo' => $v, 
                'id_categoria' => $c,
                'data' => $data_checkin
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'sucesso' => false, 
                'erro' => 'Erro na execução física do banco: ' . mysqli_stmt_error($stmt)
            ], JSON_UNESCAPED_UNICODE);
        }
        mysqli_stmt_close($stmt); 
    } else {
        echo json_encode([
            'sucesso' => false, 
            'erro' => 'Falha interna na preparação da query: ' . mysqli_error($conn)
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}
//###########################################################################################################################
    if (isset($_GET['detalhe_individual'])) {
        $id = (int)$_GET['id'];
        $sql = "SELECT cl.*, v.placa, v.modelo, c.nome, e.nome AS nome_efetivo, pg.sigla FROM checkin_lavagens cl 
                INNER JOIN veiculos v ON cl.id_veiculo = v.id 
                INNER JOIN categorias c ON cl.id_categoria = c.id 
                INNER JOIN efetivos e ON cl.id_efetivo = e.id
                INNER JOIN posto_grads pg ON e.id_posto_grad = pg.id
                WHERE cl.id = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id); 
            mysqli_stmt_execute($stmt);
            $r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            $r['data_criacao_formatada'] = date('d/m/Y', strtotime($r['data']));
            echo json_encode(['sucesso' => true, 'registro' => $r]); mysqli_stmt_close($stmt);
        }
        exit;
    }
//###########################################################################################################################
    if (isset($_POST['deletar_checkin'])) {
        $id = (int)$_POST['id'];
        $sql = "DELETE FROM checkin_lavagens WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) { mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt); }
        echo json_encode(['sucesso' => true]); exit;
    }
} catch (Exception $e) {
    http_response_code(200);
    echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
    exit;
}