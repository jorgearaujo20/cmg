<style>
    .input-moderno {
        height: 44px; border-radius: 10px !important; border: 1px solid #cbd5e1; background: #f8fafc; font-size: 13px;
    }
    textarea.input-moderno { height: auto; min-height: 80px; padding-top: 10px; }
    .input-moderno:focus { background: #fff; border-color: #27ae60; box-shadow: 0 0 0 3px rgba(39, 174, 96, .15); }
    .midia-secao-titulo {
        font-weight: 700; color: #27ae60; text-transform: uppercase; letter-spacing: .5px; font-size: 11px; margin-bottom: 15px;
    }

    .midia-dropzone {
        position: relative; border: 2px dashed #cbd5e1; border-radius: 14px; background: #f8fafc;
        min-height: 230px; display: flex; align-items: center; justify-content: center; text-align: center;
        cursor: pointer; transition: all .2s ease; overflow: hidden;
    }
    .midia-dropzone:hover, .midia-dropzone.arrastando { border-color: #27ae60; background: rgba(39, 174, 96, .05); }
    .midia-dropzone input[type=file] { display: none; }
    .midia-dropzone .dz-vazio i { font-size: 38px; color: #27ae60; margin-bottom: 10px; }
    .midia-dropzone .dz-vazio h6 { font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .midia-dropzone .dz-vazio p { font-size: 12px; color: #64748b; margin: 0; }
    .midia-dropzone .dz-preview { display: none; width: 100%; height: 100%; position: absolute; inset: 0; background: #0b0f19; }
    .midia-dropzone .dz-preview img, .midia-dropzone .dz-preview video { width: 100%; height: 100%; object-fit: contain; }
    .midia-dropzone.com-arquivo .dz-vazio { visibility: hidden; }
    .midia-dropzone.com-arquivo .dz-preview { display: block; }
    .dz-info {
        position: absolute; left: 10px; right: 10px; bottom: 10px; display: flex; justify-content: space-between; align-items: center;
        background: rgba(15, 23, 42, .78); backdrop-filter: blur(6px); color: #fff; border-radius: 10px; padding: 8px 12px; font-size: 12px;
    }
    .dz-info .dz-nome { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 70%; }
    .dz-trocar { background: #fff; color: #0f172a; border: none; border-radius: 50px; padding: 4px 12px; font-size: 11px; font-weight: 700; }
    .midia-regras { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .midia-regras span { font-size: 11px; font-weight: 600; color: #475569; background: #f1f5f9; border-radius: 50px; padding: 4px 10px; }
    .midia-regras i { color: #27ae60; margin-right: 4px; }

    .midia-ativo-box {
        display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0;
        border-radius: 12px; padding: 12px 16px; background: #fcfdfe;
    }
    .midia-ativo-box strong { font-size: 13px; color: #0f172a; display: block; }
    .midia-ativo-box small { font-size: 11.5px; color: #64748b; }
</style>

<div class="modal fade" id="modalMidia" tabindex="-1" role="dialog" aria-labelledby="modalMidiaLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">

            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 20px 24px; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title" id="modalMidiaLabel" style="font-weight: 700; color: #0f172a; font-size: 18px;">
                    <i class="fas fa-cloud-upload-alt text-success" style="margin-right: 8px;"></i>
                    <span id="modalMidiaTitulo">Nova Mídia</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar" style="outline: none;">
                    <span aria-hidden="true" style="font-size: 24px; color: #94a3b8;">&times;</span>
                </button>
            </div>

            <form id="form-midia" autocomplete="off" enctype="multipart/form-data">
                <input type="hidden" name="id" id="midia-id">
                <div class="modal-body" style="padding: 24px; max-height: 72vh; overflow-y: auto; font-size: 13px;">
                    <div class="row">
                        <div class="col-lg-6 mb-3 mb-lg-0">
                            <h6 class="midia-secao-titulo">1. Arquivo</h6>
                            <label class="midia-dropzone" id="midia-dropzone" for="midia-arquivo">
                                <input type="file" name="arquivo" id="midia-arquivo" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm">
                                <div class="dz-vazio">
                                    <i class="fas fa-cloud-upload-alt d-block"></i>
                                    <h6>Clique ou arraste o arquivo aqui</h6>
                                    <p>Imagem ou vídeo para o aplicativo do motorista</p>
                                </div>
                                <div class="dz-preview" id="midia-preview"></div>
                            </label>
                            <div class="midia-regras">
                                <span><i class="fas fa-image"></i>JPG, PNG, WEBP até 2MB</span>
                                <span><i class="fas fa-film"></i>MP4, WEBM até 20MB</span>
                            </div>
                            <small class="text-muted mt-2 d-none" id="midia-dica-edicao">
                                <i class="fas fa-info-circle"></i> Selecione um novo arquivo apenas se quiser substituir o atual.
                            </small>
                        </div>

                        <div class="col-lg-6">
                            <h6 class="midia-secao-titulo">2. Informações</h6>
                            <div class="form-group">
                                <label class="font-weight-600 text-muted">Título <span class="text-danger">*</span></label>
                                <input type="text" class="form-control input-moderno" name="titulo" id="midia-titulo" maxlength="150" required placeholder="Ex: Checklist antes de sair com a viatura">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-600 text-muted">Legenda</label>
                                <textarea class="form-control input-moderno" name="legenda" id="midia-legenda" maxlength="500" rows="3" placeholder="Texto exibido junto com a mídia (opcional)"></textarea>
                            </div>

                            <h6 class="midia-secao-titulo mt-4">3. Exibição</h6>
                            <div class="form-row">
                                <div class="form-group col-6">
                                    <label class="font-weight-600 text-muted">Data inicial</label>
                                    <input type="date" class="form-control input-moderno" name="data_inicio" id="midia-data-inicio">
                                </div>
                                <div class="form-group col-6">
                                    <label class="font-weight-600 text-muted">Data final</label>
                                    <input type="date" class="form-control input-moderno" name="data_fim" id="midia-data-fim">
                                </div>
                            </div>
                            <small class="text-muted d-block" style="margin-top:-8px;margin-bottom:14px;">Deixe em branco para exibir sem limite de período.</small>

                            <div class="form-row align-items-center">
                                <div class="form-group col-4">
                                    <label class="font-weight-600 text-muted">Ordem</label>
                                    <input type="number" class="form-control input-moderno" name="ordem" id="midia-ordem" value="0" min="0" step="1">
                                </div>
                                <div class="form-group col-8">
                                    <label class="font-weight-600 text-muted">&nbsp;</label>
                                    <div class="midia-ativo-box">
                                        <div>
                                            <strong>Ativa</strong>
                                            <small>Exibir no aplicativo</small>
                                        </div>
                                        <label class="midia-switch mb-0">
                                            <input type="checkbox" name="ativo" id="midia-ativo" value="1" checked>
                                            <span class="midia-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 16px 24px;">
                    <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 50px; padding: 10px 22px; font-weight: 600;">Cancelar</button>
                    <button type="submit" class="btn btn-success btn-acao-novo" id="btn-salvar-midia">
                        <i class="fas fa-save"></i> <span>Salvar Mídia</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
