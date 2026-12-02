<section class="section animate__animated animate__backInDown">

    <div id="mostra-body">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="container">
                                <div class="d-flex justify-content-between">
                                    <div class="form-inline mr-auto">
                                        <div class="search-element">
                                            <input class="form-control" type="search" placeholder="Pesquise nome Missão" aria-label="Search" id="pesquisa-missao">
                                            <button class="btn" type="button">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button class="btn" type="button">
                                        <a href="#" class="btn btn-icon btn-success btn-cad-missao" data-toggle="modal" data-target="#cadastrarMissaoModalCenter">
                                            <i class="fas fa-plus"></i>NOVA PRECURSÃO
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- <div class="table-responsive"> -->
                                <table class="table" style="font-size: 11px;">
                                    <thead>
                                        <tr>
                                            <th scope="col">Missão</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Açoes</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-missao"></tbody>
                                </table>
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="mostra-map" class="d-none">

        <div class="card">
            <div class="card-body">
                <table class="table" style="font-size:12px">
                    <thead>
                        <tr>
                            <th scope="col"><strong> Missão: </strong> <span id="nome-missao"></span></th>
                            <th scope="col"><strong> Coordenação: </strong> <span id="nome-coord"></span></th>
                            <th scope="col"><strong> Supervisão: </strong> <span id="nome-super"></span></th>
                        </tr>
                    </thead>
                </table>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="inputEmail4">Origem</label>
                        <input type="text" class="form-control" id="origem" disabled>
                        <input type="hidden" id="origem_lat">
                        <input type="hidden" id="origem_lng">
                        <table class="table" style="font-size:10px">
                            <thead>
                                <tr>
                                    <th scope="col"><strong> Latitude: </strong> <span id="latitude"></span></th>
                                    <th scope="col"><strong> Longitude: </strong> <span id="longitude"></span></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="destino">Destino</label>
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="destino" placeholder="pesquise Destino">
                                <input type="hidden" class="id_missao" name="id_missao">
                                <input type="hidden" class="id_cidade" name="id_cidade">
                                <input type="hidden" id="zph_lat_lng" name="zph_lat_lng">
                                <table class="table" style="font-size:10px">
                                    <thead>
                                        <tr>
                                            <th scope="col"><strong> Distância: </strong> <span id="distancia"></span></th>
                                            <th scope="col"><strong> Tempo: </strong> <span id="tempo"></span></th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
</section>

<?php
include_once 'modals/cad_missao.php';
include_once 'modals/visual_precussao.php';
include_once 'modals/visual_cidade_detalhe.php';
include_once 'modals/add_efetivo_precursao.php';

include_once 'modals/editar_local_pouso_precursao.php';
include_once 'modals/editar_deslocamento_precursao.php';

include_once 'modals/cadastrar_cidade_precursao.php';
include_once 'modals/local_pouso_precursao.php';
include_once 'modals/deslocamento_precursao.php';

include_once 'modals/edit_cidade_detalhe.php';
include_once 'modals/map_cad_cidade_detalhe.php';
?>

<script src="app/dirseg/home/home.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC5QQCSBc3yZK3qKMY7ncm6Mp_X3ggMJM8&callback=initMap&libraries=places&v=weekly" defer>
</script>