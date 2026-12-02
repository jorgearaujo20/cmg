<?php

    session_start();    
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../componentes/buttons/button.php';
    include_once '../../componentes/selects/select.php';
    include_once '../../../lib/lib_converte_lat_lng_grau.php';

    $id_usuario_sistema = $_SESSION['ID'];

    if(isset($_GET['selects'])){

        $dados = ['regiao'=>selectsId($conn,'regioes'),
                  'unidade'=>selectsId($conn,'unidades'),
                  'cidade'=>selectsNome($conn,'cidades')
                 ];
    }

    if(isset($_GET['select-hospedagem'])){
        $id_cidade = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM hospedagens
                                   WHERE id_cidade = '$id_cidade'");
            $dados = '<option selected>Selecione</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }
    }

    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY c.id LIMIT 4' : 'WHERE (c.nome LIKE "%'.$_GET['pesquisa'].'%" OR r.nome LIKE "%'.$_GET['pesquisa'].'%" OR u.nome LIKE "%'.$_GET['pesquisa'].'%")';
    //$dados = $query;
        $sql = mysqli_query($conn,"SELECT c.id,c.nome cidade,r.nome regiao,u.nome unidade FROM cidades c
                                          INNER JOIN regioes r ON r.id = c.id_regiao
                                          INNER JOIN unidades u ON u.id = c.id_unidade
                                   $query");

            $dados = '';
            

        while($row = mysqli_fetch_assoc($sql)){

            $sql1 = mysqli_query($conn,"SELECT COUNT(id) AS total FROM detalhe_cidades 
                                        WHERE id_cidade = '".$row['id']."'");
            $row1 = mysqli_fetch_assoc($sql1);

            $situacao = $row1['total'] == 0 ? 1 : 2;

            $dados .= '<tr>
                          <td>'.strtoupper($row['cidade']).'</td>
                          <td>'.$row['regiao'].'</td>
                          <td>'.$row['unidade'].'</td>
                          <td>
                            <a href="#" class="btn btn-detalhes btn-info btn-sm" 
                               data-id="'.$row['id'].'" data-situacao="'.$situacao.'">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </a>
                            <a href="#" class="btn btn-edit btn-warning btn-sm" data-id='.$row['id'].'>
                                <i class="fas fa-edit"></i>
                            </a>
                            
                          </td>
                       </tr>';
        }

    }   
    
    if(isset($_POST['form-cad-cidade'])){

        $cidade = strtoupper($_POST['cidade']);
        $regiao = $_POST['regiao'];
        $unidade = $_POST['unidade'];        

         //$dados = [$code,$nome,$situacao,$instituicao,$posto_grad,$tipo,$nivel]; 

        $sql = mysqli_query($conn,"INSERT INTO cidades 
                                    (nome,id_regiao,id_unidade) 
                                                    VALUES 
                                    ('$cidade','$regiao','$unidade')");
    } 

    if(isset($_GET['puxar-dados-editar'])){

        $sql = mysqli_query($conn,"SELECT c.id,c.nome cidade,r.id regiao,u.id unidade FROM cidades c
                                            INNER JOIN regioes r ON r.id = c.id_regiao
                                            INNER JOIN unidades u ON u.id = c.id_unidade
                                   WHERE c.id = '".$_GET['id']."'");

        $dados = mysqli_fetch_assoc($sql);

    }

    if(isset($_GET['detalhe-cidade'])){

        $id_cidade = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT c.id id_cidade,c.nome cidade,r.nome regiao,u.nome unidade,
                                          d.*
                                   FROM cidades c
                                            INNER JOIN regioes r ON r.id = c.id_regiao
                                            INNER JOIN unidades u ON u.id = c.id_unidade
                                            LEFT JOIN detalhe_cidades d ON d.id_cidade = c.id 
                                    WHERE c.id = '$id_cidade' LIMIT 1");

        $row = mysqli_fetch_assoc($sql);

        $dados = ['cidade'=>$row['cidade'],
                  'regiao'=>$row['regiao'],
                  'unidade'=>$row['unidade'],
                  'data'=>empty($row['updated']) ? date('d/m/Y',strtotime($row['created'])) : date('d/m/Y',strtotime($row['updated'])),
                  'btn_edit_detalhe_cidade'=>'<button class="btn btn-warning btn-edit-detalhe-cidade" data-id="'.$id_cidade.'">EDITAR</button><button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>',
                  'detalhe'=>'<ul class="list-unstyled">
                                 <li><strong>Hospital:</strong> '.$row['hospital'].'</li>
                                 <li><strong>Delegacia:</strong> '.$row['delegacia'].'</li>
                                 <li><strong>Hotel GE:</strong> '.$row['hotel_ge'].'</li>
                                 <li><strong>Geolocalização Hospedagem GE:</strong> '.$row['geolocalizacao_hospedagem_ge'].'</li>
                                 <li><strong>Endereço Hospedagem GE:</strong> '.$row['endereco_hospedagem_ge'].'</li>
                                 <li><strong>Hotel Efetivo:</strong> '.$row['hotel_efetivo'].'</li>
                                 <li><strong>Nome Prefeito:</strong> '.$row['nome_prefeito'].'</li>
                                 <li><strong>Residência Prefeito:</strong> '.$row['residencia_prefeito'].'</li>
                                 <li><strong>Partido Político:</strong> '.$row['partido_politico'].'</li>
                                 <li><strong>Partido Oposição:</strong> '.$row['partido_oposicao'].'</li>
                                 <li><strong>Emprego Veículo Especial:</strong> '.$row['emprego_veiculo'].'</li>
                                 <li><strong>Operadora Telefônica:</strong> '.$row['operadora_telefonica'].'</li>
                                 <li><strong>Principais Rodovias:</strong> '.$row['rodovia'].'</li>
                                 <li><strong>Facções:</strong> '.$row['faccao'].'</li>
                                 <li><strong>Obras Realizadas GE:</strong> '.$row['obra_ge'].'</li>
                                 <li><strong>CPR da Região:</strong> '.$row['cpr_regiao'].'</li>
                                 <li><strong>CIPE da Região:</strong> '.$row['cipe_regiao'].'</li>
                                 <li><strong>Bombeiro da Região:</strong> '.$row['bombeiro_regiao'].'</li>
                               </ul>'
                 ];

    }

    if(isset($_POST['form-cad-detalhe-cidade'])){

        $id_cidade = $_POST['id_cidade'];
        $hospital = strtoupper($_POST['hospital']);
        $delegacia = strtoupper($_POST['delegacia']);
        $hotel_ge = strtoupper($_POST['hotel_ge']);
        $geolocalizacao = $_POST['geolocalizacao'];

        $endereco_hospedagem_ge = $_POST['endereco_hospedagem_ge'];
        $formato_a = '`\'';
        $formato_b = '--';
        $conteudo_ct = strtr($endereco_hospedagem_ge, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $endereco_hospedagem_ge = $conteudo_br;

        $hotel_efetivo = strtoupper($_POST['hotel_efetivo']);
        $nome_prefeito = strtoupper($_POST['nome_prefeito']);
        $residencia_prefeito = strtoupper($_POST['residencia_prefeito']);
        $partido_politico = strtoupper($_POST['partido_politico']);
        $partido_oposicao = strtoupper($_POST['partido_oposicao']);
        $emprego_veiculo = strtoupper($_POST['emprego_veiculo']);
        $operadora_telefonica = implode(',',$_POST['operadora_telefonica']);
        $operadora_telefonica = strtoupper($operadora_telefonica);
        $rodovia = strtoupper($_POST['rodovia']);
        $faccao = strtoupper($_POST['faccao']);
        $obra_ge = strtoupper($_POST['obra_ge']);
        $cpr_regiao = strtoupper($_POST['cpr_regiao']);
        $cipe_regiao = strtoupper($_POST['cipe_regiao']);
        $bombeiro_regiao = strtoupper($_POST['bombeiro_regiao']);

        /* $dados = [$id_cidade,$hospital,$delegacia,$hotel_ge,$geolocalizacao,$endereco_hospedagem_ge,$hotel_efetivo,$nome_prefeito,$residencia_prefeito,$partido_politico,$partido_oposicao,$emprego_veiculo,$operadora_telefonica,$rodovia,$faccao,$obra_ge,$cpr_regiao,$cipe_regiao,$bombeiro_regiao]; */

            mysqli_query($conn,"INSERT INTO detalhe_cidades (id_cidade,hospital,delegacia,hotel_ge,geolocalizacao_hospedagem_ge,endereco_hospedagem_ge,hotel_efetivo,nome_prefeito,residencia_prefeito,partido_politico,partido_oposicao,emprego_veiculo,operadora_telefonica,rodovia,faccao,obra_ge,cpr_regiao,cipe_regiao,bombeiro_regiao,id_usuario_sistema) 
                                       VALUES 
            ('$id_cidade','$hospital','$delegacia','$hotel_ge','$geolocalizacao','$endereco_hospedagem_ge','$hotel_efetivo','$nome_prefeito','$residencia_prefeito','$partido_politico','$partido_oposicao','$emprego_veiculo','$operadora_telefonica','$rodovia','$faccao','$obra_ge','$cpr_regiao','$cipe_regiao','$bombeiro_regiao','$id_usuario_sistema')");
        
    }

    if(isset($_POST['form-edit-cidade'])){

        $id_cidade = $_POST['id'];
        $cidade = strtoupper($_POST['cidade']);
        $regiao = $_POST['regiao'];
        $unidade = $_POST['unidade'];

        /* $sql = mysqli_query($conn,"UPDATE cidades c 
                                   INNER JOIN regioes r ON r.id = c.id_regiao
                                   INNER JOIN unidades u ON u.id = c.id_unidade
                                         SET
                                         c.nome = '$cidade',
                                         e.id_instituicao = '$instituicao',
                                         e.id_posto_grad = '$posto_grad',
                                         e.nome = '$nome',
                                         a.id_tipo_acesso = '$tipo',
                                         a.id_nivel_acesso = '$nivel'
                                    WHERE e.id = '$id'"); */

        mysqli_query($conn,"UPDATE cidades SET
                                   nome = '$cidade',
                                   id_regiao = '$regiao',
                                   id_unidade = '$unidade'
                            WHERE id = '$id_cidade'");                     
//$dados = $_POST;
    }

    if(isset($_GET['delete-cidade'])){

        $id_cidade = $_GET['id'];

        mysqli_query($conn,"DELETE FROM cidades 
                            WHERE id = '$id_cidade'");

    }    

    //busca de dados para o modal de editar detalhes da cidade
    if(isset($_GET['edit-detalhe-cidade'])){

        $id_cidade = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT c.id id_cidade,c.nome cidade,r.nome regiao,u.nome unidade,d.*
                                   FROM cidades c
                                            INNER JOIN regioes r ON r.id = c.id_regiao
                                            INNER JOIN unidades u ON u.id = c.id_unidade
                                            LEFT JOIN detalhe_cidades d ON d.id_cidade = c.id 
                                    WHERE c.id = '$id_cidade'");

        $dados = mysqli_fetch_assoc($sql);

    }


    if(isset($_POST['form-edit-detalhe-cidade'])){

        $id_cidade = $_POST['id_cidade'];
        $id_detalhe_cidade = $_POST['id_detalhe_cidade'];
        $hospital = strtoupper($_POST['hospital']);
        $delegacia = strtoupper($_POST['delegacia']);
        $hotel_ge = strtoupper($_POST['hotel_ge']);
        $geolocalizacao = $_POST['geolocalizacao'];

        $endereco_hospedagem_ge = $_POST['endereco_hospedagem_ge'];
        $formato_a = '`\'';
        $formato_b = '--';
        $conteudo_ct = strtr($endereco_hospedagem_ge, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $endereco_hospedagem_ge = $conteudo_br;

        $hotel_efetivo = strtoupper($_POST['hotel_efetivo']);
        $nome_prefeito = strtoupper($_POST['nome_prefeito']);
        $residencia_prefeito = strtoupper($_POST['residencia_prefeito']);
        $partido_politico = strtoupper($_POST['partido_politico']);
        $partido_oposicao = strtoupper($_POST['partido_oposicao']);
        $emprego_veiculo = strtoupper($_POST['emprego_veiculo']);
        $operadora_telefonica = implode(',',$_POST['operadora_telefonica']);
        $operadora_telefonica = strtoupper($operadora_telefonica);
        $rodovia = strtoupper($_POST['rodovia']);
        $faccao = strtoupper($_POST['faccao']);
        $obra_ge = strtoupper($_POST['obra_ge']);
        $cpr_regiao = strtoupper($_POST['cpr_regiao']);
        $cipe_regiao = strtoupper($_POST['cipe_regiao']);
        $bombeiro_regiao = strtoupper($_POST['bombeiro_regiao']);

            mysqli_query($conn,"UPDATE detalhe_cidades SET
                                        hospital = '$hospital',
                                        delegacia = '$delegacia',
                                        hotel_ge = '$hotel_ge',
                                        geolocalizacao_hospedagem_ge = '$geolocalizacao',
                                        endereco_hospedagem_ge = '$endereco_hospedagem_ge',
                                        hotel_efetivo = '$hotel_efetivo',
                                        nome_prefeito = '$nome_prefeito',
                                        residencia_prefeito = '$residencia_prefeito',
                                        partido_politico = '$partido_politico',
                                        partido_oposicao = '$partido_oposicao',
                                        emprego_veiculo = '$emprego_veiculo',
                                        operadora_telefonica = '$operadora_telefonica',
                                        rodovia = '$rodovia',
                                        faccao = '$faccao',
                                        obra_ge = '$obra_ge',
                                        cpr_regiao = '$cpr_regiao',
                                        cipe_regiao = '$cipe_regiao',
                                        bombeiro_regiao = '$bombeiro_regiao',
                                        id_usuario_sistema = $id_usuario_sistema
                                WHERE id = '$id_detalhe_cidade'");
        

    }


    echo json_encode($dados);

?>