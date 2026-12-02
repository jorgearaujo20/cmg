<?php 

    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

         
    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? 'WHERE e.id_posto_grad > 6 ORDER BY e.id_posto_grad,e.nome DESC LIMIT 10' : 'WHERE (e.nome LIKE "%'.$_GET['pesquisa'].'%" OR e.code LIKE "%'.$_GET['pesquisa'].'%") AND e.id_posto_grad > 6';

        $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,i.nome instituicao,
                                          p.sigla posto_grad,s.nome situacao 
                                   FROM efetivos e
                                          INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad
                                          INNER JOIN status s ON s.id = id_situacao
                                    $query");
            $dados['lista'] = '';

            while($row = mysqli_fetch_assoc($sql)){

                $sql0 = mysqli_query($conn,"SELECT vencimento_cnh FROM efetivo_detalhes
                                            WHERE id_efetivo = '".$row['id']."'");
                    $habilitacao = '<strong><span class="text-warning">Não Informado</span></strong>';
                if(mysqli_num_rows($sql0) > 0){
                    $row0 = mysqli_fetch_assoc($sql0);
                    $date_current = strtotime(date('Y-m-d'));
                    $date_sistem = strtotime($row0['vencimento_cnh']);

                    switch (true) {
                        case $date_sistem <= $date_current:
                            $habilitacao = '<strong><span class="text-danger">Vencida</span></strong>';
                            break;
                        case $date_sistem > $date_current:      
                                $dias = ($date_sistem - $date_current)/86400;
                            if($dias <= 30){
                                $dias;
                                $habilitacao = '<strong><span class="text-warning">Faltam '.$dias.' </span></strong>';
                              } else {
                                $habilitacao = '<strong><span class="text-success">Em dias</span></strong>';
                              }                                               
                            break;
                    }
                }

                $situacao = $row['situacao'] == 'ATIVO' ? '<a href="#" class="btn-situacao" data-id="'.$row['id'].'" data-situacao="'.$row['situacao'].'" data-toggle="tooltip" data-placement="top" title="Usuário Ativo."><i class="fas fa-lock-open text-success"></i></a>' : '<a href="#" class="btn-situacao" data-id="'.$row['id'].'" data-situacao="'.$row['situacao'].'" data-toggle="tooltip" data-placement="top" title="Usuário Inativo."><i class="fas fa-lock text-danger"></i></a>';

                $dados['lista'] .= '<tr>
                              <td class="d-none d-sm-table-cell">'.$row['code'].'</td>
                              <td class="d-none d-sm-table-cell">'.$row['posto_grad'].'</td>
                              <td>'.$row['instituicao'].' - '.$row['nome'].'</td> 
                              <td>'.$habilitacao.'</td>
                              <td>
                                <a href="#" class="btn btn-info btn-sm btn-reset-senha" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Zerar Senha do Usuário.">
                                    <i class="fas fa-key"></i>
                                </a>
                              </td>
                           </tr>';
            }

    }

    //Resetar senha do usuario
    if(isset($_GET['resetar-senha-usuario'])){

        $id_efetivo = $_GET['id'];

        mysqli_query($conn,"UPDATE acessos SET
                                   acesso = 0
                            WHERE efetivo_id = '$id_efetivo'");

    }

    echo json_encode($dados);
?>