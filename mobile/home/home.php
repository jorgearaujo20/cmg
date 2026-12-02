l<?php

    session_start();
    include_once __DIR__ . '/../../config/config.php';
    include_once __DIR__ . '/../../config/connect.php';
    include_once __DIR__ . '/../../lib/lib_clean_url.php';
    include_once __DIR__ . '/../../lib/lib_upload_img_resize.php';
    include_once __DIR__ . '/../../lib/lib_upload_file.php';

    //###########################################################################
    if(isset($_GET['lista-veiculos'])){
        
        $id_usuario_sistema = $_GET['id'];        

        $query = empty($_GET['pesquisa']) ? 'ORDER BY mm.id DESC' : 'AND (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%")';

        $sql3 = mysqli_query($conn,"SELECT * FROM efetivo_detalhes
                                    WHERE id_efetivo = '$id_usuario_sistema'");
            if(mysqli_num_rows($sql3) <= 0){
                $dados['profile'] = false;
                $dados['alert_hab'] = false;
            }else{
                $row3 = mysqli_fetch_assoc($sql3);

                $date_current = strtotime(date('Y-m-d'));
                $date_sistem = strtotime($row3['vencimento_cnh']);                
                $dados['profile'] = true;
                $dados['alert_hab'] = false;

                switch (true) {
                    case $date_sistem <= $date_current:
                        $dados['alert_hab'] = 'Sua Habilitação perdeu a validade';
                        break;
                    case $date_sistem > $date_current:      
                            $dias = ($date_sistem - $date_current)/86400;
                        if($dias <= 30){
                            $dias;
                            $dados['alert_hab'] = 'Habilitação Faltando '.$dias.' para perder a validade';
                          }                                                
                        break;
                    default:
                        # code...
                        break;
                }                
            }
           

        $sql = mysqli_query($conn,"SELECT mm.id,v.placa,v.modelo,km.km_chegada,km.created,
                                          mm.id_km_veiculo id_km,v.abastecimento
                                   FROM missao_motoristas mm
                                          INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                   WHERE mm.id_efetivo = '$id_usuario_sistema' $query");

            $dados['lista'] = '';
            $dados['mobile_lista'] = '';
            $dados['alert'] = 0;

    if(mysqli_num_rows($sql) <= 0){
                $dados['lista'] .= '<div class="card">
                                      <div class="card-body">
                                        <h3 class="text-danger text-center">Lista Vazia de Veículo Cargueado</h3>
                                    </div>
                                </div> ';
     }else{

        while($row = mysqli_fetch_assoc($sql)){            

            if(empty($row['km_chegada'])){
                $situacao = '<strong><span class="text-danger">AGUARDANDO</span></strong>';
                $color = 'danger';
                $btnDeleteCheckList = '';
                
                $sql1 = mysqli_query($conn,"SELECT id FROM checklist_motoristas
                                            WHERE id_missao_motorista = '".$row['id']."'");
                    if(mysqli_num_rows($sql1) <= 0){
                        $btnCarguear = '<a href="#" class="btn btn-sm btn-carguear btn-success" data-id="'.$row['id_km'].'" data-toggle="tooltip" data-placement="top" title="Carguear Veículo.">CARGUEAR</a>';
                        $btn_visual = '';  
                        $dados['alert'] = 1;//Tem uma carga do chefe de operações                                              
                    }else{
                        $row1 = mysqli_fetch_assoc($sql1);
                        $situacao = '<strong><span class="text-warning">CARGUEADO</span></strong>';
                        $color = 'warning';
                        $btnDeleteCheckList = '<a href="#" class="btn btn-sm btn-delete-carguear btn-success" data-id="'.$row1['id'].'" data-toggle="tooltip" data-placement="top" title="Excluir Check-list Veículo.">CARGUEAR</a>';
                        $btnCarguear = ''; 
                        $btn_visual = '<a href="#" class="btn btn-sm btn-visual btn-info" data-id="'.$row['id_km'].'" data-toggle="tooltip" data-placement="top" title="Detalhes Veículo.">VIZUALIZAR</a>';
                    }
                
            }else{
                $situacao = '<strong><span class="text-success">DEVOLVIDO</span></strong>';
                $color = 'success';
                $btnCarguear = '';
                $btnDeleteCheckList = '';
                $btn_visual = '<a href="#" class="btn btn-sm btn-visual btn-info" data-id="'.$row['id_km'].'" data-toggle="tooltip" data-placement="top" title="Detalhes Veículo.">VIZUALIZAR</a>';
            }

            $sql2 = mysqli_query($conn,"SELECT e.nome efetivo,v.placa,v.modelo,pg.sigla,pc.id_km 
                                        FROM passagem_cargas pc
                                                INNER JOIN km_veiculos km ON km.id = pc.id_km
                                                INNER JOIN veiculos v ON v.id = km.id_veiculo
                                                INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                                                INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                        WHERE id_efetivo_recebendo = '$id_usuario_sistema' 
                                        AND pc.status = 0");
            if(mysqli_num_rows($sql2) <= 0){
                                            
              }else{
                $row2 = mysqli_fetch_assoc($sql2);
                $dados['alert'] = 2;//Tem uma carga do colega
                $dados['alert_descricao'] = $row2['sigla'].' - '.$row2['efetivo'].' está passando uma carga, ACEITAR?';
                $dados['id_km'] = $row2['id_km'];
                $dados['id_missao_motorista'] = $row['id'];
            }

             $dados['lista'] .= '<div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                          <div class="d-flex align-items-center">
                                            <div>
                                                 <span style="font-size:9px;"><strong>'.$row['modelo'].'</strong></span><br>
                                                 <span style="font-size:16px;" class="text-'.$color.'">'.$row['placa'].'</span><br>
                                                 <span style="font-size:10px;color:#9400D3"><strong>'.$row['abastecimento'].'</strong></span>
                                            </div>
                                         </div>
                                         <div class="d-flex align-items-center">
                                            <div>'.$situacao.'</div>
                                         </div>
                                         <div class="d-flex align-items-center">
                                            <div>
                                                <h5>'.$btn_visual.'</h5>
                                                <h5>'.$btnCarguear.'</h5>
                                                <span style="font-size:9px;"><strong>'.date('d/m/Y',strtotime($row['created'])).'</strong></span>
                                            </div>
                                         </div>                                            
                                       </div>
                                    </div>
                                </div> ';
        }
    }
 }

    //Visualizar detalhes do veículo
    if(isset($_GET['visualizar-detalhes'])){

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
        
            $dados['lista'] = '<li><strong>PLACA:</strong> <span class="text-danger">'.$row['placa'].'</span></li>
                                <li><strong>MODELO:</strong> <span class="text-danger">'.$row['modelo'].'</span></li>
                                <li><strong>ABASTECIMENTO:</strong> <span class="text-danger">'.$row['abastecimento'].'</span></li>
                                <li><strong>GIROFLEX:</strong> <span class="text-danger">'.$giroflex.'</span></li>
                                <li><strong>DESLOCAMENTO:</strong> <span class="text-danger">'.$row['deslocamento'].'</span></li>                                  
                                <li><strong>CARGA:</strong> <span class="text-danger">'.date('d/m/Y H:i',strtotime($row['created'])).'</span></li>
                                <li><strong>KM SAÍDA:</strong> <span class="text-danger">'.$row['km_saida'].'</span></li>
                                <li><strong>DESCARGA:</strong> <span class="text-danger">'.$descarga.'</span></li>
                                <li><strong>KM CHEGADA:</strong> <span class="text-danger">'.$row['km_chegada'].'</span></li>
                                <li><strong>LISTA DE ITENS:</strong></li>';

                $sql1 = mysqli_query($conn,"SELECT cm.lista_item,cm.foto_veiculo,cm.observacao 
                                            FROM checklist_motoristas cm
                                                   INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                                   INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                            WHERE km.id = '$id_km'");
                if(mysqli_num_rows($sql1) > 0){
                    $row1 = mysqli_fetch_assoc($sql1);
                    $lista_item = explode(",",$row1['lista_item']);
                        foreach ($lista_item as $value) {
                            $dados['lista'] .= '<li class="text-danger"> '.$value.'</li>';
                        }
                    $dados['lista'] .= '<li><strong>FOTOS VEÍCULO:</strong></li>';

                    $fotos = explode(',',$row1['foto_veiculo']);

                          $dados['lista'] .= '<div class="row">';

                        foreach ($fotos as $value) {                     

                            $dados['lista'] .= '<div class="col-6 mb-1">
                                                  <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                   <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                    <img class="img-responsive thumbnail" src="'.URLSITES.'/app/carga_veiculo/foto_veiculo/'.$row['id_km_veiculo'].'/'.$value.'" alt="" width="150" height="150">
                                                    </div>
                                                  </div>
                                                </div>';               
                        }

                        $dados['lista'] .= '</div">';

                    $dados['lista'] .= '<li><strong>OBSERVAÇÃO:</strong><br>'.$row1['observacao'].'</li><br>';
                    }
                $dados['lista'] .= '<li><strong>CARGA VEÍCULOS:</strong><br>';
                
                $sql2 = mysqli_query($conn,"SELECT e.nome efetivo,v.placa,v.modelo,pg.sigla,pc.status 
                                            FROM passagem_cargas pc
                                                           INNER JOIN km_veiculos km ON km.id = pc.id_km
                                                           INNER JOIN veiculos v ON v.id = km.id_veiculo
                                                           INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                            WHERE km.id = '$id_km' AND km.id_veiculo = '".$row['id_veiculo']."'
                                            AND pc.id_efetivo_recebendo = '".$row['id_efetivo']."'");                      
                if(mysqli_num_rows($sql2) <= 0){
                    $dados['lista'] .= '<li><strong> <span class="text-danger">Passada pelo Chefe de Operações</strong></span></li>';
                }else{
                    $row2 = mysqli_fetch_assoc($sql2);                    
                    $dados['lista'] .= '<li><strong> <span class="text-danger">Passada pelo '.$row2['sigla'].' - '.$row2['efetivo'].'</strong></span></li>';
                }

                $dados['lista'] .= '<li><strong>PASSAR CARGA:</strong></li>';

                    $sql_pc = mysqli_query($conn,"SELECT e.nome,pg.sigla,pc.created,pc.updated,pc.status 
                                                  FROM passagem_cargas pc
                                                      INNER JOIN efetivos e ON e.id = pc.id_efetivo_recebendo
                                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                               WHERE pc.id_km = '$id_km'");
                    if(mysqli_num_rows($sql_pc) <= 0){//<i class="mdi mdi-car text-success"></i>
                      if(empty($row['km_chegada'])){
                        $dados['lista'] .= '<li><a href="#" class="btn btn-sm btn-sucess btn-passar-carga" data-id="'.$id_km.'" data-toggle="tooltip" data-placement="top" title="Passar Veículo.">Passar Carga</a><br>
                        <i class="text-danger" style="font-size:9px">A Passagem de veículo só será realizada quando o outro motorista aceitar,se for rejeitada, a carga permanece contigo</i></li>';
                      }
                    }else{
                        $transferida = empty($row_pc['updated']) ? 'Aguardando...' : date('d/m/Y',strtotime($row_pc['updated'])); 
                        //$btn_delete = empty($row_pc['updated']) ? '<a href="#" class="delete-carga" data-id="'.$row['id_km_veiculo'].'"><i class="fas fas fa-trash text-danger"></i></a>' : '';
                        $dados['visual'] .= '<li>
                                               <ul>
                                                 <li>Passada para: '.$row_pc['sigla'].' - '.$row_pc['nome'].'</li>
                                                 <li>Data: '.date('d/m/Y',strtotime($row_pc['created'])).'</li>
                                                 <li>Transferida: '.$transferida.'</li>
                                                </ul>
                                              </li>';
                    }

                    $sql_problema = mysqli_query($conn,"SELECT id,anexo_doc,observacao,created 
                                                           FROM sinistros
                                                    WHERE id_km_veiculo = '$id_km'");
                if(mysqli_num_rows($sql_problema) <= 0){
                    $dados['lista'] .= '<li><strong>ACIDENTE DE TRÂNSITO:</strong></li>
                    <li><button class="btn btn-danger btn-sm btn-problema-veiculo" data-id_km="'.$id_km.'" data-toggle="tooltip" data-placement="top" title="Relatar problemas no Veículo.">ANEXAR OCORRÊNCIA</button></li><br>';
                }else{
                    $row_problema = mysqli_fetch_assoc($sql_problema);

                    $documentos = explode(',',$row_problema['anexo_doc']);

                    $dados['lista'] .= '<li><strong>DESCRIÇÃO SINISTRO:</strong></li>
                    <li class="text-info">'.date('d/m/Y H:i',strtotime($row_problema['created'])).'</li>';
                    foreach ($documentos as $documento) {
                        $name_file = explode('-',$documento);                      /* <i class="fas fas fa-pencil-alt"></i> */ 
                        $dados['lista'] .= '<li><a href="#" class="link-show-anexos" data-arquivo="'.$documento.'" data-id_km="'.$row['id_km_veiculo'].'">ANEXOS '.strtoupper($name_file[0]).'</a> <a href="#" class="text-warning btn-edit-anexos" data-id="'.$row_problema['id'].'" data-anexo="'.$documento.'">editar</a></li>';
                   }
                    $dados['lista'] .= '<li class="text-danger">'.$row_problema['observacao'].'</li>';                    
                }

                $sql = mysqli_query($conn,"SELECT * FROM avaria_veiculos
                                           WHERE id_km_veiculo = '$id_km'");
                if(mysqli_num_rows($sql) <= 0){
                    $dados['avaria'] = false;
                }else{
                    $row = mysqli_fetch_assoc($sql);
                    $dados['avaria'] = $row['descricao'];
                }
    }

//Delete da passagem de carga do veículo
    if(isset($_GET['delete-passagem-carga'])){

        $id_km_veiculo = $_GET['id'];

        mysqli_query($conn,"DELETE FROM passagem_cargas WHERE id_km = '$id_km_veiculo'");

        $sql = mysqli_query($conn,"SELECT id FROM missao_motoristas
                                WHERE id_km_veiculo = '$id_km_veiculo'");
        $row = mysqli_fetch_assoc($sql);

        $dados = $row['id'];
    }

    //Formulário de alteração dos dados de anexos de sinistro
if(isset($_POST['form-edit-anexo-sinistro'])){

    $id_sinistro = $_POST['id'];
    $anexo = $_POST['anexo'];

    $sql = mysqli_query($conn,"SELECT id_km_veiculo,anexo_doc 
                                FROM sinistros
                               WHERE id = '$id_sinistro'");
    $row = mysqli_fetch_assoc($sql);

    $documento = explode('-',$anexo);
    $tipo_doc = $documento[0];

    $unlink = "../../app/carga_veiculo/documentos/".$row['id_km_veiculo']."/".$anexo;
    $upload = "../../app/carga_veiculo/documentos/".$row['id_km_veiculo']."/";

    $arquivo = $_FILES['arquivo'];
    $nome = basename($arquivo['name']);
    $nomeArquivo = $tipo_doc.'-'.$nome;
    $caminhoCompleto = $upload . $nomeArquivo;

    // Remove o arquivo anterior (se existir)
    if ($unlink) {
        unlink($unlink);
    }    

    $documento_bd = explode(',',$row['anexo_doc']);    
    /* $anexo_delete = array_filter($documento_bd, function($item) use($anexo) {
                            return $item !== $anexo; // remove apenas se for 'banana'
                         }); */
    foreach ($documento_bd as $index => $value) {
        if($value === $anexo){
            $documento_bd[$index] = $nomeArquivo;
        }
    }
    $documento_bd_new = implode(',',$documento_bd);
    //$dados = $documento_bd_new;

    // Move o novo arquivo para o servidor
    if (move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        mysqli_query($conn,"UPDATE sinistros SET
                                   anexo_doc = '$documento_bd_new'
                            WHERE id = '$id_sinistro'");
    } else {
        //echo "Erro ao substituir o arquivo.";
    }
}

    //Botão de deletar Arquivos do sinistro
    if(isset($_GET['delete-arquivo'])){

        $id_lista_documento = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT id_km,documento FROM lista_documento_sinistros
                                   WHERE id = '$id_lista_documento'");
        $row = mysqli_fetch_assoc($sql);

        mysqli_query($conn,"DELETE FROM lista_documento_sinistros
                            WHERE id = '$id_lista_documento'");
        
        unlink('../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$row['documento']);

        $dados = $id_lista_documento;
    }

    //formulário de envio da descrição do problema do veículo
    if(isset($_POST['form-cad-documentos-sinistro'])){

        $id_km = $_POST['id_km'];
        $descricao = empty($_POST['descricao']) ? '' : $_POST['descricao'];
        
        $sql = mysqli_query($conn,"SELECT documento FROM lista_documento_sinistros
                                   WHERE id_km = '$id_km'");
        while($row = mysqli_fetch_assoc($sql)){
            $name_doc[] = $row['documento'];            
        }
        $name_doc = implode(',',$name_doc);
       
        $sql = mysqli_query($conn,"SELECT * FROM km_veiculos WHERE id = '$id_km'");
        $row = mysqli_fetch_assoc($sql);
        $id_veiculo = $row['id_veiculo'];
        
        mysqli_query($conn,"INSERT INTO sinistros (id_veiculo,id_km_veiculo,anexo_doc,observacao)
                                   VALUES ('$id_veiculo','$id_km','$name_doc','$descricao')");

        mysqli_query($conn,"DELETE FROM lista_documento_sinistros WHERE id_km = '$id_km'");

        $dados = $id_km; 
    }

    //####################################################################################################
    /* if(isset($_GET['visualizar-arquivo-anexado'])){
        $id_sinistro = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT anexo_doc,id_km_veiculo FROM sinistros
                                   WHERE id = '$id'");
        $row = mysqli_fetch_assoc($sql);

        $anexos = explode(',',$row['anexo_doc']);
        $cnh = empty($anexos[0]) ? '' : '<a src="'.URLSITES.'/app/mobile/pdf/'.$row['id_km_veiculo'].'/'.$anexos[0].'">cnh</a>';
        $ocorrencia = empty($anexos[1]) ? '' : '<a src="'.URLSITES.'/app/mobile/pdf/'.$row['id_km_veiculo'].'/'.$anexos[1].'">cnh</a>';
        $ficha = empty($anexos[2]) ? '' : '<a src="'.URLSITES.'/app/mobile/pdf/'.$row['id_km_veiculo'].'/'.$anexos[2].'">cnh</a>';

        $dados = ['cnh'=>$cnh,'ocorrencia'=>$ocorrencia,'ficha'=>$ficha];
    } */

    //#####################################################################################################
    if(isset($_GET['select'])){

        $sql = mysqli_query($conn,"SELECT id,nome FROM instituicoes");
            $dados['instituicao'] = '<option value="">SELECIONE</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['instituicao'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
        }

        $sql = mysqli_query($conn,"SELECT id,sigla FROM posto_grads");
            $dados['posto'] = '<option value="">SELECIONE</option>';
        while($row = mysqli_fetch_assoc($sql)){
            $dados['posto'] .= '<option value="'.$row['id'].'">'.$row['sigla'].'</option>';
        }
    }
    //Formulário de cadastramento da foto do veículo
    if(isset($_POST['form-cad-foto'])){
         /* var_dump($_POST);
        var_dump($_FILES);  */

            $id_missao_motorista = $_POST['id'];
            $cont = $_POST['cont_foto'];
            $photo = $_FILES['foto'];            

            $sql = mysqli_query($conn,"SELECT id_km_veiculo FROM missao_motoristas
                                       WHERE id = '$id_missao_motorista'");
            $row = mysqli_fetch_assoc($sql);
            $id_km = $row['id_km_veiculo'];

            $destiny = '../../app/carga_veiculo/foto_veiculo/'.$id_km.'/';

            $foto_name = uploadImgResize($photo, $destiny, 300, 300);

            if($foto_name){
                mysqli_query($conn,"INSERT INTO checklist_fotos (id_km_veiculo,foto)
                                           VALUES ('$id_km','$foto_name')");                
            }          
            
            $sql = mysqli_query($conn,"SELECT COUNT(id) AS cont FROM checklist_fotos
                                       WHERE id_km_veiculo = '$id_km'");
            $row = mysqli_fetch_assoc($sql);

            $dados = ['id_km'=>$id_km,'cont'=>$row['cont']];            
    }

    //##################################################################################
    if(isset($_GET['visualizacao-foto-modal-checklist'])){

        $id_km = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT id,foto FROM checklist_fotos
                                   WHERE id_km_veiculo = '$id_km'");
          $dados['lista'] = '';
            $cont = 0;
        if(mysqli_num_rows($sql) <= 0){
            $dados['lista'] = 'Lista Vazia';
        }else{
          while($row = mysqli_fetch_assoc($sql)){
                $dados['lista'] .= '<div class="col-6">
                                <img class="img-responsive thumbnail" src="'.URLSITES.'/app/carga_veiculo/foto_veiculo/'.$id_km.'/'.$row['foto'].'" alt="" width="150" heigth="100">
                                <a href="#" class="btn-delete-photo" data-id="'.$row['id'].'"><i class="mdi mdi-delete text-danger"></i></a>
                            </div>';
                $cont++;     
            }
            $dados['cont'] = $cont;
        }
    }

//Deletando foto escolhida no checklist
if(isset($_GET['delete-photo-list'])){
    $id_checklist = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT id_km_veiculo,foto FROM checklist_fotos
                                   WHERE id = '$id_checklist'");
        $row = mysqli_fetch_assoc($sql);
        $dados = $row['id_km_veiculo'];

        unlink('../../app/carga_veiculo/foto_veiculo/'.$row['id_km_veiculo'].'/'.$row['foto']);

    mysqli_query($conn,"DELETE FROM checklist_fotos WHERE id = '$id_checklist'");
    
}

//Formulário de cadastrar carga de veículo
if(isset($_POST['form-cadastrar-carga-veiculo'])){
    //$dados = $_POST;
    $id_km = $_POST['id_km'];
    $lista_item = !empty($_POST['verificacao']) ? implode(",",$_POST['verificacao']) : 'Tudo Ok';
    $combustivel = $_POST['combustivel'];
    $observacao = $_POST['observacao'];

    $sql = mysqli_query($conn,"SELECT foto FROM checklist_fotos
                               WHERE id_km_veiculo = '$id_km'");
    while($row = mysqli_fetch_assoc($sql)){
        $fotos[] = $row['foto'];
    }
    $foto = implode(',',$fotos);

    $sql0 = mysqli_query($conn,"SELECT id FROM missao_motoristas
                                WHERE id_km_veiculo = '$id_km'");
    $row0 = mysqli_fetch_assoc($sql0);
    $id_missao_motorista = $row0['id'];

    //$dados = [$id_missao_motorista,$id_km,$lista_item,$combustivel,$foto];

    mysqli_query($conn,"INSERT INTO checklist_motoristas (id_missao_motorista,lista_item,nivel_combustivel,foto_veiculo,observacao) 
                        VALUES ('$id_missao_motorista','$lista_item','$combustivel','$foto','$observacao')");

    mysqli_query($conn,"DELETE FROM checklist_fotos WHERE id_km_veiculo = '$id_km'");

    $sql = mysqli_query($conn,"SELECT * FROM passagem_cargas
                               WHERE id_km = '$id_km' AND status = 0");
    if(mysqli_num_rows($sql) > 0){
        mysqli_query($conn,"UPDATE passagem_cargas SET 
                                   status = 1 
                            WHERE id_km = '$id_km' AND status = 0");
    }

}

//########################################################################################################
if(isset($_GET['data-profile'])){

    $id_usuario_sistema = $_GET['id'];
    $dados['editar_profile'] = [];

    $sql = mysqli_query($conn,"SELECT e.id,e.nome,e.code,pg.nome pg,pg.id id_pg,i.nome instituicao,i.id id_inst
                               FROM efetivos e 
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                      INNER JOIN instituicoes i ON i.id = e.id_instituicao
                               WHERE e.id = '$id_usuario_sistema'");
    $row = mysqli_fetch_assoc($sql);
    $dados['profile'] = '<li><strong><span class="text-danger">Matrícula:</span></strong> '.$row['code'].'</li>
                             <li><strong><span class="text-danger">Nome:</span></strong> '.$row['nome'].'</li>
                             <li><strong><span class="text-danger">Posto/Graduação:</span></strong> '.$row['pg'].'</li>
                             <li><strong><span class="text-danger">Instituição:</span></strong> '.$row['instituicao'].'</li>';

    array_push($dados['editar_profile'],$row);

    $sql = mysqli_query($conn,"SELECT cpf,cnh,vencimento_cnh,categoria,telefone
                               FROM efetivo_detalhes
                               WHERE id_efetivo = '".$row['id']."'");
    if(mysqli_num_rows($sql) <= 0){
        $dados['profile'] .= '<li><strong><span class="text-danger">CPF:</span></strong> SEM INFORMAÇÃO</li>
                              <li><strong><span class="text-danger">CNH:</span></strong> SEM INFORMAÇÃO</li>
                              <li><strong><span class="text-danger">Categoria:</span></strong> SEM INFORMAÇÃO</li>
                              <li><strong><span class="text-danger">Vencimento CNH:</span></strong> SEM INFORMAÇÃO</li>
                              <li><strong><span class="text-danger">Telefone:</span></strong> SEM INFORMAÇÃO</li>';
    }else{
        $row = mysqli_fetch_assoc($sql);
        $data = empty($row['vencimento_cnh']) ? '' : date('d/m/Y',strtotime($row['vencimento_cnh']));
        $dados['profile'] .= '<li><strong><span class="text-danger">CPF:</span></strong> '.$row['cpf'].'</li>
                                 <li><strong><span class="text-danger">CNH:</span></strong> '.$row['cnh'].'</li>
                                 <li><strong><span class="text-danger">Categoria:</span></strong> '.$row['categoria'].'</li>
                                 <li><strong><span class="text-danger">Vencimento CNH:</span></strong> '.$data.'</li>
                                 <li><strong><span class="text-danger">Telefone:</span></strong> '.$row['telefone'].'</li>';
    }
    
    array_push($dados['editar_profile'],$row);
}

//####################################################################################################
if(isset($_GET['carrega-selects'])){
    $sql = mysqli_query($conn,"SELECT * FROM instituicoes");
       $dados['instituicao'] = '<option>Selecione</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados['instituicao'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
    }

    $sql = mysqli_query($conn,"SELECT * FROM posto_grads");
       $dados['posto_grad'] = '<option>Selecione</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados['posto_grad'] .= '<option value="'.$row['id'].'">'.$row['nome'].'</option>';
    }
}
//########################################################################################################
if(isset($_POST['form-editar-profile'])){

    $id_efetivo = $_POST['id_efetivo'];
    $nome = $_POST['nome'];
    $graduacao = $_POST['graduacao'];
    $instituicao = $_POST['instituicao'];       
    $telefone = $_POST['telefone'];
    $cpf = $_POST['cpf'];
    $categoria = $_POST['categoria'];
    $cnh = $_POST['cnh'];
    $data = $_POST['data'];
/* $dados = $_POST; */
    if(strlen($_POST['cpf']) < 11 || strlen($_POST['cnh']) < 11){
        $dados = false;
    }else{
        $dados = true;
        //$dados = [$cpf,$cnh];

        $sql = mysqli_query($conn,"SELECT id,vencimento_cnh FROM efetivo_detalhes
                                   WHERE id_efetivo = '$id_efetivo'");
            if(mysqli_num_rows($sql) <= 0){
                mysqli_query($conn,"INSERT INTO efetivo_detalhes (id_efetivo,cpf,cnh,vencimento_cnh,categoria,telefone) VALUES ('$id_efetivo','$cpf','$cnh','$data','$categoria','$telefone')");
            }else{
                $row = mysqli_fetch_assoc($sql);
                $data = empty($data) ? $row['vencimento_cnh'] : $data;

                mysqli_query($conn,"UPDATE efetivo_detalhes SET
                                            cpf = '$cpf',
                                            cnh = $cnh,
                                            vencimento_cnh = '$data',
                                            categoria = '$categoria',
                                            telefone = '$telefone'
                                    WHERE id_efetivo = '$id_efetivo'");
            }

            mysqli_query($conn,"UPDATE efetivos SET
                                        nome = '$nome',
                                        id_posto_grad = '$graduacao',
                                        id_instituicao = '$instituicao'
                                WHERE id = '$id_efetivo'");          
    } 
}

//#########################################################################################
if(isset($_POST['form-cad-problema-veiculo'])){

    $id_km = $_POST['id_km_veiculo'];
    $detalhe_problema = $_POST['report_problem_car'];
    
    mysqli_query($conn,"INSERT INTO avaria_veiculos (id_km_veiculo,descricao) 
                               VALUES ('$id_km','$detalhe_problema')");

    $dados = $id_km;
}
//Passar carga do veículo para outro motorista
if(isset($_GET['passar-carga-veiculo'])){

    $id_km = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,dv.nome deslocamento,km.id id_km_veiculo,
                                      km.id_deslocamento,v.id id_veiculo 
                               FROM km_veiculos km
                                      INNER JOIN veiculos v ON v.id = km.id_veiculo
                                      INNER JOIN deslocamento_veiculos dv ON dv.id = km.id_deslocamento
                               WHERE km.id = '$id_km'");
    $row = mysqli_fetch_assoc($sql);

    $dados['lista'] = '<div class="form-row">
                      <div class="form-group col-md-6">
                        <label><strong>VEÍCULO:</strong> <span class="text-danger">'.$row['placa'].' / '.$row['modelo'].'</span></label> 
                      </div>
                      <div class="form-group col-md-6">
                        <label><strong>DESLOCAMENTO:</strong> <span class="text-danger">'.$row['deslocamento'].'</span></label> 
                      </div>
                                            
                 </div>';

            $dados['lista'] .= '
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label><strong>Km Final:</strong></label> 
                                <input type="number" class="form-control" name="km_final" required style="background-color:#CCC">
                                <input type="hidden" name="id_km_veiculo" value="'.$row['id_km_veiculo'].'">
                            </div>
                            <div class="form-group col-md-6">
                                <label><strong>Motorista:</strong></label>
                                <input type="text" class="form-control" id="pesquisa-motorista-passar-carga" placeholder="Pesquise pelo nome ou matricula" style="background-color:#CCC">
                                <input type="hidden" id="value_id_efetivo" name="id_efetivo">
                                <div class="list-group" id="lista-pesquisa-motorista">
                                </div>'; 
            
        $dados['lista'] .= '</div>
                         </div>';

}
//Pesquisa de motorista da passagem de carga do veículo
if(isset($_GET['pesquisa-motorista-passagem-carga'])){
    $query = empty($_GET['pesquisa']) ? 'WHERE pg.id > 2 ORDER BY pg.id,e.nome ASC LIMIT 20' : 'WHERE pg.id > 2 AND (e.nome LIKE "%'.$_GET['pesquisa'].'%" OR e.code LIKE "%'.$_GET['pesquisa'].'%")';

    $sql = mysqli_query($conn,"SELECT e.id,e.nome efetivo,e.id id_efetivo,pg.sigla
                               FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               $query");
       $dados = '';
    while($row = mysqli_fetch_assoc($sql)){
        $sql0 = mysqli_query($conn,"SELECT km.id FROM missao_motoristas mm
                                           INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                    WHERE mm.id_efetivo = '".$row['id_efetivo']."' AND 
                                    km.km_chegada IS NULL");
            if(mysqli_num_rows($sql0) <= 0){
                $dados .= '<a href="#" class="list-group-item list-group-item-action link-escolha-motorista" data-id='.$row['id'].'>'.$row['sigla'].' - '.$row['efetivo'].'</a>';               
            }else{
                $dados .= '<span class="list-group-item list-group-item-action text-danger" data-sit=indisponivel>'.$row['sigla'].' - '.$row['efetivo'].'<br><span class="text-warning" style="font-size:8px"><i>Motorista Tem carga em aberto</i></span></span>';
            }
        
    }             
}

//formulário de passagem de carga de veículo
if(isset($_POST['form-passar-carga'])){

    $id_km_veiculo = $_POST['id_km_veiculo'];
    $km_final = $_POST['km_final'];
    $id_efetivo_recebendo = $_POST['id_efetivo'];
    $id_efetivo_passando = $_POST['id_motorista'];
    //$dados = $_POST;

    mysqli_query($conn,"INSERT INTO passagem_cargas (id_km,km_final,id_efetivo_passando,id_efetivo_recebendo)
                                VALUES ('$id_km_veiculo','$km_final','$id_efetivo_passando','$id_efetivo_recebendo')");
    
    $dados = $id_km_veiculo;
}

//#################################################################################
if(isset($_GET['aceitando-carga-veiculo'])){ 

    $id_km = $_GET['id'];
    $choose = $_GET['choose'];

    if($choose == 1){

    $sql = mysqli_query($conn,"SELECT * FROM passagem_cargas 
                               WHERE id_km = '$id_km'");
    $row = mysqli_fetch_assoc($sql);
    $id_usuario_sistema = $row['id_efetivo_recebendo'];

    mysqli_query($conn,"UPDATE passagem_cargas SET
                               status = 1
                        WHERE id_km = '$id_km'");

    mysqli_query($conn,"UPDATE km_veiculos SET 
                               km_chegada = '".$row['km_final']."'
                        WHERE id = '$id_km'");

    $sql0 = mysqli_query($conn,"SELECT * FROM km_veiculos
                                WHERE id = '$id_km'");
    $row0 = mysqli_fetch_assoc($sql0);

    mysqli_query($conn,"INSERT INTO km_veiculos (id_veiculo,id_deslocamento,km_saida)
                        VALUES ('".$row0['id_veiculo']."','".$row0['id_deslocamento']."','".$row['km_final']."')");

    $id_km_new = mysqli_insert_id($conn);

            mysqli_query($conn,"INSERT INTO missao_motoristas (id_efetivo,id_km_veiculo)
                                       VALUES ('$id_usuario_sistema','$id_km_new')");

    switch ($row0['id_deslocamento']) {
        case 2:
            $sql1 = mysqli_query($conn,"SELECT * FROM pagamento_veiculo_os
                                       WHERE id_km_veiculo = '$id_km'");
            $row1 = mysqli_fetch_assoc($sql1);
            $id_os = $row1['id_os'];
            mysqli_query($conn,"INSERT INTO pagamento_veiculo_os (id_km_veiculo,id_os)
                                       VALUES ('$id_km_new','$id_os')");
            mysqli_query($conn,"INSERT INTO lista_motorista_veiculo_os (id_os,id_veiculo,id_efetivo,data)
                                       VALUES ('$id_os','".$row0['id_veiculo']."','$id_usuario_sistema',NOW())");
        break;
        case 4:
            $sql1 = mysqli_query($conn,"SELECT * FROM observacao_veiculos
                                       WHERE id_km_veiculo = '$id_km'");
            $row1 = mysqli_fetch_assoc($sql1);
            $observacao = $row1['observacao'];
            mysqli_query($conn,"INSERT INTO observacao_veiculos (id_km_veiculo,observacao)
                                       VALUES ('$id_km_new','$observacao')");
        break;            
        case 5:
            $sql1 = mysqli_query($conn,"SELECT * FROM emprestimo_veiculos
                                       WHERE id_km_veiculo = '$id_km'");
            $row1 = mysqli_fetch_assoc($sql1);
            $id_local_emprestimo = $row1['id_local_emprestimo'];
            mysqli_query($conn,"INSERT INTO emprestimo_veiculos (id_km_veiculo,id_local_emprestimo)
                                       VALUES ('$id_km_new','$id_local_emprestimo')");
        break;
    }

    $dados = $id_km_new;

    }else{

        mysqli_query($conn,"DELETE FROM passagem_cargas WHERE id_km = '$id_km'");

    }    
}

    echo json_encode($dados);
?>