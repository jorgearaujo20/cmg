<div class="modal fade" id="visualizarModal" tabindex="-1" role="dialog" aria-labelledby="visualizarTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarTitle">Detalhes Ordem de Serviço</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">
                <form id="form-editar-os">
                    <input type="hidden" name="id_os" id="id-os">
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">

                            <div class="mb-3 row">
                                <label for="numero-os" class="col-sm-6 col-form-label">
                                    <h6 class="text-danger text-center">ORDEM DE SERVIÇO n°</h6>
                                </label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="numero-os" name="numero_ordem">
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="objetivo-os" class="col-sm-3 col-form-label">Objetivo:</label>
                                <div class="col-sm-9">
                                    <textarea rows="2" class="form-control" id="objetivo-os" name="objetivo"></textarea>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="local-os" class="col-sm-6 col-form-label">Local Apresentação:</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="local-os" name="local_apresentacao">
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="horario-os" class="col-sm-6 col-form-label">Horário de Saída Missão:</label>
                                <div class="col-sm-6">
                                    <input type="time" class="form-control" id="horario-os" name="horario_saida">
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center" colspan="2">Início Missão</th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Data(dia)</th>
                                        <th class="text-left"><input type="date" id="data-inicio-os" name="data_inicio"></th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Horário</th>
                                        <th class="text-left"><input type="time" id="hora-inicio-os" name="hora_inicio"></th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Local</th>
                                        <th class="text-left"><input type="text" id="local-inicio-os" name="local_inicio"></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center" colspan="2">Término Missão</th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Data(dia)</th>
                                        <th class="text-left">A CONFIRMAR</th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Horário</th>
                                        <th class="text-left">A Combinar</th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Local</th>
                                        <th class="text-left">D.T</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="mb-3 row">
                                <label for="solicitante-os" class="col-sm-6 col-form-label">Solicitante:</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="solicitante-os" name="solicitante">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="referencia-os" class="col-sm-6 col-form-label">Referência Documento:</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="referencia-os" name="referencia">
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center">Missão</th>
                                        <th class="text-center">Modelo</th>
                                        <th class="text-center">Placa</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-veiculos-os"></tbody>
                            </table>
                        </div>

                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button> -->
                <button type="submit"><i class="fas fa-marker text-warning"></i></button>
                <div class="btn-os"></div>
            </div>
            </form>
        </div>
    </div>
</div>