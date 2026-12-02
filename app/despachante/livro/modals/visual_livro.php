<style>
    /* Estilos Customizados para o Modal "App Moderno" */
    .modal-moderno .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }
    .modal-moderno .modal-header {
        border-bottom: none;
        padding: 20px 25px 5px;
    }
    .modal-moderno .modal-title {
        font-weight: 700;
        color: #2d3748;
        font-size: 1.2rem;
    }
    /* Banner de Data */
    .date-banner {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        border-radius: 12px;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(30, 60, 114, 0.3);
    }
    .date-banner h4 { margin: 0; font-weight: 700; font-size: 1.1rem; }
    .date-banner span { opacity: 0.9; font-size: 0.9rem; }
    
    /* Cartões das Seções */
    .section-card {
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .section-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.05);
    }
    .section-header {
        display: flex;
        align-items: center;
        border-bottom: 1px solid #edf2f7;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    .icon-box {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 14px;
    }
    .section-title-text {
        font-size: 0.95rem;
        font-weight: 700;
        color: #4a5568;
        margin: 0;
        letter-spacing: 0.5px;
    }
    
    /* Listas injetadas via JS */
    .list-custom {
        list-style: none;
        padding: 0;
        margin: 0;
        color: #4a5568;
    }
    .list-custom li { padding: 5px 0; border-bottom: 1px dashed #edf2f7; }
    .list-custom li:last-child { border-bottom: none; }

    /* Botões de Adicionar "Estilo App" */
    .btn-add-app {
        display: inline-flex;
        align-items: center;
        background: #f7fafc;
        border: 1px dashed #cbd5e0;
        color: #4a5568;
        border-radius: 8px;
        font-weight: 600;
        padding: 8px 15px;
        font-size: 0.85rem;
        transition: all 0.2s;
        text-decoration: none !important;
        margin-top: 10px;
    }
    .btn-add-app:hover {
        background: #ebf4ff;
        border-color: #3182ce;
        color: #3182ce;
    }
    
    /* Footer do Modal */
    .modal-moderno .modal-footer {
        border-top: 1px solid #edf2f7;
        padding: 15px 25px;
        background: #f8fafc;
        border-radius: 0 0 16px 16px;
    }
</style>

<div class="modal fade modal-moderno" id="visualizarLivroModal" tabindex="-1" role="dialog" aria-labelledby="visualizarLivroTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarLivroTitle">Detalhes do Livro de Serviço</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body" style="font-size:13px; color: #4a5568; padding: 20px 25px;">
                <input type="hidden" id="id-livro-modal-visual">
                
                <div class="date-banner">
                    <div>
                        <span class="text-uppercase" style="letter-spacing: 1px;"><i class="fas fa-calendar-day mr-1"></i> Data do Serviço</span>
                        <h4 class="mt-1 mb-0" id="data-head"></h4>
                    </div>
                    <div class="text-right">
                        <span><i class="fas fa-clock mr-1"></i> Turno</span>
                        <h5 class="mb-0 mt-1" style="font-weight: 600;">07h às 07h</h5>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-header">
                        <div class="icon-box" style="background: #e6fffa; color: #38b2ac;"><i class="fas fa-users"></i></div>
                        <h5 class="section-title-text">I - PESSOAL DE SERVIÇO (OPERAÇÃO)</h5>
                    </div>
                    <ul id="efetivo" class="list-custom"></ul>
                    <a href="#" class="btn-add-app btn-acao-visual d-none" id="btn-add-efetivo-modal-visual">
                        <i class="fas fa-plus mr-2"></i> Adicionar Pessoal
                    </a>
                </div>

                <div class="section-card">
                    <div class="section-header">
                        <div class="icon-box" style="background: #ebf8ff; color: #3182ce;"><i class="fas fa-box-open"></i></div>
                        <h5 class="section-title-text">II - MATERIAL A CARGO</h5>
                    </div>
                    <ul id="material" class="list-custom"></ul>
                    <a href="#" class="btn-add-app btn-acao-visual d-none" id="btn-add-material-modal-visual">
                        <i class="fas fa-plus mr-2"></i> Adicionar Material
                    </a>
                </div>

                <div class="section-card">
                    <div class="section-header">
                        <div class="icon-box" style="background: #fffff0; color: #d69e2e;"><i class="fas fa-car"></i></div>
                        <h5 class="section-title-text">III - FROTA DE VEÍCULOS</h5>
                    </div>
                    <ul id="frota" class="list-custom"></ul>
                </div>

                <div class="section-card">
                    <div class="section-header">
                        <div class="icon-box" style="background: #fff5f5; color: #e53e3e;"><i class="fas fa-exclamation-circle"></i></div>
                        <h5 class="section-title-text">IV - OCORRÊNCIAS</h5>
                    </div>
                    <p class="text-muted mb-2">Informo a V.S.ª que:</p>
                    <ul id="ocorrencia" class="list-custom"></ul>
                    <a href="#" class="btn-add-app btn-acao-visual d-none" id="btn-add-ocorrencia-modal-visual">
                        <i class="fas fa-plus mr-2"></i> Registrar Ocorrência
                    </a>
                </div>

                <div class="section-card">
                    <div class="section-header">
                        <div class="icon-box" style="background: #faf5ff; color: #805ad5;"><i class="fas fa-exchange-alt"></i></div>
                        <h5 class="section-title-text">V - PASSAGEM DE SERVIÇOS</h5>
                    </div>
                    <div id="passagem-servico" style="background: #f7fafc; border-left: 4px solid #805ad5; padding: 12px 15px; border-radius: 4px; min-height: 50px; color: #2d3748;">
                    </div>
                </div>

                <div class="mt-4 text-right">
                    <div id="registro-assinatura-cmt" style="font-style: italic; font-weight: 600; color: #276749; display: inline-block; padding: 8px 15px; background: #f0fff4; border-radius: 20px;">
                        </div>
                </div>
                
            </div>
            
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div id="btn-assinar-cmt-livro"></div>
                
                <div>
                    <button type="button" class="btn btn-light shadow-sm font-weight-bold mr-2" data-dismiss="modal" style="border-radius: 8px; color: #4a5568;">Fechar</button>
                    <button type="button" class="btn btn-primary shadow-sm font-weight-bold" id="btn-imprimir-livro" style="border-radius: 8px;">
                        <i class="fas fa-print mr-1"></i> Imprimir
                    </button>
                </div>
            </div>
            
        </div>
    </div>
</div>