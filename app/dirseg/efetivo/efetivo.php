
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
                                        <input class="form-control" type="search" placeholder="pesquisar" aria-label="Search" id="pesquisar-efetivo">
                                        <button class="btn" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <button class="btn" type="button">
                                    <a href="#" class="btn btn-icon btn-success btn-cad-efetivo" data-toggle="modal" data-target="#cadastrarEfetivoModal">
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
                                        <th scope="col">Matrícula</th>
                                        <th scope="col">Instituição</th>
                                        <th scope="col">Posto/Grad</th>
                                        <th scope="col">Nome</th>
                                        <th scope="col">Diretoria</th>
                                        <th scope="col">Ação</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-efetivo">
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
include_once 'modals/cad_efetivo.php';
include_once 'modals/edit_efetivo.php';
include_once 'modals/visualizar_efetivo.php';
?>

<script src="app/dirseg/efetivo/efetivo.js"></script>