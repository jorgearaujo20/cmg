<?php
    session_start();
    include_once __DIR__.'/../../config/config.php';
    include_once __DIR__.'/../../config/connect.php';
    include_once __DIR__.'/../componentes/selects/select.php';
    include_once __DIR__.'/../../lib/lib_upload_file.php';
    include_once __DIR__.'/visualizacao_detalhes_veiculo.php';
    header('Content-Type: application/json');

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');
/**
 * Sub-módulo: Listagem e Regras de Negócio de Veículos
 * Diretrizes: Clean Code, PHP 8.1, Prevenção de SQL Injection, Resolução de Query N+1.
 */

    if (isset($_GET['lista'])) {
        // --- 1. FUNÇÕES DE DOMÍNIO (Domain Rules) ---
        /**
         * Determina o estado de disponibilidade do veículo com base nas regras de negócio.
         */
        $calcularDisponibilidade = function(int $idStatus, ?string $kmChegada): string {
            if ($idStatus !== 1) {
                return '<span class="badge bg-soft-danger text-danger font-weight-bold">Inativo</span>';
            }
            
            // Se houver registro de km e ele for explicitamente vazio ou nulo, significa que o veículo saiu e não retornou
            if ($kmChegada === '') {
                return '<span class="badge bg-soft-warning text-warning font-weight-bold">Indisponível</span>';
            }
            
            return '<span class="badge bg-soft-success text-success font-weight-bold">Disponível</span>';
        };

        // --- 2. CONSTRUÇÃO ARQUITETURAL DA QUERY (System Design / Performance) ---
        $pesquisa = trim($_GET['pesquisa'] ?? '');
        
        // Base da Query utilizando Subquery para resolver o problema N+1 de forma performática
        $sqlBase = "SELECT v.id, v.placa, v.modelo, c.nome AS categoria, p.nome AS patrimonio,
                        l.nome AS tipo_patrimonio, v.id_status, v.abastecimento,
                        (
                            SELECT km_chegada 
                            FROM km_veiculos 
                            WHERE id_veiculo = v.id 
                            ORDER BY id DESC LIMIT 1
                        ) AS ultimo_km_chegada
                    FROM veiculos v
                    INNER JOIN categorias c ON c.id = v.id_categoria
                    INNER JOIN pertences p ON p.id = v.id_pertence
                    INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio";

        // Proteção contra SQL Injection e tratamento de parâmetros
        if (empty($pesquisa)) {
            $sqlFinal = $sqlBase . " ORDER BY v.id DESC LIMIT 10";
            $stmt = mysqli_prepare($conn, $sqlFinal);
        } else {
            $sqlFinal = $sqlBase . " WHERE v.placa LIKE ? OR v.modelo LIKE ? OR c.nome LIKE ? OR l.nome LIKE ?";
            $stmt = mysqli_prepare($conn, $sqlFinal);
            
            $paramLike = "%{$pesquisa}%";
            mysqli_stmt_bind_param($stmt, "ssss", $paramLike, $paramLike, $paramLike, $paramLike);
        }

        // Execução segura
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $dados['lista'] = '';

        // --- 3. RENDERIZAÇÃO DA CAMADA DE APRESENTAÇÃO (Clean View) ---
        while ($row = mysqli_fetch_assoc($result)) {
            
            // Executa a regra de negócio isolada
            $disponibilidadeBadge = $calcularDisponibilidade((int)$row['id_status'], $row['ultimo_km_chegada']);

            // Sanitização de saída (XSS Prevention)
            $placa      = htmlspecialchars($row['placa'], ENT_QUOTES, 'UTF-8');
            $modelo     = htmlspecialchars($row['modelo'], ENT_QUOTES, 'UTF-8');
            $categoria  = htmlspecialchars($row['categoria'], ENT_QUOTES, 'UTF-8');
            $patrimonio = htmlspecialchars($row['patrimonio'] . ' - ' . $row['tipo_patrimonio'], ENT_QUOTES, 'UTF-8');
            $abastece   = htmlspecialchars($row['abastecimento'] ?? 'N/A', ENT_QUOTES, 'UTF-8');

            // Construção da Linha com UI/UX renovada (Ações compactas e elegantes)
            $dados['lista'] .= '
            <tr class="align-middle">
                <td class="font-weight-bold text-dark">'.$placa.'</td>
                <td>'.$modelo.'</td>
                <td class="d-none d-md-table-cell text-muted">'.$categoria.'</td>
                <td class="d-none d-md-table-cell">'.$patrimonio.'</td>
                <td class="d-none d-md-table-cell">'.$abastece.'</td>
                <td class="text-center">'.$disponibilidadeBadge.'</td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-light text-info btn-visual" data-id="'.$row['id'].'" title="Visualizar">
                            <i class="fas fa-eye"></i>
                        </button>                        
                    </div>
                </td>
            </tr>';
        }

        // Fechamento do Statement
        mysqli_stmt_close($stmt);
    }


    /* if(isset($_GET['lista'])){
        $query = empty($_GET['pesquisa']) ? 'ORDER BY v.id DESC LIMIT 10' : 'WHERE v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%" OR c.nome LIKE "%'.$_GET['pesquisa'].'%" OR l.nome LIKE "%'.$_GET['pesquisa'].'%"';


        $sql = mysqli_query($conn,"SELECT v.id,v.placa,v.modelo,c.nome categoria,p.nome patrimonio,
                                          l.nome tipo_patrimonio,v.id_status,v.abastecimento
                                   FROM veiculos v
                                          INNER JOIN categorias c ON c.id = v.id_categoria
                                          INNER JOIN pertences p ON p.id = v.id_pertence
                                          INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                   $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){ 

                $sql1 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos
                                            WHERE id_veiculo = '".$row['id']."'
                                            ORDER BY id DESC LIMIT 1");
                if(mysqli_num_rows($sql1) <= 0){
                    if($row['id_status'] == 1){
                        $disponibilidade = '<strong class="text-success">Ativo</strong>';
                    }else{
                        $disponibilidade = '<strong class="text-danger">Inativo</strong>';
                    }                    
                }else{
                    $row1 = mysqli_fetch_assoc($sql1);
                    
                    if($row['id_status'] == 1){
                        if($row1['km_chegada'] == ''){
                            $disponibilidade = '<strong class="text-danger">Indisponível</strong>';
                        }else{
                            $disponibilidade = '<strong class="text-success">Disponível</strong>';
                        }
                    }else{
                        $disponibilidade = '<strong class="text-danger">Inativo</strong>';
                    }
                    
                }

                $status = $row['id_status'] == 1 ? '<strong><span class="text-success">Ativo</span></strong>' : '<strong><span class="text-danger">Inativo</span></strong>';

            $dados['lista'] .= '<tr>
                                   <td>'.$row['placa'].'</td>
                                   <td>'.$row['modelo'].'</td>
                                   <td class="d-none d-md-table-cell">'.$row['categoria'].'</td>
                                   <td class="d-none d-md-table-cell">'.$row['patrimonio'].'-'.$row['tipo_patrimonio'].'</td>
                                   <td class="d-none d-md-table-cell">'.$row['abastecimento'].'</td>
                                   <td class="text-center">'.$disponibilidade.'</td>
                                   <td class="text-center">
                                      <a href="#" class="btn btn-visual btn-info" data-id="'.$row['id'].'">VISUALIZAR</a>
                                   </td>
                                </tr>';

           $dados['btn'] = '<a href="#" class="btn btn-editar btn-info" data-id="'.$row['id'].'"><i class="fas fas fa-pencil-alt text-warning"></i></a><a href="#" class="btn btn-excluir btn-info" data-id="'.$row['id'].'"><i class="fas fa-trash text-danger"></i></a><button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>';
        }
    } */

    //Função de permissão para acesso ao select
    function permissaoAll($conn,$id_usuario_sistema){
        $sql = mysqli_query($conn,"SELECT * FROM acessos
                                   WHERE efetivo_id = '$id_usuario_sistema'
                                   AND id_tela = 2");
        if(mysqli_num_rows($sql) > 0){
            return 1;
        }else{
            return 2;
        }
    }

    //Preechimento do select da marca e modelo dinamicamente
    if(isset($_GET['select_marca'])){

        $sql = mysqli_query($conn,"SELECT * FROM veiculo_marcas");
            $dados['marca'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['marca'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }
        //----------------------------------------------------------
        $sql = mysqli_query($conn,"SELECT * FROM veiculo_modelos");
            $dados['modelo'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['modelo'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }
    }
    //------------------------------------------------------
    if(isset($_GET['modelo-referencia'])){

        $sql = mysqli_query($conn,"SELECT * FROM veiculo_modelos
                                   WHERE id_marca = '".$_GET['id']."'");            
          if(mysqli_num_rows($sql) == 0){
            $dados = '<option selected>Sem Modelos</option>';
          }else{
                $dados = '<option selected>Selecione</option>';
            while($row = mysqli_fetch_assoc($sql)){
                $dados .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }
          }         
    }

    //Preenchimento do select
    if(isset($_GET['select'])){

        $dados = ['categoria'=>selectsId($conn,'categorias',1),
                  'patrimonio'=>selectsId($conn,'pertences',1),
                  'locadora'=>selectsId($conn,'locadoras',1)
                 ];
    }

    //Adicionando Modelo do Veículo 
    if(isset($_GET['adicionar-modelo-veiculo'])){

        mysqli_query($conn,"INSERT INTO veiculo_modelos (id_marca,nome)
                            VALUES ('".$_GET['id']."','".ucfirst(strtolower($_GET['modelo']))."')");

    }

    //Formulário de cadastramento de veiculo
    if(isset($_POST['form-adicionar-veiculo'])){

            // 1. Recebimento e Limpeza Básica
            $placaRaw = strtoupper($_POST['placa']);
            $placa = str_replace([" ", "-"], "", $placaRaw); // Remove espaços e traços da placa
            
            $marca = $_POST['marca'];
            $modelo = $_POST['modelo'];        
            $categoria = $_POST['categoria'];
            $patrimonio = $_POST['patrimonio'];
            $abastecimento = $_POST['abastecimento'];
            $renavam = $_POST['renavam'];
            $cor = strtoupper($_POST['cor']);
            $ano = $_POST['ano'];
            $cartao = $_POST['cartao'];
            $locadora = empty($_POST['locadora']) ? 0 : $_POST['locadora'];
            $tipo_patrimonio = empty($_POST['tipo_patrimonio']) ? 1 : $_POST['tipo_patrimonio'];

            // --- AJUSTE SOLICITADO: Validação de campos obrigatórios ---
            if (empty($placa) || empty($marca) || empty($modelo) || empty($abastecimento)) {
                $dados = ['sucesso' => false, 'erro' => 'Placa, Marca e Modelo são obrigatórios!'];
            } elseif (strlen($placa) != 7) {
                $dados = ['sucesso' => false, 'erro' => 'A placa deve conter exatamente 7 caracteres (Ex: ABC1234 ou ABC1D23).'];
            } else {                
                // 2. Busca Nome da Marca e Modelo (Prepared Statement)
                $stmtM = mysqli_prepare($conn, "SELECT ma.nome AS marca, mo.nome AS modelo 
                                                FROM veiculo_marcas ma 
                                                INNER JOIN veiculo_modelos mo ON ma.id = mo.id_marca 
                                                WHERE ma.id = ? AND mo.id = ?");
                mysqli_stmt_bind_param($stmtM, "ii", $marca, $modelo);
                mysqli_stmt_execute($stmtM);
                $resM = mysqli_stmt_get_result($stmtM);
                $rowM = mysqli_fetch_assoc($resM);
                
                if (!$rowM) {
                    $dados = ['sucesso' => false, 'erro' => 'Marca ou Modelo inválidos.'];
                } else {
                    $modelo_marca = strtoupper($rowM['marca'] . '/' . $rowM['modelo']);

                    // 3. Verifica se a placa já existe (Prepared Statement)
                    $stmtV = mysqli_prepare($conn, "SELECT id FROM veiculos WHERE placa = ?");
                    mysqli_stmt_bind_param($stmtV, "s", $placa);
                    mysqli_stmt_execute($stmtV);
                    $resV = mysqli_stmt_get_result($stmtV);

                    if (mysqli_num_rows($resV) > 0) {
                        $dados = ['sucesso' => false, 'erro' => 'Esta placa já está cadastrada!'];
                    } else {
                        
                        // 4. Lógica de Upload e Inserção
                        $nome_imagem = null;
                        $upload_ok = true;

                        if (!empty($_FILES['crlv']['name'])) {
                            $target_dir = 'crlv/' . $placa . '/';
                            if (upload($_FILES["crlv"], $target_dir, $_FILES['crlv']['name'])) {
                                $nome_imagem = $_FILES['crlv']['name'];
                            } else {
                                $upload_ok = false;
                                $dados = ['sucesso' => false, 'erro' => 'Falha ao enviar arquivo CRLV.'];
                            }
                        }

                        if ($upload_ok) {
                            $query = "INSERT INTO veiculos (placa, modelo, cor, id_pertence, id_tipo_patrimonio, locadora, id_categoria, abastecimento, ano, renavam, numero_cartao, imagem) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                            
                            $stmtI = mysqli_prepare($conn, $query);
                            // "sssiiiiissss" define os tipos: s=string, i=inteiro
                            mysqli_stmt_bind_param($stmtI, "sssiiiisssss", 
                                $placa, $modelo_marca, $cor, $patrimonio, $tipo_patrimonio, 
                                $locadora, $categoria, $abastecimento, $ano, $renavam, $cartao, $nome_imagem
                            );

                            if (mysqli_stmt_execute($stmtI)) {
                                $dados = ['sucesso' => true, 'id_veiculo' => mysqli_insert_id($conn)];
                            } else {
                                $dados = ['sucesso' => false, 'erro' => 'Erro ao salvar no banco: ' . mysqli_error($conn)];
                            }
                        }
                    }
                }
            }
        }   

    //Visualização de detalhes do veículo 
    if (isset($_GET['visualizar-detalhes-veiculo'])) {
        $id_veiculo = (int)$_GET['id']; // cast to int for safety

        // Fetch vehicle data
        $vehicle = getVehicleById($conn, $id_veiculo);
        if (!$vehicle) {
            // Handle error: vehicle not found
            $dados['lista'] = '<div class="alert alert-danger">Veículo não encontrado.</div>';
            $dados['btn'] = '';
            $dados['lista_deslocamento'] = '';
            // Output or return as needed
            // For simplicity, we just set and continue, but you might want to handle.
        } else {
            // Status button
            $statusData = getStatusButton($vehicle['id_status']);
            $btn_status = sprintf($statusData['btn'], $id_veiculo);
            $status = $statusData['status_text'];

            // Locacao info (only if tipo_patrimonio == 2)
            $abrir_locacao = '';
            $tipo_eventual = '';
            if ($vehicle['id_tipo_patrimonio'] == 2) {
                $locacaoInfo = getLocacaoInfo($conn, $id_veiculo, $vehicle['locadora']);
                $abrir_locacao = $locacaoInfo['abrir_locacao'];
                $tipo_eventual = $locacaoInfo['tipo_eventual'];
            }

            // Locadora info (if exists)
            $locadora = '';
            $locadoraData = getLocadoraById($conn, $vehicle['locadora']);
            if ($locadoraData) {
                $locadora = '<li><strong>Locadora:</strong> ' . $locadoraData['nome'] . ' ' . $locadoraData['numero_contrato'] . '</li>';
            }

            // Sinistro
            $sinistro = getSinistroHtml($conn, $id_veiculo);

            // Avaria
            $avaria = getAvariaHtml($conn, $id_veiculo);

            // CRLV
            $imagemCrlv = getCrlvHtml($vehicle);

            // Build main list
            $dados['lista'] = '<li><strong>Placa:</strong> ' . $vehicle['placa'] . '</li>
                            <li><strong>Marca/Modelo:</strong> ' . $vehicle['modelo'] . '</li>
                            <li><strong>Status:</strong> ' . $status . '</li>
                            <li><strong>Sinistro:</strong> ' . $sinistro . '</li>
                            <li><strong>PROBLEMA OU AVARIA:</strong></li>
                                ' . $avaria . '
                            <li><strong>Categoria:</strong> ' . $vehicle['categoria'] . '</li>
                            <li><strong>CRLV:</strong> ' . $imagemCrlv . '</li>
                            <li><strong>Patrimônio:</strong> ' . $vehicle['patrimonio'] . '</li>
                            <li><strong>Tipo Patrimônio:</strong> ' . $vehicle['tipo_patrimonio'] . '</li>
                            <li><strong>Abastecimento:</strong> ' . $vehicle['abastecimento'] . '</li>
                            ' . $locadora . '
                            <li><strong>Cor:</strong> ' . $vehicle['cor'] . '</li>
                            <li><strong>Renavam:</strong> ' . $vehicle['renavam'] . '</li>
                            <li><strong>Ano:</strong> ' . $vehicle['ano'] . '</li>
                            <li><strong>Nº Cartão:</strong> ' . $vehicle['numero_cartao'] . '</li>
                            ' . $abrir_locacao . '
                            ' . $tipo_eventual;

            // Action buttons
            $dados['btn'] = '<a href="#" class="text-warning btn-editar-veiculo btn" data-id="' . $id_veiculo . '"><i class="fas fas fa-pencil-alt"></i></a>
                            <a href="#" class="text-danger btn-delete-veiculo btn" data-id="' . $id_veiculo . '"><i class="fas fas fa-trash"></i></a>
                            ' . $btn_status . '
                            <a href="#" class="text-info btn-impressao-veiculo btn" data-id="' . $id_veiculo . '"><i class="fas fas fa-print"></i></a>';

            // Deslocamento list
            $dados['lista_deslocamento'] = getDeslocamentoHtml($conn, $id_veiculo);
        }
        // At this point, $dados is ready to be used (e.g., returned as JSON or rendered)
    }    

//##########################################################################################
if(isset($_GET['dados-saida-devolucao-veiculo'])){
    // 1. Segurança: Garantir que o ID seja um inteiro
    $id_km = (int)$_GET['id'];

    // 2. Busca os dados (Sempre use Prepared Statements se possível)
    $sql = mysqli_query($conn, "SELECT created, updated, km_saida, km_chegada FROM km_veiculos WHERE id = '$id_km'");
    $row = mysqli_fetch_assoc($sql);

    if ($row) {
        // --- PROCESSAMENTO DA SAÍDA ---
        $data_saida = '';
        $horario_saida = '';
        if (!empty($row['created'])) {
            $partes_saida = explode(' ', $row['created']);
            $data_saida = $partes_saida[0];
            $horario_saida = isset($partes_saida[1]) ? $partes_saida[1] : '';
        }

        // --- PROCESSAMENTO DA CHEGADA (Retorno) ---
        // System Design: Verificamos se há data de retorno ou se km_chegada foi preenchido
        $data_chegada = '';
        $horario_chegada = '';
        
        if (!empty($row['updated']) && $row['km_chegada'] !== null) {
            $partes_chegada = explode(' ', $row['updated']);
            $data_chegada = $partes_chegada[0];
            // O operador ternário abaixo evita o Warning da key 1
            $horario_chegada = isset($partes_chegada[1]) ? $partes_chegada[1] : '';
        }

        // 3. Montagem do Array de Resposta
        $dados = [
            'data_saida'      => $data_saida,
            'horario_saida'   => $horario_saida,
            'data_chegada'    => $data_chegada,
            'horario_chegada' => $horario_chegada,
            'km_saida'        => $row['km_saida'],
            'km_chegada'      => $row['km_chegada'],
            'em_transito'     => empty($data_chegada) // Flag útil para o Front-end
        ];
    } else {
        $dados = ['erro' => 'Registro não encontrado'];
    }
}

//##########################################################################################
    if (isset($_GET['editar-saida-devolucao-veiculo'])) {
        // 1. Identificação do Registro
        $id_km = (int)$_GET['id'];        
        // 2. Desmembramento do Array (Vindo do formValues do SweetAlert)
        // Ordem: 0:DataS, 1:HoraS, 2:DataC, 3:HoraC, 4:KmS, 5:KmC
        $dados_form = explode(',', $_GET['dados']);
        // --- Tratamento da Saída (Created) ---
        // --- TRATAMENTO DA SAÍDA (Criado) ---
        $created = null;
        // Verifica se a data (índice 0) e hora (índice 1) não estão vazias
        if (!empty($dados_form[0]) && !empty($dados_form[1])) {
            $data_s = trim($dados_form[0]);
            $hora_s = trim($dados_form[1]);
            
            // O navegador envia H:i (Ex: 14:30). Tentamos converter:
            $dtS = DateTime::createFromFormat('Y-m-d H:i', $data_s . ' ' . $hora_s);
            
            // Se falhar com H:i, tentamos com H:i:s (por segurança)
            if (!$dtS) {
                $dtS = DateTime::createFromFormat('Y-m-d H:i:s', $data_s . ' ' . $hora_s);
            }

            if ($dtS) {
                $created = $dtS->format('Y-m-d H:i:s');
            }
        }

        // --- TRATAMENTO DA CHEGADA (Atualizado) ---
        $updated = null;
        if (!empty($dados_form[2]) && !empty($dados_form[3])) {
            $data_c = trim($dados_form[2]);
            $hora_c = trim($dados_form[3]);
            
            $dtC = DateTime::createFromFormat('Y-m-d H:i', $data_c . ' ' . $hora_c);
            
            if (!$dtC) {
                $dtC = DateTime::createFromFormat('Y-m-d H:i:s', $data_c . ' ' . $hora_c);
            }

            if ($dtC) {
                $updated = $dtC->format('Y-m-d H:i:s');
            }
        }
        // --- Tratamento dos Quilômetros ---
        $km_saida = !empty($dados_form[4]) ? (float)$dados_form[4] : 0;
        // Se o KM de chegada for vazio ou string "null", gravamos como NULL no banco
        $km_chegada = (!empty($dados_form[5]) && $dados_form[5] !== 'null') ? (float)$dados_form[5] : null;
        // 3. Execução do Update com Prepared Statements (Segurança contra SQL Injection)
        $sql_update = "UPDATE km_veiculos SET 
                                km_saida = ?, 
                                km_chegada = ?, 
                                created = ?, 
                                updated = ? 
                        WHERE id = ?";        
        $stmt = mysqli_prepare($conn, $sql_update);        
        // d = double/float, s = string, i = integer
        mysqli_stmt_bind_param($stmt, "ddssi", $km_saida, $km_chegada, $created, $updated, $id_km);

        if (mysqli_stmt_execute($stmt)) {
            // Busca o id_veiculo para que o JQuery possa atualizar a tela de detalhes
            $sql_v = mysqli_query($conn, "SELECT id_veiculo FROM km_veiculos WHERE id = '$id_km'");
            $row_v = mysqli_fetch_assoc($sql_v);
            $dados = $row_v['id_veiculo'];
        } else {
            // Caso falhe a execução do SQL
            $dados = false;
        }
    }

//##########################################################################################
if(isset($_GET['excluir-locacao-entrada'])){

    $id_locacao_entrada = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT id_veiculo FROM locacao_entrada_veiculos
                               WHERE id = '$id_locacao_entrada'");
    $row = mysqli_fetch_assoc($sql);
    $dados = $row['id_veiculo'];

    mysqli_query($conn,"DELETE FROM locacao_entrada_veiculos WHERE id = '$id_locacao_entrada'");

}

//###########################################################################################
if(isset($_GET['delete-veiculo-substituto'])){

    $id_veiculo_locado = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT lev.id_veiculo FROM locacao_veiculo_substitutos lvs
                                      INNER JOIN locacao_entrada_veiculos lev
                                            ON lev.id = lvs.id_locacao
                               WHERE lvs.id = '$id_veiculo_locado'");
    $row = mysqli_fetch_assoc($sql);

    $dados = $row['id_veiculo'];

    mysqli_query($conn,"DELETE FROM locacao_veiculo_substitutos WHERE id = '$id_veiculo_locado'");
}

//############################################################################################
if(isset($_GET['busca-veiculo-substituto-locacao'])){
    $placa = $_GET['placa'];

    $sql = mysqli_query($conn,"SELECT * FROM veiculos
                               WHERE placa LIKE '%".$placa."%'");
        $dados = '';
      if(mysqli_num_rows($sql) <= 0){
        $dados .= '<a href="#" class="list-group-item list-group-item-action text-danger">Veículo não Encontrado!</a>';
      }else{
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<a href="#" class="list-group-item list-group-item-action btn-keep-veiculo" data-id="'.$row['id'].'">'.$row['placa'].' '.$row['modelo'].'</a>';
        }
      }
}

//###########################################################################################
if(isset($_POST['form-inserir-veiculo-substituto'])){

    $id_locacao = $_POST['id_locacao'];
    $id_veiculo = $_POST['id_veiculo'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    mysqli_query($conn,"INSERT INTO locacao_veiculo_substitutos (id_veiculo,id_locacao,data,hora)
                               VALUES ('$id_veiculo','$id_locacao','$data','$hora')");

    $sql = mysqli_query($conn,"SELECT id_veiculo FROM locacao_entrada_veiculos
                               WHERE id = '$id_locacao'");
    $row = mysqli_fetch_assoc($sql);
    $dados = $row['id_veiculo'];
}

//###########################################################################################
if(isset($_GET['editar-anexo-crlv'])){

    $id_veiculo = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT * FROM veiculos
                               WHERE id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    $dados = $row;
}

//############################################################################################
if(isset($_POST['form-imagem-crlv'])){

    $id_veiculo = $_POST['id'];
    
    $sql = mysqli_query($conn,"SELECT placa FROM veiculos
                               WHERE id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    $target_dir = 'crlv/'.$row['placa'].'/';

        if(upload($_FILES["crlv"], $target_dir, $_FILES['crlv']['name'])){
            mysqli_query($conn,"UPDATE veiculos SET 
                                       imagem =  '".$_FILES['crlv']['name']."'
                                WHERE id = '$id_veiculo'");
        }
}

//############################################################################################
if(isset($_POST['form-edit-imagem-crlv'])){

    $id_veiculo = $_POST['id'];
    
    $sql = mysqli_query($conn,"SELECT placa,imagem FROM veiculos
                               WHERE id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    $unlink = 'crlv/'.$row['placa'].'/'.$row['imagem'];
    if($unlink){
        unlink($unlink);
    }

    $target_dir = 'crlv/'.$row['placa'].'/';

        if(upload($_FILES["crlv"], $target_dir, $_FILES['crlv']['name'])){
            mysqli_query($conn,"UPDATE veiculos SET 
                                       imagem =  '".$_FILES['crlv']['name']."'
                                WHERE id = '$id_veiculo'");
        }
}

//#############################################################################################
if(isset($_POST['edita-so-locacao-entrada'])){

    $id = $_POST['id'];
    $data_in = $_POST['data'];
    $hora_in = $_POST['hora'];

        mysqli_query($conn,"UPDATE locacao_entrada_veiculos SET
                                    data = '$data_in',
                                    hora = '$hora_in'
                            WHERE id = '$id'");

        $sql = mysqli_query($conn,"SELECT id_veiculo FROM locacao_entrada_veiculos
                                   WHERE id = '$id'");
        $row = mysqli_fetch_assoc($sql);

        $dados = $row['id_veiculo'];
}

//#############################################################################################
if(isset($_GET['editar-dados-locacao-entrada'])){
    $id_locacao_entrada = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT id,data,hora FROM locacao_entrada_veiculos
                               WHERE id = '$id_locacao_entrada'");
    $row = mysqli_fetch_assoc($sql);

    $sql0 = mysqli_query($conn,"SELECT id,data,hora FROM locacao_saida_veiculos
                                WHERE id_locacao_entrada = '".$row['id']."'");
    $row0 = mysqli_fetch_assoc($sql0);

    $dados = ['id_in'=>$row['id'],
              'data_in'=>$row['data'],
              'hora_in'=>$row['hora'],
              'id_out'=>$row0['id'],
              'data_out'=>$row0['data'],
              'hora_out'=>$row0['hora']
             ];
}

//##############################################################################################
if(isset($_POST['form-editar-dados-locacao'])){

    $id_in = $_POST['id_locacao_entrada'];
    $id_out = $_POST['id_locacao_saida'];
    $data_in = $_POST['data_in'];
    $hora_in = $_POST['hora_in'];
    $data_out = $_POST['data_out'];
    $hora_out = $_POST['hora_out'];

    try {
        mysqli_query($conn,"UPDATE locacao_entrada_veiculos SET
                                    data = '$data_in',
                                    hora = '$hora_in'
                            WHERE id = '$id_in'");

        mysqli_query($conn,"UPDATE locacao_saida_veiculos SET
                                    data = '$data_out',
                                    hora = '$hora_out'
                            WHERE id = '$id_out'");  
                            
        $sql = mysqli_query($conn,"SELECT id_veiculo FROM locacao_entrada_veiculos
                                   WHERE id = '$id_in'");
        $row = mysqli_fetch_assoc($sql);
        $dados = $row['id_veiculo'];
    } catch (\Exception $e) {
        echo $e->getMessage();
    }

}

//Abrindo ficha de locação do veículo
if(isset($_GET['abrir-ficha-locacao'])){
    $id_veiculo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT v.id,v.id_tipo_patrimonio,l.nome FROM veiculos v
                                          INNER JOIN locadoras l ON l.id = v.locadora
                                   WHERE v.id = '$id_veiculo'");
        $row = mysqli_fetch_assoc($sql);

        $dados = $row['nome'];
}

//Formulário de inserção da ficha de loccação do veículo
if(isset($_POST['form-cadastrar-ficha-locacao'])){

    $id_veiculo = $_POST['id_veiculo'];
    $locadora = $_POST['locadora'];
    $data = $_POST['data'];
    $hora = $_POST['horario'];
    $km = $_POST['km'];
    $combustivel = $_POST['combustivel'];
    $observacao = $_POST['observacao'];
    $dados['msg'] = true;

    try {

        mysqli_query($conn,"INSERT INTO locacao_entrada_veiculos (id_veiculo,locadora,data,hora,km,combustivel,observacao,id_usuario_sistema) 
                                VALUES ('$id_veiculo','$locadora','$data','$hora','$km','$combustivel','$observacao','$id_usuario_sistema')");        
        
        $dados['id_veiculo'] = $id_veiculo;
    } catch (\Exception $e) {
       $dados['error'] = $e->getMessage();
    }
}

//##############################################################################################
if(isset($_GET['ativar-inativar-veiculo'])){

    $id_veiculo = $_GET['id'];
    $status = $_GET['status'];

    $status = $status == 'ATIVAR' ? 1 : 2;

    mysqli_query($conn,"UPDATE veiculos SET
                               id_status = '$status'
                        WHERE id = '$id_veiculo'");

}

//###############################################################################################
//Pegando o nome da locadora da entrada da ficha
if(isset($_GET['dados-locadora-veiculo-entrada'])){

    $id_locacao_entrada = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT id,locadora,data,hora,km FROM locacao_entrada_veiculos
                               WHERE id = '$id_locacao_entrada'");    
        $row = mysqli_fetch_assoc($sql);
        $dados = ['id'=>$row['id'],
                  'locadora'=>$row['locadora'],
                  'data'=>$row['data'],
                  'hora'=>$row['hora'],
                  'km'=>$row['km']
                ];    
}

//#############################################################################################
//Formulário de cadastro na devolução da ficha da locadora 
if(isset($_POST['form-devolucao-ficha-locacao'])){

        $id_locacao_entrada = $_POST['id_locacao_entrada'];
        $combustivel = $_POST['combustivel'];
        $data = $_POST['data'];
        $hora = $_POST['horario'];
        $km = $_POST['km'];
        $observacao = $_POST['observacao'];
        $checklist = empty($_POST['checklist']) ? '' : implode(",",$_POST['checklist']);
        $horario = $_POST['horario'];

        mysqli_query($conn,"INSERT INTO locacao_saida_veiculos (id_locacao_entrada,data,hora,km,combustivel,checklist,observacao,id_usuario_sistema)
                                   VALUES ('$id_locacao_entrada','$data','$hora','$km','$combustivel','$checklist','$observacao','$id_usuario_sistema')");

        $sql = mysqli_query($conn,"SELECT id_veiculo FROM locacao_entrada_veiculos
                                   WHERE id = '$id_locacao_entrada'");
        $row = mysqli_fetch_assoc($sql);

        mysqli_query($conn,"UPDATE veiculos SET
                                   id_status = 2
                            WHERE id = '".$row['id_veiculo']."'");

        mysqli_query($conn,"UPDATE locacao_entrada_veiculos SET
                                   devolucao = 1
                            WHERE id = '$id_locacao_entrada'");

}

//##############################################################################################
    function separarDadosVeiculo($string) {
        // 1. Separa a Marca do restante
        $partesBarra = explode('/', $string);
        $marca = trim($partesBarra[0]);
        $resto = trim($partesBarra[1] ?? '');

        // 2. Definimos os modelos que possuem hífen e NÃO devem ser separados
        $modelosComHifen = ['T-CROSS', 'COROLLA-CROSS', 'HB-20', 'FIAT-500'];
        
        $modelo = "";
        $descricao = "";

        // Verifica se o "resto" começa com algum dos modelos protegidos
        $encontrouProtegido = false;
        foreach ($modelosComHifen as $protegido) {
            if (stripos($resto, $protegido) === 0) {
                $modelo = $protegido;
                // Pega o que sobrou após o modelo protegido e o hífen que o segue
                $descricao = trim(substr($resto, strlen($protegido)));
                $descricao = ltrim($descricao, '- '); // Remove hífens ou espaços que sobraram no início
                $encontrouProtegido = true;
                break;
            }
        }

        // 3. Se não for um modelo protegido, separa pelo primeiro hífen encontrado
        if (!$encontrouProtegido) {
            if (strpos($resto, '-') !== false) {
                $partesHifen = explode('-', $resto, 2); // O '2' limita a separação apenas no primeiro hífen
                $modelo = trim($partesHifen[0]);
                $descricao = trim($partesHifen[1]);
            } else {
                $modelo = $resto;
                $descricao = "";
            }
        }

        return [
            'marca'  => $marca,
            'modelo' => $modelo,
            'descricao' => $descricao
        ];
    }
// --- TESTES ---

//$teste1 = separarDadosVeiculo("TOYOTA/COROLLA - G12");
// Resultado: [marca => TOYOTA, modelo => COROLLA, versao => G12]

//$teste2 = separarDadosVeiculo("VOLKSWAGEN/T-CROSS-DAE");
// Resultado: [marca => VOLKSWAGEN, modelo => T-CROSS, versao => DAE]

//$teste3 = separarDadosVeiculo("TOYOTA/COROLLA-CROSS-XRV");
// Resultado: [marca => TOYOTA, modelo => COROLLA-CROSS, versao => XRV]//
//###############################################################################################
    if (isset($_GET['editar-veiculo'])) {
        $id_veiculo = $_GET['id'];

        // 1. Busca os dados do veículo
        $stmt = mysqli_prepare($conn, "SELECT * FROM veiculos WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_veiculo);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        if ($row) {
            $modelo_completo = $row['modelo']; // Ex: "VOLKSWAGEN/T-CROSS-DAE" ou "TOYOTA/COROLLA - G12"

            // --- INÍCIO DA SEPARAÇÃO MARCA / MODELO / VERSÃO ---
            
            // 2. Separa a Marca do resto pela barra (/)
            $partesBarra = explode('/', $modelo_completo);
            $nome_marca  = trim($partesBarra[0] ?? '');
            $resto       = trim($partesBarra[1] ?? ''); // Ex: "T-CROSS-DAE" ou "COROLLA - G12"

            // 3. Define modelos que contém hífen e não devem ser "quebrados"
            $modelosComHifen = ['T-CROSS', 'COROLLA-CROSS', 'HB-20', 'FIAT-500','ZR-V'];
            
            $nome_modelo = "";
            $descricao      = "";
            $encontrouProtegido = false;

            foreach ($modelosComHifen as $protegido) {
                // Se o texto começa com um modelo da lista (independente de maiúscula/minúscula)
                if (stripos($resto, $protegido) === 0) {
                    $nome_modelo = $protegido;
                    // Pega o que sobrou após o nome do modelo
                    $sobra = trim(substr($resto, strlen($protegido)));
                    $descricao = ltrim($sobra, '- '); // Remove hífens ou espaços que sobraram no início
                    $encontrouProtegido = true;
                    break;
                }
            }

            // 4. Se não for um modelo da lista, separa pelo primeiro hífen ou espaço encontrado
            if (!$encontrouProtegido) {
                // Tenta separar por " - " (espaço hífen espaço) ou apenas "-"
                if (strpos($resto, '-') !== false) {
                    $partesHifen = explode('-', $resto, 2); // Limita a 2 partes
                    $nome_modelo = trim($partesHifen[0]);
                    $descricao      = trim($partesHifen[1]);
                } else {
                    $nome_modelo = $resto;
                    $descricao      = "";
                }
            }
            // --- FIM DA SEPARAÇÃO ---

            // 5. Busca o ID da Marca no Banco
            $id_marca = 0;
            if (!empty($nome_marca)) {
                $stmtM = mysqli_prepare($conn, "SELECT id FROM veiculo_marcas WHERE nome = ? LIMIT 1");
                mysqli_stmt_bind_param($stmtM, "s", $nome_marca);
                mysqli_stmt_execute($stmtM);
                $resM = mysqli_stmt_get_result($stmtM);
                if ($m = mysqli_fetch_assoc($resM)) {
                    $id_marca = $m['id'];
                }
            }

            // 6. Busca o ID do Modelo no Banco (usando o nome_modelo limpo)
            $id_modelo_db = 0;
            if (!empty($nome_modelo)) {
                $stmtMod = mysqli_prepare($conn, "SELECT id FROM veiculo_modelos WHERE nome = ? AND id_marca = ? LIMIT 1");
                mysqli_stmt_bind_param($stmtMod, "si", $nome_modelo, $id_marca);
                mysqli_stmt_execute($stmtMod);
                $resMod = mysqli_stmt_get_result($stmtMod);
                if ($mod = mysqli_fetch_assoc($resMod)) {
                    $id_modelo_db = $mod['id'];
                }
            }

            // 7. Retorno dos dados para o Modal
            $row['id_marca_veiculo']  = $id_marca;
            $row['id_modelo_veiculo'] = $id_modelo_db;
            $row['veiculo_descricao']    = $descricao; // Caso queira preencher um campo "Versão" no modal

            $dados = $row;
        }
    }
   /* if (isset($_GET['editar-veiculo'])) {
        $id_veiculo = $_GET['id'];

        // 1. Busca os dados do veículo
        $stmt = mysqli_prepare($conn, "SELECT * FROM veiculos WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_veiculo);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        if ($row) {
            // 2. Separa a string "MARCA/MODELO"
            // Exemplo: "TOYOTA/COROLLA" -> $partes[0] = "TOYOTA", $partes[1] = "COROLLA"
            $modelo_completo = $row['modelo'];
            $partes = explode('/', $modelo_completo);

            $nome_marca  = trim($partes[0] ?? '');
            $nome_modelo = trim($partes[1] ?? '');

            // 3. Busca o ID da Marca
            $id_marca = 0;
            if (!empty($nome_marca)) {
                $stmtM = mysqli_prepare($conn, "SELECT id FROM veiculo_marcas WHERE nome = ? LIMIT 1");
                mysqli_stmt_bind_param($stmtM, "s", $nome_marca);
                mysqli_stmt_execute($stmtM);
                $resM = mysqli_stmt_get_result($stmtM);
                if ($m = mysqli_fetch_assoc($resM)) {
                    $id_marca = $m['id'];
                }
            }

            // 4. Busca o ID do Modelo
            $id_modelo_db = 0;
            if (!empty($nome_modelo)) {
                $stmtMod = mysqli_prepare($conn, "SELECT id FROM veiculo_modelos WHERE nome = ? AND id_marca = ? LIMIT 1");
                mysqli_stmt_bind_param($stmtMod, "si", $nome_modelo, $id_marca);
                mysqli_stmt_execute($stmtMod);
                $resMod = mysqli_stmt_get_result($stmtMod);
                if ($mod = mysqli_fetch_assoc($resMod)) {
                    $id_modelo_db = $mod['id'];
                }
            }

            // 5. Adiciona os IDs encontrados ao array de retorno para o modal
            $row['id_marca_veiculo']  = $id_marca;
            $row['id_modelo_veiculo'] = $id_modelo_db;

            $dados = $row;
        }
    } */
    //Formulário de editar de veiculo    
   if (isset($_POST['form-editar-veiculo'])) { // Alterado o nome do gatilho
        // 1. Recebimento e Sanitização
        $id_veiculo = $_POST['id']; // ID obrigatório para o Update
        $placaRaw   = strtoupper($_POST['placa']);
        $placa      = str_replace([" ", "-"], "", $placaRaw);
        
        $marca           = $_POST['marca'];
        $modelo          = $_POST['modelo'];   
        $descricao       = strtoupper($_POST['descricao']);     
        $categoria       = $_POST['categoria'];
        $patrimonio      = $_POST['patrimonio'];
        $abastecimento   = $_POST['abastecimento'];
        $renavam         = $_POST['renavam'];
        $cor             = strtoupper($_POST['cor']);
        $ano             = $_POST['ano'];
        $cartao          = $_POST['cartao'];
        $locadora        = empty($_POST['locadora']) ? 0 : $_POST['locadora'];
        $tipo_patrimonio = empty($_POST['tipo_patrimonio']) ? 1 : $_POST['tipo_patrimonio'];

        // Validações básicas
        if (empty($id_veiculo) || empty($placa) || empty($marca) || empty($modelo)) {
            $dados = ['sucesso' => false, 'erro' => 'Campos obrigatórios ausentes!'];
        } elseif (strlen($placa) != 7) {
            $dados = ['sucesso' => false, 'erro' => 'A placa deve conter 7 caracteres.'];
        } else {            
            // 2. Busca Nome da Marca e Modelo para compor a string MARCA/MODELO
            $stmtM = mysqli_prepare($conn, "SELECT ma.nome AS marca, mo.nome AS modelo 
                                            FROM veiculo_marcas ma 
                                            INNER JOIN veiculo_modelos mo ON ma.id = mo.id_marca 
                                            WHERE ma.id = ? AND mo.id = ?");
            mysqli_stmt_bind_param($stmtM, "ii", $marca, $modelo);
            mysqli_stmt_execute($stmtM);
            $resM = mysqli_stmt_get_result($stmtM);
            $rowM = mysqli_fetch_assoc($resM);
            
            if (!$rowM) {
                $dados = ['sucesso' => false, 'erro' => 'Marca ou Modelo inválidos.'];
            } else {
                $modelo_marca = strtoupper($rowM['marca'] . '/' . $rowM['modelo']);

                if (!empty($descricao)) {
                    $modelo_marca .= ' - ' . $descricao;
                }
                // 3. Verifica se a placa já existe em OUTRO veículo (evita duplicidade no update)
                $stmtV = mysqli_prepare($conn, "SELECT id FROM veiculos WHERE placa = ? AND id <> ?");
                mysqli_stmt_bind_param($stmtV, "si", $placa, $id_veiculo);
                mysqli_stmt_execute($stmtV);
                $resV = mysqli_stmt_get_result($stmtV);

                if (mysqli_num_rows($resV) > 0) {
                    $dados = ['sucesso' => false, 'erro' => 'Esta placa já pertence a outro veículo!'];
                } else {
                    
                    // 4. Lógica de Upload (Mantendo a imagem antiga se não enviar nova)
                    $upload_ok = true;
                    $nome_imagem = $_POST['imagem_atual'] ?? null; // Campo hidden com o nome da imagem antiga                    

                    if ($upload_ok) {
                        // 5. QUERY DE UPDATE
                        $query = "UPDATE veiculos SET 
                                    placa = ?, 
                                    modelo = ?, 
                                    cor = ?, 
                                    id_pertence = ?, 
                                    id_tipo_patrimonio = ?, 
                                    locadora = ?, 
                                    id_categoria = ?, 
                                    abastecimento = ?, 
                                    ano = ?, 
                                    renavam = ?, 
                                    numero_cartao = ?
                                WHERE id = ?";
                        
                        $stmtU = mysqli_prepare($conn, $query);
                        // "sssiiiiissssi" -> s=string, i=inteiro (Note o "i" a mais no fim para o ID)
                        mysqli_stmt_bind_param($stmtU, "sssiiiissssi", 
                            $placa, $modelo_marca, $cor, $patrimonio, $tipo_patrimonio, 
                            $locadora, $categoria, $abastecimento, $ano, $renavam, $cartao,
                            $id_veiculo
                        );

                        if (mysqli_stmt_execute($stmtU)) {
                            $dados = ['sucesso' => true, 'mensagem' => 'Veículo atualizado com sucesso!', 'id_veiculo' => $id_veiculo];
                        } else {
                            $dados = ['sucesso' => false, 'erro' => 'Erro ao atualizar: ' . mysqli_error($conn)];
                        }
                    }
                }
            }
        }
    }

    //Excluir veiculo
    if(isset($_GET['excluir-veiculo'])){

        $id_veiculo = $_GET['id'];
        $dados = true;

        $sql = mysqli_query($conn,"SELECT id FROM km_veiculos
                                   WHERE id_veiculo = '$id_veiculo'");
            if(mysqli_num_rows($sql) <= 0){

                mysqli_query($conn,"DELETE FROM veiculos WHERE id = '$id_veiculo'");
             }else{

               $dados = false;
            }
    }

    ///Mudar status de veiculo
    if(isset($_GET['mudar-status-veiculo'])){

        $id_veiculo = $_GET['id'];

        $status = $_GET['status'] == 1 ? 2 : 1;

        mysqli_query($conn,"UPDATE veiculos SET
                                   id_status = '$status'
                            WHERE id = '$id_veiculo'");

    }

    //Detalhando relato de problema do veículo
if(isset($_GET['mostrar-relato-problema-veiculo'])){

    $id_km = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT * FROM descricao_problema_veiculos
                               WHERE id_km_veiculo = '$id_km'
                               AND situacao = 0");
        if(mysqli_num_rows($sql) <= 0){
            $dados = 'Sem Registro';
        }else{
            $row = mysqli_fetch_assoc($sql);
            $dados = date('d/m/Y',strtotime($row['created'])).' - '.$row['descricao'];
        }    
}

    //Inserir sinistro referente ao veículo
if(isset($_POST['form-sinistro-veiculo'])){

    $id_veiculo = $_POST['id_veiculo'];
    $id_km = $_POST['id_km'];
    $encaminhamento = $_POST['encaminhamento'];
    $observacao = $_POST['observacao'];

    $sql = mysqli_query($conn,"SELECT descricao FROM descricao_problema_veiculos
                               WHERE id_km_veiculo = '$id_km'");
    $row = mysqli_fetch_assoc($sql);
    $sinistro = $row['descricao'];

    mysqli_query($conn,"INSERT INTO sinistros (id_veiculo,id_km_veiculo,sinistro) 
                               VALUES ('$id_veiculo','$id_km','$sinistro')");

    $id_os_oficina = mysqli_insert_id($conn);

    $sql = mysqli_query($conn,"SELECT numero_os FROM ordem_servico_oficinas");
           if(mysqli_num_rows($sql) <= 0){
                $numero_os = 1;
           }else{
            $row = mysqli_fetch_assoc($sql);
                $numero_os = $row['numero_os'] + 1;
           }

    mysqli_query($conn,"INSERT INTO ordem_servico_oficinas (numero_os,id_sinistro,encaminhamento,observacao) 
                               VALUES ('$numero_os','$id_os_oficina','$encaminhamento','$observacao')");

    mysqli_query($conn,"UPDATE veiculos SET
                               id_status = 2
                        WHERE id = '$id_veiculo'");

    $dados = $id_os_oficina;
}    

//Abertura da ordem de serviço da oficina preenchida
    if(isset($_GET['abertura-os-ofinica'])){

        $id_os_oficina = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT oso.id,oso.numero_os,s.sinistro,e.nome efetivo,pg.nome grad,
                                          v.placa,v.modelo,oso.created,oso.encaminhamento,oso.observacao
                                   FROM ordem_servico_oficinas oso
                                          INNER JOIN sinistros s ON s.id = oso.id_sinistro
                                          INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
                                          INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                   WHERE s.id = '$id_os_oficina'");
        $row = mysqli_fetch_assoc($sql);

        $dados = $row;

    }

//Detalhes do sinistro do veículo
if(isset($_GET['detalhe-sinistro-veiculo'])){

    $id_veiculo = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT * FROM sinistros
                               WHERE id_veiculo = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);
    $sinistro = $row['sinistro'].' - '.date('d/m/Y',strtotime($row['created']));
    $dados = ['sinistro'=>$sinistro];

}

////Botão escolha de disponibilidade dos veículos
if(isset($_GET['disponibilidade-veiculo'])){

    $disponibilidade = $_GET['disponibilidade'];
    $totalVeiculos = 0; // Inicializa o contador

    $query = $disponibilidade == 1 ? 'AND kv.km_chegada IS NOT NULL AND kv.id_deslocamento <> 5' : 'AND kv.km_chegada IS NULL AND kv.id_deslocamento <> 5';

    $sql = mysqli_query($conn,"SELECT id_veiculo FROM km_veiculos kv 
                               WHERE kv.id = (SELECT MAX(kv2.id) 
                                               FROM km_veiculos kv2 
                                               WHERE kv2.id_veiculo = kv.id_veiculo) 
                               $query 
                               ORDER BY `id` DESC");
    
    $dados = ['lista'=>[],
              'total'=> null
             ];

    while($row = mysqli_fetch_assoc($sql)){
        $situacao = $disponibilidade == 1 ? 'Disponível':'Indisponível';
        $cor = $disponibilidade == 1 ? 'text-success':'text-danger';

        $sql1 = mysqli_query($conn,"SELECT placa,modelo FROM veiculos
                                    WHERE id = '".$row['id_veiculo']."'
                                    AND id_status = 1");

        if(mysqli_num_rows($sql1) > 0){ // Se encontrou o veículo
            $row1 = mysqli_fetch_assoc($sql1);
            $totalVeiculos++; // SOMA 1 AO TOTAL

            $veiculo = $row1['placa'].' - '.$row1['modelo'];
            $dados['lista'][] = ['id'=> $row['id_veiculo'],
                                 'veiculo'=>$veiculo,
                                 'situacao'=>$situacao,
                                 'cor'=>$cor
                                ];
        }
    }
    // Adiciona o total ao array de retorno
    $dados['total'] = $totalVeiculos; 
}

//#######################################################################################################
 if(isset($_GET['confirmacao-pagamento-locacao'])){

    $id_locacao_entrada = $_GET['id'];

    mysqli_query($conn,"INSERT INTO locacao_pagamentos (id_locacao_entrada) VALUES ('$id_locacao_entrada')");
                        
 }

 // =========================================================================
// MÓDULO: ANÁLISE DE PICO DE VEÍCULOS FORA DA BASE (VIA SWEETALERT/AXIOS)
// =========================================================================
if (isset($_GET['analise_pico']) && isset($_GET['data_inicio']) && isset($_GET['data_fim'])) {
    // Sanitiza as datas recebidas do front
    $data_inicio = mysqli_real_escape_string($conn, trim($_GET['data_inicio']));
    $data_fim    = mysqli_real_escape_string($conn, trim($_GET['data_fim']));

    if (empty($data_inicio) || empty($data_fim)) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'O período precisa ser informado corretamente.']);
        exit;
    }
    // A sua query adaptada para pesquisar o intervalo de datas flexível
    $sql = "SELECT 
                DATE(created) AS dia_com_mais_saidas_pendentes,
                COUNT(DISTINCT id_veiculo) AS quantidade_veiculos
            FROM km_veiculos
            WHERE DATE(created) BETWEEN '$data_inicio' AND '$data_fim'
              AND (DATE(updated) > DATE(created) OR updated IS NULL)
            GROUP BY DATE(created)
            ORDER BY quantidade_veiculos DESC
            LIMIT 1";

    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        $dados = mysqli_fetch_assoc($resultado);
        
        if ($dados) {
            // Formata a data e retorna sucesso
            $data_formatada = date('d/m/Y', strtotime($dados['dia_com_mais_saidas_pendentes']));
            
            echo json_encode([
                'status' => 'sucesso',
                'dia' => $data_formatada,
                'quantidade' => (int)$dados['quantidade_veiculos']
            ]);
        } else {
            // Caso não tenha nenhum veículo no pátio no período pesquisado
            echo json_encode([
                'status' => 'sucesso',
                'dia' => 'Sem Registros',
                'quantidade' => 0
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'erro', 
            'mensagem' => 'Erro interno na base de dados.'
        ]);
    }    
    // Mata a requisição aqui para não enviar HTML do restante do controller
    exit;
}

    echo json_encode($dados);
?>