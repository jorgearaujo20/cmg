<?php
    session_start();
    include_once '../../config/config.php';
    include_once '../../config/connect.php';
    include_once '../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');


    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY mm.id DESC LIMIT 20' : 'WHERE e.nome LIKE "%'.$_GET['pesquisa'].'%" OR e.code LIKE "%'.$_GET['pesquisa'].'%"';

        $sql = mysqli_query($conn,"SELECT DISTINCT mm.id_efetivo,e.nome efetivo,
                                          pg.sigla,d.nome diretoria 
                                   FROM missao_motoristas mm
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                          INNER JOIN diretorias d ON d.id = e.id_diretoria
                                   $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            $dados['lista'] .= '<div class="accordion">
                                    <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-'.$row['id_efetivo'].'">
                                        <h4 class="text-danger">'.$row['sigla'].' - '.$row['efetivo'].' - '.$row['diretoria'].'</h4>
                                    </div>
                                    <div class="accordion-body collapse" id="panel-body-'.$row['id_efetivo'].'" data-parent="#accordion">
                                        <ul class="list-unstyled">';

            $sql0 = mysqli_query($conn,"SELECT v.placa,v.modelo,km.created data_in,
                                               km.updated data_out,km.id id_km,
                                               dv.nome deslocamento,km.km_chegada
                                        FROM missao_motoristas mm
                                                INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                                INNER JOIN deslocamento_veiculos dv ON dv.id = km.id_deslocamento
                                        WHERE mm.id_efetivo = '".$row['id_efetivo']."'
                                        ORDER BY km.id DESC");

            while($row0 = mysqli_fetch_assoc($sql0)){

                $data_in = strtotime(date($row0['data_in']));
                $data_out = strtotime(date($row0['data_out']));
                
                $dataFinal = ($data_in - $data_out)/86400;

                if($dataFinal < 0) $dataFinal *= -1;                    

                $qnt_dias = $dataFinal;

                if($qnt_dias == 0) $qnt_dias = 1;

                $qnt_dias = ceil($qnt_dias);

                if(empty($row0['km_chegada'])){
                    $dados['lista'] .= '<li><strong>Veículo:</strong> '.$row0['placa'].' - '.$row0['modelo'].'</li>
                                        <li><strong>Deslocamento:</strong> '.$row0['deslocamento'].'</li>
                                        <li><strong>Data Saída:</strong> '.date('d/m/Y H:i',strtotime($row0['data_in'])).'</li>
                                        <li><strong>Data Retorno:</strong> EM MISSÃO</li>
                                        <hr>';
                }else{
                    $dados['lista'] .= '<li><strong>Veículo:</strong> '.$row0['placa'].' - '.$row0['modelo'].'</li>
                                        <li><strong>Deslocamento:</strong> '.$row0['deslocamento'].'</li>
                                        <li><strong>Data Saída:</strong> '.date('d/m/Y H:i',strtotime($row0['data_in'])).'</li>
                                        <li><strong>Data Retorno:</strong> '.date('d/m/Y H:i',strtotime($row0['data_out'])).'</li>
                                        <li><strong>Dias:</strong> '.$qnt_dias.'</li>
                                        <hr>';
                }
            }  
            
            $dados['lista'] .= '</ul>                             
                            </div>
                       </div>';
          
        }
    }

    echo json_encode($dados);
?>