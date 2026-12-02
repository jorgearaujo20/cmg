<div class="modal fade cmg-modal" id="pagamentoVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="pagamentoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pagamentoVeiculoMissaoTitle">PAGAMENTO VEÍCULO</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">
                
                <form id="form-pagamento-veiculo">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-7">
                                    <label for="cadPagamentoVeiculo">Veículo:</label>
                                    <select class="form-control cadPagamentoVeiculo" name="veiculo" id="cadPagamentoVeiculo"></select>
                                </div>

                                <div class="form-group col-md-5">
                                    <label for="cadPagamentoDeslocamentoVeiculo">Deslocamento do Veículo:</label>
                                    <select class="form-control cadPagamentoDeslocamentoVeiculo" name="deslocamento" id="cadPagamentoDeslocamentoVeiculo"></select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="cadPagamentoKmSaidaVeiculo">Km Saída:</label>
                                    <input type="text" class="form-control cadPagamentoKmSaidaVeiculo" id="cadPagamentoKmSaidaVeiculo" name="km_saida">
                                </div>
                                <div class="form-group col-md-8" id="select-pagamento-motorista">
                                    <label for="cadPagamentoMotoristaVeiculo">Motorista:</label>
                                    <select class="form-control cadPagamentoMotoristaVeiculo" id="cadPagamentoMotoristaVeiculo" name="motorista"></select>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="cadPagamentoObservacaoVeiculo">Observação:</label>
                                    <input type="text" class="form-control cadPagamentoObservacaoVeiculo" id="cadPagamentoObservacaoVeiculo" name="observacao">
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</div>