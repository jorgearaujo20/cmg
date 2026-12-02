<?php

/**
 * Subsistema: UI Component — Ficha Técnica e Relato de Avarias de Viaturas
 * Arquivo: modals/visualizar.php
 * Diretrizes: Grid System Isolado, Micro-Badges de Status, Mobile-First.
 */
?>
<style>
    /* Estilos Core do Dossiê de Visualização CMG */
    .dossie-popup-card {
        border: none !important;
        border-radius: 24px !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.15) !important;
        background: #ffffff !important;
        overflow: hidden;
    }

    .dossie-header-pro {
        background-color: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 20px 24px !important;
    }

    .dossie-body-pro {
        padding: 24px !important;
        background-color: #ffffff !important;
    }

    .dossie-footer-pro {
        background-color: #f8fafc !important;
        border-top: 1px solid #f1f5f9 !important;
        padding: 16px 24px !important;
        border-bottom-left-radius: 24px;
        border-bottom-right-radius: 24px;
    }

    /* Grid de Ficha Técnica - Sem quebra horizontal */
    .dossie-meta-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
        margin-bottom: 20px !important;
        text-align: left !important;
        width: 100% !important;
    }

    .dossie-meta-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 10px 14px;
        border-radius: 12px;
        box-sizing: border-box;
        min-width: 0;
    }

    .dossie-meta-label {
        font-size: 10px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
    }

    .dossie-meta-value {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        margin-top: 2px;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Força matriz de fotos de vistoria rigidamente em 2x2 sem quebrar o modal */
    .dossie-gallery-2x2 {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
        width: 100% !important;
        box-sizing: border-box;
    }

    .dossie-gallery-2x2 div,
    .dossie-gallery-2x2 .col-md-6,
    .dossie-gallery-2x2 .col-sm-6,
    .dossie-gallery-2x2 .col-xs-6 {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: none !important;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .dossie-gallery-2x2 img,
    .dossie-gallery-2x2 .thumbnail {
        width: 100% !important;
        height: 95px !important;
        max-height: 95px !important;
        object-fit: cover !important;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02) !important;
    }

    .dossie-gallery-2x2::after,
    .dossie-gallery-2x2::before {
        display: none !important;
        content: none !important;
    }

    /* Estilo de Itens de Check-list (Badges) */
    .checklist-badge-container {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        width: 100%;
        margin-bottom: 15px;
    }

    .checklist-badge-item {
        background: #fdf2f2;
        color: #dc2626;
        font-size: 11px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 8px;
        border: 1px solid #fee2e2;
    }

    /* Área de Relato de Problemas / Collapse */
    .avaria-collapse-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
        border: 1px dashed #cbd5e1;
        padding: 14px;
        border-radius: 14px;
        text-decoration: none !important;
        transition: all 0.2s;
    }

    .avaria-collapse-trigger:hover {
        background: #f4f4f5;
        border-color: #a1a1aa;
    }

    .avaria-form-card {
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02) !important;
        background: #ffffff !important;
        overflow: hidden;
        margin-top: 10px;
    }

    /* Efeito de feedback visual ao passar o mouse ou pressionar o botão no celular */
    #trigger-upload-avaria-pro:active,
    #trigger-upload-avaria-pro:hover {
        background-color: #f1f5f9 !important;
        border-color: #a1a1aa !important;
    }
</style>

<div class="modal fade" id="visualizacaoCargaVeiculoMissaoModal" role="dialog" aria-labelledby="visualizacaoCargaVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width: 630px;">
        <div class="modal-content dossie-popup-card">

            <div class="modal-header dossie-header-pro">
                <h5 class="modal-title modal-title-saas-pro" id="visualizacaoCargaVeiculoMissaoTitle">
                    <i class="fas fa-folder-open" style="color: #4f46e5;"></i>
                    <span>Detalhes da Carga</span>
                </h5>
                <button type="button" class="close text-dark style-none" data-dismiss="modal" aria-label="Close" style="font-size: 24px; background: transparent; border: none; outline: none; opacity: 0.5;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body dossie-body-pro" id="swal2-carguear-scrollable" style="max-height: 62vh; overflow-y: auto; overflow-x: hidden; padding-right: 6px;">

                <div id="detalhe-veiculo" style="width: 100%;"></div>

                <div style="height: 1px; background-color: #f1f5f9; width: 100%; margin: 20px 0 16px 0;"></div>

                <div style="width: 100%;">
                    <a class="avaria-collapse-trigger text-dark" id="link-collapse-avaria" data-toggle="collapse" href="#avaria-problema" role="button" aria-expanded="false">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="background: #fee2e2; color: #ef4444; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                <i class="fas fa-tools"></i>
                            </div>
                            <div>
                                <span style="display: block; font-size: 13px; font-weight: 700; color: #0f172a;">Avarias ou Defeitos Mecânicos?</span>
                                <small style="color: #64748b; font-size: 11px;">Clique aqui para abrir o canal de notificação</small>
                            </div>
                        </div>
                        <i class="fas fa-chevron-down text-muted" style="font-size: 12px;"></i>
                    </a>

                    <div class="collapse" id="avaria-problema">
                        <div class="card avaria-form-card">
                            <div class="card-body p-3 text-left">
                                <form id="form-cad-problema-veiculo">
                                    <input type="hidden" name="id_km_veiculo" id="id_km_veiculo_problema">

                                    <div class="form-group mb-3">
                                        <label style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 6px;">Descrição Detalhada do Problema</label>
                                        <textarea class="form-control" name="report_problem_car" placeholder="Descreva de forma clara e objetiva o defeito mecânico ou avaria detectada..." rows="3" style="border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13px; font-weight: 500; padding: 10px; line-height: 1.4; resize: none;" required></textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Anexar Foto da Avaria</label>
                                        <small class="text-danger d-block mb-3" style="font-size: 11px; font-weight: 500;">Capture ou envie a evidência fotográfica exata da região danificada do veículo.</small>

                                        <div style="display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 14px; padding: 14px; cursor: pointer; transition: all 0.2s; box-sizing: border-box;" id="trigger-upload-avaria-pro">
                                            <div style="background: #ef4444; color: #ffffff; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                                <i class="fas fa-camera"></i>
                                            </div>
                                            <div style="min-width: 0; flex: 1;">
                                                <span id="label-avaria-title-ui" style="display: block; font-size: 13px; font-weight: 700; color: #0f172a;">Fotografar Dano / Lataria</span>
                                                <small id="label-avaria-subtitle-ui" style="color: #64748b; font-size: 11px; display: block;">Toque para abrir a Câmera ou Galeria do aparelho</small>
                                            </div>
                                        </div>

                                        <input type="file" name="foto-avaria" id="foto-avaria" accept="image/*" style="display: none !important;">
                                    </div>

                                    <div id="img-avaria" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; width: 100%; margin-top: 10px; position: relative;"></div>

                                    <div class="text-right mt-2">
                                        <button type="submit" class="btn btn-success font-weight-bold px-3" id="btn-cad-avaria" style="border-radius: 8px; height: 36px; font-size: 12px; box-shadow: 0 4px 12px rgba(34,197,94,0.15);">
                                            <i class="fas fa-paper-plane mr-1"></i> Enviar Notificação
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer dossie-footer-pro">
                <button type="button" class="btn font-weight-bold px-4" data-dismiss="modal" style="background: #e2e8f0; color: #475569; border-radius: 10px; height: 40px; font-size: 13px;">Fechar</button>
            </div>

        </div>
    </div>
</div>