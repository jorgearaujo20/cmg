<?php
    session_start(); 
    include_once '../../../config/config.php';
    include_once '../../../config/connect.php'; 

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    //#############################################################
    //##################### REQUISÕES GET #########################
    //#############################################################
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        //####################################################
        if(isset($_GET['lista-plano-ferias'])){

            $sql = mysqli_query($conn,"SELECT pf.*,e.id_diretoria FROM plano_ferias pf
                                              INNER JOIN efetivos e
                                                    ON e.id = pf.id_efetivo
                                       WHERE e.id = '$id_usuario_sistema'
                                       AND e.id_diretoria = 4 ORDER BY pf.id DESC");
                    $dados['lista'] = '';
              if(mysqli_num_rows($sql) == 0){
                    $dados['lista'] .= '<li class="text-center text-danger">Sem Planejamento</li>';
                    $dados['ano'] = false;
              }else{
                 while($row = mysqli_fetch_assoc($sql)){   
                    $color = $row['aprovacao'] == 0 ? 'bg-warning' : 'bg-success';                 
                    $dados['lista'] .= '<a href="#" class="list-group-item text-center '.$color.' list-group-item-action  btn-detalhes-plano-ferias m-1" data-id="'.$row['id'].'">Planos de Férias '.$row['ano'].'/'.($row['ano'] + 1).'</a>';
                    $dados['ano'] = $row['ano'];
                 }
              }
        }

        //######################################################
        if(isset($_GET['detalhes-plano-ferias'])){

            $id_plano_ferias = $_GET['id'];

            $sql = mysqli_query($conn,"SELECT * FROM plano_ferias WHERE id = '$id_plano_ferias'");
            $row = mysqli_fetch_assoc($sql);
            $dados = $row;

           /* $periodo = $row['periodo']; 
            $dias = $row['dias']; 

            function dataPeriodo($periodo, $dias) {
                    // Converte entrada para array limpo
                    if (is_string($periodo)) {
                        $periodo = str_replace(['[', ']'], '', $periodo);
                        $itens = explode(',', $periodo);
                        
                        $datas = [];
                        foreach ($itens as $item) {
                            $item = trim($item);
                            if (!empty($item)) {
                                $datas[] = $item;
                            }
                        }
                    } else {
                        $datas = $periodo;
                    }
                    
                    $novasDatas = [];
                    $diasAdicionar = $dias;
                    //$diasAdicionar = ($dias == 10) ? 10 : 15;
                    
                    foreach ($datas as $dataItem) {
                        $dataObj = date_create($dataItem);
                        
                        if ($dataObj === false) {
                            continue;
                        }
                        
                        // Data original
                        $original = date_format($dataObj, 'd/m/Y');
                        $originalIso = date_format($dataObj, 'Y-m-d');
                        
                        // Adiciona dias
                        date_modify($dataObj, "+{$diasAdicionar} days");
                        $modificada = date_format($dataObj, 'd/m/Y');
                        $modificadaIso = date_format($dataObj, 'Y-m-d');
                        
                        $novasDatas[] = [
                            'original' => $original,
                            'modificada' => $modificada,
                            'original_iso' => $originalIso,
                            'modificada_iso' => $modificadaIso
                        ];
                    }
                    
                    return $novasDatas;
                } 

            function processarPeriodosCompletos($dados) {
                        $periodo = $dados['periodo'];
                        $dias = (int)$dados['dias'];
                        
                        // Define tamanho do grupo baseado nos dias
                        $tamanhoGrupo = 1; // padrão para 30 dias
                        if ($dias == 10) $tamanhoGrupo = 1;
                        if ($dias == 15) $tamanhoGrupo = 1;
                        
                        $resultado = [];
                        $numeroOpcao = 1;
                        
                        // Divide e processa os grupos
                        for ($i = 0; $i < count($periodo); $i += $tamanhoGrupo) {
                            $grupo = array_slice($periodo, $i, $tamanhoGrupo);
                            
                            if (empty($grupo)) continue;
                            
                            $opcao = [
                                'opcao' => $numeroOpcao,
                                'dias' => $dias,
                                'datas_originais' => $grupo,
                                'datas_processadas' => []
                            ];
                            
                            // Processa cada data do grupo
                            foreach ($grupo as $data) {
                                $dataObj = date_create($data);
                                if ($dataObj !== false) {
                                    $original = date_format($dataObj, 'd/m/Y');
                                    date_modify($dataObj, "+{$dias} days");
                                    $modificada = date_format($dataObj, 'd/m/Y');
                                    
                                    $opcao['datas_processadas'][] = [
                                            'original' => $original,
                                            'modificada' => $modificada,
                                            'original_iso' => $data,
                                            'modificada_iso' => date_format($dataObj, 'Y-m-d')
                                        ];
                                }
                            }
                            
                            $resultado[] = $opcao;
                            $numeroOpcao++;
                        }
                        
                        return $resultado;
            }

            $row = $row;
            $row['periodo'] = explode(',', str_replace(['[', ']'], '', $periodo));
            $resultado = processarPeriodosCompletos($row);
            $dados['detalhes'] = '<li><strong><span class="text-danger">DATA PRAÇA:</span></strong> '.date('d/m/Y',strtotime($row['efetivado'])).'</li>
            <li><strong><span class="text-danger">QUANTIDADE DIAS:</span></strong> '.$row['dias'].'</li>';
            foreach ($resultado as $opcao) {
                   $dados['detalhes'] .= "<strong><span class='text-danger'>{$opcao['opcao']}º Opção:</span></strong><br>";
                foreach ($opcao['datas_processadas'] as $data) {
                        $dados['detalhes'] .= " De: {$data['original']} Até {$data['modificada']}<br>";
                    }
            }*/

        }

    }

    //#############################################################
    //##################### REQUISÕES POST #########################
    //#############################################################
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        //#########################################################
        if(isset($_POST['form-cad-plano-ferias'])){

            $efetivacao = $_POST['efetivacao'];
            $ano = $_POST['ano'];
            $setor = $_POST['setor'];
            $qtn_dias = $_POST['qtn_dias'];
            $dados = true;

            if(!empty(array_filter($_POST['data10_1']))){

                for ($i=0; $i < count($_POST['data10_1']); $i++) { 
                
                    $periodo_string = "[".implode(",",[
                                            $_POST['data10_1'][$i]
                                        ])."]";
        
                    $values[] = mysqli_real_escape_string($conn, $periodo_string);
                }

                $periodo = implode(',',$values);

            }elseif(!empty(array_filter($_POST['data15_1']))){

                for ($i=0; $i < count($_POST['data15_1']); $i++) { 
                
                    $periodo_string = "[".implode(",",[
                                            $_POST['data15_1'][$i]
                                   ])."]";
        
                    $values[] = mysqli_real_escape_string($conn, $periodo_string);
                }

                $periodo = implode(',',$values);
            }else{

                $datas = array_filter($_POST['data30']); // remove datas vazias

                $duplicadas = array_diff_assoc($datas, array_unique($datas));                

                if (!empty($duplicadas) && $setor <= 4) {
                    $dados = false;
                    exit;
                }

                for ($i=0; $i < count($_POST['data30']); $i++) { 
                
                    $periodo_string = "[".implode(",",[
                                            $_POST['data30'][$i]
                                   ])."]";
        
                    $values[] = mysqli_real_escape_string($conn, $periodo_string);
                }

                $periodo = implode(',',$values);
            }     
               
            mysqli_query($conn,"INSERT INTO plano_ferias (id_efetivo,ano,efetivado,setor,dias,periodo)
                                VALUES ('$id_usuario_sistema','$ano','$efetivacao','$setor','$qtn_dias','$periodo')");

            /* 
                $datas_limpas = trim($row['periodo_datas'], '[]');        
                // Fazer explode pela vírgula
                $datas_array = explode(',', $datas_limpas);
                echo "- Data 1: " . trim($datas_array[0]) . "<br>";
                echo "- Data 2: " . trim($datas_array[1]) . "<br>";
                echo "- Data 3: " . trim($datas_array[2]) . "<br>";
            */
        }

    }

    echo json_encode($dados);
?>