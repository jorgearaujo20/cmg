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
                                        <input class="form-control" type="search" placeholder="Pesquise nome ou matrícula" aria-label="Search" id="pesquisa-usuario">
                                        <button class="btn" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <button class="btn" type="button">
                                <a href="app/dirtrans/usuario/excel/usuarios.php" class="btn btn-info">                                
                                    <i class="fas fa-file-excel"></i>&nbsp;GERAR EXCEL
                                </a></button>
                                <button class="btn btn-success" type="button" id="cadastro-usuario">
                                    Novo Usuário
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" class="d-none d-sm-table-cell">Matrícula</th>
                                        <th scope="col" class="d-none d-sm-table-cell">Posto/Graduação</th>
                                        <th scope="col">Nome</th>
                                        <th scope="col" class="d-none d-sm-table-cell">Habilitação</th>
                                        <th scope="col">Açoes</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-usuario"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<?php
include_once 'modals/cadastrar_usuario.php';
include_once 'modals/editar_usuario.php';
include_once 'modals/visualizar_usuario.php';
?>

<script src="app/dirtrans/usuario/usuario.js"></script>