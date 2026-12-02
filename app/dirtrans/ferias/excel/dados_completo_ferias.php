<?php 

    include_once '../../../../config/config.php';
    include_once '../../../../config/connect.php';

    $ano = $_GET['ano'];
    
    $sql = mysqli_query($conn,"SELECT pf.*,e.id id_efetivo,e.code,e.nome efetivo,pg.sigla,
                                              t.nome reparticao
                                       FROM plano_ferias pf
                                              INNER JOIN efetivos e
                                                    ON e.id = pf.id_efetivo
                                              INNER JOIN posto_grads pg 
                                                    ON e.id_posto_grad = pg.id
                                              INNER JOIN acessos a 
                                                    ON a.efetivo_id = e.id
                                              INNER JOIN telas t
                                                    ON t.id = a.id_tela
                                       WHERE e.id_diretoria = 4 AND pf.ano = '$ano'
                                       ORDER BY pf.ano,pf.setor,e.nome ASC");

    $setores = [1=>'Chefe de Operações',2=>'Vistoriador',3=>'Auxiliar do Chefe de Operações',4=>'Motorista',5=>'Higienizador',6=>'Oficina',7=>'Administração'];

?>

<!DOCTYPE html>
  <html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <title>LISTAR DOS VEÍCULOS</title>
    <head>
  <body>
<?php 

    $arquivo = 'Lista do Plano de Férias.xls';

    $html = '<table>
                    <tr>
                        <th>Setor</th>
                        <th>Ano</th>
                        <th>Matrícula</th>
                        <th>Posto/Grad</th>
                        <th>Nome</th>
                        <th>Situação</th>
                        <th>Dias</th>
                        <th>1° Período</th>
                        <th>2° Período</th>
                        <th>3° Período</th>
                    </tr>
                <tbody>';

    while($row = mysqli_fetch_assoc($sql)){

        $setor = $setores[$row['setor']];
        $periodo = explode(',', str_replace(['[', ']'], '', $row['periodo']));
        $situacao = $row['aprovacao'] == 0 ? 'Aguardando':'Aprovado';

        $html .= '<tr>
                    <td>'.$setor.'</td>
                    <td>'.$row['ano'].'/'.($row['ano'] + 1).'</td>
                    <td>'.$row['code'].'</td>
                    <td>'.$row['sigla'].'</td>
                    <td>'.$row['efetivo'].'</td>
                    <td>'.$situacao.'</td>
                    <td>'.$row['dias'].'</td>
                    <td>'.date('d/m/Y',strtotime($periodo[0])).'</td>
                    <td>'.date('d/m/Y',strtotime($periodo[1])).'</td>
                    <td>'.date('d/m/Y',strtotime($periodo[2])).'</td>
                </tr>';
        
    }

    $html .= '</tbody>
            <table>';

    
    header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    header ("Last-Modified: " . gmdate("D,d M YH:i:s") . " GMT");
    header ("Cache-Control: no-cache, must-revalidate");
    header ("Pragma: no-cache");
    header ("Content-type: application/x-msexcel");
    header ("Content-Disposition: attachment; filename=\"{$arquivo}\"" );
    header ("Content-Description: PHP Generated Data" );
    echo $html;
    exit; ?>

  </body>
</html>