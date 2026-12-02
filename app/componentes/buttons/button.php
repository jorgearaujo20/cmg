<?php

    function buttonCustom($href,$progress,$color,$icon,$nome,$size,$nomeBtn,$id){

        $progress = $progress ? 'btn-progress' : '';
        $icon = !empty($icon) ? $icon : '';

     return '<div class="buttons">
                <a href="'.$href.'" class="btn btn-'.$size.' '.$nomeBtn.' btn-'.$color.'" btn-outline-primary data-id="'.$id.'"><i class="'.$icon.'"></i> '.$nome.'</a>
              </div>';
    }

?>