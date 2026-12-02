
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
                                        <input class="form-control" type="search" placeholder="pesquisar" aria-label="Search" id="pesquisar-hospedagem">
                                        <button class="btn" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <button class="btn" type="button">
                                    <a href="#" class="btn btn-icon btn-success btn-cad-hospedagem" data-toggle="modal" data-target="#cadastrarHospedagemModal">
                                        <i class="fas fa-add"></i>NOVO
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
                                        <th scope="col">Nome Local</th>
                                        <th scope="col">Cidade</th>
                                        <th scope="col">Geolocalização</th>
                                        <th scope="col">Ação</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-hospedagem">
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
include_once 'modals/cad_hospedagem.php';
include_once 'modals/edit_hospedagem.php';
include_once 'modals/visual_hospedagem.php';
include_once 'modals/map_cad_cidade_detalhe.php';
?>

<script src="app/dirseg/hospedagem/hospedagem.js"></script>
