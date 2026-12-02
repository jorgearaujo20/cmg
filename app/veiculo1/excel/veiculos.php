<?php

    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';

?>
    <!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <title>LISTAR DOS VEÍCULOS</title>
  <head>
  <body>
    <?php
    // Definimos o nome do arquivo que será exportado

    $arquivo = 'Lista Veículos.xls';    

    $sql = mysqli_query($conn,"SELECT v.id,v.placa,v.modelo,c.nome categoria,p.nome patrimonio,
                                      l.nome tipo_patrimonio,lo.nome locadora,lo.id id_locadora,
                                      v.abastecimento,v.renavam,v.numero_cartao,v.id_status
                                FROM veiculos v
                                      INNER JOIN categorias c ON c.id = v.id_categoria
                                      INNER JOIN pertences p ON p.id = v.id_pertence
                                      INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                      LEFT JOIN locadoras lo ON lo.id = v.locadora");


    $html = '<table>
                    <tr>
                        <th>Placa</th>
                        <th>Marca/Modelo</th>
                        <th>Status</th>
                        <th>Categoria</th>
                        <th>Patrimônio</th>
                        <th>Tipo Patrimônio</th>
                        <th>Locadora</th>
                        <th>Abastecimento</th>
                        <th>Renavam</th>
                        <th>N° Cartão</th>
                        <th>Km</th>
                    </tr>
                <tbody>'; 
    while($row = mysqli_fetch_assoc($sql)){

         $sql0 = mysqli_query($conn,"SELECT km_chegada 
                                           FROM km_veiculos
                                    WHERE id_veiculo = '".$row['id']."'
                                    AND km_chegada IS NOT NULL
                                    ORDER BY id DESC");
        if(mysqli_num_rows($sql0) <= 0){
            $Km = 'Sem Registro';
        }else{
            $row0 = mysqli_fetch_assoc($sql0);
            $Km = $row0['km_chegada'];
        }

        $locadora = $row['id_locadora'] == 0 ? '' : $row['id_locadora'];

        $status = $row['id_status'] == 1 ? 'Disponível' : 'Indisponível';

        $html .= '<tr>
                    <td>'.$row['placa'].'</td>
                    <td>'.$row['modelo'].'</td>
                    <td>'.$status.'</td>
                    <td>'.$row['categoria'].'</td>
                    <td>'.$row['patrimonio'].'</td>
                    <td>'.$row['tipo_patrimonio'].'</td>
                    <td>'.$locadora.'</td>
                    <td>'.$row['abastecimento'].'</td>
                    <td>'.$row['renavam'].'</td>
                    <td>'.$row['numero_cartao'].'</td>
                    <td>'.$Km.'</td>
                </tr>';
    }
    
    $html .= '</tbody>
           <table>';

    
    header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    header ("Last-Modified: " . gmdate("D,d M YH:i:s") . " GMT");
    header ("Cache-Control: no-cache, must-revalidate");
    header ("Pragma: no-cache");
    header ("Content-type: application/x-msexcel");
    header ("Content-Disposition: attachment; filename=\"{$arquivo}\"" );
    header ("Content-Description: PHP Generated Data" );
    echo $html;
    exit; ?>

  </body>

</html>