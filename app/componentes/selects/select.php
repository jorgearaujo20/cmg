<?php

    function selectsId($conn,$table,$permissao){

        $pertence = $permissao == 1 ? '' : 'WHERE id = 2';

        $sql = mysqli_query($conn,"SELECT * FROM $table
                                   $pertence");

            $dados = '<option value="">Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }
        return $dados;
    }

    function selectsNome($conn,$table){

        $sql = mysqli_query($conn,"SELECT * FROM $table");

            $dados = '<option value="">Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<option value="'.$row['nome'].'">'.$row['nome'].'</option>';
        }
        return $dados;
    }

?>