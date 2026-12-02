<?php
    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../../lib/lib_upload_file.php'; 
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');

    function permissionUserAll($conn,$id_user){            
        $sql = mysqli_query($conn,"SELECT e.id,a.id FROM efetivos e
                                          INNER JOIN acessos a ON a.efetivo_id = e.id
                                   WHERE e.id = '$id_user' AND a.id_super_usuario = 1");
        if(mysqli_num_rows($sql) > 0){
            return true;
        }else{
            return false;
        }
    }


//Lista de devolução de pagamento dos veículos
    if(isset($_GET['lista-devolucao-veiculos'])){

        $pesquisa = $_GET['pesquisa'];

        $query = empty($pesquisa) ? 'ORDER BY km.id DESC LIMIT 30' : 'AND (v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%")';

        $sql = mysqli_query($conn,"SELECT v.id id_veiculo,v.placa,v.modelo,v.ano,v.id_tipo_patrimonio,
                                          km.id id_km,km.id_deslocamento,
                                          km.created data_saida 
                                   FROM km_veiculos km
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                   WHERE km_chegada IS NULL $query");
            $dados['lista'] = '';
        while($row = mysqli_fetch_assoc($sql)){ 
            
            if($row['id_tipo_patrimonio'] == 1){
                $ficha = false;
            }else{
                $ficha = true;
            }

            $id_os = '';

            switch ($row['id_deslocamento']) {
                case 1:
                    $deslocamento = 'SERVIÇO ORDINÁRIO';
                    $sql0 = mysqli_query($conn,"SELECT d.nome diretoria FROM missao_motoristas mm
                                                       INNER JOIN efetivos e ON e.id = mm.id_efetivo 
                                                       INNER JOIN diretorias d ON d.id = e.id_diretoria
                                                       INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                WHERE km.id = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $missao = $row0['diretoria'];
                    break;
                case 2:
                    $sql0 = mysqli_query($conn,"SELECT os.id,os.numero_ordem,os.created,c.nome cidade FROM missao_motoristas mm
                                                       INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                                                       INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                       INNER JOIN cidades c ON c.id = os.id_cidade
                                                WHERE mm.id_km_veiculo = '".$row['id_km']."' AND 
                                                lmvo.id_veiculo = '".$row['id_veiculo']."'");
                    if(mysqli_num_rows($sql0) <= 0){
                        /*$deslocamento = '<span class="text-danger">ERRO O.S</span>';
                        $missao = '<span class="text-danger">ERRO O.S</span>';*/
                        $deslocamento = 'ORDEM SERVIÇO';
                        $missao = 'ORDEM SERVIÇO';
                    }else{
                        $row0 = mysqli_fetch_assoc($sql0);
                        $deslocamento = 'DT/'.$row0['numero_ordem'].'/'.date('Y',strtotime($row0['created']));
                        $missao = strtoupper($row0['cidade']);
                        $id_os = $row0['id'];
                    }                    
                    break;
                case 3:
                     $deslocamento = 'OFICINA';
                    $missao = 'MANUTENÇÃO';
                    break;
                case 4:
                    $sql0 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $deslocamento = 'OUTROS';
                    $missao = !empty($row0['observacao']) ? strtoupper($row0['observacao']) : 'SEM INFORMAÇÕES';
                    break;                
                 case 5:
                    $sql0 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                       INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                WHERE id_km_veiculo = '".$row['id_km']."'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $deslocamento = 'EMPRESTIMO';
                        $missao = 'EMPRESTIMO';
                    }else{
                        $row0 = mysqli_fetch_assoc($sql0);
                        $deslocamento = 'EMPRESTIMO';
                        $missao = $row0['nome'];
                    }                    
                    break;
                case 6:
                    $sql0 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                WHERE id_km_veiculo = '".$row['id_km']."'");
                    $row0 = mysqli_fetch_assoc($sql0);
                    $deslocamento = 'LOCADORA';
                    $missao = 'MANUNTENÇÃO';
                    break;
            }

            $sql0 = mysqli_query($conn,"SELECT mm.id FROM checklist_motoristas cm
                                               INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                               INNER JOIN km_veiculos km ON km.id = id_km_veiculo
                                        WHERE km.id = '".$row['id_km']."'");
            $row0 = mysqli_fetch_assoc($sql0);
            $cheklist = mysqli_num_rows($sql0) <= 0 ? '<span class="text-warning">AGUARDANDO</span>' : '<span class="text-info"><a href="#" class="text-success btn-checklist" data-id="'.$row0['id'].'">EFETUADO</a></span>';

            $dados['lista'] .= '<tr>
                                    <td>'.$row['modelo'].' - '.$row['placa'].'</td>
                                    <td class="text-center">'.$cheklist.'</td> 
                                    <td class="d-none d-md-table-cell">'.$deslocamento.'</td>                                    
                                    <td class="d-none d-md-table-cell">'.$missao.'</td>
                                    <td class="text-center">'.date('d/m/Y H:i',strtotime($row['data_saida'])).'</td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-warning btn-devolucao-veiculo" data-id="'.$row['id_km'].'">
                                            Devolução
                                        </a>     
                                    </td>
                                </tr>';

        }

    } 

    //Visualizar detalhes do veículo
    if(isset($_GET['visualizar-detalhes'])){

        $id_missao_motorista = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT v.placa,v.modelo,d.nome deslocamento,km.id id_km_veiculo,v.abastecimento,
                                          km.km_chegada,km.km_saida,km.created,km.updated,v.id id_veiculo
                                   FROM missao_motoristas mm
                                          INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                   WHERE mm.id = '$id_missao_motorista'");
                                   
        $row = mysqli_fetch_assoc($sql);

        $dados['id_km_veiculo'] = $row['id_km_veiculo'];

        $sql1 = mysqli_query($conn,"SELECT m.nome missao FROM missao_veiculos mv
                                                INNER JOIN missoes m ON m.id = mv.id_missao
                                            WHERE mv.id_km_veiculo = '".$row['id_km_veiculo']."'");
                if(mysqli_num_rows($sql1) <= 0){
                    $missao = '';
                }else{
                    $row1 = mysqli_fetch_assoc($sql1);
                    $missao = '<li><strong>MISSÃO:</strong> '.$row1['missao'].'</li>';
                }

        $sql0 = mysqli_query($conn,"SELECT g.numeracao FROM giroflex_pagamentos gp
                                          INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                                    WHERE gp.id_km_veiculo = '".$row['id_km_veiculo']."'");
            if(mysqli_num_rows($sql0) <= 0){
                $giroflex = 'SEM GIROFLEX';
            }else{
                $row0 = mysqli_fetch_assoc($sql0);
                $giroflex = $row0['numeracao'];
            }

                $descarga = empty($row['updated']) ? 'Não Entregue' : date('d/m/Y H:i',strtotime($row['updated']));

                $dados['visual_1'] = '<li><strong>PLACA:</strong> <span class="text-danger">'.$row['placa'].'</span></li>
                                    <li><strong>MODELO:</strong> <span class="text-danger">'.$row['modelo'].'</span></li>
                                    <li><strong>ABASTECIMENTO:</strong> <span class="text-danger">'.$row['abastecimento'].'</span></li>
                                    <li><strong>GIROFLEX:</strong> <span class="text-danger">'.$giroflex.'</li>
                                    <li><strong>DESLOCAMENTO:</strong> <span class="text-danger">'.$row['deslocamento'].'</span></li>
                                    '.$missao.'
                                    <li><strong>CARGA:</strong> <span class="text-danger">'.date('d/m/Y H:i',strtotime($row['created'])).'</span></li>
                                    <li><strong>KM SAÍDA:</strong> <span class="text-danger">'.$row['km_saida'].'</span></li>
                                    <li><strong>DESCARGA:</strong> <span class="text-danger">'.$descarga.'</span></li>
                                    <li><strong>KM CHEGADA:</strong> <span class="text-danger">'.$row['km_chegada'].'</span></li>                            
                                    <li><strong>LISTA DE ITENS:</strong></li>';

                $sql1 = mysqli_query($conn,"SELECT lista_item,foto_veiculo,observacao FROM checklist_motoristas
                                            WHERE id_missao_motorista = '$id_missao_motorista'");
                if(mysqli_num_rows($sql1) > 0){
                    $row1 = mysqli_fetch_assoc($sql1);

                    $lista_item = explode(",",$row1['lista_item']);

                        foreach ($lista_item as $value) {
                            $dados['visual_1'] .= '<li class="text-danger"> '.$value.'</li>';
                        }                    

                    $dados['visual_1'] .= '<li><strong>FOTOS VEÍCULO:</strong></li>
                                            <i class="text-danger">Arraste pro lado</i>';

                    $fotos = explode(',',$row1['foto_veiculo']);

                    $dados['fotos'] = $fotos;

                    /* $dados['visual'] .= '<div id="aniimated-thumbnials" class="list-unstyled row clearfix">';

                        foreach ($fotos as $value) {
                            
                            $dados['visual'] .= '<div class="col-md-6 col-sm-6 col-xs-6">
                                                    <a href="app/carga_veiculo/foto_veiculo/'.$row['id_km_veiculo'].'/'.$value.'" data-sub-html="Demo Description">
                                                    <img class="img-responsive thumbnail" src="app/carga_veiculo/foto_veiculo/'.$row['id_km_veiculo'].'/'.$value.'" alt="">
                                                    </a>
                                                </div>';

                             $dados['visual'] .= '<div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                   <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                    <img class="img-responsive thumbnail" src="app/carga_veiculo/foto_veiculo/'.$row['id_km_veiculo'].'/'.$value.'" alt="">
                                                    </div>
                                                  </div>';                
                        }

                        $dados['visual'] .= '</div>'; */

                    $dados['visual_2'] = '<li><strong>OBSERVAÇÃO:</strong><br>'.$row1['observacao'].'</li><br>';
                }              

                $dados['visual_2'] .= '<li><strong>CARGA VEÍCULOS:</strong><br>';
                
                $sql2 = mysqli_query($conn,"SELECT e.nome efetivo,v.placa,v.modelo,pg.sigla,pc.status FROM passagem_cargas pc
                                                           INNER JOIN km_veiculos km ON km.id = pc.id_km
                                                           INNER JOIN veiculos v ON v.id = km.id_veiculo
                                                           INNER JOIN efetivos e ON e.id = pc.id_efetivo_passando
                                                           INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                                    WHERE km.id = '".$row['id_km_veiculo']."' AND km.id_veiculo = '".$row['id_veiculo']."'"); 
                     $dados['visual_2'] .= '<ul>';
                if(mysqli_num_rows($sql2) <= 0){
                    $dados['visual_2'] .= '<li> Passada pelo Chefe de Operações</li>';
                }else{
                    $row2 = mysqli_fetch_assoc($sql2);
                    
                    $dados['visual_2'] .= '<li> Passada pelo '.$row2['sigla'].' - '.$row2['efetivo'].'</li>';
                }

                $dados['visual_2'] .= '</ul></li>';
                

                    $dados['visual_2'] .= '<li><strong>PASSAR CARGA:</strong></li>';

                    $sql_pc = mysqli_query($conn,"SELECT e.nome,pg.sigla,pc.created,pc.updated,pc.status 
                                                  FROM passagem_cargas pc
                                                      INNER JOIN efetivos e ON e.id = pc.id_efetivo_recebendo
                                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                               WHERE pc.id_km = '".$row['id_km_veiculo']."'");
                    if(mysqli_num_rows($sql_pc) <= 0){
                      if(empty($row['km_chegada'])){
                        $dados['visual_2'] .= '<li><a href="#" class="btn btn-sm btn-passar-carga" data-id="'.$id_missao_motorista.'" data-toggle="tooltip" data-placement="top" title="Passar Veículo."><i class="fas fa-car text-success"></i></a><br>
                        <i class="text-danger" style="font-size:9px">A Passagem de veículo só será realizada quando o outro motorista aceitar,se for rejeitada, a carga permanece contigo</i></li>';
                      }
                    }else{
                        $row_pc = mysqli_fetch_assoc($sql_pc);
                        $transferida = empty($row_pc['updated']) ? 'Aguardando...' : date('d/m/Y',strtotime($row_pc['updated'])); 
                        $dados['visual_2'] .= '<li>
                                               <ul>
                                                 <li>Passada para: '.$row_pc['sigla'].' - '.$row_pc['nome'].'</li>
                                                 <li>Data: '.date('d/m/Y',strtotime($row_pc['created'])).'</li>
                                                 <li>Transferida: '.$transferida.'</li>
                                                </ul>
                                              </li>';
                    }                    
                                

                $sql_problema = mysqli_query($conn,"SELECT anexo_doc,observacao,created 
                                                           FROM sinistros
                                                    WHERE id_km_veiculo = '".$row['id_km_veiculo']."'");
                if(mysqli_num_rows($sql_problema) <= 0){
                    $dados['visual_2'] .= '<li><strong>ACIDENTE DE TRÂNSITO:</strong></li>
                                         <li class="text-danger">NENHUMA OCORRÊNCIA</li><br>';
                }else{
                    $row_problema = mysqli_fetch_assoc($sql_problema);

                    $documentos = explode(',',$row_problema['anexo_doc']);

                    $dados['visual_2'] .= '<li><strong>DESCRIÇÃO SINISTRO:</strong></li>
                    <li class="text-info">'.date('d/m/Y H:i',strtotime($row_problema['created'])).'</li>';
                    foreach ($documentos as $documento) {
                        $name_file = explode('-',$documento);
                        /* $source = $documento;
                        $pattern = '/[\-]/';
                        $name_file = preg_split($pattern,$source); */                        
                        $dados['visual_2'] .= '<li><a href="#" class="link-show-anexos" data-arquivo="'.$documento.'" data-id_km="'.$row['id_km_veiculo'].'">ANEXOS '.strtoupper($name_file[0]).'</a></li>';
                   }
                    $dados['visual_2'] .= '<li class="text-danger">'.$row_problema['observacao'].'</li>';                    
                }
                
                $sql2 = mysqli_query($conn,"SELECT * FROM avaria_veiculos
                                            WHERE id_km_veiculo = '".$row['id_km_veiculo']."'");
                    if(mysqli_num_rows($sql2) > 0){
                        $row2 = mysqli_fetch_assoc($sql2);
                        $dados['detalhes_problema'] = $row2['descricao'];
                    }else{
                        $dados['detalhes_problema'] = 'NENHUMA AVARIA OU PROBLEMA RELATADO';
                    }  
                    
                    $sql2 = mysqli_query($conn,"SELECT rav.descricao,e.nome,pg.sigla FROM relato_avaria_vistoriadores rav
                                                       INNER JOIN efetivos e ON e.id = rav.id_efetivo
                                                       INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                                                WHERE rav.id_km = '".$row['id_km_veiculo']."'");
                    if(mysqli_num_rows($sql2) > 0){
                        $row2 = mysqli_fetch_assoc($sql2);
                        $dados['avaria_vistoriador'] = $row2['descricao'];
                        $dados['vistoriador'] = '<strong>Vistoriador:</strong> <span class="text-danger">'.$row2['sigla'].' '.$row2['nome'].'</span>';
                    }else{
                        $dados['avaria_vistoriador'] = '';
                    }

    }

    //### formulario de cadastramento da avaria relatada pelo motorista ########
    if(isset($_POST['form-cad-problema-veiculo'])){

        $id_km_veiculo = $_POST['id_km_veiculo'];
        $descricao = $_POST['descricao'];

        mysqli_query($conn,"INSERT INTO relato_avaria_vistoriadores (id_km,id_efetivo,descricao) 
                            VALUES ('$id_km_veiculo','$id_usuario_sistema','$descricao')");

            $sql0 = mysqli_query($conn,"SELECT mm.id FROM checklist_motoristas cm
                                               INNER JOIN missao_motoristas mm ON mm.id = cm.id_missao_motorista
                                               INNER JOIN km_veiculos km ON km.id = id_km_veiculo
                                        WHERE km.id = '$id_km_veiculo'");
            $row0 = mysqli_fetch_assoc($sql0);
            $dados = $row0['id']; 
    }

    //##### chama dados para devolução dos veículos ##################################
    //Dados para preenchimento do modal de devolução do veículo
    if(isset($_GET['dados-preenchimento-dev-individual'])){

        $id_km_veiculo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT km.id,km.km_chegada,km.km_saida,e.nome efetivo,v.id id_veiculo,pg.sigla,
                                        v.placa,v.modelo,d.nome deslocamento,km.id_deslocamento,e.id id_efetivo
                                    FROM km_veiculos km
                                        INNER JOIN veiculos v On v.id = km.id_veiculo
                                        INNER JOIN deslocamento_veiculos d ON d.id = km.id_deslocamento
                                        INNER JOIN missao_motoristas m ON km.id = m.id_km_veiculo
                                        INNER JOIN efetivos e ON e.id = m.id_efetivo
                                        INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                                WHERE km.id = '$id_km_veiculo'");
        $row = mysqli_fetch_assoc($sql);

        $sql0 = mysqli_query($conn,"SELECT g.numeracao FROM giroflex_pagamentos gp
                                          INNER JOIN giroflexs g ON g.id = gp.id_giroflex
                                    WHERE gp.id_km_veiculo = '$id_km_veiculo'");
            if(mysqli_num_rows($sql0) <= 0){
                $giroflex = 'SEM GIROFLEX';
            }else{
                $row0 = mysqli_fetch_assoc($sql0);
                $giroflex = $row0['numeracao'];
            }
       

                switch ($row['id_deslocamento']) {
                    case 1:
                        $detalheDeslocamento = '';
                        break;
                    case 2:
                        $sql1 = mysqli_query($conn,"SELECT os.numero_ordem,c.nome cidade FROM lista_motorista_veiculo_os lmvo
                                                        INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                        INNER JOIN cidades c ON c.id = os.id_cidade
                                                    WHERE lmvo.id_efetivo = '".$row['id_efetivo']."'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-6">
                                                    <label>Detalhe:</label>
                                                    <p><strong>DT-'.$row1['numero_ordem'].'/'.date('Y').'</strong></p>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label>Cidade:</label>
                                                    <p><strong>'.$row1['cidade'].'</strong></p>
                                                </div>';
                        break;
                    case 3:
                        $detalheDeslocamento = '';
                        break;
                    case 4:
                        $sql1 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '$id_km_veiculo'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-12">
                                                    <label>Detalhe:</label>
                                                    <p><strong>'.$row1['observacao'].'</strong></p>
                                                </div>';
                         break;
                    case 5:
                        $sql1 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                           INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                    WHERE ev.id_km_veiculo = '$id_km_veiculo'");
                        $row1 = mysqli_fetch_assoc($sql1);
                        $detalheDeslocamento = '<div class="form-group col-md-6">
                                                    <label>Detalhe:</label>
                                                    <p><strong>'.$row1['nome'].'</strong></p>
                                                </div>
                                                <div class="form-group col-md-6">                                                        
                                                </div>';
                        break;
                        case 6:
                            $sql1 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '$id_km_veiculo'");
                            $row1 = mysqli_fetch_assoc($sql1);
                            $detalheDeslocamento = '<div class="form-group col-md-12">
                                                    <label>Detalhe:</label>
                                                    <p><strong>'.$row1['observacao'].'</strong></p>
                                                   </div>';
                            break;
                    }

                    $sql0 = mysqli_query($conn,"SELECT telefone FROM efetivo_detalhes
                                                WHERE id_efetivo = '".$row['id_efetivo']."'");
                    if(mysqli_num_rows($sql0) <= 0){
                        $telefone = 'Não Informado';
                    }else{
                        $row0 = mysqli_fetch_assoc($sql0);
                        $telefone = $row0['telefone'];
                    }

        $dados['lista'] = '<div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Placa:</label>
                                <h5><strong>'.$row['placa'].'</strong></h5>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Modelo:</label>
                                <h5><strong>'.$row['modelo'].'</strong></h5>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Deslocamento:</label>
                                <p><strong>'.$row['deslocamento'].'</strong></p>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Motorista:</label>
                                <p><strong>'.$row['sigla'].' - '.$row['efetivo'].'<br>CONTATO: '.$telefone.'</strong></p>
                            </div>
                                '.$detalheDeslocamento.'
                            <div class="form-group col-md-4">
                                <label>km Saída:</label>
                                <p><strong>'.$row['km_saida'].'</strong></p>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Giroflex:</label>
                                <p><strong>'.$giroflex.'</strong></p>
                            </div>

                            <div class="form-group col-md-4">
                                <label>km Chegada:</label>
                                <input type="text" class="form-control" name="km_chegada" required>
                                <input type="hidden" name="id_km_veiculo" value="'.$row['id'].'">
                            </div>

                        </div>';
    }

    //Formulário devolução do veículo
    if(isset($_POST['form-devolucao-individual-veiculo'])){
        
        $id_km_veiculo = $_POST['id_km_veiculo'];
        $km_chegada = $_POST['km_chegada'];
            
        mysqli_query($conn,"UPDATE km_veiculos SET
                                   km_chegada = '$km_chegada'
                            WHERE id = '$id_km_veiculo'");        
    }

    echo json_encode($dados);

    ?>