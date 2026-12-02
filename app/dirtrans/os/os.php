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
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">N° O.S</th>
                                    <th scope="col">Solicitante</th>
                                    <th scope="col">Data</th>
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

</section>

<?php
include_once 'modals/editar.php';
include_once 'modals/visualizar.php';
?>

<script src="app/dirtrans/os/os.js"></script>