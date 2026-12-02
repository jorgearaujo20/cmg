<style>
    /* Tipografia e Base do Modal */
    .modal-carga-lux .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        font-family: 'Inter', system-ui, sans-serif;
    }
    
    .modal-carga-lux .modal-header {
        background-color: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 24px 30px;
        border-radius: 16px 16px 0 0;
    }

    .modal-carga-lux .modal-title {
        font-weight: 800;
        color: #0f172a;
        font-size: 1.25rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .modal-carga-lux .modal-body {
        padding: 30px;
        background-color: #f8fafc;
        font-size: 13px;
    }

    /* Cards Elegantes (Sem fundo cinza pesado) */
    .lux-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.01), 0 1px 2px -1px rgba(0, 0, 0, 0.01);
    }

    .lux-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .lux-title i { color: #3b82f6; }

    /* Novo Grid de Informações: Linhas sutis, sem caixas sufocantes */
    .lux-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .lux-info-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding-left: 14px;
        border-left: 3px solid #e2e8f0;
        transition: border-color 0.2s ease;
    }
    .lux-info-item:hover { border-left-color: #3b82f6; }

    .lux-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .lux-value {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    /* Checklist Limpo (Sem Badges misturadas) */
    .lux-checklist {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 12px;
    }
    .lux-check-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #334155;
        font-weight: 500;
    }
    .lux-check-item i { color: #10b981; font-size: 14px; }

    /* Galeria de Fotos */
    .lux-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
    }
    .lux-gallery img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .lux-gallery img:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        border-color: #94a3b8;
    }

    /* Formulários e Textareas */
    .lux-textarea {
        width: 100%;
        background-color: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 16px;
        font-size: 13px;
        color: #1e293b;
        line-height: 1.5;
        transition: all 0.2s ease;
    }
    .lux-textarea:focus {
        background-color: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        outline: none;
    }

    /* Área de Upload (Dropzone) */
    .lux-upload {
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        background-color: #f8fafc;
        transition: all 0.2s;
    }
    .lux-upload:hover { border-color: #3b82f6; background-color: #eff6ff; }
</style>

<div class="modal fade modal-carga-lux" id="visualizacaoCargaVeiculoMissaoModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title">
                    <div style="background: #eff6ff; padding: 10px; border-radius: 10px;">
                        <i class="fas fa-file-signature text-primary"></i>
                    </div>
                    Detalhes do Veículo
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="padding: 1rem 1.5rem;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body">
                <div id="detalhe-veiculo-1"></div>

                <div class="lux-card">
                    <div class="lux-title"><i class="fas fa-camera-retro"></i> Fotos da Saída</div>
                    <div id="aniimated-thumbnials" class="lux-gallery">
                        <a id="link-foto-0"><img id="img-0" alt="Foto 1"></a>
                        <a id="link-foto-1"><img id="img-1" alt="Foto 2"></a>
                        <a id="link-foto-2"><img id="img-2" alt="Foto 3"></a>
                        <a id="link-foto-3"><img id="img-3" alt="Foto 4"></a>
                    </div>
                </div>

                <div id="detalhe-veiculo-2"></div>

                <div class="row mt-4">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="lux-card" style="height: 100%; border-top: 4px solid #f59e0b;">
                            <div class="lux-title"><i class="fas fa-steering-wheel" style="color: #f59e0b;"></i> Relato do Motorista</div>
                            <p class="text-muted mb-2" style="font-size: 11px;">PROBLEMAS OU AVARIAS IDENTIFICADAS NO PERCURSO</p>
                            <textarea class="lux-textarea" id="textarea-relato-motorista" rows="4" readonly></textarea>
                            
                            <div id="container-img-avaria" style="display: none; margin-top: 15px;">
                                <div class="lux-label mb-2"><i class="fas fa-camera"></i> Registro Fotográfico da Avaria</div>
                                <a href="#" id="link-img-avaria" target="_blank">
                                    <img id="img-avaria-motorista" src="" alt="Avaria Motorista" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s;">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="lux-card" style="height: 100%; border-top: 4px solid #3b82f6;">
                            <div class="lux-title"><i class="fas fa-user-shield" style="color: #3b82f6;"></i> Parecer Técnico do Vistoriador</div>

                            <form id="form-cad-problema-veiculo" enctype="multipart/form-data">
                                <input type="hidden" name="id_km_veiculo" id="id_km_veiculo_problema">

                                <textarea class="lux-textarea mb-3" name="descricao" id="relato-vistoriador" rows="3" placeholder="Insira seu laudo ou observação técnica aqui..." required></textarea>

                                <div class="lux-upload mt-2 mb-3" id="area-upload-vistoriador">
                                    <div class="mb-2" style="font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 0.5px;">
                                        <i class="fas fa-paperclip"></i> ANEXAR FOTO DA AVARIA (OPCIONAL)
                                    </div>

                                    <input type="file" id="input-foto-camera" name="foto_camera" accept="image/*" capture="environment" style="display: none;">
                                    <input type="file" id="input-foto-galeria" name="foto_galeria" accept="image/*" style="display: none;">

                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <button type="button" id="btn-anexar-foto" class="btn btn-sm btn-light border font-weight-bold shadow-sm">
                                            <i class="fas fa-camera text-primary"></i> Selecionar Imagem
                                        </button>
                                        <span id="nome-arquivo-foto" class="text-muted text-truncate ml-2" style="font-size: 12px; max-width: 150px;">Nenhum arquivo</span>
                                    </div>

                                    <div id="preview-foto-container" class="mt-3 mx-auto" style="display: none; position: relative; width: max-content;">
                                        <img id="preview-foto" src="" style="max-height: 100px; border-radius: 8px; border: 2px solid #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                        <button type="button" id="btn-remover-foto" class="btn btn-sm btn-danger shadow" style="position: absolute; top: -10px; right: -10px; border-radius: 50%; width: 26px; height: 26px; padding: 0;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>

                                <div id="container-img-vistoriador" style="display: none; margin-top: 15px; margin-bottom: 15px;">
                                    <div class="lux-label mb-2"><i class="fas fa-camera"></i> Registro Fotográfico da Vistoria</div>
                                    <a href="#" id="link-img-vistoriador" target="_blank">
                                        <img id="img-parecer-vistoriador" src="" alt="Foto Vistoria" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s;">
                                    </a>
                                </div>

                                <div class="mt-2 mb-3 text-primary font-weight-bold" id="descricao-vistoriador" style="font-size: 12px;"></div>

                                <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm font-weight-bold" id="btn-cad-avaria-vistoriador" style="border-radius: 8px;">
                                    <i class="fas fa-check-circle mr-2"></i> REGISTRAR PARECER
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
            
            <div class="modal-footer" style="background-color: #ffffff; border-top: 1px solid #f1f5f9; padding: 20px 30px;">
                <button type="button" class="btn btn-danger border font-weight-bold px-4" data-dismiss="modal" style="border-radius: 8px;">Fechar Aba</button>
            </div>
            
        </div>
    </div>
</div>