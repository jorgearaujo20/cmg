<style>
    .sinistro-card { border: none !important; border-radius: 20px !important; box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12) !important; background: #ffffff !important; overflow: hidden; }
    .sinistro-header { background: #ffffff !important; border-bottom: 1px solid #f1f5f9 !important; padding: 18px 24px !important; }
    .sinistro-title { font-size: 16px !important; font-weight: 800 !important; color: #0f172a !important; display: flex; align-items: center; gap: 8px; }
    
    /* A rolagem agora é controlada 100% aqui por CSS Puro, imune ao erro do Bootstrap */
    .sinistro-body { padding: 20px 24px !important; background: #ffffff !important; max-height: 60vh; overflow-y: auto; overflow-x: hidden; }
    
    .sinistro-footer { background: #f8fafc !important; border-top: 1px solid #f1f5f9 !important; padding: 14px 24px !important; }
    
    /* Áreas de Upload Estilizadas (Dropzones) */
    .upload-zone-trigger { display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 12px; cursor: pointer; transition: all 0.2s; box-sizing: border-box; width: 100%; margin-bottom: 4px; }
    .upload-zone-trigger:hover { background-color: #f1f5f9 !important; border-color: #94a3b8 !important; }
    
    /* Box Rígido para Travar a Foto Pequena */
    .preview-image-card-fixed { position: relative; display: inline-block; margin-top: 6px; padding: 2px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; width: 64px !important; height: 49px !important; box-sizing: border-box; }
    .btn-del-floating-fixed { position: absolute; top: -6px; right: -6px; background: #dc2626; color: #fff !important; border: none; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.15); }
    
    .reference-link { display: flex; align-items: center; gap: 8px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; text-decoration: none !important; color: #334155 !important; font-size: 12px; font-weight: 700; transition: all 0.2s; }
    .reference-link:hover { border-color: #ef4444; background: #fef2f2; color: #b91c1c !important; }
    #img-veiculo .preview-image-card,
    #img-veiculo .preview-image-card-fixed {
        width: 64px !important;
        height: 49px !important;
        display: inline-block !important;
        position: relative !important;
        margin-top: 6px !important;
    }
    
    #img-veiculo img {
        width: 60px !important;
        height: 45px !important;
        object-fit: cover !important;
        display: block !important;
        border-radius: 4px !important;
        max-width: none !important; /* Ignora o max-width: 100% do Bootstrap */
    }
    #img-ficha .preview-image-card,
    #img-ficha .preview-image-card-fixed {
        width: 64px !important;
        height: 49px !important;
        display: inline-block !important;
        position: relative !important;
        margin-top: 6px !important;
    }
    
    #img-ficha img {
        width: 60px !important;
        height: 45px !important;
        object-fit: cover !important;
        display: block !important;
        border-radius: 4px !important;
        max-width: none !important; /* Ignora o max-width: 100% do Bootstrap */
    }
</style>

<div class="modal fade" id="cadDescricaoProblemaVeiculoModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="cadDescricaoProblemaVeiculoTitle" aria-hidden="true">
    
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 540px;">
        <div class="modal-content sinistro-card">
            
            <div class="sinistro-header">
                <h5 class="sinistro-title" id="cadDescricaoProblemaVeiculoTitle">
                    <i class="fas fa-file-shield text-danger" style="font-size: 18px;"></i>
                    <span>Documentos Para o Sinistro</span>
                </h5>
                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close" style="font-size: 22px; background: transparent; border: none; outline: none; opacity: 0.4;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="form-descricao-problema" enctype="multipart/form-data" method="POST" autocomplete="off">
                <input type="hidden" name="id_veiculo" id="id_veiculo_sinistro">
                <input type="hidden" name="id_km" id="id_km_sinistro">
                <input type="hidden" name="id_missao_motorista" id="id_missao_motorista">
                <input type="hidden" name="form-descricao-problema" value="1">

                <div class="sinistro-body">
                    
                    <div style="margin-bottom: 16px;">
                        <label style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Anexar CNH <span class="text-danger">*</span></label>
                        <div class="upload-zone-trigger" data-trigger-for="cnh-sinistro">
                            <div style="background: #4f46e5; color: #fff; width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px;"><i class="fas fa-id-card"></i></div>
                            <div><span style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b;">Carregar CNH</span><small style="color: #94a3b8; font-size: 11px;">PDF ou Imagem até 8MB</small></div>
                        </div>
                        <input type="file" name="cnh-sinistro" id="cnh-sinistro" accept=".pdf,.jpg,.png" style="display: none !important;" required>
                        <div id="link-cnh"></div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Anexar OCORRÊNCIA <span class="text-danger">*</span></label>
                        <div class="upload-zone-trigger" data-trigger-for="ocorrencia-sinistro">
                            <div style="background: #0284c7; color: #fff; width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px;"><i class="fas fa-gavel"></i></div>
                            <div><span style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b;">Carregar Ocorrência</span><small style="color: #94a3b8; font-size: 11px;">Boletim TRANSALVADOR ou PRF</small></div>
                        </div>
                        <input type="file" name="ocorrencia-sinistro" id="ocorrencia-sinistro" accept=".pdf,.jpg,.png" style="display: none !important;" required>
                        <div id="link-ocorrencia"></div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Anexar FOTO FICHA SINISTRO <span class="text-danger">*</span></label>
                        <div class="upload-zone-trigger" data-trigger-for="ficha-sinistro">
                            <div style="background: #f59e0b; color: #fff; width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px;"><i class="fas fa-clipboard-list"></i></div>
                            <div><span style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b;">Fotografar Ficha</span><small style="color: #94a3b8; font-size: 11px;">Ficha preenchida pelo Chefe de Operações</small></div>
                        </div>
                        <input type="file" name="ficha-sinistro" capture="environment" id="ficha-sinistro" accept=".pdf,.jpg,.png" style="display: none !important;" required>
                        <div id="img-ficha" style="display: block; width: 100%; box-sizing: border-box;"></div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Anexar FOTO SINISTRO VEÍCULO <span class="text-danger">*</span></label>
                        <div class="upload-zone-trigger" data-trigger-for="foto-veiculo">
                            <div style="background: #ef4444; color: #fff; width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px;"><i class="fas fa-camera"></i></div>
                            <div><span style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b;">Fotografar Avaria da Viatura</span><small style="color: #94a3b8; font-size: 11px;">Foto do componente danificado</small></div>
                        </div>
                        <input type="file" name="foto-veiculo" id="foto-veiculo" accept=".jpg,.png,.jpeg" style="display: none !important;" required>
                        <div id="img-veiculo" style="display: block; width: 100%; box-sizing: border-box;"></div>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 6px;">Modelos de Fichas para Download</label>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                            <a href="FichaSinistroCS.pdf" class="reference-link" target="_blank">
                                <i class="fas fa-file-pdf text-danger"></i> <span>Ficha Sinistro CS.pdf</span>
                            </a>
                            <a href="FichaSinistroLM.pdf" class="reference-link" target="_blank">
                                <i class="fas fa-file-pdf text-danger"></i> <span>Ficha Sinistro LM.pdf</span>
                            </a>
                        </div>
                    </div>

                    <div class="form-group mb-1">
                        <label style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 6px;">Alguma Observação a ser relatada?</label>
                        <textarea class="form-control" name="descricao" placeholder="Relate pormenorizadamente a dinâmica do acidente ou observações de pista aqui..." rows="3" style="border-radius: 10px; border: 1px solid #cbd5e1; padding: 10px; font-size: 12.5px; line-height: 1.4; resize: none;"></textarea>
                    </div>

                </div>
                
                <div class="sinistro-footer d-flex justify-content-end" style="gap: 10px;">
                    <button type="button" class="btn font-weight-bold px-4" data-dismiss="modal" style="background: #e2e8f0; color: #475569; border-radius: 8px; font-size: 12.5px; border: none; height: 38px;">Cancelar</button>
                    <button type="submit" class="btn btn-success font-weight-bold px-4" style="border-radius: 8px; font-size: 12.5px; height: 38px; box-shadow: 0 4px 10px rgba(34,197,94,0.15);">Salvar Ocorrência</button>
                </div>
            </form>
            
        </div>
    </div>
</div>