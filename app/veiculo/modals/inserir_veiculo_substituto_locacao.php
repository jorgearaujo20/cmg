<div class="modal fade cmg-modal" id="locacaoVeiculoSubstitutoModal" tabindex="-1" role="dialog" aria-labelledby="locacaoVeiculoSubstitutoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="form-inserir-veiculo-substituto">
                <div class="modal-header">
                    <h5 class="modal-title" id="locacaoVeiculoSubstitutoTitle">
                        <span class="cmg-modal__icon"><i class="fas fa-exchange-alt"></i></span>
                        <span>
                            Inserir veículo substituto
                            <small class="cmg-modal__subtitle">Mantém a locação única com outro veículo</small>
                        </span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="idLocacaoVeiculo" name="id_locacao">
                    <input type="hidden" id="idVeiculo" name="id_veiculo">

                    <div class="cmg-field" style="position: relative;">
                        <label class="cmg-field__label" for="inputCadSeekVeiculoOs">Veículo substituto</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-search"></i></span></div>
                            <input type="text" class="form-control" id="inputCadSeekVeiculoOs" placeholder="Pesquisar por placa" autocomplete="off">
                        </div>
                        <div class="list-group" id="list-veiculo-select" style="margin-top: 4px;"></div>
                    </div>
                    <div class="row">
                        <div class="col-6 cmg-field">
                            <label class="cmg-field__label" for="dataLocacaoVeiculoSubstituto">Data</label>
                            <input type="date" class="form-control" id="dataLocacaoVeiculoSubstituto" name="data">
                        </div>
                        <div class="col-6 cmg-field">
                            <label class="cmg-field__label" for="horaLocacaoVeiculoSubstituto">Horário</label>
                            <input type="time" class="form-control" id="horaLocacaoVeiculoSubstituto" name="hora">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn cmg-btn cmg-btn--primary"><i class="fas fa-check"></i> Inserir</button>
                </div>
            </form>
        </div>
    </div>
</div>
