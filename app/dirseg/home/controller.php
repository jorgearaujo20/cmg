<?php







    session_start(); 

    include_once '../../../config/config.php';

    include_once '../../../config/connect.php';

    include_once '../../../lib/lib_val_ext_img.php';

    include_once '../../../lib/lib_upload_img_resize.php';

    include_once '../../../lib/lib_upload_file.php'; 

    include_once '../../../lib/lib_converte_lat_lng_grau.php'; 



    $id_usuario_sistema = $_SESSION['ID'];

    $ano = $_SESSION['ANO'];//date('Y');



//##########################################################  LISTAR AS MISSÕES ###########################################################



    if(isset($_GET['lista'])){



         $query = !empty($_GET['pesquisa']) ? 'WHERE tipo_missao = 1 AND nome LIKE "%'.$_GET['pesquisa'].'%"' : 'WHERE tipo_missao = 1 AND ano = '.$ano.' ORDER BY id DESC LIMIT 10';   



         $sql = mysqli_query($conn,"SELECT * FROM missoes

                                    $query");



          $dados = '';



         while($row = mysqli_fetch_assoc($sql)){  

            

            $sql1 = mysqli_query($conn,"SELECT id FROM precurssoes

                                        WHERE id_missao = '".$row['id']."'");

            if(mysqli_num_rows($sql1) <= 0){

                $btn_situacao_precursao = '<i class="fas fa-angle-double-right text-success"></i>';

                $situacao = 0;

                $btn_color = 'success';

            }else{

                $btn_situacao_precursao = '<i class="fas fa-undo text-warning"></i>';

                $situacao = 1;

                $btn_color = 'warning';

            }



            if($row['status'] == 1){



                $encerrar = '<a href="#" class="btn btn-sm btn-ativar" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Precurssão Finalizada."><i class="fas fa-lock text-dark"></i></a>';



                $btn_iniciar_precursao = '';

                $btn_excluir = '';



            }else{ 



                $encerrar = '<i class="fas fa-lock-open text-success"></i>';



                $btn_iniciar_precursao = '<a href="#" class="btn-iniciar" data-toggle="tooltip" data-placement="top" title="Iniciar Precurssão." data-id_cidade="'.$row['id_cidade'].'" data-id_missao="'.$row['id'].'" data-situacao="'.$situacao.'">'.$btn_situacao_precursao.'</a>';



                $btn_excluir = '<a href="#" class="btn-del" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Excluir Missão."><i class="fas fa-trash text-danger"></i></a>';



            }



            



            $dados .= '<tr>

                        <td>'.$row['nome'].'<br>'.date('d/m/Y',strtotime($row['created'])).'</td>
                        <td>'.$encerrar.'</td>

                        <td>

                             '.$btn_iniciar_precursao.'    

                            <a href="#" class="btn btn-visual" data-id="'.$row['id'].'" data-toggle="tooltip" data-placement="top" title="Visualizar Dados Missão.">

                                <i class="fas fa-eye text-info"></i>

                            </a>                            

                            '.$btn_excluir.'

                        </td>

                      </tr>';

         }



    }



//##########################################################  MODAL DE CADASTRO DA MISSÃO ###################################################



//pesquisando as cidades para o cadastramento da missão

if(isset($_GET['pesquisa-cidade'])){



    $cidade = $_GET['cidade'];



    $sql = mysqli_query($conn,"SELECT * FROM cidades

                               WHERE nome LIKE '%$cidade%'");



    $dados = '';



    while($row = mysqli_fetch_assoc($sql)){



    $dados .= '<ul class="list-group">



                    <li class="list-group-item d-flex justify-content-between align-items-center">

                        <a href="#" class="btn-selecao-cidade" data-id="'.$row['id'].'">

                                    '.$row['nome'].'

                        </a>

                    </li>

                </ul>';

        }



}





//Cadastrando o policial a cada click do selecionado na pesquisa no modal de cadastramento da missão

if(isset($_GET['cadastrar-missao'])){



    if(!empty($_GET['missao']) && !empty($_GET['super']) && !empty($_GET['coord'])){



        $id_cidade = $_GET['id_cidade'];

        $nome = $_GET['missao'];

        $formato_a = '`';

        $formato_b = '-';

        $conteudo_ct = strtr($nome, $formato_a, $formato_b);

        $conteudo_br = str_ireplace("-", "", $conteudo_ct);

        $nome = strtoupper($conteudo_br);



        mysqli_query($conn,"INSERT INTO missoes (id_cidade,nome,status,ano,id_usuario_sistema)

                                VALUES 

                        ('$id_cidade','$nome',0,'$ano','$id_usuario_sistema')");



        $id_missao = mysqli_insert_id($conn);



        $dados = ['id_missao'=>$id_missao];



        mysqli_query($conn,"INSERT INTO missao_efetivos (id_efetivo,id_missao,id_tipo)

                                       VALUES 

                                ('".$_GET['super']."','$id_missao',1)");



        mysqli_query($conn,"INSERT INTO missao_efetivos (id_efetivo,id_missao,id_tipo)

                                        VALUES 

                                ('".$_GET['coord']."','$id_missao',2)");



    }else{



        $dados = false;

    }



}



//Selecionando os membros do efetivo para a viagem dos oficias coordenador e supervisores

    if(isset($_GET['select'])){



        $sql = mysqli_query($conn,"SELECT e.id,e.nome,p.sigla posto FROM efetivos e

                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad

                                   WHERE id_posto_grad <= 5 

                                   ORDER BY id_posto_grad ASC");

            $dados = '<option selected>Selecione</option>';

        while($row = mysqli_fetch_assoc($sql)){

            $dados .= '<option value="'.$row['id'].'">'.$row['posto'].' - '.$row['nome'].'</option>';

        }



    }



    //Selcionnando o efetivo dos auxiliares

    if(isset($_GET['select_efetivo_precursao'])){



        $sql = mysqli_query($conn,"SELECT e.id,e.nome,p.sigla posto FROM efetivos e

                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad");

           $dados['efetivo'] = '<option selected>Selecione</option>';

        while($row = mysqli_fetch_assoc($sql)){

           $dados['efetivo'] .= '<option value="'.$row['id'].'">'.$row['posto'].' - '.$row['nome'].'</option>';

        }



        $sql = mysqli_query($conn,"SELECT * FROM efetivo_tipos");

           $dados['tipo'] = '<option selected>Selecione</option>';

        while($row = mysqli_fetch_assoc($sql)){

           $dados['tipo'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';

        }



    }





//Lista de pesquisa do efetivo para escolha da viagem

    if(isset($_GET['pesquisa-efetivo'])){



        $sql = mysqli_query($conn,"SELECT e.id,e.nome,p.sigla FROM efetivos e

                                          INNER JOIN posto_grads p ON p.id = e.id_posto_grad

                                   WHERE e.nome LIKE '%".$_GET['nome']."%'");



        $dados = '';



        while($row = mysqli_fetch_assoc($sql)){



            $dados .= '<ul class="list-group">

                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                    '.$row['sigla'].' - '.$row['nome'].'

                                <a href="#" class="btn-selecao-efetivo" data-id="'.$row['id'].'">

                                 <i class="fas fa-user-plus text-success"></i>

                                </a>

                            </li>

                        </ul>';



        }

    }







//pegando o nome da cidade para cadastramento da cidade

if(isset($_GET['get-nome-cidade-pesquisa'])){



    $id_cidade = $_GET['id'];



    $sql = mysqli_query($conn,"SELECT nome FROM cidades

                               WHERE id = '$id_cidade'");

    $dados = mysqli_fetch_assoc($sql);



}





//Cadastradno o policial na missão depois de pesquisado no modal de cadastro da missão

    if(isset($_GET['cadastrar-efetivo-pesquisar'])){



            $sql = mysqli_query($conn,"SELECT * FROM missao_efetivos

                                       WHERE id_efetivo = '".$_GET['idefetivo']."'

                                       AND id_missao = '".$_GET['idmissao']."'");



            if(mysqli_num_rows($sql) > 0){



                $dados = true;



            }else{



                mysqli_query($conn,"INSERT INTO missao_efetivos (id_efetivo,id_missao,id_tipo)

                                           VALUES 

                                    ('".$_GET['idefetivo']."','".$_GET['idmissao']."',3)");



               $dados = false;



            }

    }



    //Listando o Policial que foi cadastrado na missão depois da pesquisa

    if(isset($_GET['lista-policial-cadastrado-missao'])){



        $sql = mysqli_query($conn,"SELECT m.id,e.nome,p.sigla FROM missao_efetivos m

                                          INNER JOIN efetivos e ON e.id = m.id_efetivo

                                          INNER JOIN posto_grads p ON e.id_posto_grad = p.id

                                   WHERE id_missao = '".$_GET['idmissao']."' AND m.id_tipo > 2

                                   ORDER BY id");



            $dados = '';       



        while($row = mysqli_fetch_assoc($sql)){



            $dados .= '<li class="list-group-item d-flex justify-content-between align-items-center">

                                '.$row['sigla'].' - '.$row['nome'].'

                            <a href="#" class="btn-delete-efetivo-missao" data-id="'.$row['id'].'" data-id_missao="'.$_GET['idmissao'].'">

                                 <i class="fas fa-user-plus text-danger"></i>

                            </a>

                        </li>';

        }



    }



    //Excluindo o Policial selecionado no cadastro da missão

    if(isset($_GET['delete-policial-missao'])){



        mysqli_query($conn,"DELETE FROM missao_efetivos WHERE id = '".$_GET['id']."'");

    }



//################################################ FIM DO MODAL CADASTRO DA MISSÃO ####################################################





//################################################ MODAL DE CADASTRO DE INICIAR A PRECURSÃO ############################################



    //Clicando no botão de iniciar a missão 

    if(isset($_GET['dados-missao'])){



        $id_missao = $_GET['id'];



        $sql = mysqli_query($conn,"SELECT d.* FROM detalhe_cidades d

                                          INNER JOIN missoes m ON m.id_cidade = d.id_cidade

                                   WHERE m.id = '$id_missao'");



        if(mysqli_num_rows($sql) <= 0){

            $dados = false;

        }else{

            $dados = mysqli_fetch_assoc($sql);

        }

        

    }



    //###################################################### cadastrando do formulário da precursão #################################





    //Cadastrando os detalhes da cidade da missão

    if(isset($_POST['form-cad-detalhe-cidade-precursao'])){



        $id_missao = $_POST['id_missao'];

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



        $sql = mysqli_query($conn,"SELECT id FROM detalhe_cidades

                                   WHERE id_cidade = '$id_cidade'");

        if(mysqli_num_rows($sql) <= 0){



            mysqli_query($conn,"INSERT INTO detalhe_cidades (id_cidade,hospital,delegacia,hotel_ge,geolocalizacao_hospedagem_ge,endereco_hospedagem_ge,hotel_efetivo,nome_prefeito,residencia_prefeito,partido_politico,partido_oposicao,emprego_veiculo,operadora_telefonica,rodovia,faccao,obra_ge,cpr_regiao,cipe_regiao,bombeiro_regiao,id_usuario_sistema) 

                                       VALUES 

            ('$id_cidade','$hospital','$delegacia','$hotel_ge','$geolocalizacao','$endereco_hospedagem_ge','$hotel_efetivo','$nome_prefeito','$residencia_prefeito','$partido_politico','$partido_oposicao','$emprego_veiculo','$operadora_telefonica','$rodovia','$faccao','$obra_ge','$cpr_regiao','$cipe_regiao','$bombeiro_regiao','$id_usuario_sistema')");

        }else{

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

                                WHERE id_cidade = '$id_cidade'");

        }



    }



    //Cadastrando o local de pouso da precursão

    if(isset($_POST['form-cad-local-pouso-precursao'])){



        $id_missao = $_POST['id_missao'];

        $id_cidade = $_POST['id_cidade'];

        $local_pouso = strtoupper($_POST['local_pouso']);

        $nome_local = strtoupper($_POST['nome_local']);

        $data = $_POST['data'];

        $coordenadas = $_POST['coordenadas'];

        $operacao = strtoupper($_POST['operacao']);

        $observacao = strtoupper($_POST['observacao']);



        if(!empty($_FILES['video']['name'])){

            $video_name = $_FILES['video']['name'];

            $tmp_name = $_FILES['video']['tmp_name'];

            $error = $_FILES['video']['error'];

         if($error === 0){

                $video_ex= pathinfo($video_name,PATHINFO_EXTENSION);

                $video_ex_lc = strtolower($video_ex);

                $allowed_exs = ['mp4','webm','avi','flv'];

           if(in_array($video_ex_lc,$allowed_exs)){

             $video_new_name = uniqid('video-',true).'.'.$video_ex_lc;

             $video_upload_path = '../videos/'.$video_new_name;

            if(move_uploaded_file($tmp_name,$video_upload_path)){

                

            }

          }

         }

        }



        if(!empty($_FILES['arquivo']['name'])){

            $arquivo_name = $_FILES['arquivo']['name'];

            $tmp_name = $_FILES['arquivo']['tmp_name'];

            $error = $_FILES['arquivo']['error'];

         if($error === 0){

                $arquivo_ex = pathinfo($arquivo_name,PATHINFO_EXTENSION);

                $arquivo_ex_lc = strtolower($arquivo_ex);

                $allowed_exs = ['jpg','doc','docx','png','jpeg','pdf'];

           if(in_array($arquivo_ex_lc,$allowed_exs)){

             $arquivo_new_name = uniqid('arquivo-',true).'.'.$arquivo_ex_lc;

             $arquivo_upload_path = 'arquivos/'.$arquivo_new_name;

            if(move_uploaded_file($tmp_name,$arquivo_upload_path)){                                



            }

          }

         }

        }



        mysqli_query($conn,"INSERT INTO local_pouso_precursao (id_missao,local_pouso,nome_local,data,coordenada,operacao,arquivo,observacao,id_usuario_sistema) VALUES ('$id_missao','$local_pouso','$nome_local','$data','$coordenadas','$operacao','$arquivo_new_name','$observacao','$id_usuario_sistema')");



        $id_local_pouso = mysqli_insert_id($conn);



        mysqli_query($conn,"INSERT INTO video_zphs (id_local_pouso,video,coordenada)

                                    VALUES ('$id_local_pouso','$video_new_name','$coordenadas')");



    }





    //Cadastramento do deslocamento da precursão

    if(isset($_POST['form-cad-deslocamento-precursao'])){        



        $id_missao = $_POST['id_missao'];

        $id_cidade = $_POST['id_cidade'];



    if(!empty($_POST['nome_local']) && !empty($_POST['modo']) && !empty($_POST['data']) && !empty($_POST['distancia']) && !empty($_POST['tempo'])){



        $nome_local = strtoupper($_POST['nome_local']);

        $modo = $_POST['modo'] == 'OUTRO' ? strtoupper($_POST['modo_outro']) : strtoupper($_POST['modo']);

        $data = $_POST['data'];

        $distancia = $_POST['distancia'];

        $tempo = $_POST['tempo'];

        $observacao = $_POST['observacao'];



        

            mysqli_query($conn,"INSERT INTO precurssoes (id_missao,nome_local,data,distancia,tempo,modo_deslocamento,observacao,id_usuario_sistema) VALUES ('$id_missao','$nome_local','$data','$distancia','$tempo','$modo','$observacao','$id_usuario_sistema')");

        }       



        $dados = ['id_missao'=>$id_missao];

    }



    if(isset($_POST['form-cad-concluir-precursao'])){



        $id_missao = $_POST['id_missao'];



        if(!empty($_POST['nome_local']) && !empty($_POST['modo']) && !empty($_POST['data']) && !empty($_POST['distancia']) && !empty($_POST['tempo'])){



            $nome_local = strtoupper($_POST['nome_local']);

            $modo = $_POST['modo'] == 'OUTRO' ? strtoupper($_POST['modo_outro']) : strtoupper($_POST['modo']);

            $data = $_POST['data'];

            $distancia = $_POST['distancia'];

            $tempo = $_POST['tempo'];

            $observacao = $_POST['observacao'];

    

            

                mysqli_query($conn,"INSERT INTO precurssoes (id_missao,nome_local,data,distancia,tempo,modo_deslocamento,observacao,id_usuario_sistema) VALUES ('$id_missao','$nome_local','$data','$distancia','$tempo','$modo','$observacao','$id_usuario_sistema')");

            } 



            mysqli_query($conn,"UPDATE missoes SET

                                        status = 1

                                WHERE id = $id_missao"); 



    }



    //############################################################# fim ###########################################################



    //Form de cadastro da Precurssão

    if(isset($_POST['form-cad-precussao'])){



        $id_missao = $_POST['id_missao'];

        $id_cidade = $_POST['id_cidade'];

        $nome_local = strtoupper($_POST['nome_local']);

        $data = $_POST['data'];        

        $origem_lat_lng = $_POST['zph_lat_lng'];

        $observacao = strtoupper($_POST['observacao']);

        $situacao = $_POST['situacao'];

        $coordenadas = $_POST['coordenadas'];



        if($situacao == 'zph'){



            if($_POST['zph'] == 'outros'){

                $zph = strtoupper($_POST['descricao_outros']);

            }else{

                $zph = strtoupper($_POST['zph']);

                $nome_local = $zph.' '.$nome_local;

            } 



            $operacao = strtoupper($_POST['operacao']);

            $modo = 'ZPH';

            

        }else{

            

            $modo = $_POST['modo'] == 'OUTRO' ? strtoupper($_POST['modo_outro']) : strtoupper($_POST['modo']);

            $distancia = $_POST['distancia'] == '' ? 0 : $_POST['distancia'];

            $tempo = $_POST['tempo'] == '' ? '00:00' : $_POST['tempo'];

        }                       



        if(!empty($_FILES['video']['name'])){

            $video_name = $_FILES['video']['name'];

            $tmp_name = $_FILES['video']['tmp_name'];

            $error = $_FILES['video']['error'];

            $zph_lat_lng = $_POST['zph_lat_lng'];

         if($error === 0){

                $video_ex= pathinfo($video_name,PATHINFO_EXTENSION);

                $video_ex_lc = strtolower($video_ex);

                $allowed_exs = ['mp4','webm','avi','flv'];

           if(in_array($video_ex_lc,$allowed_exs)){

             $video_new_name = uniqid('video-',true).'.'.$video_ex_lc;

             $video_upload_path = '../videos/'.$video_new_name;

            if(move_uploaded_file($tmp_name,$video_upload_path)){

                mysqli_query($conn,"INSERT INTO video_zphs (id_cidade,video,coordenada)

                                    VALUES ('$id_cidade','$video_new_name','$coordenadas')");

            }

          }

         }

        }else{

            $video_new_name = '';

            $zph_lat_lng = '';

        }



        if(!empty($_FILES['arquivo']['name'])){

            $arquivo_name = $_FILES['arquivo']['name'];

            $tmp_name = $_FILES['arquivo']['tmp_name'];

            $error = $_FILES['arquivo']['error'];

         if($error === 0){

                $arquivo_ex = pathinfo($arquivo_name,PATHINFO_EXTENSION);

                $arquivo_ex_lc = strtolower($arquivo_ex);

                $allowed_exs = ['jpg','doc','docx','png','jpeg','pdf'];

           if(in_array($arquivo_ex_lc,$allowed_exs)){

             $arquivo_new_name = uniqid('arquivo-',true).'.'.$arquivo_ex_lc;

             $arquivo_upload_path = 'arquivos/'.$arquivo_new_name;

            if(move_uploaded_file($tmp_name,$arquivo_upload_path)){                                



            }

          }

         }

        }else{

            $arquivo_new_name = '';

        } 



        /* $dados = ['id_missao'=>$id_missao,

                  'id_cidade'=>$id_cidade,

                  'zph'=>$zph,

                  'data'=>$data,

                  'nome_local'=>$nome_local,

                  'situacao'=>$situacao,

                  'tempo'=>$tempo,

                  'distancia'=>$distancia,

                  'observacao'=>$observacao,

                  'operacao'=> $operacao,

                  'modo'=>$modo,

                  'video_new_name'=>$video_new_name,

                  'origem_lat_lng'=>$zph_lat_lng,

                  'coordenadas'=>$coordenadas,

                  'arquivo_new_name'=>$arquivo_new_name

                ]; */

                    

           $sql = mysqli_query($conn,"SELECT id FROM detalhe_cidades

                                      WHERE id_cidade = '$id_cidade'");



            if(mysqli_num_rows($sql) <= 0){



                mysqli_query($conn,"INSERT INTO detalhe_cidades (id_cidade,zph,nome_local,operacao,id_usuario_sistema) VALUES ('$id_cidade','$zph','$nome_local','$operacao','$id_usuario_sistema')");                

            }else{



                if($situacao == 'zph'){

                    mysqli_query($conn,"UPDATE detalhe_cidades SET 

                                                zph = '$zph',

                                                nome_local = '$nome_local',

                                                operacao = '$operacao',

                                                id_usuario_sistema = '$id_usuario_sistema'

                                        WHERE id_cidade = '$id_cidade'");

                }

                

            }



            mysqli_query($conn,"INSERT INTO precurssoes (id_missao,nome_local,origem_lat_lng,data,distancia,tempo,modo_deslocamento,arquivo_zph,observacao,id_usuario_sistema) VALUES ('$id_missao','$nome_local','$coordenadas','$data','$distancia','$tempo','$modo','$arquivo_new_name','$observacao','$id_usuario_sistema')");

                

    }



    //################################################### MODAL DE VISUALIZAÇÃO DA PRECURSÃO ###############################################



    //Dados retornados do botão visualizar 

    if(isset($_GET['dados-visual'])){



        $id_missao = $_GET['id'];



        $dados['id_missao'] = '<form action="app/dirseg/home/impressao/simples.php" method="post" target="_blank">

                                <input type="hidden" name="id_missao" value="'.$id_missao.'">

                                <button type="submit" class="btn btn-info">Impressão Simples</button>

                               </form>

                               <form action="app/dirseg/home/impressao/completa.php" method="post" target="_blank">

                                <input type="hidden" name="id_missao" value="'.$id_missao.'">

                                <button type="submit" class="btn btn-success">Impressão Completa</button>

                               </form>';







        $sql = mysqli_query($conn,"SELECT m.nome missao,e.nome efetivo,pg.sigla,me.id_tipo,

                                          i.nome inst,me.id id_missao_efetivo FROM missoes m

                                          INNER JOIN missao_efetivos me ON me.id_missao = m.id

                                          INNER JOIN efetivos e ON e.id = me.id_efetivo

                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad

                                          INNER JOIN instituicoes i ON i.id = e.id_instituicao

                                   WHERE m.id = '".$id_missao."'

                                   GROUP BY missao,efetivo,pg.sigla,me.id_tipo,inst

                                   ORDER BY me.id_tipo");



        $sql1 = mysqli_query($conn,"SELECT nome,id_cidade FROM missoes WHERE id = '".$id_missao."'");

        $row1 = mysqli_fetch_assoc($sql1);

        $id_cidade =  $row1['id_cidade'];



        $dados['dados'] = '<ul class="list-unstyled">

                             <li><strong>MISSÃO:</strong> '.$row1['nome'].'</li>

                             <li><strong>EFETIVO:</li>

                           </ul>

                           <table>';



       while($row = mysqli_fetch_assoc($sql)){



            $dados['dados'] .= '<tr>

                                  <th>'.$row['sigla'].'</th>

                                  <th>'.$row['inst'].'</th>

                                  <th>'.$row['efetivo'].'</th>

                                  <th>

                                    <a href="#" class="text-danger btn-del-efetivo-missao" 

                                        data-id="'.$row['id_missao_efetivo'].'"

                                        data-id_missao="'.$id_missao.'">

                                      <i class="fas fa-trash"></i>

                                    </a>

                                  </th>

                               </tr>';

             }      



            $dados['dados'] .= '<tr>

                                  <th></th>

                                  <th></th> 

                                  <th></th>    

                                  <th>

                                    <a href="#" class="text-success btn-add-efetivo-missao" data-id_missao="'.$id_missao.'"><i class="fas fa-user-check"></i></a>

                                  </th>

                               </tr>

                             </table>'; 



            $sql_detalhe_cidade = mysqli_query($conn,"SELECT id FROM detalhe_cidades

                                                      WHERE id_cidade = '".$row1['id_cidade']."'");

            if(mysqli_num_rows($sql_detalhe_cidade) <= 0){

                $dados['btn_detalhe_cidade'] = '<button class="btn btn-warning btn-detalhe-cidade" data-id="'.$id_cidade.'">Sem Informações Cidade</button>';

            }else{

                $dados['btn_detalhe_cidade'] = '<button class="btn btn-info btn-detalhe-cidade" data-id="'.$id_cidade.'">Informações Cidade</button>';

            }                



       $sql = mysqli_query($conn,"SELECT * FROM precurssoes

                                  WHERE id_missao = '".$id_missao."'");



        $dados['precurssao'] = '';



            $cont = 1;

            $situacao = 1;



        if(mysqli_num_rows($sql) <= 0){

            $dados['precurssao'] = '<div class="alert alert-danger text-center">

                                        SEM PRECURSÃO CADASTRADA!

                                    </div>';

        }



            $sql1 = mysqli_query($conn,"SELECT l.id,l.local_pouso,l.nome_local,l.data,l.arquivo,v.video,v.coordenada 

                                                FROM local_pouso_precursao l

                                                    LEFT JOIN video_zphs v ON v.id_local_pouso = l.id

                                                WHERE l.id_missao = '$id_missao'");

            

            if(mysqli_num_rows($sql1) > 0){



                $row1 = mysqli_fetch_assoc($sql1);



            $dados['precurssao'] .= '<div class="accordion">

                                       <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-'.$row1['id'].'">

                                            <h4>'.$row1['nome_local'].'</h4>

                                        </div>

                                        <div class="accordion-body collapse" id="panel-body-'.$row1['id'].'" data-parent="#accordion">

                                            <p class="clearfix">

                                               <span class="float-left">

                                                Modo Deslocamento:

                                               </span>

                                               <span class="float-right text-muted">

                                                   <i class="fas fa-helicopter"></i> - ZPH

                                               </span>

                                             </p>



                                             <p class="clearfix">

                                               <span class="float-left">

                                                Local:

                                               </span>

                                               <span class="float-right text-muted">

                                                   '.$row1['local_pouso'].'

                                               </span>

                                             </p>



                                             <p class="clearfix">

                                                <span class="float-left">

                                                    Data:

                                                </span>

                                                <span class="float-right text-muted">

                                                    '.date('d/m/Y',strtotime($row1['data'])).'

                                                </span>

                                            </p>



                                            <p class="clearfix">

                                                <span class="float-left">

                                                    Coordenadas:

                                                </span>

                                                <span class="float-right text-muted">

                                                    '.$row1['coordenada'].'

                                                </span>

                                            </p>



                                            <p class="clearfix">

                                                <span class="float-left">

                                                    Vídeo Local:

                                                </span>

                                                <span class="float-right text-muted">

                                                    <video src="app/dirseg/videos/'.$row1['video'].'" width="300" height="200" autoplay></video>

                                                </span>

                                            </p>



                                            <p class="clearfix">

                                                <span class="float-left">

                                                    Arquivo:

                                                </span>

                                                <span class="float-right text-muted">

                                                    <a href="app/dirseg/home/arquivos/'.$row1['arquivo'].'" target="_blank">Baixar Arquivo</a>

                                                </span>

                                            </p>



                                            <p class="clearfix">

                                                <span class="float-left">

                                                    <a href="#" class="text-warning btn-edit-precursao-zph" 

                                                                data-id="'.$row1['id'].'">

                                                        <i class="fas fa-pencil-alt"></i>

                                                    </a>

                                                </span>

                                            </p>

                                        </div>

                                     </div>';



                 }  



        while($row = mysqli_fetch_assoc($sql)){ 

            

            if($row['modo_deslocamento'] == 'CARRO'){

                $deslocamento = '<i class="fas fa-car-side"></i> - CARRO';

            }elseif($row['modo_deslocamento'] == 'ANDANDO'){

                $deslocamento = '<i class="fas fa-blind"></i> - ANDANDO';

            }else{

                $deslocamento = '<i class="fas fa-blind"></i> - '.$row['modo_deslocamento'].'';

            } 



            $dados['precurssao'] .= '<div class="accordion">



                                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-'.$row['id'].'">

                                            <h4>'.$row['nome_local'].'</h4>

                                        </div>



                                        <div class="accordion-body collapse" id="panel-body-'.$row['id'].'" data-parent="#accordion">



                                        <p class="clearfix">

                                            <span class="float-left">

                                                Modo Deslocamento:

                                            </span>

                                            <span class="float-right text-muted">

                                                '.$deslocamento.'

                                            </span>

                                        </p>



                                        <p class="clearfix">

                                            <span class="float-left">

                                                Data:

                                            </span>

                                            <span class="float-right text-muted">

                                                '.date('d/m/Y',strtotime($row['data'])).'

                                            </span>

                                        </p>  



                                        <p class="clearfix">

                                            <span class="float-left">

                                                Distância(metros):

                                            </span>



                                            <span class="float-right text-muted">

                                                '.$row['distancia'].'

                                            </span>

                                        </p>



                                        <p class="clearfix">

                                            <span class="float-left">

                                                Tempo:

                                            </span>



                                            <span class="float-right text-muted">

                                                '.$row['tempo'].'

                                            </span>

                                        </p>



                                        <p class="clearfix">

                                            <span class="float-left">

                                                Observações:

                                            </span>

                                            <span class="float-right text-muted">

                                                '.$row['observacao'].'

                                            </span>

                                        </p>

                                        <p class="clearfix">

                                            <span class="float-left">

                                                <a href="#" class="text-warning btn-edit-precursao-deslocamento" 

                                                            data-id="'.$row['id'].'">

                                                    <i class="fas fa-pencil-alt"></i>

                                                </a>

                                            </span>

                                        </p>



                                        </div>



                                    </div>';

                    $cont++;

                }



    }



//Editar dados da precursão dentro do modal de visualização

if(isset($_GET['editar-precursao-zph'])){



    $id_local_pouso = $_GET['id'];



    $sql = mysqli_query($conn,"SELECT l.id,l.local_pouso,l.nome_local,l.data,l.arquivo,v.video,v.coordenada 

                                FROM local_pouso_precursao l

                                      LEFT JOIN video_zphs v ON v.id_local_pouso = l.id

                                WHERE l.id = '$id_local_pouso'");



    $dados = mysqli_fetch_assoc($sql);



}



//Editar dados da precursão dentro do modal de visualização

if(isset($_GET['editar-precursao-deslocamento'])){



    $id_precursao = $_GET['id'];



    $sql = mysqli_query($conn,"SELECT * FROM precurssoes

                               WHERE id = '$id_precursao'");



    $dados = mysqli_fetch_assoc($sql);



}



//Formulário de editar precusão zph no modal de visualização

if(isset($_POST['form-edit-local-pouso-precursao'])){



    $id_local_pouso = $_POST['id_local_pouso'];



    if(!empty($_FILES['video']['name'])){  

        $video_name = $_FILES['video']['name'];

        $tmp_name = $_FILES['video']['tmp_name'];

        $error = $_FILES['video']['error'];

     if($error === 0){

            unlink('../videos/'.$_POST['video_antigo']);

            $video_ex= pathinfo($video_name,PATHINFO_EXTENSION);

            $video_ex_lc = strtolower($video_ex);

            $allowed_exs = ['mp4','webm','avi','flv'];

       if(in_array($video_ex_lc,$allowed_exs)){

         $video_new_name = uniqid('video-',true).'.'.$video_ex_lc;

         $video_upload_path = '../videos/'.$video_new_name;                 



        if(move_uploaded_file($tmp_name,$video_upload_path)){

            mysqli_query($conn,"UPDATE video_zphs SET

                                       video = '$video_new_name',

                                       coordenada = '$coordenadas'

                                WHERE id_local_pouso = '$id_local_pouso'");

          }

        }

       }

      }



            if(!empty($_FILES['arquivo']['name'])){

                $arquivo_name = $_FILES['arquivo']['name'];

                $tmp_name = $_FILES['arquivo']['tmp_name'];

                $error = $_FILES['arquivo']['error'];

            if($error === 0){

                    unlink('arquivos/'.$_POST['arquivo_antigo']);

                    $arquivo_ex = pathinfo($arquivo_name,PATHINFO_EXTENSION);

                    $arquivo_ex_lc = strtolower($arquivo_ex);

                    $allowed_exs = ['jpg','doc','docx','png','jpeg','pdf'];

            if(in_array($arquivo_ex_lc,$allowed_exs)){

                $arquivo_new_name = uniqid('arquivo-',true).'.'.$arquivo_ex_lc;

                $arquivo_upload_path = 'arquivos/'.$arquivo_new_name;

                if(move_uploaded_file($tmp_name,$arquivo_upload_path)){                                

                    

                }

              }

             }

            }else{

                $arquivo_new_name = $_POST['arquivo'];

            }



            $local_pouso = strtoupper($_POST['local_pouso']);

            $nome_local = strtoupper($_POST['nome_local']);

            $coordenadas = strtoupper($_POST['coordenadas']);

            $data = $_POST['data'];

            $operacao = strtoupper($_POST['operacao']);

            $observacao = strtoupper($_POST['observacao']);



            mysqli_query($conn,"UPDATE local_pouso_precursao SET

                                        local_pouso = '$local_pouso',

                                        nome_local = '$nome_local',

                                        data = '$data',

                                        coordenada = '$coordenadas',

                                        operacao = '$operacao',

                                        arquivo = '$arquivo_new_name',

                                        observacao = '$observacao',

                                        id_usuario_sistema = '$id_usuario_sistema'

                                WHERE id = '$id_local_pouso'");



        }



//Formulário de editar precusão deslocamento no modal de visualização

    if(isset($_POST['form-edit-deslocamento-precursao'])){



            $id_precursao = $_POST['id_precursao'];

               

            $nome_local = strtoupper($_POST['nome_local']);

            $modo = $_POST['modo'] == 'OUTRO' ? strtoupper($_POST['modo_outro']) : strtoupper($_POST['modo']);

            $distancia = $_POST['distancia'];

            $data = $_POST['data'];

            $tempo = $_POST['tempo'];

            $observacao = strtoupper($_POST['observacao']);

        

            mysqli_query($conn,"UPDATE precurssoes SET

                                        nome_local = '$nome_local',

                                        data = '$data',

                                        distancia= '$distancia',

                                        tempo = '$tempo',

                                        modo_deslocamento = '$modo',

                                        observacao = '$observacao',

                                        id_usuario_sistema = '$id_usuario_sistema'

                                WHERE id = '$id_precursao'");

        

        }





    //detalhes da cidade para o modal de viaulização da precussão

    if(isset($_GET['detalhes-cidade-modal-precussao'])){



        $id_cidade = $_GET['id'];

        $dados['dados'] = true;        



        $sql = mysqli_query($conn,"SELECT * FROM detalhe_cidades

                                   WHERE id_cidade = '$id_cidade' 

                                   LIMIT 1");



        if(mysqli_num_rows($sql) <= 0){



            $dados['dados'] = false;



        }else{



            $sql = mysqli_query($conn,"SELECT c.id id_cidade,c.nome cidade,r.nome regiao,u.nome unidade,

                                          d.*,v.video,v.coordenada,l.local_pouso,l.operacao,l.nome_local

                                   FROM cidades c

                                            INNER JOIN regioes r ON r.id = c.id_regiao

                                            INNER JOIN unidades u ON u.id = c.id_unidade

                                            INNER JOIN missoes m ON m.id_cidade = c.id

                                            LEFT JOIN detalhe_cidades d ON d.id_cidade = c.id

                                            LEFT JOIN local_pouso_precursao l ON l.id_missao = m.id

                                            LEFT JOIN video_zphs v ON v.id_local_pouso = l.id 

                                    WHERE c.id = '$id_cidade' LIMIT 1");



            $row = mysqli_fetch_assoc($sql);



            $video = empty($row['video']) ? '' : '<video src="app/dirseg/videos/'.$row['video'].'" width="200" height="200" controls></video>';

    

            $dados['detalhes'] = ['cidade'=>$row['cidade'],

                      'regiao'=>$row['regiao'],

                      'unidade'=>$row['unidade'],

                      'btn_edit_detalhe_cidade'=>'<button class="btn btn-warning btn-edit-detalhe-cidade" data-id="'.$id_cidade.'">EDITAR</button><button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>',

                      'detalhe'=>'<ul class="list-unstyled">

                                     <li><strong>Local Pouso:</strong> '.$row['local_pouso'].'</li>

                                     <li><strong>Nome Local:</strong> '.$row['nome_local'].'</li>

                                     <li><strong>Coordenadas:</strong> '.$row['coordenada'].'</li>

                                     <li><strong>Operação:</strong> '.$row['operacao'].'</li>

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

                                     <li><strong>Local ZPH:</strong> <br>'.$video.'</li>

                                   </ul>'

                     ];



        }

        

    }





    if(isset($_GET['edit-detalhe-cidade'])){



        $id_cidade = $_GET['id'];



        $sql = mysqli_query($conn,"SELECT c.id id_cidade,c.nome cidade,r.nome regiao,u.nome unidade,d.*,

                                          fv.video,fv.coordenada

                                   FROM cidades c

                                            INNER JOIN regioes r ON r.id = c.id_regiao

                                            INNER JOIN unidades u ON u.id = c.id_unidade

                                            LEFT JOIN detalhe_cidades d ON d.id_cidade = c.id 

                                            LEFT JOIN video_zphs fv ON fv.id_cidade = c.id

                                    WHERE c.id = '$id_cidade'");



        $dados = mysqli_fetch_assoc($sql);



    }





    //Obtedendo os links dos arquivos e dos videos para exclusão do servidor



    if(isset($_GET['get-dados-link-video-arquivo'])){



        $id_missao = $_GET['id'];



        $sql = mysqli_query($conn,"SELECT l.arquivo,v.video FROM local_pouso_precursao l

                                          INNER JOIN video_zphs v ON v.id_local_pouso = l.id 

                                   WHERE l.id_missao = '$id_missao'");



        $row = mysqli_fetch_assoc($sql);



        $dados = ['id'=>$id_missao,

                  'video'=>!empty($row['video'])?$row['video']:'',

                  'arquivo'=>!empty($row['arquivo'])?$row['arquivo']:''

                 ];



    }







    //Excluir Precurssão

    if(isset($_GET['excluir-missao'])){



        $id_missao = $_GET['id'];



         mysqli_query($conn,"DELETE FROM missoes WHERE id = '$id_missao'");



        if(!empty($_GET['video'])){

            unlink('../videos/'.$_GET['video']);

        }



        if(!empty($_GET['arquivo'])){

            unlink('arquivos/'.$_GET['arquivo']);

        } 

    }







    if(isset($_GET['excluir-precussao'])){



        $id_missao = $_GET['id'];



        mysqli_query($conn,"DELETE FROM precurssoes WHERE id_missao = '$id_missao'");



        mysqli_query($conn,"DELETE FROM local_pouso_precursao WHERE id_missao = '$id_missao'");



        if(!empty($_GET['video'])){

            unlink('../videos/'.$_GET['video']);

        }



        if(!empty($_GET['arquivo'])){

            unlink('arquivos/'.$_GET['arquivo']);

        }

    }







    //Finalizar Missão 

    if(isset($_GET['finalizar-missao'])){



        mysqli_query($conn,"UPDATE missoes SET status = 1

                            WHERE id = '".$_GET['id']."'");



    }







    //Reativando missão 

    if(isset($_GET['reativar-missao'])){



        $id_missao = $_GET['id'];

        $password = $_GET['password'];

        $status = true;        



        $sql = mysqli_query($conn,"SELECT senha FROM acessos

                                   WHERE efetivo_id = '$id_usuario_sistema'

                                   AND id_status = 1 AND id_tipo_acesso = 1

                                   AND id_nivel_acesso = 1 AND id_tela = 1");



        if(mysqli_num_rows($sql) <= 0){

            $status = false;



        }else{

            $row = mysqli_fetch_assoc($sql);



            if(password_verify($password, $row['senha'])){

                mysqli_query($conn,"UPDATE missoes SET status = 0 

                                    WHERE id = '$id_missao'");

            }else{

                $status = false;

            }

        }



        $dados = $status;



    }



    //Excluindo membro do efetivo da precursão

    if(isset($_GET['deletar-efetivo-precursao'])){

        $id_missao_efetivo = $_GET['id'];



        mysqli_query($conn,"DELETE FROM missao_efetivos

                            WHERE id = '$id_missao_efetivo'");

    }



    //Recebendo os dados do formulário de adição do Policial na missão

    if(isset($_POST['form-add-efetivo-missao'])){



        $id_missao = $_POST['id_missao'];

        $efetivo = $_POST['efetivo'];

        $tipo = $_POST['tipo'];

        $policial = false; //se existe o policial na missão

        $funcao = false; //se o tipo 

        

        $sql = mysqli_query($conn,"SELECT * FROM missao_efetivos

                                   WHERE id_missao = '$id_missao'");

        while($row = mysqli_fetch_assoc($sql)){

            if($row['id_efetivo'] == $efetivo){

                $policial = true;

            }elseif ($row['id_tipo'] <= 2 && $row['id_tipo'] == $tipo) {

                $funcao = true;

            }

        }

        if(!$policial && !$funcao){

            mysqli_query($conn,"INSERT INTO missao_efetivos (id_efetivo,id_missao,id_tipo)

                                VALUES ('$efetivo','$id_missao','$tipo')");         

        }



        $dados = ['id_missao'=>$id_missao,

                  'policial'=>$policial,

                  'funcao'=>$funcao 

                 ];

    }



    if(isset($_GET['editar-precursao'])){



        $id_precursao = $_GET['id'];



        $sql = mysqli_query($conn,"SELECT p.*,e.nome efetivo,g.nome posto,d.zph,d.operacao,v.video,v.coordenada,m.id_cidade

                                          FROM precurssoes p

                                          INNER JOIN missoes m ON m.id = p.id_missao

                                          INNER JOIN detalhe_cidades d ON d.id_cidade = m.id_cidade

                                          INNER JOIN efetivos e ON e.id = p.id_usuario_sistema

                                          INNER JOIN posto_grads g ON g.id = e.id_posto_grad

                                          INNER JOIN video_zphs v ON v.id_cidade = m.id_cidade

                                   WHERE p.id = '$id_precursao'");

        $row = mysqli_fetch_assoc($sql);



        $title = !empty($row['updated']) ? 'ATUALIZADO: '.$row['posto'].' '.$row['efetivo'].' / Data: '.date('d/m/Y',strtotime($row['updated'])).'' : 'CRIADO: '.$row['posto'].' '.$row['efetivo'].' Data: '.date('d/m/Y',strtotime($row['created'])).'';



        $dados = ['title'=>$title,

                  'dados'=>$row

                 ];



    }



    //formulário de edição do modal de precursão

    if(isset($_POST['form-editar-precussao'])){



        $id_precursao = $_POST['id_precursao'];

        $id_cidade = $_POST['id_cidade'];

        $zph = $_POST['zph'] == 'outros' ? strtoupper($_POST['descricao_outros']) : strtoupper($_POST['zph']);

        $coordenadas = $_POST['coordenadas'];

        

        if(!empty($_FILES['video']['name'])){  

                $video_name = $_FILES['video']['name'];

                $tmp_name = $_FILES['video']['tmp_name'];

                $error = $_FILES['video']['error'];

             if($error === 0){

                    unlink('../videos/'.$_POST['video_antigo']);

                    $video_ex= pathinfo($video_name,PATHINFO_EXTENSION);

                    $video_ex_lc = strtolower($video_ex);

                    $allowed_exs = ['mp4','webm','avi','flv'];

               if(in_array($video_ex_lc,$allowed_exs)){

                 $video_new_name = uniqid('video-',true).'.'.$video_ex_lc;

                 $video_upload_path = '../videos/'.$video_new_name;                 



                if(move_uploaded_file($tmp_name,$video_upload_path)){

                    mysqli_query($conn,"UPDATE video_zphs SET

                                               video = '$video_new_name',

                                               coordenada = '$coordenadas'

                                        WHERE id_cidade = '$id_cidade'");

                }

              }

             }

        }



        if(!empty($_FILES['arquivo']['name'])){

            $arquivo_name = $_FILES['arquivo']['name'];

            $tmp_name = $_FILES['arquivo']['tmp_name'];

            $error = $_FILES['arquivo']['error'];

         if($error === 0){

                unlink('arquivos/'.$_POST['arquivo_antigo']);

                $arquivo_ex = pathinfo($arquivo_name,PATHINFO_EXTENSION);

                $arquivo_ex_lc = strtolower($arquivo_ex);

                $allowed_exs = ['jpg','doc','docx','png','jpeg','pdf'];

           if(in_array($arquivo_ex_lc,$allowed_exs)){

             $arquivo_new_name = uniqid('arquivo-',true).'.'.$arquivo_ex_lc;

             $arquivo_upload_path = 'arquivos/'.$arquivo_new_name;

            if(move_uploaded_file($tmp_name,$arquivo_upload_path)){                                

                mysqli_query($conn,"UPDATE precurssoes SET

                                            arquivo_zph = '$arquivo_new_name'

                                    WHERE id = '$id_precursao'");

            }

          }

         }

        }



        $operacao = strtoupper($_POST['operacao']);

        $nome_local = strtoupper($_POST['nome_local']);

        $situacao = strtoupper($_POST['situacao']);

        $data = $_POST['data'];        

        $modo = !empty($_POST['modo_outro']) ? strtoupper($_POST['modo_outro']) : strtoupper($_POST['modo']);

        $distancia = $_POST['distancia'] == '' ? 0 : $_POST['distancia'];

        $tempo = $_POST['tempo'] == '' ? '00:00' : $_POST['tempo'];

        $observacao = strtoupper($_POST['observacao']);              



        if($situacao == 'ZPH'){



            mysqli_query($conn,"UPDATE precurssoes SET

                                        nome_local = '$nome_local',

                                        origem_lat_lng = '$coordenadas',

                                        data = '$data',

                                        modo_deslocamento = '$modo',

                                        observacao = '$observacao',

                                        id_usuario_sistema = '$id_usuario_sistema'

                                    WHERE id = '$id_precursao'");



            mysqli_query($conn,"UPDATE detalhe_cidades SET

                                        nome_local = '$nome_local',

                                        zph = '$zph',

                                        operacao = '$operacao'

                                WHERE id_cidade = '$id_cidade'");                        



        }else{



            mysqli_query($conn,"UPDATE precurssoes SET

                                        nome_local = '$nome_local',

                                        origem_lat_lng = '$coordenadas',

                                        data = '$data',

                                        distancia = '$distancia',

                                        tempo = '$tempo',

                                        modo_deslocamento = '$modo',

                                        observacao = '$observacao',

                                        id_usuario_sistema = '$id_usuario_sistema'

                                    WHERE id = '$id_precursao'");



        }

    }





//Formulário de cadastro dos detalhes da cidade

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



        $sql = mysqli_query($conn,"SELECT id FROM detalhe_cidades

                                   WHERE id_cidade = '$id_cidade'

                                   AND hospital IS NULL");



        if(mysqli_num_rows($sql) <= 0){



            mysqli_query($conn,"INSERT INTO detalhe_cidades (id_cidade,hospital,delegacia,hotel_ge,geolocalizacao_hospedagem_ge,endereco_hospedagem_ge,hotel_efetivo,nome_prefeito,residencia_prefeito,partido_politico,partido_oposicao,emprego_veiculo,operadora_telefonica,rodovia,faccao,obra_ge,cpr_regiao,cipe_regiao,bombeiro_regiao,id_usuario_sistema) 

                                       VALUES 

            ('$id_cidade','$hospital','$delegacia','$hotel_ge','$geolocalizacao','$endereco_hospedagem_ge','$hotel_efetivo','$nome_prefeito','$residencia_prefeito','$partido_politico','$partido_oposicao','$emprego_veiculo','$operadora_telefonica','$rodovia','$faccao','$obra_ge','$cpr_regiao','$cipe_regiao','$bombeiro_regiao','$id_usuario_sistema')");

        }else{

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

                                WHERE id_cidade = '$id_cidade'");

        }                       



    }



    //formulário de edição do detalhe da cidade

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



    //Buscando dados da cidade para ssaber se já existe dados da precursão

    if(isset($_GET['buscando-dados-cidade-cad-precursao'])){



        $id_cidade = $_GET['id'];



        $sql = mysqli_query($conn,"SELECT d.zph,d.operacao,d.nome_local,v.video,v.coordenada FROM detalhe_cidades d

                                          INNER JOIN video_zphs v ON v.id_cidade = d.id_cidade

                                   WHERE d.id_cidade = '$id_cidade'");



        if(mysqli_num_rows($sql) <= 0){

            $dados = false;

        }else{

            $dados = mysqli_fetch_assoc($sql);

        }



    }

    

    

    echo json_encode($dados);

?>