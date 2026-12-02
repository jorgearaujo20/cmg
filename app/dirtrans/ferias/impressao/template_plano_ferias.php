<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Plano de Férias - <?php echo date('Y'); ?></title>
    <style>
        @page {
            margin: 15mm;
        }
        
        body {
            font-family: "Arial", sans-serif;
            font-size: 9pt;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }
        
        /* CABEÇALHO PRINCIPAL */
        .cabecalho {
            text-align: center;
            margin-bottom: 10mm;
        }
        
        .cabecalho h1 {
            font-size: 12pt;
            font-weight: bold;
            margin: 2mm 0;
            text-transform: uppercase;
        }
        
        .cabecalho h2 {
            font-size: 11pt;
            font-weight: normal;
            margin: 2mm 0;
            text-transform: uppercase;
        }
        
        .cabecalho h3 {
            font-size: 12pt;
            font-weight: bold;
            margin: 4mm 0 8mm 0;
            text-transform: uppercase;
        }
        
        .linha-divisoria {
            border-top: 1pt solid #000;
            margin: 4mm 0;
        }
        
        /* CABEÇALHO DO MÊS */
        .cabecalho-mes {
            font-size: 10pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 8mm 0 4mm 0;
            padding-left: 2mm;
            border-left: 3pt solid #000;
        }
        
        /* TABELA */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10mm;
            page-break-inside: auto;
        }
        
        table th {
            background-color: #fff;
            color: #000;
            padding: 2mm 1mm;
            text-align: center;
            font-weight: bold;
            border: 1pt solid #000;
            font-size: 8pt;
            vertical-align: middle;
            height: 12mm;
        }
        
        table td {
            padding: 1.5mm 1mm;
            border: 1pt solid #000;
            vertical-align: middle;
            font-size: 8pt;
        }
        
        /* COLUNAS ESPECÍFICAS */
        .col-numero {
            width: 8mm;
            text-align: center;
            font-weight: bold;
        }
        
        .col-gh {
            width: 45mm;
            text-align: left;
            padding-left: 2mm;
        }
        
        .col-nome {
            width: 50mm;
            text-align: left;
            padding-left: 2mm;
        }
        
        .col-funcao {
            width: 25mm;
            text-align: center;
        }
        
        .col-dias {
            width: 18mm;
            text-align: center;
        }
        
        .col-inicio {
            width: 35mm;
            text-align: center;
        }
        
        .col-usufruir {
            width: 25mm;
            text-align: center;
        }
        
        .col-exercicio {
            width: 20mm;
            text-align: center;
        }
        
        .col-status {
            width: 35mm;
            text-align: center;
        }
        
        /* FORMATAÇÃO DE TEXTO */
        .texto-uppercase {
            text-transform: uppercase;
        }
        
        .texto-negrito {
            font-weight: bold;
        }
        
        .texto-centralizado {
            text-align: center;
        }
        
        /* QUEBRA DE PÁGINA */
        .quebra-pagina {
            page-break-before: always;
        }
        
        /* NUMERAÇÃO DE PÁGINAS */
        .numero-pagina {
            position: fixed;
            bottom: 10mm;
            right: 15mm;
            font-size: 8pt;
            color: #666;
        }
        
        /* RODAPÉ */
        .rodape {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7pt;
            color: #666;
            padding: 2mm;
            border-top: 0.5pt solid #666;
            background-color: #fff;
        }
        
        /* AJUSTES PARA DADOS LONGS */
        .nome-curto {
            font-size: 8.5pt;
        }
        
        .nome-longo {
            font-size: 8pt;
            line-height: 1.1;
        }
        
        /* LINHAS ALTERNADAS (OPCIONAL) */
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        /* ESTILO PARA DATAS */
        .data-compacta {
            font-size: 8pt;
            line-height: 1.1;
        }
        
        /* ESPAÇAMENTO ENTRO MESES */
        .espaco-mes {
            margin-bottom: 15mm;
        }
    </style>
</head>
<body>

<?php
/**
 * FUNÇÕES AUXILIARES
 */

/**
 * Extrair mês e ano da primeira data aprovada
 */
function extrairMesAno($periodoAprovado) {
    if (empty($periodoAprovado)) {
        return null;
    }
    
    $datas = explode(',', $periodoAprovado);
    $primeiraData = trim($datas[0]);
    
    if (empty($primeiraData)) {
        return null;
    }
    
    $dataObj = DateTime::createFromFormat('Y-m-d', $primeiraData);
    if (!$dataObj) {
        return null;
    }
    
    return [
        'mes' => (int)$dataObj->format('m'),
        'ano' => $dataObj->format('Y')
    ];
}

/**
 * Formatar período de férias (como na imagem)
 */
