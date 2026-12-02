<div class="modal fade" id="editarLocalPousoPrecursaoModal" tabindex="-1" role="dialog" aria-labelledby="editarLocalPousoPrecursaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarLocalPousoPrecursaoTitle">Editar Local de Pouso Precursão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-edit-local-pouso-precursao">
                    <input type="hidden" name="id_local_pouso" id="id_local_pouso">
                    <div class="row">
                        <div class="col-sm-12 col-xs-12 col-md-12">
                            <div class="card">
                                <div class="card-header text-danger">
                                    Informações do Local de Pouso
                                </div>
                                <div class="form-group col-sm-12 col-md-12">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="editRadioEstagioPrecursao" value="estadio">
                                        <label class="form-check-label" for="editRadioEstagioPrecursao">Estádio Futebol</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="editRadioCampoPrecursao" value="campo futebol">
                                        <label class="form-check-label" for="editRadioCampoPrecursao">Campo Futebol</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="editRadioGramadoPrecursao" value="gramado">
                                        <label class="form-check-label" for="editRadioGramadoPrecursao">Terreno Gramado</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="editRadioAeroportoPrecursao" value="aeroporto">
                                        <label class="form-check-label" for="editRadioAeroportoPrecursao">Aeroporto</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="editRadioAerodromoPrecursao" value="aerodromo">
                                        <label class="form-check-label" for="editRadioAerodromoPrecursao">Aerodromo</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="local_pouso" type="radio" id="editRadioOutroPrecursao" value="outro">
                                        <label class="form-check-label" for="editRadioOutroPrecursao">Outros</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="editNomeLocalPousoPrecursao" name="nome_local">
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="data">Data:</label>
                                    <input type="date" class="form-control" id="editDataPrecursao" name="data" required>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Coordenadas Geográficas</label>
                                    <input type="text" class="form-control precursaoCoordenadas" id="editPrecursaoCoordenadas" name="coordenadas">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="editRemacarLocalizacao" name="remarcar_localizacao" valor="1">
                                        <label class="form-check-label" for="editRemacarLocalizacao">Remarcar Localização</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Registro do Local:(vídeo)</label>
                                    <input type="file" class="form-control" name="video">
                                    <input type="hidden" id="editVideoAntigo" name="video_antigo">
                                    <div id="editar-visulizacao-video-local"></div>
                                </div>
                                <div class="card-header text-danger">
                                    Horário de Funcionamento
                                </div>
                                <div class="form-group col-md-12">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="operacao" type="radio" id="editRadioDiurnoPrecursao" value="Diurno">
                                        <label class="form-check-label" for="editRadioDiurnoPrecursao">Diurno</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="operacao" type="radio" id="editRadioDiurnoNortunoPrecursao" value="Diurno-Nortuno">
                                        <label class="form-check-label" for="editRadioDiurnoNortunoPrecursao">Diurno/Noturno</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="arquivo">Arquivo(Caso Tenha):</label>
                                    <input type="file" class="form-control" id="editArquivoPrecursao" name="arquivo">
                                    <input type="hidden" id="editArquivoAntigo" name="arquivo_antigo">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Observações</label>
                                    <textarea class="form-control" rows="3" id="editObservacaoPrecursao" name="observacao"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-warning">Editar</button>
            </div>
            </form>
        </div>
    </div>
</div>