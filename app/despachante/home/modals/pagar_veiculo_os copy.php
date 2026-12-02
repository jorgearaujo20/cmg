<div class="modal fade" id="pagarVeiculoOsMissaoModal" tabindex="-1" role="dialog" aria-labelledby="pagarVeiculoOsMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pagarVeiculoOsMissaoTitle">Pagamento Veículo O.S</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="row">
                            <div class="col-md-6 col-6 b-r">
                                <strong>Motorista:</strong>
                                <p class="text-muted" id="os-pagamento-motorista"></p>
                            </div>
                            <div class="col-md-6 col-6 b-r">
                                <strong>Veículo:</strong>
                                <p class="text-muted" id="os-pagamento-veiculo"></p>
                            </div>
                            <div class="col-md-6 col-6 b-r">
                                <strong>Tipo Abastecimento:</strong>
                                <p class="text-muted" id="os-pagamento-abastecimento"></p>
                            </div>
                            <div class="col-md-6 col-6 b-r">
                                <strong>Situação Sinistro:</strong>
                                <p class="text-muted" id="os-pagamento-sinistro"></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <form id="form-pagar-veiculo-os">
                            <input type="hidden" id="pagar-veiculo-id-os" name="id_os">
                            <div class="card">
                                <div class="card-body">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">km Saída</th>
                                                <th class="text-center">Giroflex</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lista-pagar-veiculo-os"></tbody>
                                    </table>
                                    <div class="d-flex flex-row-reverse">
                                        <button type="submit" class="btn btn-success">Pagar Veículo</button>
                                    </div>
                        </form>
                    </div>
                </div>
            </div>
            </div>
            </div>
    <div class="modal-footer bg-whitesmoke br">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
    </div>
</div>
</div>
</div>