function formatarPeriodo($dataInicio, $dias) {
    if (empty($dataInicio)) {
        return '';
    }
    
    $dataObj = DateTime::createFromFormat('Y-m-d', $dataInicio);
    if (!$dataObj) {
        return $dataInicio;
    }
    
    $dataTermino = clone $dataObj;
    $dataTermino->modify('+' . ($dias - 1) . ' days');
    
    $mesInicio = (int)$dataObj->format('m');
    $mesTermino = (int)$dataTermino->format('m');
    
    // Formatação como na imagem
    if ($mesInicio == $mesTermino) {
        // Mesmo mês: "02 A 30" ou "15/01 A"
        if ($dias == 30 || $dias == 31) {
            return $dataObj->format('d') . ' A ' . $dataTermino->format('d');
        } else {
            return $dataObj->format('d') . '/' . $dataObj->format('m') . ' A';
        }
    } else {
        // Meses diferentes: "06/01 A 04/02"
        return $dataObj->format('d/m') . ' A ' . $dataTermino->format('d/m');
    }
}

/**
 * Mapear setor para função
 */
function mapearFuncao($setor) {
    $mapaFuncoes = [
        '1' => 'Chefe de Operações',
        '2' => 'Vistoriador',
        '3' => 'Auxiliar do Chefe de Operações',
        '4' => 'Motorista',
        '5' => 'Higienizador',
        '6' => 'Oficina',
        '7' => 'Administração'
    ];
    
    // Funções específicas como na imagem
    $funcoesEspecificas = [
        'CH. OPER' => 'CH. OPER',
        'MOT. DIR' => 'MOT. DIR',
        'HIGIENIZADOR' => 'HIGIENIZADOR',
        'AUX. ADM' => 'AUX. ADM',
        'AUX. OFICINA' => 'AUX. OFICINA',
        'MOT. DT' => 'MOT. DT'
    ];
    
    // Se quiser mapear dinamicamente, pode usar o código do setor
    // Aqui vou usar um mapeamento simples baseado no primeiro caractere da sigla
    return isset($mapaFuncoes[$setor]) ? $mapaFuncoes[$setor] : 'FUNCIONÁRIO';
}

/**
 * Obter nome do mês em português
 */
function nomeMes($numero) {
    $meses = [
        1 => 'JANEIRO',
        2 => 'FEVEREIRO',
        3 => 'MARÇO',
        4 => 'ABRIL',
        5 => 'MAIO',
        6 => 'JUNHO',
        7 => 'JULHO',
        8 => 'AGOSTO',
        9 => 'SETEMBRO',
        10 => 'OUTUBRO',
        11 => 'NOVEMBRO',
        12 => 'DEZEMBRO'
    ];
    
    return isset($meses[$numero]) ? $meses[$numero] : '';
}

require_once '../../../../config/config.php';
require_once '../../../../config/connect.php';



/**
 * PROCESSAMENTO DOS DADOS
 */

// Receber dados
//$dados = json_decode(file_get_contents('php://input'), true);
            /*  */

if (!$dados) {
    echo '<p style="text-align: center; padding: 50mm;">Nenhum dado disponível para gerar relatório.</p>';
    exit;
}

// Filtrar apenas registros com período aprovado
$registrosAprovados = array_filter($dados, function($registro) {
    return !empty($registro['periodo_aprovado']);
});

if (empty($registrosAprovados)) {
    echo '<p style="text-align: center; padding: 50mm;">Nenhuma férias aprovada encontrada.</p>';
    exit;
}

// Agrupar por mês/ano da primeira data aprovada
$agrupadosPorMes = [];

foreach ($registrosAprovados as $registro) {
    $mesAno = extrairMesAno($registro['periodo_aprovado']);
    
    if (!$mesAno) {
        continue;
    }
    
    $chave = $mesAno['mes'] . '_' . $mesAno['ano'];
    
    if (!isset($agrupadosPorMes[$chave])) {
        $agrupadosPorMes[$chave] = [
            'mes' => $mesAno['mes'],
            'ano' => $mesAno['ano'],
            'registros' => []
        ];
    }
    
    $agrupadosPorMes[$chave]['registros'][] = $registro;
}

// Ordenar por mês/ano (crescente)
uasort($agrupadosPorMes, function($a, $b) {
    if ($a['ano'] != $b['ano']) {
        return $a['ano'] <=> $b['ano'];
    }
    return $a['mes'] <=> $b['mes'];
});

// Ordenar registros dentro de cada mês por sigla
foreach ($agrupadosPorMes as &$grupo) {
    usort($grupo['registros'], function($a, $b) {
        return strcmp($a['sigla'], $b['sigla']);
    });
}

// Determinar o ano do plano (usar o ano mais frequente ou o atual)
$anos = array_column($agrupadosPorMes, 'ano');
$contagemAnos = array_count_values($anos);
arsort($contagemAnos);
$anoPlano = key($contagemAnos) ?: date('Y');

?>

<!-- CABEÇALHO PRINCIPAL -->
<div class="cabecalho">
    <h1>CASA MILITAR DO GOVERNADOR</h1>
    <h2>DIRETORIA DE TRANSPORTES</h2>
    <div class="linha-divisoria"></div>
    <h3>PLANO DE FÉRIAS – <?php echo $anoPlano; ?></h3>
</div>

<?php
// CONTADOR GERAL PARA NUMERAÇÃO
$numeroSequencial = 1;
$numeroPagina = 1;

