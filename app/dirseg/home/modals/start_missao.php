<div class="modal fade" id="inciarMissaoModalCenter" tabindex="-1" role="dialog" aria-labelledby="inciarMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="inciarMissaoTitle">Iniciar Missão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body">

                <form id="form-cad-precussao">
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
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button" id="pesquisar-destino">IR</button>
                                            </div>

                                            <table class="table" style="font-size:10px">
                                                <thead>
                                                    <tr>
                                                        <th scope="col"><strong> Latitude: </strong> <span id="distancia"></span></th>
                                                        <th scope="col"><strong> Longitude: </strong> <span id="tempo"></span></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="form-row">

                                <div id="map"></div>

                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="deslocamento">Descrição Deslocamento:</label>
                                    <input type="text" class="form-control" name="deslocamento" required>
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="deslocamento">Situação:</label><br>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="zph" name="situacao" class="custom-control-input" value="zph">
                                        <label class="custom-control-label" for="zph">ZPH</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="deslocamento" name="situacao" class="custom-control-input" value="deslocamento">
                                        <label class="custom-control-label" for="deslocamento">Deslocamento</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-3 d-none" id="mostra-modo">
                                    <label for="deslocamento">Modo:</label><br>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="andando" name="modo" class="custom-control-input" value="andando">
                                        <label class="custom-control-label" for="andando">Andando</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="carro" name="modo" class="custom-control-input" value="carro">
                                        <label class="custom-control-label" for="carro">Carro</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="outro" name="modo" class="custom-control-input" value="outro">
                                        <label class="custom-control-label" for="outro">Outro</label>
                                        <input type="text" id="input-outro" name="modo_outro" class="custom-control-input d-none">
                                    </div>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="data">Data:</label>
                                    <input type="date" class="form-control" id="data" name="data" required>
                                </div>


                                <div class="form-group col-md-4 mostra-dist-tempo d-none">
                                    <label for="distancia">Distância(metros):</label>
                                    <input type="number" class="form-control" id="distancia" name="distancia">
                                </div>
                                <div class="form-group col-md-4 mostra-dist-tempo d-none">
                                    <label for="tempo">Tempo:</label>
                                    <input type="time" class="form-control" id="tempo" name="tempo">
                                </div>


                                <div class="form-group col-md-6 d-none" id="mostra-video">
                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                            <label for="video">Video ZPH:</label>
                                            <input type="file" class="form-control" id="video" name="video">
                                            <input type="hidden" name="zph_lat_lng" id="zph_lat_lng">
                                        </div>
                                        <div class="form-group col-md-12" id="video_prewel">

                                        </div>
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                            <label for="arquivo">Arquivo:</label>
                                            <input type="file" class="form-control" id="arquivo" name="arquivo">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Observações</label>
                                            <textarea class="form-control" rows="3" name="observacao"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success" id="btn_cad_missao">Cadastrar</button>
            </div>
            </form>
        </div>
    </div>
</div>