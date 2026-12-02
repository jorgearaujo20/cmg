<div class="modal fade cmg-modal" id="atrelarVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="atrelarVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="atrelarVeiculoMissaoTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-lista-veiculo-escolhido">
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <!-- <div class="form-group col-md-6">
                                    <label for="cadNomeEmpregoVeiculo">Emprego do Veículo:</label>
                                    <input type="text" class="form-control" id="cadNomeEmpregoVeiculo" value="VIAGEM" disabled> -->
                                    <input type="hidden" id="cadIdEmpregoVeiculo" name="id_deslocamento" value="2">
                                <!-- </div> -->
                                <div class="form-group col-md-6">
                                    <label for="cadNomeMissaoSepararVeiculo">Missão:</label>
                                    <input type="text" class="form-control" id="cadNomeMissaoSepararVeiculo" disabled>
                                    <input type="hidden" id="cadIdMissaoSepararVeiculo" name="id_missao">
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="cadSepararVeiculo">Adicionar Veículo:</label>
                                    <input type="text" class="form-control" id="cadSepararVeiculo" placeholder="Pesquise placa ou modelo">
                                    <ul class="list-group list-group-flush" id="lista-pesquisa-veiculo">

                                    </ul>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="inputPassword4">Lista de Veículo:</label>
                                    <ul class="list-group list-group-flush" id="lista-veiculo-escolhido" style="font-size:10px;">

                                    </ul>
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