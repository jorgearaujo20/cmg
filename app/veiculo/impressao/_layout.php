<?php
// =============================================================================
// Layout compartilhado dos PDFs de app/veiculo/impressao (dompdf 2.x)
// Somente apresentação: cabeçalho institucional, estilos, rodapé e paginação.
// Obs.: dompdf não suporta flex/grid → layout feito com tabelas.
// =============================================================================

use Dompdf\Dompdf;
use Dompdf\Options;

/** Escapa texto para HTML. */
function pdf_e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Valor ou travessão quando vazio. */
function pdf_v($valor): string
{
    $v = trim((string) ($valor ?? ''));
    return ($v === '' || $v === '0') ? '<span class="muted">—</span>' : pdf_e($v);
}

/** Brasão em JPEG embutido (PNG com transparência exige a extensão GD). */
function pdf_logo(): string
{
    $arquivo = __DIR__ . '/../../../assets/img/cmg_brasao_print.jpg';
    return is_file($arquivo) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($arquivo)) : '';
}

/** Folha de estilos dos relatórios (paleta do brasão). */
function pdf_css(): string
{
    return '<style>
        @page { margin: 110px 36px 60px 36px; }
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 10px; color: #1f2937; margin: 0; }

        /* Cabeçalho e rodapé repetidos em todas as páginas */
        #pdf-header { position: fixed; top: -90px; left: 0; right: 0; height: 78px; }
        #pdf-header table { width: 100%; border-collapse: collapse; }
        #pdf-header td { border: none; padding: 0; vertical-align: middle; }
        #pdf-header .logo { width: 62px; }
        #pdf-header .logo img { width: 54px; height: 54px; }
        #pdf-header .org { font-size: 8.5px; font-weight: bold; letter-spacing: 1.2px; text-transform: uppercase; color: #9a6b00; }
        #pdf-header .dep { font-size: 10px; color: #475569; margin-top: 1px; }
        #pdf-header .titulo { font-size: 15px; font-weight: bold; color: #0b0b0c; margin-top: 4px; letter-spacing: .2px; }
        #pdf-header .meta { text-align: right; font-size: 8.5px; color: #64748b; line-height: 1.5; }
        #pdf-header .regua { height: 3px; background: #f5b400; margin-top: 8px; }

        #pdf-footer { position: fixed; bottom: -42px; left: 0; right: 0; height: 24px; border-top: 1px solid #e2e8f0; padding-top: 6px; font-size: 8px; color: #94a3b8; }

        /* Seções */
        .secao { margin-bottom: 16px; page-break-inside: auto; }
        .secao-titulo { font-size: 9px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #0b0b0c;
                        border-left: 3px solid #f5b400; padding: 2px 0 2px 7px; margin-bottom: 7px; }
        .muted { color: #94a3b8; }

        /* Destaque do veículo */
        .destaque { width: 100%; border-collapse: collapse; background: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 16px; }
        .destaque td { padding: 10px 12px; border: none; vertical-align: middle; }
        .placa { display: inline-block; font-size: 15px; font-weight: bold; letter-spacing: 2px; color: #0b0b0c;
                 border: 1.5px solid #0b0b0c; border-top: 5px solid #1f35b5; padding: 1px 8px 2px; background: #fff; }
        .modelo { font-size: 11px; font-weight: bold; color: #334155; text-transform: uppercase; }
        .selo { display: inline-block; font-size: 8px; font-weight: bold; letter-spacing: .5px; text-transform: uppercase; padding: 3px 8px; }
        .selo-ok   { background: #ecfdf3; color: #15803d; }
        .selo-warn { background: #fef6dc; color: #9a6b00; }
        .selo-off  { background: #f1f5f9; color: #64748b; }
        .selo-err  { background: #fdecec; color: #c8161d; }

        /* Grade de campos (rótulo/valor) */
        .campos { width: 100%; border-collapse: collapse; }
        .campos td { padding: 6px 8px; border: 1px solid #e2e8f0; vertical-align: top; width: 25%; }
        .campos .rotulo { display: block; font-size: 7.5px; font-weight: bold; letter-spacing: .6px; text-transform: uppercase; color: #64748b; margin-bottom: 2px; }
        .campos .valor { font-size: 10px; font-weight: bold; color: #0f172a; }

        /* Tabelas de dados */
        .tabela { width: 100%; border-collapse: collapse; }
        .tabela th { background: #f1f5f9; color: #475569; font-size: 7.5px; font-weight: bold; letter-spacing: .6px; text-transform: uppercase;
                     text-align: left; padding: 6px 7px; border-bottom: 1.5px solid #cbd5e1; }
        .tabela td { padding: 5px 7px; border-bottom: 1px solid #e2e8f0; font-size: 9px; vertical-align: top; }
        .tabela tr.par td { background: #fafbfc; }
        .tabela .num { text-align: right; white-space: nowrap; }
        .tabela .centro { text-align: center; }
        .tabela .aberto { color: #9a6b00; font-weight: bold; }
        .tabela tfoot td { border-top: 1.5px solid #cbd5e1; border-bottom: none; font-weight: bold; background: #f8fafc; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }

        .total { font-size: 13px; font-weight: bold; color: #0b0b0c; }
        .aviso { background: #fdecec; border-left: 3px solid #c8161d; padding: 7px 10px; color: #7f1d1d; font-size: 9px; margin-bottom: 8px; }

        /* Assinatura */
        .assinatura { margin-top: 48px; width: 100%; border-collapse: collapse; page-break-inside: avoid; }
        .assinatura td { border: none; text-align: center; padding: 0 20px; vertical-align: top; }
        .assinatura .linha { border-top: 1px solid #0b0b0c; padding-top: 5px; font-size: 9.5px; font-weight: bold; color: #0b0b0c; }
        .assinatura .cargo { font-size: 8.5px; color: #475569; font-weight: normal; }
    </style>';
}

/** Cabeçalho e rodapé fixos (repetidos em cada página). */
function pdf_cabecalho(string $titulo, string $referencia = ''): string
{
    $logo = pdf_logo();
    return '
    <div id="pdf-header">
        <table>
            <tr>
                <td class="logo">' . ($logo ? '<img src="' . $logo . '" alt="">' : '') . '</td>
                <td>
                    <div class="org">Casa Militar do Governador</div>
                    <div class="dep">Diretoria de Transportes · DIRTRANS</div>
                    <div class="titulo">' . pdf_e($titulo) . '</div>
                </td>
                <td class="meta">
                    ' . ($referencia !== '' ? '<strong style="color:#0b0b0c;">' . pdf_e($referencia) . '</strong><br>' : '') . '
                    Emitido em ' . date('d/m/Y \à\s H:i') . '
                </td>
            </tr>
        </table>
        <div class="regua"></div>
    </div>
    <div id="pdf-footer">Sistema CMG · Diretoria de Transportes — documento gerado automaticamente</div>';
}

/** Monta o documento HTML completo. */
function pdf_documento(string $titulo, string $referencia, string $conteudo): string
{
    return '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>' . pdf_e($titulo) . '</title>' . pdf_css() . '</head>
            <body>' . pdf_cabecalho($titulo, $referencia) . '<main>' . $conteudo . '</main></body></html>';
}

/** Renderiza e envia o PDF ao navegador (inline), com "Página X de Y". */
function pdf_enviar(string $html, string $nomeArquivo, string $orientacao = 'portrait'): void
{
    $options = new Options();
    $options->set('defaultFont', 'Helvetica');
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', false);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', $orientacao);
    $dompdf->render();

    // Numeração de páginas no canto inferior direito
    $canvas = $dompdf->getCanvas();
    $fonte  = $dompdf->getFontMetrics()->getFont('Helvetica');
    $x = $orientacao === 'landscape' ? 760 : 515;
    $y = $orientacao === 'landscape' ? 568 : 815;
    $canvas->page_text($x, $y, 'Página {PAGE_NUM} de {PAGE_COUNT}', $fonte, 7, [0.58, 0.64, 0.72]);

    $dompdf->stream($nomeArquivo, ['Attachment' => false]);
}

/** Selo de status do cadastro (Ativo/Inativo). */
function pdf_selo_status($idStatus, $nome = null): string
{
    $ativo = (int) $idStatus === 1;
    return '<span class="selo ' . ($ativo ? 'selo-ok' : 'selo-off') . '">' . pdf_e($nome ?: ($ativo ? 'Ativo' : 'Inativo')) . '</span>';
}

/** Bloco de destaque: placa, modelo e selo. */
function pdf_destaque(array $v, string $seloHtml = ''): string
{
    return '
    <table class="destaque">
        <tr>
            <td style="width:150px;"><span class="placa">' . pdf_e($v['placa'] ?? '') . '</span></td>
            <td><div class="modelo">' . pdf_e($v['modelo'] ?? '') . '</div></td>
            <td style="text-align:right;">' . $seloHtml . '</td>
        </tr>
    </table>';
}

/** Grade com os dados cadastrais do veículo (4 colunas). */
function pdf_campos(array $pares): string
{
    $html = '<table class="campos">';
    foreach (array_chunk($pares, 4, true) as $linha) {
        $html .= '<tr>';
        foreach ($linha as $rotulo => $valorHtml) {
            $html .= '<td><span class="rotulo">' . pdf_e($rotulo) . '</span><span class="valor">' . $valorHtml . '</span></td>';
        }
        for ($i = count($linha); $i < 4; $i++) $html .= '<td></td>';
        $html .= '</tr>';
    }
    return $html . '</table>';
}
