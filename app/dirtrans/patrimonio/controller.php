<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY id ASC' : 'WHERE nome LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT * FROM pertences $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $dados['lista'] .= '<tr>
                                  <td>'.$row['nome'].'</td>
                                  <td class="text-center">
                                    <a href="#" class="btn btn-info btn-visual" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Detalhes Patrimônio.">
                                          VISUALIZAR
                                     </a>
                                  </td>
                                </tr>';
        }

    }

    //Dados de visualizar patrimonio
    if(isset($_GET['visualizar-dados-patrimonio'])){

        $id_patrimonio = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM pertences WHERE id = '$id_patrimonio'");

        $row = mysqli_fetch_assoc($sql);

        $dados = '<ul class="list-unstyled">
                    <li><strong><span class="text-danger">Nome:</span></strong> '.$row['nome'].'</li>
                  </ul>
                  <div class="d-flex flex-row">
                      <a href="#" class="btn btn-editar-patrimonio" data-id="'.$id_patrimonio.'" data-toggle="tooltip" data-placement="top" title="Alterar patrimônio."><i class="fas fa-pencil-alt text-warning"></i></a>
                      <a href="#" class="btn btn-deletar-patrimonio" data-id="'.$id_patrimonio.'" data-toggle="tooltip" data-placement="top" title="Excluir patrimônio."><i class="fas fa-trash text-danger"></i></a>  
                  </div>';

    }

    //Buscar dados para o modal de edição dos dados
    if(isset($_GET['editar-dados-patrimonio'])){

        $id_patrimonio = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM pertences WHERE id = '$id_patrimonio'");

        $dados = mysqli_fetch_assoc($sql);

    }

    //Excluir dados da patrimonio do veículo
    if(isset($_GET['excluir-dados-patrimonio'])){

        $id_patrimonio = $_GET['id'];

            mysqli_query($conn,"DELETE FROM pertences WHERE id = '$id_patrimonio'");

    }

    //Formulário de cadastramento da patrimonio do veiculo
    if(isset($_POST['form-cadastro-patrimonio'])){

        $nome = strtoupper($_POST['nome']);

        mysqli_query($conn,"INSERT INTO pertences (nome) VALUES ('$nome')");

    }

    //Formulário de editamento da patrimonio do veiculo
    if(isset($_POST['form-editar-patrimonio'])){

        $id_patrimonio = $_POST['id'];
        $nome = strtoupper($_POST['nome']);

        mysqli_query($conn,"UPDATE pertences SET nome = '$nome' WHERE id = '$id_patrimonio'");

    }

    echo json_encode($dados);
?>