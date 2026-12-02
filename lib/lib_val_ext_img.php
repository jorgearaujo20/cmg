<?php

// Validar a extensao da imagem
function valExtensionImg($imagem)
{    
    switch ($imagem) {
        case 'image/png';
        case 'image/x-png';
            return true;
        case 'image/jpeg';
        case 'image/pjpeg';
            return true;
        default:
            return false;
    }
}
