<div class="modal fade " id="cadDetalheCidadePrecursaoModal" tabindex="-1" role="dialog" aria-labelledby="cadPrecursaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadPrecursaoTitle">Cadastrar Detalhe Cidade da Precursão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cad-detalhe-cidade-precursao">
                    <input type="hidden" name="id_missao" class="id_missao">
                    <input type="hidden" name="id_cidade" class="id_cidade">
                    <div class="row">
                        <div class="col-sm-12 col-xs-12 col-md-12">
                            <div class="card">
                                <div class="card-header text-danger">
                                    INFORMAÇÕES DA CIDADE
                                </div>
                                <div class="card-body">
                                    <div class="card-header text-danger">
                                        Localização
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group col-md-12">
                                            <label>Hospital (ou mais Próximo)</label><br>
                                            <em style="font-size: 8px;">Nome do hospital da cidade ou da cidade mais próximo com a distância</em>
                                            <input type="text" class="form-control" id="cadHospitalPrecursao" name="hospital">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Delegacia</label>
                                            <input type="text" class="form-control" id="cadDelegaciaPrecursao" name="delegacia">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Nome Hospedagem GE ficou (ou mais Próximo)</label>
                                            <input type="text" class="form-control" id="cadHotelGePrecursao" name="hotel_ge">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Geolocalização</label>
                                            <input type="text" class="form-control geolocalizacao_hospedagem_ge" id="cadGeolocalizacaoPrecursao" name="geolocalizacao">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Endereço</label>
                                            <input type="text" class="form-control endereco_hospedagem_ge" id="cadEnderecoPrecursao" name="endereco_hospedagem_ge">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Nome Hospedagem EFETIVO ficou (ou mais Próximo)</label>
                                            <input type="text" class="form-control" id="cadHotelEfetivoPrecursao" name="hotel_efetivo">
                                        </div>
                                    </div>

                                    <div class="card-header text-danger">
                                        Situação Política
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group col-md-12">
                                            <label>Nome Prefeito</label>
                                            <input type="text" class="form-control" id="cadNomePrefeitoPrecursao" name="nome_prefeito">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Residência Prefeito</label>
                                            <input type="text" class="form-control" id="cadResidenciaPrefeitoPrecursao" name="residencia_prefeito">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Partido Político</label>
                                            <input type="text" class="form-control" id="cadPartidoPoliticoPrecursao" name="partido_politico">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Partido Oposição</label>
                                            <input type="text" class="form-control" id="cadPartidoOposicaoPrecursao" name="partido_oposicao">
                                        </div>
                                    </div>

                                    <div class="card-header text-danger">
                                        Característica Cidade
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group col-md-12">
                                            <label>Emprego Veículo Especial</label>
                                            <div class="form-group">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="emprego_veiculo" type="radio" id="cadRadioEmpregoVeiculoSim" value="Sim">
                                                    <label class="form-check-label" for="cadRadioEmpregoVeiculoSim">Sim</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="emprego_veiculo" type="radio" id="cadRadioEmpregoVeiculoNao" value="Nao">
                                                    <label class="form-check-label" for="cadRadioEmpregoVeiculoNao">Não</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Operadora Telefônica</label>
                                            <div class="form-group">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="operadora_telefonica[]" type="checkbox" id="cadOperadoraTelefonicaClaro" value="Claro">
                                                    <label class="form-check-label" for="cadOperadoraTelefonicaClaro">Claro</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="operadora_telefonica[]" type="checkbox" id="cadOperadoraTelefonicaTim" value="Tim">
                                                    <label class="form-check-label" for="cadOperadoraTelefonicaTim">Tim</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="operadora_telefonica[]" type="checkbox" id="cadOperadoraTelefonicaVivo" value="Vivo">
                                                    <label class="form-check-label" for="cadOperadoraTelefonicaVivo">Vivo</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Principais Rodovias Acesso </label>
                                            <input type="text" class="form-control" id="cadRodoviaPrecursao" name="rodovia">
                                            <!-- <div class="form-check form-check-inline">
                                                <label class="form-check-label" for="cadMostraMapaRodovia">Mapa?</label>
                                                <input class="form-check-input mostraMapaRodovia" type="checkbox" id="cadMostraMapaRodovia">                                                
                                            </div> -->
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Facções Criminosas</label>
                                            <input type="text" class="form-control" id="cadFaccaoPrecursao" name="faccao">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Obras do GE</label>
                                            <input type="text" class="form-control" id="cadObraGePrecursao" name="obra_ge">
                                        </div>
                                    </div>

                                    <div class="card-header text-danger">
                                        Especializadas
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group col-md-12">
                                            <label>CPR da Região</label>
                                            <input type="text" class="form-control" id="cadCprRegiaoPrecursao" name="cpr_regiao">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>CIPE da Região </label>
                                            <input type="text" class="form-control" id="cadCipeRegiaoPrecursao" name="cipe_regiao">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Bombeiro da Região </label>
                                            <input type="text" class="form-control" id="cadBombeiroRegiaoPrecursao" name="bombeiro_regiao">
                                        </div>
                                    </div>
                                </div><!-- Fim card-body Localização -->
                            </div><!-- Fim card -->
                        </div>
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Continuar</button>
            </div>
            </form>
        </div>
    </div>
</div>