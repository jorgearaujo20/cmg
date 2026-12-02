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
                                            <input class="form-control" type="search" placeholder="Pesquise placa ou modelo" aria-label="Search" id="pesquisa-peca">
                                            <button class="btn" type="button">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                   <!--  <button class="btn" type="button">
                                        <a href="app/oficina/veiculo/excel/veiculos.php" class="btn btn-info">
                                            <i class="fas fa-file-excel"></i>&nbsp;GERAR EXCEL
                                        </a>
                                    </button> -->
                                    <button class="btn" type="button">
                                        <a href="#" class="btn btn-icon btn-success" data-toggle="modal" data-target="#cadastrarPecaModal">
                                            <i class="fas fa-plus"></i> ADICIONAR PEÇAS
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
                                            <th class="text-center">Peça</th>
                                            <th class="text-center">Quantidade</th>
                                            <th class="text-center">Veículo</th>
                                            <th class="text-center">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-pecas"></tbody>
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
    include_once 'modals/cadastrar.php';
    include_once 'modals/detalhes.php';
    include_once 'modals/editar.php';
?>

<script src="app/oficina/pecas/peca.js?v=<?=time()?>"></script>