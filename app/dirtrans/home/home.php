<style>
    /* 🎨 Estilização da Estrutura de Cards e Abas Modernas */
    #my-dirseg.nav-tabs {
        border-bottom: 2px solid #e2e8f0 !important;
        gap: 8px;
    }

    #my-dirseg.nav-tabs .nav-item .nav-link {
        border: none !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        color: #64748b !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 20px !important;
        border-radius: 8px 8px 0 0 !important;
        transition: all 0.2s ease;
    }

    #my-dirseg.nav-tabs .nav-item .nav-link:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    #my-dirseg.nav-tabs .nav-item .nav-link.active {
        background: transparent !important;
        color: #4f46e5 !important;
        border-bottom: 3px solid #4f46e5 !important;
    }

    /* Ajustes dos Sub-Headers e Filtros de Busca */
    .card {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 30px rgba(15, 23, 42, 0.04) !important;
        background: #ffffff !important;
    }

    .card-header-premium {
        background: transparent !important;
        border-bottom: none !important;
        padding: 20px 0 !important;
    }

    /* Customização dos Inputs de Pesquisa e Filtros */
    .form-control-premium {
        height: 40px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #f8fafc !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 0 12px !important;
        transition: all 0.2s;
    }

    .form-control-premium:focus {
        background: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        outline: none !important;
    }

    /* 📊 Grid de Tabelas Minimalista */
    .table-premium {
        width: 100%;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        margin-top: 12px;
    }

    .table-premium thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        font-size: 11px !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0 !important;
        padding: 12px 16px !important;
    }

    .table-premium tbody td {
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        padding: 14px 16px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        vertical-align: middle !important;
    }

    .table-premium tbody tr:hover td {
        background-color: #f8fafc !important;
        color: #0f172a !important;
    }

    /* Botões Operacionais Magnéticos */
    .btn-premium-icon {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 40px;
        padding: 0 16px;
        font-size: 13px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        transition: all 0.2s !important;
        border: none !important;
    }

    .btn-success-premium {
        background: #22c55e !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.15);
    }

    .btn-success-premium:hover {
        background: #16a34a !important;
        transform: translateY(-1px);
    }

    .btn-info-premium {
        background: #0ea5e9 !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.15);
    }

    .btn-info-premium:hover {
        background: #0284c7 !important;
        transform: translateY(-1px);
    }

    /* 🚀 NOVO componente: Paginação Fluida e Animada */
    .pagination-container-cmg {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    .pagination-info-text {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .pagination-pages-list {
        display: flex;
        gap: 6px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pagination-page-item a:hover {
        background: #e2e8f0;
        color: #0f172a;
        transform: scale(1.05);
    }

    .pagination-page-item.active a {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
    }

    .pagination-page-item.disabled a {
        opacity: 0.4;
        pointer-events: none;
    }

    /* Garante que o container alinhe os itens em linha e quebre com graciosidade se faltar espaço */
    .pagination-container-cmg {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        /* Permite quebrar linha em telas pequenas */
        gap: 12px;
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    /* Evita que os links herdem comportamentos que quebrem o tamanho do botão fixo */
    .pagination-page-item a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e2e8f0;
    }

    /* Estilo inovador do indicador de leitura */
    .indicator-read-status {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.8);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Tooltip customizado e moderno */
    [data-title]:hover:after {
        content: attr(data-title);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #0f172a;
        color: #fff;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        white-space: nowrap;
        z-index: 999;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
    }

    /* ================================================================
   📱 TABELA RESPONSIVA — CARDS NO MOBILE
   ================================================================ */
    @media (max-width: 767.98px) {

        /* ── Header de controles: empilha verticalmente ── */
        .header-os-controls {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
        }

        .header-os-controls .os-info-left {
            text-align: center;
        }

        .header-os-controls .os-buttons-right {
            flex-direction: column !important;
            width: 100%;
        }

        .header-os-controls .os-buttons-right .btn-premium-icon {
            width: 100%;
            justify-content: center;
        }

        /* ── Esconde o thead inteiro ── */
        .table-responsive .table-premium thead {
            display: none !important;
        }

        /* ── Cada <tr> vira um card branco ── */
        .table-responsive .table-premium tbody tr {
            display: flex;
            flex-wrap: wrap;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 14px;
            padding: 14px 16px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 4px solid #e2e8f0;
        }

        .table-responsive .table-premium tbody tr:hover {
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.1);
            transform: translateY(-2px);
            border-color: #cbd5e1;
        }

        /* ── Barra lateral por STATUS ── */
        .table-responsive .table-premium tbody tr.os-status-aguardando {
            border-left-color: #f59e0b;
        }

        .table-responsive .table-premium tbody tr.os-status-andamento {
            border-left-color: #0ea5e9;
        }

        .table-responsive .table-premium tbody tr.os-status-realizada {
            border-left-color: #22c55e;
        }

        .table-responsive .table-premium tbody tr.os-status-encerrada {
            border-left-color: #ef4444;
        }

        /* ── Cada <td> vira bloco label + valor ── */
        .table-responsive .table-premium tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            padding: 7px 0 !important;
            border: none !important;
            font-size: 13px;
            text-align: left !important;
            gap: 8px;
        }

        /* Força exibição das cells ocultas pelo d-none do Bootstrap */
        .table-responsive .table-premium tbody td.d-none,
        .table-responsive .table-premium tbody td.d-md-table-cell {
            display: flex !important;
        }

        /* ── Label genérico (data-label) ── */
        .table-responsive .table-premium tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #94a3b8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            flex-shrink: 0;
        }

        /* ── 1ª td: Número da O.S → topo do card ── */
        .table-responsive .table-premium tbody tr td:first-child {
            order: -2;
            padding-bottom: 10px !important;
            margin-bottom: 2px;
            border-bottom: 1px dashed #e2e8f0 !important;
            font-size: 15px !important;
        }

        .table-responsive .table-premium tbody tr td:first-child::before {
            display: none;
        }

        /* ── Última td: Ações → ao lado do número ── */
        .table-responsive .table-premium tbody tr td:last-child {
            order: -1;
            justify-content: flex-end;
            padding-bottom: 10px !important;
            margin-bottom: 2px;
            border-bottom: 1px dashed #e2e8f0 !important;
        }

        .table-responsive .table-premium tbody tr td:last-child::before {
            display: none;
        }

        .table-responsive .table-premium tbody tr td:last-child .btn-visual {
            width: auto;
            height: 34px !important;
            padding: 0 14px !important;
            font-size: 11px !important;
            border-radius: 8px;
        }

        /* ── Assinatura: alinha conteúdo à direita ── */
        .table-responsive .table-premium tbody td[data-label="Assinatura"]>div {
            text-align: right;
            line-height: 1.4;
        }

        /* ── Status badge: remove margem extra no mobile ── */
        .table-responsive .table-premium tbody td[data-label="Pagamento"] .badge {
            font-size: 10px !important;
            padding: 3px 8px !important;
        }

        /* ── Empty state ── */
        .table-responsive .table-premium tbody tr td[colspan] {
            display: block !important;
            text-align: center !important;
            padding: 40px 16px !important;
            font-size: 14px !important;
        }

        /* ── Zera bordas da tabela container ── */
        .table-responsive .table-premium {
            border: none !important;
        }

        .table-responsive {
            border: none !important;
            border-radius: 0 !important;
            overflow: visible !important;
        }

        /* ── Paginação: centraliza verticalmente ── */
        .pagination-container-cmg {
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        .pagination-pages-list {
            justify-content: center;
        }
    }
    /* ================================================================
   📱 CARDS MOBILE — O.S. (isolado, sem conflito)
   ================================================================ */
.os-card-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
}

