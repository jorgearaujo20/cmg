<link rel="stylesheet" href="app/despachante/home/home.css?v=<?= filemtime(__DIR__ . '/home.css') ?>">

<section class="section cmg-dash">

    <!-- Cabeçalho institucional -->
    <header class="cmg-header">
        <div class="cmg-header__brand">
            <img src="assets/img/cmg_brasao.png" alt="Brasão da Casa Militar do Governador" class="cmg-header__logo">
            <div>
                <p class="cmg-header__eyebrow">Casa Militar do Governador · DIRTRANS</p>
                <h1 class="cmg-header__title">Painel do Chefe de Operações</h1>
            </div>
        </div>
        <span class="cmg-header__meta tnum">
            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y') ?>
        </span>
    </header>

    <!-- KPIs (sempre visíveis; ganham cor apenas quando há pendência) -->
    <div id="painel-alertas-frota" class="cmg-kpis">

        <div id="box-kpi-os" class="cmg-kpi cmg-kpi--os">
            <span class="cmg-kpi__dot"></span>
            <div class="cmg-kpi__icon"><i class="fas fa-file-invoice"></i></div>
            <div class="cmg-kpi__body">
                <div class="cmg-kpi__label">O.S não visualizadas</div>
                <div class="cmg-kpi__value" id="badge-qtd-os-novas">0</div>
                <div class="cmg-kpi__hint"><span class="is-on">Aguardando sua análise</span><span class="is-off"><i class="fas fa-check-circle"></i> Tudo em dia</span></div>
            </div>
        </div>

        <div id="box-alerta-avaria" class="cmg-kpi cmg-kpi--avaria">
            <span class="cmg-kpi__dot"></span>
            <div class="cmg-kpi__icon"><i class="fas fa-car-side"></i></div>
            <div class="cmg-kpi__body">
                <div class="cmg-kpi__label">Avarias pendentes</div>
                <div class="cmg-kpi__value" id="badge-qtd-avarias">0</div>
                <div class="cmg-kpi__hint"><span class="is-on">Requer acompanhamento</span><span class="is-off"><i class="fas fa-check-circle"></i> Nenhuma pendência</span></div>
            </div>
        </div>

        <div id="box-alerta-sinistro" class="cmg-kpi cmg-kpi--sinistro">
            <span class="cmg-kpi__dot"></span>
            <div class="cmg-kpi__icon"><i class="fas fa-car-crash"></i></div>
            <div class="cmg-kpi__body">
                <div class="cmg-kpi__label">Sinistros pendentes</div>
                <div class="cmg-kpi__value" id="badge-qtd-sinistros">0</div>
                <div class="cmg-kpi__hint"><span class="is-on">Atenção imediata</span><span class="is-off"><i class="fas fa-check-circle"></i> Nenhuma pendência</span></div>
            </div>
        </div>

    </div>

    <!-- Card principal com abas -->
    <div class="cmg-card">

        <ul class="nav cmg-tabs" id="myTab2" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="ordemViagem" data-toggle="tab" href="#ordem-servico" role="tab" aria-controls="ordem-servico" aria-selected="true">
                    <i class="fas fa-file-invoice"></i> O.S DIRTRANS
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pagamento-individual" data-toggle="tab" href="#pag-individual" role="tab" aria-controls="pag-individual" aria-selected="false">
                    <i class="fas fa-wallet"></i> Pagamento de veículo
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="devolucao-individual" data-toggle="tab" href="#dev-individual" role="tab" aria-controls="dev-individual" aria-selected="false">
                    <i class="fas fa-undo"></i> Devolução de veículo
                </a>
            </li>
        </ul>

        <div class="cmg-card__body">
            <div class="tab-content" id="myTab3Content">

                <!-- ===== O.S DIRTRANS ===== -->
                <div class="tab-pane fade show active" id="ordem-servico" role="tabpanel" aria-labelledby="ordemViagem">
                    <div class="cmg-toolbar">
                        <div class="cmg-search">
                            <!-- <i class="fas fa-search"></i> -->
                            <input class="form-control" type="search" placeholder="Buscar por número da O.S ou solicitante…" aria-label="Buscar ordem de serviço" id="pesquisa-os" autocomplete="off">
                        </div>
                        <span class="cmg-toolbar__help"><i class="fas fa-info-circle"></i> O.S homologadas, aguardando ou em andamento</span>
                    </div>

                    <div class="cmg-table-wrap">
                        <table class="table cmg-table">
                            <thead>
                                <tr>
                                    <th scope="col">Número O.S</th>
                                    <th scope="col">Pagamento</th>
                                    <th scope="col" class="d-none d-md-table-cell">Solicitante</th>
                                    <th scope="col" class="text-center d-none d-md-table-cell">Início da missão</th>
                                    <th scope="col" class="text-center d-none d-md-table-cell">Fim da missão</th>
                                    <th scope="col" class="text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-ordem-servico"></tbody>
                        </table>
                    </div>
                </div>

                <!-- ===== PAGAMENTO VEÍCULO ===== -->
                <div class="tab-pane fade" id="pag-individual" role="tabpanel" aria-labelledby="pagamento-individual">
                    <div class="cmg-toolbar">
                        <div class="cmg-search">
                            <!-- <i class="fas fa-search"></i> -->
                            <input class="form-control" type="search" placeholder="Buscar por placa, modelo ou categoria…" aria-label="Buscar veículo para pagamento" id="pesquisa-veiculo-pag-individual" autocomplete="off">
                        </div>
                        <span class="cmg-toolbar__help"><i class="fas fa-info-circle"></i> Veículos disponíveis para pagamento</span>
                    </div>

                    <div class="cmg-table-wrap">
                        <table class="table cmg-table">
                            <thead>
                                <tr>
                                    <th>Veículo</th>
                                    <th class="d-none d-md-table-cell">Patrimônio</th>
                                    <th class="d-none d-md-table-cell">Tipo locação</th>
                                    <th class="d-none d-md-table-cell">Categoria</th>
                                    <th class="d-none d-md-table-cell">Abastecimento</th>
                                    <th class="d-none d-md-table-cell">Sinistro</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-pagamento-veiculo"></tbody>
                        </table>
                    </div>
                </div>

                <!-- ===== DEVOLUÇÃO VEÍCULO ===== -->
                <div class="tab-pane fade" id="dev-individual" role="tabpanel" aria-labelledby="devolucao-individual">
                    <div class="cmg-toolbar">
                        <div class="cmg-search">
                            <!-- <i class="fas fa-search"></i> -->
                            <input class="form-control" type="search" placeholder="Buscar por placa, modelo ou categoria…" aria-label="Buscar veículo para devolução" id="pesquisa-veiculo-dev-individual" autocomplete="off">
                        </div>
                        <span class="cmg-toolbar__help"><i class="fas fa-info-circle"></i> Veículos em missão aguardando devolução</span>
                    </div>

                    <div class="cmg-table-wrap">
                        <table class="table cmg-table">
                            <thead>
                                <tr>
                                    <th>Veículo</th>
                                    <th class="d-none d-md-table-cell">CheckList</th>
                                    <th class="d-none d-md-table-cell">Deslocamento</th>
                                    <th class="d-none d-md-table-cell">Missão</th>
                                    <th class="d-none d-md-table-cell">Data saída</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-devolucao-veiculo"></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>

<?php
include_once 'modals/devolucao_veiculo_missao.php';
include_once 'modals/devolucao_ficha_locacao.php';
include_once 'modals/pagamento_veiculo_missao.php';
include_once 'modals/visualizacao_pagamento_veiculo.php';
include_once 'modals/atrelar_veiculo_missao.php';
include_once 'modals/devolucao_pagamento_veiculo.php';
include_once 'modals/pagamento_veiculo_devolucao.php';
include_once 'modals/inserir_sinistro_veiculo.php';
include_once 'modals/editar_devolucao_pagamento.php';
include_once 'modals/visualizar_os.php';
include_once 'modals/pagar_veiculo_os.php';
include_once 'modals/cadastrar_ficha_locacao.php';
include_once 'modals/pagamento_individual_veiculo.php';
?>
<script src="app/despachante/home/home.js?v=<?= time() ?>"></script>
