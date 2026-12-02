<div class="modal fade cmg-modal" id="editarVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="editarVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-pencil-alt"></i></span>
                    <span>
                        Editar veículo
                        <small class="cmg-modal__subtitle">Atualize os dados cadastrais do veículo</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-editar-veiculo">
                    <input type="hidden" id="editIdVeiculo" name="id">

                    <!-- Identificação -->
                    <div class="cmg-section">
                        <h6 class="cmg-section__title"><span class="cmg-step">01</span> Identificação</h6>
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label class="cmg-field__label" for="editPlacaVeiculo">Placa <span class="cmg-required">*</span></label>
                                <input type="text" class="form-control is-km" id="editPlacaVeiculo" name="placa" style="text-transform: uppercase;">
                            </div>
                            <div class="form-group col-md-4">
                                <label class="cmg-field__label" for="editMarcaVeiculo">Marca <span class="cmg-required">*</span></label>
                                <select class="form-control" id="editMarcaVeiculo" name="marca"></select>
                            </div>
                            <div class="form-group col-md-5">
                                <label class="cmg-field__label" for="editModeloVeiculo">Modelo <span class="cmg-required">*</span></label>
                                <select class="form-control" id="editModeloVeiculo" name="modelo"></select>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="cmg-field__label" for="editDescricaoVeiculo">Descrição do veículo</label>
                                <input type="text" class="form-control" id="editDescricaoVeiculo" name="descricao" placeholder="Exemplo: G1, G11, DIRAV">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="editCategoriaVeiculo">Categoria</label>
                                <select class="form-control" name="categoria" id="editCategoriaVeiculo"></select>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="editPatrimonioVeiculo">Patrimônio</label>
                                <select class="form-control" name="patrimonio" id="editPatrimonioVeiculo"></select>
                            </div>
                        </div>
                    </div>

                    <!-- Locação e abastecimento -->
                    <div class="cmg-section">
                        <h6 class="cmg-section__title"><span class="cmg-step">02</span> Locação e abastecimento</h6>
                        <div class="form-row">
                            <div class="form-group col-md-4 mostrar-tipo-patrimonio d-none">
                                <span class="cmg-field__label">Tipo de locação</span>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="editRadioPatrimonioFixo" name="tipo_patrimonio" class="custom-control-input" value="1">
                                    <label class="custom-control-label" for="editRadioPatrimonioFixo">Fixo</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="editRadioPatrimonioEventual" name="tipo_patrimonio" class="custom-control-input" value="2">
                                    <label class="custom-control-label" for="editRadioPatrimonioEventual">Eventual</label>
                                </div>
                            </div>
                            <div class="form-group col-md-8">
                                <span class="cmg-field__label">Abastecimento</span>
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
                                    <label class="custom-control-label" for="editRadioAbastecimentoEletrico">Elétrico</label>
                                </div>
                            </div>
                            <div class="form-group col-md-6 mostrar-opcao-locadora d-none">
                                <label class="cmg-field__label" for="editLocadoraVeiculo">Locadora</label>
                                <select class="form-control" name="locadora" id="editLocadoraVeiculo"></select>
                            </div>
                        </div>
                    </div>

                    <!-- Documentação -->
                    <div class="cmg-section">
                        <h6 class="cmg-section__title"><span class="cmg-step">03</span> Documentação</h6>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="editRenavamVeiculo">Renavam</label>
                                <input type="text" class="form-control" id="editRenavamVeiculo" name="renavam">
                            </div>
                            <div class="form-group col-md-3">
                                <label class="cmg-field__label" for="editCorVeiculo">Cor</label>
                                <input type="text" class="form-control" id="editCorVeiculo" name="cor">
                            </div>
                            <div class="form-group col-md-3">
                                <label class="cmg-field__label" for="editAnoVeiculo">Ano</label>
                                <input type="text" class="form-control" id="editAnoVeiculo" name="ano">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="editCartaoVeiculo">Nº cartão abastecimento</label>
                                <input type="text" class="form-control" id="editCartaoVeiculo" name="cartao">
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn cmg-btn cmg-btn--gold"><i class="fas fa-save"></i> Salvar alterações</button>
                </form>
            </div>
        </div>
    </div>
</div>
