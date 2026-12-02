<div class="modal fade cmg-modal" id="atrelarVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="atrelarVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="atrelarVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-link"></i></span>
                    <span></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-adicionar-veiculo-lista-missao">
                    <div class="row">

                        <div class="col-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="cadNomeEmpregoVeiculo">Emprego do Veículo:</label>
                                    <input type="text" class="form-control" id="cadNomeEmpregoVeiculo" value="VIAGEM" disabled>
                                    <input type="hidden" id="cadIdEmpregoVeiculo" name="id_deslocamento" value="2">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadNomeMissaoSepararVeiculo">Missão:</label>
                                    <input type="text" class="form-control" id="cadNomeMissaoSepararVeiculo" disabled>
                                    <input type="hidden" id="cadIdMissaoSepararVeiculo" name="id_missao">
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="pagSelectVeiculo">Adicionar Veículo:</label>
                                    <select class="form-control" id="pagSelectVeiculo" name="veiculo">                                   

                                    </select>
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