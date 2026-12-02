<?php

      session_start();
      include_once '../../../../config/config.php';
      include_once '../../../../config/connect.php';
      include_once '../../../../assets/dompdf/vendor/autoload.php';


      use Dompdf\Dompdf;
      use Dompdf\Options;
      
      $options = new Options();
      $options->set('isRemoteEnabled', true);
      $dompdf = new Dompdf($options);
      
      $html = '
      <html>
      <head>
        <style>
          body { font-family: Arial, sans-serif; font-size: 11pt; }
          h2 { text-align: center; margin-bottom: 10px; }
          .section { margin-bottom: 10px; }
          .label { font-weight: bold; width: 150px; display: inline-block; }
          .field { border-bottom: 1px solid #000; display: inline-block; min-width: 200px; }
          .checkbox-label { display: inline-block; margin-right: 15px; }
          .block { border: 1px solid #000; padding: 10px; margin-top: 10px; }
          .footer { margin-top: 20px; font-size: 10pt; }
        </style>
      </head>
      <body>
      
      <h2>FICHA DE ACIDENTES</h2>
      
      <div class="block">
        <div class="section"><span class="label">Data da ocorrência:</span> <span class="field">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
        <div class="section"><span class="label">Hora:</span> <span class="field">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
        <div class="section"><span class="label">Local do sinistro:</span> <span class="field">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
        <div class="section"><span class="label">Cidade:</span> <span class="field">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> <span class="label">Bairro:</span> <span class="field">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
      </div>
      
      <div class="block">
        <div class="section"><span class="label">Placa:</span> <span class="field"></span></div>
        <div class="section"><span class="label">Modelo:</span> <span class="field"></span> <span class="label">Ano:</span> <span class="field"></span></div>
        <div class="section"><span class="label">Nome do Preposto:</span> <span class="field" style="width: 300px;"></span></div>
      </div>
      
      <div class="block">
        <div class="section"><strong>Tipo de sinistro:</strong></div>
        <div class="section">
          <span class="checkbox-label">☐ Atropelamento</span>
          <span class="checkbox-label">☐ Roubo</span>
          <span class="checkbox-label">☐ Furto</span>
          <span class="checkbox-label">☐ Incêndio</span>
          <span class="checkbox-label">☐ Apropriação Indébita</span>
          <span class="checkbox-label">☐ Outros:</span> <span class="field" style="width: 100px;"></span>
        </div>
      </div>
      
      <div class="block">
        <div class="section"><strong>Descrição do sinistro:</strong></div>
        <div class="section" style="border: 1px solid #000; height: 100px;"></div>
      </div>
      
      <div class="block">
        <div class="section"><strong>Delegacia / CPT:</strong> <span class="field" style="width: 300px;"></span></div>
        <div class="section"><strong>Nº do B.O / Protocolo:</strong> <span class="field" style="width: 300px;"></span></div>
      </div>
      
      <div class="block">
        <div class="section"><strong>Habilitado:</strong> ☐ Sim ☐ Não</div>
        <div class="section"><strong>Chaves devolvidas:</strong> ☐ Sim ☐ Não</div>
        <div class="section"><strong>Documentos devolvidos:</strong> ☐ Sim ☐ Não</div>
        <div class="section"><strong>A qual veículo se atribui a culpa:</strong> ☐ Nosso ☐ Terceiro</div>
      </div>
      
      <div class="block">
        <div class="section"><strong>Nome do declarante:</strong> <span class="field" style="width: 250px;"></span></div>
        <div class="section"><strong>Data:</strong> <span class="field" style="width: 150px;"></span></div>
        <div class="section"><strong>Assinatura:</strong> ______________________________________</div>
      </div>
      
      <div class="footer">
        O declarante confirma que as informações acima são verdadeiras e se responsabiliza conforme artigo 299 do Código Penal.
      </div>
      
      </body>
      </html>
      ';
      
      $dompdf->loadHtml($html);
      $dompdf->setPaper('A4', 'portrait');
      $dompdf->render();
      $dompdf->stream('ficha_sinistro.pdf', ['Attachment' => false]);






?>