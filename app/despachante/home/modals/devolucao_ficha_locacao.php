<div class="modal fade cmg-modal" id="devFichaLocacaoVeiculoModal" tabindex="-1" role="dialog" aria-labelledby="devFichaLocacaoVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="devFichaLocacaoVeiculoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-undo"></i></span>
                    <span>
                        Devolução da ficha de locadora
                        <small class="cmg-modal__subtitle">Conferência dos dados de entrada e encerramento da locação</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="form-devolucao-ficha-locacao" class="cmg-modal__form">
                <input type="hidden" id="id_locacao_entrada" name="id_locacao_entrada">
                <input type="hidden" id="id_km_veiculo_ficha_devolucao" name="id_km_veiculo">

                <div class="modal-body">
                    
                    <div class="cmg-section cmg-section--muted">
                        <h6 class="cmg-section__title"><i class="fas fa-history"></i> Histórico de entrada (consulta)</h6>
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label for="entFichaLocadoraLocacaoVeiculo" class="cmg-field__label">Locadora</label>
                                <input type="text" class="form-control unique-input-disabled" id="entFichaLocadoraLocacaoVeiculo" name="locadora" disabled>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label for="entFichaDataLocacaoVeiculo" class="cmg-field__label">Data Entrada</label>
                                <input type="date" class="form-control unique-input-disabled" id="entFichaDataLocacaoVeiculo" disabled>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label for="entFichaHoraLocacaoVeiculo" class="cmg-field__label">Horário Entrada</label>
                                <input type="time" class="form-control unique-input-disabled" id="entFichaHoraLocacaoVeiculo" disabled>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label for="entFichaKmInicialLocacaoVeiculo" class="cmg-field__label">Km Inicial</label>
                                <input type="text" class="form-control unique-input-disabled" id="entFichaKmInicialLocacaoVeiculo" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="cmg-section">
                        <h6 class="cmg-section__title"><span class="cmg-step">01</span> Dados de Saída / Devolução</h6>
                        
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label for="devFichaLocadoraLocacaoVeiculo" class="cmg-field__label">Locadora</label>
                                <input type="text" class="form-control unique-input" id="devFichaLocadoraLocacaoVeiculo" name="locadora" disabled>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label for="devFichaDataLocacaoVeiculo" class="cmg-field__label">Data Saída</label>
                                <input type="date" class="form-control unique-input" id="devFichaDataLocacaoVeiculo" name="data">
                            </div>
                            <div class="col-12 col-sm-6 col-md-2 cmg-field">
                                <label for="devFichaHoraLocacaoVeiculo" class="cmg-field__label">Horário Saída</label>
                                <input type="time" class="form-control unique-input" id="devFichaHoraLocacaoVeiculo" name="horario">
                            </div>
                            <div class="col-12 col-sm-6 col-md-2 cmg-field">
                                <label for="devFichaKmInicialLocacaoVeiculo" class="cmg-field__label">Km Final</label>
                                <input type="text" class="form-control unique-input is-km" id="devFichaKmInicialLocacaoVeiculo" name="km" placeholder="000000" >
                            </div>
                            <div class="col-12 col-sm-12 col-md-12 cmg-field">
                                <label for="devFichaObsLocacaoVeiculo" class="cmg-field__label">Observação</label>
                                <input type="text" class="form-control unique-input" id="devFichaObsLocacaoVeiculo" name="observacao" placeholder="Obs. de devolução...">
                            </div>
                        </div>
                    </div>

                    <div class="cmg-section">
                        <div class="cmg-section__head">
                            <h6 class="cmg-section__title"><span class="cmg-step">02</span> Nível Combustível</h6>
                            <span class="cmg-hint"><i class="fas fa-mouse-pointer"></i> Clique sobre o nível atual</span>
                        </div>
                        
                        <div class="segmented-control">
                            <label class="segment-item">
                                <input type="radio" id="inlineradio1" name="combustivel" value="Cheio">
                                <div class="segment-btn is-full"><i class="fas fa-gas-pump"></i> Cheio</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="inlineradio2" name="combustivel" value="3/4">
                                <div class="segment-btn">3/4</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="inlineradio3" name="combustivel" value="1/2">
                                <div class="segment-btn">1/2</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="inlineradio4" name="combustivel" value="1/4">
                                <div class="segment-btn">1/4</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="inlineradio5" name="combustivel" value="Reserva">
                                <div class="segment-btn is-reserve"><i class="fas fa-exclamation-triangle"></i> Reserva</div>
                            </label>
                        </div>
                    </div>

                    <div class="cmg-section">
                        <div class="cmg-section__head">
                            <h6 class="cmg-section__title"><span class="cmg-step">03</span> Checklist de Devolução de Acessórios</h6>
                            <span class="cmg-hint"><i class="fas fa-mouse-pointer"></i> Clique sobre os itens para marcar</span>
                        </div>
                        
                        <div class="modern-checklist-grid">
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Espelho_Externo">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-car-side"></i></span><span class="title">Espelhos Externos</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Espelho_Interno">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-eye"></i></span><span class="title">Espelhos Internos</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Acendedor">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-bolt"></i></span><span class="title">Acendedor</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Documento">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-folder-open"></i></span><span class="title">Documento</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Estepe">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-life-ring"></i></span><span class="title">Estepe</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Macaco">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-wrench"></i></span><span class="title">Macaco</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Triangulo">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-exclamation-triangle"></i></span><span class="title">Triângulo</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Chave_Roda">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-tools"></i></span><span class="title">Chave Roda</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Condicionado">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-wind"></i></span><span class="title">Ar Condicionado</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Tapetes">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-border-all"></i></span><span class="title">Tapetes</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Radio">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-music"></i></span><span class="title">Rádio</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Antena">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-broadcast-tower"></i></span><span class="title">Antena</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Extintor">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-fire-extinguisher"></i></span><span class="title">Extintor</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Calotas">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-circle-notch"></i></span><span class="title">Calotas</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Chaparia">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-shield-alt"></i></span><span class="title">Chaparia</span></div>
                            </label>
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Pintura">
                                <div class="check-card-content"><span class="icon"><i class="fas fa-paint-brush"></i></span><span class="title">Pintura</span></div>
                            </label>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn cmg-btn cmg-btn--gold"><i class="fas fa-clipboard-check"></i> Devolver</button>
                </div>
            </form>

        </div>
    </div>
</div>
