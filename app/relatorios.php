<?php

    include_once '../config/config.php';
    include_once '../config/connect.php';
    include_once '../assets/dompdf/vendor/autoload.php'; 

    $ano = 2026;

    function listaKmVeiculos($conn,$ano){
        $sql = mysqli_query($conn,"SELECT km.id,km.created,km.id_deslocamento, 
                                          v.placa,v.modelo,e.nome motorista
                                   FROM km_veiculos km
                                          INNER JOIN veiculos v ON v.id = km.id_veiculo
                                          INNER JOIN missao_motoristas mm ON mm.id_km_veiculo = km.id
                                          INNER JOIN efetivos e ON e.id = mm.id_efetivo
                                    WHERE km.id_deslocamento NOT IN (3, 5, 6) AND km.km_chegada IS NULL
                                    AND YEAR(km.created) = '$ano'");

         while($row = mysqli_fetch_assoc($sql)){
            $dados[] = $row;
         }

         return $dados;
    }

    //=========================================================================================

    function missaoVeiculo($conn,$id_km){
        $sql = mysqli_query($conn,"SELECT os.numero_ordem,c.nome cidade,
                                          os.data_fim 
                                   FROM pagamento_veiculo_os pvo
                                          INNER JOIN ordem_servicos os 
                                                ON os.id = pvo.id_os
                                          INNER JOIN cidades c 
                                                ON c.id = id_cidade
                                  WHERE pvo.id_km_veiculo = '$id_km'");
        while($row = mysqli_fetch_assoc($sql)){
            $dados[] = $row;
        }

        return $dados;
    }

    //===========================================================================================

/**
 * Lógica de Processamento de Dados
 */
function obterDadosMissaoCompleta($conn, $id_km, $id_deslocamento) {
    $retorno = [
        'descricao' => "NÃO IDENTIFICADO",
        'data_prevista' => null
    ];

    if ($id_deslocamento == 1) {
        $retorno['descricao'] = "SERVIÇO ORDINÁRIO";
    } elseif ($id_deslocamento == 4) {
        $retorno['descricao'] = "OUTROS";
    } elseif ($id_deslocamento == 2) {
        $missao = missaoVeiculo($conn, $id_km);
        if (!empty($missao)) {
            $retorno['descricao'] = "OS: " . $missao[0]['numero_ordem'] . " (" . $missao[0]['cidade'] . ")";
            $retorno['data_prevista'] = $missao[0]['data_fim']; 
        }
    }
    
    return $retorno;
}

$registros = listaKmVeiculos($conn, $ano);

ob_start(); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 80px 25px; }
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 10px; }
        
        header { position: fixed; top: -50px; left: 0; right: 0; text-align: center; border-bottom: 2px solid #1a237e; }
        header h2 { color: #1a237e; margin: 0; font-size: 16px; text-transform: uppercase; }
        
        footer { position: fixed; bottom: -50px; left: 0; right: 0; text-align: center; font-size: 9px; color: #777; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #1a237e; color: white; padding: 10px 5px; text-transform: uppercase; font-size: 9px; }
        td { padding: 8px 5px; border-bottom: 1px solid #eee; vertical-align: middle; }
        
        .row-even { background-color: #f9f9f9; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        
        .badge { padding: 3px 7px; border-radius: 3px; color: #fff; font-size: 8px; display: inline-block; }
        .bg-os { background-color: #2e7d32; }
        .bg-ordinario { background-color: #1565c0; }
        .bg-outros { background-color: #ef6c00; }
        
        .data-destaque { color: #d32f2f; font-weight: bold; }
        .contador { color: #1a237e; font-weight: bold; background: #e8eaf6; padding: 2px 5px; border-radius: 2px; }
    </style>
</head>
<body>

    <header>
        <h2>Controle de Frota e Ordens de Serviço - <?php echo $ano; ?></h2>
    </header>

    <footer>
        Gerado em <?php echo date('d/m/Y H:i'); ?> | Página <script type="text/php">echo $PAGE_NUM;</script>
    </footer>

    <table>
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="12%">Veículo</th>
                <th width="20%">Motorista</th>
                <th width="30%">Missão / Destino</th>
                <th width="13%">Registro</th>
                <th width="20%">Previsão (Fim)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (empty($registros)): ?>
                <tr><td colspan="6" class="text-center">Nenhum dado encontrado.</td></tr>
            <?php else: 
                $contador = 0;
                foreach ($registros as $km): 
                    $contador++;
                    $info = obterDadosMissaoCompleta($conn, $km['id'], $km['id_deslocamento']);
                    $corBadge = ($km['id_deslocamento'] == 2) ? 'bg-os' : (($km['id_deslocamento'] == 1) ? 'bg-ordinario' : 'bg-outros');
            ?>
                <tr class="<?php echo ($contador % 2 == 0) ? 'row-even' : ''; ?>">
                    <td class="text-center">
                        <span class="contador"><?php echo str_pad($contador, 2, '0', STR_PAD_LEFT); ?></span>
                    </td>
                    <td>
                        <span class="bold"><?php echo $km['placa']; ?></span><br>
                        <small><?php echo $km['modelo']; ?></small>
                    </td>
                    <td><?php echo strtoupper($km['motorista']); ?></td>
                    <td>
                        <span class="badge <?php echo $corBadge; ?>">
                            <?php echo $info['descricao']; ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <?php echo date('d/m/Y', strtotime($km['created'])); ?>
                    </td>
                    <td class="text-center">
                        <?php if ($info['data_prevista']): ?>
                            <span class="data-destaque">
                                <?php echo date('d/m/Y', strtotime($info['data_prevista'])); ?>
                            </span>
                        <?php else: ?>
                            <span style="color: #ccc;">---</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>

</body>
</html>
<?php
$html = ob_get_clean();

/**
 * 3. EXECUÇÃO DO DOMPDF (CAMADA DE INFRAESTRUTURA)
 */

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Saída para o Navegador
$dompdf->stream("Relatorio_Frota_" . $ano . ".pdf", ["Attachment" => false]);
exit;


?>