<section class="section animate__animated animate__backInDown">

        <div class="section-body" style="font-size:12px;">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="container">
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
                                            <th scope="col" class="text-center">Açoes</th>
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

<script src="app/dirtrans/emprestimo/emprestimo.js?v=<?=time()?>"></script>