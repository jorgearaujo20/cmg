<section class="section animate__animated animate__backInDown" style="font-size:12px;">

    <div id="mostra-body">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="container">
                                <div class="d-flex justify-content-between">
                                    <div class="form-inline mr-auto">
                                        <div class="search-element">
                                            <input class="form-control" type="search" placeholder="Pesquise placa ou modelo" aria-label="Search" id="pesquisa-veiculo">
                                            <button class="btn" type="button">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button class="btn" type="button">
                                        <a href="app/oficina/veiculo/excel/veiculos.php" class="btn btn-info">
                                            <i class="fas fa-file-excel"></i>&nbsp;GERAR EXCEL
                                        </a>
                                    </button>
                                    <button class="btn" type="button">
                                        <a href="#" class="btn btn-icon btn-success" data-toggle="modal" data-target="#adicionarVeiculoModal">
                                            <i class="fas fa-plus"></i>ADICIONAR VEÍCULO
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col" rowspan="2">Veículo</th>
                                            <th rowspan="2">Situação</th>
                                            <th rowspan="2">Categoria</th> 
                                            <th rowspan="2">Patrimônio</th>
                                            <th class="text-center" colspan="4">QUILOMETRAGENS</th>   
                                            <th class="text-center" rowspan="2">Açoes</th>                                            
                                        </tr>
                                        <tr>
                                            <th class="text-center">Inicial</th> 
                                            <th class="text-center">Final</th>  
                                            <th class="text-center">Rodados</th> 
                                            <th class="text-center">Revisão</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-veiculo"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<?php
include_once 'modals/adicionar_veiculo.php';
include_once 'modals/editar_veiculo.php';
include_once 'modals/visual_veiculo.php';
include_once 'modals/inserir_sinistro_veiculo.php';
?>

<script src="app/oficina/veiculo/veiculo.js"></script>