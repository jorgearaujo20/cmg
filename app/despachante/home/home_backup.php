<section class="section animate__animated animate__backInDown">
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="container">
                        <ul class="nav nav-tabs" id="myTab2" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="ordemViagem" data-toggle="tab" href="#ordem-servico" role="tab"
                                    aria-selected="true">O.S DIRTRANS</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pagamento-individual" data-toggle="tab" href="#pag-individual" role="tab"
                                    aria-selected="false">PAGAMENTO VEÍCULO</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="devolucao-individual" data-toggle="tab" href="#dev-individual" role="tab"
                                    aria-selected="false">DEVOLUÇÃO VEÍCULO</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-bordered" id="myTab3Content">
                            <div class="tab-pane fade show active" id="ordem-servico" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between">
                                            <div class="form-inline mr-auto">
                                                <div class="search-element">
                                                    <input class="form-control" type="search" placeholder="Pesquise" aria-label="Search" id="pesquisa-os">
                                                    <button class="btn" type="button">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <!-- <button type="button" class="btn btn-primary btn-icon icon-left btn-ajuda">
                                                <i class="fas fa-question"></i> Ajuda
                                            </button> -->
                                        </div>
                                        <em><i class="text-danger">Pesquise pelo número da O.S ou pelo solicitante</i></em>
                                        <div class="card-body">
                                            <div class="table-responsive-md">
                                                <table class="table table-bordered table-hover" style="font-size:10px;">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" rowspan="2">Número O.S</th>
                                                            <th scope="col" rowspan="2">Pagamento</th>
                                                            <th scope="col" rowspan="2" class="text-center d-none d-md-table-cell">Solicitante</th>
                                                            <th scope="col" colspan="2" class="text-center d-none d-md-table-cell">Missão</th>
                                                            <th scope="col" rowspan="2" class="text-center">Açoes</th>
                                                        </tr>
                                                        <tr>
                                                            <th scope="col" class="text-center d-none d-md-table-cell">Início</th>
                                                            <th scope="col" class="text-center d-none d-md-table-cell">Fim</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="lista-ordem-servico"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pag-individual" role="tabpanel">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                                        <div class="form-inline mr-auto">
                                            <div class="search-element">
                                                <input class="form-control" type="search" placeholder="Placa,Modelo,Categoria" aria-label="Search" id="pesquisa-veiculo-pag-individual">
                                                <button class="btn" type="button">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12" style="font-size:10px;">
                                        <div class="table-responsive-sm">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Veículo</th>
                                                        <th class="d-none d-md-table-cell">Patrimônio</th>
                                                        <th class="d-none d-md-table-cell">Tipo Locação</th>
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
                                </div>
                            </div><!-- pag-individual -->
                            <div class="tab-pane fade" id="dev-individual" role="tabpanel">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                                        <div class="form-inline mr-auto">
                                            <div class="search-element">
                                                <input class="form-control" type="search" placeholder="Placa,Modelo,Categoria" aria-label="Search" id="pesquisa-veiculo-dev-individual">
                                                <button class="btn" type="button">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12" style="font-size:10px;">
                                        <div class="table-responsive-sm">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Veículo</th>
                                                        <th class="d-none d-md-table-cell d-md-table-cell">CheckList</th>
                                                        <th class="d-none d-md-table-cell">Deslocamento</th>
                                                        <th class="d-none d-md-table-cell d-md-table-cell">Missão</th>
                                                        <th class="d-none d-md-table-cell">Data Saída</th>
                                                        <th class="text-center">Ações</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="lista-devolucao-veiculo"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- dev-individual -->
                        </div>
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
//include_once 'modals/pagamento_veiculo_individual.php'; //Abre a lista para pagamento individual do veículo na lista PAGAMENTO VEÌCULO
include_once 'modals/atrelar_veiculo_missao.php';
include_once 'modals/devolucao_pagamento_veiculo.php';
include_once 'modals/pagamento_veiculo_devolucao.php';
include_once 'modals/inserir_sinistro_veiculo.php';
include_once 'modals/editar_devolucao_pagamento.php';
include_once 'modals/visualizar_os.php';
include_once 'modals/pagar_veiculo_os.php';
include_once 'modals/cadastrar_ficha_locacao.php';
include_once 'modals/pagamento_individual_veiculo.php'; //Abre o veículo escolhido para pagar individualmente
?>
<script src="app/despachante/home/home.js?v=<?=time()?>"></script>
