<div class="modal fade cmg-modal" id="visualizarOsModal" role="dialog" aria-labelledby="visualizarOsModalTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="visualizarOsModalTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-file-invoice"></i></span>
                    <span>
                        Detalhes da ordem de serviço
                        <small class="cmg-modal__subtitle">Dados da missão, veículos vinculados e observações</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <input type="hidden" class="inputIdOs">

                <!-- Identificação -->
                <div class="cmg-section cmg-section--muted">
                    <div class="row">
                        <div class="col-6 col-md-4 cmg-field">
                            <span class="cmg-field__label">Número O.S</span>
                            <p class="cmg-field__value cmg-field__value--accent" id="visual-os-numero"></p>
                        </div>
                        <div class="col-6 col-md-4 cmg-field">
                            <span class="cmg-field__label">Cidade da missão</span>
                            <p class="cmg-field__value" id="visual-os-cidade"></p>
                        </div>
                        <div class="col-12 col-md-4 cmg-field">
                            <span class="cmg-field__label">Coordenador da missão</span>
                            <p class="cmg-field__value" id="visual-os-coordenador"></p>
                        </div>
                        <div class="col-12 cmg-field">
                            <span class="cmg-field__label">Objetivo da missão</span>
                            <p class="cmg-field__value" id="visual-os-objetivo" style="font-weight: 500;"></p>
                        </div>
                        <div class="col-12 col-sm-6 cmg-field">
                            <span class="cmg-field__label">Local de apresentação</span>
                            <p class="cmg-field__value" id="visual-os-apresentacao"></p>
                        </div>
                        <div class="col-12 col-sm-6 cmg-field">
                            <span class="cmg-field__label">Horário de saída do(s) motorista(s)</span>
                            <p class="cmg-field__value tnum" id="visual-os-horario-saida"></p>
                        </div>
                        <div class="col-12 col-sm-6 cmg-field">
                            <span class="cmg-field__label">Solicitante</span>
                            <p class="cmg-field__value" id="visual-os-solicitante"></p>
                        </div>
                        <div class="col-12 col-sm-6 cmg-field">
                            <span class="cmg-field__label">Referência do documento</span>
                            <p class="cmg-field__value" id="visual-os-referencia"></p>
                        </div>
                    </div>
                </div>

                <!-- Início / término -->
                <div class="cmg-split">
                    <div class="cmg-mission cmg-mission--start">
                        <h6 class="cmg-section__title"><i class="fas fa-play-circle"></i> Início da missão</h6>
                        <dl>
                            <dt>Data</dt>    <dd class="tnum" id="visual-os-data-inicio"></dd>
                            <dt>Horário</dt> <dd class="tnum" id="visual-os-horario-inicio"></dd>
                            <dt>Local</dt>   <dd id="visual-os-local-inicio"></dd>
                            <dt>Voo</dt>     <dd id="visual-os-voo-inicio"></dd>
                        </dl>
                    </div>
                    <div class="cmg-mission cmg-mission--end">
                        <h6 class="cmg-section__title"><i class="fas fa-stop-circle"></i> Término da missão</h6>
                        <dl>
                            <dt>Data</dt>    <dd class="tnum" id="visual-os-data-termino"></dd>
                            <dt>Horário</dt> <dd class="tnum" id="visual-os-horario-termino"></dd>
                            <dt>Local</dt>   <dd id="visual-os-local-termino"></dd>
                            <dt>Voo</dt>     <dd id="visual-os-voo-termino"></dd>
                        </dl>
                    </div>
                </div>

                <!-- Veículos vinculados -->
                <div class="cmg-section cmg-section--flat">
                    <div class="cmg-section__head">
                        <h6 class="cmg-section__title"><i class="fas fa-truck-moving"></i> Veículos vinculados</h6>
                    </div>
                    <div style="padding: 16px;">
                        <div class="tbody-motorista-veiculo-os"></div>
                    </div>
                </div>

                <!-- Observações -->
                <div class="cmg-note">
                    <span class="cmg-field__label">Observações da ordem de serviço</span>
                    <p class="cmg-field__value" id="visual-os-observacao"></p>
                </div>

            </div>

            <div class="modal-footer modal-footer--between">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Fechar</button>
                <div class="modal-footer__group">
                    <button type="button" class="btn cmg-btn cmg-btn--ghost" id="btn-imprimir-modal-visual-os">
                        <i class="fas fa-print"></i> Imprimir O.S
                    </button>
                    <button type="button" class="btn cmg-btn cmg-btn--primary" id="btn-finalizar-os">
                        <i class="fas fa-check-double"></i> Finalizar O.S
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
