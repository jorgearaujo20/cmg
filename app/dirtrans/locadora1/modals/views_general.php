<div class="modal fade" id="viewsGeneralCarModal" tabindex="-1" role="dialog" aria-labelledby="viewsGeneralCarTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewsGeneralCarTitle">Detalhes Geral Locados Eventuais</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="d-flex flex-row-reverse">
                            <div class="form-group row">
                                <label for="inputData1" class="col-sm-2 col-form-label">&nbsp;</label>
                                <div class="col-sm-10">
                                    <input type="date" class="form-control" id="inputData2">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputData2" class="col-sm-2 col-form-label">&nbsp;</label>
                                <div class="col-sm-10">
                                    <input type="date" class="form-control" id="inputData1">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Locadora</th>
                                    <th>Veículo</th>
                                    <th>Entrada</th>
                                    <th>Saída</th>
                                    <th>Dias</th>
                                    <th>Valor</th>
                                </tr>
                            </thead>
                            <tbody id="footer-views-general">

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>