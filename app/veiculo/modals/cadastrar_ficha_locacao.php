<div class="modal fade cmg-modal" id="cadFichaLocacaoVeiculoModal" tabindex="-1" role="dialog" aria-labelledby="cadFichaLocacaoVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="cadFichaLocacaoVeiculoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-file-medical"></i></span>
                    <span>
                        Abertura de ficha de locação
                        <small class="cmg-modal__subtitle">Inspeção de entrada e recebimento da frota externa</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="form-cadastrar-ficha-locacao" class="cmg-modal__form">
                <input type="hidden" id="cad_ficha_id_veiculo" name="id_veiculo">
                <input type="hidden" id="cad_ficha_id_os" name="id_os">
                <input type="hidden" id="tipo_solicitacao" name="tipo_solicitacao">
                <input type="hidden" id="id_list_mv" name="id_list_mv">

                <div class="modal-body">
                    
                    <div class="cmg-section">
                        <h6 class="cmg-section__title"><span class="cmg-step">01</span> Detalhes Logísticos</h6>
                        
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label class="cmg-field__label">Locadora</label>
                                <input type="text" class="form-control unique-input" id="cadFichaLocadoraLocacaoVeiculo" name="locadora" placeholder="Ex: Localiza">
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label class="cmg-field__label">Data de Retirada</label>
                                <input type="date" class="form-control unique-input" id="cadFichaDataLocacaoVeiculo" name="data">
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label class="cmg-field__label">Horário</label>
                                <input type="time" class="form-control unique-input" id="cadFichaHoraLocacaoVeiculo" name="horario">
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 cmg-field">
                                <label class="cmg-field__label">Hodômetro Inicial</label>
                                <input type="text" class="form-control unique-input is-km" id="cadFichaKmInicialLocacaoVeiculo" name="km" placeholder="000000" >
                            </div>
                            <div class="col-12 cmg-field">
                                <label class="cmg-field__label">Observações Gerais de Entrada</label>
                                <input type="text" class="form-control unique-input" id="devFichaObsLocacaoVeiculo" name="observacao" placeholder="Anote avarias pré-existentes leves, riscos ou detalhes adicionais...">
                            </div>
                        </div>
                    </div>

                    <div class="cmg-section">
                        <div class="cmg-section__head">
                            <h6 class="cmg-section__title"><span class="cmg-step">02</span> Nível de Combustível na Entrega</h6>
                            <span class="cmg-hint"><i class="fas fa-mouse-pointer"></i> Clique sobre o nível atual</span>
                        </div>
                        
                        <div class="segmented-control">
                            <label class="segment-item">
                                <input type="radio" id="combustivelCheio" name="combustivel" value="Cheio">
                                <div class="segment-btn is-full"><i class="fas fa-gas-pump"></i> Cheio</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="combustivel3/4" name="combustivel" value="3/4">
                                <div class="segment-btn">3/4</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="combustivel1/2" name="combustivel" value="1/2">
                                <div class="segment-btn">1/2</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="combustivel1/4" name="combustivel" value="1/4">
                                <div class="segment-btn">1/4</div>
                            </label>
                            <label class="segment-item">
                                <input type="radio" id="combustivelReserva" name="combustivel" value="Reserva">
                                <div class="segment-btn is-reserve"><i class="fas fa-exclamation-triangle"></i> Reserva</div>
                            </label>
                        </div>
                    </div>

                    <div class="cmg-section">
                        <div class="cmg-section__head">
                            <h6 class="cmg-section__title"><span class="cmg-step">03</span> Checklist de Conferência de Acessórios</h6>
                            <span class="cmg-hint"><i class="fas fa-mouse-pointer"></i> Clique sobre os itens para marcar</span>
                        </div>
                        
                        <div class="modern-checklist-grid">
                            
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Espelho_Externo">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-car-side"></i></span>
                                    <span class="title">Espelhos Externos</span>
                                </div>
                            </label>
                            
                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Espelho_Interno">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-eye"></i></span>
                                    <span class="title">Espelho Interno</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Acendedor">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-bolt"></i></span>
                                    <span class="title">Acendedor / 12V</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Documento">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-folder-open"></i></span>
                                    <span class="title">CRLV / Documento</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Estepe">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-life-ring"></i></span>
                                    <span class="title">Pneu Estepe</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Macaco">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-wrench"></i></span>
                                    <span class="title">Macaco Mecânico</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Triangulo">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-exclamation-triangle"></i></span>
                                    <span class="title">Triângulo Sinaliz.</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Chave_Roda">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-tools"></i></span>
                                    <span class="title">Chave de Roda</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Condicionado">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-wind"></i></span>
                                    <span class="title">Ar Condicionado</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Tapetes">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-border-all"></i></span>
                                    <span class="title">Jogo de Tapetes</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Radio">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-music"></i></span>
                                    <span class="title">Aparelho Rádio/Mult.</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Antena">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-broadcast-tower"></i></span>
                                    <span class="title">Antena de Teto</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Extintor">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-fire-extinguisher"></i></span>
                                    <span class="title">Extintor Incêndio</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Calotas">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-circle-notch"></i></span>
                                    <span class="title">Calotas de Roda</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Chaparia">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-shield-alt"></i></span>
                                    <span class="title">Integrid. Chaparia</span>
                                </div>
                            </label>

                            <label class="check-card">
                                <input type="checkbox" name="checklist[]" value="Pintura">
                                <div class="check-card-content">
                                    <span class="icon"><i class="fas fa-paint-brush"></i></span>
                                    <span class="title">Estado da Pintura</span>
                                </div>
                            </label>

                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn cmg-btn cmg-btn--primary"><i class="fas fa-cloud-upload-alt"></i> Concluir e salvar</button>
                </div>
            </form>

        </div>
    </div>
</div>
