<?php
    session_start();
    include_once '../../config/config.php';
    include_once '../../config/connect.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');

    $sql = mysqli_query($conn,"SELECT id_diretoria FROM efetivos WHERE id = '$id_usuario_sistema'");
    $row = mysqli_fetch_assoc($sql);
    $id_diretoria = $row['id_diretoria'];

    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? '' : 'WHERE e.nome LIKE "%'.$_GET['pesquisa'].'%" OR e.code LIKE "%'.$_GET['pesquisa'].'%"';
        $dados['lista'] = '';

             switch ($_GET) {
                case empty($_GET['pesquisa']):
                    $sql = mysqli_query($conn,"SELECT * FROM efetivo_lista_permuta ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($sql)){
                        $permutado = '';
                        $permutante = '';
                                $sql2 = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla FROM efetivos e
                                                                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                            WHERE e.id = '".$row['id_permutado']."' AND e.id_diretoria = '$id_diretoria'");
                                if(mysqli_num_rows($sql2) > 0){
                                    $row2 = mysqli_fetch_assoc($sql2);
                                    $permutado = $row2['sigla'].' - '.$row2['nome'];
                                }                                
                                
                                $sql3 = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla FROM efetivos e
                                                                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                            WHERE e.id = '".$row['id_permutante']."' AND e.id_diretoria = '$id_diretoria'");
                                if(mysqli_num_rows($sql2) > 0){
                                    $row3 = mysqli_fetch_assoc($sql3);
                                    $permutante = $row3['sigla'].' - '.$row3['nome'];
                                }                                

                         if($row['autorizacao'] == 0){
                            if($row['solicitacao'] == 0){
                                $autorizacao = 'AGUARDANDO';
                                $color = 'text-warning';
                                $btn = '<a href="#" class="text-success btn-autorizacao btn" data-id="'.$row['id'].'"><i class="fas fa-users"></i></a>';
                            }elseif($row['solicitacao'] == 1){
                                $autorizacao = 'AGUARDANDO';
                                $color = 'text-info';
                                $btn = '<a href="#" class="text-success btn-autorizacao btn" data-id="'.$row['id'].'"><i class="fas fa-users"></i></a>';
                            }else{
                                $autorizacao = 'PERMUTANTE NEGOU';
                                $color = 'text-danger';
                                $btn = '<a href="#" class="text-danger btn" data-id="'.$row['id'].'"><i class="fas fa-users"></i></a>';
                            }
                         }elseif($row['autorizacao'] == 1){
                            $autorizacao = 'DEFERIDO';
                            $color = 'text-success';
                            $btn = '<a href="#" class="text-info btn-print btn" data-id="'.$row['id'].'"><i class="fas fa-print"></i></a>';
                         }elseif($row['autorizacao'] == 2){ 
                            $autorizacao = 'INDEFERIDO';
                            $color = 'text-danger';
                            $btn = '<a href="#" class="text-info btn-print btn" data-id="'.$row['id'].'"><i class="fas fa-print"></i></a>';
                         }

                        if(!empty($permutado) && !empty($permutante)){

                            $dados['lista'] .= '<tr class="'.$color.'">
                                                    <td>'.$permutado.'</td>
                                                    <td>'.date('d/m/Y',strtotime($row['data_escalado'])).'</td>
                                                    <td>'.$permutante.'</td>
                                                    <td>'.date('d/m/Y',strtotime($row['data_permutante'])).'</td>
                                                    <td>'.$row['motivo'].'</td>
                                                    <td>'.$autorizacao.'</td>
                                                    <td>
                                                        '.$btn.'
                                                    </td>
                                                </tr>';
                        }                    
                    }
                break;                
                default:
                    $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla FROM efetivos e
                                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                WHERE (e.nome LIKE '%".$_GET['pesquisa']."%' OR e.code LIKE '%".$_GET['pesquisa']."%') 
                                                AND e.id_diretoria = '$id_diretoria'");
                     while($row = mysqli_fetch_assoc($sql)){
        
                        $sql0 = mysqli_query($conn,"SELECT * FROM efetivo_lista_permuta
                                                    WHERE id_permutado = '".$row['id']."'
                                                    OR id_permutante = '".$row['id']."'");
                        if(mysqli_num_rows($sql0) > 0){
                            $row0 = mysqli_fetch_assoc($sql0);
                                
                                $sql1 = mysqli_query($conn,"SELECT * FROM efetivo_lista_permuta
                                                            WHERE id = '".$row0['id']."'");
                                $row1 = mysqli_fetch_assoc($sql1);                
                                
                                 $sql2 = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla FROM efetivos e
                                                                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                              WHERE e.id = '".$row1['id_permutado']."'");
                                 $row2 = mysqli_fetch_assoc($sql2);
                                 $permutado = $row2['code'].' - '.$row2['sigla'].' - '.$row2['nome'];
                                 
                                 $sql3 = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla FROM efetivos e
                                                                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                              WHERE e.id = '".$row1['id_permutante']."'");
                                 $row3 = mysqli_fetch_assoc($sql3);
                                 $permutante = $row3['code'].' - '.$row3['sigla'].' - '.$row3['nome'];               
                                 
                                 switch ($row0['autorizacao']) {
                                    case 0:
                                        $autorizacao = 'AGUARDANDO';
                                        $color = 'text-warning';
                                        $btn = '<a href="#" class="text-success btn-autorizacao btn" data-id="'.$row['id'].'"><i class="fas fa-users"></i></a>';
                                    break; 
                                    case 1:
                                        $autorizacao = 'DEFERIDO';
                                        $color = 'text-success';
                                        $btn = '<a href="#" class="text-info btn-print btn" data-id="'.$row['id'].'"><i class="fas fa-print"></i></a>';
                                    break;               
                                    default:
                                        $autorizacao = 'INDEFERIDO';
                                        $color = 'text-danger';
                                        $btn = '<a href="#" class="text-info btn-print btn" data-id="'.$row['id'].'"><i class="fas fa-print"></i></a>';
                                    break;
                                }

                    $dados['lista'] .= '<tr class="'.$color.'">
                                            <td>'.$permutado.'</td>
                                            <td>'.date('d/m/Y',strtotime($row['data_escalado'])).'</td>
                                            <td>'.$permutante.'</td>
                                            <td>'.date('d/m/Y',strtotime($row['data_permutante'])).'</td>
                                            <td>'.$row['motivo'].'</td>
                                            <td>'.$autorizacao.'</td>
                                            <td>
                                                '.$btn.'
                                            </td>
                                        </tr>';
                            }

                        }
                break;
             }             
    }

    //################################################### Button de authorization ######################################
    if(isset($_GET['autorizacao-permuta'])){

        $id_permuta = $_GET['id'];
        $autorizacao = $_GET['auto'];
        $code = $_GET['code'];
        $senha = $_GET['senha'];

        $sql = mysqli_query($conn,"SELECT e.id,a.senha FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                   WHERE e.code = '$code' AND a.id_status = 1 AND
                                   a.id_tipo_acesso = 4");
        if(mysqli_num_rows($sql) <= 0){
            $dados = 'UNAUTHORIZED USER!';
        }else{
            $row = mysqli_fetch_assoc($sql);
            $dados = 'AUTHORIZATION SUCCESS!';

            if(password_verify($senha, $row['senha'])){ 

                $sql0 = mysqli_query($conn,"SELECT id FROM efetivo_lista_permuta
                                            WHERE id = '$id_permuta' AND
                                            solicitacao = 0"); 
                 if(mysqli_num_rows($sql0) <= 0){
                    
                        mysqli_query($conn,"UPDATE efetivo_lista_permuta SET 
                                           autorizacao = '$autorizacao'
                                    WHERE id = '$id_permuta'");

                        $sql0 = mysqli_query($conn,"SELECT id FROM efetivo_autorizacao_permutas
                                                    WHERE id_permuta = '$id_permuta'");
                        if(mysqli_num_rows($sql0) <= 0){
                            mysqli_query($conn,"INSERT INTO efetivo_autorizacao_permutas (id_usuario_sistema,id_permuta,autorizacao) VALUES ('$id_usuario_sistema','$id_permuta','$autorizacao')");
                        }else{
                            mysqli_query($conn,"UPDATE efetivo_autorizacao_permutas SET
                                                    autorizacao = '$autorizacao'
                                                WHERE id_permuta = '$id_permuta'");
                        }
                 }else{
                    $dados = 'AGUARDE O PERMUTANTE ACEITAR A SOLICITAÇÃO!';
                 }     
                
            }else{
                $dados = 'PASSWORD NOT CHECKED!';
            }
        }

        

    }

    echo json_encode($dados);
?>