// GERAR TABELAS POR MÊS
foreach ($agrupadosPorMes as $chave => $grupo) {
    $mes = $grupo['mes'];
    $ano = $grupo['ano'];
    $registros = $grupo['registros'];
    
    $nomeMes = nomeMes($mes);
    
    // Adicionar quebra de página se não for o primeiro mês
    if ($numeroSequencial > 1) {
        echo '<div class="quebra-pagina"></div>';
        $numeroPagina++;
    }
    ?>
    
    <!-- CABEÇALHO DO MÊS -->
    <div class="cabecalho-mes">
        <?php echo $nomeMes . ' - ' . $ano; ?>
    </div>
    
    <!-- TABELA DO MÊS -->
    <table>
        <thead>
            <tr>
                <th class="col-numero">Nº</th>
                <th class="col-gh">G. H.</th>
                <th class="col-nome">NOME</th>
                <th class="col-funcao">FUNÇÃO</th>
                <th class="col-dias">QTD.<br>DIAS</th>
                <th class="col-inicio">INÍCIO</th>
                <th class="col-usufruir">A<br>USUFRUIR</th>
                <th class="col-exercicio">EXERCÍCIO</th>
                <th class="col-status">STATUS -<br>OBSERVAÇÃO</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($registros as $registro): 
                // Extrair primeira data aprovada
                $datasAprovadas = explode(',', $registro['periodo_aprovado']);
                $primeiraData = trim($datasAprovadas[0]);
                
                // Formatar período
                $periodoFormatado = formatarPeriodo($primeiraData, (int)$registro['dias']);
                
                // Determinar se precisa de mês para "A USUFRUIR"
                $mesUsufruir = '';
                if ((int)$registro['dias'] < 30) {
                    // Para férias menores que 30 dias, verificar se há segunda data
                    if (isset($datasAprovadas[1])) {
                        $segundaData = trim($datasAprovadas[1]);
                        $dataObj = DateTime::createFromFormat('Y-m-d', $segundaData);
                        if ($dataObj) {
                            $mesUsufruir = nomeMes((int)$dataObj->format('m'));
                        }
                    }
                }
                
                // Determinar classe CSS para nome baseado no comprimento
                $classeNome = (strlen($registro['nome']) > 40) ? 'nome-longo' : 'nome-curto';
            ?>
            <tr>
                <td class="col-numero texto-centralizado texto-negrito">
                    <?php echo str_pad($numeroSequencial, 2, '0', STR_PAD_LEFT); ?>
                </td>
                <td class="col-gh texto-uppercase">
                    <?php echo htmlspecialchars($registro['sigla']); ?>
                </td>
                <td class="col-nome <?php echo $classeNome; ?>">
                    <?php echo htmlspecialchars($registro['nome']); ?>
                </td>
                <td class="col-funcao texto-centralizado texto-uppercase">
                    <?php 
                    // Função baseada no setor (pode personalizar conforme necessidade)
                    switch($registro['setor']) {
                        case '1': echo 'ADM'; break;
                        case '2': echo 'FIN'; break;
                        case '3': echo 'RH'; break;
                        case '4': echo 'TI'; break;
                        case '5': echo 'OPER'; break;
                        case '6': echo 'COM'; break;
                        case '7': echo 'MKT'; break;
                        case '8': echo 'JUR'; break;
                        case '9': echo 'ATEND'; break;
                        case '10': echo 'PROD'; break;
                        default: echo 'FUNC';
                    }
                    ?>
                </td>
                <td class="col-dias texto-centralizado texto-negrito">
                    <?php echo $registro['dias']; ?>
                </td>
                <td class="col-inicio texto-centralizado data-compacta">
                    <?php echo $periodoFormatado; ?>
                </td>
                <td class="col-usufruir texto-centralizado">
                    <?php echo $mesUsufruir; ?>
                </td>
                <td class="col-exercicio texto-centralizado">
                    <?php echo $registro['ano']; ?>
                </td>
                <td class="col-status texto-centralizado">
                    <!-- Deixar em branco conforme imagem -->
                </td>
            </tr>
            <?php 
                $numeroSequencial++;
            endforeach; ?>
        </tbody>
    </table>
    
    <?php
    // Adicionar espaço entre meses se não for o último
    end($agrupadosPorMes);
    if ($chave !== key($agrupadosPorMes)) {
        echo '<div class="espaco-mes"></div>';
    }
}

// Se nenhum registro foi processado
if ($numeroSequencial == 1) {
    echo '<p style="text-align: center; padding: 50mm;">Nenhum registro de férias aprovadas para exibir.</p>';
}
?>

<!-- RODAPÉ COM NUMERAÇÃO DE PÁGINAS -->
<div class="rodape">
    Sistema de Gestão de Férias - Relatório gerado em: <?php echo date('d/m/Y H:i:s'); ?>
</div>

<!-- NUMERAÇÃO DE PÁGINAS -->
<div class="numero-pagina">
    Página <?php echo $numeroPagina; ?>
</div>

</body>
</html>