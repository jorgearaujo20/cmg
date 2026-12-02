<div class="modal fade" id="localPousoPrecursaoModal" tabindex="-1" role="dialog" aria-labelledby="cadPrecursaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadPrecursaoTitle">Cadastrar Local de Pouso Precursão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-cad-local-pouso-precursao">
                    <input type="hidden" name="id_missao" class="id_missao">
                    <input type="hidden" name="id_cidade" class="id_cidade">
                    <div class="row">
                        <div class="col-sm-12 col-xs-12 col-md-12">
                            <div class="card">
                                <div class="card-header text-danger">
                                    Informações do Local de Pouso
                                </div>
                                <div class="form-group col-sm-12 col-md-12">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioEstagioPrecursao" value="estadio">
                                        <label class="form-check-label" for="cadRadioEstagioPrecursao">Estádio Futebol</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioCampoPrecursao" value="campo futebol">
                                        <label class="form-check-label" for="cadRadioCampoPrecursao">Campo Futebol</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioGramadoPrecursao" value="gramado">
                                        <label class="form-check-label" for="cadRadioGramadoPrecursao">Terreno Gramado</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioAeroportoPrecursao" value="aeroporto">
                                        <label class="form-check-label" for="cadRadioAeroportoPrecursao">Aeroporto</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioAerodromoPrecursao" value="aerodromo">
                                        <label class="form-check-label" for="cadRadioAerodromoPrecursao">Aerodromo</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioOutroPrecursao" value="outro">
                                        <label class="form-check-label" for="cadRadioOutroPrecursao">Outros</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="cadNomeLocalPouso" name="nome_local">
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="data">Data:</label>
                                    <input type="date" class="form-control" id="cadDataPrecursao" name="data" required>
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
                                    <label>Registro do Local:(vídeo)</label>
                                    <input type="file" class="form-control" name="video">
                                    <div id="visulizacao-video-local"></div>
                                </div>
                                <div class="card-header text-danger">
                                    Horário de Funcionamento
                                </div>
                                <div class="form-group col-md-12">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="operacao" type="radio" id="cadRadioDiurnoPrecursao" value="Diurno">
                                        <label class="form-check-label" for="cadRadioDiurnoPrecursao">Diurno</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="operacao" type="radio" id="cadRadioDiurnoNortunoPrecursao" value="Diurno-Nortuno">
                                        <label class="form-check-label" for="cadRadioDiurnoNortunoPrecursao">Diurno/Noturno</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="arquivo">Arquivo(Caso Tenha):</label>
                                    <input type="file" class="form-control" id="cadArquivoPrecursao" name="arquivo">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Observações</label>
                                    <textarea class="form-control" rows="3" id="cadObservacaoPrecursao" name="observacao"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Continuar</button>
            </div>
            </form>
        </div>
    </div>
</div>