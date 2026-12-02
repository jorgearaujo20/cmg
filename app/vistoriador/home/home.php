<style>
    .Canvas-Card-Premium {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.03), 0 1px 2px rgba(0, 0, 0, 0.02) !important;
        background: #ffffff;
        overflow: hidden;
    }
    
    /* Input de Busca Fluido e Moderno */
    .Wrapper-Search-Premium {
        position: relative;
        width: 100%;
        max-width: 360px;
    }
    .Wrapper-Search-Premium .form-control {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding-left: 14px;
        padding-right: 42px;
        height: 40px;
        font-size: 14px;
        color: #0f172a;
        transition: all 0.2s ease-in-out;
    }
    .Wrapper-Search-Premium .form-control:focus {
        background-color: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    .Wrapper-Search-Premium .btn-trigger-search {
        position: absolute;
        right: 4px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 6px 10px;
    }

    /* Tabela Otimizada para Monitores e Tablets Grandes */
    .Table-Premium-Clean {
        margin-bottom: 0;
    }
    .Table-Premium-Clean thead th {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.8px;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 14px 20px !important;
    }
    .Table-Premium-Clean tbody td {
        border-top: 1px solid #f1f5f9 !important;
        padding: 16px 20px !important;
        vertical-align: middle !important;
        color: #334155;
        font-size: 13px;
    }
    .Table-Premium-Clean tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Estilização dos Estados Visuais da Grid */
    .Text-Vehicle-Bold {
        font-weight: 600;
        color: #0f172a;
    }

    /* CARD DESIGN: Ativado automaticamente em Smartphones via Media Query */
    .mobile-card-view {
        display: none;
        padding: 16px;
    }
    .ui-devolucao-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.01);
    }
    .card-row-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px dashed #f1f5f9;
    }
    .card-row-item:last-of-type {
        border-bottom: none;
    }
    .card-row-item .label-meta {
        font-size: 11px;
        text-transform: uppercase;
        color: #94a3b8;
        font-weight: 600;
    }
    .card-row-item .value-meta {
        font-size: 13px;
        color: #1e293b;
        font-weight: 500;
    }

    /* REGRAS DE RESPONSIVIDADE ADAPTATIVA (DESKTOP VS MOBILE) */
    @media (max-width: 767px) {
        .desktop-table-view {
            display: none !important; /* Oculta a tabela pesada no celular */
        }
        .mobile-card-view {
            display: block !important; /* Exibe os cartões empilhados */
        }
        .Wrapper-Search-Premium {
            max-width: 100%; /* Busca consome a largura total na tela do celular */
        }
    }
</style>

<section class="section animate__animated animate__fadeIn">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                
                <div class="card Canvas-Card-Premium">
                    
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4">
                        <div class="d-flex align-items-center justify-content-between w-100">
                            
                            <div class="Wrapper-Search-Premium">
                                <div class="search-element">
                                    <input class="form-control" 
                                           type="search" 
                                           placeholder="Buscar por placa, modelo ou categoria..." 
                                           aria-label="Pesquisar Devolução" 
                                           id="pesquisa-devolucao">
                                    <button class="btn-trigger-search" type="button" aria-label="Disparar Filtro">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div></div>
                            
                        </div>
                    </div>

                    <div class="card-body p-0 desktop-table-view">
                        <div class="table-responsive">
                            <table class="table Table-Premium-Clean table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" width="25%">Veículo</th>
                                        <th scope="col" width="15%" class="text-center">CheckList</th>
                                        <th scope="col" width="20%">Deslocamento</th>
                                        <th scope="col" width="20%">Missão</th>
                                        <th scope="col" width="10%" class="text-center">Data Saída</th>
                                        <th scope="col" width="10%" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-devolucao-veiculo-desktop">
                                    </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mobile-card-view" id="lista-devolucao-veiculo-mobile">
                        </div>
                    
                </div> </div>
        </div>
    </div>
</section>
<?php
    include_once 'modals/visualizar.php';
    include_once 'modals/devolucao.php';
?>

<script src="app/vistoriador/home/home.js?v=<?=time()?>"></script>