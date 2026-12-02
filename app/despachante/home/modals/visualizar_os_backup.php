<div class="modal fade" id="visualizarOsModal" role="dialog" aria-labelledby="visualizarOsModalTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="visualizarOsModalTitle">DETALHES - ORDEM DE SERVIÇO</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <input type="hidden" class="inputIdOs">
                
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-6 b-r">
                                        <strong>Número OS:</strong>
                                        <p class="text-muted" id="visual-os-numero"></p>
                                    </div>
                                    <div class="col-md-6 col-6 b-r">
                                        <strong>Cidade da Missão:</strong>
                                        <p class="text-muted" id="visual-os-cidade"></p>
                                    </div>
                                    <div class="col-md-12 col-12 b-r">
                                        <strong>Objetivo da Missão:</strong>
                                        <p class="text-muted" id="visual-os-objetivo"></p>
                                    </div>
                                    <div class="col-md-6 col-6 b-r">
                                        <strong>Local de Apresentação:</strong>
                                        <p class="text-muted" id="visual-os-apresentacao"></p>
                                    </div>
                                    <div class="col-md-6 col-6 b-r">
                                        <strong>Horário de Saída do(s) Motorista(s) para Missão:</strong>
                                        <p class="text-muted" id="visual-os-horario-saida"></p>
                                    </div>
                                    <div class="col-md-12 col-12 b-r">
                                        <strong>Solicitante:</strong>
                                        <p class="text-muted" id="visual-os-solicitante">DIRSEG - CURSO BÁSICO DE PILOTAGEM POLICIAL</p>
                                    </div>
                                    <div class="col-md-6 col-6 b-r">
                                        <strong>Referência do Documento de Solicitação:</strong>
                                        <p class="text-muted" id="visual-os-referencia">E-MAIL</p>
                                    </div>
                                    <div class="col-md-6 col-6 b-r">
                                        <strong>Coordenador da Missão:</strong>
                                        <p class="text-muted" id="visual-os-coordenador">Objetivo</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <legend class="text-success text-center">Início da Missão</legend>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Data:</strong>
                                                        <span class="text-muted" id="visual-os-data-inicio"></span>
                                                    </div>
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Horário:</strong>
                                                        <span class="text-muted" id="visual-os-horario-inicio"></span>
                                                    </div>
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Local:</strong>
                                                        <span class="text-muted" id="visual-os-local-inicio"></span>
                                                    </div>
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Voo:</strong>
                                                        <span class="text-muted" id="visual-os-voo-inicio"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <legend class="text-danger text-center">Término da Missão</legend>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Data:</strong>
                                                        <span class="text-muted" id="visual-os-data-termino"></span>
                                                    </div>
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Horário:</strong>
                                                        <span class="text-muted" id="visual-os-horario-termino"></span>
                                                    </div>
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Local:</strong>
                                                        <span class="text-muted" id="visual-os-local-termino"></span>
                                                    </div>
                                                    <div class="col-md-12 col-12 b-r">
                                                        <strong>Voo:</strong>
                                                        <span class="text-muted" id="visual-os-voo-termino"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <legend class="text-info text-center">Lista dos Veículos</legend>
                                    </div>
                                    <div class="card-body">
                                        <div class="tbody-motorista-veiculo-os"></div>
                                    </div>
                                </div>
                                <div class="row">                                    
                                    <div class="col-md-12 col-12 b-r">
                                        <strong>Observações:</strong>
                                        <p class="text-muted" id="visual-os-observacao"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br d-flex justify-content-between">
                <div>
                    <button type="button" class="btn btn-info" id="btn-finalizar-os">Finalizar O.S</button>
                </div>
                <div>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
</div>