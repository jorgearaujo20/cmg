<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    if(isset($_GET['lista-dados-veiculos'])){

        $sql = mysqli_query($conn,"SELECT km.id,v.modelo,v.placa,d.nome deslocamento,
                                          e.nome efetivo,km.created
                                   FROM km_veiculos km 
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                          INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo");

        while($row = mysqli_fetch_assoc($sql)){
            $dados[] = ['title'=>$row['placa'],
                        'start'=>$row['created']
                       ];
        }

    }

    if(isset($_GET['busca-relatorio'])){

        $data = $_GET['data'];
        $dados['status'] = true;

        $sql = mysqli_query($conn,"SELECT km.id,v.modelo,v.placa,d.nome deslocamento,
                                          e.nome efetivo,km.created
                                   FROM km_veiculos km 
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                          INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                  WHERE date(km.created) = '$data'");

            $dados['lista'] = '';

        if(mysqli_num_rows($sql) <= 0){
            $dados['status'] = false;
        }

        while($row = mysqli_fetch_assoc($sql)){

           $dados['lista'] .= '<tr>
                                <td>'.$row['placa'].'</td>
                                <td>'.$row['modelo'].'</td>
                                <td>'.$row['deslocamento'].'</td>
                                <td>'.$row['efetivo'].'</td>
                                <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                              </tr>';

        }

    }

    echo json_encode($dados);
?>