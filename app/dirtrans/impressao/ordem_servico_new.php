<?php
    session_start();
    include_once __DIR__.'/../../../config/config.php';
    include_once __DIR__.'/../../../config/connect.php';
    include_once __DIR__.'/../../../assets/dompdf/vendor/autoload.php';    

    $id_os = $_GET['id'] ?? 0;

    // Busca principal da OS
    $sql = mysqli_query($conn,"SELECT * FROM ordem_servicos WHERE id = '$id_os'");
    $row = mysqli_fetch_assoc($sql) ?: [];

    // Tratamento de segurança para dados ausentes e Nova Variável Solicitante
    $horario_saida  = (!empty($row['horario_saida']) && $row['horario_saida'] != '00:00:00') ? $row['horario_saida'] : 'A COMBINAR';
    $horario_inicio = (!empty($row['horario_inicio']) && $row['horario_inicio'] != '00:00:00') ? $row['horario_inicio'] : 'A COMBINAR';
    $horario_fim    = (!empty($row['horario_fim']) && $row['horario_fim'] != '00:00:00') ? $row['horario_fim'] : 'A COMBINAR';
    $solicitante    = (!empty($row['solicitante'])) ? $row['solicitante'] : 'NÃO INFORMADO';

    $sql_os = mysqli_query($conn,"SELECT data FROM lista_motorista_veiculo_os WHERE id_os = '$id_os' GROUP BY data");
    
    // Busca Cidade
    $sql_cid = mysqli_query($conn,"SELECT nome FROM cidades WHERE id = '".($row['id_cidade'] ?? 0)."'");
    $row_cid = mysqli_fetch_assoc($sql_cid);
    if (!$row_cid) $row_cid = ['nome' => 'NÃO INFORMADA'];

    // ========================================================================
    // NOVA BUSCA: ASSINATURA DA ORDEM DE SERVIÇO
    // ========================================================================
    $sqlAssinatura = "SELECT osa.autorizacao, e.nome AS efetivo, pg.sigla, osa.visualizado, osa.updated 
                      FROM ordem_servico_assinaturas osa
                      INNER JOIN efetivos e ON e.id = osa.id_efetivo
                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad 
                      WHERE osa.id_os = '$id_os' LIMIT 1";
    $resAssinatura = mysqli_query($conn, $sqlAssinatura);
    $rowAssinatura = mysqli_fetch_assoc($resAssinatura);

    // Formatação do texto do Rodapé Fixo
    $textoRodapeFixo = "Ordem de Serviço pendente de autorização no sistema.";
    if ($rowAssinatura && $rowAssinatura['autorizacao'] == 1) {
        $dataAssinatura = date('d/m/Y \à\s H:i', strtotime($rowAssinatura['updated']));
        $textoRodapeFixo = "Documento autorizado e assinado eletronicamente por: <strong>" . $rowAssinatura['sigla'] . " " . $rowAssinatura['efetivo'] . "</strong> em " . $dataAssinatura;
    }

    function diaDaSemana($data){
        $data_1 = date('d/m/Y',strtotime($data));
        $dia = date('D',strtotime($data));
        $semana = ['Sun'=>'Domingo','Mon'=>'Segunda','Tue'=>'Terça','Wed'=>'Quarta','Thu'=>'Quinta','Fri'=>'Sexta','Sat'=>'Sábado'];
        return $data_1.' - <span style="color:#e11d48;">('.($semana[$dia] ?? '').')</span>';
    }

    $html = '<style>
        /* Margens super compactas. Note os 40px no "bottom" para dar espaço ao rodapé fixo */
        @page { margin: 20px 20px 40px 20px; }
        body { font-family: "Helvetica", sans-serif; font-size: 12px; color: #1e293b; line-height: 1.3; }
        
        /* ==============================================
           ESTILO DO RODAPÉ FIXO DE ASSINATURA (NOVO)
           ============================================== */
        .fixed-footer {
            position: fixed; 
            bottom: -25px; /* Empurra para a área da margem inferior */
            left: 0; 
            right: 0; 
            text-align: center; 
            font-size: 8px; 
            color: #64748b; 
            font-style: italic; 
            border-top: 1px dashed #cbd5e1; 
            padding-top: 5px;
        }

        /* Cabeçalho Minimalista */
        .header-card { text-align: center; border-bottom: 2px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 12px; }
        .header-card h2 { margin: 0; font-size: 15px; font-weight: bold; color: #1e3a8a; text-transform: uppercase; }
        .header-card .solicitante-info { margin-top: 4px; font-size: 14px; font-weight: bold; color: #475569; }
        
        /* Caixas de Seção Ultra Compactas */
        .section-box { page-break-inside: avoid; border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px; margin-bottom: 8px; background: #ffffff; }
        .section-header { font-weight: bold; color: #1e3a8a; border-bottom: 1px solid #e2e8f0; padding-bottom: 2px; margin-bottom: 4px; text-transform: uppercase; font-size: 10px; }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        td, th { padding: 3px 5px; }
        th { color: #64748b; font-size: 9px; text-transform: uppercase; text-align: left; }
        
        .data-row td { border-bottom: 1px solid #f8fafc; }
        .label { font-weight: bold; color: #334155; width: 22%; }
        
        /* Blocos de Equipe Condensados */
        .equipe-block { page-break-inside: avoid; margin-bottom: 6px; }
        .equipe-title { font-size: 11px; color: #1e3a8a; font-weight: bold; margin-bottom: 2px; }
        .table-equipe { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; }
        
        /* Área de Assinatura Fluida do Diretor (Fim do Documento) */
        .signature-area { page-break-inside: avoid; margin-top: 25px; text-align: center; color: #1e293b; }
        .signature-line { width: 280px; border-top: 1px solid #475569; margin: 0 auto 4px auto; }
        .signature-area strong { font-size: 11px; display: block; }
        .signature-area span { font-size: 9px; color: #64748b; text-transform: uppercase; }
    </style>';

    // IMPORTANTE: O rodapé fixo deve vir no início do HTML para o Dompdf repeti-lo em todas as páginas
    $html .= '<div class="fixed-footer">' . $textoRodapeFixo . '</div>';

    // Cabeçalho
    $html .= '<div class="header-card">
                <h2>ORDEM DE SERVIÇO N° DT-'.($row['numero_ordem'] ?? '---').'/'.date('Y').'</h2>
                <div class="solicitante-info">SOLICITANTE: '.mb_strtoupper($solicitante, 'UTF-8').'</div>
              </div>';

    $html .= '<div class="section-box">
                <div class="section-header">Informações da Missão</div>
                <table>
                    <tr class="data-row"><td class="label">Objetivo:</td><td>'.($row['objetivo'] ?? '---').'</td></tr>
                    <tr class="data-row"><td class="label">Cidade:</td><td>'.$row_cid['nome'].'</td></tr>
                    
                </table>
              </div>';

    // Tabelas laterais de Início e Término hiper compactadas
    $html .= '<table style="width:100%; margin-bottom: 0;"><tr><td style="width:49%; vertical-align:top; padding:0;">
                <div class="section-box">
                    <div class="section-header">Início</div>
                    <table>
                        <tr><td class="label">Data:</td><td>'.(!empty($row['data_inicio']) ? date('d/m/Y',strtotime($row['data_inicio'])) : '---').'</td></tr>
                        <tr><td class="label">Hora:</td><td>'.$horario_inicio.'</td></tr>
                        <tr><td class="label">Local:</td><td>'.($row['local_inicio'] ?? '---').'</td></tr>
                        <tr><td class="label">Voo:</td><td>'.($row['voo_inicio'] ?? '---').'</td></tr>
                    </table>
                </div>
              </td><td style="width:2%; padding:0;">&nbsp;</td><td style="width:49%; vertical-align:top; padding:0;">
                <div class="section-box">
                    <div class="section-header">Término</div>
                    <table>
                        <tr><td class="label">Data:</td><td>'.(!empty($row['data_fim']) ? date('d/m/Y',strtotime($row['data_fim'])) : '---').'</td></tr>
                        <tr><td class="label">Hora:</td><td>'.$horario_fim.'</td></tr>
                        <tr><td class="label">Local:</td><td>'.($row['local_fim'] ?? '---').'</td></tr>
                        <tr><td class="label">Voo:</td><td>'.($row['voo_fim'] ?? '---').'</td></tr>
                    </table>
                </div>
              </td></tr></table>';

    $html .= '<div class="section-box">
                <div class="section-header">Logística de Equipes</div>';
    while($row_os = mysqli_fetch_assoc($sql_os)){
        $html .= '<div class="equipe-block">
                    <div class="equipe-title">'.diaDaSemana($row_os['data']).'</div>
                    <table class="table-equipe">
                        <thead><tr><th>Motorista</th><th>Veículo</th></tr></thead>
                        <tbody>';
        $sql0 = mysqli_query($conn,"SELECT v.placa,v.modelo,e.nome efetivo,pg.sigla FROM lista_motorista_veiculo_os lmvo LEFT JOIN veiculos v ON v.id = lmvo.id_veiculo LEFT JOIN efetivos e ON e.id = lmvo.id_efetivo LEFT JOIN posto_grads pg ON pg.id = e.id_posto_grad WHERE lmvo.data = '".$row_os['data']."' AND lmvo.id_os = '$id_os'");
        while($row0 = mysqli_fetch_assoc($sql0)){
            $html .= '<tr class="data-row">
                        <td>'.($row0['efetivo'] ? $row0['sigla'].' - '.$row0['efetivo'] : '<span style="color:#e11d48; font-weight:bold;">SEM MOTORISTA</span>').'</td>
                        <td>'.($row0['placa'] ? $row0['placa'].' - '.$row0['modelo'] : '<span style="color:#e11d48; font-weight:bold;">SEM VEÍCULO</span>').'</td>
                      </tr>';
        }
        $html .= '      </tbody>
                    </table>
                  </div>';
    }
    $html .= '</div>';

    $html .= '<div class="section-box">
                <div class="section-header">Coordenação e Observações</div>
                <table>
                    <tr class="data-row"><td class="label" style="width:18%;">Coordenador:</td><td>'.(empty($row['coordenador']) ? 'Sem Informações' : $row['coordenador']).'</td></tr>
                    <tr class="data-row"><td class="label" style="width:18%;">Observação:</td><td>'.(empty($row['observacao']) ? 'Sem Informações' : nl2br(htmlspecialchars($row['observacao']))).'</td></tr>
                </table>
              </div>';

    // Assinatura do Diretor de Transportes
    $html .= '<div class="signature-area">
                <div class="signature-line"></div>
                <strong>André Máximo Braga Horácio - Maj PM</strong>
                <span>Diretor de Transportes</span>
              </div>';

    use Dompdf\Dompdf;
    $dompdf = new Dompdf(['enable_remote' => true]);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait');
    $dompdf->render();
    $dompdf->stream('Ordem de Serviço '.($row['numero_ordem'] ?? 'OS'), ["Attachment"=>false]);
?>