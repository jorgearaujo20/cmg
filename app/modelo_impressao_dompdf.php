<?php

    session_start();
    include_once('../../../conexao/conexao.php');
    include_once('../../../conexao/config.php');
    include_once('../../../lib/dompdf_new/vendor/autoload.php');

    $escola = $_SESSION['usuarioEscola'];
    $ano = $_SESSION['usuarioAno'];


    $query_cidade = !empty($_GET['cid']) ? 'AND a.cidade LIKE "%'.$_GET['cid'].'%"' : '';
    $query_bairro = !empty($_GET['bai']) ? 'AND a.bairro LIKE "%'.$_GET['bai'].'%"' : '';        
    $query_filho = !empty($_GET['fil']) ? 'AND p.profissao LIKE "%'.$_GET['fil'].'%"' : '';
    $query_sexo = !empty($_GET['sex']) ? 'AND a.sexo IN('.$_GET['sex'].')' : '';
    $query_serie = !empty($_GET['ser']) ? 'AND m.serie_id IN('.$_GET['ser'].')' : '';
    $query_turma = !empty($_GET['tur']) ? 'AND m.turma_id IN('.$_GET['tur'].')' : '';

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $options = new Options();
    $options->set('defaultFont','Helvetica');
    $options->set('isHtml5ParserEnabled',true);
    $options->set('isRemoteEnabled',true);

    $dompdf = new Dompdf($options);

    ob_start();

    $sql = mysqli_query($conn,"SELECT a.*,p.*,s.nome serie,t.nome turma FROM alunos a
                                          INNER JOIN matricula m ON m.code = a.code
                                          INNER JOIN serie s On s.id = m.serie_id
                                          INNER JOIN turma t ON t.id = m.turma_id
                                          INNER JOIN tpais p ON p.code = a.code
                                   WHERE a.situacao = 'ativo' AND a.escola_id = '$escola' AND m.ano = '$ano' $query_sexo 
                                   $query_filho $query_cidade $query_bairro $query_serie $query_turma
                                   ORDER BY a.nome");
    if(mysqli_num_rows($sql) <= 0){
            $dados[] = [];
    }else{
        while($row = mysqli_fetch_assoc($sql)){
            $dados[] = $row;
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Pesquisa Personalizada</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
        }
        .container{
            margin: 30px 10px 30px 10px;  
        }
        .pagina{
            page-break-after: always;
        }
        .ultima-pagina{
            page-break-after: avoid;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td{
            border: 1px solid #000;
            padding: 1px;
            text-align: left;
        }
        th{
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<?php

 $contador = 0;
 $itens_por_pagina = 40;

 foreach ($dados as $index => $item) {
    if($contador % $itens_por_pagina == 0){
        if($contador > 0){
            echo '</table>';
            echo '<div class="pagina"></div>';
        }
            echo '<div class="container">';
              echo '<table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Total</th>
                                <th class="text-center">Matrícula</th>
                                <th class="text-center">RM</th>
                                <th class="text-center">Nome</th>
                                <th class="text-center">Série</th>
                                <th class="text-center">Turma</th>
                                <th class="text-center">CPF</th>
                                <th class="text-center">Telefone</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Pai</th>
                                <th class="text-center">Telefone</th>
                                <th class="text-center">Profissão</th>
                            </tr>
                        </thead>
                        <tbody>';
    }
    
    echo '<tr>
            <td class="text-center">'.$contador.'</td>
            <td class="text-center">'.$item['code'].'</td>
            <td class="text-center">'.$item['rm'].'</td>
            <td class="text-center">'.$item['nome'].'</td>
            <td class="text-center">'.$item['serie'].'</td>
            <td class="text-center">'.$item['turma'].'</td>
            <td class="text-center">'.$item['cpf'].'</td>
            <td class="text-center">'.$item['telefone'].'</td>
            <td class="text-center">'.$item['email'].'</td>
            <td class="text-center">'.$item['pai'].'</td>
            <td class="text-center">'.$item['telefone_pai'].'</td>
            <td class="text-center">'.$item['profissao'].'</td>
          </tr>';

    $contador++;
 }

 echo '</tbody>
      </table>
    </div>';
 ?>
</body>
</html>

<?php

 $html = ob_get_clean();

 $dompdf->loadHtml($html);
 $dompdf->setPaper('A4','portrait');
 $dompdf->render();
 $dompdf->stream('Relatório Pesquisa Pesonalizada',['Attachment'=>false]);

?>






<?php
session_start();
include_once '../../../../config/config.php';
include_once '../../../../config/connect.php';
include_once '../../../../assets/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Configurações do DomPDF
$options = new Options();
$options->set('defaultFont', 'Helvetica');
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$id_livro = $_GET['id'];

// --- BUSCA DE DADOS (Lógica Procedural) ---
$sql = mysqli_query($conn, "SELECT * FROM livro_partes WHERE id = '$id_livro'");
$row = mysqli_fetch_assoc($sql);

$id_livro_db = $row['id'];

// 1. Efetivo de Operação
$sql_efetivo = mysqli_query($conn, "SELECT le.tipo, e.nome, pg.sigla FROM livro_efetivos le
    INNER JOIN efetivos e ON e.id = le.id_efetivo
    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
    WHERE id_livro = '$id_livro_db'
    ORDER BY CASE 
        WHEN tipo = 'Chefe de Operacoes' THEN 1 
        WHEN tipo = 'Coordenador de Operacoes' THEN 2 
        WHEN tipo = 'Vistoriador' THEN 3 
        WHEN tipo = 'Auxiliar de Operacoes' THEN 4 
        WHEN tipo = 'Motorista 12h' THEN 5 
        WHEN tipo = 'Motorista 24h' THEN 6 
        ELSE 10 END");

// 2. Material e Ocorrências
$sql_material = mysqli_query($conn, "SELECT material FROM livro_material_cargas WHERE id_livro = '$id_livro_db'");
$sql_ocorrencias = mysqli_query($conn, "SELECT ocorrencia FROM livro_ocorrencias WHERE id_livro = '$id_livro_db'");

// 3. Chefe de Operações (Assinatura)
$sql_chefe = mysqli_query($conn, "SELECT e.nome, pg.sigla FROM efetivos e
    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
    INNER JOIN livro_efetivos le ON le.id_efetivo = e.id
    WHERE le.id_livro = '$id_livro_db' AND le.tipo = 'Chefe de Operacoes' LIMIT 1");
$row_chefe = mysqli_fetch_assoc($sql_chefe);

// 4. Assinatura do Comandante (Rodapé)
$sql_cmt = mysqli_query($conn, "SELECT e.nome, pg.sigla FROM livro_assinatura_cmt la
    INNER JOIN efetivos e ON e.id = la.id_cmt
    INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
    WHERE la.id_livro = '$id_livro'");

$assinatura_txt = "Livro ainda não ASSINADO pelo CMT";
if (mysqli_num_rows($sql_cmt) > 0) {
    $row_cmt = mysqli_fetch_assoc($sql_cmt);
    $assinatura_txt = "Livro de Parte Conferido e Assinado por " . $row_cmt['sigla'] . " " . $row_cmt['nome'];
}

ob_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        /* Configuração de margens da página */
        @page {
            margin: 110px 50px 80px 50px;
        }

        /* Cabeçalho Fixo em todas as páginas */
        header {
            position: fixed;
            top: -90px;
            left: 0px;
            right: 0px;
            height: 80px;
            text-align: center;
            border-bottom: 1px solid #333;
        }

        /* Rodapé Fixo em todas as páginas */
        footer {
            position: fixed;
            bottom: -60px;
            left: 0px;
            right: 0px;
            height: 50px;
            text-align: center;
            font-size: 10px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }

        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #111;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }

        .secao-titulo {
            background-color: #f2f2f2;
            padding: 4px;
            font-weight: bold;
            border: 1px solid #000;
            text-align: center;
            margin-top: 15px;
            text-transform: uppercase;
        }

        .conteudo-caixa {
            border: 1px solid #000;
            border-top: none;
            padding: 8px;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        tr { page-break-inside: avoid; page-break-after: auto; }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th { background-color: #eee; font-size: 11px; }

        .assinatura-espaco {
            margin-top: 50px;
            text-align: center;
            page-break-inside: avoid; /* Não deixa a assinatura separar da linha */
        }
    </style>
</head>
<body>

    <header>
        <h3 style="margin:0;">GOVERNO DO ESTADO DA BAHIA</h3>
        <h4 style="margin:0;">CASA MILITAR DO GOVERNADOR</h4>
        <h5 style="margin:0;">DIRETORIA DE TRANSPORTES</h5>
        <p style="font-size: 11px; margin: 5px 0 0 0;">Serviço do dia <?php echo date('d/m/Y', strtotime($row['created'])); ?> – 07hs às 07hs</p>
    </header>

    <footer>
        <?php echo $assinatura_txt; ?>
    </footer>

    <div class="container">
        <div class="text-right" style="margin-bottom: 15px;">
            Salvador, <?php echo date('d/m/Y', strtotime($row['created'])); ?>
        </div>

        <div class="secao-titulo">I – PESSOAL DE SERVIÇO</div>
        <table>
            <thead>
                <tr>
                    <th width="65%">EFETIVO DE OPERAÇÃO</th>
                    <th width="35%" class="text-center">FUNÇÃO</th>
                </tr>
            </thead>
            <tbody>
                <?php while($e = mysqli_fetch_assoc($sql_efetivo)): ?>
                <tr>
                    <td><?php echo $e['sigla'] . " - " . $e['nome']; ?></td>
                    <td class="text-center"><?php echo strtoupper($e['tipo']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="secao-titulo">II – MATERIAL A CARGO</div>
        <div class="conteudo-caixa">
            <?php 
            if(mysqli_num_rows($sql_material) > 0) {
                while($m = mysqli_fetch_assoc($sql_material)) echo "• " . $m['material'] . "<br>";
            } else { echo "Nenhum material registrado."; }
            ?>
        </div>

        <div class="secao-titulo">III – FROTA DE VEÍCULOS</div>
        <div class="conteudo-caixa">
            <?php echo nl2br($row['frota_veiculo'] ?: "Sem registros de frota."); ?>
        </div>

        <div class="secao-titulo">IV – OCORRÊNCIAS</div>
        <div class="conteudo-caixa">
            <p><i>Informo a V.S.ª que:</i></p>
            <?php 
            if(mysqli_num_rows($sql_ocorrencias) > 0){
                while($o = mysqli_fetch_assoc($sql_ocorrencias)) echo "• " . $o['ocorrencia'] . "<br>";
            } else { echo "Nada houve a registrar."; }
            ?>
        </div>

        <div class="secao-titulo">V – PASSAGEM DE SERVIÇO</div>
        <div class="conteudo-caixa">
            <?php echo nl2br($row['passagem_servico'] ?: "Sem observações para a passagem."); ?>
        </div>

        <div class="assinatura-espaco">
            <br><br>
            <div style="width: 300px; border-top: 1px solid #000; margin: 0 auto;"></div>
            <span class="bold"><?php echo ($row_chefe['nome'] ?? '____________________') . " - " . ($row_chefe['sigla'] ?? ''); ?></span><br>
            <span>Chefe de Operações</span>
        </div>

    </div>
</body>
</html>
<?php
$html = ob_get_clean();

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// --- SCRIPT DE NUMERAÇÃO "Página X de Y" ---
// O canvas permite desenhar diretamente no PDF após a renderização
$canvas = $dompdf->getCanvas();
$font = $dompdf->getFontMetrics()->get_font("Helvetica", "normal");
$size = 9;
$color = array(0.3, 0.3, 0.3); // Cinza escuro
$text = "Página {PAGE_NUM} de {PAGE_COUNT}";

// get_width / 2 (para centralizar aproximadamente) ou um valor fixo como 500 para direita
$canvas->page_text(480, 795, $text, $font, $size, $color);

// Saída para o navegador
$dompdf->stream("Livro_de_Parte_".$id_livro.".pdf", array("Attachment" => false));
?>