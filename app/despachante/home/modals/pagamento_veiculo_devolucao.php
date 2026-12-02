<div class="modal fade cmg-modal" id="atrelarVeiculoDevolucaoModal" tabindex="-1" role="dialog" aria-labelledby="atrelarVeiculoDevolucaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="atrelarVeiculoDevolucaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-link"></i></span>
                    <span>Atrelar Veículo a Missão</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-adicionar-veiculo-lista-devolucao">
                    <div class="row">

                        <div class="col-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="cadNomeMissaoSepararVeiculoDevolucao">Missão:</label>
                                    <input type="text" class="form-control" id="cadNomeMissaoSepararVeiculoDevolucao" disabled>
                                    <input type="hidden" id="cadIdMissaoSepararVeiculoDevolucao" name="id_missao">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="pagSelectVeiculoDevolucao">Adicionar Veículo:</label>
                                    <select class="form-control" id="pagSelectVeiculoDevolucao" name="veiculo" required>

                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="pagSelectEfetivoDevolucao">Adicionar Motorista:</label>
                                    <select class="form-control" id="pagSelectEfetivoDevolucao" name="motorista" required>

                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="pagInputKmSaida">Km Saída:</label>
                                    <input type="text" class="form-control" id="pagInputKmSaida" name="km_saida" required>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn cmg-btn cmg-btn--primary">Adicionar</button>
                </form>
            </div>
        </div>
    </div>
</div>