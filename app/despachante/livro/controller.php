<?php 

    session_start(); 
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php';
    include_once __DIR__.'/../../../lib/lib_upload_file.php'; 
    include_once __DIR__.'/../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];    

    //######################################################################################################################
    if (isset($_GET['lista'])) {
    
    $pesquisa = !empty($_GET['pesquisa']) ? $_GET['pesquisa'] : '';
    $dados['lista'] = '';

    // ==============================================================================
    // QUERY OTIMIZADA: Busca o livro, o chefe e verifica assinatura de uma só vez
    // ==============================================================================
    $sqlBase = "
        SELECT 
            lp.id, lp.numero, lp.created,
            e.nome AS chefe_nome, 
            pg.sigla AS chefe_sigla,
            (SELECT COUNT(id) FROM livro_assinatura_cmt lac WHERE lac.id_livro = lp.id) AS assinatura_cmt
        FROM livro_partes lp
        LEFT JOIN livro_efetivos le ON le.id_livro = lp.id AND le.tipo = 'Chefe de Operacoes'
        LEFT JOIN efetivos e ON e.id = le.id_efetivo
        LEFT JOIN posto_grads pg ON pg.id = e.id_posto_grad
    ";

    // Prepara a consulta com ou sem filtro de pesquisa
    if ($pesquisa !== '') {
        $sqlBase .= " WHERE lp.created = ? ORDER BY lp.id DESC";
        $stmt = mysqli_prepare($conn, $sqlBase);
        mysqli_stmt_bind_param($stmt, "s", $pesquisa);
    } else {
        $sqlBase .= " ORDER BY lp.id DESC LIMIT 20";
        $stmt = mysqli_prepare($conn, $sqlBase);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // ==============================================================================
    // RENDERIZAÇÃO DO HTML
    // ==============================================================================
    if (mysqli_num_rows($result) <= 0) {
        // Colspan="5" garante que a mensagem de erro ocupe a tabela toda de forma elegante
        $dados['lista'] .= '
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="fas fa-info-circle mr-2"></i> Nenhum Livro de Operações encontrado para esta data.
                </td>
            </tr>';
    } else {
        while ($row = mysqli_fetch_assoc($result)) {

            // Mantém a sua regra original: Só exibe se houver um Chefe de Operações vinculado
            if (!empty($row['chefe_sigla']) && !empty($row['chefe_nome'])) {

                // Status visual da assinatura
                if ($row['assinatura_cmt'] > 0) {
                    $assinatura = '<i class="fas fa-check-circle text-success" style="font-size: 1.2em;" title="Assinado pelo CMT"></i>';
                } else {
                    $assinatura = '<i class="fas fa-clock text-warning" style="font-size: 1.2em;" title="Aguardando Assinatura"></i>';
                }

                $numeroFormatado = $row['numero'];
                $dataFormatada = date('d/m/Y', strtotime($row['created']));

                $dados['lista'] .= '
                    <tr>
                        <td class="text-center font-weight-bold" style="color: #2c3e50;">' . $numeroFormatado . '</td>
                        <td class="text-left">' . $row['chefe_sigla'] . ' - ' . $row['chefe_nome'] . '</td>
                        <td class="text-center">' . $dataFormatada . '</td>
                        <td class="text-center">' . $assinatura . '</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-info shadow-sm btn-visualizar-livro" data-id="' . $row['id'] . '" style="border-radius: 5px; font-weight: 500;">
                                <i class="fas fa-eye mr-1"></i> Visualizar
                            </button>
                        </td>
                    </tr>';
            }
        }
    }
    
    mysqli_stmt_close($stmt);
}    

    //##########################################################################################################################
    if(isset($_GET['lista-efetivo'])){

        $query = empty($_GET['pesquisa']) ? "LIMIT 10" : "WHERE e.nome LIKE '%".$_GET['pesquisa']."%' OR e.code LIKE '%".$_GET['pesquisa']."%'";

        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla posto FROM efetivos e
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   $query");
               $dados['lista'] = '';

            if(mysqli_num_rows($sql) <= 0){
                $dados['lista'] .= '<li class="list-group-item text-danger">Lista Vazia</li>';
            }else{
                while($row = mysqli_fetch_assoc($sql)){
                    $dados['lista'] .= '<li class="list-group-item"><a href="#" class="btn-link-escolha-efetivo" data-id="'.$row['id'].'">'.$row['posto'].' '.$row['nome'].'</a></li>';
                }
            }

    }
    //############################################################
    if(isset($_GET['catch-number-book'])){

        $sql = mysqli_query($conn,"SELECT numero FROM livro_partes
                                   ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($sql) <= 0){
            $numero = 1;
        }else{
            $row = mysqli_fetch_assoc($sql);
            $numero = $row['numero'] + 1;
        }
        $dados = $numero;
    }
    //##############################################################
    if (isset($_POST['form-cadastro-livro'])) {

    $numero = $_POST['numero']; 
    $data = $_POST['data'];
    $frota_veiculo = $_POST['frota'];
    $passagem_servico = $_POST['passagem_servico'];

    // 1. Insere o Livro Principal
    $sql = "INSERT INTO livro_partes (numero, frota_veiculo, passagem_servico, id_chefe_operacao, created) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $numero, $frota_veiculo, $passagem_servico, $id_usuario_sistema, $data);
    mysqli_stmt_execute($stmt);
    
    $id_livro = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // 2. Insere os Efetivos (Se houver)
    if (!empty($_POST['id_chefe'])) {
        $sql_efetivo = "INSERT INTO livro_efetivos (id_livro, id_efetivo, tipo) VALUES (?, ?, ?)";
        $stmt_efe = mysqli_prepare($conn, $sql_efetivo);
        
        foreach ($_POST['id_chefe'] as $key => $tipo) {
            mysqli_stmt_bind_param($stmt_efe, "iis", $id_livro, $key, $tipo);
            mysqli_stmt_execute($stmt_efe);
        }
        mysqli_stmt_close($stmt_efe);
    }

    // 3. Insere os Materiais a Cargo (Os padrões + os que ele adicionar)
    if (!empty($_POST['material'])) {
        $sql_material = "INSERT INTO livro_material_cargas (id_livro, material) VALUES (?, ?)";
        $stmt_mat = mysqli_prepare($conn, $sql_material);
        
        foreach ($_POST['material'] as $material) {
            mysqli_stmt_bind_param($stmt_mat, "is", $id_livro, $material);
            mysqli_stmt_execute($stmt_mat);
        }
        mysqli_stmt_close($stmt_mat);
    }

    // 4. Insere as Ocorrências (Se houver)
    if (!empty($_POST['ocorrencia'])) {
        $sql_ocorrencia = "INSERT INTO livro_ocorrencias (id_livro, ocorrencia) VALUES (?, ?)";
        $stmt_oco = mysqli_prepare($conn, $sql_ocorrencia);
        
        foreach ($_POST['ocorrencia'] as $ocorrencia) {
            mysqli_stmt_bind_param($stmt_oco, "is", $id_livro, $ocorrencia);
            mysqli_stmt_execute($stmt_oco);
        }
        mysqli_stmt_close($stmt_oco);
    }
    
    // Retorna sucesso para o Axios
    echo json_encode(["status" => "success"]);
    exit;
} 
/**
 * Função para gerar o botão de assinatura apenas para usuários autorizados.
 */
function analisarUsuarioAssinatura($id_usuario) {
    // Array com os IDs dos únicos usuários autorizados (Comandantes/Diretores)
    $autorizados = [1,260, 151, 954];
    
    if (in_array($id_usuario, $autorizados)) {
        return '<button type="button" class="btn btn-info btn-block" id="btn-assinar-livro-parte" data-usuario="'.$id_usuario.'">
                    <i class="fas fa-pen-fancy"></i> Assinar Livro de Parte
                </button>';
    } 
    return '';
}

if (isset($_GET['visualizar-detalhes-livro'])) {
    $id_livro = mysqli_real_escape_string($conn, $_GET['id']);
    $dados = [];

    // 1. Busca os dados principais do Livro
    $sql = mysqli_query($conn, "SELECT * FROM livro_partes WHERE id = '$id_livro'");
    $row = mysqli_fetch_assoc($sql);
    
    if ($row) {
        $id_real_livro = $row['id'];
        
        // Permissão: Apenas o Chefe de Operação que criou ou o Admin pode editar
        $is_chefe = ($id_usuario_sistema == $row['id_chefe_operacao']);
        
        // Botões de ação isolados à direita
        $btn_frota = $is_chefe ? '<a href="#" class="btn-edit-frota text-warning p-1" data-id="'.$id_real_livro.'" title="Editar Frota"><i class="fas fa-pencil-alt"></i></a>' : '';
        $btn_passagem = $is_chefe ? '<a href="#" class="btn-edit-passagem float-right text-warning p-1" data-id="'.$id_real_livro.'" title="Editar Passagem"><i class="fas fa-pencil-alt"></i></a>' : '';
        
        $dados['livro'] = [
            'frota'     => '<li class="d-flex justify-content-between align-items-center"><span>' . $row['frota_veiculo'] . '</span> <div>' . $btn_frota . '</div></li>',
            'passagem'  => $btn_passagem . nl2br($row['passagem_servico']),
            'permissao' => $is_chefe,
            'data'      => date('d/m/Y', strtotime($row['created']))
        ];

        // 2. Loop de Efetivos (Ordenado por Hierarquia/Tipo)
        $sql1 = mysqli_query($conn, "SELECT le.id, le.tipo, e.nome, pg.sigla 
                                     FROM livro_efetivos le
                                     INNER JOIN efetivos e ON e.id = le.id_efetivo
                                     INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                     WHERE le.id_livro = '$id_real_livro'
                                     ORDER BY CASE 
                                        WHEN tipo = 'Chefe de Operacoes' THEN 1 
                                        WHEN tipo = 'Coordenador de Operacoes' THEN 2 
                                        WHEN tipo = 'Vistoriador' THEN 3 
                                        WHEN tipo = 'Auxiliar de Operacoes' THEN 4 
                                        WHEN tipo = 'Motorista 12h' THEN 5 
                                        WHEN tipo = 'Motorista 24h' THEN 6 
                                        ELSE 10 END");
        
        $dados['efetivo'] = '';
        while($row1 = mysqli_fetch_assoc($sql1)) {
            $btn_del = $is_chefe ? '<a href="#" class="btn-del-efetivo text-danger p-1 ml-2" data-id="'.$row1['id'].'"><i class="fas fa-trash-alt"></i></a>' : '';
            // Badge moderno para o tipo de serviço
            $badge_tipo = '<span class="badge badge-pill badge-light text-danger ml-2" style="border: 1px solid #fed7d7; font-weight: 600;">'.$row1['tipo'].'</span>';
            
            $dados['efetivo'] .= '<li class="d-flex justify-content-between align-items-center">
                                    <span><strong>'.$row1['sigla'].'</strong> - '.$row1['nome']. $badge_tipo .'</span>
                                    <div>'.$btn_del.'</div>
                                  </li>';
        }

        // 3. Loop de Materiais/Cargas
        $sql2 = mysqli_query($conn, "SELECT id, material FROM livro_material_cargas WHERE id_livro = '$id_real_livro'");
        $dados['material'] = '';
        while($row2 = mysqli_fetch_assoc($sql2)) {
                // Escapamos o HTML para garantir segurança contra XSS e evitar quebra de atributos caso haja aspas duplas no nome do material
                $nome_material = htmlspecialchars($row2['material'], ENT_QUOTES, 'UTF-8');
                $id_material   = $row2['id'];
                
                // Adicionamos o data-material ao botão de edição
                $btns = $is_chefe ? '<a href="#" class="btn-edit-material text-warning mr-2 p-1" data-id="'.$id_material.'" data-material="'.$nome_material.'"><i class="fas fa-pencil-alt"></i></a> <a href="#" class="btn-del-material text-danger p-1" data-id="'.$id_material.'"><i class="fas fa-trash-alt"></i></a>' : '';
                
                $dados['material'] .= '<li class="d-flex justify-content-between align-items-center">
                                        <span>'.$row2['material'].'</span>
                                        <div>'.$btns.'</div>
                                    </li>';
            }

        // 4. Loop de Ocorrências
        $sql3 = mysqli_query($conn, "SELECT id, ocorrencia FROM livro_ocorrencias WHERE id_livro = '$id_real_livro'");
        $dados['ocorrencia'] = '';
        while($row3 = mysqli_fetch_assoc($sql3)) {
            // Escapamos o HTML para garantir segurança contra XSS e evitar quebra de atributos caso haja aspas duplas no nome do ocorrencia
                $nome_ocorrencia = htmlspecialchars($row3['ocorrencia'], ENT_QUOTES, 'UTF-8');
                $id_ocorrencia   = $row3['id'];
                
                // Adicionamos o data-ocorrencia ao botão de edição
                $btns = $is_chefe ? '<a href="#" class="btn-edit-ocorrencia text-warning mr-2 p-1" data-id="'.$id_ocorrencia.'" data-ocorrencia="'.$nome_ocorrencia.'"><i class="fas fa-pencil-alt"></i></a> <a href="#" class="btn-del-ocorrencia text-danger p-1" data-id="'.$id_ocorrencia.'"><i class="fas fa-trash-alt"></i></a>' : '';
                
                $dados['ocorrencia'] .= '<li class="d-flex justify-content-between align-items-center">
                                        <span>'.$row3['ocorrencia'].'</span>
                                        <div>'.$btns.'</div>
                                    </li>';
        }

        // 5. Lógica de Assinatura do Comando
        $sql4 = mysqli_query($conn, "SELECT * FROM livro_assinatura_cmt WHERE id_livro = '$id_real_livro'");
        
        if (mysqli_num_rows($sql4) == 0) {
            $dados['btn_assinatura_html'] = analisarUsuarioAssinatura($id_usuario_sistema);
            // O HTML do Modal novo já tem a caixa verde clara, então mandamos só o texto limpo
            $dados['assinatura_cmt'] = '<span style="color: #d69e2e;"><i class="fas fa-clock mr-1"></i> Aguardando conferência e assinatura.</span>';
        } else {
            $row4 = mysqli_fetch_assoc($sql4);
            $sql5 = mysqli_query($conn, "SELECT e.nome, pg.sigla, i.nome as instituicao 
                                         FROM efetivos e
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                         INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                         WHERE e.id = '".$row4['id_cmt']."'");
            $row5 = mysqli_fetch_assoc($sql5);

            $dados['btn_assinatura_html'] = ''; 
            $dados['assinatura_cmt'] = '<i class="fas fa-check-circle mr-1"></i> Assinado por: <strong>'.$row5['sigla'].' '.$row5['instituicao'].' '.$row5['nome'].'</strong>';
        }
    }
    
    // Retorna o JSON para o frontend
    echo json_encode($dados);
    exit;
}
    //###################################################################################################################
    if (isset($_GET['assinar-livro-parte'])) {
        // 1. Sanitização e Validação básica
        $id_livro = (int)$_GET['id'];
        $id_cmt = (int)$id_usuario_sistema;

        if ($id_livro <= 0) {
            $dados = ['situacao' => false, 'mensagem' => 'ID do livro inválido.'];
        }

        try {
            // 2. Verificar se já está assinado (Evita duplicidade se clicar rápido duas vezes)
            $check = mysqli_query($conn, "SELECT id FROM livro_assinatura_cmt WHERE id_livro = '$id_livro'");
            if (mysqli_num_rows($check) > 0) {
                $dados = ['situacao' => false, 'mensagem' => 'Este livro já foi assinado anteriormente.'];
            }

            // 3. Inserção Segura com Prepared Statement
            $sql = "INSERT INTO livro_assinatura_cmt (id_livro, id_cmt, created) VALUES (?, ?, NOW())";
            $stmt = mysqli_prepare($conn, $sql);
            
            // "ii" significa que ambos os parâmetros são inteiros
            mysqli_stmt_bind_param($stmt, "ii", $id_livro, $id_cmt);
            $executou = mysqli_stmt_execute($stmt);

            // 4. Resposta estruturada para o Axios
            $dados = [
                'situacao' => $executou,
                'mensagem' => $executou ? 'Livro de Parte assinado com sucesso!' : 'Erro ao processar assinatura no banco.'
            ];

        } catch (Exception $e) {
            $dados = [
                'situacao' => false,
                'mensagem' => 'Erro interno: ' . $e->getMessage()
            ];
        }
    }
    /* if(isset($_GET['assinar-livro-parte'])){

        $id_livro = $_GET['id'];

        mysqli_query($conn,"INSERT INTO livro_assinatura_cmt (id_livro,id_cmt) VALUES ('$id_livro','$id_usuario_sistema')");

    } */

    //###############################################################################################
    if(isset($_GET['editar-texto-frota-livro'])){

        $id_livro = $_GET['id'];
        $texto = $_GET['texto']; 
        
        mysqli_query($conn,"UPDATE livro_partes SET frota_veiculo = '$texto' WHERE id = '$id_livro'");

        $dados = $id_livro;
    }
    //###############################################################################################
    if(isset($_GET['editar-texto-passagem-livro'])){

        $id_livro = $_GET['id'];
        $texto = $_GET['texto']; 
        
        mysqli_query($conn,"UPDATE livro_partes SET passagem_servico = '$texto' WHERE id = '$id_livro'");

        $dados = $id_livro;
    }

    //###############################################################################################
    if(isset($_GET['editar-texto-material-livro'])){

        $id_material = $_GET['id'];
        $texto = $_GET['texto']; 
        
        mysqli_query($conn,"UPDATE livro_material_cargas SET material = '$texto' WHERE id = '$id_material'");
    }

    //###############################################################################################
    if(isset($_GET['editar-texto-ocorrencia-livro'])){

        $id_ocorrencia = $_GET['id'];
        $texto = $_GET['texto']; 
        
        mysqli_query($conn,"UPDATE livro_ocorrencias SET ocorrencia = '$texto' WHERE id = '$id_ocorrencia'");
    }

    //##################################################################################################
    if(isset($_GET['buscar-pessoal-servico-modal-visual'])){

        $sql = mysqli_query($conn,"SELECT e.id,e.nome,pg.sigla FROM efetivos e
                                         INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE (e.code LIKE '%".$_GET['pesquisa']."%' OR e.nome LIKE '%".$_GET['pesquisa']."%')");
             $dados['lista'] = '';

            if(mysqli_num_rows($sql) <= 0){
                $dados['lista'] .= '<li class="list-group-item text-danger">Lista Vazia</li>';
            }else{
                while($row = mysqli_fetch_assoc($sql)){
                    $dados['lista'] .= '<li class="list-group-item"><a href="#" class="btn-pessoal-servico" data-id="'.$row['id'].'">'.$row['sigla'].' '.$row['nome'].'</a></li>';
                }
            }
    }

    //#######################################################################################################
    if(isset($_GET['inserindo-pessoal-servico'])){

        $id_livro = $_GET['id_livro'];
        $id_efetivo = $_GET['id_efetivo'];
        $tipo = $_GET['tipo'];

        mysqli_query($conn,"INSERT INTO livro_efetivos (id_livro,id_efetivo,tipo)
                                   VALUES ('$id_livro','$id_efetivo','$tipo')");

        $dados = $id_livro;
    }

    //#######################################################################################################
    if(isset($_GET['deletar-efetivo-modal-visual'])){

        $id_efetivo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM livro_efetivos WHERE id = '$id_efetivo'");
    }

    //#######################################################################################################
    if(isset($_GET['deletar-material-modal-visual'])){

        $id_material = $_GET['id'];

        mysqli_query($conn,"DELETE FROM livro_material_cargas WHERE id = '$id_material'");
    }

    //#######################################################################################################
    if(isset($_GET['deletar-ocorrencia-modal-visual'])){

        $id_ocorrencia = $_GET['id'];

        mysqli_query($conn,"DELETE FROM livro_ocorrencias WHERE id = '$id_ocorrencia'");
    }

    //##########################################################################################################
    if(isset($_GET['inserir-texto-material-livro'])){

        $id_livro = $_GET['id'];
        $texto = $_GET['texto'];

        mysqli_query($conn,"INSERT INTO livro_material_cargas (id_livro,material)
                                   VALUES ('$id_livro','$texto')");
    }

    //##########################################################################################################
    if(isset($_GET['inserir-texto-ocorrencia-livro'])){

        $id_livro = $_GET['id'];
        $texto = $_GET['texto'];

        mysqli_query($conn,"INSERT INTO livro_ocorrencias (id_livro,ocorrencia)
                                   VALUES ('$id_livro','$texto')");
    }


    echo json_encode($dados);

?>