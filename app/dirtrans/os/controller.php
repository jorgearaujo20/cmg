<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista'])){
        
        $query = empty($_GET['pesquisa']) ? 'ORDER BY id DESC LIMIT 5' : 'WHERE numero_ordem LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT * FROM ordem_servico_missoes $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $dados['lista'] .= '<tr>
                                  <td>'.$row['numero_ordem'].'</td>
                                  <td>'.$row['solicitante'].'</td>
                                  <td>'.date('d/m/Y',strtotime($row['data_inicio'])).'</td>
                                  <td class="text-center">
                                    <a href="#" class="btn btn-info btn-visual" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Detalhes O.S.">
                                          VISUALIZAR
                                     </a>
                                  </td>
                                </tr>';
        }

    }

    //Dados de visualizar patrimonio
    if(isset($_GET['visualizar-dados'])){

        $id = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM ordem_servico_missoes WHERE id = '$id'");

        $row1 = mysqli_fetch_assoc($sql);

        $dados['os'] = $row1;

        $sql = mysqli_query($conn,"SELECT v.modelo,v.placa,m.nome missao,m.id
                                   FROM lista_missao_veiculos lmv
                                          INNER JOIN missoes m ON m.id = lmv.id_missao
                                          INNER JOIN veiculos v ON v.id = lmv.id_veiculo
                                   WHERE lmv.id_missao = '".$row1['id_missao']."'");

            $dados['veiculo'] = '';

        while($row = mysqli_fetch_assoc($sql)){
           
            $dados['veiculo'] .= '<tr>
                                     <td class="text-center">'.$row['missao'].'</td>
                                     <td class="text-center">'.$row['modelo'].'</td>
                                     <td class="text-center">'.$row['placa'].'</td>
                                  </tr>';

        }

        $dados['btn'] = '<a href="#" class="btn-excluir" data-id="'.$id.'"><i class="fas fa-trash text-danger"></i></a><a href="#" class="btn-print" data-id="'.$row1['id_missao'].'" target="_blank"><i class="fas fa-print text-info"></i></a>';

    }

    //############################## Formulário de edição da OS #################################
    if(isset($_POST['form-editar-os'])){

        $id_os = $_POST['id_os'];
        $numero_ordem = $_POST['numero_ordem'];
        $objetivo = strtoupper($_POST['objetivo']);
        $local_apresentacao = strtoupper($_POST['local_apresentacao']);
        $hora_inicio = $_POST['hora_inicio'];
        $data_inicio = $_POST['data_inicio'];
        $hora_inicio = $_POST['hora_inicio'];
        $solicitante = strtoupper($_POST['solicitante']);
        $referencia = strtoupper($_POST['referencia']);

        mysqli_query($conn,"UPDATE ordem_servico_missoes SET
                                   numero_ordem = '$numero_ordem',
                                   objetivo = '$objetivo',
                                   local_apresentacao = '$local_apresentacao',
                                   solicitante = '$solicitante',
                                   data_inicio = '$data_inicio',
                                   horario = '$hora_inicio',
                                   tipo_solicitacao = '$referencia'
                            WHERE id = '$id_os'");

    }

    //################################# Exceluir OS ############################
    if(isset($_GET['excluir-os'])){

        $id_os = $_GET['id'];

        mysqli_query($conn,"DELETE FROM ordem_servico_missoes WHERE id = '$id_os'");

    }

    echo json_encode($dados);