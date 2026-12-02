<?php
    include_once '../config/config.php';
    include_once '../config/connect.php';
    include_once '../lib/lib_clean_url.php';
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');

    if (isset($_FILES) && !empty($_FILES)) {

        $allowed_types = [
                            'image/jpeg', 
                            'image/png', 
                            'image/gif', 
                            'application/pdf',
                            'image/jpg'
                        ];
        $max_size = 10 * 1024 * 1024; // 10MB

        $id_km = $_POST['vehicle_id'];
        $uploadDir = '../app/carga_veiculo/documentos/'.$id_km.'/';
        $uploaded_files = [];        

        if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
         }

            $expected_types = ['cnh', 'ocorrencia', 'ficha'];           

            foreach ($expected_types as $type) {
                if (isset($_FILES[$type])){
                    $file = $_FILES[$type];

                    $name_doc = $type.'-'.($file["name"]);
                    $targetFile = $uploadDir . $name_doc;

                    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
                        
                        inserirArquivos($conn,$id_km,$name_doc);

                            $response = ['success' => true,
                                         'message' => 'Upload de Arquivo Realizado!'
                                        ];                        
                        
                      } else {
                            $response = ["success" => false, 
                                          "message" => "Falha ao mover o arquivo."
                                        ];
                    }
                }
            }

            inserirDadosSinistro($conn,$id_km);
    }

    //###########################################################
    function inserirArquivos($conn,$id_km,$name_doc){
        mysqli_query($conn,"INSERT INTO lista_documento_sinistros (id_km,documento)
                                   VALUES ('$id_km','$name_doc')");        
    }

    //###########################################################
    function inserirDadosSinistro($conn,$id_km){

        $sql = mysqli_query($conn,"SELECT id_veiculo FROM km_veiculos
                                   WHERE id = '$id_km'");
        $row = mysqli_fetch_assoc($sql);
        $id_veiculo = $row['id_veiculo'];

        $sql = mysqli_query($conn,"SELECT documento FROM lista_documento_sinistros
                                   WHERE id_km = '$id_km'");
        while($row = mysqli_fetch_assoc($sql)){
             $name_doc[] = $row['documento']; 
        } 
        $name_doc = implode(',',$name_doc);
        
        mysqli_query($conn,"INSERT INTO sinistros (id_veiculo,id_km_veiculo,anexo_doc)
                                   VALUES ('$id_veiculo','$id_km','$name_doc')");

        mysqli_query($conn,"DELETE FROM lista_documento_sinistros WHERE id_km = '$id_km'");

    }

    echo json_encode($response);
?>