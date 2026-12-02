<style>
    .secao-dashboard-moderno { background: #f8fafc; padding: 20px 0; }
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
    .midia-cabecalho-titulo h4 {
        font-size: 18px; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.3px;
    }
    .midia-cabecalho-titulo p { font-size: 12.5px; color: #64748b; margin: 4px 0 0; }

    .caixa-pesquisa-moderna { position: relative; max-width: 340px; width: 100%; }
    .caixa-pesquisa-moderna input {
        height: 44px; border-radius: 50px !important; border: 1px solid #cbd5e1;
        padding-left: 45px; font-size: 13px; transition: all 0.3s ease; background: #f8fafc;
    }
    .caixa-pesquisa-moderna input:focus {
        background: #ffffff; border-color: #27ae60; box-shadow: 0 0 0 4px rgba(39, 174, 96, 0.12);
    }
    .caixa-pesquisa-moderna .icone-busca { position: absolute; left: 18px; top: 14px; color: #94a3b8; font-size: 14px; z-index: 5; }

    .btn-acao-novo {
        background: #27ae60 !important; color: #ffffff !important; border: none; padding: 0 24px; height: 44px;
        border-radius: 50px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;
        display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease; white-space: nowrap;
    }
    .btn-acao-novo:hover { background: #219653 !important; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(39, 174, 96, 0.25); }

    /* Indicadores */
    .midia-stats { display: flex; flex-wrap: wrap; gap: 12px; padding: 18px 30px; border-bottom: 1px solid #f1f5f9; background: #fcfdfe; }
    .midia-stat {
        display: flex; align-items: center; gap: 12px; background: #fff; border: 1px solid #e2e8f0;
        border-radius: 12px; padding: 10px 16px; min-width: 150px; flex: 1;
    }
    .midia-stat .icone { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .midia-stat .valor { font-size: 20px; font-weight: 800; color: #0f172a; line-height: 1; }
    .midia-stat .rotulo { font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }

    /* Filtros */
    .midia-filtros { display: flex; flex-wrap: wrap; gap: 8px; padding: 18px 30px 0; }
    .midia-filtro {
        border: 1px solid #e2e8f0; background: #fff; color: #475569; font-size: 12px; font-weight: 700;
        padding: 7px 16px; border-radius: 50px; cursor: pointer; transition: all .2s;
    }
    .midia-filtro:hover { border-color: #27ae60; color: #27ae60; }
    .midia-filtro.ativo { background: #0f172a; border-color: #0f172a; color: #fff; }

    /* Cards de mídia */
    .midia-grid { padding: 24px 30px 6px; }
    .midia-card {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; height: 100%;
        display: flex; flex-direction: column; transition: all .25s ease;
    }
    .midia-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08); border-color: #cbd5e1; }
    .midia-thumb { position: relative; aspect-ratio: 16 / 10; background: #0b0f19; overflow: hidden; cursor: pointer; }
    .midia-thumb img, .midia-thumb video { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
    .midia-card:hover .midia-thumb img, .midia-card:hover .midia-thumb video { transform: scale(1.04); }
    .midia-play {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 48px; height: 48px;
        border-radius: 50%; background: rgba(255,255,255,.92); color: #0f172a; display: flex; align-items: center;
        justify-content: center; font-size: 15px; box-shadow: 0 6px 20px rgba(0,0,0,.3); padding-left: 3px;
    }
    .midia-badge-tipo {
        position: absolute; top: 10px; left: 10px; font-size: 10.5px; font-weight: 700; padding: 4px 10px;
        border-radius: 50px; backdrop-filter: blur(6px); color: #fff; text-transform: uppercase; letter-spacing: .4px;
    }
    .midia-badge-tipo.imagem { background: rgba(14, 165, 233, .85); }
    .midia-badge-tipo.video  { background: rgba(139, 92, 246, .85); }
    .midia-ordem {
        position: absolute; top: 10px; right: 10px; font-size: 11px; font-weight: 800; padding: 4px 9px;
        border-radius: 8px; background: rgba(15, 23, 42, .75); color: #fff;
    }
    .midia-body { padding: 14px 16px 10px; flex: 1; }
    .midia-titulo { font-size: 14px; font-weight: 700; color: #0f172a; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .midia-legenda {
        font-size: 12.5px; color: #64748b; margin: 6px 0 10px; min-height: 36px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .midia-meta { display: flex; flex-direction: column; gap: 4px; font-size: 11.5px; color: #64748b; }
    .midia-meta i { width: 14px; color: #94a3b8; }
    .midia-status { font-size: 10.5px; font-weight: 700; padding: 3px 10px; border-radius: 50px; white-space: nowrap; }
    .midia-status.exibindo { background: rgba(39, 174, 96, .12); color: #1e8449; }
    .midia-status.agendada { background: rgba(14, 165, 233, .12); color: #0369a1; }
    .midia-status.expirada { background: rgba(245, 158, 11, .14); color: #b45309; }
    .midia-status.inativa  { background: #f1f5f9; color: #64748b; }
    .midia-footer {
        display: flex; justify-content: space-between; align-items: center; padding: 10px 16px;
        border-top: 1px solid #f1f5f9; background: #fcfdfe;
    }
    .midia-btn-icon {
        width: 34px; height: 34px; border-radius: 9px; border: 1px solid #e2e8f0; background: #f8fafc;
        color: #475569; font-size: 12px; transition: all .2s; cursor: pointer;
    }
    .midia-btn-icon:hover { background: #1e293b; border-color: #1e293b; color: #fff; }
    .midia-btn-icon.perigo:hover { background: #dc2626; border-color: #dc2626; }

    /* Switch */
    .midia-switch { display: inline-flex; align-items: center; gap: 8px; margin: 0; cursor: pointer; user-select: none; }
    .midia-switch input { display: none; }
    .midia-slider { position: relative; width: 38px; height: 22px; background: #cbd5e1; border-radius: 50px; transition: .25s; }
    .midia-slider::after {
        content: ''; position: absolute; width: 16px; height: 16px; left: 3px; top: 3px; background: #fff;
        border-radius: 50%; transition: .25s; box-shadow: 0 1px 3px rgba(0,0,0,.2);
    }
    .midia-switch input:checked + .midia-slider { background: #27ae60; }
    .midia-switch input:checked + .midia-slider::after { transform: translateX(16px); }
    .midia-switch-label { font-size: 12px; font-weight: 700; color: #475569; }

    .midia-vazio { text-align: center; padding: 50px 20px; color: #94a3b8; }
    .midia-vazio i { font-size: 40px; color: #cbd5e1; margin-bottom: 14px; display: block; }
    .midia-vazio h6 { font-weight: 700; color: #475569; }
    .midia-vazio p { font-size: 13px; margin: 0; }

    .loading {
        border: 3px solid #f3f3f3; border-radius: 50%; border-top: 3px solid #27ae60;
        width: 30px; height: 30px; animation: spin 1s linear infinite; margin: 20px auto;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    @media (max-width: 767px) {
        .cabecalho-fluxo-moderno, .midia-stats, .midia-filtros, .midia-grid { padding-left: 16px; padding-right: 16px; }
        .caixa-pesquisa-moderna { max-width: 100%; }
    }
</style>

<section class="section secao-dashboard-moderno animate__animated animate__fadeIn">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-painel-central">

                    <div class="cabecalho-fluxo-moderno">
                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center" style="gap: 16px;">
                            <div class="midia-cabecalho-titulo">
                                <h4><i class="fas fa-photo-video text-success mr-2"></i>Mídias do Aplicativo</h4>
                                <p>Imagens e vídeos exibidos em popup ao motorista ao abrir a tela principal do aplicativo.</p>
                            </div>
                            <div class="d-flex flex-column flex-md-row align-items-md-center" style="gap: 12px;">
                                <div class="caixa-pesquisa-moderna">
                                    <i class="fas fa-search icone-busca"></i>
                                    <input class="form-control" type="text" placeholder="Pesquisar por título ou legenda..." id="pesquisa-midia" autocomplete="off">
                                </div>
                                <button class="btn btn-success btn-acao-novo" type="button" id="btn-nova-midia">
                                    <i class="fas fa-cloud-upload-alt"></i> Nova Mídia
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="midia-stats">
                        <div class="midia-stat">
                            <div class="icone" style="background:rgba(15,23,42,.06);color:#0f172a;"><i class="fas fa-layer-group"></i></div>
                            <div><div class="valor" id="stat-total">0</div><div class="rotulo">Total</div></div>
                        </div>
                        <div class="midia-stat">
                            <div class="icone" style="background:rgba(39,174,96,.12);color:#27ae60;"><i class="fas fa-broadcast-tower"></i></div>
                            <div><div class="valor" id="stat-exibindo">0</div><div class="rotulo">Exibindo agora</div></div>
                        </div>
                        <div class="midia-stat">
                            <div class="icone" style="background:rgba(14,165,233,.12);color:#0ea5e9;"><i class="fas fa-image"></i></div>
                            <div><div class="valor" id="stat-imagem">0</div><div class="rotulo">Imagens</div></div>
                        </div>
                        <div class="midia-stat">
                            <div class="icone" style="background:rgba(139,92,246,.12);color:#8b5cf6;"><i class="fas fa-film"></i></div>
                            <div><div class="valor" id="stat-video">0</div><div class="rotulo">Vídeos</div></div>
                        </div>
                    </div>

                    <div class="midia-filtros">
                        <button type="button" class="midia-filtro ativo" data-filtro="todos">Todas</button>
                        <button type="button" class="midia-filtro" data-filtro="exibindo">Exibindo</button>
                        <button type="button" class="midia-filtro" data-filtro="agendada">Agendadas</button>
                        <button type="button" class="midia-filtro" data-filtro="expirada">Expiradas</button>
                        <button type="button" class="midia-filtro" data-filtro="inativa">Inativas</button>
                        <button type="button" class="midia-filtro" data-filtro="imagem">Imagens</button>
                        <button type="button" class="midia-filtro" data-filtro="video">Vídeos</button>
                    </div>

                    <div class="midia-grid">
                        <div class="row" id="lista-midias"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'modals/cadastrar.php';
include_once 'modals/visualizar.php';
?>

<script src="app/dirtrans/midia_app/midia_app.js?t=<?=time()?>"></script>
