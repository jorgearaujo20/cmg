<div class="modal fade cmg-modal" id="visualOsOficinaMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualOsOficinaMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualOsOficinaMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-tools"></i></span>
                    <span>
                        Ordem de serviço · Oficina
                        <small class="cmg-modal__subtitle">Casa Militar do Governador · Diretoria de Transporte</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <!-- Visualização somente leitura (id do form diferente do formulário de sinistro para não conflitar) -->
                <form id="form-visual-os-oficina" onsubmit="return false;">

                    <div class="cmg-section cmg-section--muted">
                        <div class="row align-items-center">
                            <div class="col-12 col-sm-5 cmg-field">
                                <span class="cmg-field__label">Número da ordem de serviço</span>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">OF-</span></div>
                                    <input type="number" class="form-control is-km visualNumeroOsOf" id="visualNumeroOsOf" disabled>
                                    <div class="input-group-append"><span class="input-group-text"><?= date('Y') ?></span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmg-table-wrap" style="margin-bottom: 16px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Placa</th>
                                    <th>Modelo</th>
                                    <th>Grad</th>
                                    <th>Condutor</th>
                                    <th>Descrição</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                        </table>
                    </div>

                    <div class="cmg-section">
                        <div class="cmg-field">
                            <span class="cmg-field__label">Relato do condutor</span>
                            <h6 id="visualRelatoSinistroVeiculo" style="color: var(--cmg-red); margin: 4px 0 0;"></h6>
                        </div>
                        <div class="cmg-field">
                            <span class="cmg-field__label">Chefe de operações</span>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="visualRadioEncaminhamentoOficina" name="encaminhamento" class="custom-control-input" value="OFICINA">
                                <label class="custom-control-label" for="visualRadioEncaminhamentoOficina">Oficina</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="visualRadioEncaminhamentoOutro" name="encaminhamento" class="custom-control-input" value="OUTROS">
                                <label class="custom-control-label" for="visualRadioEncaminhamentoOutro">Outros</label>
                            </div>
                            <textarea class="form-control d-none" id="visualSinistroVeiculo" rows="3" name="observacao" style="margin-top:8px;"></textarea>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
