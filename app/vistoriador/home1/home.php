<section class="section animate__animated animate__backInDown">
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="container">

                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                                <div class="form-inline mr-auto">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="Placa,Modelo,Categoria" aria-label="Search" id="pesquisa-devolucao">
                                        <button class="btn" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>

                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-12 col-md-12" style="font-size:10px;">
                                <div class="table-responsive-sm">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Veículo</th>
                                                <th class="text-center">CheckList</th>
                                                <th class="d-none d-md-table-cell">Deslocamento</th>
                                                <th class="d-none d-md-table-cell d-md-table-cell">Missão</th>
                                                <th class="text-center">Data_Saída</th>
                                                <th class="text-center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lista-devolucao-veiculo"></tbody>
                                    </table>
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
    include_once 'modals/visualizar.php';
    include_once 'modals/devolucao.php';
?>

<script src="app/vistoriador/home/home.js"></script>