<div class="modal fade cmg-modal" id="adicionarVeiculoModal" data-backdrop="static" data-keyboard="false" aria-labelledby="adicionarVeiculoTitle">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adicionarVeiculoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-plus"></i></span>
                    <span>
                        Adicionar veículo
                        <small class="cmg-modal__subtitle">Cadastro de um novo veículo na frota</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-adicionar-veiculo">

                    <!-- Identificação -->
                    <div class="cmg-section">
                        <h6 class="cmg-section__title"><span class="cmg-step">01</span> Identificação</h6>
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label class="cmg-field__label" for="cadPlacaVeiculo">Placa <span class="cmg-required">*</span></label>
                                <input type="text" class="form-control is-km" id="cadPlacaVeiculo" name="placa" maxlength="7" minlength="7" placeholder="ABC1D23" style="text-transform: uppercase;" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="cmg-field__label" for="cadMarcaVeiculo">Marca <span class="cmg-required">*</span></label>
                                <select class="form-control" id="cadMarcaVeiculo" name="marca" required></select>
                            </div>
                            <div class="form-group col-md-5">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="cmg-field__label" for="cadModeloVeiculo">Modelo <span class="cmg-required">*</span></label>
                                    <a href="#" id="adicionar-modelo-veiculo" class="cmg-link" style="font-size:11px; margin-bottom:4px;"><i class="fas fa-plus"></i> Adicionar modelo</a>
                                </div>
                                <select class="form-control" id="cadModeloVeiculo" name="modelo" required></select>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="cadCategoriaVeiculo">Categoria <span class="cmg-required">*</span></label>
                                <select class="form-control" name="categoria" id="cadCategoriaVeiculo" required></select>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="cadPatrimonioVeiculo">Patrimônio <span class="cmg-required">*</span></label>
                                <select class="form-control" name="patrimonio" id="cadPatrimonioVeiculo" required></select>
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
                                    <input type="radio" id="cadRadioPatrimonioFixo" name="tipo_patrimonio" class="custom-control-input" value="1">
                                    <label class="custom-control-label" for="cadRadioPatrimonioFixo">Fixo</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="cadRadioPatrimonioEventual" name="tipo_patrimonio" class="custom-control-input" value="2">
                                    <label class="custom-control-label" for="cadRadioPatrimonioEventual">Eventual</label>
                                </div>
                            </div>
                            <div class="form-group col-md-8 mostrar-abastecimento d-none">
                                <span class="cmg-field__label">Abastecimento <span class="cmg-required">*</span></span>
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
                                    <label class="custom-control-label" for="cadRadioAbastecimentoEletrico">Elétrico</label>
                                </div>
                            </div>
                            <div class="form-group col-md-6 mostrar-opcao-locadora d-none">
                                <label class="cmg-field__label" for="cadLocadoraVeiculo">Locadora <span class="cmg-required">*</span></label>
                                <select class="form-control" name="locadora" id="cadLocadoraVeiculo"></select>
                            </div>
                        </div>
                        <p class="cmg-text-muted" style="margin:0; font-size:12px;"><i class="fas fa-info-circle"></i> As opções aparecem após escolher o patrimônio.</p>
                    </div>

                    <!-- Documentação -->
                    <div class="cmg-section">
                        <h6 class="cmg-section__title"><span class="cmg-step">03</span> Documentação</h6>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="cadRenavamVeiculo">Renavam</label>
                                <input type="text" class="form-control" id="cadRenavamVeiculo" name="renavam">
                            </div>
                            <div class="form-group col-md-3">
                                <label class="cmg-field__label" for="cadCorVeiculo">Cor</label>
                                <input type="text" class="form-control" id="cadCorVeiculo" name="cor">
                            </div>
                            <div class="form-group col-md-3">
                                <label class="cmg-field__label" for="cadAnoVeiculo">Ano</label>
                                <input type="text" class="form-control" id="cadAnoVeiculo" name="ano">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="cadCartaoVeiculo">Nº cartão abastecimento</label>
                                <input type="text" class="form-control" id="cadCartaoVeiculo" name="cartao">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="cmg-field__label" for="cadCrlvVeiculo">Imagem do CRLV</label>
                                <input type="file" class="form-control" id="cadCrlvVeiculo" name="crlv" accept=".png,.pdf,.jpg,.jpeg" style="padding-top:6px;">
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn cmg-btn cmg-btn--primary"><i class="fas fa-check"></i> Cadastrar veículo</button>
                </form>
            </div>
        </div>
    </div>
</div>
