<div class="modal fade z-3" id="editarVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="editarVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarVeiculoMissaoTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-editar-veiculo">
                    <input type="hidden" id="editIdVeiculo" name="id">

                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="editPlacaVeiculo">Placa:</label>
                                    <input type="text" class="form-control" id="editPlacaVeiculo" name="placa">
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="editMarcaVeiculo">Marca:</label>
                                    <select class="form-control" id="editMarcaVeiculo" name="marca"></select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="editModeloVeiculo">Modelo:</label>
                                    <select class="form-control" id="editModeloVeiculo" name="modelo"></select>
                                </div>
                                <div class="form-group col-md-7">
                                    <label for="editDescricaoVeiculo">Descrição Veículo:</label>
                                    <input type="text" class="form-control" id="editDescricaoVeiculo" name="descricao" placeholder="Exemplo: G1, G11, DIRAV">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="editCategoriaVeiculo">Categoria:</label>
                                    <select class="form-control" name="categoria" id="editCategoriaVeiculo"></select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="editPatrimonioVeiculo">Patrimônio:</label>
                                    <select class="form-control" name="patrimonio" id="editPatrimonioVeiculo"></select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ################## Separação para situacao locação e abastecimento #################################-->
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-12 col-md-12">
                                            <div class="form-row">
                                                <div class="form-group col-md-6 mostrar-tipo-patrimonio d-none">
                                                    <fieldset><label>Tipo Locação</label>
                                                        <div class="form-group col-md-6">
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="editRadioPatrimonioFixo" name="tipo_patrimonio" class="custom-control-input" value="1">
                                                                <label class="custom-control-label" for="editRadioPatrimonioFixo">Fixo</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="editRadioPatrimonioEventual" name="tipo_patrimonio" class="custom-control-input" value="2">
                                                                <label class="custom-control-label" for="editRadioPatrimonioEventual">Eventual</label>
                                                            </div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <fieldset><label>Abastecimento</label>
                                                        <div class="form-group col-md-12">
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="editRadioAbastecimentoCartao" name="abastecimento" class="custom-control-input" value="CARTAO">
                                                                <label class="custom-control-label" for="editRadioAbastecimentoCartao">Cartão</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="editRadioAbastecimentoCtf" name="abastecimento" class="custom-control-input" value="CTF">
                                                                <label class="custom-control-label" for="editRadioAbastecimentoCtf">CTF</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="editRadioAbastecimentoCartaoCtf" name="abastecimento" class="custom-control-input" value="CARTAO/CTF">
                                                                <label class="custom-control-label" for="editRadioAbastecimentoCartaoCtf">Cartão/CTF</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="editRadioAbastecimentoEletrico" name="abastecimento" class="custom-control-input" value="ELETRICO">
                                                                <label class="custom-control-label" for="editRadioAbastecimentoEletrico">ELÉTRICO</label>
                                                            </div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <div class="form-group col-md-12 mostrar-opcao-locadora d-none">
                                        <label for="editPatrimonioVeiculo">Locadora:</label>
                                        <select class="form-control" name="locadora" id="editLocadoraVeiculo">

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- ###################################################################################################### -->
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <!--  -->
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="editRenavamVeiculo">Renavam:</label>
                                    <input type="text" class="form-control" id="editRenavamVeiculo" name="renavam">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="editCorVeiculo">Cor:</label>
                                    <input type="text" class="form-control" id="editCorVeiculo" name="cor">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="editPatrimonioVeiculo">Ano:</label>
                                    <input type="text" class="form-control" id="editPatrimonioVeiculo" name="ano">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="editCartaoVeiculo">N° Cartão Abastecimento:</label>
                                    <input type="text" class="form-control" id="editCartaoVeiculo" name="cartao">
                                </div>                                
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Editar</button>
                </form>
            </div>
        </div>
    </div>
</div>