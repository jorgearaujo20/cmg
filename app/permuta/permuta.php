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
                                            <input class="form-control" type="search" placeholder="Pesquise Permuta" aria-label="Search" id="pesquisa-permuta">
                                            <button class="btn" type="button">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>                                   
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col">Permutado</th>
                                            <th scope="col" class="text-center">Escalado</th>
                                            <th scope="col">Permutante</th>
                                            <th scope="col" class="text-center">Permuta</th>
                                            <th scope="col" class="text-center">Motivo</th>
                                            <th scope="col" class="text-center">Autorização</th>
                                            <th scope="col" class="text-center">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-permuta"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

</section>

<?php 
?>

<script src="app/permuta/permuta.js"></script>