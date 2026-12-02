<div class="modal fade" id="cadPrecursaoModalCenter" tabindex="-1" role="dialog" aria-labelledby="cadPrecursaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadPrecursaoTitle">Cadastrar Precursão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cad-precussao">
                    <input type="hidden" id="id_missao" name="id_missao">
                    <input type="hidden" id="id_cidade_cad_precursao" name="id_cidade">
                    <input type="hidden" class="zph_lat_lng" name="zph_lat_lng">
                    <div class="card">
                        <div class="card-header text-danger">
                            Adicionando Precursão
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="form-row">

                                        <div class="form-group col-md-12">
                                            <label for="inputEmail4">Localização Atual</label>
                                            <input type="text" class="form-control origem" disabled>
                                            <input type="hidden" id="origem_lat">
                                            <input type="hidden" id="origem_lng">
                                            <table class="table" style="font-size:10px">
                                                <thead>
                                                    <tr>
                                                        <th scope="col"><strong> Latitude: </strong> <span class="latitude"></span></th>
                                                        <th scope="col"><strong> Longitude: </strong> <span class="longitude"></span></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div><!-- fim from-group -->

                                    </div>
                                </div><!-- Fim col-sm-12 -->

                                <div class="col-sm-12 col-md-6 d-none" id="mostra-zph">
                                    <div class="form-row">

                                        <div class="card-header text-danger">
                                            ZPH
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group col-sm-12 col-md-12">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="zph" type="radio" id="radioEstagio" value="estadio">
                                                    <label class="form-check-label" for="radioEstagio">Estádio Futebol</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="zph" type="radio" id="radioCampo" value="campo futebol">
                                                    <label class="form-check-label" for="radioCampo">Campo Futebol</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="zph" type="radio" id="radioGramado" value="gramado">
                                                    <label class="form-check-label" for="radioGramado">Terreno Gramado</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="zph" type="radio" id="radioAeroporto" value="aeroporto">
                                                    <label class="form-check-label" for="radioAeroporto">Aeroporto</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="zph" type="radio" id="radioAerodromo" value="aerodromo">
                                                    <label class="form-check-label" for="radioAerodromo">Aerodromo</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="zph" type="radio" id="radioOutros" value="outros">
                                                    <label class="form-check-label" for="radioOutros">Outros</label>
                                                </div>
                                                <div class="form-group col-md-12 zph_descricao_outros d-none">
                                                    <input type="text" class="form-control" id="descricaoOutros" name="descricao_outros">
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>Coordenadas Geográficas</label>
                                                    <input type="text" class="form-control precursaoCoordenadas" id="cadPrecursaoCoordenadas" name="coordenadas">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" id="cadRemacarLocalizacao" name="remarcar_localizacao" valor="1">
                                                        <label class="form-check-label" for="cadRemacarLocalizacao">Remarcar Localização</label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>Registro do Local(vídeo)</label>
                                                    <input type="file" class="form-control" name="video">
                                                    <input type="hidden" id="cadPrecursaoVideoAntigo" name="video_antigo">
                                                    <div class="visulizacao-local"></div>
                                                </div>
                                            </div>
                                            <div class="card-header text-danger">
                                                Operação
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group col-md-12">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" name="operacao" type="radio" id="radioDiurno" value="Diurno">
                                                        <label class="form-check-label" for="radioDiurno">Diurno</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" name="operacao" type="radio" id="radioDiurnoNortuno" value="Diurno-Nortuno">
                                                        <label class="form-check-label" for="radioDiurnoNortuno">Diurno/Noturno</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div><!-- Fim col-sm-12 -->

                                <div class="col-sm-12 col-md-6">
                                    <div class="form-row">

                                        <div class="card-header text-danger">
                                            Informações do Local
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group col-md-12">
                                                <label for="deslocamento" id="text-cad-deslocamento"></label>
                                                <input type="text" class="form-control" id="cadPrecursaoNomeLocal" name="nome_local">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="deslocamento">Situação:</label><br>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="zph" name="situacao" class="custom-control-input" value="zph">
                                                    <label class="custom-control-label" for="zph">ZPH</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="tipo_deslocamento" name="situacao" class="custom-control-input" value="deslocamento">
                                                    <label class="custom-control-label" for="deslocamento">Deslocamento</label>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="data">Data:</label>
                                                <input type="date" class="form-control" id="data" name="data" required>
                                            </div>
                                            <div id="mostra-modo" class="d-none">
                                                <div class="form-group col-md-12">
                                                    <label for="deslocamento">Modo:</label><br>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="cadAndandoPrecursao" name="modo" class="custom-control-input" value="ANDANDO">
                                                        <label class="custom-control-label" for="cadAndandoPrecursao">Andando</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="cadCarroPrecursao" name="modo" class="custom-control-input" value="CARRO">
                                                        <label class="custom-control-label" for="cadCarroPrecursao">Carro</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="cadOutroPrecursao" name="modo" class="custom-control-input" value="OUTRO">
                                                        <label class="custom-control-label" for="cadOutroPrecursao">Outro</label>
                                                        <input type="text" id="inputCadOutroPrecursao" name="modo_outro" class="form-control d-none">
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="distancia">Distância(metros):</label>
                                                    <input type="number" class="form-control" id="distancia" name="distancia">
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="tempo">Tempo:</label>
                                                    <input type="time" class="form-control" id="tempo" name="tempo">
                                                </div>
                                            </div>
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
                                </div><!-- Fim col-sm-12 -->

                            </div>
                        </div>
                    </div><!-- Fim card -->
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Cadastrar</button>
            </div>
            </form>
        </div>
    </div>
</div>