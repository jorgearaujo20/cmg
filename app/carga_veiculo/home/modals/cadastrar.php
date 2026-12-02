<?php
/**
 * Subsistema: UI Component — Painel de Vistoria e Carga de Veículos
 * Arquivo: modals/cadastrar.php
 * Diretrizes: Premium Glassmorphism, Fluid Touch Grids, Mobile-First.
 */
?>
<style>
    /* Design Tokens - Linha CMG Premium Form */
    .modal-content-saas-pro {
        border: none !important;
        border-radius: 24px !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.15) !important;
        background: #ffffff !important;
        overflow: hidden;
    }

    .modal-header-saas-pro {
        background-color: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 20px 24px !important;
    }

    .modal-title-saas-pro {
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-body-saas-pro {
        padding: 24px !important;
        background-color: #ffffff !important;
    }

    .modal-footer-saas-pro {
        background-color: #f8fafc !important;
        border-top: 1px solid #f1f5f9 !important;
        padding: 16px 24px !important;
        border-bottom-left-radius: 24px;
        border-bottom-right-radius: 24px;
    }

    /* Grid de Componentes Operacionais - 2 Colunas Fixas Sem Quebra */
    .inspection-grid-system {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 8px !important;
        width: 100% !important;
    }

    .inspection-item-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.01);
        min-width: 0; /* Evita estouro de texto */
    }

    .inspection-item-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        user-select: none;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        flex: 1;
    }

    /* Custom Switch Premium Slider */
    .saas-switch {
        position: relative;
        display: inline-block;
        width: 38px;
        height: 22px;
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .saas-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .saas-switch-slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #cbd5e1;
        transition: .25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 34px;
    }

    .saas-switch-slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
    }

    .saas-switch input:checked + .saas-switch-slider {
        background-color: #ef4444; /* Vermelho operacional para avaria ativa */
    }

    .saas-switch input:checked + .saas-switch-slider:before {
        transform: translateX(16px);
    }

    /* Cards de Nível de Combustível Touch-ready */
    .fuel-grid-system {
        display: grid !important;
        grid-template-columns: repeat(5, 1fr) !important;
        gap: 6px !important;
        width: 100% !important;
    }

    .fuel-card-wrapper {
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 2px;
        text-align: center;
        cursor: pointer;
        margin-bottom: 0;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }

    .fuel-card-wrapper span {
        font-size: 11px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        white-space: nowrap;
    }

    /* Grid de Preview de Fotos 2x2 */
    .photo-preview-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
        width: 100% !important;
        margin-top: 12px;
    }

    .photo-card-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        background: #ffffff;
    }

    .photo-card-item img {
        width: 100%;
        height: 95px;
        object-fit: cover;
        display: block;
    }

    .photo-delete-btn {
        position: absolute;
        top: 6px;
        right: 6px;
        background: rgba(239, 68, 68, 0.9);
        color: #fff;
        border: none;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        cursor: pointer;
        transition: all 0.2s;
        z-index: 10;
    }

    .photo-delete-btn:hover {
        background: #dc2626;
        transform: scale(1.1);
    }

    .upload-area-disabled {
        background: #e2e8f0 !important;
        border-color: #cbd5e1 !important;
        cursor: not-allowed !important;
    }
</style>

