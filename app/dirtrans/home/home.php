<!-- Mesmo padrão visual do painel da despachante (arquivo próprio desta pasta) -->
<link rel="stylesheet" href="app/dirtrans/home/home.css?v=<?= filemtime(__DIR__ . '/home.css') ?>">

<section class="section cmg-dash">

    <!-- Cabeçalho institucional -->
    <header class="cmg-header">
        <div class="cmg-header__brand">
            <img src="assets/img/cmg_brasao.png" alt="Brasão da Casa Militar do Governador" class="cmg-header__logo">
            <div>
                <p class="cmg-header__eyebrow">Casa Militar do Governador · DIRTRANS</p>
                <h1 class="cmg-header__title">Painel da Diretoria de Transportes</h1>
            </div>
        </div>
        <span class="cmg-header__meta tnum">
            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y') ?>
        </span>
    </header>

    <!-- Card principal com abas -->
    <div class="cmg-card">

        <ul class="nav cmg-tabs" id="my-dirseg" role="tablist">
            <li class="nav-item">
                <a class="nav-link show active" id="missao-veiculo" data-toggle="tab" href="#missaoVeiculo" role="tab" aria-controls="missaoVeiculo" aria-selected="true">
                    <i class="fas fa-file-invoice"></i> Ordens de serviço
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="status-veiculo" data-toggle="tab" href="#situacao-veiculos" role="tab" aria-controls="situacao-veiculos" aria-selected="false">
                    <i class="fas fa-truck"></i> Situação dos veículos
                </a>
            </li>
        </ul>

        <div class="cmg-card__body">
            <div class="tab-content" id="my-distrans">

                <!-- ===== ORDENS DE SERVIÇO ===== -->
                <div class="tab-pane fade show active" id="missaoVeiculo" role="tabpanel" aria-labelledby="missao-veiculo">

                    <div class="cmg-toolbar">
                        <p class="cmg-total"><strong id="total-os">0</strong> ordens de serviço</p>
                        <div class="cmg-actions">
                            <button class="cmg-btn cmg-btn--ghost" type="button" id="pesquisa-personalizada">
                                <i class="fas fa-filter"></i> Pesquisar
                            </button>
                            <button class="cmg-btn cmg-btn--gold" type="button" id="criar-os">
                                <i class="fas fa-plus"></i> Criar O.S
                            </button>
                        </div>
                    </div>

                    <!-- PC: tabela (≥768px) -->
                    <div class="d-none d-md-block">
                        <div class="cmg-table-wrap">
                            <table class="table cmg-table">
                                <thead>
                                    <tr>
                                        <th scope="col" rowspan="2">Número O.S</th>
                                        <th scope="col" rowspan="2">Pagamento</th>
                                        <th scope="col" rowspan="2" class="text-center">Assinatura</th>
                                        <th scope="col" rowspan="2">Solicitante</th>
                                        <th scope="col" rowspan="2">Cidade</th>
                                        <th scope="col" colspan="2" class="text-center">Período da missão</th>
                                        <th scope="col" rowspan="2" class="text-right">Ações</th>
                                    </tr>
                                    <tr>
                                        <th scope="col" class="text-center">Início</th>
                                        <th scope="col" class="text-center">Fim</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-ordem-servico"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Celular: cards (<768px) -->
                    <div class="d-block d-md-none" id="lista-ordem-servico-cards"></div>

                    <!-- Paginação (compartilhada PC/celular) -->
                    <div class="pagination-container-cmg" id="paginacao-os"></div>

                    <div id="btn-print-os-custom" class="mt-3"></div>
                </div>

                <!-- ===== SITUAÇÃO DOS VEÍCULOS ===== -->
                <div class="tab-pane fade" id="situacao-veiculos" role="tabpanel" aria-labelledby="status-veiculo">

                    <div class="cmg-toolbar">
                        <span class="cmg-toolbar__help"><i class="fas fa-info-circle"></i> Veículos em missão ativa ou deslocamento externo que ainda não registraram o KM de chegada</span>
                    </div>

                    <div class="cmg-filters">
                        <div class="cmg-search">
                            <!-- <i class="fas fa-search"></i> -->
                            <input class="form-control" type="search" placeholder="Buscar por placa, modelo ou categoria…" aria-label="Buscar veículo" id="search-person-car" autocomplete="off">
                        </div>

                        <select class="form-control" id="select-cidade" aria-label="Filtrar por cidade">
                        </select>

                        <div class="cmg-period">
                            <input class="form-control" type="date" id="date1" aria-label="Data inicial">
                            <span>até</span>
                            <input class="form-control" type="date" id="date2" aria-label="Data final">
                            <button class="cmg-btn cmg-btn--ghost" type="button" id="btn-pesquisa-data">Filtrar</button>
                        </div>
                    </div>

                    <div id="accordion"></div>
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
