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
        font-size: 13px;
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
        transition: color 0.15s ease;
    }
    .Wrapper-Search-Premium .btn-trigger-search:hover {
        color: #475569;
    }

    /* Tabela Otimizada para Desktops e Tablets */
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

    /* Classes de Semântica de Dados */
    .Text-Vehicle-Bold {
        font-weight: 600;
        color: #0f172a;
    }
    .Text-Driver-Medium {
        color: #475569;
        font-weight: 500;
    }

    /* CARD DESIGN: Ativado em smartphones via Media Query */
    .mobile-card-view {
        display: none;
        padding: 16px;
        background-color: #f8fafc;
    }
    .ui-logistica-card {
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
        align-items: center;
        padding: 10px 0;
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
        letter-spacing: 0.5px;
    }
    .card-row-item .value-meta {
        font-size: 13px;
    }

    /* REGRAS DE RESPONSIVIDADE ADAPTATIVA (MONITOR VS CELULAR) */
    @media (max-width: 767px) {
        .desktop-table-view {
            display: none !important; /* Esconde a tabela no celular */
        }
        .mobile-card-view {
            display: block !important; /* Mostra os cartões no celular */
        }
        .Wrapper-Search-Premium {
            max-width: 100%; /* Input expande 100% no mobile */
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
                                           placeholder="Pesquise veículo, modelo ou placa..." 
                                           aria-label="Pesquisar Ativo" 
                                           id="search-car"
                                           value="<?= $buscaVeiculo ?>">
                                    <button class="btn-trigger-search" type="button" aria-label="Filtrar">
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
                                        <th scope="col" width="40%">Veículo</th>
                                        <th scope="col" width="30%">Motorista</th>
                                        <th scope="col" width="15%" class="text-center">Data</th>
                                        <th scope="col" width="15%" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="list-car-desktop">
                                    </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mobile-card-view" id="list-car-mobile">
                        </div>
                    
                </div> </div>
        </div>
    </div>
</section>

<?php
include_once 'modals/views_details_checklist.php';
?>

<script src="app/oficina/checklist/checklist.js?v=<?=time()?>"></script>