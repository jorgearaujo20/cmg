<?php
    include_once __DIR__.'/../config/config.php';
    include_once __DIR__.'/../config/connect.php';
    include_once __DIR__.'/../lib/lib_clean_url.php';

    header("Access-Control-Allow-Origin: *"); // Em produção, substitua * pelo domínio/IP do seu app
    header("Access-Control-Allow-Methods: POST, GET");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Content-Type: application/json; charset=UTF-8");


    $data = json_decode(file_get_contents("php://input"), true);

    if ($_SERVER['REQUEST_METHOD'] === 'GET'){

        if(isset($_GET['check_matricula'])){

            $code = $_GET['code'];

            $sql = mysqli_query($conn,"SELECT e.code,a.acesso,a.id_status
                                       FROM efetivos e
                                              INNER JOIN acessos a 
                                                    ON a.efetivo_id = e.id
                                       WHERE e.code = '$code'");
            if(mysqli_num_rows($sql) <= 0){
                $success = false;
                $situacao = false;
                $acesso = false; 
            }else{
                $success = true;
                $row = mysqli_fetch_assoc($sql);

                if($row['id_status'] == 1){
                       $situacao = true;     
                    if($row['acesso'] == 0){                        
                        $acesso = false;                        
                    }else{
                        $acesso = true;
                    }
                }else{
                    $situacao = false;
                    $acesso = false;
                }                               
            }

            echo json_encode(['success' =>true,
                              'situacao'=>$situacao,
                              'acesso'  =>$acesso
                            ]);
        }/* check_matricula */

        //############### Lista de Veículos #######################################################
        if(isset($_GET['lista-veiculo'])){

            $id_motorista = $_GET['id'];            

            $sql = mysqli_query($conn,"SELECT mm.id,v.placa,v.modelo,km.km_chegada,km.created,
                                              mm.id_km_veiculo id_km,v.abastecimento,km.updated
                                        FROM missao_motoristas mm
                                                INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                        WHERE mm.id_efetivo = '$id_motorista' ORDER BY km.id DESC");
            if(mysqli_num_rows($sql) <= 0){ 
                $success = false;            
                $dados = [];
            }else{
                while($row = mysqli_fetch_assoc($sql)){
                    $success = true;
                    if(empty($row['km_chegada'])){
                        $carga = false;                        
                    }else{
                        $carga = true;
                    }

                    $sql1 = mysqli_query($conn,"SELECT id FROM checklist_motoristas
                                                WHERE id_missao_motorista = '".$row['id']."'");
                        if(mysqli_num_rows($sql1) <= 0){
                            $checklist = false;
                        }else{
                            $checklist = true;
                        }

                    $dados[] = ['carga'=>$carga,
                                'checklist'=>$checklist,
                                'id'=>$row['id'], 
                                'placa'=>$row['placa'],
                                'modelo'=>$row['modelo'],
                                'km_chegada'=>$row['km_chegada'],
                                'created'=>$row['created'],
                                'id_km'=>$row['id_km'],
                                'abastecimento'=>$row['abastecimento'],
                                'updated'=>$row['updated']
                               ];
                }
            }

            echo json_encode(['success'=>$success,
                              'dados'=>$dados
                             ]);

        }/* lista-veiculo */
        //##################### Buscando dados do Usuários #############################################
        if(isset($_GET['dados-motorista'])){

            $id_motorista = $_GET['id'];

            $sql = mysqli_query($conn,"SELECT * FROM efetivo_detalhes
                                       WHERE id_efetivo = '$id_motorista'");
            if(mysqli_num_rows($sql) <= 0){
                $profile = false;
                $alert_hab = false;
            }else{
                $row = mysqli_fetch_assoc($sql);

                $date_current = strtotime(date('Y-m-d'));
                $date_sistem = strtotime($row['vencimento_cnh']);                
                $profile = true;
                $alert_hab = false;

                switch (true) {
                    case $date_sistem <= $date_current:
                        $alert_hab = 'Sua Habilitação perdeu a validade';
                        break;
                    case $date_sistem > $date_current:      
                            $dias = ($date_sistem - $date_current)/86400;
                        if($dias <= 30){
                            $dias;
                            $alert_hab = 'Habilitação Faltando '.$dias.' para perder a validade';
                          }                                                
                        break;
                    default:
                        # code...
                        break;
                }                
            }

            $sql = mysqli_query($conn,"SELECT e.nome efetivo,v.placa,v.modelo,pg.sigla,pc.id_km,
                                              pc.id_efetivo_passando 
                                        FROM passagem_cargas pc
                                                INNER JOIN km_veiculos km ON km.id = pc.id_km
                                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                                INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                        WHERE id_efetivo_recebendo = '$id_motorista' 
                                        AND pc.status = 0");
            if(mysqli_num_rows($sql) <= 0){
                $carga = false;
            }else{
                $row = mysqli_fetch_assoc($sql);
                $carga = true;

                $sql1 = mysqli_query($conn,"SELECT e.nome,pg.sigla FROM efetivos e
                                                   INNER JOIN posto_grads pg
                                                         ON pg.id = e.id_posto_grad
                                            WHERE e.id = '".$row['id_efetivo_passando']."'");
                $row1 = mysqli_fetch_assoc($sql1);
                $efetivo = $row1['sigla'].' - '.$row1['nome'];
            }

            echo json_encode(['profile'=>$profile,'alert'=>$alert_hab,'carga'=>$carga,'efetivo_passando'=>$efetivo]);
        }

        //##############################################################################################
        if(isset($_GET['aceitar-carga'])){

            $id_motorista = $_GET['id'];

            $sql = mysqli_query($conn,"SELECT pc.id_efetivo_passando,pc.km_final,
                                              km.id,km.id_veiculo,km.id_deslocamento 
                                        FROM passagem_cargas pc
                                                INNER JOIN km_veiculos km ON km.id = pc.id_km
                                        WHERE id_efetivo_recebendo = '$id_motorista' 
                                        AND pc.status = 0");
                if(mysqli_num_rows($sql) > 0){
                    $row = mysqli_fetch_assoc($sql);

                    mysqli_query($conn,"UPDATE passagem_cargas SET
                                               status = 1
                                        WHERE id_km = '".$row['id']."'");

                    mysqli_query($conn,"UPDATE km_veiculos SET 
                                               km_chegada = '".$row['km_final']."'
                                        WHERE id = '".$row['id']."'");

                    mysqli_query($conn,"INSERT INTO km_veiculos (id_veiculo,id_deslocamento,km_saida)
                                               VALUES ('".$row['id_veiculo']."','".$row['id_deslocamento']."','".$row['km_final']."')");

                    $id_km_new = mysqli_insert_id($conn);

                    mysqli_query($conn,"INSERT INTO missao_motoristas (id_efetivo,id_km_veiculo)
                                           VALUES ('$id_motorista','$id_km_new')");

                    switch ($row['id_deslocamento']) {
                            case 2:
                                $sql1 = mysqli_query($conn,"SELECT * FROM pagamento_veiculo_os
                                                            WHERE id_km_veiculo = '".$row['id']."'");
                                $row1 = mysqli_fetch_assoc($sql1);
                                $id_os = $row1['id_os'];
                                mysqli_query($conn,"INSERT INTO pagamento_veiculo_os (id_km_veiculo,id_os)
                                                        VALUES ('$id_km_new','$id_os')");
                                mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_veiculo,id_efetivo,data) VALUES ('$id_os','".$row['id_veiculo']."','$id_motorista',NOW())");
                            break;
                            case 4:
                                $sql1 = mysqli_query($conn,"SELECT * FROM observacao_veiculos
                                                        WHERE id_km_veiculo = '".$row['id']."'");
                                $row1 = mysqli_fetch_assoc($sql1);
                                $observacao = $row1['observacao'];
                                mysqli_query($conn,"INSERT INTO observacao_veiculos (id_km_veiculo,observacao)
                                                        VALUES ('$id_km_new','$observacao')");
                            break;            
                            case 5:
                                $sql1 = mysqli_query($conn,"SELECT * FROM emprestimo_veiculos
                                                            WHERE id_km_veiculo = '".$row['id']."'");
                                $row1 = mysqli_fetch_assoc($sql1);
                                $id_local_emprestimo = $row1['id_local_emprestimo'];
                                mysqli_query($conn,"INSERT INTO emprestimo_veiculos (id_km_veiculo,id_local_emprestimo)
                                                        VALUES ('$id_km_new','$id_local_emprestimo')");
                            break;
                        }

                }

                echo json_encode(['success'=>true]);

        }

        //##############################################################################################
        if(isset($_GET['recusar-carga'])){

            $id_motorista = $_GET['id'];

            mysqli_query($conn,"DELETE FROM passagem_cargas 
                                WHERE id_efetivo_recebendo = '$id_motorista' 
                                AND status = 0");

        }

        //############### Detalhes do Veículo ###########################################################
        //##################### Buscando dados do Usuários #############################################
        if(isset($_GET['detalhe-veiculo'])){

            $id_km = $_GET['id'];

            $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,d.nome deslocamento,km.id id_km_veiculo,
                                          km.km_chegada,km.km_saida,km.created,km.updated,v.id id_veiculo,
                                          v.abastecimento,mm.id_efetivo
                                   FROM km_veiculos km
                                          INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                   WHERE km.id = '$id_km'");  
            $row = mysqli_fetch_assoc($sql);

            $descarga = empty($row['updated']) ? 'Não Entregue' : date('d/m/Y H:i',strtotime($row['updated']));

            $sql0 = mysqli_query($conn,"SELECT g.numeracao FROM giroflex_pagamentos gp
                                            INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                                        WHERE gp.id_km_veiculo = '$id_km'");
                if(mysqli_num_rows($sql0) <= 0){
                    $giroflex = 'SEM GIROFLEX';
                }else{
                    $row0 = mysqli_fetch_assoc($sql0);
                    $giroflex = $row0['numeracao'];
                }

                $sql1 = mysqli_query($conn,"SELECT cm.lista_item,cm.foto_veiculo,cm.observacao 
                                            FROM checklist_motoristas cm
                                                   INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                                   INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                            WHERE km.id = '$id_km'");
                if(mysqli_num_rows($sql1) <= 0){
                    $itens = [];
                    $fotos = [];
                }else{
                    $row1 = mysqli_fetch_assoc($sql1);

                    $lista_item = explode(",",$row1['lista_item']);
                       foreach ($lista_item as $value) {
                            $itens[] = $value;
                        }
                    $fotos = explode(',',$row1['foto_veiculo']);
                    foreach ($fotos as $value) {
                            $fotosLinks[] = URLSITE.'/app/carga_veiculo/foto_veiculo/'.$row['id_km_veiculo'].'/'.$value;
                        }
                }

                $dados = ['placa'=>$row['placa'],
                          'modelo'=>$row['modelo'],
                          'deslocamento'=>$row['deslocamento'],
                          'km_chegada'=>$row['km_chegada'],
                          'km_saida'=>$row['km_saida'],
                          'created'=>date('d/m/Y H:i',strtotime($row['created'])),
                          'updated'=>date('d/m/Y H:i',strtotime($row['updated'])),
                          'abastecimento'=>$row['abastecimento'],
                          'descarga'=>$descarga,
                          'giroflex'=>$giroflex,
                          'itens'=>$itens,
                          'fotos'=>$fotosLinks,
                         ];

                echo json_encode($dados);
                
            }/* detalhe-veiculo */

            //####################### detalhe-perfil ##############################################
            if(isset($_GET['detalhe-perfil'])){

                $id_motorista = $_GET['id'];

                $sql = mysqli_query($conn,"SELECT e.id,e.nome,e.code,pg.nome pg,pg.id id_pg,
                                                  i.nome instituicao,i.id id_inst
                                            FROM efetivos e 
                                                    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                    INNER JOIN instituicoes i ON i.id = e.id_instituicao
                                            WHERE e.id = '$id_motorista'");
                $row = mysqli_fetch_assoc($sql);

                $sql1 = mysqli_query($conn,"SELECT cpf,cnh,vencimento_cnh,categoria,telefone
                                           FROM efetivo_detalhes
                                           WHERE id_efetivo = '$id_motorista'");
                if(mysqli_num_rows($sql1) <= 0){
                    $detalhes = [];
                }else{
                    $row1 = mysqli_fetch_assoc($sql1);
                }
                          $dados = ["categoria" => $row1['categoria'],
                                    "cnh" => $row1['cnh'],
                                    "cpf" => $row1['cpf'],
                                    "telefone" => $row1['telefone'],
                                    "vencimento" => $row1['vencimento_cnh'], 
                                    "code" => $row['code'],
                                    "id" => $row['id'],
                                    "id_inst" => $row['id_inst'],
                                    "id_pg" => $row['id_pg'],
                                    "instituicao" => $row['instituicao'],
                                    "nome" => $row['nome'],
                                    "graduacao" => $row['pg']
                                  ];

                    echo json_encode($dados);

            }/* detalhe-perfil */

            //###########################################################################################
            if(isset($_GET['dados-sinistro'])){

                $id_km = $_GET['id'];

                $sql = mysqli_query($conn,"SELECT * FROM sinistros
                                           WHERE id_km_veiculo = '$id_km'");
                if(mysqli_num_rows($sql) <= 0){
                    echo json_encode(['success'=>false,'message'=>'Não existe SINISTRO!']);
                }else{
                    $row = mysqli_fetch_assoc($sql);
                    $anexo_doc = explode(',',$row['anexo_doc']);
                    
                    $index_doc = array_map(fn($a) => strtok($a, "-"), $anexo_doc);

                    foreach ($anexo_doc as $key => $value) {
                        $link[] = "../app/carga_veiculo/documentos/".$row['id_km_veiculo']."/".$value;
                    }

                    //$uri = "../../app/carga_veiculo/documentos/".$row['id_km_veiculo']."/".$anexo;

                    echo json_encode(['success'=>true,
                                      'message'=>'Dados de sinistro encontrados!',
                                      'anexos_doc'=>$anexo_doc,
                                      'link'=>$link
                                    ]);
                }

            }
            //#####################################################
            if(isset($_GET['dados-passagem-carga'])){

                $id_km = $_GET['id'];

                $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,dv.nome deslocamento,km.id id_km_veiculo,
                                                  km.id_deslocamento,v.id id_veiculo,km.km_saida 
                                        FROM km_veiculos km
                                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                                INNER JOIN deslocamento_veiculos dv ON dv.id = km.id_deslocamento
                                        WHERE km.id = '$id_km'");
                $row = mysqli_fetch_assoc($sql);

                echo json_encode(['success'=>true,'data'=>$row]);

            }

            //#####################################################
            if(isset($_GET['dados-passagem-carga-existente'])){

                $id_km = $_GET['id'];

                $sql = mysqli_query($conn,"SELECT * FROM passagem_cargas
                                           WHERE id_km = '$id_km'");
                   if(mysqli_num_rows($sql) <= 0){
                       $dados = ['success'=>false,'message'=>'Vazio'];
                   }else{
                      $row = mysqli_fetch_assoc($sql);

                      $sql1 = mysqli_query($conn,"SELECT pg.sigla,e.nome FROM efetivos e
                                                         INNER JOIN posto_grads pg 
                                                               ON pg.id = e.id_posto_grad
                                                  WHERE e.id = '".$row['id_efetivo_passando']."'");
                      $row1 = mysqli_fetch_assoc($sql1);
                      $efetivo_passando = $row1['sigla'].' - '.$row1['nome'];

                      $sql1 = mysqli_query($conn,"SELECT pg.sigla,e.nome FROM efetivos e
                                                         INNER JOIN posto_grads pg 
                                                               ON pg.id = e.id_posto_grad
                                                  WHERE e.id = '".$row['id_efetivo_recebendo']."'");
                      $row1 = mysqli_fetch_assoc($sql1);
                      
                      $efetivo_recebendo = $row['status'] == 0 ? 'Aguardando...' : $row1['sigla'].' - '.$row1['nome'];
                      $data_recebendo = empty($row['updated']) ? 'Aguardando...' : date('d/m/Y H:i',strtotime($row['updated']));

                      $dados = ['efetivo_passando'=>$efetivo_passando,
                                'efetivo_recebendo'=>$efetivo_recebendo,
                                'km_final'=>$row['km_final'],
                                'created'=>date('d/m/Y H:i',strtotime($row['created'])),
                                'updated'=>$data_recebendo,
                                'success'=>true 
                               ];
                   }
                

                echo json_encode($dados);

            }

            //Pesquisa de motorista da passagem de carga do veículo
            if(isset($_GET['buscar-motorista'])){
                $query = empty($_GET['pesquisa']) ? 'WHERE pg.id > 2 ORDER BY pg.id,e.nome ASC LIMIT 20' : 'WHERE pg.id > 2 AND (e.nome LIKE "%'.$_GET['pesquisa'].'%" OR e.code LIKE "%'.$_GET['pesquisa'].'%")';

                $sql = mysqli_query($conn,"SELECT e.id,e.nome efetivo,e.id id_efetivo,pg.sigla
                                        FROM efetivos e
                                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                        $query");
                
                while($row = mysqli_fetch_assoc($sql)){
                    $sql0 = mysqli_query($conn,"SELECT km.id FROM missao_motoristas mm
                                                    INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                WHERE mm.id_efetivo = '".$row['id_efetivo']."' AND 
                                                km.km_chegada IS NULL");
                        if(mysqli_num_rows($sql0) <= 0){
                            $dados[] = ['id'=>$row['id'],
                                       'nome'=>$row['sigla'].' - '.$row['efetivo'],
                                       'success'=>true
                                       ];              
                        }else{
                            $dados[] = ['id'=>$row['id'],
                                        'nome'=>$row['sigla'].' - '.$row['efetivo'],
                                        'success'=>false,
                                        'message'=>'Motorista Tem carga em aberto'
                                        ];
                        }                    
                }  
                echo json_encode($dados);          
            }

            //##########################################################################################
            if(isset($_GET['passando-carga-veiculo'])){

                 $dadosJson = $_GET['dados'];
                 $dados = json_decode($dadosJson, true);

                 $id_km = $dados['id_km'];
                 $id_efetivo_recebendo = $dados['motorista_id'];
                 $km_final = $dados['km_final'];

                 $sql = mysqli_query($conn,"SELECT mm.id_efetivo FROM km_veiculos km
                                                   INNER JOIN missao_motoristas mm
                                                         ON mm.id_km_veiculo = km.id
                                            WHERE km.id = '$id_km'");
                $row = mysqli_fetch_assoc($sql);
                $id_efetivo_passando = $row['id_efetivo'];

                mysqli_query($conn,"INSERT INTO passagem_cargas (id_km,km_final,id_efetivo_passando,id_efetivo_recebendo)
                                VALUES ('$id_km','$km_final','$id_efetivo_passando','$id_efetivo_recebendo')");

                echo json_encode(['success'=>true]);
            }
        //################################################################################################
        if(isset($_GET['buscando-avaria-veiculo'])){

            $id_km = $_GET['id'];

            $sql = mysqli_query($conn,"SELECT * FROM avaria_veiculos
                                           WHERE id_km_veiculo = '$id_km'");
                if(mysqli_num_rows($sql) <= 0){
                    $dados = ['success'=>false];
                }else{
                    $row = mysqli_fetch_assoc($sql);
                    $dados = ['success'=>true,'descricao'=>$row['descricao']];
                }

                echo json_encode($dados);
        }

    }

    //####################################################################################################
    ####################################### REQUEST_METHOD ###############################################
    ######################################################################################################

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        if($data['action'] === 'login'){

            $code = $data['matricula'];
            $senha = $data['senha'];

            $code = mysqli_real_escape_string($conn,$code); 
            $code = cleanUrl($code);       
            $senha = $senha;

            $sql = mysqli_query($conn,"SELECT e.id,e.code,e.nome,pg.sigla,e.id_posto_grad,
                                              a.senha,d.nome diretoria,ed.cpf,ed.cnh,
                                              ed.vencimento_cnh,ed.categoria,ed.telefone
                                        FROM efetivos e
                                                INNER JOIN acessos a ON a.efetivo_id = e.id
                                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                INNER JOIN diretorias d On d.id = e.id_diretoria
                                                INNER JOIN efetivo_detalhes ed ON ed.id_efetivo = e.id
                                        WHERE e.code = '$code'");
            $row = mysqli_fetch_assoc($sql);
           
                if(password_verify($senha, $row['senha'])){ 
                    $success = true;
                    $dados = ['id'=>$row['id'],
                              'code'=>$row['code'],
                              'id_posto_grad'=>$row['id_posto_grad'],
                              'nome'=>$row['nome'],
                              'sigla'=>$row['sigla'],
                              'diretoria'=>$row['diretoria'],
                              'cpf'=>$row['cpf'],
                              'cnh'=>$row['cnh'],
                              'vencimento_cnh'=>$row['vencimento_cnh'],
                              'categoria'=>$row['categoria'],
                              'telefone'=>$row['telefone']
                              ];//senha está ok
                }else{
                    $success = false;
                    $dados = [];//senha errada
                }

                echo json_encode(['success'=>$success,'user'=>$dados]);

        }/* Login */

        //################### Configurar Senha #########################################
        if($data['action'] === 'alterar-senha'){

            $code = $data['matricula'];
            $senha = $data['nova_senha'];

            $senha = password_hash($senha,PASSWORD_DEFAULT);

            mysqli_query($conn,"UPDATE acessos a 
                                       INNER JOIN efetivos e 
                                             ON e.id = a.efetivo_id
                                       SET
                                       a.senha = '$senha',
                                       a.acesso = 1
                                WHERE e.code = '$code'");

            echo json_encode(['success'=>true]);

        }/*alterar-senha  */

        //##############################################################################
        if($data['action'] == 'update-perfil'){  
                
                $id_efetivo = $data['id'];                
                
                $sql = mysqli_query($conn,"SELECT e.*,ed.categoria,ed.cnh,ed.telefone,
                                                  ed.cpf 
                                           FROM efetivos e
                                                  INNER JOIN efetivo_detalhes ed
                                                        ON ed.id_efetivo = e.id
                                            WHERE e.id = '$id_efetivo'");
                $row = mysqli_fetch_assoc($sql);
                
                $nome = !empty($data['dadosParaEnviar']['nome']) ? strtoupper($data['dadosParaEnviar']['nome']) : $row['nome'];
                $graduacao = !empty($data['dadosParaEnviar']['graduacao']) ? $data['dadosParaEnviar']['graduacao'] : $row['id_posto_grad'];
                $instituicao = !empty($data['dadosParaEnviar']['instituicao']) ? $data['dadosParaEnviar']['instituicao'] : $row['id_instituicao'];
                $cpf = !empty($data['dadosParaEnviar']['cpf']) ? $data['dadosParaEnviar']['cpf'] : $row['cpf'];
                $cnh = !empty($data['dadosParaEnviar']['cnh']) ? $data['dadosParaEnviar']['cnh'] : $row['cnh'];
                $categoria = !empty($data['dadosParaEnviar']['categoria']) ? $data['dadosParaEnviar']['categoria'] : $row['categoria']; 
                $telefone = !empty($data['dadosParaEnviar']['telefone']) ? $data['dadosParaEnviar']['telefone'] : $row['telefone'];

                //echo json_encode([$nome,$graduacao,$instituicao,$cpf,$cnh,$categoria,$telefone]);

                $sql = mysqli_query($conn,"UPDATE efetivos e 
                                             INNER JOIN efetivo_detalhes ed
                                                   ON ed.id_efetivo = e.id
                                           SET 
                                                e.nome = '$nome',
                                                e.id_posto_grad = '$graduacao',
                                                e.id_instituicao = '$instituicao',
                                                ed.cpf = '$cpf',
                                                ed.cnh = $cnh,
                                                ed.categoria = '$categoria',
                                                ed.telefone = '$telefone'
                                            WHERE e.id = '$id_efetivo'");                           
                if($sql){
                    echo json_encode(['success'=>true]);
                }else{
                    echo json_encode(['success'=>false]);
                }
            }

            //##############################################################################
             if($data['action'] == 'cadastrar-descricao-avaria'){

                $id_km = $data['dados']['id_km'];
                $descricao = $data['dados']['descricao'];

                 mysqli_query($conn,"INSERT INTO avaria_veiculos (id_km_veiculo,descricao) 
                                            VALUES ('$id_km','$descricao')");

                echo json_encode(['success'=>true]);
             }

    }

?>