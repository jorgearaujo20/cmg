<section class="section animate__animated animate__backInDown" style="font-size:12px;">

    <div id="mostra-body">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="container">
                                <div class="d-flex flex-row-reverse">
                                    <div class="p-2">
                                        <button type="button" class="btn btn-info" id="btn-pesquisa-periodo">Pesquisar</button>
                                        <button type="button" class="btn btn-warning" id="btn-imprimir-locacao">
                                            <i class="fas fa-print"></i> Imprimir
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive-md">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Placa</th>
                                            <th>Modelo</th>
                                            <th class="text-center">Categoria</th>
                                            <th class="text-center">Disponibilidade</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-veiculo"></tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<?php
?>

<script src="app/dirtrans/locacao/locacao.js?v=<?= time() ?>"></script>