<style>
    :root {
        --primary-color: #3498db;
        --primary-hover: #2980b9;
        --text-main: #334155;
        --text-muted: #64748b;
        --bg-main: #f8fafc;
        --border-color: #e2e8f0;
    }

    .secao-dashboard-moderno { background: var(--bg-main); padding: 15px; }
    .card-painel-central { background: #ffffff; border: 1px solid var(--border-color); border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02); overflow: hidden; }
    .cabecalho-fluxo-moderno { background: #ffffff; border-bottom: 1px solid var(--border-color); padding: 20px; }
    
    .caixa-pesquisa-moderna { position: relative; width: 100%; }
    @media (min-width: 768px) { .caixa-pesquisa-moderna { max-width: 380px; } }
    
    .caixa-pesquisa-moderna input { height: 48px; border-radius: 50px !important; border: 1px solid #cbd5e1; padding-left: 45px; font-size: 14px; background: var(--bg-main); transition: all 0.3s ease; }
    .caixa-pesquisa-moderna input:focus { background: #ffffff; border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.12); }
    .caixa-pesquisa-moderna .icone-busca { position: absolute; left: 18px; top: 16px; color: var(--text-muted); font-size: 14px; z-index: 5; }
    
    .btn-acao-novo { background: var(--primary-color) !important; color: #ffffff !important; border: none; padding: 0 24px; height: 48px; border-radius: 50px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s ease; width: 100%; }
    @media (min-width: 768px) { .btn-acao-novo { width: auto; } }
    .btn-acao-novo:hover { background: var(--primary-hover) !important; transform: translateY(-1px); }
    
    /* ENGINE DE RESPONSIVIDADE EM GRID: Oculta/Exibe dependendo do dispositivo */
    .container-tabela-pc { display: none; }
    .container-cards-mobile { display: block; padding: 15px; }
    
    @media (min-width: 768px) {
        .container-tabela-pc { display: block; }
        .container-cards-mobile { display: none; }
    }

    .tabela-dashboard { margin-bottom: 0; width: 100%; table-layout: fixed; }
    .tabela-dashboard thead th { background: var(--bg-main) !important; color: var(--text-muted); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 16px 20px !important; border-bottom: 2px solid #edf2f7 !important; }
    .tabela-dashboard tbody tr td { padding: 16px 20px !important; font-size: 13.5px; color: var(--text-main); border-bottom: 1px solid var(--border-color); vertical-align: middle; }
    .tabela-dashboard tbody tr:hover { background-color: var(--bg-main) !important; }
    
    /* Design do Card Mobile */
    .card-checkin-item { background: #ffffff; border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); }
    .card-checkin-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
    .card-checkin-title { font-size: 15px; font-weight: 700; color: #0f172a; text-transform: uppercase; }
    .card-checkin-subtitle { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
    .card-checkin-meta { font-size: 13px; color: var(--text-main); margin-bottom: 12px; display: flex; flex-direction: column; gap: 4px; }
    
    .btn-modern-action { background: #f1f5f9; border: 1px solid var(--border-color); color: #475569; font-weight: 700; font-size: 12px; width: 100%; height: 40px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s; }
    @media (min-width: 768px) { .btn-modern-action { width: auto; height: 36px; padding: 0 16px; } }
    .btn-modern-action:hover { background: #1e293b; color: #ffffff; border-color: #1e293b; }
    
    .loading { border: 3px solid #f3f3f3; border-radius: 50%; border-top: 3px solid var(--primary-color); width: 30px; height: 30px; animation: spin 1s linear infinite; margin: 20px auto; }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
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
                                <input class="form-control" type="text" placeholder="Pesquisa avançada de check-in..." id="pesquisa-checkin" autocomplete="off">
                            </div>
                            <button class="btn btn-primary btn-acao-novo" type="button" id="btn-novo-checkin">        
                                <i class="fas fa-plus"></i> Nova Lavagem                  
                            </button>                                    
                        </div>
                    </div>

                    <div class="card-body container-tabela-pc" style="padding: 0;">
                        <table class="table table-hover tabela-dashboard">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">Placa / Modelo</th>
                                    <th style="width: 20%;">Categoria</th>
                                    <th style="width: 25%;">Data de Registro</th>                                        
                                    <th style="width: 20%;" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-checkin-pc"></tbody>
                        </table>
                    </div>

                    <div class="container-cards-mobile" id="lista-checkin-mobile"></div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php
    include_once __DIR__."/modals/cadastrar.php";
    include_once __DIR__."/modals/editar.php";
    include_once __DIR__."/modals/visualizar.php";
?>
<script src="app/checkinlavagem/checkin.js?time=<?= time() ?>"></script>