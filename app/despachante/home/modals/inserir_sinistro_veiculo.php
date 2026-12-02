<div class="modal fade cmg-modal" id="sinistroVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="sinistroVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sinistroVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-car-crash"></i></span>
                    <span>Sinistro
                        <small class="cmg-modal__subtitle">Encaminhamento do sinistro</small></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-sinistro-veiculo">
                    <div class="row">

                        <input type="hidden" id="id_veiculo_modal_sinistro" name="id_veiculo">
                        <input type="hidden" id="id_km_modal_sinistro" name="id_km">

                        <div class="col-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="cadRelatoSinistroVeiculo">Relato do Condutor:</label>
                                    <h6 class="text-danger" id="cadRelatoSinistroVeiculo"></h6>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="cadSinistroVeiculo">Chefe Operações:</label>
                                    <div class="form-group col-md-12">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="cadRadioEncaminhamentoOficina" name="encaminhamento" class="custom-control-input" value="1">
                                            <label class="custom-control-label" for="cadRadioEncaminhamentoOficina">OFICINA</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="cadRadioEncaminhamentoOutro" name="encaminhamento" class="custom-control-input" value="2">
                                            <label class="custom-control-label" for="cadRadioEncaminhamentoOutro">OUTROS</label>
                                        </div>
                                    </div>
                                    <textarea class="form-control d-none" id="cadSinistroVeiculo" rows="3" name="observacao"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn cmg-btn cmg-btn--primary">Criar O.S</button>
                </form>
            </div>
        </div>
    </div>
</div>