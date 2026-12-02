<?php

/**
 * View: Controle e Vistoria de Ordens de Serviço (Módulo Sinistros)
 * Diretrizes: Clean UI, Arquitetura Híbrida Adaptativa (Table/Cards), UX Fluida.
 */
$timestampVersao = time();
?>

<style>
    .Canvas-Card-Premium {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.03), 0 1px 2px rgba(0, 0, 0, 0.02) !important;
        background: #ffffff;
        overflow: hidden;
    }

    /* Navegação por Abas (Tabs) */
    .Nav-Tabs-Premium {
        border-bottom: 1px solid #e2e8f0 !important;
        gap: 4px;
    }

    .Nav-Tabs-Premium .nav-item .nav-link {
        border: none !important;
        color: #64748b !important;
        font-weight: 600;
        font-size: 13px;
        padding: 12px 20px !important;
        border-radius: 8px 8px 0 0;
        transition: all 0.15s ease;
        background: transparent !important;
    }

    .Nav-Tabs-Premium .nav-item .nav-link:hover {
        color: #0f172a !important;
        background: #f8fafc !important;
    }

    .Nav-Tabs-Premium .nav-item.active .nav-link,
    .Nav-Tabs-Premium .nav-item .nav-link.active {
        color: #6366f1 !important;
        border-bottom: 2px solid #6366f1 !important;
        font-weight: 700;
    }

    /* Campo de Busca Otimizado */
    .Wrapper-Search-Premium {
        position: relative;
        width: 100%;
        max-width: 340px;
    }

    .Wrapper-Search-Premium .form-control {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding-left: 14px;
        padding-right: 42px;
        height: 38px;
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
    }

    /* Tabelas Otimizadas para Computadores e Tablets */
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

    /* Componentes Semânticos de Texto e Badges Soft */
    .Text-Vehicle-Bold {
        font-weight: 600;
        color: #0f172a;
    }

    .Text-Os-Number {
        font-family: monospace;
        font-weight: 700;
        color: #475569;
        font-size: 14px;
    }

    /* CARD DESIGN: Ativado automaticamente em Smartphones via Media Query */
    .mobile-card-view {
        display: none;
        padding: 16px;
        background-color: #f8fafc;
    }

    .ui-vistoria-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.01);
    }

    .card-row-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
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
    }

    /* REGRAS DE RESPONSIVIDADE ADAPTATIVA */
    @media (max-width: 767px) {
        .desktop-table-view {
            display: none !important;
        }

        .mobile-card-view {
            display: block !important;
        }

        .Wrapper-Search-Premium {
            max-width: 100%;
        }
    }
</style>

<section class="section animate__animated animate__fadeIn">
    <div class="section-body">

        <div class="row">
            <div class="col-12" id="alert-revisao-veiculo"></div>
        </div>

        <div class="row">
            <div class="col-12">

                <div class="card Canvas-Card-Premium">

                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <ul class="nav Nav-Tabs-Premium d-flex" id="myTab2" role="tablist">
                            <li class="nav-item active">
                                <a class="nav-link active" id="OSsinistro" data-toggle="tab" href="#os-sinistro" role="tab" aria-selected="true">
                                    <i class="fas fa-car-crash mr-1"></i> O.S SINISTRO
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="OSavarias" data-toggle="tab" href="#os-avarias" role="tab" aria-selected="false">
                                    <i class="fas fa-tools mr-1"></i> O.S AVARIAS
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="OSrevisao" data-toggle="tab" href="#os-revisao" role="tab" aria-selected="false">
                                    <i class="fas fa-tachometer-alt mr-1"></i> O.S REVISÃO
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content border-0" id="myTab3Content">

                        <div class="tab-pane fade in active show" id="os-sinistro" role="tabpanel" aria-labelledby="OSsinistro">

                            <div class="p-4 bg-white border-bottom d-flex align-items-center justify-content-between flex-wrap gap-3" style="border-color: #f1f5f9 !important;">
                                <div class="Wrapper-Search-Premium">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="Buscar por placa, modelo, categoria ou O.S..." id="pesquisa-os-sinistro" aria-label="Pesquisar">
                                        <button class="btn-trigger-search" type="button"><i class="fas fa-search"></i></button>
                                    </div>
                                </div>
                                <div></div>
                            </div>

                            <div class="card-body p-0 desktop-table-view">
                                <div class="table-responsive">
                                    <table class="table Table-Premium-Clean table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col" width="15%">Código O.S</th>
                                                <th scope="col" width="30%">Veículo / Ativo</th>
                                                <th scope="col" width="20%">Patrimônio</th>
                                                <th scope="col" width="15%" class="text-center">Situação</th>
                                                <th scope="col" width="10%" class="text-center">Data Registro</th>
                                                <th scope="col" width="10%" class="text-center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lista-os-sinistro-desktop"></tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mobile-card-view" id="lista-os-sinistro-mobile"></div>

                        </div>

                        <div class="tab-pane fade" id="os-avarias" role="tabpanel" aria-labelledby="OSavarias">
                            <div class="p-4 bg-white border-bottom d-flex align-items-center justify-content-between flex-wrap gap-3" style="border-color: #f1f5f9 !important;">
                                <div class="Wrapper-Search-Premium">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="Buscar por placa, modelo, categoria ou O.S..." id="pesquisa-os-avarias" aria-label="Pesquisar">
                                        <button class="btn-trigger-search" type="button"><i class="fas fa-search"></i></button>
                                    </div>
                                </div>
                                <div></div>
                            </div>
                            <div class="card-body p-0 desktop-table-view">
                                <div class="table-responsive">
                                    <table class="table Table-Premium-Clean table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col" width="15%">Código O.S</th>
                                                <th scope="col" width="30%">Veículo / Ativo</th>
                                                <th scope="col" width="20%">Patrimônio</th>
                                                <th scope="col" width="15%" class="text-center">Situação</th>
                                                <th scope="col" width="10%" class="text-center">Data Registro</th>
                                                <th scope="col" width="10%" class="text-center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lista-os-avaria-desktop"></tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mobile-card-view" id="lista-os-avaria-mobile"></div>
                        </div>

                        <div class="tab-pane fade" id="os-revisao" role="tabpanel" aria-labelledby="OSrevisao">
                            <div class="p-4 bg-white border-bottom d-flex align-items-center justify-content-between flex-wrap gap-3" style="border-color: #f1f5f9 !important;">
                                <div class="Wrapper-Search-Premium">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="Buscar por placa, modelo, categoria ou O.S..." id="pesquisa-os-revisao" aria-label="Pesquisar">
                                        <button class="btn-trigger-search" type="button"><i class="fas fa-search"></i></button>
                                    </div>
                                </div>
                                <div></div>
                            </div>
                            <div class="card-body p-0 desktop-table-view">
                                <div class="table-responsive">
                                    <table class="table Table-Premium-Clean table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col" width="15%">Código O.S</th>
                                                <th scope="col" width="30%">Veículo / Ativo</th>
                                                <th scope="col" width="20%">Patrimônio</th>
                                                <th scope="col" width="15%" class="text-center">Situação</th>
                                                <th scope="col" width="10%" class="text-center">Data Registro</th>
                                                <th scope="col" width="10%" class="text-center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lista-os-revisao-desktop"></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="mobile-card-view" id="lista-os-revisao-mobile"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
include_once 'modals/visualizar_os_sinistro.php';
?>

<script src="app/vistoriador/os/os.js?v=<?= $timestampVersao ?>"></script>