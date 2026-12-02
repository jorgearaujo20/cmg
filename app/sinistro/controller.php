<?php 

    session_start(); 
    include_once __DIR__.'/../../config/config.php';
    include_once __DIR__.'/../../config/connect.php';
    include_once __DIR__.'/../../lib/lib_upload_file.php'; 
    include_once __DIR__.'/../componentes/selects/select.php';

    $id_usuario_sistema = $_SESSION['ID'];
    $ano = $_SESSION['ANO'];

    //##################### REQUISÕES GET #########################
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        //##########################################################        
       if (isset($_GET['lista-sinistro-veiculo'])) {
            // 1. Captura e Higienização do Filtro Dinâmico enviado pelo Axios
            $pesquisa = trim($_GET['pesquisa'] ?? '');

            // 2. Arquitetura da Query Base (Estrutura relacional do domínio logístico)
            $sqlBase = "SELECT s.id, v.placa, v.modelo, km.created, dv.nome AS deslocamento,
                            s.acidente, e.nome AS efetivo, pg.sigla
                        FROM km_veiculos km
                        INNER JOIN missao_motoristas mm ON km.id = mm.id_km_veiculo
                        INNER JOIN sinistros s         ON km.id = s.id_km_veiculo
                        INNER JOIN veiculos v          ON km.id_veiculo = v.id
                        INNER JOIN deslocamento_veiculos dv ON km.id_deslocamento = dv.id
                        INNER JOIN efetivos e          ON mm.id_efetivo = e.id
                        INNER JOIN posto_grads pg      ON e.id_posto_grad = pg.id";
            // 3. Aplicação do Filtro e Proteção contra SQL Injection
            if (empty($pesquisa)) {
                // Se a busca estiver vazia, traz os registros mais recentes (Limite padrão de System Design)
                $sqlFinal = $sqlBase . " ORDER BY s.acidente DESC, s.id DESC LIMIT 30";
                $stmt = mysqli_prepare($conn, $sqlFinal);
            } else {
                // Filtra por Placa ou por Modelo usando Prepared Statement seguro
                $sqlFinal = $sqlBase . " WHERE v.placa LIKE ? OR v.modelo LIKE ? ORDER BY s.acidente DESC, s.id DESC";
                $stmt = mysqli_prepare($conn, $sqlFinal);
                
                $paramLike = "%{$pesquisa}%";
                mysqli_stmt_bind_param($stmt, "ss", $paramLike, $paramLike);
            }
            // Executa e captura o resultado de forma atômica
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $htmlOutput = '';
            // 4. Renderização do Grid de Dados (Visão Baseada em Tokens de Apresentação Premium)
            while ($row = mysqli_fetch_assoc($result)) {
                // Regra de Negócio Visual: Badge para Acidentes de Trânsito
                $badgeAcidente = ((int)$row['acidente'] === 1) 
                    ? '<span class="badge bg-soft-success text-success font-weight-bold" style="padding:6px 12px; border-radius:6px; font-size:11px;">SIM</span>' 
                    : '<span class="badge bg-soft-danger text-danger font-weight-bold" style="padding:6px 12px; border-radius:6px; font-size:11px;">NÃO</span>';
                // Tratamento de Formatação de Data Nativa
                $dataSaida = !empty($row['created']) ? date('d/m/Y', strtotime($row['created'])) : 'N/A';
                // Higienização contra Injeção de Código na View (XSS Defense)
                $veiculoDetalhado = htmlspecialchars($row['placa'] . ' — ' . $row['modelo'], ENT_QUOTES, 'UTF-8');
                $motoristaEfetivo = htmlspecialchars($row['sigla'] . ' ' . $row['efetivo'], ENT_QUOTES, 'UTF-8');
                $deslocamento     = htmlspecialchars($row['deslocamento'], ENT_QUOTES, 'UTF-8');
                // Construção da Linha Dinâmica perfeitamente alinhada com as tags do layout anterior
                $htmlOutput .= '
                <tr class="align-middle">
                    <td class="Text-Vehicle-Primary text-uppercase">' . $veiculoDetalhado . '</td>
                    <td class="Text-Driver-Info">' . $motoristaEfetivo . '</td>
                    <td class="text-center">' . $badgeAcidente . '</td>
                    <td class="text-center text-muted font-weight-medium">' . $dataSaida . '</td>
                    <td class="text-center text-secondary">' . $deslocamento . '</td>
                    <td class="text-center">
                        <button type="button" 
                                class="btn btn-light text-info btn-detalhes-sinistro d-inline-flex align-items-center justify-content-center" 
                                data-id="' . $row['id'] . '" 
                                style="border-radius: 8px; border: 1px solid #e2e8f0; padding: 6px 14px; font-size: 12px; font-weight: 600; gap: 4px;"
                                title="Ver dossiê completo">
                            <i class="fas fa-file-alt" style="font-size:11px;"></i> Detalhes
                        </button>
                    </td>
                </tr>';
            }
            // Se a busca não retornar nada, entrega uma linha amigável (UX Empty State)
            if (mysqli_num_rows($result) === 0) {
                $htmlOutput = '
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="fas fa-search mb-2" style="font-size: 24px; color: #cbd5e1; display:block;"></i>
                        Nenhum registro de sinistro encontrado para os critérios informados.
                    </td>
                </tr>';
            }
            // Libera a memória do servidor
            mysqli_stmt_close($stmt);
            // Retorna o bloco HTML processado puro para o Axios injetar no container `#lista-sinistro`
            echo $htmlOutput;
            exit;
        }

        //##########################################################
        if(isset($_GET['modal-detalhes-sinistro'])){

            $sql = mysqli_query($conn,"SELECT s.id,km.id id_km,v.placa,v.modelo,s.created,dv.nome deslocamento,
                                              s.acidente,e.nome efetivo,pg.sigla,s.anexo_doc,s.situacao
                                       FROM km_veiculos km
                                              INNER JOIN missao_motoristas mm
                                              ON km.id = mm.id_km_veiculo
                                              INNER JOIN sinistros s
                                              ON km.id = s.id_km_veiculo
                                              INNER JOIN veiculos v 
                                              ON km.id_veiculo = v.id
                                              INNER JOIN deslocamento_veiculos dv
                                              ON km.id_deslocamento = dv.id
                                              INNER JOIN efetivos e 
                                              ON mm.id_efetivo = e.id
                                              INNER JOIN posto_grads pg
                                              ON e.id_posto_grad = pg.id
                                       WHERE s.id = '".$_GET['id']."'");
                
            $row = mysqli_fetch_assoc($sql);

                $documentos = explode(',',$row['anexo_doc']);
                
                $cnh = 'app/carga_veiculo/documentos/'.$row['id_km'].'/'.$documentos[0];
                $ocorrencia = 'app/carga_veiculo/documentos/'.$row['id_km'].'/'.$documentos[1];
                $ficha = 'app/carga_veiculo/documentos/'.$row['id_km'].'/'.$documentos[2];
                $foto_veiculo = 'app/carga_veiculo/documentos/'.$row['id_km'].'/'.$documentos[3];
                $data = date('d/m/Y H:i',strtotime($row['created']));
                $motorista = $row['sigla'].' - '.$row['efetivo'];
                $acidente = $row['acidente'] == 0 ? 'NÃO' : 'SIM';
                $situacao = $row['situacao'] == 0 ? 'AGUARDANDO' : 'ENCAMINHADO';

                $dados = $row;
                $dados['cnh'] = $cnh;
                $dados['ocorrencia'] = $ocorrencia;
                $dados['ficha'] = $ficha;
                $dados['foto_veiculo'] = $foto_veiculo;
                $dados['data'] = $data;
                $dados['motorista'] = $motorista;
                $dados['acidente'] = $acidente;
                $dados['situacao'] = $situacao;
        }

    }

    //##################### REQUISÕES POST #########################
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
    }

    echo json_encode($dados);
?>