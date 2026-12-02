<div class="modal fade cmg-modal" id="editarDevolucaoVeiculoMissaoModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="editarDevolucaoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarDevolucaoVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-pen"></i></span>
                    <span>
                        Editar devolução do veículo
                        <small class="cmg-modal__subtitle">Ajuste os dados registrados na saída</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-editar-devolucao-veiculo">
                    <input type="hidden" class="id_km" name="id_km">

                    <div class="cmg-section cmg-section--muted">
                        <div class="row">
                            <div class="col-6 cmg-field">
                                <span class="cmg-field__label">Placa</span>
                                <p class="cmg-field__value"><span id="edit-devolucao-placa"></span></p>
                            </div>
                            <div class="col-6 cmg-field">
                                <span class="cmg-field__label">Modelo</span>
                                <p class="cmg-field__value"><span id="edit-devolucao-modelo"></span></p>
                            </div>
                            <div class="col-6 cmg-field">
                                <span class="cmg-field__label">Deslocamento</span>
                                <p class="cmg-field__value"><span id="edit-devolucao-deslocamento"></span></p>
                                <!-- <select name="deslocamento_devolucao" class="form-control"  id="edit-devolucao-deslocamento">
                                </select>
                                <input type="text" id="edit_local_emprestimo" name="local_emprestimo">
                                <input type="text" id="edit_id_os_modal_pagamento_veiculo" name="id_os">
                                <input type="text" id="edit_id_observacao_devolucao" name="id_observacao">
                                <input type="text" id="edit_id_emprestimo_devolucao" name="id_emprestimo"> -->
                            </div>
                            <div class="col-6 cmg-field">
                                <span class="cmg-field__label">Motorista</span>
                                <p class="cmg-field__value"><span id="edit-devolucao-motorista"></span></p>
                            </div>
                            <!-- <div class="form-group col-md-12" id="edit-observacao-devolucao-veiculo">
                                <input type="text" class="form-control" name="observacao" id="edit-devolucao-observacao">
                            </div> -->
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-sm-6 cmg-field">
                            <label class="cmg-field__label" for="edit-devolucao-km_saida">KM de saída</label>
                            <input type="text" class="form-control is-km" name="km_saida" id="edit-devolucao-km_saida">
                        </div>
                        <div class="col-12 col-sm-6 cmg-field">
                            <label class="cmg-field__label" for="edit-devolucao-giroflex">Giroflex</label>
                            <select name="giroflex" class="form-control" id="edit-devolucao-giroflex"></select>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                    <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn cmg-btn cmg-btn--gold"><i class="fas fa-save"></i> Salvar alterações</button>
                </form>
            </div>
        </div>
    </div>
</div>
