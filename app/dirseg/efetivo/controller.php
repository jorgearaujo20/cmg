<?php

    session_start();    
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';

    if(isset($_GET['selects'])){

        $sql = mysqli_query($conn,"SELECT * FROM situacoes");
        $dados['situacao'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['situacao'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

        $sql = mysqli_query($conn,"SELECT * FROM instituicoes");
        $dados['instituicao'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['instituicao'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

        $sql = mysqli_query($conn,"SELECT * FROM posto_grads");
        $dados['posto_grad'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['posto_grad'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

        $sql = mysqli_query($conn,"SELECT * FROM tipo_acessos");
        $dados['tipo'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['tipo'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

        $sql = mysqli_query($conn,"SELECT * FROM nivel_acessos");
        $dados['nivel'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['nivel'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

        $sql = mysqli_query($conn,"SELECT * FROM diretorias");
        $dados['diretoria'] = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['diretoria'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

    }

    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY p.id ASC LIMIT 10' : 'WHERE (e.code LIKE "'.$_GET['pesquisa'].'%" OR e.nome LIKE "%'.$_GET['pesquisa'].'%")';
    //$dados = $query;
        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,i.nome insti,s.nome sit,p.nome pg, 
                                          t.nome tipo,n.nome nivel,d.nome diretoria
                                    FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                          INNER JOIN instituicoes i ON e.id_instituicao = i.id
                                          INNER JOIN situacoes s ON e.id_situacao = s.id
                                          INNER JOIN posto_grads p ON e.id_posto_grad = p.id
                                          INNER JOIN tipo_acessos t ON t.id = a.id_tipo_acesso
                                          INNER JOIN nivel_acessos n ON n.id = a.id_nivel_acesso
                                          INNER JOIN diretorias d ON d.id = e.id_diretoria
                                    $query");

            $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){
            $dados['lista'] .= '<tr>
                          <td>'.$row['code'].'</td>
                          <td>'.$row['insti'].'</td>
                          <td>'.$row['pg'].'</td>
                          <td>'.$row['nome'].'</td>
                          <td>'.$row['diretoria'].'</td>
                          <td>
                            <a href="#" class="btn btn-visual btn-info btn-sm" data-id='.$row['id'].'>
                                <i class="fas fa-eye"></i>
                            </a>
                          </td>
                       </tr>';
        }

    }   

    //Dadso detalhes visualização efetivo
    if(isset($_GET['visualizacao-efetivo'])){

        $id_efetivo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT e.code,e.nome,i.nome insti,s.nome sit,p.nome pg, 
                                          t.nome tipo,n.nome nivel,d.nome diretoria,te.nome tela
                                    FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                          INNER JOIN instituicoes i ON e.id_instituicao = i.id
                                          INNER JOIN situacoes s ON e.id_situacao = s.id
                                          INNER JOIN posto_grads p ON e.id_posto_grad = p.id
                                          INNER JOIN tipo_acessos t ON t.id = a.id_tipo_acesso
                                          INNER JOIN nivel_acessos n ON n.id = a.id_nivel_acesso
                                          INNER JOIN diretorias d ON e.id_diretoria = d.id
                                          INNER JOIN telas te ON te.id = a.id_tela
                                    WHERE e.id = '$id_efetivo'");

        $row = mysqli_fetch_assoc($sql);

        $dados = ['btns'=>'<a href="#" class="btn btn-edit btn-warning btn-sm" data-id='.$id_efetivo.' data-toggle="tooltip"                    data-placement="top" title="Alterar informações do Usuário.">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="#" class="btn btn-del btn-danger btn-sm" data-id='.$id_efetivo.' data-toggle="tooltip" data-placement="top" title="Excluir Usuário.">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <a href="#" class="btn btn-senha btn-success btn-sm" data-id='.$id_efetivo.' data-toggle="tooltip" data-placement="top" title="Zerar a senha.">
                                <i class="fas fa-lock-open"></i>
                            </a>',
                  'detalhe'=>'<ul class="list-unstyled">
                                 <li><strong>Matrícula:</strong> '.$row['code'].'</li>
                                 <li><strong>Nome:</strong> '.$row['nome'].'</li>
                                 <li><strong>Situação:</strong> '.$row['sit'].'</li>
                                 <li><strong>Posto/Graduação:</strong> '.$row['pg'].'</li>
                                 <li><strong>Instituição:</strong> '.$row['insti'].'</li>
                                 <li><strong>Diretoria:</strong> '.$row['diretoria'].'</li>
                                 <li><strong>Tela do Sistema:</strong> '.$row['tela'].'</li>
                                 <li><strong>Tipo de Acesso:</strong> '.$row['tipo'].'</li>
                                 <li><strong>Nível de Acesso:</strong> '.$row['nivel'].'</li>
                               </ul>'];

    }
    
    if(isset($_POST['form-cad-efetivo'])){

        $code = $_POST['code'];
        $formato_a = '.-';
        $formato_b = '--';
        $conteudo_ct = strtr($code, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $code = $conteudo_br;

        $nome = $conteudo_br;
        $nome = $_POST['nome'];
        $formato_a = '`';
        $formato_b = '-';
        $conteudo_ct = strtr($nome, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $nome = strtoupper($conteudo_br);

        $situacao = $_POST['situacao'];
        $instituicao = $_POST['instituicao'];
        $posto_grad = $_POST['posto_grad'];
        $diretoria = $_POST['diretoria'];
        $nivel = $_POST['nivel'] != 'Selecione' ? $_POST['nivel'] : 3;

        if($diretoria == 5){
            $tela = 1;
        }elseif($diretoria == 4){
            $tela = 2;
        }else{
            $tela = 5;
        }

        // $dados = [$code,$nome,$situacao,$instituicao,$posto_grad,$tipo,$nivel]; 

        $dados = true;

        $sql = mysqli_query($conn,"SELECT code FROM efetivos 
                                   WHERE code = '$code'");

        if(mysqli_num_rows($sql) <= 0){

            mysqli_query($conn,"INSERT INTO efetivos (code,id_instituicao,id_situacao,id_posto_grad,id_diretoria,nome)
                                   VALUES ('$code','$instituicao','$situacao','$posto_grad','$diretoria','$nome')");

            $id = mysqli_insert_id($conn);
            
            mysqli_query($conn,"INSERT INTO acessos 
                        (efetivo_id,id_status,acesso,senha,id_tipo_acesso,id_nivel_acesso,id_tela)
                                VALUES 
                        ('$id',1,0,'$senha',3,3,'$tela')");
        }else{

            $dados = false;
        }

    } 

    if(isset($_GET['puxar-dados-editar'])){

        $id_efetivo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,i.id insti,s.id sit,p.id pg, 
                                          t.id tipo,n.id nivel,d.id diretoria,te.id tela
                                    FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                          INNER JOIN instituicoes i ON e.id_instituicao = i.id
                                          INNER JOIN situacoes s ON e.id_situacao = s.id
                                          INNER JOIN posto_grads p ON e.id_posto_grad = p.id
                                          INNER JOIN tipo_acessos t ON t.id = a.id_tipo_acesso
                                          INNER JOIN nivel_acessos n ON n.id = a.id_nivel_acesso
                                          INNER JOIN diretorias d ON e.id_diretoria = d.id
                                          INNER JOIN telas te ON te.id = a.id_tela
                                    WHERE e.id = '$id_efetivo'");

        $dados = mysqli_fetch_assoc($sql);

    }

    if(isset($_POST['form-edit-efetivo'])){

        $id = $_POST['id'];
        $code = $_POST['code'];
        $formato_a = '.-';
        $formato_b = '--';
        $conteudo_ct = strtr($code, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $code = $conteudo_br;

        $nome = $conteudo_br;
        $nome = $_POST['nome'];
        $formato_a = '`';
        $formato_b = '-';
        $conteudo_ct = strtr($nome, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $nome = strtoupper($conteudo_br);

        $situacao = $_POST['situacao'];
        $instituicao = $_POST['instituicao'];
        $posto_grad = $_POST['posto_grad'];
        $diretoria = $_POST['diretoria'];
        $tipo = $_POST['tipo'];
        $nivel = $tipo != 2 ? $_POST['nivel'] : 3;

        $sql = mysqli_query($conn,"UPDATE efetivos e 
                                   INNER JOIN acessos a ON a.efetivo_id = e.id
                                         SET
                                         e.code = '$code',
                                         e.id_instituicao = '$instituicao',
                                         e.id_posto_grad = '$posto_grad',
                                         e.nome = '$nome',
                                         e.id_diretoria = '$diretoria',
                                         a.id_tipo_acesso = '$tipo',
                                         a.id_nivel_acesso = '$nivel'
                                    WHERE e.id = '$id'");

    }

    if(isset($_GET['delete-efetivo'])){

        $id_efetivo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM efetivos 
                            WHERE id = '$id_efetivo'");

    }

    //Zerar senha do usuário
    if(isset($_GET['zerar-senha-efetivo'])){

        $id_efetivo = $_GET['id'];

        mysqli_query($conn,"UPDATE acessos SET 
                                   acesso = 0
                            WHERE efetivo_id = '$id_efetivo'");

    }


    echo json_encode($dados);

?>