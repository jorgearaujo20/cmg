<?php

session_start();
include_once '../../config/config.php';
include_once '../../config/connect.php';
include_once '../../lib/lib_upload_img_resize.php';

        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: POST");
        header("Access-Control-Allow-Headers: Content-Type");
        header("Content-Type: application/json");

        $id_missao_motorista = $_POST['id'];
        $id_km = $_POST['id_km'];

        $target_dir = '../../app/carga_veiculo/foto_veiculo/'.$id_km.'/';
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (isset($_FILES["file"])) {
            $original = $_FILES["file"]["tmp_name"];
            $info = getimagesize($original);
        
            if ($info === false) {
                echo json_encode(["status" => "erro", "mensagem" => "Arquivo não é uma imagem."]);
                exit;
            }
        
            // Detecta o tipo de imagem
            switch ($info['mime']) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($original);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($original);
                    break;
                case 'image/gif':
                    $image = imagecreatefromgif($original);
                    break;
                default:
                    echo json_encode(["status" => "erro", "mensagem" => "Formato de imagem não suportado."]);
                    exit;
            }
        
            // Tamanho original
            $orig_width = imagesx($image);
            $orig_height = imagesy($image);
        
            // Tamanho alvo (ajuste conforme necessário)
            $max_width = 440;
            $max_height = 280;
        
            // Calcula nova proporção
            $ratio = min($max_width / $orig_width, $max_height / $orig_height);
            $new_width = (int)($orig_width * $ratio);
            $new_height = (int)($orig_height * $ratio);
        
            // Cria a nova imagem reduzida
            $resized_image = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($resized_image, $image, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);
        
            // Nome do arquivo novo
            $filename = uniqid("img_") . ".jpg";
            $target_file = $target_dir . $filename;
        
            // Salva com compressão (qualidade 80%)
            imagejpeg($resized_image, $target_file, 50);
        
            // Libera memória
            imagedestroy($image);
            imagedestroy($resized_image);
            
            mysqli_query($conn,"INSERT INTO checklist_fotos (id_km_veiculo,foto)
                                VALUES ('$id_km','$filename')");
            echo $id_km;
            //echo json_encode(["status" => "ok", "mensagem" => "Imagem enviada e redimensionada.", "arquivo" => $target_file]);        
        } else {
            echo json_encode(["status" => "erro", "mensagem" => "Nenhum arquivo enviado."]);
        }



        /* $target_dir = '../../app/carga_veiculo/foto_veiculo/'.$id_km.'/';
        $target_dir = $id_km.'/';

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        if (!empty($_FILES["file"]["name"])) {
            $target_file = $target_dir . basename($_FILES["file"]["name"]);

            switch ($_FILES["file"]['type']) {
                case 'image/png';
                case 'image/x-png';
                    $image_temp = imagecreatefrompng($_FILES["file"]["tmp_name"]);
                    $img_resized = resizeImagem($image_temp, 300, 300);
                    if (move_uploaded_file($img_resized, $target_file)) {
                        echo json_encode(["status" => "success", "message" => "Upload realizado com sucesso!", "file_path" => $target_file]);
                    } else {
                        echo json_encode(["status" => "error", "message" => "Erro ao mover o arquivo."]);
                    }
                     if (imagepng($img_resized, $destiny . $image_name, 1)) {
                        mysqli_query($conn,"INSERT INTO checklist_fotos (id_km_veiculo,foto)
                                               VALUES ('$id_km','$image_name')"); 
                    } else {
                        echo json_encode(["status" => "error", "message" => "Erro ao mover o arquivo."]);
                    }
                case 'image/jpeg';
                case 'image/pjpeg';
                    $image_temp = imagecreatefromjpeg($_FILES["file"]["tmp_name"]);
                    $img_resized = resizeImagem($image_temp, 300, 300);
                    if (move_uploaded_file($img_resized, $target_file)) {
                        echo json_encode(["status" => "success", "message" => "Upload realizado com sucesso!", "file_path" => $target_file]);
                    } else {
                        echo json_encode(["status" => "error", "message" => "Erro ao mover o arquivo."]);
                    }
                     if (imagejpeg($img_resized, $destiny . $image_name, 50)) {
                        mysqli_query($conn,"INSERT INTO checklist_fotos (id_km_veiculo,foto)
                                               VALUES ('$id_km','$image_name')");
                    } else {
                        echo json_encode(["status" => "error", "message" => "Erro ao mover o arquivo."]);
                    }
                default:
                   echo json_encode(["status" => "error", "message" => "Erro ao mover o arquivo."]);
            }

             if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
                echo json_encode(["status" => "success", "message" => "Upload realizado com sucesso!", "file_path" => $target_file]);
            } else {
                echo json_encode(["status" => "error", "message" => "Erro ao mover o arquivo."]);
            } 
        } else {
            echo json_encode(["status" => "error", "message" => "Nenhum arquivo enviado."]);
        }

         

         if (!file_exists($destiny)) {
            mkdir($destiny, 0755);
        } 
    
         $image_ex = pathinfo($_FILES["file"]["name"],PATHINFO_EXTENSION);
        $image_ex_lc = strtolower($image_ex);
        $image_name = uniqid('foto-',true).'.'.$image_ex_lc;
    
       
        
    
    function resizeImagem($image_temp, $width, $height){
        $original_width = imagesx($image_temp);
        $original_height = imagesy($image_temp);
        $img_resized = imagecreatetruecolor($width, $height);
        imagecopyresampled($img_resized, $image_temp, 0, 0, 0, 0, $width, $height, $original_width, $original_height);
        return $img_resized;
    } */

?>