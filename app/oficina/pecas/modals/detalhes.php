<div class="modal fade" id="detalhesPecaModal" tabindex="-1" role="dialog" aria-labelledby="detalhesPecaTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detalhesPecaTitle">DETALHES DA PEÇA</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 col-6 b-r">
                        <strong>Nome da Peça:</strong>
                        <br>
                        <p class="text-muted" id="nome-peca-detalhe"></p>
                    </div>
                    <div class="col-md-3 col-6 b-r">
                        <strong>Quantidade:</strong>
                        <br>
                        <p class="text-muted" id="quantidade-peca-detalhe"></p>
                    </div>
                    <div class="col-md-6 col-6 b-r">
                        <strong>Veículo Empregado:</strong>
                        <br>
                        <p class="text-muted" id="veiculo-peca-detalhe"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-whitesmoke d-flex justify-content-between">
                <div>
                    <button type="button" class="btn btn-warning" id="btn-editar-peca">Editar</button>
                    <button type="button" class="btn btn-danger" id="btn-exluir-peca">Excluir</button>
                </div>

                <div>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
</div>