<?php

function converterEmGraus($lat_lng){

    if(!empty($lat_lng)){ 
    //Convertendo a LATITUDE
    $lat_lng = explode(',',$lat_lng);
    //separando a Latitude da Longitude
    $lat = $lat_lng[0];    
    //Separando o Grau dos Minutos e Segundos
    $lat = explode('.',$lat);
    $lat_grau = $lat[0];
    //fazendo um laço para multiplicar todos os números encontrados por 10
    for($i=1;$i<=strlen($lat[1]);$i++){    
        $result_lat[$i] = 10;
    };
    //Resultado da multiplicação dentro do array dos minutos
    $result_lat = array_product($result_lat);
    //transformando em minutos
    $lat = ($lat[1]/$result_lat)*60;
    //Separando os minutos dos segundos
    $lat_min = explode('.',$lat);
    $lat_min = $lat_min[0];
    //fazendo um laço para multiplicar todos os números encontrados por 10
    for($i=1;$i<=strlen($lat_min[1]);$i++){    
        $result_lat1[$i] = 10;
    };
    //Resultado da multiplicação dentro do array dos segundos
    $result_lat1 = array_product($result_lat1);
    //transformando em segundos
    $lat_seg = ($lat_min[1]/$result_lat1)*60;
    //Separando os segundos
    $lat_seg = explode('.',$lat_seg);
    $lat_seg = $lat_seg[0];
    //Resultado dad transformação de latitude em graus
    $latitude = $lat_grau.'°'.$lat_min.'´'.$lat_seg.'´´';

    //Convertendo a LONGITUDE
    $lng = $lat_lng[1];

    $lng = explode('.',$lng);
    $lng_grau = $lng[0];
    //fazendo um laço para multiplicar todos os números encontrados por 10
    for($i=1;$i<=strlen($lng[1]);$i++){    
        $result_lng[$i] = 10;
    };
    //Resultado da multiplicação dentro do array dos minutos
    $result_lng = array_product($result_lng);
    //transformando em minutos
    $lng = ($lng[1]/$result_lng)*60;
    //Separando os minutos dos segundos
    $lng_min = explode('.',$lng);
    $lng_min = $lng_min[0];
    //fazendo um laço para multiplicar todos os números encontrados por 10
    for($i=1;$i<=strlen($lng_min[1]);$i++){    
        $result_lng1[$i] = 10;
    };
    //result_lngado da multiplicação dentro do array dos segundos
    $result_lng1 = array_product($result_lng1);
    //transformando em segundos
    $lng_seg = ($lng_min[1]/$result_lng1)*60;
    //Separando os segundos
    $lng_seg = explode('.',$lng_seg);
    $lng_seg = $lng_seg[0];
    //result_lngado dad transformação de lngitude em graus
    $logintude = $lng_grau.'°'.$lng_min.'´'.$lng_seg.'´´';

       return $latitude.','.$logintude;
    }
        return '';

}