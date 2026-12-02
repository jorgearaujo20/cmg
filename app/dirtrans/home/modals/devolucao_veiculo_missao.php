<div class="modal fade cmg-modal" id="devolucaoVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="devolucaoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="devolucaoVeiculoMissaoTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-devolucao-veiculo-missao">
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <label for="lista-efetivo"><strong>Efetivo da Missão:</strong></label>
                            <ul class="list-unstyled" id="dev-lista-efetivo">

                            </ul>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="devNomeEmpregoVeiculo">Emprego do Veículo:</label>
                                    <input type="text" class="form-control" id="devNomeEmpregoVeiculo" value="VIAGEM" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="devNomeMissaoSepararVeiculo">Missão:</label>
                                    <input type="text" class="form-control" id="devNomeMissaoSepararVeiculo" disabled>
                                    <input type="hidden" id="devIdMissaoSepararVeiculo" name="id_missao">
                                </div>
                                <!-- <div class="form-group col-md-12">
                                    <label for="devObservacaoSepararVeiculo">Observação:</label>
                                    <input type="text" class="form-control" id="devObservacaoSepararVeiculo" name="observacao">
                                </div> -->
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="devSepararVeiculo">Lista de Veículo:</label>
                                    <!-- <input type="text" class="form-control" id="devSepararVeiculo" placeholder="Pesquise placa ou modelo">
                                    <ul class="list-unstyled" >

                                    </ul> -->
                                    <table class="table" id="lista-devolucao-veiculo">
                                        
                                    </table>
                                </div>
                                <!-- <div class="form-group col-md-6">
                                    <label for="inputPassword4">Lista de Veículo:</label>
                                    <ul class="list-group list-group-flush" id="lista-veiculo-escolhido">

                                    </ul>
                                </div> -->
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