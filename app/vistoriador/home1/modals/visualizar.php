<div class="modal fade" id="visualizacaoCargaVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualizacaoCargaVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizacaoCargaVeiculoMissaoTitle">Visualização Carga do Veículos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:11px;">

                <div class="row">

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <ul class="list-unstyled" id="detalhe-veiculo-1">

                        </ul>

                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <a data-sub-html="Demo Description" id="link-foto-0">
                                    <img class="img-responsive thumbnail" id="img-0" alt="">
                                </a>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <a data-sub-html="Demo Description" id="link-foto-1">
                                    <img class="img-responsive thumbnail" id="img-1" alt="">
                                </a>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <a data-sub-html="Demo Description" id="link-foto-2">
                                    <img class="img-responsive thumbnail" id="img-2" alt="">
                                </a>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <a data-sub-html="Demo Description" id="link-foto-3">
                                    <img class="img-responsive thumbnail" id="img-3" alt="">
                                </a>
                            </div>
                        </div>

                            <ul class="list-unstyled" id="detalhe-veiculo-2">

                            </ul>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <label><strong>VEÍCULO APRESENTANDO PROBLEMA OU AVARIA?</strong></label>
                            <textarea class="form-control" id="textarea-relato-motorista">
                        </textarea><br>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <label><strong>DESCRIÇÃO DO VISTORIADOR</strong></label>
                            <form id="form-cad-problema-veiculo">
                                <input type="hidden" name="id_km_veiculo" id="id_km_veiculo_problema">
                                <textarea class="form-control" name="descricao" id="relato-vistoriador" placeholder="Relate o problema, defeito ou avaria aqui">
                        </textarea><br>
                                <span id="descricao-vistoriador"></span><br>
                                <button type="submit" class="btn btn-sm btn-success" id="btn-cad-avaria-vistoriador">CADASTRAR</button>
                            </form>
                        </div>

                    </div>

                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>