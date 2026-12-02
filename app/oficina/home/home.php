<section class="section animate__animated animate__backInDown">

    <div class="section-body" style="font-size:12px;">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12" id="alert-revisao-veiculo">
                
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="container">
                            <div class="container">
                                <ul class="nav nav-tabs" id="myTab2" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="OSsinistro" data-toggle="tab" href="#os-sinistro" role="tab"
                                            aria-selected="true">O.S SINISTRO</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="OSavarias" data-toggle="tab" href="#os-avarias" role="tab"
                                            aria-selected="false">O.S AVARIAS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="OSrevisao" data-toggle="tab" href="#os-revisao" role="tab"
                                            aria-selected="false">O.S REVISÃO</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="ListaVeiculoRevisao" data-toggle="tab" href="#lista-veiculo-revisao" role="tab"
                                            aria-selected="false">LISTA VEÍCULOS REVISÃO</a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-bordered" id="myTab3Content">
                                    <div class="tab-pane fade show active" id="os-sinistro" role="tabpanel">
                                        <div class="container">
                                            <div class="d-flex justify-content-between">
                                                <div class="form-inline mr-auto">
                                                    <div class="search-element">
                                                        <input class="form-control" type="search" placeholder="Placa ou Modelo" aria-label="Search" id="pesquisa-os-sinistro">
                                                        <button class="btn" type="button">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body" style="font-size:11px;">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>O.S</th>
                                                            <th>Veículo</th>
                                                            <th>Patrimônio</th>
                                                            <th>Situação</th>
                                                            <th>Data</th>
                                                            <th class="text-center">Ações</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="lista-os-sinistro"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="os-avarias" role="tabpanel">
                                        <div class="container">
                                            <div class="d-flex justify-content-between">
                                                <div class="form-inline mr-auto">
                                                    <div class="search-element">
                                                        <input class="form-control" type="search" placeholder="Pesquise numero O.S" aria-label="Search" id="pesquisa-os-avaria">
                                                        <button class="btn" type="button">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body" style="font-size:11px;">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>O.S</th>
                                                            <th>Veículo</th>
                                                            <th>Patrimônio</th>
                                                            <th>Situação</th>
                                                            <th>Data</th>
                                                            <th class="text-center">Ações</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="lista-os-avaria"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="os-revisao" role="tabpanel">
                                        <div class="container">
                                            <div class="d-flex justify-content-between">
                                                <div class="form-inline mr-auto">
                                                    <div class="search-element">
                                                        <input class="form-control" type="search" placeholder="Pesquise O.S" aria-label="Search" id="pesquisa-os-revisao">
                                                        <button class="btn" type="button">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body" style="font-size:11px;">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>O.S</th>
                                                            <th>Veículo</th>
                                                            <th>KM</th>
                                                            <th>Patrimônio</th>
                                                            <th>Situação</th>
                                                            <th>Data</th>
                                                            <th class="text-center">Ações</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="lista-os-revisao"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="lista-veiculo-revisao" role="tabpanel">
                                        <div class="container">
                                            <div class="d-flex justify-content-between">
                                                <div class="form-inline mr-auto">
                                                    <div class="search-element">
                                                        <input class="form-control" type="search" placeholder="Pesquise Veículo" aria-label="Search" id="pesquisa-veiculo-revisao">
                                                        <button class="btn" type="button">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body" style="font-size:11px;">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-left">Veículo</th>
                                                            <th class="text-center">Situação</th>
                                                            <th class="text-center">Data</th>
                                                            <th class="text-center">Ações</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="lista-veiculo-revisao-os"></tbody>
                                                </table>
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
    </div>
    </div>

</section>

<?php
include_once 'modals/revisao_veiculo.php';
include_once 'modals/criar-os-revisao.php';
include_once 'modals/visualizar_os_oficina.php';
include_once 'modals/sinistro_os_frota_oficina.php';
include_once 'modals/sinistro_os_locado_oficina.php';
?>

<script src="app/oficina/home/home.js?v=<?=time()?>"></script>