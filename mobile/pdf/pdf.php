<?php

    include_once '../../config/config.php';
    include_once '../../config/connect.php';

    header("Access-Control-Allow-Origin: *");

    $id_missao_motorista = $_POST['id'];
    $id_km = $_POST['id_km'];
    $tipo = $_POST['tipo'];

$uploadDir = '../../app/carga_veiculo/documentos/'.$id_km.'/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!empty($_FILES["file"]["name"])) {
    $name_doc = $tipo.'-'.($_FILES["file"]["name"]);
    $targetFile = $uploadDir . $name_doc;
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
       mysqli_query($conn,"INSERT INTO lista_documento_sinistros (id_km,documento)
                                   VALUES ('$id_km','$name_doc')");
        $id_lista_doc = mysqli_insert_id($conn);
        echo $id_lista_doc;        
    } else {
        echo json_encode(["status" => "error", "message" => "Falha ao mover o arquivo."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Nenhum arquivo recebido."]);
}
?>