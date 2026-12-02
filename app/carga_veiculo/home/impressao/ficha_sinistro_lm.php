use Dompdf\Dompdf;
use Dompdf\Options;

// Configuração do DomPDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Arial');

$dompdf = new Dompdf($options);

// HTML para o PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ficha de Ocorrências - LM Mobilidade</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 30px; }
        .subtitle { font-size: 16px; font-weight: bold; margin: 15px 0 10px 0; }
        .section { margin-bottom: 20px; }
        .section-border { border: 1px solid #000; padding: 10px; margin-bottom: 15px; }
        .two-columns { display: flex; justify-content: space-between; }
        .column { width: 48%; }
        .field { margin-bottom: 8px; }
        .field-label { font-weight: bold; display: inline-block; width: 120px; }
        .signature-line { border-top: 1px solid #000; width: 300px; margin-top: 50px; }
        .footer { text-align: center; margin-top: 50px; font-size: 12px; }
        .checkbox { margin-right: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size: 20px; font-weight: bold;">veículo LM</div>
        <div style="font-style: italic; margin: 10px 0;">HÁ QUEM ATRIBUIU A CULPABILIDADE?</div>
    </div>

    <div class="two-columns">
        <div class="field">
            <span class="field-label">Data:</span> ____________________
        </div>
        <div class="field">
            <span class="field-label">Cliente:</span> ____________________
        </div>
    </div>

    <div class="title">FICHA DE OCORRÊNCIAS - LM MOBILIDADE</div>

    <div class="field">
        <span class="field-label">Cidade:</span> ____________________
    </div>

    <div class="section">
        <div class="subtitle">DADOS DO MOTORISTA / USUÁRIO</div>
        <div class="section-border">
            <div class="field">
                <span class="field-label">Nome do Condutor:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">CNH:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">CPF:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">TELEFONE:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">E-MAIL:</span> ____________________
            </div>
        </div>
    </div>

    <div class="section">
        <div class="subtitle">DADOS DO VEÍCULO - LM MOBILIDADE</div>
        <div class="section-border">
            <div class="field">
                <span class="field-label">Placa:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">Modelo:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">KM Atual:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">Renavam:</span> ____________________
            </div>
        </div>
    </div>

    <div class="section">
        <div class="subtitle">DADOS DA OCORRÊNCIA</div>
        <div class="section-border">
            <div class="two-columns">
                <div class="field">
                    <span class="field-label">Data:</span> ____________________
                </div>
                <div class="field">
                    <span class="field-label">Hora:</span> ____________________
                </div>
            </div>
            <div class="field">
                <span class="field-label">Local:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">DESCRIÇÃO DA OCORRÊNCIA:</span><br><br><br><br><br>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="subtitle">HÁ TERCEIROS ENVOLVIDOS?</div>
        <div style="margin-left: 20px;">
            <span><input type="checkbox" class="checkbox"> Sim</span>
            <span style="margin-left: 20px;"><input type="checkbox" class="checkbox"> Não</span>
        </div>
    </div>

    <div class="section">
        <div class="subtitle">DADOS DO MOTORISTA / USUÁRIO - VEICULO TERCEIRO</div>
        <div class="section-border">
            <div class="field">
                <span class="field-label">Nome:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">Endereço:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">CPF:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">RG:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">Possui seguro?</span> 
                <span><input type="checkbox" class="checkbox"> Não</span>
                <span><input type="checkbox" class="checkbox"> Sim / Seguradora ____________________</span>
            </div>
            <div class="field">
                <span class="field-label">Nº do sinistro:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">Contatos (Celular e Fixo):</span> ____________________
            </div>
        </div>
    </div>

    <div class="section">
        <div class="subtitle">DADOS DO VEÍCULO TERCEIRO</div>
        <div class="section-border">
            <div class="field">
                <span class="field-label">Placa:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">Modelo:</span> ____________________
            </div>
            <div class="field">
                <span class="field-label">Renavam:</span> ____________________
            </div>
        </div>
    </div>

    <div class="section">
        <div class="subtitle">DANOS CAUSADOS AOS VEICULOS</div>
        <div class="two-columns">
            <div class="column">
                <div style="font-weight: bold; margin-bottom: 10px;">LM</div>
                <div style="height: 150px; border: 1px solid #000;"></div>
            </div>
            <div class="column">
                <div style="font-weight: bold; margin-bottom: 10px;">TERCEIRO</div>
                <div style="height: 150px; border: 1px solid #000;"></div>
            </div>
        </div>
    </div>

    <div class="section">
        <div style="margin-bottom: 15px;">
            <span><input type="checkbox" class="checkbox"> USUÁRIO VEÍCULO LM</span>
            <span style="margin-left: 20px;"><input type="checkbox" class="checkbox"> TERCEIRO</span>
        </div>
        <div class="field">
            <span class="field-label">NOME / ASSINATURA DO USUÁRIO:</span>
            <div class="signature-line"></div>
        </div>
    </div>

    <div class="footer">
        Soluções de Mobilidade
    </div>
</body>
</html>';

// Carrega o HTML no DomPDF
$dompdf->loadHtml($html);

// Define o tamanho e orientação do papel
$dompdf->setPaper('A4', 'portrait');

// Renderiza o PDF
$dompdf->render();

// Saída do PDF para o navegador
$dompdf->stream("ficha_sinistro_lm.pdf", array("Attachment" => false));