<?php

// Funcao upload com redimensionamento da imagem
function uploadImgResize($image, $destiny, $width, $height)
{
    // Verificar se existe o diretorio de destino, diretorio que deve receber a imagem
    if (!file_exists($destiny)) {
        // Criar o diretorio no servidor
        mkdir($destiny, 0755);
    }

    $image_ex = pathinfo($image['name'],PATHINFO_EXTENSION);
    $image_ex_lc = strtolower($image_ex);
    $image_name = uniqid('foto-',true).'.'.$image_ex_lc;

    // Validar a extensao da imagem, conforme a extensao da imagem chama a funcao para redimensionar
    switch ($image['type']) {
        case 'image/png';
        case 'image/x-png';
            // Criar uma nova imagem a partir de um arquivo
            $image_temp = imagecreatefrompng($image['tmp_name']);

            // Redimensionar a imagem
            $img_resized = resizeImagem($image_temp, $width, $height);

            // Realizar o upload da imagem redimensionada
            if (imagepng($img_resized, $destiny . $image_name, 3)) {// Aumentei a qualidade tamanho
                return $image_name;
            } else {
                return false;
            }
        case 'image/jpeg';
        case 'image/pjpeg';
            
            // Criar uma nova imagem a partir de um arquivo
            $image_temp = imagecreatefromjpeg($image['tmp_name']);

            // Redimensionar a imagem 
            $img_resized = resizeImagem($image_temp, $width, $height);

            // Realizar o upload da imagem redimensionada
            if (imagejpeg($img_resized, $destiny . $image_name, 60)) {// Aumentei a qualidade 60%
                return $image_name;
            } else {
                return false;
            }
        default:
            return false;
    }
}

    function uploadImgResizeIdKm($image, $destiny, $id_km, $width = 1600, $height = 1200)
        {
             // 1. Criar pasta do mês atual no formato "12-2025/"
                $monthFolder = date("m-Y") . "/";
                $monthPath = rtrim($destiny, "/") . "/" . $monthFolder;

                // Criar diretório do mês, caso não exista
                if (!file_exists($monthPath)) {
                    mkdir($monthPath, 0755, true);
                }

                // 2. Criar pasta do ID do KM: "12-2025/15/"
                $kmFolder = $id_km . "/";
                $fullPath = $monthPath . $kmFolder;

                if (!file_exists($fullPath)) {
                    mkdir($fullPath, 0755, true);
                }

                // Agora o destino REAL passa a ser a pasta do mês + id_km
                $destiny = $fullPath;

            $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
            $image_name = uniqid("foto-", true) . "." . $ext;

            switch ($image['type']) {

                case 'image/png':
                case 'image/x-png':
                    $image_temp = imagecreatefrompng($image['tmp_name']);
                    $img_resized = resizeImagem($image_temp, $width, $height);

                    // Melhor qualidade sem arquivo gigante
                    if (imagepng($img_resized, $destiny . $image_name, 2)) {
                        return $image_name;
                    }
                    return false;

                case 'image/jpeg':
                case 'image/pjpeg':
                    $image_temp = imagecreatefromjpeg($image['tmp_name']);
                    $img_resized = resizeImagem($image_temp, $width, $height);

                    // Qualidade ideal: 80 (muito boa e tamanho pequeno)
                    if (imagejpeg($img_resized, $destiny . $image_name, 80)) {
                        return $image_name;
                    }
                    return false;

                default:
                    return false;
            }
        }

    function resizeImagem($image_temp, $max_width, $max_height)
        {
            $original_width  = imagesx($image_temp);
            $original_height = imagesy($image_temp);

            // Mantém proporção
            $ratio = min($max_width / $original_width, $max_height / $original_height);

            $new_width  = intval($original_width * $ratio);
            $new_height = intval($original_height * $ratio);

            // Cria a nova imagem redimensionada mantendo a proporção
            $img_resized = imagecreatetruecolor($new_width, $new_height);

            // Melhor qualidade no redimensionamento
            imagecopyresampled(
                $img_resized,
                $image_temp,
                0, 0, 0, 0,
                $new_width, $new_height,
                $original_width, $original_height
            );

            return $img_resized;
        }
