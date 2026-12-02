<section class="section animate__animated animate__backInDown">

    <div class="section-body">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="container">
                            <div class="d-flex justify-content-between">
                                <div class="form-inline mr-auto">
                                    <div class="search-element">
                                        <input class="form-control" type="search" placeholder="Pesquise Veículo" aria-label="Search" id="search-car">
                                        <button class="btn" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <table class="table" style="font-size:12px;">
                            <thead>
                                <tr>
                                    <th scope="col">Veículo</th>
                                    <th scope="col">Motorista</th>
                                    <th scope="col" class="text-center">Data</th>
                                    <th scope="col" class="text-center">Açoes</th>
                                </tr>
                            </thead>
                            <tbody id="list-car"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<?php
include_once 'modals/views_details_checklist.php';
?>

<script src="app/oficina/checklist/checklist.js?v=<?=time()?>"></script>