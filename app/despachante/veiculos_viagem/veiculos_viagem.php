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
                                    <button class="btn btn-warning" id="impressao-lista">Imprimir</button>                               
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col">Veículo</th>
                                            <th scope="col" class="d-none d-sm-table-cell">Pagamento</th>
                                            <th scope="col">Ordem Serviço</th>
                                            <th scope="col">Missão</th>
                                            <th scope="col" class="d-none d-sm-table-cell">Cartão Abastecimento</th>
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

<script src="app/despachante/veiculos_viagem/veiculos_viagem.js"></script>