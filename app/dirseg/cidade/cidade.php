
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="container">
                            <div class="d-flex justify-content-between">
                                <div class="form-inline mr-auto">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="pesquisar" aria-label="Search" id="pesquisar-cidade">
                                        <button class="btn" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <button class="btn" type="button">
                                    <a href="#" class="btn btn-icon btn-success btn-cad-cidade" data-toggle="modal" data-target="#cadastrarCidadeModal">
                                        <i class="fas fa-check"></i>CADASTRAR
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
                                        <th scope="col">Cidade</th>
                                        <th scope="col">Região</th>
                                        <th scope="col">Unidade</th>
                                        <th scope="col">Ação</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-cidade">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'modals/cad_cidade.php';
include_once 'modals/edit_cidade.php';
include_once 'modals/edit_cidade_detalhe.php';
include_once 'modals/cad_cidade_detalhe.php';
include_once 'modals/visual_cidade_detalhe.php';
include_once 'modals/map_cad_cidade_detalhe.php';
?>

<script src="app/dirseg/cidade/cidade.js"></script>

<script
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC5QQCSBc3yZK3qKMY7ncm6Mp_X3ggMJM8&callback=initMap&libraries=places&v=weekly" defer>
</script>