.os-card-item:active {
    transform: scale(0.985);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
}

/* Barra lateral de status */
.os-card-bar {
    width: 4px;
    flex-shrink: 0;
}

.os-card-bar.aguardando { background: #f59e0b; }
.os-card-bar.andamento  { background: #0ea5e9; }
.os-card-bar.realizada  { background: #22c55e; }
.os-card-bar.encerrada  { background: #ef4444; }

/* Cabeçalho do card */
.os-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px 10px 14px;
    border-bottom: 1px solid #f1f5f9;
}

.os-card-numero {
    font-size: 14px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: 0.3px;
}

/* Linhas de informação */
.os-card-body {
    padding: 6px 16px 14px 14px;
}

.os-card-linha {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 7px 0;
    border-bottom: 1px solid #f8fafc;
}

.os-card-linha:last-child {
    border-bottom: none;
}

.os-card-label {
    font-size: 10px;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.os-card-valor {
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    text-align: right;
    max-width: 60%;
    line-height: 1.3;
}

/* Badge de status menor no card */
.os-card-badge {
    font-size: 9px !important;
    padding: 3px 8px !important;
    border-radius: 6px !important;
    font-weight: 800 !important;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

/* Botão visualizar no card */
.os-card-btn-visual {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #0ea5e9;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0 14px;
    height: 32px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
}

.os-card-btn-visual:active {
    background: #0284c7;
    transform: scale(0.96);
}

/* Assinatura no card */
.os-card-assinatura {
    text-align: right;
    line-height: 1.3;
}

.os-card-assinatura .assinado-titulo {
    font-size: 11px;
    font-weight: 800;
    color: #22c55e;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.os-card-assinatura .assinado-nome {
    font-size: 10px;
    font-weight: 600;
    color: #94a3b8;
    display: block;
    margin-top: 1px;
}

/* Empty state mobile */
.os-card-empty {
    text-align: center;
    padding: 40px 16px;
    color: #ef4444;
    font-weight: 700;
    font-size: 13px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 12px;
}

/* Botões do header empilhados no mobile */
@media (max-width: 767.98px) {
    .pagination-container-cmg {
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }
    .pagination-pages-list {
        justify-content: center;
    }
}
</style>

<section class="section animate__animated animate__fadeIn">
    <div class="section-body">
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-header-premium">
                        <div class="container-fluid">
                            <ul class="nav nav-tabs" id="my-dirseg" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link show active" id="missao-veiculo" data-toggle="tab" href="#missaoVeiculo" role="tab" aria-selected="false">
                                        <i class="fas fa-file-invoice" style="margin-right: 6px;"></i> ORDEM SERVIÇO
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="status-veiculo" data-toggle="tab" href="#situacao-veiculos" role="tab" aria-selected="true">
                                        <i class="fas fa-truck" style="margin-right: 6px;"></i> SITUAÇÃO VEÍCULOS
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content" id="my-distrans" style="padding-top: 20px;">

                                <div class="tab-pane fade show active" id="missaoVeiculo" role="tabpanel" aria-labelledby="missao-veiculo">
                                    <div class="row">
                                        <div class="col-12">

                                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <span style="font-size: 13px; font-weight: 700; color: #64748b;">
            <i class="fas fa-list-ol text-danger"></i> Total O.S:
            <span id="total-os" class="badge bg-light text-danger" style="font-weight: 800; font-size: 13px; padding: 4px 8px;">0</span>
        </span>
    </div>
    <div class="d-flex gap-2">
        <button class="btn-premium-icon btn-info-premium" type="button" id="pesquisa-personalizada">
            <i class="fas fa-filter"></i> Pesquisar
        </button>
        <button class="btn-premium-icon btn-success-premium" type="button" id="criar-os">
            <i class="fas fa-plus-circle"></i> Criar O.S
        </button>
    </div>
</div>

<!-- ====== PC: Tabela (visível apenas ≥768px) ====== -->
<div class="d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-premium table-hover">
            <thead>
                <tr>
                    <th scope="col" rowspan="2" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Número O.S</th>
                    <th scope="col" rowspan="2" class="text-center">Pagamento</th>
                    <th scope="col" rowspan="2" class="text-center">Assinatura</th>
                    <th scope="col" rowspan="2" class="text-center">Solicitante</th>
                    <th scope="col" rowspan="2" class="text-center">Cidade</th>
                    <th scope="col" colspan="2" class="text-center" style="border-bottom: 2px solid #e2e8f0 !important;">Período da Missão</th>
                    <th scope="col" rowspan="2" class="text-center" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Ações</th>
                </tr>
                <tr>
                    <th scope="col" class="text-center" style="background: #f8fafc !important;">Início</th>
                    <th scope="col" class="text-center" style="background: #f8fafc !important;">Fim</th>
                </tr>
            </thead>
            <tbody id="lista-ordem-servico"></tbody>
        </table>
    </div>
</div>

<!-- ====== MOBILE: Cards (visível apenas <768px) ====== -->
<div class="d-block d-md-none" id="lista-ordem-servico-cards"></div>

<!-- Paginação (compartilhada PC/Mobile) -->
<div class="pagination-container-cmg" id="paginacao-os"></div>

<div id="btn-print-os-custom" class="mt-3"></div>

                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="situacao-veiculos" role="tabpanel" aria-labelledby="status-veiculo">
                                    <div class="row">
                                        <div class="col-12">

                                            <div class="mb-4" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 14px 18px; display: flex; gap: 12px; align-items: center; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                                <div style="background: #3b82f6; color: #ffffff; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                    <i class="fas fa-info-circle" style="font-size: 15px;"></i>
                                                </div>
                                                <div style="display: flex; flex-direction: column; gap: 2px;">
                                                    <h6 style="margin: 0; font-size: 13px; font-weight: 800; color: #1e3a8a; text-transform: uppercase; letter-spacing: 0.3px;">
                                                        Painel de Controle de Saídas
                                                    </h6>
                                                    <p style="margin: 0; font-size: 12.5px; font-weight: 600; color: #1e40af; line-height: 1.4;">
                                                        Estão listados aqui apenas os veículos em **missão ativa** ou **deslocamento externo** cujo odômetro de retorno (KM de chegada) ainda não foi fechado na base.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-items-center mb-4">
                                                <div class="col-12 col-md-4">
                                                    <div class="input-group" style="position: relative;">
                                                        <input class="form-control form-control-premium" type="search" placeholder="Buscar placa, modelo, categoria..." aria-label="Search" id="search-person-car" style="padding-right: 40px !important;">
                                                        <i class="fas fa-search" style="position: absolute; right: 14px; top: 13px; color: #94a3b8; pointer-events: none;"></i>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3">
                                                    <select class="form-control form-control-premium" id="select-cidade">
                                                    </select>
                                                </div>

                                                <div class="col-12 col-md-5">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <input class="form-control form-control-premium" type="date" id="date1">
                                                        <span style="font-size: 12px; font-weight: 700; color: #94a3b8;">ATÉ</span>
                                                        <input class="form-control form-control-premium" type="date" id="date2">
                                                        <button class="btn-premium-icon btn-info-premium" type="button" id="btn-pesquisa-data" style="height: 40px;">
                                                            OK
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="accordion" class="mt-3">
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php
include_once 'modals/devolucao_veiculo_missao.php';
include_once 'modals/atrelar_veiculo_missao.php';
include_once 'modals/pagamento_veiculo.php';
include_once 'modals/lista_autorizacao_veiculo.php';
include_once 'modals/situacao_veiculo.php';
include_once 'modals/gerar_ordem_servico.php';
include_once 'modals/cadastrar_missao_distrans.php';
include_once 'modals/visualizacao_detalhes_missao.php';
include_once 'modals/editar_missao_distrans.php';
include_once 'modals/adicionar_efetivo_lista_missao.php';
include_once 'modals/criar_ordem_servico.php';
include_once 'modals/visualizar_ordem_servico.php';
include_once 'modals/busca_automatica_motorista.php';
include_once 'modals/pesquisa_personalizada_os.php';
include_once 'modals/pesquisar_motorista_keyup.php';
include_once 'modals/pesquisa_veiculo_keyup.php';
?>

<script src="app/dirtrans/home/home.js?v=<?= time() ?>"></script>