<div class="modal fade" id="adicionarVeiculoModal" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adicionarVeiculoTitle">Adicionar Veículo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-adicionar-veiculo">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="cadPlacaVeiculo">Placa:</label>
                                    <input type="text" class="form-control" id="cadPlacaVeiculo" name="placa" maxlength="7" minlength="7" required>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="cadMarcaVeiculo">Marca:</label>
                                    <select class="form-control" id="cadMarcaVeiculo" name="marca" required>
                                    </select>
                                </div>
                                <div class="form-group col-md-5">
                                    <div class="d-flex justify-content-between">
                                        <label for="cadModeloVeiculo">Modelo:</label> <a href="#" id="adicionar-modelo-veiculo">adicione um modelo</a>
                                    </div>
                                    
                                    <select class="form-control" id="cadModeloVeiculo" name="modelo" required>
                                    </select>
                                </div>                                
                                <div class="form-group col-md-6">
                                    <label for="cadCategoriaVeiculo">Categoria:</label>
                                    <select class="form-control" name="categoria" id="cadCategoriaVeiculo" required>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadPatrimonioVeiculo">Patrimônio:</label>
                                    <select class="form-control" name="patrimonio" id="cadPatrimonioVeiculo" required>
                                    </select>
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
                                                                <input type="radio" id="cadRadioPatrimonioFixo" name="tipo_patrimonio" class="custom-control-input" value="1">
                                                                <label class="custom-control-label" for="cadRadioPatrimonioFixo">Fixo</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioPatrimonioEventual" name="tipo_patrimonio" class="custom-control-input" value="2">
                                                                <label class="custom-control-label" for="cadRadioPatrimonioEventual">Eventual</label>
                                                            </div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="form-group col-md-6 mostrar-abastecimento d-none">
                                                    <fieldset><label>Abastecimento</label>
                                                        <div class="form-group col-md-12">
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioAbastecimentoCartao" name="abastecimento" class="custom-control-input" value="CARTAO" required>
                                                                <label class="custom-control-label" for="cadRadioAbastecimentoCartao">Cartão</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioAbastecimentoCtf" name="abastecimento" class="custom-control-input" value="CTF">
                                                                <label class="custom-control-label" for="cadRadioAbastecimentoCtf">CTF</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioAbastecimentoCartaoCtf" name="abastecimento" class="custom-control-input" value="CARTAO/CTF">
                                                                <label class="custom-control-label" for="cadRadioAbastecimentoCartaoCtf">Cartão/CTF</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioAbastecimentoEletrico" name="abastecimento" class="custom-control-input" value="ELETRICO">
                                                                <label class="custom-control-label" for="cadRadioAbastecimentoEletrico">ELÉTRICO</label>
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
                                        <label for="cadPatrimonioVeiculo">Locadora:</label>
                                        <select class="form-control" name="locadora" id="cadLocadoraVeiculo">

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
                                    <label for="cadRenavamVeiculo">Renavam:</label>
                                    <input type="text" class="form-control" id="cadRenavamVeiculo" name="renavam">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="cadCorVeiculo">Cor:</label>
                                    <input type="text" class="form-control" id="cadCorVeiculo" name="cor">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="cadPatrimonioVeiculo">Ano:</label>
                                    <input type="text" class="form-control" id="cadPatrimonioVeiculo" name="ano">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadCartaoVeiculo">N° Cartão Abastecimento:</label>
                                    <input type="text" class="form-control" id="cadCartaoVeiculo" name="cartao">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadCrlvVeiculo">Imagem CRLV:</label>
                                    <input type="file" class="form-control" id="cadCrlvVeiculo" name="crlv" accept=".pnp,.pdf,.jpg,.jpeg">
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