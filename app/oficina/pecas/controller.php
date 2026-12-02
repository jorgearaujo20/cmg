<?php
    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

// Se for uma requisição GET simples (sem action), exibe a view principal
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        if (isset($_GET['lista-pecas'])) {
            $pesquisa = $_GET['pesquisa'] ?? '';
            $html = '';

            // 1. Construção da Query com Prepared Statements
            // Usamos um truque no SQL: se não houver pesquisa, o LIKE '%' traz tudo.
            $sql = "SELECT id, nome, quantidade, veiculo 
                    FROM pecas 
                    WHERE (nome LIKE ? OR veiculo LIKE ?) 
                    ORDER BY id DESC";

            $stmt = mysqli_prepare($conn, $sql);
            $termo = "%$pesquisa%"; // Adiciona os curingas para busca parcial
            mysqli_stmt_bind_param($stmt, "ss", $termo, $termo);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // 2. Preparação do Payload JSON para o botão
                    // Isso evita criar vários atributos data-id, data-nome, etc.
                    $payload = [
                        'id' => $row['id'],
                        'nome' => $row['nome'],
                        'veiculo'=>$row['veiculo'],
                        'quantidade'=>$row['quantidade']
                    ];
                    $jsonDados = htmlspecialchars(json_encode($payload), ENT_QUOTES, 'UTF-8');

                    // 3. Montagem do HTML (Template String)
                    $html .= "
                        <tr>
                            <td class='text-center'>{$row['nome']}</td>
                            <td class='text-center'>{$row['quantidade']}</td>
                            <td class='text-center'>{$row['veiculo']}</td>
                            <td class='text-center'>
                                <a href='#' class='btn btn-icon icon-left btn-primary btn-detalhes-peca' 
                                data-dados='{$jsonDados}'>
                                <i class='fas fa-eye'></i> Detalhes
                                </a>
                            </td>
                        </tr>";
                }
            } else {
                $html = '<tr><td colspan="4" class="text-center text-muted">Nenhuma peça encontrada.</td></tr>';
            }

            $dados['lista'] = $html;
        }
        //################################################################################################
        if (isset($_GET['excluir-peca'])) {
            header('Content-Type: application/json');

            $id = $_GET['id'] ?? null;

            $dados = [
                'situacao' => false,
                'mensagem' => 'Não foi possível excluir o registro.'
            ];

            try {
                // 1. Validação de segurança
                if (empty($id)) {
                    throw new Exception("ID da peça não fornecido.");
                }

                // 2. Prepared Statement (Proteção total contra SQL Injection)
                $sql  = "DELETE FROM pecas WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);

                if (!$stmt) {
                    throw new Exception("Erro interno ao preparar a exclusão.");
                }

                // "i" indica que o ID esperado é um Inteiro (Integer)
                mysqli_stmt_bind_param($stmt, "i", $id);

                if (mysqli_stmt_execute($stmt)) {
                    // Verifica se alguma linha foi realmente afetada (se o ID existia)
                    if (mysqli_stmt_affected_rows($stmt) > 0) {
                        $dados['situacao'] = true;
                        $dados['mensagem'] = "Peça removida com sucesso!";
                    } else {
                        throw new Exception("O registro já foi removido ou não existe.");
                    }
                } else {
                    throw new Exception("Erro de banco de dados ao tentar excluir.");
                }

            } catch (Exception $e) {
                $dados['mensagem'] = $e->getMessage();
            }
        }

    }//=====================================================================

// Se for uma requisição GET simples (sem action), exibe a view principal
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        if (isset($_POST['form-cad-peca'])) {
            // Definimos o cabeçalho para JSON (importante para o Axios ler corretamente)
            header('Content-Type: application/json');            
            // 1. Captura e sanitização (Princípio da Responsabilidade Única)
            $nome_peca = strtoupper(trim($_POST['nome'] ?? ''));
            $quantidade = strtoupper(trim($_POST['quantidade'] ?? ''));
            $veiculo    = strtoupper(trim($_POST['veiculo'] ?? ''));
                $dados = [
                    'situacao' => false,
                    'mensagem' => 'Ocorreu um erro inesperado.'
                ];
            try {
                // Validação básica
                if (empty($nome_peca) || empty($quantidade)) {
                    throw new Exception("Por favor, preencha os campos obrigatórios.");
                }
                // 2. Prepared Statement (Arquitetura Segura)
                $sql = "INSERT INTO pecas (nome, quantidade, veiculo) VALUES (?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);

                if (!$stmt) {
                    throw new Exception("Erro na preparação da consulta: " . mysqli_error($conn));
                }
                // "sss" indica que os 3 parâmetros são strings
                mysqli_stmt_bind_param($stmt, "sss", $nome_peca, $quantidade, $veiculo);

                if (mysqli_stmt_execute($stmt)) {
                    $dados['situacao'] = true;
                    $dados['mensagem'] = "Peça cadastrada com sucesso!";
                } else {
                    throw new Exception("Erro ao executar inserção.");
                }
            } catch (Exception $e) {
                $dados['mensagem'] = $e->getMessage();
            }
        }

        //##############################################################################################
        if (isset($_POST['form-edit-peca'])) {
            header('Content-Type: application/json');

            $id         = $_POST['id'] ?? null;
            $nome_peca  = strtoupper(trim($_POST['nome'] ?? ''));
            $quantidade = strtoupper(trim($_POST['quantidade'] ?? ''));
            $veiculo    = strtoupper(trim($_POST['veiculo'] ?? ''));

            $dados = [
                'situacao' => false,
                'mensagem' => 'Ocorreu um erro inesperado.'
            ];

            try {
                // 1. Validação de integridade
                if (empty($id)) {
                    throw new Exception("ID da peça não identificado.");
                }

                if (empty($nome_peca) || empty($quantidade)) {
                    throw new Exception("Por favor, preencha os campos obrigatórios.");
                }

                // 2. SQL com Placeholders (Removendo variáveis da string)
                $sql = "UPDATE pecas SET nome = ?, quantidade = ?, veiculo = ? WHERE id = ?";
                
                $stmt = mysqli_prepare($conn, $sql);
                if (!$stmt) {
                    throw new Exception("Erro interno na preparação da consulta.");
                }

                // 3. Bind Param: "sssi" -> nome(s), quantidade(s), veiculo(s), id(i)
                // A ordem aqui deve seguir EXATAMENTE a ordem das '?' no SQL acima.
                mysqli_stmt_bind_param($stmt, "sssi", $nome_peca, $quantidade, $veiculo, $id);

                if (mysqli_stmt_execute($stmt)) {
                    $dados['situacao'] = true;
                    $dados['mensagem'] = "Peça atualizada com sucesso!";
                } else {
                    throw new Exception("Não foi possível atualizar os dados no banco.");
                }

            } catch (Exception $e) {
                $dados['mensagem'] = $e->getMessage();
            }
        }

    }//======================================================================

    echo json_encode($dados);
?>