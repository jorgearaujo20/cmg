<?php 

    ini_set("log_errors", 1);
    ini_set("error_log", __DIR__.'/../logs/erros.log'); // pasta logs precisa existir e ter permissão
    error_reporting(E_ALL);

    function registrarErro($mensagem) {
        $data = date("Y-m-d H:i:s");
        $log = "[{$data}] ERRO: {$mensagem}\n";
        file_put_contents(__DIR__.'/../logs/erros.log', $log, FILE_APPEND);
    }

    session_start(); 
    include_once __DIR__.'/../../config/config.php';
    include_once __DIR__.'/../../config/connect.php';
    include_once __DIR__.'/../../lib/lib_upload_file.php'; 
    include_once __DIR__.'/../componentes/selects/select.php'; 

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

         
    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? 'WHERE e.id_diretoria = 4 ORDER BY id DESC LIMIT 10' : 'WHERE e.nome LIKE "%'.$_GET['pesquisa'].'%" OR e.code LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,i.nome instituicao,
                                          p.sigla posto_grad 
                                   FROM efetivos e
                                          INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad
                                    $query");
            $dados['lista'] = '';            

            while($row = mysqli_fetch_assoc($sql)){

                $sql0 = mysqli_query($conn,"SELECT vencimento_cnh FROM efetivo_detalhes
                                            WHERE id_efetivo = '".$row['id']."'");
                    $habilitacao = '<strong><span class="text-warning">Não Informado</span></strong>';
                if(mysqli_num_rows($sql0) > 0){
                    $row0 = mysqli_fetch_assoc($sql0);
                    $date_current = strtotime(date('Y-m-d'));
                    $date_sistem = strtotime($row0['vencimento_cnh']);
                    $data_acres_30 = strtotime('+30 day',$date_sistem);

                    switch (true) {
                        case $data_acres_30 <= $date_current:
                            $habilitacao = '<strong><span class="text-danger">Vencida</span></strong>';
                            break;
                        case $data_acres_30 > $date_current:      
                                $dias = ($data_acres_30 - $date_current)/86400;
                            if($dias <= 30){
                                $dias;
                                $habilitacao = '<strong><span class="text-warning">Faltam '.$dias.' </span></strong>';
                              } else {
                                $habilitacao = '<strong><span class="text-success">Em dias</span></strong>';
                              }                                               
                            break;
                    }
                }

                $dados['lista'] .= '<tr>
                              <td class="d-none d-sm-table-cell">'.$row['code'].'</td>
                              <td class="d-none d-sm-table-cell">'.$row['posto_grad'].'</td>
                              <td>'.$row['instituicao'].' - '.$row['nome'].'</td>                              
                              <td>'.$habilitacao.'</td>
                              <td>
                                <a href="#" class="btn btn-infor btn-info btn-sm" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Detalhes usuário.">
                                    VISUALIZAR
                                </a>
                              </td>
                           </tr>';
            }

    }

    //####################################################
    if(isset($_GET['verificar-code-existente'])){

        $code = $_GET['code'];
        $dados = true;

        $sql = mysqli_query($conn,"SELECT code FROM efetivos
                                   WHERE code = '$code'");
          if(mysqli_num_rows($sql) <= 0){
            $dados = false;
          }
    }

    //Mudando a situação do usuário se ativo ou inativo
    if (isset($_GET['mudando-situacao-usuario'])) {
        header('Content-Type: application/json');

        $id_efetivo = (int) ($_GET['id'] ?? 0);
        $situacao   = strtoupper(trim($_GET['situacao'] ?? ''));

        // Mapeia texto → ID numérico (id_status / id_situacao)
        $mapa = [
            'ATIVO'    => 1,
            'INATIVO'  => 2,
            'IMPEDIDO' => 3,
        ];

        if ($id_efetivo <= 0 || !isset($mapa[$situacao])) {
            echo json_encode([
                'status' => 'error',
                'msg'    => 'Parâmetros inválidos.'
            ]);
            exit;
        }

        $id_status = $mapa[$situacao];

        $sql = "UPDATE acessos
                SET id_status = ?
                WHERE efetivo_id = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $id_status, $id_efetivo);
        $ok = mysqli_stmt_execute($stmt);

        echo json_encode([
            'status'    => $ok ? 'success' : 'error',
            'id_status' => $id_status,
            'situacao'  => $situacao,
            'msg'       => $ok ? 'Situação atualizada.' : 'Falha ao atualizar.'
        ]);
        exit;
    }

    //Preenchimento do select
    if(isset($_GET['select'])){

        $dados = ['instituicao'=>selectsId($conn,"instituicoes",1),
                  'posto_grad'=>selectsId($conn,"posto_grads",1),
                  'tela'=>selectsId($conn,"telas",1),
                  'tipo_acesso'=>selectsId($conn,"tipo_acessos",1),
                  'nivel_acesso'=>selectsId($conn,"nivel_acessos",1),
                  'diretoria'=>selectsId($conn,"diretorias",1)
                 ];
    }

    //Formulário de Novo usurio para mmanipulação do sistema em DIRTRANS   $2y$10$BFtqEPMXTABbBfCCRHA.V..8IWJXp5X/OrRXy1mMFdN0ZFrvlBFKi
    if(isset($_POST['form-cadastro-usuario'])){

        $code = $_POST['code']; 
        $diretoria = $_POST['diretoria'];
        $instituicao = $_POST['instituicao'];
        $nivel_acesso = $_POST['nivel_acesso'];
        $nome = strtoupper($_POST['nome']);
        $posto_grad = $_POST['posto_grad'];
        $tela = $_POST['tela'];
        $tipo_acesso = $_POST['tipo_acesso'];

        $sql = mysqli_query($conn,"INSERT INTO efetivos (code,id_instituicao,id_situacao,id_posto_grad,id_diretoria,nome)
                                   VALUES ('$code','$instituicao',1,'$posto_grad','$diretoria','$nome')");

        $id_efetivo = mysqli_insert_id($conn);

        mysqli_query($conn,"INSERT INTO acessos (efetivo_id,id_status,acesso,id_tipo_acesso,id_nivel_acesso,id_tela) 
                            VALUES ('$id_efetivo',1,0,'$tipo_acesso','$nivel_acesso','$tela')");

    }  

    //Visualizar dados do usuário no modal visualizar
    if(isset($_GET['visualizar-dados-usuario'])){

        $id_efetivo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,i.nome instituicao,
                                          p.sigla posto_grad 
                                   FROM efetivos e
                                          INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad
                                   WHERE e.id = '$id_efetivo'");
        $row = mysqli_fetch_assoc($sql);

        $sql1 = mysqli_query($conn,"SELECT t.nome tipo_acesso,n.nome nivel_acesso,te.nome tela,
                                           a.id_status
                                    FROM acessos a
                                         INNER JOIN tipo_acessos t ON t.id = a.id_tipo_acesso
                                         INNER JOIN nivel_acessos n ON n.id = a.id_nivel_acesso
                                         INNER JOIN telas te ON te.id = a.id_tela
                                    WHERE a.efetivo_id = '$id_efetivo'");
        $row1 = mysqli_fetch_assoc($sql1);

        $sql0 = mysqli_query($conn,"SELECT cpf,cnh,categoria,vencimento_cnh,telefone 
                                           FROM efetivo_detalhes
                                    WHERE id_efetivo = '".$row['id']."'");
        if(mysqli_num_rows($sql0) <= 0){
            $cpf = 'Não Informado';
            $cnh = 'Não Informado';
            $categoria = 'Não Informado';
            $validade = 'Não Informado';
            $telefone = 'Não Informado';
        }else{
            $row0 = mysqli_fetch_assoc($sql0);
            $cpf = $row0['cpf'];
            $cnh = $row0['cnh'];
            $categoria = $row0['categoria'];
            $validade = date('d/m/Y',strtotime($row0['vencimento_cnh']));
            $telefone = $row0['telefone'];
        }

        $sql_termo = mysqli_query($conn,"SELECT * FROM ciencia_abastecimentos
                                         WHERE id_efetivo = '$id_efetivo'");
            if(mysqli_num_rows($sql_termo) == 0){
                $termo = '<span class="text-warning">Aguardando Leitura do Termo.</span>';
            }else{
                $row_termo = mysqli_fetch_assoc($sql_termo);
                $termo = '<span class="text-success">Li e Concordei com Termo.</span> '.date('d/m/Y H:i',strtotime($row_termo['created']));                
            }
        
           switch ((int) $row1['id_status']) {
                    case 1:
                        $btn_situacao = '
                            <a href="#" class="btn btn-situacao" 
                            data-id="'.$row['id'].'" 
                            data-situacao="ATIVO" 
                            data-toggle="tooltip" data-placement="top" 
                            title="Usuário Ativo.">
                                <i class="fas fa-lock-open text-success"></i>
                            </a>';
                        break;

                    case 3:
                        $btn_situacao = '
                            <a href="#" class="btn btn-situacao" 
                            data-id="'.$row['id'].'" 
                            data-situacao="IMPEDIDO" 
                            data-toggle="tooltip" data-placement="top" 
                            title="Motorista IMPEDIDO de efetuar carga de veículo.">
                                <i class="fas fa-ban text-warning"></i>
                            </a>';
                        break;

                    case 2:
                    default:
                        $btn_situacao = '
                            <a href="#" class="btn btn-situacao" 
                            data-id="'.$row['id'].'" 
                            data-situacao="INATIVO" 
                            data-toggle="tooltip" data-placement="top" 
                            title="Usuário Inativo.">
                                <i class="fas fa-lock text-danger"></i>
                            </a>';
                        break;
                }

        $dados = '<ul class="list-unstyled">
                    <li><strong><span class="text-danger">Matrícula:</span></strong> '.$row['code'].'</li>
                    <li><strong><span class="text-danger">Instituição:</span></strong> '.$row['instituicao'].'</li>
                    <li><strong><span class="text-danger">Posto/Graduação:</span></strong> '.$row['posto_grad'].'</li>
                    <li><strong><span class="text-danger">Status:</span></strong> '.$row['situacao'].'</li>
                    <li><strong><span class="text-danger">Nome:</span></strong> '.$row['nome'].'</li>
                    <li><strong><span class="text-danger">Tipo Acesso:</span></strong> '.$row1['tipo_acesso'].'</li>
                    <li><strong><span class="text-danger">Nível Acesso:</span></strong> '.$row1['nivel_acesso'].'</li>
                    <li><strong><span class="text-danger">Tela Acesso:</span></strong> '.$row1['tela'].'</li>
                    <li><strong><span class="text-danger">CPF:</span></strong> '.$cpf.'</li>
                    <li><strong><span class="text-danger">CNH:</span></strong> '.$cnh.'</li>
                    <li><strong><span class="text-danger">Categoria:</span></strong> '.$categoria.'</li>
                    <li><strong><span class="text-danger">Validade CNH:</span></strong> '.$validade.'</li>
                    <li><strong><span class="text-danger">Telefone:</span></strong> '.$telefone.'</li>
                    <li><strong><span class="text-danger">Aceitação Termo:</span></strong> '.$termo.'</li>
                  </ul>
                  <div class="d-flex flex-row">
                      <a href="#" class="btn btn-reset-senha" data-id="'.$id_efetivo.'" data-toggle="tooltip" data-placement="top" title="Resetar senha usuário."><i class="fas fa-key text-info"></i></a>
                      <a href="#" class="btn btn-editar-usuario" data-id="'.$id_efetivo.'" data-toggle="tooltip" data-placement="top" title="Alterar usuário."><i class="fas fa-pencil-alt text-warning"></i></a>
                      <a href="#" class="btn btn-deletar-usuario" data-id="'.$id_efetivo.'" data-toggle="tooltip" data-placement="top" title="Excluir usuário."><i class="fas fa-trash text-danger"></i></a>'.$btn_situacao.'  
                  </div>';

    }

    //Resetar senha do usuario
    if(isset($_GET['resetar-senha-usuario'])){

        $id_efetivo = $_GET['id'];

        mysqli_query($conn,"UPDATE acessos SET
                                   acesso = 0
                            WHERE efetivo_id = '$id_efetivo'");

    }

    //Buscando dados do usuario para o modal de editar
    if(isset($_GET['editar-dados-usuario'])){

        $id_efetivo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT e.*,a.*,ed.cpf,ed.cnh,ed.categoria,ed.vencimento_cnh,ed.telefone
                                   FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                          LEFT JOIN efetivo_detalhes ed ON ed.id_efetivo = e.id
                                    WHERE e.id = '$id_efetivo'");
        $dados = mysqli_fetch_assoc($sql);

    }

    //Exclusão dos dados do usuário
    if(isset($_GET['excluir-dados-usuario'])){

        $id_efetivo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM efetivos WHERE id = '$id_efetivo'");
    }

    
//Formulário de editar usuario para mmanipulação do sistema em DIRTRANS
if(isset($_POST['form-editar-usuario'])){

    $id_efetivo = $_POST['id'];
    $code = $_POST['code'];
    $diretoria = $_POST['diretoria'];
    $instituicao = $_POST['instituicao'];
    $nivel_acesso = $_POST['nivel_acesso'];
    $posto_grad = $_POST['posto_grad'];
    $nome = strtoupper($_POST['nome']);
    $cpf = $_POST['cpf'];
    $cnh = $_POST['cnh'];
    $categoria = $_POST['categoria'];
    $validade = $_POST['validade'];
    $telefone = $_POST['telefone'];
    $tela = $_POST['tela'];
    $tipo_acesso = $_POST['tipo_acesso'];
    //$dados = $_POST;

    try {
        mysqli_query($conn,"UPDATE efetivos e INNER JOIN acessos a ON a.efetivo_id = e.id
                                              SET
                                    e.code = '$code',
                                    e.id_instituicao = '$instituicao',
                                    e.id_posto_grad = '$posto_grad',
                                    e.nome = '$nome',
                                    e.id_diretoria = '$diretoria',
                                    a.id_tipo_acesso = '$tipo_acesso',
                                    a.id_nivel_acesso = '$nivel_acesso',
                                    a.id_tela = '$tela'
                            WHERE e.id = '$id_efetivo'");
                
        $sql = mysqli_query($conn,"SELECT * FROM efetivo_detalhes
                                   WHERE id_efetivo = '$id_efetivo'");
            if(mysqli_num_rows($sql) <= 0){
                mysqli_query($conn,"INSERT INTO efetivo_detalhes (id_efetivo,cpf,cnh,categoria,vencimento_cnh,telefone)
                                        VALUES ('$id_efetivo','$cpf','$cnh','$categoria','$validade','$telefone')");
            }else{
                mysqli_query($conn,"UPDATE efetivo_detalhes SET
                                            cpf = '$cpf',
                                            cnh = '$cnh',
                                            categoria = '$categoria',
                                            vencimento_cnh = '$validade',
                                            telefone = '$telefone'
                                    WHERE id_efetivo = '$id_efetivo'");
            }
    } catch (Throwable $e) {
        registrarErro($e->getMessage());
        echo "Erro capturado e registrado.";
    }   
    
}

    echo json_encode($dados);
?>