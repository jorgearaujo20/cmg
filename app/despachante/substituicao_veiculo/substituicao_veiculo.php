<section class="section animate__animated animate__backInDown">

        <div class="section-body" style="font-size:11px;">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="container">
                                <div class="d-flex justify-content-between">
                                    <div class="form-inline mr-auto">
                                        <div class="search-element">
                                            <input class="form-control" type="search" placeholder="Pesquise placa modelo" aria-label="Search" id="pesquisa-veiculo">
                                            <button class="btn" type="button">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>   
                                    <button class="btn btn-success" id="cad-veiculo">CADASTRAR</button>                               
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col">Veículo Substituído</th>
                                            <th scope="col" class="d-none d-sm-table-cell">Data</th>
                                            <th scope="col">Veículo Substituto</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Motivo</th>
                                            <th scope="col">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-veiculos"></tbody>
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
?>

<script src="app/despachante/substituicao_veiculo/substituicao_veiculo.js"></script>