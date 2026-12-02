<link rel="stylesheet" href="assets/css/cmg-design.css?v=<?= filemtime(__DIR__ . '/../../assets/css/cmg-design.css') ?>">

<section class="section cmg-dash">

    <!-- Cabeçalho institucional -->
    <header class="cmg-header">
        <div class="cmg-header__brand">
            <img src="assets/img/cmg_brasao.png" alt="Brasão da Casa Militar do Governador" class="cmg-header__logo">
            <div>
                <p class="cmg-header__eyebrow">Casa Militar do Governador · DIRTRANS</p>
                <h1 class="cmg-header__title">Gestão de Frota</h1>
            </div>
        </div>
        <span class="cmg-header__meta tnum">
            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y') ?>
        </span>
    </header>

    <!-- Resumo da frota -->
    <div class="cmg-kpis" id="painel-resumo-frota">
        <div class="cmg-kpi cmg-kpi--total">
            <div class="cmg-kpi__icon"><i class="fas fa-car"></i></div>
            <div class="cmg-kpi__body">
                <div class="cmg-kpi__label">Frota ativa</div>
                <div class="cmg-kpi__value" id="kpi-frota-ativos">–</div>
                <div class="cmg-kpi__hint cmg-kpi__hint--muted">Veículos com status ativo</div>
            </div>
        </div>
        <div class="cmg-kpi cmg-kpi--livre">
            <div class="cmg-kpi__icon"><i class="fas fa-check-circle"></i></div>
            <div class="cmg-kpi__body">
                <div class="cmg-kpi__label">Disponíveis</div>
                <div class="cmg-kpi__value" id="kpi-frota-disponiveis">–</div>
                <div class="cmg-kpi__hint cmg-kpi__hint--muted">Na base, prontos para uso</div>
            </div>
        </div>
        <div class="cmg-kpi cmg-kpi--uso">
            <div class="cmg-kpi__icon"><i class="fas fa-route"></i></div>
            <div class="cmg-kpi__body">
                <div class="cmg-kpi__label">Indisponíveis</div>
                <div class="cmg-kpi__value" id="kpi-frota-indisponiveis">–</div>
                <div class="cmg-kpi__hint cmg-kpi__hint--muted">Com pagamento em aberto</div>
            </div>
        </div>
        <div class="cmg-kpi cmg-kpi--off">
            <div class="cmg-kpi__icon"><i class="fas fa-ban"></i></div>
            <div class="cmg-kpi__body">
                <div class="cmg-kpi__label">Inativos</div>
                <div class="cmg-kpi__value" id="kpi-frota-inativos">–</div>
                <div class="cmg-kpi__hint cmg-kpi__hint--muted">Fora de operação</div>
            </div>
        </div>
    </div>

    <!-- Lista de veículos -->
    <div class="cmg-card">
        <div class="cmg-card__body">

            <div class="cmg-toolbar">
                <div class="cmg-search">
                    <i class="fas fa-search"></i>
                    <input class="form-control" type="search" placeholder="Pesquisar placa, modelo, categoria ou tipo…" aria-label="Pesquisar veículo" id="pesquisa-veiculo" autocomplete="off">
                </div>

                <div class="cmg-toolbar__actions">
                    <a href="#" class="btn cmg-btn cmg-btn--ghost" id="btn-veiculos-em-missao">
                        <i class="fas fa-route"></i> Veículos em missão
                    </a>
                    <a href="#" class="btn cmg-btn cmg-btn--ghost" id="btn-analise-pico">
                        <i class="fas fa-chart-line"></i> Análise de pico
                    </a>
                    <a href="app/veiculo/excel/veiculos.php" class="btn cmg-btn cmg-btn--ghost">
                        <i class="fas fa-file-excel"></i> Gerar Excel
                    </a>
                    <a href="#" class="btn cmg-btn cmg-btn--primary btn-cad-missao" data-toggle="modal" data-target="#adicionarVeiculoModal">
                        <i class="fas fa-plus"></i> Adicionar veículo
                    </a>
                </div>
            </div>

            <div class="cmg-table-wrap">
                <table class="table cmg-table">
                    <thead>
                        <tr>
                            <th scope="col">Veículo</th>
                            <th scope="col" class="d-none d-md-table-cell">Categoria</th>
                            <th scope="col" class="d-none d-md-table-cell">Patrimônio</th>
                            <th scope="col" class="d-none d-md-table-cell">Abastecimento</th>
                            <th scope="col">Disponibilidade</th>
                            <th scope="col" class="text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="lista-veiculo"></tbody>
                </table>
            </div>
            <p class="cmg-toolbar__help" style="margin: 12px 0 0;" id="lista-veiculo-legenda">
                <i class="fas fa-info-circle"></i> Sem pesquisa, são exibidos os 10 veículos cadastrados mais recentemente.
            </p>

        </div>
    </div>

</section>

<?php
// Modais da página (incluídos na ordem original)
$modaisObrigatorios = [
    'lista_veiculo_disponibilidade',
    'adicionar_veiculo',
    'editar_veiculo',
    'visual_veiculo',
    'inserir_sinistro_veiculo',
    'visualizar_os_oficina',
    'devolucao_ficha_locacao',
    'editar_locacao_entrada',
    'cadastrar_ficha_locacao',
    'inserir_veiculo_substituto_locacao'
];

foreach ($modaisObrigatorios as $modalFile) {
    $filePath = __DIR__ . "/modals/{$modalFile}.php";
    if (file_exists($filePath)) {
        include_once $filePath;
    }
}
?>

<script src="app/veiculo/veiculo.js?v=<?= filemtime(__DIR__ . '/veiculo.js') ?>"></script>
