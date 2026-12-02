<?php

    session_start();
    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';
    include_once '../../../../assets/dompdf/vendor/autoload.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $options = new Options();
    $options->set('defaultFont','Helvetica');
    $options->set('isHtml5ParserEnabled',true);
    $options->set('isRemoteEnabled',true);

    $dompdf = new Dompdf($options);

    ob_start();
    
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Veículos Viagem</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }
        .container{
            margin: 30px 10px 30px 10px;  
        }
        .pagina{
            page-break-after: always;
        }
        .ultima-pagina{
            page-break-after: avoid;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td{
            border: 1px solid #000;
            padding: 1px;
            text-align: center;
        }
        th{
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<?php

             $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,km.created,km.id id_km,
                                          pvo.id_os,os.numero_ordem,c.nome cidade
                                    FROM pagamento_veiculo_os pvo
                                          INNER JOIN km_veiculos km 
                                                ON km.id = pvo.id_km_veiculo
                                          INNER JOIN veiculos v
                                                ON v.id = km.id_veiculo
                                          INNER JOIN ordem_servicos os
                                                ON os.id = pvo.id_os
                                          INNER JOIN cidades c
                                                ON c.id = os.id_cidade
                                    WHERE km.km_chegada IS NULL AND km.id_deslocamento = 2
                                    ORDER BY pvo.id_os DESC");

        echo '<div class="container">
                <table>
                    <thead>
                        <tr>
                            <th>Veículo</th>
                            <th>Pagamento</th>
                            <th>Ordem Serviço</th>
                            <th>Missão</th>
                            <th>Cartão Abastecimento</th>
                        </tr>
                    </thead>
                    <tbody>';

        while($row = mysqli_fetch_assoc($sql)){

            $sql1 = mysqli_query($conn,"SELECT * FROM cartao_abastecimentos
                                        WHERE id_km = '".$row['id_km']."'");
            if(mysqli_num_rows($sql1) <= 0){
                $cartao = 'Não Específicado';
            }else{
                $row1 = mysqli_fetch_assoc($sql1);

                $cartao = $row1['cartao'];
            }

                          echo '<tr>
                                  <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                  <td>'.date('d/m/Y',strtotime($row['created'])).'</td>
                                  <td>'.$row['numero_ordem'].'</td>
                                  <td>'.$row['cidade'].'</td>
                                  <td>'.$cartao.'</td>
                                </tr>';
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
 $dompdf->stream('Relatório Veículos Viagem',['Attachment'=>false]);

?>