<?php
    include_once '../config/config.php';
    include_once '../config/connect.php';
    include_once '../lib/lib_clean_url.php';
    include_once '../lib/lib_upload_img_resize.php';
// Configurações de CORS (Permitir que seu app React Native acesse)
    header("Access-Control-Allow-Origin: *"); // Em produção, substitua * pelo domínio/IP do seu app
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Inclua Authorization se usar tokens
    header("Content-Type: application/json; charset=UTF-8");

    $id_km = $_POST['id_km'];
    $fuelLevel = $_POST['fuelLevel'] ?? 'Não especificado';
    $observation = $_POST['observation'] ?? '';

    $sql = mysqli_query($conn,"SELECT id FROM missao_motoristas
                               WHERE id_km_veiculo = '$id_km'");
    $row = mysqli_fetch_array($sql);
    $id_missao_motorista = $row['id'];

        $target_dir = '../app/carga_veiculo/foto_veiculo/'.$id_km.'/';
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $verificationItems = [];
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'verification_') === 0) {
            $itemKey = str_replace('verification_', '', $key);
            $verificationItems[$itemKey] = ($value === 'true'); // Converte de volta para booleano
        }
    }

    $uploadedPhotoPaths = [];
    if (isset($_FILES['photos'])) {
        foreach ($_FILES['photos']['name'] as $index => $name) {

            $tmpFilePath = $_FILES['photos']['tmp_name'][$index];
            $info = getimagesize($tmpFilePath);

            if ($info === false) {
                echo json_encode(["success" => false, "message" => "Arquivo não é uma imagem."]);
                exit;
            }

            // Detecta o tipo de imagem
            switch ($info['mime']) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($tmpFilePath);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($tmpFilePath);
                    break;
                case 'image/gif':
                    $image = imagecreatefromgif($tmpFilePath);
                    break;
                default:
                    echo json_encode(["success" => false, "message" => "Formato de imagem não suportado."]);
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

             $resized_image = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($resized_image, $image, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);

            $extension = pathinfo($name, PATHINFO_EXTENSION);
            $newFileName = uniqid('img_') . '.' . $extension;
            $target_file = $target_dir . $newFileName;

            // Salva com compressão (qualidade 80%)
            imagejpeg($resized_image, $target_file, 70);

            // Libera memória
            imagedestroy($image);
            imagedestroy($resized_image);

            $uploadedPhotoPaths[] = $newFileName;

        }
    }

    
    $insertPhoto = implode(',',$uploadedPhotoPaths);
    $insertItems = array_keys(array_filter($verificationItems));
    $insertItems = implode(", ", $insertItems);
    $insertItems = empty($insertItems) ? 'Tudo Ok' : $insertItems;

    mysqli_query($conn,"INSERT INTO checklist_motoristas (id_missao_motorista,lista_item,nivel_combustivel,foto_veiculo,observacao) VALUES ('$id_missao_motorista','$insertItems','$fuelLevel','$insertPhoto','$observation')");

    echo json_encode(["success" => true, "message" => "Imagens salvas com sucesso!"]);
?>
