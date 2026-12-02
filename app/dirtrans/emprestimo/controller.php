<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY id DESC' : 'WHERE nome LIKE "%'.$_GET['pesquisa'].'%"';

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
                    <li><strong><span class="text-danger">Veículos:</span></strong></li>
                    <table class="table">';
        
        $sql = mysqli_query($conn,"SELECT lev.id,v.placa,v.modelo,lev.created,lev.status 
                                   FROM lista_veiculo_emprestados lev
                                          INNER JOIN veiculos v ON v.id = lev.id_veiculo
                                   WHERE lev.id_local_emprestimo = '$id'
                                   ORDER BY lev.id DESC");
            $cont = 1;
        if(mysqli_num_rows($sql) <= 0){
            $dados .= 'Não Existe Veículo';
        }else{
            while($row = mysqli_fetch_assoc($sql)){

                /* $status = $row['status'] == 1 ? '<a href="#" class="btn-status" data-id="'.$row['id'].'" data-status="'.$row['status'].'" data-local="'.$id.'"><i class="fas fa-eye text-success"></i></a>' : '<a href="#" class="btn-status" data-id="'.$row['id'].'" data-status="'.$row['status'].'" data-local="'.$id.'"><i class="fas fa-eye-slash text-danger"></i></a>'; */

                $dados .= '<tr>
                             <td>'.$cont.' - </td>
                             <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                             <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                             <td>
                                <a href="#" class="btn btn-editar-veiculo" data-id="'.$row['id'].'" data-id_local="'.$id.'" data-emprestimo="'.date('Y-m-d',strtotime($row['created'])).'"><i class="fas fa-pencil-alt text-warning"></i></a>
                                <a href="#" class="btn btn-delete-veiculo" data-id="'.$row['id'].'"><i class="fas fa-trash text-danger"></i></a>
                             </td>
                           </tr>';
                $cont++;
            }
        }

        $dados .= '</table></ul>';
        
        $dados .= '<div class="d-flex flex-row">
                      <a href="#" class="btn btn-editar" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Alterar Secretária."><i class="fas fa-pencil-alt text-warning"></i></a>
                      <a href="#" class="btn btn-deletar" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Excluir Secretária."><i class="fas fa-trash text-danger"></i></a> 
                      <a href="#" class="btn btn-print" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Impressão do Emprestimo."><i class="fas fa-print text-info"></i></a> 
                      <a href="#" class="btn btn-inserir" data-id="'.$id.'" data-toggle="tooltip" data-placement="top" title="Inserir Veículo na lista."><i class="fas fa-car text-success"></i></a>
                  </div>';

    }

    //################################################
    if(isset($_GET['alterar-data-lista-emprestimo'])){
        $id_local_emprestimo = $_GET['id'];
        $data_emprestimo = $_GET['data'];
        
        mysqli_query($conn,"UPDATE lista_veiculo_emprestados SET
                                   created = '$data_emprestimo'
                            WHERE id = '$id_local_emprestimo'");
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

    //Busca de veículo para lista de pesquisa 
    if(isset($_GET['lista-veiculo-emprestimo'])){
        
        $sql = mysqli_query($conn,"SELECT * FROM veiculos
                                   WHERE placa LIKE '%".$_GET['pesquisa']."%'
                                   OR modelo LIKE '%".$_GET['pesquisa']."%'");
            $dados = '';
        while($row = mysqli_fetch_assoc($sql)){
            $sql1 = mysqli_query($conn,"SELECT * FROM lista_veiculo_emprestados
                                        WHERE id_veiculo = '".$row['id']."'
                                        AND status = 1");
                if(mysqli_num_rows($sql1) <= 0){
                    $dados .= '<li class="list-group-item" aria-current="true">
                                <a href="#" class="btn-veiculo-escolhido" data-id="'.$row['id'].'">'.$row['placa'].' '.$row['modelo'].'</a>
                            </li>';
                }else{
                    $dados .= '<li class="list-group-item" aria-current="true">
                                    <a href="#" class="text-danger">'.$row['placa'].' '.$row['modelo'].' EMPRESTADO</a>
                                </li>';
                }            
        }
    }

    //Mudadno o status do veículo empestado
    /* if(isset($_GET['mudar-status-veiculo-emprestado'])){
        $id_local_emprestimo = $_GET['id'];
        $status = $_GET['status'] == 1 ? 2 : 1;

        mysqli_query($conn,"UPDATE lista_veiculo_emprestados SET
                                   status = '$status'
                            WHERE id = '$id_local_emprestimo'");
    } */

    //Formulário de inserção de veículo do emprestimo
    if(isset($_POST['form-inserir-veiculo-emprestimo'])){
        $id_local_emprestimo = $_POST['id'];
        $id_veiculo = $_POST['id_veiculo'];
        
        mysqli_query($conn,"INSERT INTO lista_veiculo_emprestados (id_veiculo,id_local_emprestimo)
                                   VALUES ('$id_veiculo','$id_local_emprestimo')");
        
        $dados = $id_local_emprestimo;
    }

    //Deletando Veículo da local de emprestimo
    if(isset($_GET['delete-veiculo-local-emprestimo'])){
        $id_local_emprestimo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM lista_veiculo_emprestados WHERE id = '$id_local_emprestimo'");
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

    //#################################################################################
    if(isset($_GET['visao-geral-emprestimo'])){

        $sql = mysqli_query($conn,"SELECT COUNT(v.modelo) AS tot_modelo,v.modelo 
                                   FROM lista_veiculo_emprestados lve 
                                        INNER JOIN veiculos v ON v.id = lve.id_veiculo 
                                   GROUP BY v.modelo ORDER BY v.modelo");
            $dados['local'] = '';
            $dados['modelo'] = '';
            $soma_local = 0;
            $soma_modelo = 0;

            $sql0 = mysqli_query($conn,"SELECT COUNT(le.id) AS total,le.nome FROM lista_veiculo_emprestados lve 
                                              INNER JOIN local_emprestimos le ON le.id = lve.id_local_emprestimo
                                        GROUP BY le.id ORDER BY le.nome");
            while($row0 = mysqli_fetch_assoc($sql0)){       
                $soma_local += $row0['total'];
                $dados['local'] .= '<tr>
                                        <td class="text-center">'.$row0['nome'].'</td>
                                        <td class="text-center">'.$row0['total'].'</td>
                                    </tr>';
            }  
                $dados['local'] .= '<tr>
                                        <td></td>
                                        <td class="text-center">'.$soma_local.'</td>
                                    </tr>';

            while($row = mysqli_fetch_assoc($sql)){       
                $soma_modelo += $row['tot_modelo'];
                $dados['modelo'] .= '<tr>
                                        <td class="text-center">'.$row['modelo'].'</td>
                                        <td class="text-center">'.$row['tot_modelo'].'</td>
                                    </tr>';
            }  
               $dados['modelo'] .= '<tr>
                                        <td></td>
                                        <td class="text-center">'.$soma_modelo.'</td>
                                    </tr>';            

    }

    //##########################################################################################
    if(isset($_GET['lista-veiculos-emprestados'])){

        $query = empty($_GET['pesquisa']) ? '' : 'WHERE v.placa LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,le.nome 
                                   FROM lista_veiculo_emprestados lve
                                         INNER JOIN local_emprestimos le
                                               ON le.id = lve.id_local_emprestimo
                                         INNER JOIN veiculos v
                                               ON v.id = lve.id_veiculo
                                   $query");
            $dados = '';

        while($row = mysqli_fetch_assoc($sql)){

            $dados .= '<tr>
                          <td>'.$row['placa'].' '.$row['modelo'].'</td>
                          <td>'.$row['nome'].'</td>
                       </tr>'; 

        }

    }

    echo json_encode($dados);
?>