<style>
    /* Suaviza as bordas da tabela e centraliza o conteúdo verticalmente */
    .table-moderna th {
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-top: none;
        border-bottom: 2px solid #e9ecef !important;
    }

    .table-moderna td {
        vertical-align: middle;
        font-size: 13px;
        color: #495057;
        border-top: 1px solid #f1f3f5;
    }

    /* Estilo para o input com ícone acoplado */
    .input-group-custom .form-control:focus {
        box-shadow: none;
        border-color: #ced4da;
    }
</style>

<section class="section animate__animated animate__backInDown">
    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="card shadow-sm border-0" style="border-radius: 10px;">

                    <div class="card-header bg-white pt-4 pb-3" style="border-radius: 10px 10px 0 0;">

                        
                        <div class="d-flex justify-content-between align-items-center w-100">

                            <div>
                                <div class="input-group shadow-sm" style="border-radius: 5px; overflow: hidden; height: 38px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0 text-muted" style="height: 38px;">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input class="form-control border-left-0" type="date" id="pesquisa-livro" title="Pesquisar por data" style="height: 38px; box-shadow: none; outline: none;">
                                </div>
                            </div>

                            <div>
                                <button class="btn btn-success shadow-sm" type="button" id="btn-cad-livro" style="border-radius: 5px; font-weight: 500; height: 38px;">
                                    <i class="fas fa-plus-circle mr-1"></i> Cadastrar Livro
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-moderna mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center">Número</th>
                                        <th scope="col" class="text-center">Chefe Operações</th>
                                        <th scope="col" class="text-center">Data</th>
                                        <th scope="col" class="text-center">Assinatura CMT</th>
                                        <th scope="col" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-livro">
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
include_once 'modals/cad_livro.php';
include_once 'modals/visual_livro.php';
include_once 'modals/add_pessoal_servico.php';
?>

<script src="app/despachante/livro/livro.js?v=<?= time() ?>"></script>