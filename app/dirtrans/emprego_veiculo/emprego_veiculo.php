<section class="section animate__animated animate__backInDown">
    <div class="section-body" style="font-size:12px;">

        <div class="row mb-3">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm" id="kpi-pico-frota">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0 text-dark font-weight-bold">Pico de Veículos na Rua</h6>
                        <span class="badge badge-info" style="font-size: 10px;">Busca Personalizada</span>
                    </div>

                    <div class="card-body text-center py-3">
                        <div class="row mb-3 px-2">
                            <div class="col-5 px-1">
                                <input type="date" class="form-control form-control-sm" id="filtro_data_inicio" title="Data Inicial">
                            </div>
                            <div class="col-5 px-1">
                                <input type="date" class="form-control form-control-sm" id="filtro_data_fim" title="Data Final">
                            </div>
                            <div class="col-2 px-1">
                                <button type="button" class="btn btn-sm btn-primary w-100" id="btn-buscar-pico" title="Pesquisar">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="loader text-muted font-italic py-2" style="display: none;">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Analisando período...
                        </div>

                        <div class="kpi-resultado" style="display: none;">
                            <h2 class="font-weight-bold text-dark mb-0" style="font-size: 2.5rem;" id="total-veiculos">0</h2>
                            <span class="text-muted d-block mb-3" style="font-size: 11px;">Veículos Fora simultaneamente</span>

                            <div class="border-top pt-2">
                                <span class="text-muted" style="font-size: 12px;">
                                    Dia de maior movimento: <br>
                                    <strong class="text-primary" id="dia-pico" style="font-size: 14px;">--/--/----</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="container-fluid px-0">
                            <div class="d-flex justify-content-between">
                                <div class="form-inline mr-auto">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="Pesquise Local" aria-label="Search" id="pesquisa">
                                        <button class="btn" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <button class="btn btn-warning" type="button" id="visao-geral">
                                    VISÃO GERAL
                                </button>&nbsp;
                                <button class="btn btn-success" type="button" id="cadastro">
                                    Novo Local Empréstimo
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Local</th>
                                        <th scope="col" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="lista"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php
include_once 'modals/cadastrar.php';
include_once 'modals/editar.php';
include_once 'modals/visualizar.php';
include_once 'modals/visao_geral.php';
include_once 'modals/inserir_veiculo_emprestado.php';
?>

<script src="app/dirtrans/emprego_veiculo/emprego_veiculo.js?v=<?= time() ?>"></script>