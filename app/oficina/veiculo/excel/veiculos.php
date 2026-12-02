<?php

    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';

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

    $arquivo = 'Lista Veículos Oficina.xls';    

    $sql = mysqli_query($conn,"SELECT v.id,v.placa,v.modelo,c.nome categoria,p.nome patrimonio,
                                      l.nome tipo_patrimonio,lo.nome locadora,lo.id id_locadora,
                                      v.abastecimento,v.renavam,v.numero_cartao
                                FROM veiculos v
                                      INNER JOIN categorias c ON c.id = v.id_categoria
                                      INNER JOIN pertences p ON p.id = v.id_pertence
                                      INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                      LEFT JOIN locadoras lo ON lo.id = v.locadora");


    $html = '<table>
                    <tr>
                        <th>Placa</th>
                        <th>Marca/Modelo</th>
                        <th>Categoria</th>
                        <th>Patrimônio</th>
                        <th>Tipo Patrimônio</th>
                        <th>Locadora</th>
                        <th>Abastecimento</th>
                        <th>Renavam</th>
                        <th>N° Cartão</th>
                        <th>Km Inicial</th>
                        <th>Km Final</th>
                        <th>Km Revisão</th>
                    </tr>
                <tbody>'; 
    while($row = mysqli_fetch_assoc($sql)){

      $Km_inicial = 'Sem Registro';
      $Km_final = 'Sem Registro';
      $Km_revisao = 'Sem Registro';

         $sql0 = mysqli_query($conn,"SELECT km_inicial,km_revisao FROM km_revisoes
                                     WHERE id_veiculo = '".$row['id']."'");
            if(mysqli_num_rows($sql0) > 0){
              $row0 = mysqli_fetch_assoc($sql0);
              $Km_inicial = $row0['km_inicial'];
              $Km_revisao = $row0['km_revisao'];
            }

         $sql1 = mysqli_query($conn,"SELECT km_chegada 
                                           FROM km_veiculos
                                    WHERE id_veiculo = '".$row['id']."'
                                    AND km_chegada IS NOT NULL
                                    ORDER BY id DESC");
        if(mysqli_num_rows($sql1) > 0){
          $row1 = mysqli_fetch_assoc($sql1);
          $Km_final = $row1['km_chegada'];
        }

        $sql2 = mysqli_query($conn,"SELECT km_chegada 
                                           FROM km_veiculos
                                    WHERE id_veiculo = '".$row['id']."'
                                    AND km_chegada IS NOT NULL
                                    ORDER BY id ASC");
        if(mysqli_num_rows($sql2) > 0){
          $row2 = mysqli_fetch_assoc($sql2);
          $Km_inicial = $row2['km_chegada'];
        }

        $locadora = $row['id_locadora'] == 0 ? '' : $row['id_locadora'];

        $html .= '<tr>
                    <td>'.$row['placa'].'</td>
                    <td>'.$row['modelo'].'</td>
                    <td>'.$row['categoria'].'</td>
                    <td>'.$row['patrimonio'].'</td>
                    <td>'.$row['tipo_patrimonio'].'</td>
                    <td>'.$locadora.'</td>
                    <td>'.$row['abastecimento'].'</td>
                    <td>'.$row['renavam'].'</td>
                    <td>'.$row['numero_cartao'].'</td>
                    <td>'.$Km_inicial.'</td>
                    <td>'.$Km_final.'</td>
                    <td>'.$Km_revisao.'</td>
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