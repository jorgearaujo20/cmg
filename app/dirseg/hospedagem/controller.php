<?php

    session_start();    
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../componentes/buttons/button.php';
    include_once '../../componentes/selects/select.php';
    include_once '../../componentes/btnPermissao/permissao.php';
    include_once '../../../lib/lib_converte_lat_lng_grau.php';

    $id_usuario_sistema = $_SESSION['ID'];

    if(isset($_GET['selects'])){

        $dados = ['cidade_id'=>selectsId($conn,'cidades'),
                  'cidade_nome'=>selectsNome($conn,'cidades')
                 ];

    }

    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY h.id LIMIT 4' : 'WHERE (h.nome LIKE "%'.$_GET['pesquisa'].'%" OR c.nome LIKE "%'.$_GET['pesquisa'].'%")';
    //$dados = $query;
        $sql = mysqli_query($conn,"SELECT h.*,c.nome cidade FROM hospedagens h
                                          INNER JOIN cidades c ON c.id = h.id_cidade
                                   $query");

            $dados = '';
            

        while($row = mysqli_fetch_assoc($sql)){

            $btn_permissao = permissaoUsuario($conn,$id_usuario_sistema) ? '<a href="#" class="btn btn-del btn-danger btn-sm" data-id='.$row['id'].'>
                                    <i class="fas fa-trash"></i>
                              </a>' : '';

            $dados .= '<tr>
                          <td>'.$row['nome'].'</td>
                          <td>'.$row['cidade'].'</td>
                          <td>'.$row['geolocalizacao'].'</td>
                          <td>
                            <a href="#" class="btn btn-visual btn-info btn-sm" 
                               data-id="'.$row['id'].'">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </a>
                            <a href="#" class="btn btn-edit btn-warning btn-sm" data-id='.$row['id'].'>
                                <i class="fas fa-edit"></i>
                            </a>
                            '.$btn_permissao.'
                          </td>
                       </tr>';
        }

    } 

    if(isset($_POST['form-cad-hospedagem'])){

        $nome_local = strtoupper($_POST['nome_local']);
        $id_cidade = $_POST['cidade'];

        $endereco = $_POST['endereco'];
        $formato_a = '`\'';
        $formato_b = '--';
        $conteudo_ct = strtr($endereco, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $endereco = $conteudo_br;

        $ponto_referencia = $_POST['ponto_referencia'];
        $geolocalizacao = $_POST['geolocalizacao'];
        $observacao = $_POST['observacao'];        

         $dados = [$nome_local,$id_cidade,$endereco,$ponto_referencia,$geolocalizacao,$observacao]; 

        $sql = mysqli_query($conn,"INSERT INTO hospedagens
                                    (id_cidade,nome,endereco,ponto_referencia,geolocalizacao,observacao) 
                                                    VALUES 
                                    ('$id_cidade','$nome_local','$endereco','$ponto_referencia','$geolocalizacao','$observacao')");
    }

    if(isset($_GET['editar-hospedagem'])){

        $sql = mysqli_query($conn,"SELECT h.*,c.nome cidade FROM hospedagens h
                                          INNER JOIN cidades c ON c.id = h.id_cidade
                                   WHERE h.id = '".$_GET['id']."'");

        $dados = mysqli_fetch_assoc($sql);

    }

    if(isset($_POST['form-edit-hospedagem'])){

        $id_hospedagem = $_POST['id'];
        $nome_local = strtoupper($_POST['nome_local']);
        $cidade = $_POST['cidade'];
        $endereco = strtoupper($_POST['endereco']);
        $ponto_referencia = $_POST['ponto_referencia'];
        $geolocalizacao = $_POST['geolocalizacao'];
        $observacao = $_POST['observacao'];

        mysqli_query($conn,"UPDATE hospedagens SET
                                   nome = '$nome_local',
                                   endereco = '$endereco',
                                   ponto_referencia = '$ponto_referencia',
                                   geolocalizacao = '$geolocalizacao',
                                   observacao = '$observacao'
                            WHERE id = '$id_hospedagem'");                     

    }

    if(isset($_GET['visual-hospedagem'])){

        $id_hospedagem = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT h.*,c.nome cidade FROM hospedagens h
                                          INNER JOIN cidades c ON c.id = h.id_cidade
                                   WHERE h.id = '$id_hospedagem'");

        $row = mysqli_fetch_assoc($sql);

        $dados = ['data'=>!empty($row['updated']) ? ''.date('d/m/Y',strtotime($row['updated'])).'' : ''.date('d/m/Y',strtotime($row['created'])).'',
                  'detalhe'=>'<ul class="list-unstyled">
                                 <li><strong>Nome Local:</strong> '.$row['nome'].'</li>
                                 <li><strong>Cidade:</strong> '.$row['cidade'].'</li>
                                 <li><strong>Endereço:</strong> '.$row['endereco'].'</li>
                                 <li><strong>Ponto de Referência:</strong> '.$row['ponto_referencia'].'</li>
                                 <li><strong>Geolocalização:</strong> '.$row['geolocalizacao'].'</li>
                                 <li><strong>Observação:</strong> '.$row['observacao'].'</li>
                               </ul>'   
                 ];

    }

    if(isset($_GET['selecao-cidade-map'])){
        $id_cidade = $_GET['id_cidade'];

        $sql = mysqli_query($conn,"SELECT * FROM cidades
                                   WHERE id = '$id_cidade'");
        $row = mysqli_fetch_assoc($sql);
        $dados = ['nome'=>$row['nome'],'id'=>$row['id']];
        
    }

    if(isset($_GET['delete-hospedagem'])){

        $id_hospedagem = $_GET['id'];

        mysqli_query($conn,"DELETE FROM hospedagens WHERE id = '$id_hospedagem'");

    }

    echo json_encode($dados);