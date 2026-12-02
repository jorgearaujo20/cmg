<div class="modal fade" id="fotoVeiculoMissaoModal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="fotoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fotoVeiculoMissaoTitle">Carregar foto do Veículos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:11px;">

                <div class="row">
                  <form id="form-cad-foto">

                    <input type="hidden" name="id_km" id="cad-idkm-foto">
                    <input type="hidden" name="cont_foto" id="cad-cont-foto">

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <label class="text-danger">FOTO</label>
                            <div class="form-group col-md-12">
                                <label>Foto da Frente Veículo</label>
                                <input type="file" class="form-control" name="foto" id="cad-modal-foto">
                            </div>
                        </div>
                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="cad-galeria">
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12" id="cont-photo">

                    </div>

                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button> -->
                <button type="submit" class="btn btn-success">Salvar</button>
            </div>
            </form>
        </div>
    </div>
</div>