<section class="section animate__animated animate__backInDown">

    <div class="section-body">
        <div id="alert">

        </div>
        <div class="row">
            <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="container">
                            <div class="d-flex justify-content-between">
                                <div class="form-inline mr-auto">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="Pesquise Permutas" aria-label="Search" id="pesquisa-permuta">
                                    </div>
                                </div>
                                <button class="btn btn-success" id="btn-cad-modal-permuta">
                                    Permutar
                                 </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="list-group" id="lista-permuta">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<?php

include_once 'modals/cad_permuta.php';
include_once 'modals/edit_permuta.php';
include_once 'modals/visual_permuta.php';

?>

<script src="app/carga_veiculo/permuta/permuta.js"></script>