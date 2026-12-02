<div class="modal fade cmg-modal" id="visualizarVeiculoMissaoModal" role="dialog" aria-labelledby="visualizarVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-car"></i></span>
                    <span>
                        Detalhes do veículo
                        <small class="cmg-modal__subtitle">Cadastro, documentos, locação e histórico de deslocamentos</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="background: var(--surface-2);">
                <div class="row">
                    <div class="col-12 col-lg-7">
                        <div id="lista-detalhe-veiculo"></div>
                        <div class="cmg-section">
                            <div class="cmg-actions" id="btn-visual-veiculo" style="margin:0; padding:0; border:0;"></div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="cmg-section">
                            <h6 class="cmg-section__title"><i class="fas fa-route"></i> Histórico de deslocamentos</h6>
                            <div id="accordion-lista-detalhe"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
