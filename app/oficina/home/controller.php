<?php
    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');

    //Listar os veículos que estão na lista de sinistro
    if(isset($_GET['lista-sinistro'])){

        $pesquisa = $_GET['pesquisa'];

            $query = empty($pesquisa) ? 'ORDER BY oso.id DESC' : 'WHERE (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%" OR c.nome LIKE "%'.$_GET['pesquisa'].'%" OR oso.numero_os LIKE "%'.$_GET['pesquisa'].'%")';

            $sql = mysqli_query($conn,"SELECT oso.id,oso.numero_os,oso.created,v.placa,v.modelo,
                                            c.nome categoria,oso.situacao,p.nome patrimonio,v.id_pertence
                                        FROM ordem_servico_sinistros oso
                                                INNER JOIN sinistros s ON s.id = oso.id_sinistro
                                                INNER JOIN veiculos v ON v.id = s.id_veiculo  
                                                INNER JOIN categorias c ON c.id = v.id_categoria
                                                INNER JOIN pertences p ON p.id = v.id_pertence
                                        $query");

                $dados['lista'] = '';

            while($row = mysqli_fetch_assoc($sql)){

                if($row['situacao'] == 0){
                    $situacao = '<span class="text-danger">PENDENTE</span>';
                    $btnVisual = '<a href="#" class="btn btn-resolver-os-sinistro btn-sm btn-warning" 
                                     data-id="'.$row['id'].'" data-patrimonio="'.$row['id_pertence'].'">
                                         RESOLVER
                                  </a>';
                }else{
                    $situacao = '<span class="text-success">RESOLVIDO</span>';
                    $btnVisual = '<a href="#" class="btn btn-visual-os-sinistro btn-sm btn-info" 
                                     data-id="'.$row['id'].'" data-tipo="1">
                                           VISUALIZAR
                                  </a>';
                } 

                $dados['lista'] .= '<tr>
                                        <td>OF - '.$row['numero_os'].'/'.date('Y').'</td>
                                        <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                        <td>'.$row['patrimonio'].'</td>
                                        <td class="text-center">'.$situacao.'</td>
                                        <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                        <td class="text-center">
                                            '.$btnVisual.'
                                        </td>
                                    </tr>'; 
        }        
    }

//#######################################################################################################
if(isset($_GET['lista-revisao-veiculo'])){

    $sql = mysqli_query($conn, "SELECT km.km_chegada,
                                       km.id_veiculo,
                                       v.placa,
                                       v.modelo
                                FROM km_veiculos km
                                INNER JOIN veiculos v 
                                    ON v.id = km.id_veiculo
                                INNER JOIN (
                                    SELECT id_veiculo, MAX(id) AS ultimo_id
                                    FROM km_veiculos
                                    WHERE km_chegada IS NOT NULL
                                    GROUP BY id_veiculo
                                ) ult 
                                    ON ult.id_veiculo = km.id_veiculo 
                                AND ult.ultimo_id = km.id
                                WHERE v.id_tipo_patrimonio <> 2
                                ORDER BY km.id DESC;");

        $dados = [
                'proximo' => ['total' => 0, 'veiculos' => []],
                'hoje'    => ['total' => 0, 'veiculos' => []],
                'atrasado'=> ['total' => 0, 'veiculos' => []]
            ];

        while ($row = mysqli_fetch_assoc($sql)) {

            $idVeiculo = $row['id_veiculo'];
            $veiculo = $row['placa'].' - '.$row['modelo'];
            $kmAtual   = (int) $row['km_chegada'];

            $sql0 = mysqli_query($conn,"SELECT km_revisao 
                                        FROM km_revisoes 
                                        WHERE id_veiculo = '$idVeiculo'
                                        AND km_revisao <> 0
                                        LIMIT 1");

            if (mysqli_num_rows($sql0) > 0) {

                $row0 = mysqli_fetch_assoc($sql0);
                $kmRevisao = (int) $row0['km_revisao'];

                $faltamKm = $kmRevisao - $kmAtual;

                $veiculo = [
                    'veiculo'    =>$veiculo,
                    'id_veiculo' => $idVeiculo,
                    'km_atual'   => $kmAtual,
                    'km_revisao' => $kmRevisao
                ];

                if ($faltamKm <= 500 && $faltamKm > 0) {

                    $dados['proximo']['total']++;
                    $dados['proximo']['veiculos'][] = $veiculo;

                } elseif ($faltamKm == 0) {

                    $dados['hoje']['total']++;
                    $dados['hoje']['veiculos'][] = $veiculo;

                } elseif ($faltamKm < 0) {

                    $dados['atrasado']['total']++;
                    $dados['atrasado']['veiculos'][] = $veiculo;
                }
            }
        }            
    }
//#######################################################################################################
if(isset($_GET['alterar-km-revisao'])){
    $id_veiculo = $_GET['id'];
    $km_revisao = $_GET['km'];

    mysqli_query($conn,"UPDATE km_revisoes SET
                               km_revisao = '$km_revisao'
                        WHERE id_veiculo = '$id_veiculo'");
}

//############################# ANEXOS DOS DOCUMENTOS DO SINISTRO ########################################
if(isset($_GET['documentos-anexos'])){

    $id_os_oficina = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT s.anexo_doc,km.id id_km FROM ordem_servico_sinistros oso
                                      INNER JOIN sinistros s 
                                            ON s.id = oso.id_sinistro
                                      INNER JOIN km_veiculos km
                                            ON km.id = s.id_km_veiculo
                               WHERE oso.id = '$id_os_oficina'");
    $row = mysqli_fetch_assoc($sql);
        if(!empty($row['anexo_doc'])){
            $anexo_ocorrencia = explode(',',$row['anexo_doc']);

            $tipo = ['CNH','OCORRÊNCIA','FICHA'];
            $cont = 0;

            foreach ($anexo_ocorrencia as $value) {
                $anexos[] = '<a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$value.'" target="_blank">ANEXO '.$tipo[$cont].'</a><br>';
                $cont++;
            }
         }else{
            $anexos = [];
         }    

   $dados = $anexos;
}

//#######################################################################################################
if(isset($_GET['detalhe-os-sinistro'])){

    $id_os_oficina = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT km.id id_km,s.anexo_doc,s.created data_sinistro,e.nome efetivo,
                                      pg.sigla,v.placa,v.modelo,oso.numero_os,s.observacao obs_sinistro,
                                      oso.id_usuario_sistema,oso.created data_os,v.id_pertence,oso.situacao
                               FROM ordem_servico_sinistros oso
                                      INNER JOIN sinistros s ON s.id = oso.id_sinistro
                                      INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
                                      INNER JOIN veiculos v ON v.id = s.id_veiculo
                                      INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                      INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE oso.id = '$id_os_oficina'");
    $row = mysqli_fetch_assoc($sql);

    $dados['dados'] = ['numero_os'=>$row['numero_os'],
                       'situacao'=>$row['situacao'] == 0 ? '<h5 class="text-danger">PENDENTE</h5>':'<h5 class="text-success">RESOLVIDO</h5>',
                       'observacao'=>$row['obs_sinistro'],
                       'tipo_servico'=>1];///tipo de serviço quando 1 é sinistro 

    $dados['btn'] = '<a href="/app/oficina/home/imprimir/os_oficina.php?id='.$id_os_oficina.'&pat='.$row['id_pertence'].'&tipo=1" class="btn btn-info btn-sm" target="_blank">IMPRIMIR</a>'; 

    $anexos = 'SEM DOCUMENTOS ANEXADOS';
    if(!empty($row['anexo_doc'])){
        $anexo_docs = explode(',',$row['anexo_doc']);
        $anexos = '<a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$anexo_docs[0].'" target="_blank">Anexo CNH</a><br><a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$anexo_docs[1].'" target="_blank">Anexo Ocorrência</a><br><a href="../../app/carga_veiculo/documentos/'.$row['id_km'].'/'.$anexo_docs[2].'" target="_blank">Anexo Ficha</a>';
    }       

    $dados['lista_preenchida_condutor'] = '<thead>
                                            <tr>
                                                <th class="text-center">Veículo</th>
                                                <th class="text-center">Motorista</th>
                                                <th class="text-center">Sinistro</th>
                                                <th class="text-center">Data</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                                <tr>
                                                    <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                                    <td>'.$row['sigla'].' - '.$row['efetivo'].'</td>
                                                    <td>'.$anexos.'</td>
                                                    <td class="text-center">'.date('d/m/Y',strtotime($row['data_sinistro'])).'</td>
                                                </tr>
                                          </tbody>';

    $sql1 = mysqli_query($conn,"SELECT e.nome efetivo,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE e.id = '".$row['id_usuario_sistema']."'");
    $row1 = mysqli_fetch_assoc($sql1);

    $dados['lista_preenchida_chefe_operacao'] = '<tr>
                         <td class="text-center">'.$row1['sigla'].' - '.$row1['efetivo'].'</td>
                         <td class="text-center">'.date('d/m/Y',strtotime($row['data_os'])).'</td>
                      </tr>';
}

//################################################################################################################
if(isset($_GET['select-nome'])){

    $sql = mysqli_query($conn,"SELECT e.id,e.nome efetivo,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE e.id_diretoria = 4");
        $dados = '<option value="">Selecione</option>';
    while($row = mysqli_fetch_assoc($sql)){
        $dados .= '<option value="'.$row['id'].'">'.$row['efetivo'].' - '.$row['sigla'].'</option>';
    }
}

//####################################################################################
//###################### FORMULÁRIO DOS VEÍCULOS LOCADOS #############################
//####################################################################################

//#################################################################################################################
if(isset($_POST['form-cad-locado-avaliacao-oficina-os'])){

    $id_os_oficina = $_POST['id_os_oficina'];
    $id_tipo_servico = $_POST['id_tipo_servico'];
    $id_efetivo = $_POST['nome_avaliacao_oficina'];
    $data = $_POST['data_avaliacao_oficina'];
    $encaminhamento = $_POST['encaminhamento_locado'];
    $descricao = $_POST['descricao_avaliacao'];

  //$dados = [$id_os_oficina,$id_tipo_servico,$id_efetivo,$data,$encaminhamento,$descricao];

    $sql = mysqli_query($conn,"SELECT id FROM os_oficina_avalicoes
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$id_tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        mysqli_query($conn,"INSERT INTO os_oficina_avalicoes (id_os_oficina,id_tipo_servico,id_efetivo,data,encaminhamento,descricao) 
                            VALUES ('$id_os_oficina','$id_tipo_servico','$id_efetivo','$data','$encaminhamento','$descricao')");
    }else{
        mysqli_query($conn,"UPDATE os_oficina_avalicoes SET 
                                   id_efetivo = '$id_efetivo',
                                   data = '$data',
                                   encaminhamento = '$encaminhamento',
                                   descricao = '$descricao' 
                            WHERE id_os_oficina = '$id_os_oficina'");
    }
    
    $dados = [$id_os_oficina,$id_tipo_servico];
}

//#################################################################################################################
if(isset($_POST['form-cad-locado-controle-os'])){

    $id_os_oficina = $_POST['id_os_oficina'];
    $id_tipo_servico = $_POST['id_tipo_servico'];
    $id_efetivo = $_POST['nome_controle_adm'];
    $data = $_POST['data_controle_adm'];
    $encaminhamento = $_POST['conclusao_adm'];
    $descricao = $_POST['descricao_adm'];
//$dados = [$id_os_oficina,$id_efetivo,$data,$encaminhamento,$descricao];
    $sql = mysqli_query($conn,"SELECT id FROM os_locado_controles
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$id_tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        mysqli_query($conn,"INSERT INTO os_locado_controles (id_os_oficina,id_tipo_servico,id_efetivo,data,encaminhamento,descricao) 
                            VALUES ('$id_os_oficina','$id_tipo_servico','$id_efetivo','$data','$encaminhamento','$descricao')");
    }else{
        mysqli_query($conn,"UPDATE os_locado_controles SET 
                                   id_efetivo = '$id_efetivo',
                                   data = '$data',
                                   encaminhamento = '$encaminhamento',
                                   descricao = '$descricao' 
                            WHERE id_os_oficina = '$id_os_oficina'");
    }
    
    $dados = [$id_os_oficina,$id_tipo_servico];
}

//#################################################################################################################
if(isset($_POST['form-cad-locado-conclusao'])){

    $id_os_oficina = $_POST['id_os_oficina'];
    $id_tipo_servico = $_POST['id_tipo_servico'];
    $id_efetivo = $_POST['nome_conclusao'];
    $km = $_POST['km_conclusao'];
    $data = $_POST['data_conclusao'];
    $conclusao = $_POST['conclusao'];
    $descricao = $_POST['descricao_conclusao'];
//$dados = [$id_os_oficina,$id_efetivo,$data,$encaminhamento,$descricao];
    $sql = mysqli_query($conn,"SELECT id FROM os_locado_conclusoes
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$id_tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        mysqli_query($conn,"INSERT INTO os_locado_conclusoes (id_os_oficina,id_tipo_servico,id_efetivo,km,data,conclusao,descricao) 
                            VALUES ('$id_os_oficina','$id_tipo_servico','$id_efetivo','$km','$data','$conclusao','$descricao')");
    }else{
        mysqli_query($conn,"UPDATE os_locado_conclusoes SET 
                                   id_efetivo = '$id_efetivo',
                                   km = '$km',
                                   data = '$data',
                                   conclusao = '$conclusao',
                                   descricao = '$descricao' 
                            WHERE id_os_oficina = '$id_os_oficina'");
    }
    
    $dados = [$id_os_oficina,$id_tipo_servico];
}

//##################################################################################################################
if(isset($_POST['form-locado-finalizar-os'])){

    $id_os_oficina = $_POST['id_os_oficina']; 
    $id_tipo_servico = $_POST['id_tipo_servico'];

        switch ($id_tipo_servico) {
            case 1:
                $sql0 = mysqli_query($conn,"SELECT oss.id FROM ordem_servico_sinistros oss
                                                       INNER JOIN os_oficina_avalicoes ooa ON ooa.id_os_oficina = oss.id
                                                       INNER JOIN os_locado_controles olc ON olc.id_os_oficina = oss.id
                                                       INNER JOIN os_locado_conclusoes olcc ON olcc.id_os_oficina = oss.id
                                                WHERE oss.id = '$id_os_oficina' AND ooa.id_tipo_servico = '$id_tipo_servico'
                                                AND olc.id_tipo_servico = '$id_tipo_servico' AND olcc.id_tipo_servico = '$id_tipo_servico'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $dados = false;
                    }else{
                        $dados = true;

                        mysqli_query($conn,"UPDATE ordem_servico_sinistros SET
                                                   situacao = 1
                                            WHERE id = '$id_os_oficina'");
                    }                               
                break;
            case 2:
                $sql0 = mysqli_query($conn,"SELECT osv.id FROM ordem_servico_avarias osv
                                                       INNER JOIN os_oficina_avalicoes ooa ON ooa.id_os_oficina = osv.id
                                                       INNER JOIN os_locado_controles olc ON olc.id_os_oficina = osv.id
                                                       INNER JOIN os_locado_conclusoes olcc ON olcc.id_os_oficina = osv.id
                                            WHERE osv.id = '$id_os_oficina' AND ooa.id_tipo_servico = '$id_tipo_servico'
                                            AND olc.id_tipo_servico = '$id_tipo_servico' AND olcc.id_tipo_servico = '$id_tipo_servico'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $dados = false;
                    }else{
                        $dados = true;

                        mysqli_query($conn,"UPDATE ordem_servico_avarias SET
                                                   situacao = 1
                                            WHERE id = '$id_os_oficina'");
                    } 
                break;
            case 3:
               $sql0 = mysqli_query($conn,"SELECT osr.id FROM ordem_servico_revisoes osr
                                                       INNER JOIN os_oficina_avalicoes ooa ON ooa.id_os_oficina = osr.id
                                                       INNER JOIN os_locado_controles olc ON olc.id_os_oficina = osr.id
                                                       INNER JOIN os_locado_conclusoes olcc ON olcc.id_os_oficina = osr.id
                                                WHERE osr.id = '$id_os_oficina' AND ooa.id_tipo_servico = '$id_tipo_servico'
                                                AND olc.id_tipo_servico = '$id_tipo_servico' AND olcc.id_tipo_servico = '$id_tipo_servico'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $dados = false;
                    }else{
                        $dados = true;

                        mysqli_query($conn,"UPDATE ordem_servico_revisoes SET
                                                   situacao = 1
                                            WHERE id = '$id_os_oficina'");
                    }
                break;
        }             

}

//########################################################################################
//############################# FUNÇÕES DAS OS LOCADOS  ##################################
//########################################################################################

//####################################################################################################################
if(isset($_GET['os_oficina_avalicoes'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];

    $sql = mysqli_query($conn,"SELECT * FROM os_oficina_avalicoes
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        $dados = '';
    }else{
        $dados = mysqli_fetch_assoc($sql);
    }
}

//####################################################################################################################
if(isset($_GET['os_locado_controles'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];

    $sql = mysqli_query($conn,"SELECT * FROM os_locado_controles
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        $dados = '';
    }else{
        $dados = mysqli_fetch_assoc($sql);
    }
}

//####################################################################################################################
if(isset($_GET['os_locado_conclusao'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];

    $sql = mysqli_query($conn,"SELECT * FROM os_locado_conclusoes
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        $dados = '';
    }else{
        $dados = mysqli_fetch_assoc($sql);
    }
}

//######################################################################################################################
if(isset($_GET['os_locado_btn_finalizar'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];
    $ooa = false;
    $olc = false;
    $oln = false;
    $dados = false;

    $sql = mysqli_query($conn,"SELECT id FROM os_oficina_avalicoes 
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0) $ooa = true;

    $sql = mysqli_query($conn,"SELECT id FROM os_locado_controles 
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0) $olc = true;

    $sql = mysqli_query($conn,"SELECT id FROM os_locado_conclusoes 
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0) $oln = true;

    if($ooa && $olc && $oln) $dados = true;

}
//####################################################################################
//###################### FORMULÁRIO DOS VEÍCULOS FROTA #############################
//####################################################################################

//#################################################################################################################
if(isset($_POST['form-cad-frota-avaliacao'])){

    $id_os_oficina = $_POST['id_os_oficina'];
    $id_tipo_servico = $_POST['id_tipo_servico'];
    $id_efetivo = $_POST['nome_avaliacao'];
    $data = $_POST['data_avaliacao'];
    $encaminhamento = $_POST['encaminhamento_frota'];
    $descricao = $_POST['descricao_avaliacao'];
//$dados = [$id_os_oficina,$id_efetivo,$data,$encaminhamento,$descricao];
    $sql = mysqli_query($conn,"SELECT id FROM os_frota_avalicoes
                               WHERE id_os_oficina = '$id_os_oficina'");
    if(mysqli_num_rows($sql) <= 0){
        mysqli_query($conn,"INSERT INTO os_frota_avalicoes (id_os_oficina,id_tipo_servico,id_efetivo,data,encaminhamento,descricao) 
                            VALUES ('$id_os_oficina','$id_tipo_servico','$id_efetivo','$data','$encaminhamento','$descricao')");
    }else{
        mysqli_query($conn,"UPDATE os_frota_avalicoes SET 
                                   id_efetivo = '$id_efetivo',
                                   data = '$data',
                                   encaminhamento = '$encaminhamento',
                                   descricao = '$descricao' 
                            WHERE id_os_oficina = '$id_os_oficina'");
    }
    
    $dados = [$id_os_oficina,$id_tipo_servico];
}

//#################################################################################################################
if(isset($_POST['form-cad-frota-controle'])){

    $id_os_oficina = $_POST['id_os_oficina'];
    $id_tipo_servico = $_POST['id_tipo_servico'];
    $id_efetivo = $_POST['nome_controle'];
    $data = $_POST['data_controle'];
    $smv = $_POST['smv_controle'];
    $descricao = $_POST['descricao_almo'];
//$dados = [$id_os_oficina,$id_efetivo,$data,$encaminhamento,$descricao];
    $sql = mysqli_query($conn,"SELECT id FROM os_frota_controles
                               WHERE id_os_oficina = '$id_os_oficina'");
    if(mysqli_num_rows($sql) <= 0){
        mysqli_query($conn,"INSERT INTO os_frota_controles (id_os_oficina,id_tipo_servico,id_efetivo,smv,data,descricao) 
                            VALUES ('$id_os_oficina','$id_tipo_servico','$id_efetivo','$smv','$data','$descricao')");
    }else{
        mysqli_query($conn,"UPDATE os_frota_controles SET 
                                   id_efetivo = '$id_efetivo',
                                   data = '$data',
                                   smv = '$smv',
                                   descricao = '$descricao' 
                            WHERE id_os_oficina = '$id_os_oficina'");
    }
    
    $dados = [$id_os_oficina,$id_tipo_servico];
}

//#################################################################################################################
if(isset($_POST['form-cad-frota-conclusao'])){

    $id_os_oficina = $_POST['id_os_oficina'];
    $id_tipo_servico = $_POST['id_tipo_servico'];
    $id_efetivo = $_POST['nome_conclusao'];
    $fiscal_pc = $_POST['fiscal_pc_conclusao'];
    $data = $_POST['data_conclusao'];

    $valor = $_POST['valor_conclusao'];
    $formato_a = '.';
    $formato_b = '_';
    $conteudo_ct = strtr($valor, $formato_a, $formato_b);
    $conteudo_br = str_ireplace('_','', $conteudo_ct);
    $a = ',';
    $b = '.';
    $valor = strtr($conteudo_br, $a, $b);

    $fiscal_sv = $_POST['fiscal_sv_conclusao'];
    $km = $_POST['km_conclusao'];
    $descricao = $_POST['descricao_conclusao'];
//$dados = $valor;
    $sql = mysqli_query($conn,"SELECT id FROM os_frota_conclusoes
                               WHERE id_os_oficina = '$id_os_oficina'");
    if(mysqli_num_rows($sql) <= 0){
        mysqli_query($conn,"INSERT INTO os_frota_conclusoes (id_os_oficina,id_tipo_servico,id_efetivo,fiscal_pc,data,valor,fiscal_sv,km,descricao) 
                            VALUES ('$id_os_oficina','$id_tipo_servico','$id_efetivo','$fiscal_pc','$data','$valor','$fiscal_sv','$km','$descricao')");
    }else{
        mysqli_query($conn,"UPDATE os_frota_conclusoes SET 
                                   id_efetivo = '$id_efetivo',
                                   fiscal_pc = '$fiscal_pc',
                                   data = '$data',
                                   valor = '$valor',
                                   fiscal_sv = '$fiscal_sv',
                                   km = '$km',
                                   descricao = '$descricao' 
                            WHERE id_os_oficina = '$id_os_oficina'");
    }
    
    $dados = [$id_os_oficina,$id_tipo_servico];
}

//##################################################################################################################
if(isset($_POST['form-frota-finalizar-os'])){

    $id_os_oficina = $_POST['id_os_oficina']; 
    $id_tipo_servico = $_POST['id_tipo_servico'];

        switch ($id_tipo_servico) {
            case 1:
                $sql = mysqli_query($conn,"SELECT v.id_pertence FROM ordem_servico_sinistros oss
                                                  INNER JOIN sinistros s ON s.id = oss.id_sinistro
                                                  INNER JOIN km_veiculos km ON km.id = s.id_km_veiculo
                                                  INNER JOIN veiculos v ON v.id = km.id_veiculo
                                           WHERE oss.id = '$id_os_oficina'");
                $row = mysqli_fetch_assoc($sql);
                 if($row['id_pertence'] == 1){//Veículos Próprios
                    $sql0 = mysqli_query($conn,"SELECT oss.id FROM ordem_servico_sinistros oss
                                                       INNER JOIN os_frota_avalicoes ofa ON ofa.id_os_oficina = oss.id
                                                       INNER JOIN os_frota_controles ofc ON ofc.id_os_oficina = oss.id
                                                       INNER JOIN os_frota_conclusoes ofcc ON ofcc.id_os_oficina = oss.id
                                                WHERE oss.id = '$id_os_oficina' AND ofa.id_tipo_servico = '$id_tipo_servico' 
                                                AND ofc.id_tipo_servico = '$id_tipo_servico' AND ofcc.id_tipo_servico = '$id_tipo_servico'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $dados = false;
                    }else{
                        $dados = true;
    
                        mysqli_query($conn,"UPDATE ordem_servico_sinistros SET
                                                situacao = 1
                                            WHERE id = '$id_os_oficina'");
                    }
                 }                                
                break;
            case 2:
                $sql = mysqli_query($conn,"SELECT v.id_pertence FROM ordem_servico_avarias osv
                                                  INNER JOIN avaria_veiculos av ON av.id = osv.id_avaria
                                                  INNER JOIN km_veiculos km ON km.id = av.id_km_veiculo
                                                  INNER JOIN veiculos v ON v.id = km.id_veiculo
                                           WHERE osv.id = '$id_os_oficina'");
                $row = mysqli_fetch_assoc($sql);
                 if($row['id_pertence'] == 1){//Veículos Próprios
                    $sql0 = mysqli_query($conn,"SELECT osv.id FROM ordem_servico_avarias osv
                                                       INNER JOIN os_frota_avalicoes ofa ON ofa.id_os_oficina = osv.id
                                                       INNER JOIN os_frota_controles ofc ON ofc.id_os_oficina = osv.id
                                                       INNER JOIN os_frota_conclusoes ofcc ON ofcc.id_os_oficina = osv.id
                                                WHERE osv.id = '$id_os_oficina' AND ofa.id_tipo_servico = '$id_tipo_servico' 
                                                AND ofc.id_tipo_servico = '$id_tipo_servico' AND ofcc.id_tipo_servico = '$id_tipo_servico'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $dados = false;
                    }else{
                        $dados = true;
    
                        mysqli_query($conn,"UPDATE ordem_servico_avarias SET
                                                situacao = 1
                                            WHERE id = '$id_os_oficina'");
                    }
                 } 
                break;
            case 3:
               $sql = mysqli_query($conn,"SELECT v.id_pertence FROM ordem_servico_revisoes osr
                                                  INNER JOIN lista_veiculo_revisoes lvr ON lvr.id = osr.id_lista_veiculo
                                                  INNER JOIN km_veiculos km ON km.id = lvr.id_km
                                                  INNER JOIN veiculos v ON v.id = km.id_veiculo
                                           WHERE osr.id = '$id_os_oficina'");
                $row = mysqli_fetch_assoc($sql);
                 if($row['id_pertence'] == 1){//Veículos Próprios
                    $sql0 = mysqli_query($conn,"SELECT osr.id FROM ordem_servico_revisoes osr
                                                       INNER JOIN os_frota_avalicoes ofa ON ofa.id_os_oficina = osr.id
                                                       INNER JOIN os_frota_controles ofc ON ofc.id_os_oficina = osr.id
                                                       INNER JOIN os_frota_conclusoes ofcc ON ofcc.id_os_oficina = osr.id
                                                WHERE osr.id = '$id_os_oficina' AND ofa.id_tipo_servico = '$id_tipo_servico' 
                                                AND ofc.id_tipo_servico = '$id_tipo_servico' AND ofcc.id_tipo_servico = '$id_tipo_servico'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $dados = false;
                    }else{
                        $dados = true;
    
                        mysqli_query($conn,"UPDATE ordem_servico_revisoes SET
                                                   situacao = 1
                                            WHERE id = '$id_os_oficina'");
                    }
                 }
                break;
        }
}

//########################################################################################
//############################# FUNÇÕES DAS OS FROTA  ##################################
//########################################################################################

//####################################################################################################################
if(isset($_GET['os_frota_avalicoes'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];

    $sql = mysqli_query($conn,"SELECT * FROM os_frota_avalicoes
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        $dados = '';
    }else{
        $dados = mysqli_fetch_assoc($sql);
    }
}

//####################################################################################################################
if(isset($_GET['os_frota_controles'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];

    $sql = mysqli_query($conn,"SELECT * FROM os_frota_controles
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0){
        $dados = '';
    }else{
        $dados = mysqli_fetch_assoc($sql);
    }    
}

//####################################################################################################################
if(isset($_GET['os_frota_conclusao'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];

    $sql = mysqli_query($conn,"SELECT * FROM os_frota_conclusoes
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");  
    if(mysqli_num_rows($sql) <= 0){
        $dados = '';
    }else{
        $row = mysqli_fetch_assoc($sql);    
        $row['valor'] = number_format($row['valor'],2,',','.');
        $dados = $row;
    }      
}

//######################################################################################################################
if(isset($_GET['os_frota_btn_finalizar'])){

    $id_os_oficina = $_GET['id'];
    $tipo_servico = $_GET['tipo'];
    $ooa = false;
    $olc = false;
    $oln = false;
    $dados = false;

    $sql = mysqli_query($conn,"SELECT id FROM os_oficina_avalicoes 
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0) $ooa = true;

    $sql = mysqli_query($conn,"SELECT id FROM os_locado_controles 
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0) $olc = true;

    $sql = mysqli_query($conn,"SELECT id FROM os_locado_conclusoes 
                               WHERE id_os_oficina = '$id_os_oficina'
                               AND id_tipo_servico = '$tipo_servico'");
    if(mysqli_num_rows($sql) <= 0) $oln = true;

    if($ooa && $olc && $oln) $dados = true;

}



//######################################################################################################################
//################################################ O.S AVARIAS #########################################################
//######################################################################################################################
if(isset($_GET['lista-avaria'])){

    $query = empty($pesquisa) ? 'ORDER BY osa.id DESC' : 'WHERE (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%" OR c.nome LIKE "%'.$_GET['pesquisa'].'%" OR osa.numero_os LIKE "%'.$_GET['pesquisa'].'%")';

            $sql = mysqli_query($conn,"SELECT osa.id,osa.numero_os,osa.created,v.placa,v.modelo,
                                            c.nome categoria,osa.situacao,p.nome patrimonio,v.id_pertence
                                        FROM ordem_servico_avarias osa
                                                INNER JOIN avaria_veiculos av ON av.id = osa.id_avaria
                                                INNER JOIN km_veiculos km ON km.id = av.id_km_veiculo
                                                INNER JOIN veiculos v ON v.id = km.id_veiculo  
                                                INNER JOIN categorias c ON c.id = v.id_categoria
                                                INNER JOIN pertences p ON p.id = v.id_pertence
                                        $query");

            $dados['lista'] = '';
        
        while($row = mysqli_fetch_assoc($sql)){

                if($row['situacao'] == 0){
                    $situacao = '<span class="text-danger">PENDENTE</span>';
                    $btnVisual = '<a href="#" class="btn btn-resolver-os-avaria btn-sm btn-warning" 
                                     data-id="'.$row['id'].'" data-patrimonio="'.$row['id_pertence'].'">
                                          RESOLVER
                                  </a>';
                }else{
                    $situacao = '<span class="text-success">RESOLVIDO</span>';
                    $btnVisual = '<a href="#" class="btn btn-visual-os-avaria btn-sm btn-info" 
                                     data-id="'.$row['id'].'" data-tipo=2>
                                          VISUALIZAR
                                  </a>';
                } 

                $dados['lista'] .= '<tr>
                                        <td>OF - '.$row['numero_os'].'/'.date('Y').'</td>
                                        <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                        <td>'.$row['patrimonio'].'</td>
                                        <td class="text-center">'.$situacao.'</td>
                                        <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                        <td class="text-center">
                                            '.$btnVisual.'
                                        </td>
                                    </tr>'; 
        }
}

//#######################################################################################################
if(isset($_GET['detalhe-os-avaria'])){

    $id_os_oficina = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT km.id id_km,av.descricao,av.created data_sinistro,e.nome efetivo,
                                      pg.sigla,v.placa,v.modelo,osa.numero_os,
                                      osa.id_usuario_sistema,osa.created data_os,v.id_pertence,osa.situacao
                               FROM ordem_servico_avarias osa
                                      INNER JOIN avaria_veiculos av ON av.id = osa.id_avaria
                                      INNER JOIN km_veiculos km ON km.id = av.id_km_veiculo
                                      INNER JOIN veiculos v ON v.id = km.id_veiculo
                                      INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                      INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE osa.id = '$id_os_oficina'");
    $row = mysqli_fetch_assoc($sql);

    $dados['dados'] = ['numero_os'=>$row['numero_os'],
                       'situacao'=>$row['situacao'] == 0 ? '<h5 class="text-danger">PENDENTE</h5>':'<h5 class="text-success">RESOLVIDO</h5>',
                       'tipo_servico'=>2];///tipo de serviço quando 1 é sinistro 

    $dados['btn'] = '<a href="/app/oficina/home/imprimir/os_oficina.php?id='.$id_os_oficina.'&pat='.$row['id_pertence'].'&tipo=1" class="btn btn-info btn-sm" target="_blank">IMPRIMIR</a>';     

    $dados['lista_preenchida_condutor'] = '<thead>
                                            <tr>
                                                <th class="text-center">Veículo</th>
                                                <th class="text-center">Motorista</th>
                                                <th class="text-center">Sinistro</th>
                                                <th class="text-center">Data</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                                <tr>
                                                    <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                                    <td>'.$row['sigla'].' - '.$row['efetivo'].'</td>
                                                    <td>'.$row['descricao'].'</td>
                                                    <td class="text-center">'.date('d/m/Y',strtotime($row['data_sinistro'])).'</td>
                                                </tr>
                                          </tbody>';

    $sql1 = mysqli_query($conn,"SELECT e.nome efetivo,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE e.id = '".$row['id_usuario_sistema']."'");
    $row1 = mysqli_fetch_assoc($sql1);

    $dados['lista_preenchida_chefe_operacao'] = '<tr>
                         <td class="text-center">'.$row1['sigla'].' - '.$row1['efetivo'].'</td>
                         <td class="text-center">'.date('d/m/Y',strtotime($row['data_os'])).'</td>
                      </tr>';
}











//######################################################################################################################
//################################################ SERVICES ORDER REVIEWS ##############################################
//######################################################################################################################
if(isset($_GET['lista-revisao'])){

    $query = empty($_GET['pesquisa']) ? 'ORDER BY osr.id DESC' : 'WHERE (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%" OR c.nome LIKE "%'.$_GET['pesquisa'].'%" OR osr.numero_os LIKE "%'.$_GET['pesquisa'].'%")';

    $sql = mysqli_query($conn,"SELECT osr.id,osr.numero_os,osr.created,osr.tipo,v.placa,v.modelo,
                                      c.nome categoria,osr.situacao,p.nome patrimonio,v.id_pertence,
                                      km.km_chegada
                               FROM ordem_servico_revisoes osr
                                     INNER JOIN lista_veiculo_revisoes lvr ON lvr.id = osr.id_lista_veiculo
                                     INNER JOIN km_veiculos km ON km.id = lvr.id_km
                                     INNER JOIN veiculos v ON v.id = km.id_veiculo  
                                     INNER JOIN categorias c ON c.id = v.id_categoria
                                     INNER JOIN pertences p ON p.id = v.id_pertence
                               $query");

            $dados['lista'] = '';

       if(mysqli_num_rows($sql) <= 0){

                $dados['lista'] .= '<tr>
                                        <td colspan="6" class="text-center text-danger">SEM REGISTRO DE O.S NO SISTEMA</td>
                                    </tr>';

       }else {
        
        while($row = mysqli_fetch_assoc($sql)){

                if($row['situacao'] == 0){
                    $situacao = '<span class="text-danger">PENDENTE</span>';
                    $btnVisual = '<a href="#" class="btn btn-resolver-os-revisao btn-sm btn-warning" 
                                     data-id="'.$row['id'].'" data-patrimonio="'.$row['id_pertence'].'">
                                          RESOLVER
                                  </a>';
                }else{
                    $situacao = '<span class="text-success">RESOLVIDO</span>';
                    $btnVisual = '<a href="#" class="btn btn-visual-os-revisao btn-sm btn-info" 
                                     data-id="'.$row['id'].'" data-tipo="3">
                                          VISUALIZAR
                                  </a>';
                } 

                $dados['lista'] .= '<tr>
                                        <td>OF - '.$row['numero_os'].'/'.date('Y').'</td>
                                        <td>'.$row['placa'].' - '.$row['modelo'].'</td>
                                        <td>'.$row['km_chegada'].'</td>
                                        <td>'.$row['patrimonio'].'</td>
                                        <td class="text-center">'.$situacao.'</td>
                                        <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                        <td class="text-center">
                                            '.$btnVisual.'
                                        </td>
                                    </tr>'; 
        }
    }
}

//#######################################################################################################
if(isset($_GET['detalhe-os-revisao'])){

    $id_os_oficina = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT osr.observacao,v.placa,v.modelo,osr.numero_os,osr.situacao,
                                      osr.id_usuario_sistema,osr.created data_os,v.id_pertence,
                                      osr.tipo,km.km_chegada
                               FROM ordem_servico_revisoes osr
                                      INNER JOIN lista_veiculo_revisoes lvr ON lvr.id = osr.id_lista_veiculo
                                      INNER JOIN km_veiculos km ON km.id = lvr.id_km
                                      INNER JOIN veiculos v ON v.id = km.id_veiculo
                               WHERE osr.id = '$id_os_oficina'");
    $row = mysqli_fetch_assoc($sql);

    $dados['dados'] = ['numero_os'=>$row['numero_os'],
                       'situacao'=>$row['situacao'] == 0 ? '<h5 class="text-danger">PENDENTE</h5>':'<h5 class="text-success">RESOLVIDO</h5>',
                       'observacao'=>$row['observacao']
                      ];

    $dados['btn'] = '<a href="/app/oficina/home/imprimir/os_oficina.php?id='.$id_os_oficina.'&pat='.$row['id_pertence'].'&tipo=2" class="btn btn-info btn-sm" target="_blank">IMPRIMIR</a>'; 

    $dados['lista_preenchida_condutor'] = '<thead>
                                            <tr>
                                                <th class="text-center">Placa</th>
                                                <th class="text-center">Modelo</th>
                                                <th class="text-center">KM</th>
                                                <th class="text-center">Tipo</th>
                                                <th class="text-center">Data</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                                <tr>
                                                    <td>'.$row['placa'].'</td>
                                                    <td>'.$row['modelo'].'</td>
                                                    <td>'.$row['km_chegada'].'</td>
                                                    <td>'.$row['tipo'].'</td>
                                                    <td class="text-center">'.date('d/m/Y',strtotime($row['data_os'])).'</td>
                                                </tr>
                                          </tbody>';

    $sql1 = mysqli_query($conn,"SELECT e.nome efetivo,pg.sigla FROM efetivos e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               WHERE e.id = '".$row['id_usuario_sistema']."'");
    $row1 = mysqli_fetch_assoc($sql1);

    $dados['lista_preenchida_chefe_operacao'] = '<tr>
                         <td class="text-center">'.$row1['sigla'].' - '.$row1['efetivo'].'</td>
                         <td class="text-center">'.date('d/m/Y',strtotime($row['data_os'])).'</td>
                      </tr>';
}

//########################################################################################################################







//######################################################################################################################
//################################################ LISTA DE VEICULOS REVISÃO ###########################################
//######################################################################################################################
if(isset($_GET['lista-veiculos-revisao'])){

    $query = empty($_GET['pesquisa']) ? 'ORDER BY lvr.id DESC' : 'WHERE (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%")';

    $sql = mysqli_query($conn,"SELECT lvr.id,v.placa,v.modelo,lvr.situacao,lvr.created,
                                      lvr.updated 
                               FROM lista_veiculo_revisoes lvr
                                      INNER JOIN km_veiculos km ON km.id = lvr.id_km
                                      INNER JOIN veiculos v ON v.id = km.id_veiculo
                               $query");
        $dados['lista'] = '';
    if(mysqli_num_rows($sql) <= 0){
        $dados['lista'] .= '<tr>
                                <td colspan="4" class="text-center text-danger">LISTA DE VEÍCULO VAZIA</td>
                            </tr>';
    }else{
        while($row = mysqli_fetch_assoc($sql)){
            
            if($row['situacao'] == 0){//Quando Ainda não foi feito nada
                $situacao = '<span class="text-warning">Em Revisão</span>';
                $btns = '<button class="btn btn-info btn-sm btn-criar-os" data-id='.$row['id'].'>
                            CRIAR O.S
                         </button>
                         <button class="btn btn-warning btn-sm btn-realizada-revisao" data-id='.$row['id'].'>
                            REALIZADA
                         </button>';
            }elseif($row['situacao'] == 1){//Quando o veículo foi para revisão e não precisou criar O.S
                $situacao = '<span class="text-success">Realizado</span>';
                $btns = '<button class="btn btn-success btn-sm" data-id='.$row['id'].' disabled>
                               '.date('d/m/Y',strtotime($row['updated'])).'
                         </button>';
            }else{//Quando o veículo precisou criar O.S
                $situacao = '<span class="text-info">Criada O.S</span>';
                $btns = '<button class="btn btn-info btn-sm" data-id='.$row['id'].' disabled>
                               '.date('d/m/Y',strtotime($row['updated'])).'
                         </button>';
            }

            $dados['lista'] .= '<tr>
                                  <td class="text-left">'.$row['placa'].' '.$row['modelo'].'</td>
                                  <td class="text-center">'.$situacao.'</td>
                                  <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                  <td class="text-center">   
                                      '.$btns.'
                                  </td>
                                </tr>';
        }
    }

}

//######################################################################################################################################
if(isset($_GET['abrir-modal-criar-os'])){
    $id_lista_revisao = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT numero_os FROM ordem_servico_revisoes
                               ORDER BY id DESC LIMIT 1");
    if(mysqli_num_rows($sql) <= 0){
        $dados['numero_os'] = 1;
    }else{
        while($row = mysqli_fetch_assoc($sql)){
            $dados['numero_os'] = $row['numero_os'] + 1;
        }
    }

    $sql = mysqli_query($conn,"SELECT lvr.id,v.placa,v.modelo,lvr.tipo,km.updated,km.km_chegada 
                               FROM lista_veiculo_revisoes lvr
                                      INNER JOIN km_veiculos km ON km.id = lvr.id_km
                                      INNER JOIN veiculos v ON v.id = km.id_veiculo
                              WHERE lvr.id = '$id_lista_revisao'");
        $dados['lista'] = '';
        while($row = mysqli_fetch_assoc($sql)){
            
            $dados['lista'] .= '<tr>
                                  <td class="text-center">'.$row['placa'].' '.$row['modelo'].'</td>
                                  <td class="text-center">'.$row['km_chegada'].'</td>
                                  <td class="text-center">'.$row['tipo'].'</td>                                  
                                  <td class="text-center">'.date('d/m/Y',strtotime($row['updated'])).'</td>                                  
                                    <input type="hidden" name="id" value="'.$row['id'].'"> 
                                    <input type="hidden" name="tipo" value="'.$row['tipo'].'">                                 
                                </tr>';
        }

        $sql = mysqli_query($conn,"SELECT e.nome,pg.sigla,lvr.created FROM lista_veiculo_revisoes lvr
                                          INNER JOIN efetivos e ON e.id = lvr.id_usuario
                                          INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                   WHERE lvr.id = '$id_lista_revisao'");
            $row = mysqli_fetch_assoc($sql);
            $dados['chefe_operacoes'] = '<tr>
                                           <td class="text-center">'.$row['sigla'].' - '.$row['nome'].'</td>
                                           <td class="text-center">'.date('d/m/Y',strtotime($row['created'])).'</td>
                                        </tr>';
} 

//########################################################################################################################
if(isset($_GET['servico-revisao-realizado'])){

    $id_lista_revisao = $_GET['id'];
    $dados = false;

    $sql = mysqli_query($conn,"UPDATE lista_veiculo_revisoes SET
                                      situacao = 1
                               WHERE id = '$id_lista_revisao'");
    if($sql) $dados = true;
}

//##########################################################################################################################
if(isset($_POST['form-cad-os-revisao'])){

    $numero_os = $_POST['numero_os'];
    $id_lista_veiculo = $_POST['id'];
    $tipo = $_POST['tipo'];
    $obsInsert = !empty($_POST['observacao']) ? ',observacao' : ''; 
    $obsValue = !empty($_POST['observacao']) ? ','.$_POST['observacao'].'' : '';       

    try {
        $sql = mysqli_query($conn,"INSERT INTO ordem_servico_revisoes (numero_os,id_lista_veiculo,tipo,id_usuario_sistema$obsInsert) 
                                   VALUES ('$numero_os','$id_lista_veiculo','$tipo','$id_usuario_sistema'$obsValue)");
        if($sql){
            $dados['situacao'] = true;
            mysqli_query($conn,"UPDATE lista_veiculo_revisoes SET
                                       situacao = 2
                                WHERE id = '$id_lista_veiculo'");            
        }      
    } catch (\Exception $e) {
        echo $e->getMessage();
        $dados['situacao'] = false;
    }

}

//################### CRIANDO UMA FUNÇÕES PARA SEREM USADAS COMO FORMULÁRIO DE CADASTRO DAS O.S ##################################################################################################################################


function renderFormularioAvaliacaoOficina(array $dados = []): string
{
    $id_os_oficina = htmlspecialchars($dados['id_os_oficina'] ?? '');
    $id_tipo_servico = htmlspecialchars($dados['id_tipo_servico'] ?? '');
    $data_avaliacao = htmlspecialchars($dados['data_avaliacao'] ?? '');
    $descricao = htmlspecialchars($dados['descricao'] ?? '');
    $encaminhamento = $dados['encaminhamento_locado'] ?? '';
    $nome_avaliacao_options = $dados['nome_avaliacao_options'] ?? '';

    $opcoesRadio = [
        'ENCAMINHAR' => 'Encaminhar Oficina Contratada',
        'CONSERTO' => 'Conserto na Oficina da DT',
        'AMBOS' => 'Ambos'
    ];

    $radiosHtml = '';
    foreach ($opcoesRadio as $valor => $rotulo) {
        $checked = ($encaminhamento === $valor) ? 'checked' : '';
        $radiosHtml .= "
            <div class=\"custom-control custom-radio custom-control-inline\">
                <input type=\"radio\" id=\"cadRadio{$valor}\" name=\"encaminhamento_locado\" class=\"custom-control-input\" value=\"{$valor}\" {$checked}>
                <label class=\"custom-control-label\" for=\"cadRadio{$valor}\">{$rotulo}</label>
            </div>";
    }

    return <<<HTML
<form id="form-cad-locado-avaliacao-oficina-os">
    <input type="hidden" name="id_os_oficina" class="id_os_oficina" value="{$id_os_oficina}">
    <input type="hidden" name="id_tipo_servico" class="id_tipo_servico" value="{$id_tipo_servico}">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="text-center text-danger">AVALIAÇÃO TÉCNICA DA OFICINA</h6>
                <div class="row">
                    <div class="col-12">
                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label for="cadNomeAvaliacaoOficinaOs">Nome:</label>
                                <select class="form-control selectNomeOs" id="cadNomeAvaliacaoOficinaOs" name="nome_avaliacao_oficina">
                                    {$nome_avaliacao_options}
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="cadDataAvaliacaoOficinaOs">Data:</label>
                                <input type="date" class="form-control" id="cadDataAvaliacaoOficinaOs" name="data_avaliacao_oficina" value="{$data_avaliacao}">
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-row">
                            {$radiosHtml}
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="cadDescricaoAvaliacaoOs">Descrição:</label>
                                <textarea class="form-control" id="cadDescricaoAvaliacaoOs" name="descricao_avaliacao" rows="3">{$descricao}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-row-reverse">
                    <button type="submit" class="btn btn-primary" id="btn-os-locado-avaliacao">Salvar Avaliação</button>
                </div>
            </div>
        </div>
    </div>
</form>
HTML;
}



    echo json_encode($dados);
?>