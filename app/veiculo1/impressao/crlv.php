<?php

    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../assets/dompdf/vendor/autoload.php';    

    $id_veiculo = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT placa,imagem FROM veiculos
                               WHERE id = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);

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
    <title>Documento CRLV</title>
        <style>        
                * {
                    margin: 0;
                    padding: 0;
                    border: 0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size:11px;
                }

                .container {
                    padding: 20px;
                }
       </style>
</head>
<body>
<?php

    echo '<div class="container">';
    
      echo $row['placa'];              
          
    echo '</div>';
?>
</body>
</html>

<?php

 $html = ob_get_clean();

 $dompdf->loadHtml($html);
 $dompdf->setPaper('A4','portrait');
 $dompdf->render();
 $dompdf->stream('Relatório Locação Eventual',['Attachment'=>false]);

?>