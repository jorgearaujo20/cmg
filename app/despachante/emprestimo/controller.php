<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY id DESC LIMIT 5' : 'WHERE nome LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT * FROM local_emprestimos $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $dados['lista'] .= '<tr>
                                  <td>'.$row['nome'].'</td>
                                  <td class="text-center">
                                    <a href="#" class="btn btn-info btn-visual" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Detalhes Empréstimo.">
                                          VISUALIZAR
                                     </a>
                                  </td>
                                </tr>';
        }

    }

    //Dados de visualizar patrimonio
    if(isset($_GET['visualizar-dados'])){

        $id = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM local_emprestimos WHERE id = '$id'");

        $row = mysqli_fetch_assoc($sql);

        $dados = '<ul class="list-unstyled">
                    <li><strong><span class="text-danger">Nome:</span></strong> '.$row['nome'].'</li>
                  </ul>
                  <div class="d-flex flex-row">
                      <a href="#" class="btn btn-editar" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Alterar patrimônio."><i class="fas fa-pencil-alt text-warning"></i></a>
                      <a href="#" class="btn btn-deletar" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Excluir patrimônio."><i class="fas fa-trash text-danger"></i></a>  
                  </div>';

    }

    //Buscar dados para o modal de edição dos dados
    if(isset($_GET['editar-dados'])){

        $id = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM local_emprestimos WHERE id = '$id'");

        $dados = mysqli_fetch_assoc($sql);

    }

    //Excluir dados da patrimonio do veículo
    if(isset($_GET['excluir-dados'])){

        $id = $_GET['id'];

            mysqli_query($conn,"DELETE FROM local_emprestimos WHERE id = '$id'");

    }

    //Formulário de cadastramento da patrimonio do veiculo
    if(isset($_POST['form-cadastro'])){

        $nome = strtoupper($_POST['nome']);

        mysqli_query($conn,"INSERT INTO local_emprestimos (nome) VALUES ('$nome')");

    }

    //Formulário de editamento da patrimonio do veiculo
    if(isset($_POST['form-editar'])){

        $id = $_POST['id'];
        $nome = strtoupper($_POST['nome']);

        mysqli_query($conn,"UPDATE local_emprestimos SET nome = '$nome' WHERE id = '$id'");

    }

    echo json_encode($dados);
?>