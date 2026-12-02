<?php

    function permissaoUsuario($conn,$id){
        $sql= mysqli_query($conn,"SELECT id FROM acessos
                                  WHERE efetivo_id = '$id'
                                  AND id_nivel_acesso = 1");
        if(mysqli_num_rows($sql) > 0){
            return true;
        }
        return false;
    }

?>