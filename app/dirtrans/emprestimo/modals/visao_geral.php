<div class="modal fade" id="visaoGeralModal" tabindex="-1" role="dialog" aria-labelledby="visaoGeralTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visaoGeralTitle">Visão Geral Empréstimo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:10px;">

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-6">
                        <table class="table table-hover table-bordered border-primary">
                            <thead>
                                <tr>
                                    <th colspan="2" class="text-center text-danger">LOCAL EMPRÉSTIMO</th>
                                </tr>
                                <tr>
                                    <th class="text-center text-info">Local</th>
                                    <th class="text-center text-info">Quantidade</th>
                                </tr>
                            </thead>
                            <tbody id="lista-local"></tbody>
                        </table>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-6">
                        <table class="table table-hover table-bordered border-primary">
                            <thead>
                                <tr>
                                    <th colspan="2" class="text-center text-danger">MODELOS VEÍCULOS</th>
                                </tr>
                                <tr>
                                    <th class="text-center text-info">Modelo</th>
                                    <th class="text-center text-info">Quantidade</th>
                                </tr>
                            </thead>
                            <tbody id="lista-modelo"></tbody>
                        </table>
                    </div>
                </div><!-- row -->

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" id="btn-imprimir-visao-geral">Imprimir</button>
            </div>
        </div>
    </div>
</div>