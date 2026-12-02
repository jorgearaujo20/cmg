<div class="modal fade" id="editarDetalheCidadeModal" tabindex="-1" role="dialog" aria-labelledby="editarDetalheCidadeTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarDetalheCidadeTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-edit-detalhe-cidade">
                    <div class="row">
                        <input type="hidden" name="id_cidade" id="id_cidade_edit_detalhe">
                        <input type="hidden" name="id_detalhe_cidade" id="id_detalhe_cidade">
                        <input type="hidden" name="cidade" class="nome_cidade">

                        <div class="col-md-6 col-sm-12">

                            <div class="card-header">
                                Localização
                            </div>
                            <div class="card-body">
                                <div class="form-group col-md-12">
                                    <label>Hospital (ou mais Próximo)</label><br>
                                    <em style="font-size: 8px;">Nome do hospital da cidade ou da cidade mais próximo com a distância</em>
                                    <input type="text" class="form-control"id="editHospital" name="hospital">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Delegacia</label>
                                    <input type="text" class="form-control" id="editDelegacia" name="delegacia">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Nome Hospedagem GE ficou (ou mais Próximo)</label>
                                    <input type="text" class="form-control" id="editHotelGe" name="hotel_ge">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Geolocalização</label>
                                    <input type="text" class="form-control geolocalizacao_hospedagem_ge" id="editGeolocalizacaoHospedagemGe" name="geolocalizacao">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Endereço</label>
                                    <input type="text" class="form-control endereco_hospedagem_ge" id="editEderecoHospedagemGe" name="endereco_hospedagem_ge">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Nome Hospedagem EFETIVO ficou (ou mais Próximo)</label>
                                    <input type="text" class="form-control" id="editHotelEfetivo" name="hotel_efetivo">
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-12 col-md-6">

                            <div class="card-header">
                                Situação Política
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <label>Nome Prefeito</label>
                                        <input type="text" class="form-control" id="editNomePrefeito" name="nome_prefeito">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Residência Prefeito</label>
                                        <input type="text" class="form-control" id="editResidenciaPrefeito" name="residencia_prefeito">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Partido Político</label>
                                        <input type="text" class="form-control" id="editPartidoPolitico" name="partido_politico">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Partido Oposição</label>
                                        <input type="text" class="form-control" id="editpartidoOposicao" name="partido_oposicao">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-12 col-md-12">

                            <div class="card-header">
                                Característica Cidade
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Emprego Veículo Especial</label>
                                        <div class="form-group">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="emprego_veiculo" type="radio" id="editRadioVeiculoSim" value="Sim">
                                                <label class="form-check-label" for="editRadioVeiculoSim">Sim</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="emprego_veiculo" type="radio" id="editRadioVeiculoNao" value="Nao">
                                                <label class="form-check-label" for="editRadioVeiculoNao">Não</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label>Operadora Telefônica</label>
                                        <div class="form-group">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="operadora_telefonica[]" type="checkbox" id="editRadioOperadoraClaro" value="Claro">
                                                <label class="form-check-label" for="editRadioOperadoraClaro">Claro</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="operadora_telefonica[]" type="checkbox" id="editRadioOperadoraTim" value="Tim">
                                                <label class="form-check-label" for="editRadioOperadoraTim">Tim</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="operadora_telefonica[]" type="checkbox" id="editRadioOperadoraVivo" value="Vivo">
                                                <label class="form-check-label" for="editRadioOperadoraVivo">Vivo</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Principal Rodovia Acesso </label>
                                        <div class="form-check form-check-inline">
                                            <label class="form-check-label" for="mostraMapaRodovia">Mapa?</label>
                                            <input class="form-check-input mostraMapaRodovia" type="checkbox" id="mostraMapaRodovia">
                                            <input type="text" class="form-control" id="editRodovia" name="rodovia">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Facções Criminosas</label>
                                        <input type="text" class="form-control" id="editFaccao" name="faccao">
                                    </div>
                                    <div class="form-group col-md-8">
                                        <label>Obras do GE</label>
                                        <input type="text" class="form-control" id="editObraGe" name="obra_ge">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-12 col-sm-12">

                            <div class="card-header">
                                Especializadas
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-3">
                                        <label>CPR da Região</label>
                                        <input type="text" class="form-control" id="editCprRegiao" name="cpr_regiao">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>CIPE da Região </label>
                                        <input type="text" class="form-control" id="editCipeRegiao" name="cipe_regiao">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Bombeiro da Região </label>
                                        <input type="text" class="form-control" id="editBombeiroRegiao" name="bombeiro_regiao">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div><!-- Final do row -->
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Editar</button>
            </div>
            </form>
        </div>
    </div>
</div>