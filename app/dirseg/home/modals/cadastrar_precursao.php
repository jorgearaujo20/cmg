<div class="modal fade" id="cadPrecursaoModal" tabindex="-1" role="dialog" aria-labelledby="cadPrecursaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadPrecursaoTitle">Cadastrar Precursão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_missao" id="id_missao">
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
                                        <input type="text" class="form-control" id="cadPartidoOposicaoPrecursao" name="partido_politico">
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
                                        <label>Principal Rodovia Acesso </label>
                                        <div class="form-check form-check-inline">
                                            <label class="form-check-label" for="cadMostraMapaRodovia">Mapa?</label>
                                            <input class="form-check-input mostraMapaRodovia" type="checkbox" id="cadMostraMapaRodovia">
                                            <input type="text" class="form-control" name="rodovia">
                                        </div>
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

                        <div class="card">
                            <div class="card-header text-danger">
                                INICIANDO A PRECURSÃO
                            </div>
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="form-group col-md-12">
                                        <label for="deslocamento">Situação:</label><br>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="cadLocalPousoPrecursao" name="situacao" class="custom-control-input" value="zph">
                                            <label class="custom-control-label" for="cadLocalPousoPrecursao">Local de Pouso</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="cadDeslocamentoPrecursao" name="situacao" class="custom-control-input" value="deslocamento">
                                            <label class="custom-control-label" for="cadDeslocamentoPrecursao">Deslocamento</label>
                                        </div>
                                    </div>
                                </div><!-- fim card-header -->
                                <!-- ########################################## Aba de Situacao de Pouso ######################################################### -->
                                <div class="situacao-local-pouso">
                                    <div class="card-header text-danger">
                                        Informações do Local de Pouso
                                    </div>
                                    <div class="form-group col-sm-12 col-md-12">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioEstagioPrecursao" value="estadio">
                                            <label class="form-check-label" for="cadRadioEstagioPrecursao">Estádio Futebol</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioCampoPrecursao" value="campo futebol">
                                            <label class="form-check-label" for="cadRadioCampoPrecursao">Campo Futebol</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioGramadoPrecursao" value="gramado">
                                            <label class="form-check-label" for="cadRadioGramadoPrecursao">Terreno Gramado</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioAeroportoPrecursao" value="aeroporto">
                                            <label class="form-check-label" for="cadRadioAeroportoPrecursao">Aeroporto</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioAerodromoPrecursao" value="aerodromo">
                                            <label class="form-check-label" for="cadRadioAerodromoPrecursao">Aerodromo</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="local_pouso" type="radio" id="cadRadioOutroPrecursao" value="outro">
                                            <label class="form-check-label" for="cadRadioOutroPrecursao">Outros</label>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="cadNomeLocalPouso" name="nome_local">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Coordenadas Geográficas</label>
                                        <input type="text" class="form-control precursaoCoordenadas" id="cadPrecursaoCoordenadas" name="coordenadas">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="cadRemacarLocalizacao" name="remarcar_localizacao" valor="1">
                                            <label class="form-check-label" for="cadRemacarLocalizacao">Remarcar Localização</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Registro do Local:(vídeo)</label>
                                        <input type="file" class="form-control" name="video">
                                        <div id="visulizacao-video-local"></div>
                                    </div>
                                    <div class="card-header text-danger">
                                        Horário de Funcionamento
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="operacao" type="radio" id="cadRadioDiurnoPrecursao" value="Diurno">
                                            <label class="form-check-label" for="cadRadioDiurnoPrecursao">Diurno</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="operacao" type="radio" id="cadRadioDiurnoNortunoPrecursao" value="Diurno-Nortuno">
                                            <label class="form-check-label" for="cadRadioDiurnoNortunoPrecursao">Diurno/Noturno</label>
                                        </div>
                                    </div>
                                </div><!-- Fim Local de Pouso -->
                                <!-- ########################################## Aba de Deslocamento ######################################################### -->
                                <div class="situacao-deslocamento">
                                    <div class="card-header text-danger">
                                        Informações do Deslocamento
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Descreva o Deslocamento:</label>
                                        <em style="font-size: 10px;">Diga de onde saiu para onde vai</em>
                                            <input type="text" class="form-control" id="cadNomeLocalPouso" name="nome_local">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="deslocamento">Modo Deslocamento:</label><br>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="cadAndandoPrecursao" name="modo" class="custom-control-input" value="ANDANDO">
                                            <label class="custom-control-label" for="cadAndandoPrecursao">Andando</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="cadCarroPrecursao" name="modo" class="custom-control-input" value="CARRO">
                                            <label class="custom-control-label" for="cadCarroPrecursao">Carro</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="cadOutroPrecursao" name="modo" class="custom-control-input" value="OUTRO">
                                            <label class="custom-control-label" for="cadOutroPrecursao">Outro</label>
                                            <input type="text" id="inputCadOutroPrecursao" name="modo_outro" class="form-control d-none">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="distancia">Distância(metros):</label>
                                        <input type="number" class="form-control" id="cadDistanciaPrecursao" name="distancia">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="tempo">Tempo:</label>
                                        <em style="font-size: 10px;">Descreva o tempo. ex: 1 hora ou 20 min</em>
                                        <input type="text" class="form-control" id="cadTempoPrecursao" name="tempo">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="arquivo">Arquivo(Caso Tenha):</label>
                                        <input type="file" class="form-control" id="cadArquivoPrecursao" name="arquivo">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Observações</label>
                                        <textarea class="form-control" rows="3" id="cadObservacaoPrecursao" name="observacao"></textarea>
                                    </div>
                                </div><!-- Fim da situacao deslocamento -->
                                <div class="form-group col-md-12">
                                    <label for="data">Data:</label>
                                    <input type="date" class="form-control" id="cadDataPrecursao" name="data" required>
                                </div>
                            </div>
                        </div>

                    </div><!-- Fim col -->
                </div><!-- Fim row -->

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Concluir</button>
            </div>
            </form>
        </div>
    </div>
</div>