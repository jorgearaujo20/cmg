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

        $sql = mysqli_query($conn,"SELECT * FROM categorias $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $dados['lista'] .= '<tr>
                                  <td>'.$row['nome'].'</td>
                                  <td class="text-center">
                                    <a href="#" class="btn btn-info btn-visual" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Detalhes Categoria.">
                                          VISUALIZAR
                                     </a>
                                  </td>
                                </tr>';
        }

    }

    //Dados de visualizar categoria
    if(isset($_GET['visualizar-dados-categoria'])){

        $id_categoria = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM categorias WHERE id = '$id_categoria'");

        $row = mysqli_fetch_assoc($sql);

        $dados = '<ul class="list-unstyled">
                    <li><strong><span class="text-danger">Nome:</span></strong> '.$row['nome'].'</li>
                  </ul>
                  <div class="d-flex flex-row">
                      <a href="#" class="btn btn-editar-categoria" data-id="'.$id_categoria.'" data-toggle="tooltip" data-placement="top" title="Alterar Categoria."><i class="fas fa-pencil-alt text-warning"></i></a>
                      <a href="#" class="btn btn-deletar-categoria" data-id="'.$id_categoria.'" data-toggle="tooltip" data-placement="top" title="Excluir Categoria."><i class="fas fa-trash text-danger"></i></a>  
                  </div>';

    }

    //Buscar dados para o modal de edição dos dados
    if(isset($_GET['editar-dados-categoria'])){

        $id_categoria = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM categorias WHERE id = '$id_categoria'");

        $dados = mysqli_fetch_assoc($sql);

    }

    //Excluir dados da categoria do veículo
    if(isset($_GET['excluir-dados-categoria'])){

        $id_categoria = $_GET['id'];

            mysqli_query($conn,"DELETE FROM categorias WHERE id = '$id_categoria'");

    }

    //Formulário de cadastramento da categoria do veiculo
    if(isset($_POST['form-cadastro-categoria'])){

        $nome = strtoupper($_POST['nome']);

        mysqli_query($conn,"INSERT INTO categorias (nome) VALUES ('$nome')");

    }

    //Formulário de editamento da categoria do veiculo
    if(isset($_POST['form-editar-categoria'])){

        $id_categoria = $_POST['id'];
        $nome = strtoupper($_POST['nome']);

        mysqli_query($conn,"UPDATE categorias SET nome = '$nome' WHERE id = '$id_categoria'");

    }

    echo json_encode($dados);
?>