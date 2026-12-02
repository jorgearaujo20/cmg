<?php
    session_start();
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php';
    include_once '../../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];//date('Y');


    if(isset($_GET['lista'])){

        $query = empty($_GET['pesquisa']) ? 'ORDER BY v.id DESC' : 'WHERE v.placa LIKE "%'.$_GET['pesquisa'].'%" OR v.modelo LIKE "%'.$_GET['pesquisa'].'%" OR c.nome LIKE "%'.$_GET['pesquisa'].'%"';


        $sql = mysqli_query($conn,"SELECT v.id,v.placa,v.modelo,c.nome categoria,p.nome patrimonio,
                                          l.nome tipo_patrimonio,v.id_status
                                   FROM veiculos v
                                          INNER JOIN categorias c ON c.id = v.id_categoria
                                          INNER JOIN pertences p ON p.id = v.id_pertence
                                          INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                   $query");

        $dados['lista'] = '';

        while($row = mysqli_fetch_assoc($sql)){

            if($row['id_status'] == 1){
                $situacao = 'Ativo';
                $cor = 'success';
            }else{
                $situacao = 'Inativo';
                $cor = 'danger';
            }

            $km_revisao = 0;
            
            $sql0 = mysqli_query($conn,"SELECT km_saida FROM km_veiculos
                                        WHERE id_veiculo = '".$row['id']."'
                                        ORDER BY id ASC LIMIT 1");
                if(mysqli_num_rows($sql0) <= 0){
                    $km_inicial = 0;
                }else{
                    $row0 = mysqli_fetch_assoc($sql0);
                    $km_inicial = $row0['km_saida'];
                }
            
            $sql1 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos
                                        WHERE id_veiculo = '".$row['id']."'
                                        AND km_chegada IS NOT NULL
                                        ORDER BY id DESC LIMIT 1");
                if(mysqli_num_rows($sql1) <= 0){
                    $km_final = 0;
                }else{
                    $row1 = mysqli_fetch_assoc($sql1);
                    $km_final = $row1['km_chegada'];
                }

                $sql1 = mysqli_query($conn,"SELECT km_inicial,km_revisao FROM km_revisoes
                                            WHERE id_veiculo = '".$row['id']."'");
                    if(mysqli_num_rows($sql1) > 0){
                        $row1 = mysqli_fetch_assoc($sql1);

                        $km_inicial = $row1['km_inicial'];
                        $km_revisao = $row1['km_revisao'];
                    }

                $km_rodado = abs($km_final - $km_inicial);

                $total_revisao = $km_revisao - $km_rodado;

                if($km_revisao <= $km_rodado){
                    $cor_revisao = 'danger';
                }elseif($km_revisao - $km_rodado <= 2000){
                    $cor_revisao = 'warning';
                }else{
                    $cor_revisao = 'success';
                }

                $sql_sit = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos
                                               WHERE id_veiculo = '".$row['id']."'
                                               ORDER BY id DESC LIMIT 1");
                if(mysqli_num_rows($sql_sit) > 0){
                    $row_sit = mysqli_fetch_assoc($sql_sit);

                    if(empty($row_sit['km_chegada'])){
                        $cor = 'danger';
                        $situacao = 'Indisponível';
                    }else{
                        if($row['id_status'] == 1){
                            $situacao = 'Disponível';
                            $cor = 'success';
                        }else{
                            $situacao = 'Devolvido';
                            $cor = 'warning';
                        }
                    }
                }

            $dados['lista'] .= '<tr>
                                   <td class="text-'.$cor_revisao.'">'.$row['placa'].' - '.$row['modelo'].'</td>
                                   <td class="text-'.$cor.'">'.$situacao.'</td>
                                   <td>'.$row['categoria'].'</td>
                                   <td>'.$row['patrimonio'].'-'.$row['tipo_patrimonio'].'</td>
                                   <td>'.$km_inicial.'</td>
                                   <td>'.$km_final.'</td>
                                   <td>'.$km_rodado.'</td>
                                   <td class="text-'.$cor_revisao.'">'.$km_revisao.'</td>
                                   <td class="text-center">
                                      <a href="#" class="btn btn-visual btn-info" data-id="'.$row['id'].'">VISUALIZAR</a>
                                   </td>
                                </tr>';

           $dados['btn'] = '<a href="#" class="btn btn-editar btn-info" data-id="'.$row['id'].'"><i class="fas fas fa-pencil-alt text-warning"></i></a><a href="#" class="btn btn-excluir btn-info" data-id="'.$row['id'].'"><i class="fas fa-trash text-danger"></i></a><button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>';
        }
    }

    //Preenchimento do select
    if(isset($_GET['select'])){
        $dados = ['categoria'=>selectsId($conn,'categorias',1),
                  'patrimonio'=>selectsId($conn,'pertences',1),
                  'locadora'=>selectsId($conn,'locadoras',1)
                 ];
    }

    //Formulário de cadastramento de veiculo
    if(isset($_POST['form-adicionar-veiculo'])){

        $placa = strtoupper($_POST['placa']);
        $formato_a = ' - ';
        $formato_b = '-';
        $conteudo_ct = strtr($placa, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $placa = $conteudo_br;
        $modelo_marca = strtoupper($_POST['modelo_marca']);
        $categoria = $_POST['categoria'];
        $patrimonio = $_POST['patrimonio'];
        $abastecimento = $_POST['abastecimento'];
        $renavam = $_POST['renavam'];
        $cor = strtoupper($_POST['cor']);
        $ano = $_POST['ano'];
        $km_revisao = $_POST['km_revisao'];
        $km_inicial = $_POST['km_inicial'];
        $locadora = empty($_POST['locadora']) ? 0 : $_POST['locadora'];
        $tipo_patrimonio = empty($_POST['tipo_patrimonio']) ? 1 : $_POST['tipo_patrimonio'];

        mysqli_query($conn,"INSERT INTO veiculos (placa,modelo,cor,id_pertence,id_tipo_patrimonio,locadora,id_categoria,abastecimento,ano,renavam,numero_cartao) VALUES ('$placa','$modelo_marca','$cor','$patrimonio','$tipo_patrimonio','$locadora','$categoria','$abastecimento','$ano','$renavam','$cartao')");

        $id_veiculo = mysqli_insert_id($conn);

        mysqli_query($conn,"INSERT INTO km_revisoes (id_veiculo,km_inicial,km_revisao) 
                                   VALUES ('$id_veiculo','$km_inicial','$km_revisao')");
    }

//Visualização de detalhes do veículo #################################################################
    if(isset($_GET['visualizar-detalhes-veiculo'])){

        $id_veiculo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT v.*,c.nome categoria,p.nome patrimonio,
                                          l.nome tipo_patrimonio,kmr.km_inicial,kmr.km_revisao
                                   FROM veiculos v
                                          INNER JOIN categorias c ON c.id = v.id_categoria
                                          INNER JOIN pertences p ON p.id = v.id_pertence
                                          INNER JOIN tipo_locados l ON l.id = v.id_tipo_patrimonio
                                          LEFT JOIN km_revisoes kmr ON kmr.id_veiculo = v.id
                                   WHERE v.id = '$id_veiculo'");

        $row = mysqli_fetch_assoc($sql);

        if($row['id_status'] == 1){
            $title = 'Clique para INATIVAR';
            $status = '<span class="text-success">ATIVO</span>';
        }else{
            $title = 'Clique para ATIVAR';
            $status = '<span class="text-danger">INATIVO</span>';
        }

                $sql3 = mysqli_query($conn,"SELECT * FROM locadoras
                                            WHERE id = '".$row['locadora']."'");
                if(mysqli_num_rows($sql3) <= 0){
                    $locadora = '';
                }else{
                    $row3 = mysqli_fetch_assoc($sql3);
                    $locadora = '<li><strong>Locadora:</strong> '.$row3['nome'].' '.$row3['numero_contrato'].'</li>';
                }

                $sql4 = mysqli_query($conn,"SELECT * FROM sinistros
                                            WHERE id_veiculo = '$id_veiculo'");
                    if(mysqli_num_rows($sql4) <= 0){
                        $sinistro = '<span class="text-warning">Não Possui</span>';
                    }else{
                        $sinistro = '<a href="#" class="btn-modal-detalhe-sinistro text-info" data-id="'.$id_veiculo.'">Detalhe</a>';
                    }     
                    
                    $km_final = 0; 
                    $km_inicial = 0;           
        
                        $cor = $row['id_status'] == 1 ? 'success' : 'danger';
        
                        $sql0 = mysqli_query($conn,"SELECT km_saida,created FROM km_veiculos
                                                    WHERE id_veiculo = '".$row['id']."'
                                                    ORDER BY id ASC LIMIT 1");
                            if(mysqli_num_rows($sql0) > 0){
                                $row0 = mysqli_fetch_assoc($sql0);

                                $km_inicial = $row0['km_saida']; 
                                $data_in = date('d/m/Y H:i',strtotime($row0['created']));
                            }else{
                                $km_inicial = 0; 
                                $data_in = '';
                            }                
        
                        $sql1 = mysqli_query($conn,"SELECT km_chegada,updated FROM km_veiculos
                                                    WHERE id_veiculo = '".$row['id']."'
                                                    AND km_chegada IS NOT NULL
                                                    ORDER BY id DESC LIMIT 1");
                            if(mysqli_num_rows($sql1) > 0){
                                $row1 = mysqli_fetch_assoc($sql1);

                                $km_final = $row1['km_chegada'];
                                $data_out = date('d/m/Y H:i',strtotime($row1['updated']));
                            }else{
                                $km_final = 0;
                                $data_out = '';
                            }         
                            
                            $km_total = $km_final - $km_inicial;     

        $dados['lista'] = '<li><strong>Placa:</strong> '.$row['placa'].'</li>
                           <li><strong>Marca/Modelo:</strong> '.$row['modelo'].'</li>
                           <li><strong>Status:</strong> '.$status.'</li>
                           <li><strong>Sinistro:</strong> '.$sinistro.'</li>
                           <li><strong>Categoria:</strong> '.$row['categoria'].'</li>
                           <li><strong>Patrimônio:</strong> '.$row['patrimonio'].'</li>
                           <li><strong>Tipo Patrimônio:</strong> '.$row['tipo_patrimonio'].'</li>
                           <li><strong>Abastecimento:</strong> '.$row['abastecimento'].'</li>
                           '.$locadora.'
                           <li><strong>Cor:</strong> '.$row['cor'].'</li>
                           <li><strong>Renavam:</strong> '.$row['renavam'].'</li>
                           <li><strong>Ano:</strong> '.$row['ano'].'</li>
                           <li><strong>Km Incial:</strong> '.$km_inicial.' - '.$data_in.'</li>
                           <li><strong>Km Final:</strong> '.$km_final.' - '.$data_out.'</li>
                           <li><strong>Km Rodados:</strong> '.$km_total.'</li>
                           <li><strong>Km Revisão:</strong> '.$row['km_revisao'].'</li>';
                            

        $dados['btn'] = '<a href="#" class="text-warning btn-editar-veiculo btn" data-id="'.$id_veiculo.'"><i class="fas fas fa-pencil-alt"></i></a><a href="#" class="text-danger btn-delete-veiculo btn" data-id="'.$id_veiculo.'"><i class="fas fas fa-trash"></i></a><a href="#" class="text-info btn-impressao-veiculo btn" data-id="'.$id_veiculo.'"><i class="fas fas fa-print"></i></a>';

        $sql = mysqli_query($conn,"SELECT id id_km,km_saida,km_chegada,created,
                                          updated,id_deslocamento
                                   FROM km_veiculos 
                                   WHERE id_veiculo = '$id_veiculo' 
                                   ORDER BY id DESC");

        $dados['lista_deslocamento'] = '';

        if(mysqli_num_rows($sql) <= 0){
            $dados['lista_deslocamento'] .= '<div class="alert alert-warning text-center">Sem informações</div>';
        }else{
            $dados['lista_deslocamento'] .= '<a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button"
                                                aria-expanded="false" aria-controls="collapseExample">
                                                    Detalhe Deslocamento
                                            </a>';

            while($row = mysqli_fetch_assoc($sql)){

                $color = empty($row['km_chegada']) ? 'warning' : 'success';

                switch ($row['id_deslocamento']) {
                    case 1:
                        $sql0 = mysqli_query($conn,"SELECT d.nome diretoria FROM missao_motoristas mm
                                                       INNER JOIN efetivos e ON e.id = mm.id_efetivo 
                                                       INNER JOIN diretorias d ON d.id = e.id_diretoria
                                                       INNER JOIN km_veiculos km ON km.id = mm.id_km_veiculo
                                                WHERE km.id = '".$row['id_km']."'");
                        $row0 = mysqli_fetch_assoc($sql0);
                        $missao = $row0['diretoria'];
                        $deslocamento = 'SERVIÇO ORDINÁRIO';
                        break;
                    case 2:
                        $sql0 = mysqli_query($conn,"SELECT os.id,os.numero_ordem,os.created,c.nome cidade FROM missao_motoristas mm
                                                           INNER JOIN lista_motorista_veiculo_os lmvo ON lmvo.id_efetivo = mm.id_efetivo
                                                           INNER JOIN ordem_servicos os ON os.id = lmvo.id_os
                                                           INNER JOIN cidades c ON c.id = os.id_cidade
                                                    WHERE mm.id_km_veiculo = '".$row['id_km']."' AND 
                                                    lmvo.id_veiculo = '$id_veiculo' AND lmvo.data = '".date('Y-m-d',strtotime($row['created']))."'");
                        if(mysqli_num_rows($sql0) <= 0){
                            $deslocamento = 'ORDEM SERVIÇO';
                            $missao = 'ORDEM SERVIÇO';
                        }else{
                            $row0 = mysqli_fetch_assoc($sql0);
                            $deslocamento = 'ORDEM SERVIÇO DT/'.$row0['numero_ordem'].'/'.date('Y',strtotime($row0['created']));
                            $missao = strtoupper($row0['cidade']);
                            $id_os = $row0['id'];
                        }                    
                        break;
                    case 3:
                        $deslocamento = 'OFICINA';
                        $missao = 'MANUNTENÇÃO';                                                
                        break;
                    case 4:
                        $sql0 = mysqli_query($conn,"SELECT observacao FROM observacao_veiculos
                                                    WHERE id_km_veiculo = '".$row['id_km']."'");
                        $row0 = mysqli_fetch_assoc($sql0);
                        $deslocamento = 'OUTROS';
                        $missao = $row0['observacao'];
                        break;                
                    case 5:
                        $sql0 = mysqli_query($conn,"SELECT le.nome FROM emprestimo_veiculos ev
                                                           INNER JOIN local_emprestimos le ON le.id = ev.id_local_emprestimo
                                                    WHERE id_km_veiculo = '".$row['id_km']."'");
                        if(mysqli_num_rows($sql0) <= 0){
                            $deslocamento = 'EMPRESTIMO';
                            $missao = 'PASSAGEM CARGA';
                        }else{
                            $row0 = mysqli_fetch_assoc($sql0);
                            $deslocamento = 'EMPRESTIMO';
                            $missao = $row0['nome'];
                        }                    
                        break;
                    case 6:
                        $deslocamento = 'LOCADORA';
                        $missao = 'MANUNTENÇÃO';
                        break;
                }

                $km_chegada = empty($row['km_chegada']) ? 'Não Entregue' : ''.$row['km_chegada'].'';
                $data_chegada = empty($row['km_chegada']) ? 'Não Entregue' : '<td>'.date('d/m/Y H:i',strtotime($row['updated'])).'</td>';
                
                $btn_cad_sinistro = empty($row['km_chegada']) ? '' : '<a href="#" class="text-danger btn-cad-sinistro btn" data-id="'.$id_veiculo.'" data-id_km="'.$row['id_km'].'"><i class="fas fa-car-crash"></i></a>';

                $sql_motorista = mysqli_query($conn,"SELECT e.nome efetivo FROM missao_motoristas mm
                                                            INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                                     WHERE mm.id_km_veiculo = '".$row['id_km']."'");
                $row_motorista = mysqli_fetch_assoc($sql_motorista);

                $dados['lista_deslocamento'] .= '<div class="collapse" id="collapseExample" style="font-size:10px">
                                                <p class="text-'.$color.' text-left" style="margin:0">'.$deslocamento.'</p>
                                                    <ul class="list-unstyled">
                                                       <li><strong>Missão:</strong> '.$missao.'</li>
                                                        <li><strong>Motorista:</strong> '.$row_motorista['efetivo'].'</li>
                                                        <li><strong>Data Saída:</strong> '.date('d/m/Y H:i',strtotime($row['created'])).'</li>
                                                        <li><strong>Km Saída:</strong> '.$row['km_saida'].'</li>
                                                        <li><strong>Data Chegada:</strong> '.$data_chegada.'</li>
                                                        <li><strong>Km Chegada:</strong> '.$km_chegada.'</li>
                                                    </ul>                                                    
                                                </div>';

            }
        }
    }


//###############################################################################################################################
    if(isset($_GET['editar-veiculo'])){

        $id_veiculo = $_GET['id'];

        $sql = mysqli_query($conn,"SELECT * FROM veiculos
                                   WHERE id = '$id_veiculo'");
        $row = mysqli_fetch_assoc($sql);

        $sql0 = mysqli_query($conn,"SELECT km_inicial,km_revisao FROM km_revisoes 
                                   WHERE id_veiculo = '$id_veiculo'");
         if(mysqli_num_rows($sql0) <= 0){
            $km_revisao = 0;

            $sql1 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos 
                                        WHERE id_veiculo = '$id_veiculo'
                                        AND km_chegada IS NOT NULL
                                        ORDER BY id ASC LIMIT 1");
            if(mysqli_num_rows($sql1) <= 0){
                $km_inicial = 0;
                $km_final = 0;
            }else{
                $row1 = mysqli_fetch_assoc($sql1);
                $km_inicial = $row1['km_chegada'];

                $sql2 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos 
                                        WHERE id_veiculo = '$id_veiculo'
                                        AND km_chegada IS NOT NULL
                                        ORDER BY id DESC LIMIT 1");
                $row2 = mysqli_fetch_assoc($sql2);
                $km_final = $row2['km_chegada'];                
            }
         }else{
            $row0 = mysqli_fetch_assoc($sql0);
            $km_inicial = $row0['km_inicial'];
            $km_revisao = $row0['km_revisao'];

            $sql3 = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos 
                                        WHERE id_veiculo = '$id_veiculo'
                                        AND km_chegada IS NOT NULL
                                        ORDER BY id DESC LIMIT 1");
            if(mysqli_num_rows($sql3) <= 0){
                $km_final = 0;
            }else{
                $row3 = mysqli_fetch_assoc($sql3);
                $km_final = $row3['km_chegada'];
            }            
         }

         $km_total = abs($km_final - $km_inicial);

         $dados = ['id'=>$row['id'],'placa'=>$row['placa'],'modelo'=>$row['modelo'],'id_categoria'=>$row['id_categoria'],'id_pertence'=>$row['id_pertence'],'abastecimento'=>$row['abastecimento'],'id_tipo_patrimonio'=>$row['id_tipo_patrimonio'],'locadora'=>$row['locadora'],'renavam'=>$row['renavam'],'cor'=>$row['cor'],'ano'=>$row['ano'],'km_inicial'=>$km_inicial,'km_chegada'=>$km_final,'km_revisao'=>$km_revisao,'km_total'=>$km_total];
    }

    //Formulário de editar de veiculo
    if(isset($_POST['form-editar-veiculo'])){

        $id_veiculo = $_POST['id'];
        $placa = strtoupper($_POST['placa']);
        $formato_a = ' - ';
        $formato_b = '-';
        $conteudo_ct = strtr($placa, $formato_a, $formato_b);
        $conteudo_br = str_ireplace("-", "", $conteudo_ct);
        $placa = $conteudo_br;
        $modelo_marca = strtoupper($_POST['modelo_marca']);
        $categoria = $_POST['categoria'];
        $abastecimento = $_POST['abastecimento'];
        $patrimonio = $_POST['patrimonio'];
        $tipo_patrimonio = $_POST['tipo_patrimonio'];
        $renavam = $_POST['renavam'];
        $cor = strtoupper($_POST['cor']);
        $ano = $_POST['ano'];
        $km_revisao = $_POST['km_revisao'];
        $km_final = $_POST['km_final'];
        $km_inicial = $_POST['km_inicial'];
        $locadora = $_POST['locadora'];

        mysqli_query($conn,"UPDATE veiculos SET 
                                   placa = '$placa',
                                   modelo = '$modelo_marca',
                                   cor = '$cor',
                                   id_pertence = '$patrimonio',
                                   id_categoria = '$categoria',
                                   id_tipo_patrimonio = '$tipo_patrimonio',
                                   abastecimento = '$abastecimento',
                                   locadora = '$locadora',
                                   ano = '$ano',
                                   renavam = '$renavam'
                            WHERE id = '$id_veiculo'");

        $sql = mysqli_query($conn,"SELECT id FROM km_revisoes
                                   WHERE id_veiculo = '$id_veiculo'");
          if(mysqli_num_rows($sql) <= 0){
            mysqli_query($conn,"INSERT INTO km_revisoes (id_veiculo,km_inicial,km_revisao) 
                                       VALUES ('$id_veiculo','$km_inicial','$km_revisao')");
          }else{
            mysqli_query($conn,"UPDATE km_revisoes SET 
                                        km_inicial = '$km_inicial',
                                        km_revisao = '$km_revisao'
                                WHERE id_veiculo = '$id_veiculo'");
          }

          $sql = mysqli_query($conn,"SELECT km_chegada FROM km_veiculos
                                     WHERE id_veiculo = '$id_veiculo'
                                     AND km_chegada IS NOT NULL
                                     ORDER BY id DESC LIMIT 1");
          if(mysqli_num_rows($sql) > 0){
            mysqli_query($conn,"UPDATE km_veiculos SET 
                                        km_chegada = '$km_final'
                                WHERE id_veiculo = '$id_veiculo'
                                AND km_chegada IS NOT NULL
                                ORDER BY id DESC LIMIT 1");
          }
                
        $dados = $id_veiculo;
    }

    //Excluir veiculo
    if(isset($_GET['excluir-veiculo'])){

        $id_veiculo = $_GET['id'];
        $dados = true;

        $sql = mysqli_query($conn,"SELECT id FROM km_veiculos
                                   WHERE id_veiculo = '$id_veiculo'");
            if(mysqli_num_rows($sql) <= 0){

                mysqli_query($conn,"DELETE FROM veiculos WHERE id = '$id_veiculo'");
             }else{

               $dados = false;
            }
    }

//Detalhes do sinistro do veículo
if(isset($_GET['detalhe-sinistro-veiculo'])){

    $id_veiculo = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT * FROM sinistros
                               WHERE id_veiculo = '$id_veiculo'");
    $row = mysqli_fetch_assoc($sql);
    $sinistro = $row['sinistro'].' - '.date('d/m/Y',strtotime($row['created']));
    $dados = ['sinistro'=>$sinistro];

}

    echo json_encode($dados);
?>