<div class="modal fade" id="cadCargaVeiculoModal" tabindex="-1" role="dialog" aria-labelledby="cadCargaVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width: 630px;">
        <div class="modal-content modal-content-saas-pro">
            
            <div class="modal-header modal-header-saas-pro">
                <h5 class="modal-title modal-title-saas-pro" id="cadCargaVeiculoTitle">
                    <i class="fas fa-clipboard-check" style="color: #4f46e5;"></i>
                    <span>Inspecionar e Carregar Veículo</span>
                </h5>
                <button type="button" class="close text-dark style-none" data-dismiss="modal" aria-label="Close" style="font-size: 24px; background: transparent; border: none; outline: none; opacity: 0.5;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="form-cadastrar-carga-veiculo" method="POST" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" id="cad_id_missao_motorista" name="id_missao_motorista">
                <input type="hidden" name="id_km" id="cad-idkm-checklist">

                <div class="modal-body modal-body-saas-pro" id="swal2-carguear-scrollable" style="max-height: 60vh; overflow-y: auto; overflow-x: hidden; padding-right: 6px;">
                    
                    <div style="background: #fffbeb; border: 1px solid #fef3c7; color: #b45309; padding: 12px 16px; border-radius: 12px; font-size: 12.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-exclamation-triangle" style="font-size: 14px; flex-shrink: 0;"></i>
                        <span><strong>Diretriz de Portaria:</strong> Marque somente os componentes que possuírem alguma alteração ou avaria física.</span>
                    </div>

                    <div style="margin-bottom: 22px;">
                        <label style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Painel de Verificação Preventiva</label>
                        <div class="inspection-grid-system">
                            <?php
                            $itens = [
                                "Bateria", "Borrachas Internas", "Buzina", "Estofamento", "Jantes", 
                                "Lanternas Dianteiras", "Lanternas Traseira", "Limpador de Para-Brisa", 
                                "Limpeza Interna/Externa", "Luz Alta Farol", "Luz Baixa Farol", "Luz de Re", 
                                "Luz Estacionamento", "Luz Freio", "Luz Pisca D/E", "Nível Agua Arrefeicimento", 
                                "Oleo Dir. Hidraulica", "Nivel Oleo Motor", "Nivel Oleo Freio", "Para-Brisa Dianteiro", 
                                "Para-Brisa Traseiro", "Para-Choque D/T", "Pneus", "Portas Malas", 
                                "Retrovisores", "Pintura/Grafismo", "Estepe", "Freio de Mao"
                            ];
                            foreach ($itens as $item): ?>
                                <div class="inspection-item-card">
                                    <span class="inspection-item-label" title="<?= $item; ?>"><?= $item; ?></span>
                                    <label class="saas-switch">
                                        <input type="checkbox" name="verificacao[]" value="<?= $item; ?>">
                                        <span class="saas-switch-slider"></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div style="margin-bottom: 22px;">
                        <label style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Nível de Combustível Corrente <span class="text-danger">*</span></label>
                        <div class="fuel-grid-system">
                            <?php foreach (['Cheio', '1/4', '2/4', '3/4', 'Reserva'] as $c): ?>
                                <label class="fuel-card-wrapper">
                                    <input type="radio" name="combustivel" value="<?= $c; ?>" style="display: none;">
                                    <span><?= $c; ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div style="margin-bottom: 22px;">
                        <label for="obs-carga-text" style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 6px;">Observações da Vistoria</label>
                        <textarea id="obs-carga-text" name="observacao" placeholder="Caso necessário, descreva detalhes sobre as avarias detectadas..." style="width: 100%; min-height: 80px; border-radius: 12px; border: 1px solid #cbd5e1; padding: 12px; font-size: 13px; font-weight: 500; resize: none; line-height: 1.4;"></textarea>
                    </div>

                    <div style="margin-bottom: 5px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0;">Fotos Obrigatórias da Viatura <span class="text-danger">*</span></label>
                            <span id="contador-fotos-premium" style="font-size: 12px; font-weight: 800; color: #ef4444; background: #fef2f2; padding: 2px 8px; border-radius: 6px; border: 1px solid #fca5a5;">0 / 4 Imagens</span>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 14px; padding: 14px; cursor: pointer; transition: all 0.2s;" id="trigger-upload-area-premium">
                            <div id="icon-camera-box-ui" style="background: #4f46e5; color: #ffffff; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div>
                                <span id="label-upload-title-ui" style="display: block; font-size: 13px; font-weight: 700; color: #0f172a;">CLIQUE AQUI PARA ADICIONAR AS FOTOS</span>
                                <small id="label-upload-subtitle-ui" style="color: #64748b; font-size: 11px;">O sistema exige exatamente 4 fotos (Câmera ou Galeria)</small>
                            </div>
                        </div>

                        <input type="file" id="ajax-file-upload-input" accept="image/*" style="display: none;">
                        
                        <div class="photo-preview-grid" id="preview-upload-grid-container">
                            </div>
                    </div>

                    <div id="lista-sinistro" class="mt-3"></div>

                </div>
                
                <div class="modal-footer modal-footer-saas-pro">
                    <button type="button" class="btn font-weight-bold px-4" data-dismiss="modal" style="background: #e2e8f0; color: #475569; border-radius: 10px; height: 42px; font-size: 13px;">Cancelar</button>
                    <button type="submit" class="btn btn-success font-weight-bold px-4 d-none" id="btn-salvar-checklist" style="border-radius: 10px; height: 42px; font-size: 13px; box-shadow: 0 4px 12px rgba(34,197,94,0.2);">
                        <i class="fas fa-truck-moving mr-1"></i> Finalizar Checklist
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>