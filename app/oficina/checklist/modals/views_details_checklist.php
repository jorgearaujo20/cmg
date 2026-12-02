<style>
    .Modal-Checklist-Premium .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        background: #f8fafc;
        /* Canvas sutil de fundo */
    }

    .Modal-Checklist-Premium .modal-header {
        border-bottom: 1px solid #e2e8f0;
        padding: 22px 28px;
        background: #ffffff;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    }

    .Modal-Checklist-Premium .modal-title {
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.4px;
        font-size: 16px;
    }

    .Modal-Checklist-Premium .close-premium {
        background: #f1f5f9;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        color: #64748b;
    }

    .Modal-Checklist-Premium .close-premium:hover {
        background: #e2e8f0;
        color: #0f172a;
        transform: scale(0.96);
    }

    /* Painéis de Segmentação do Conteúdo */
    .Panel-Section-Header-UI {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .Panel-Section-Header-UI i {
        color: #6366f1;
    }

    .Data-Details-Wrapper {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }

    /* Grid Moderno de Imagens / Evidências Fotográficas */
    .Gallery-Grid-Premium {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    @media (min-width: 768px) {
        .Gallery-Grid-Premium {
            grid-template-columns: repeat(4, 1fr);
            /* 4 fotos em linha no Desktop */
        }
    }

    .Gallery-Item-Premium {
        display: block;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 6px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .Gallery-Item-Premium:hover {
        transform: translateY(-4px);
        border-color: #cbd5e1;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }

    .Gallery-Item-Premium img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        /* Evita que a foto fique distorcida */
        border-radius: 8px;
    }

    .Modal-Checklist-Premium .modal-footer {
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 18px 28px;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
    }
</style>

<div class="modal fade Modal-Checklist-Premium" id="viewsDetailsMissaoModal" tabindex="-1" role="dialog" aria-labelledby="viewsDetailsMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">

            <div class="modal-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <h5 class="modal-title" id="viewsDetailsMissaoTitle">
                        <i class="fas fa-clipboard-check text-muted" style="margin-right: 8px;"></i>Dossiê de Inspeção — Detalhes do Checklist
                    </h5>
                </div>
                <button type="button" class="close-premium" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="container-fluid p-0">

                    <div class="row">
                        <div class="col-12">
                            <div class="Panel-Section-Header-UI">
                                <i class="fas fa-align-left"></i> Relatório de Conformidade Geral
                            </div>
                            <div class="Data-Details-Wrapper shadow-sm data-details">
                                <div class="form-row">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="Panel-Section-Header-UI">
                                <i class="fas fa-camera"></i> Evidências Fotográficas do Ativo
                            </div>

                            <div id="animated-thumbnails" class="Gallery-Grid-Premium">

                                <div class="col-grid-item">
                                    <a href="#" data-src="" data-sub-html="Painel Frontal / Odômetro" id="link-foto-0" class="Gallery-Item-Premium">
                                        <img id="img-0" alt="Evidência 01" src="assets/img/image-placeholder.png">
                                    </a>
                                </div>

                                <div class="col-grid-item">
                                    <a href="#" data-src="" data-sub-html="Lateral Direita / Conservação" id="link-foto-1" class="Gallery-Item-Premium">
                                        <img id="img-1" alt="Evidência 02" src="assets/img/image-placeholder.png">
                                    </a>
                                </div>

                                <div class="col-grid-item">
                                    <a href="#" data-src="" data-sub-html="Lateral Esquerda / Conservação" id="link-foto-2" class="Gallery-Item-Premium">
                                        <img id="img-2" alt="Evidência 03" src="assets/img/image-placeholder.png">
                                    </a>
                                </div>

                                <div class="col-grid-item">
                                    <a href="#" data-src="" data-sub-html="Traseira / Pneus e Lanternas" id="link-foto-3" class="Gallery-Item-Premium">
                                        <img id="img-3" alt="Evidência 04" src="assets/img/image-placeholder.png">
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary px-4 font-weight-bold" data-dismiss="modal" style="border-radius: 8px; font-size: 13px;">
                    <i class="fas fa-times mr-1"></i> Fechar Dossiê
                </button>
            </div>

        </div>
    </div>
</div>