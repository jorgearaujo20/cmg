<?php

    session_start();
    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';
    include_once '../../../../assets/dompdf/vendor/autoload.php';    

    $id_veiculo = $_GET['id'];

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $options = new Options();
    $options->set('defaultFont','Helvetica');
    $options->set('isHtml5ParserEnabled',true);
    $options->set('isRemoteEnabled',true);

    $dompdf = new Dompdf($options);

    ob_start();

    $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,s.nome status,
                                      l.nome tipo_patrimonio
                               FROM veiculos v
                                      INNER JOIN categorias c ON c.id = v.id_categoria
                                      INNER JOIN pertences p ON p.id = v.id_pertence
                                      INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                      INNER JOIN status s ON s.id = v.id_status
                               WHERE v.id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

    //######################################################################################################
    $sql0 = mysqli_query($conn,"SELECT km.id,km.updated,e.nome efetivo,pg.sigla,oss.numero_os,oss.created,
                                       oss.id id_os,oss.situacao
                                FROM sinistros s
                                       INNER JOIN ordem_servico_sinistros oss ON oss.id_sinistro = s.id 
                                       INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
                                       INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                       INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                       INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                                WHERE km.id_veiculo = '$id_veiculo'"); 
    if(mysqli_num_rows($sql0) <= 0){
        $sinistro = [];
    } else{
        while($row0 = mysqli_fetch_assoc($sql0)){
            $sinistro[] = $row0;
        }
    } 

    //##########################################################################################################
    $sql0 = mysqli_query($conn,"SELECT km.id,km.updated,e.nome efetivo,pg.sigla,osa.numero_os,osa.created,
                                       osa.id id_os,osa.situacao
                                FROM avaria_veiculos a
                                       INNER JOIN ordem_servico_avarias osa ON osa.id_avaria = a.id 
                                       INNER JOIN km_veiculos km ON km.id = a.id_km_veiculo
                                       INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                       INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                       INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                                WHERE km.id_veiculo = '$id_veiculo'"); 
    if(mysqli_num_rows($sql0) <= 0){
        $avaria = [];
    } else{
        while($row0 = mysqli_fetch_assoc($sql0)){
            $avaria[] = $row0;
        }
    }

    //############################################################################################################
    $sql0 = mysqli_query($conn,"SELECT km.id,km.updated,e.nome efetivo,pg.sigla,osr.numero_os,osr.created,
                                       osr.id id_os,osr.situacao
                                FROM lista_veiculo_revisoes lvr
                                       INNER JOIN ordem_servico_revisoes osr ON osr.id_lista_veiculo = lvr.id 
                                       INNER JOIN km_veiculos km ON km.id = lvr.id_km
                                       INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                       INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                       INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                                WHERE km.id_veiculo = '$id_veiculo'"); 
    if(mysqli_num_rows($sql0) <= 0){
        $revisao = [];
    } else{
        while($row0 = mysqli_fetch_assoc($sql0)){
            $revisao[] = $row0;
        }
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Veículo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            border: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
        }
        .container{
            margin: 30px 10px 30px 10px; 
            padding: 20px; 
        }
        .pagina{
            page-break-after: always;
        }
        .ultima-pagina{
            page-break-after: avoid;
        }
        h4,h3 {
            text-align: center;
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: auto;
        }
        table th{
            border: 1px solid #CCC;
            text-align: center;
        }
        table td{
            border: 1px solid #CCC;
            text-align: center;
            padding: 2px;
        }
    </style>
</head>
<body>
<?php

 $contador = 0;
 $itens_por_pagina = 35;

        echo '<div class="container">';
            echo '<div class="cabecalho">
                        <h4>
                            Casa Militar do Governador<br>
                            Diretoria de Transportes
                        </h4>
                        <h3>
                            DETALHES SITUAÇÃO DO VEÍCULO
                        </h3>
                </div>';
              echo '<table class="table">
                        <thead>
                       <tr style="background-color:#CCC">
                          <th colspan="9"><strong style="color:blue">DETALHES VEÍCULO</strong></th>
                       </tr>
                      <tr>
                         <th colspan="2" style="background-color:#ADD8E6">Veículo</th>
                         <th rowspan="2">Renavam</th>
                         <th rowspan="2">Situação</th>
                         <th rowspan="2">Categoria</th>
                         <th rowspan="2">Cor</th>
                         <th rowspan="2">Ano</th>
                         <th colspan="2" style="background-color:#ADD8E6">Patrimônio</th>
                      </tr>
                      <tr>
                        <th>Placa</th>
                        <th>Modelo</th>
                        <th>Pertence</th>
                        <th>Tipo</th>
                      </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>'.$row['placa'].'</td>
                        <td>'.$row['modelo'].'</td>
                        <td>'.$row['renavam'].'</td>
                        <td>'.$row['status'].'</td>
                        <td>'.$row['categoria'].'</td>
                        <td>'.$row['cor'].'</td>
                        <td>'.$row['ano'].'</td>
                        <td>'.$row['patrimonio'].'</td>
                        <td>'.$row['tipo_patrimonio'].'</td>
                    </tr>
        </tbody>
      </table>';

 foreach ($sinistro as $index => $item) {
    if($contador % $itens_por_pagina == 0){
        if($contador > 0){
            echo '</table>';
            echo '<div class="pagina"></div>';
        }
            
           echo '<div style="margin-top:20px">
                   <table>
                    <thead>
                       <tr style="background-color:#CCC">
                          <th colspan="11"><strong style="color:blue">ORDEM SERVIÇO SINISTRO</strong></th>
                       </tr>
                      <tr>
                        <th rowspan="2">O.S</th>
                        <th rowspan="2">Situação</th>
                        <th colspan="3" style="background-color:#ADD8E6">Avaliação</th>
                        <th colspan="3" style="background-color:#ADD8E6">Controle</th>
                        <th colspan="3" style="background-color:#ADD8E6">Conclusão</th>
                      </tr>
                      <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                      </tr>                      
                    </thead>
                <tbody>';
    }       
    
            switch ($row['id_pertence']) {
                case 1:
                    $sql1 = mysqli_query($conn,"SELECT * FROM os_frota_avalicoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 1");
                    $row1 = mysqli_fetch_assoc($sql1);
                    $data_avaliacao = empty($row1['data']) ? '' : date('d/m/Y',strtotime($row1['data']));
                    $descricao_avaliacao = empty($row1['descricao']) ? '' : $row1['descricao'];
                    $encaminhamento_avaliacao = empty($row1['encaminhamento']) ? '' : $row1['encaminhamento'];

                    $sql2 = mysqli_query($conn,"SELECT * FROM os_frota_controles
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 1");
                    $row2 = mysqli_fetch_assoc($sql2);
                    $data_controle = empty($row2['data']) ? '' : date('d/m/Y',strtotime($row2['data']));
                    $descricao_controle = empty($row2['descricao']) ? '' : $row2['descricao'];
                    $encaminhamento_controle = empty($row2['encaminhamento']) ? '' : $row2['encaminhamento'];

                    $sql3 = mysqli_query($conn,"SELECT * FROM os_frota_conclusoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 1");
                    $row3 = mysqli_fetch_assoc($sql3);
                    $data_conclusao = empty($row3['data']) ? '' : date('d/m/Y',strtotime($row3['data']));
                    $descricao_conclusao = empty($row3['descricao']) ? '' : $row3['descricao'];
                    $encaminhamento_conclusao = empty($row3['encaminhamento']) ? '' : $row3['encaminhamento'];
                    break;                
                case 2:
                     $sql1 = mysqli_query($conn,"SELECT * FROM os_oficina_avalicoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 1");
                    $row1 = mysqli_fetch_assoc($sql1);
                    $data_avaliacao = empty($row1['data']) ? '' : date('d/m/Y',strtotime($row1['data']));
                    $descricao_avaliacao = empty($row1['descricao']) ? '' : $row1['descricao'];
                    $encaminhamento_avaliacao = empty($row1['encaminhamento']) ? '' : $row1['encaminhamento'];

                    $sql2 = mysqli_query($conn,"SELECT * FROM os_locado_controles
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 1");
                    $row2 = mysqli_fetch_assoc($sql2);
                    $data_controle = empty($row2['data']) ? '' : date('d/m/Y',strtotime($row2['data']));
                    $descricao_controle = empty($row2['descricao']) ? '' : $row2['descricao'];
                    $encaminhamento_controle = empty($row2['encaminhamento']) ? '' : $row2['encaminhamento'];

                    $sql3 = mysqli_query($conn,"SELECT * FROM os_locado_conclusoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 1");
                    $row3 = mysqli_fetch_assoc($sql3);
                    $data_conclusao = empty($row3['data']) ? '' : date('d/m/Y',strtotime($row3['data']));
                    $descricao_conclusao = empty($row3['descricao']) ? '' : $row3['descricao'];
                    $encaminhamento_conclusao = empty($row3['encaminhamento']) ? '' : $row3['encaminhamento'];
                    break;
            }

        $situacao = $item['situacao'] == 1 ? 'Realizada' : 'Pendente';
    
        echo '<tr>
                <td>'.$item['numero_os'].'/'.date('Y').'</td>
                <td>'.$situacao.'</td>
                <td>'.$data_avaliacao.'</td>
                <td>'.$descricao_avaliacao.'</td>
                <td>'.$encaminhamento_avaliacao.'</td>
                <td>'.$data_controle.'</td>
                <td>'.$descricao_controle.'</td>
                <td>'.$encaminhamento_controle.'</td>
                <td>'.$data_conclusao.'</td>
                <td>'.$descricao_conclusao.'</td>
                <td>'.$encaminhamento_conclusao.'</td>
             </tr>';

    $contador++;
 }

 foreach ($avaria as $index => $item) {
    if($contador % $itens_por_pagina == 0){
        if($contador > 0){
            echo '</table>';
            echo '<div class="pagina"></div>';
        }
            
           echo '<div style="margin-top:20px">
                   <table>
                    <thead>
                       <tr style="background-color:#CCC">
                          <th colspan="11"><strong style="color:blue">ORDEM SERVIÇO AVARIA</strong></th>
                       </tr>
                      <tr>
                        <th rowspan="2">O.S</th>
                        <th rowspan="2">Situação</th>
                        <th colspan="3" style="background-color:#ADD8E6">Avaliação</th>
                        <th colspan="3" style="background-color:#ADD8E6">Controle</th>
                        <th colspan="3" style="background-color:#ADD8E6">Conclusão</th
                      </tr>
                      <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                      </tr>
                    </thead>
                <tbody>';
    }       
    
            switch ($row['id_pertence']) {
                case 1:
                    $sql1 = mysqli_query($conn,"SELECT * FROM os_frota_avalicoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 2");
                    $row1 = mysqli_fetch_assoc($sql1);
                    $data_avaliacao = empty($row1['data']) ? '' : date('d/m/Y',strtotime($row1['data']));
                    $descricao_avaliacao = empty($row1['descricao']) ? '' : $row1['descricao'];
                    $encaminhamento_avaliacao = empty($row1['encaminhamento']) ? '' : $row1['encaminhamento'];

                    $sql2 = mysqli_query($conn,"SELECT * FROM os_frota_controles
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 2");
                    $row2 = mysqli_fetch_assoc($sql2);
                    $data_controle = empty($row2['data']) ? '' : date('d/m/Y',strtotime($row2['data']));
                    $descricao_controle = empty($row2['descricao']) ? '' : $row2['descricao'];
                    $encaminhamento_controle = empty($row2['encaminhamento']) ? '' : $row2['encaminhamento'];

                    $sql3 = mysqli_query($conn,"SELECT * FROM os_frota_conclusoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 2");
                    $row3 = mysqli_fetch_assoc($sql3);
                    $data_conclusao = empty($row3['data']) ? '' : date('d/m/Y',strtotime($row3['data']));
                    $descricao_conclusao = empty($row3['descricao']) ? '' : $row3['descricao'];
                    $encaminhamento_conclusao = empty($row3['encaminhamento']) ? '' : $row3['encaminhamento'];
                    break;                
                case 2:
                     $sql1 = mysqli_query($conn,"SELECT * FROM os_oficina_avalicoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 2");
                    $row1 = mysqli_fetch_assoc($sql1);
                    $data_avaliacao = empty($row1['data']) ? '' : date('d/m/Y',strtotime($row1['data']));
                    $descricao_avaliacao = empty($row1['descricao']) ? '' : $row1['descricao'];
                    $encaminhamento_avaliacao = empty($row1['encaminhamento']) ? '' : $row1['encaminhamento'];

                    $sql2 = mysqli_query($conn,"SELECT * FROM os_locado_controles
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 2");
                    $row2 = mysqli_fetch_assoc($sql2);
                    $data_controle = empty($row2['data']) ? '' : date('d/m/Y',strtotime($row2['data']));
                    $descricao_controle = empty($row2['descricao']) ? '' : $row2['descricao'];
                    $encaminhamento_controle = empty($row2['encaminhamento']) ? '' : $row2['encaminhamento'];

                    $sql3 = mysqli_query($conn,"SELECT * FROM os_locado_conclusoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 2");
                    $row3 = mysqli_fetch_assoc($sql3);
                    $data_conclusao = empty($row3['data']) ? '' : date('d/m/Y',strtotime($row3['data']));
                    $descricao_conclusao = empty($row3['descricao']) ? '' : $row3['descricao'];
                    $encaminhamento_conclusao = empty($row3['encaminhamento']) ? '' : $row3['encaminhamento'];
                    break;
            }

        $situacao = $item['situacao'] == 1 ? 'Realizada' : 'Pendente';
    
        echo '<tr>
                <td>'.$item['numero_os'].'/'.date('Y').'</td>
                <td>'.$situacao.'</td>
                <td>'.$data_avaliacao.'</td>
                <td>'.$descricao_avaliacao.'</td>
                <td>'.$encaminhamento_avaliacao.'</td>
                <td>'.$data_controle.'</td>
                <td>'.$descricao_controle.'</td>
                <td>'.$encaminhamento_controle.'</td>
                <td>'.$data_conclusao.'</td>
                <td>'.$descricao_conclusao.'</td>
                <td>'.$encaminhamento_conclusao.'</td>
             </tr>';

    $contador++;
 }

 foreach ($revisao as $index => $item) {
    if($contador % $itens_por_pagina == 0){
        if($contador > 0){
            echo '</table>';
            echo '<div class="pagina"></div>';
        }
            
           echo '<div style="margin-top:20px">
                   <table>
                    <thead>
                       <tr style="background-color:#CCC">
                          <th colspan="11"><strong style="color:blue">ORDEM SERVIÇO REVISÃO</strong></th>
                       </tr>
                      <tr>
                        <th rowspan="2">O.S</th>
                        <th rowspan="2">Situação</th>
                        <th colspan="3" style="background-color:#ADD8E6">Avaliação</th>
                        <th colspan="3" style="background-color:#ADD8E6">Controle</th>
                        <th colspan="3" style="background-color:#ADD8E6">Conclusão</th
                      </tr>
                      <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Encaminhamento</th>
                      </tr>
                    </thead>
                <tbody>';
    }       
    
            switch ($row['id_pertence']) {
                case 1:
                    $sql1 = mysqli_query($conn,"SELECT * FROM os_frota_avalicoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 3");
                    $row1 = mysqli_fetch_assoc($sql1);
                    $data_avaliacao = empty($row1['data']) ? '' : date('d/m/Y',strtotime($row1['data']));
                    $descricao_avaliacao = empty($row1['descricao']) ? '' : $row1['descricao'];
                    $encaminhamento_avaliacao = empty($row1['encaminhamento']) ? '' : $row1['encaminhamento'];

                    $sql2 = mysqli_query($conn,"SELECT * FROM os_frota_controles
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 3");
                    $row2 = mysqli_fetch_assoc($sql2);
                    $data_controle = empty($row2['data']) ? '' : date('d/m/Y',strtotime($row2['data']));
                    $descricao_controle = empty($row2['descricao']) ? '' : $row2['descricao'];
                    $encaminhamento_controle = empty($row2['encaminhamento']) ? '' : $row2['encaminhamento'];

                    $sql3 = mysqli_query($conn,"SELECT * FROM os_frota_conclusoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 3");
                    $row3 = mysqli_fetch_assoc($sql3);
                    $data_conclusao = empty($row3['data']) ? '' : date('d/m/Y',strtotime($row3['data']));
                    $descricao_conclusao = empty($row3['descricao']) ? '' : $row3['descricao'];
                    $encaminhamento_conclusao = empty($row3['encaminhamento']) ? '' : $row3['encaminhamento'];
                    break;                
                case 2:
                     $sql1 = mysqli_query($conn,"SELECT * FROM os_oficina_avalicoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 3");
                    $row1 = mysqli_fetch_assoc($sql1);
                    $data_avaliacao = empty($row1['data']) ? '' : date('d/m/Y',strtotime($row1['data']));
                    $descricao_avaliacao = empty($row1['descricao']) ? '' : $row1['descricao'];
                    $encaminhamento_avaliacao = empty($row1['encaminhamento']) ? '' : $row1['encaminhamento'];

                    $sql2 = mysqli_query($conn,"SELECT * FROM os_locado_controles
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 3");
                    $row2 = mysqli_fetch_assoc($sql2);
                    $data_controle = empty($row2['data']) ? '' : date('d/m/Y',strtotime($row2['data']));
                    $descricao_controle = empty($row2['descricao']) ? '' : $row2['descricao'];
                    $encaminhamento_controle = empty($row2['encaminhamento']) ? '' : $row2['encaminhamento'];

                    $sql3 = mysqli_query($conn,"SELECT * FROM os_locado_conclusoes
                                                WHERE id_os_oficina = '".$item['id_os']."'
                                                AND id_tipo_servico = 3");
                    $row3 = mysqli_fetch_assoc($sql3);
                    $data_conclusao = empty($row3['data']) ? '' : date('d/m/Y',strtotime($row3['data']));
                    $descricao_conclusao = empty($row3['descricao']) ? '' : $row3['descricao'];
                    $encaminhamento_conclusao = empty($row3['encaminhamento']) ? '' : $row3['encaminhamento'];
                    break;
            }

        $situacao = $item['situacao'] == 1 ? 'Realizada' : 'Pendente';
    
        echo '<tr>
                <td>'.$item['numero_os'].'/'.date('Y').'</td>
                <td>'.$situacao.'</td>
                <td>'.$data_avaliacao.'</td>
                <td>'.$descricao_avaliacao.'</td>
                <td>'.$encaminhamento_avaliacao.'</td>
                <td>'.$data_controle.'</td>
                <td>'.$descricao_controle.'</td>
                <td>'.$encaminhamento_controle.'</td>
                <td>'.$data_conclusao.'</td>
                <td>'.$descricao_conclusao.'</td>
                <td>'.$encaminhamento_conclusao.'</td>
             </tr>';

    $contador++;
 }

 echo '</tbody>
      </table>
    </div>';
 ?>
</body>
</html>

<?php

 $html = ob_get_clean();

 $dompdf->loadHtml($html);
 $dompdf->setPaper('A4','portrait');
 $dompdf->render();
 $dompdf->stream('Detalhes Veículo',['Attachment'=>false]);

?>