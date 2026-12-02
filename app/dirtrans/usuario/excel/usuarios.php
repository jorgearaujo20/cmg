<?php

    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';

?>
    <!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <title>LISTAR DO EFETIVO</title>
  <head>
  <body>
    <?php
    // Definimos o nome do arquivo que será exportado

    $arquivo = 'Lista Efetivo.xls';    

    $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,i.nome instituicao,d.nome diretoria,
                                      p.sigla
                               FROM efetivos e
                                    INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                    INNER JOIN posto_grads p ON p.id = e.id_posto_grad
                                    INNER JOIN diretorias d ON d.id = e.id_diretoria");


    $html = '<table>
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Posto/Graduação</th>
                        <th>Instituição</th>
                        <th>Nome</th>
                        <th>Diretoria</th>
                        <th>CPF</th>
                        <th>CNH</th>
                        <th>Categoria</th>
                        <th>Validade CNH</th>
                        <th>Telefone</th>
                    </tr>
                </thead>
                <tbody>'; 
    while($row = mysqli_fetch_assoc($sql)){

         $sql0 = mysqli_query($conn,"SELECT cpf,cnh,categoria,vencimento_cnh,telefone 
                                           FROM efetivo_detalhes
                                    WHERE id_efetivo = '".$row['id']."'");
        if(mysqli_num_rows($sql0) <= 0){
            $cpf = 'Não Informado';
            $cnh = 'Não Informado';
            $categoria = 'Não Informado';
            $validade = 'Não Informado';
            $telefone = 'Não Informado';
        }else{
            $row0 = mysqli_fetch_assoc($sql0);
            $cpf = $row0['cpf'];
            $cnh = $row0['cnh'];
            $categoria = $row0['categoria'];
            $validade = date('d/m/Y',strtotime($row0['vencimento_cnh']));
            $telefone = $row0['telefone'];
        }

        $html .= '<tr>
                    <td>'.$row['code'].'</td>
                    <td>'.$row['sigla'].'</td>
                    <td>'.$row['instituicao'].'</td>
                    <td>'.$row['nome'].'</td>
                    <td>'.$row['diretoria'].'</td>
                    <td>'.$cpf.'</td>
                    <td>'.$cnh.'</td>
                    <td>'.$categoria.'</td>
                    <td>'.$validade.'</td>
                    <td>'.$telefone.'</td>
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