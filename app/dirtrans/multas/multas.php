<style>
    .secao-dashboard-moderno {
        background: #f8fafc;
        padding: 20px 0;
    }
    .card-painel-central {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 25px rgba(15, 23, 42, 0.03);
        overflow: hidden;
    }
    .cabecalho-fluxo-moderno {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 24px 30px;
    }
    .caixa-pesquisa-moderna {
        position: relative;
        max-width: 380px;
        width: 100%;
    }
    .caixa-pesquisa-moderna input {
        height: 44px;
        border-radius: 50px !important;
        border: 1px solid #cbd5e1;
        padding-left: 45px;
        font-size: 13px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    .caixa-pesquisa-moderna input:focus {
        background: #ffffff;
        border-color: #27ae60;
        box-shadow: 0 0 0 4px rgba(39, 174, 96, 0.12);
    }
    .caixa-pesquisa-moderna .icone-busca {
        position: absolute;
        left: 18px;
        top: 14px;
        color: #94a3b8;
        font-size: 14px;
        z-index: 5;
    }
    .btn-acao-novo {
        background: #27ae60 !important;
        color: #ffffff !important;
        border: none;
        padding: 0 24px;
        height: 44px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }
    .btn-acao-novo:hover {
        background: #219653 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(39, 174, 96, 0.25);
    }
    .tabela-dashboard {
        margin-bottom: 0;
    }
    .tabela-dashboard thead th {
        background: #f8fafc !important;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 16px 20px !important;
        border-bottom: 2px solid #edf2f7 !important;
    }
    .tabela-dashboard tbody tr td {
        padding: 16px 20px !important;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }
    .tabela-dashboard tbody tr:hover {
        background-color: #f8fafc !important;
    }
    .btn-modern-action {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-weight: 700;
        font-size: 11px;
        padding: 8px 16px;
        border-radius: 6px;
        transition: all 0.2s;
    }
    .btn-modern-action:hover {
        background: #1e293b;
        color: #ffffff;
        border-color: #1e293b;
    }
    .bg-soft-info {
        background-color: rgba(14, 165, 233, 0.1) !important;
        color: #0369a1 !important;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }
    .loading {
        border: 3px solid #f3f3f3;
        border-radius: 50%;
        border-top: 3px solid #27ae60;
        width: 30px;
        height: 30px;
        animation: spin 1s linear infinite;
        margin: 20px auto;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<section class="section secao-dashboard-moderno animate__animated animate__fadeIn">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-painel-central">
                    
                    <div class="cabecalho-fluxo-moderno">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            
                            <div class="caixa-pesquisa-moderna">
                                <i class="fas fa-search icone-busca"></i>
                                <input class="form-control" type="text" placeholder="Pesquisar por condutor ou empresa autuada..." aria-label="Search" id="pesquisa-multas" autocomplete="off">
                            </div>
                            
                            <button class="btn btn-success btn-acao-novo" type="button" id="cadastro-multas">        
                                <i class="fas fa-plus"></i> Nova Multa                 
                            </button>                                    
                        </div>
                    </div>

                    <div class="card-body style-grid-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="table table-hover tabela-dashboard">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 22%;">Empresa</th>
                                        <th scope="col" style="width: 13%;">Chegada NAI</th>
                                        <th scope="col" style="width: 15%;">Documento</th>
                                        <th scope="col" style="width: 18%;">Veículo</th>
                                        <th scope="col" style="width: 12%;">Setor</th>
                                        <th scope="col" style="width: 12%;">Nº Notificação</th>
                                        <th scope="col" style="width: 13%;">Infração</th>
                                        <th scope="col" style="width: 10%;" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-multas">
                                    </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'modals/cadastrar_multas.php';
include_once 'modals/editar_multas.php';
include_once 'modals/visualizar_multas.php'; 
?>

<script src="app/dirtrans/multas/multas.js?t=<?=time()?>"></script>