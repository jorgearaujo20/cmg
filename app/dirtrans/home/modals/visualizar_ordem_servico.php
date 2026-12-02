<style>
    /* ✨ Customização e Suavização da Janela Modal */
    #visualizarOsMissaoModal .modal-content {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.15) !important;
        background: #ffffff !important;
        overflow: hidden;
    }

    /* Cabeçalho Minimalista Institucional */
    #visualizarOsMissaoModal .modal-header-premium {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 16px 24px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #visualizarOsMissaoModal .modal-title-premium {
        font-size: 14px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Timbre e Logotipo Interno */
    .timbre-institucional-cmg {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .timbre-institucional-cmg p {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.4;
        letter-spacing: 0.3px;
        margin: 0;
    }

    .timbre-institucional-cmg span {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Títulos de Seção e Elementos de Formulário */
    #visualizarOsMissaoModal .form-group label {
        font-size: 12px !important;
        font-weight: 700 !important;
        color: #475569 !important;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        display: inline-block;
        margin-bottom: 6px;
    }

    #visualizarOsMissaoModal .form-control-premium {
        height: 40px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #f8fafc !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        transition: all 0.2s ease;
        width: 100%;
    }

    #visualizarOsMissaoModal .form-control-premium:focus:not(:disabled) {
        background: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        outline: none !important;
    }

    #visualizarOsMissaoModal .form-control-premium:disabled {
        background: #e2e8f0 !important;
        color: #64748b !important;
        opacity: 0.8;
        cursor: not-allowed;
    }

    /* Fieldsets e Agrupamentos Cronológicos */
    .fieldset-premium-cmg {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 16px 20px !important;
        margin-bottom: 20px !important;
        background: #f8fafc !important;
    }

    .legend-premium-cmg {
        width: auto !important;
        padding: 0 12px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none !important;
        margin-bottom: 0 !important;
    }

    .legend-inicio {
        color: #22c55e !important;
    }

    .legend-fim {
        color: #ef4444 !important;
    }

    /* Customização de Botões de Ações */
    .btn-action-premium {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 38px;
        padding: 0 16px;
        font-size: 12px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        border: none !important;
        cursor: pointer;
        transition: all 0.2s ease;
        text-transform: uppercase;
    }

    .btn-action-save {
        background: #22c55e !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.15);
    }

    .btn-action-save:hover {
        background: #16a34a !important;
        transform: translateY(-1px);
    }

    .btn-action-delete {
        background: #ef4444 !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15);
    }

    .btn-action-delete:hover {
        background: #dc2626 !important;
        transform: translateY(-1px);
    }

    .btn-action-print {
        background: #0ea5e9 !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.15);
    }

    .btn-action-print:hover {
        background: #0284c7 !important;
        transform: translateY(-1px);
    }

    .btn-action-finish {
        background: transparent !important;
        color: #4f46e5 !important;
        border: 1.5px solid #4f46e5 !important;
    }

    .btn-action-finish:hover {
        background: #4f46e5 !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }
</style>

<div class="modal fade cmg-modal" id="visualizarOsMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualizarOsMissaoModalTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">

            <div class="modal-header-premium">
                <h5 class="modal-title-premium" id="visualizarOsMissaoModalTitle">
                    <i class="fas fa-folder-open" style="color: #4f46e5;"></i> Visualizar Ordem de Serviço
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: transparent; border: none; color: #64748b; font-size: 18px; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="modal-body" style="padding: 24px;">
                <form id="form-edit-os">
                    <input type="hidden" class="inputIdOs" name="id_os">
                        <div class="alert alert-danger" id="alert-visual-ajuste" role="alert">
                            
                        </div>
                    <div class="timbre-institucional-cmg text-center">
                        <p>CASA MILITAR DO GOVERNADOR</p>
                        <span>Diretoria de Transportes e Planejamento</span>
                    </div>

                    <div id="alert-situacao-os" class="mb-3"></div>

                    <div class="card" style="border: 1px solid #e2e8f0 !important; border-radius: 12px !important; background: #fff !important; box-shadow: none !important; margin-bottom: 20px;">
                        <div class="card-body" style="padding: 20px;">

                            <div class="form-group row align-items-center mb-3">
                                <label for="inputEditNumeroOs1" class="col-12 col-sm-4 col-form-label" style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 0;">
                                    Número do Registro:
                                </label>

                                <div class="col-12 col-sm-8 col-md-6">
                                    <div class="input-group" style="display: flex; width: 100%;">
                                        <span class="input-group-text" style="background: #e2e8f0; border: 1px solid #cbd5e1; border-right: none; font-weight: 800; color: #475569; border-top-left-radius: 8px; border-bottom-left-radius: 8px; padding: 0 14px; display: flex; align-items: center;">
                                            DT-
                                        </span>

                                        <input type="number" class="form-control form-control-premium inputEditNumeroOs" style="border-radius: 0 !important; height: 40px !important; border: 1px solid #cbd5e1; background: #f8fafc; font-size: 13px; font-weight: 600; color: #0f172a; flex: 1; padding: 0 14px;" disabled>

                                        <input type="hidden" class="inputEditNumeroOs" name="numero_os" id="inputEditNumeroOs1" required>

                                        <span class="input-group-text" style="background: #e2e8f0; border: 1px solid #cbd5e1; border-left: none; font-weight: 700; color: #475569; border-top-right-radius: 8px; border-bottom-right-radius: 8px; padding: 0 14px; display: flex; align-items: center;">
                                            <?= date('Y') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="inputEditCidade" class="col-sm-4 col-form-label">Cidade da Missão:</label>
                                <div class="col-sm-8">
                                    <select class="form-control form-control-premium inputCidade" name="cidade" id="inputEditCidade" required></select>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="inputEditObjetivo" class="col-sm-4 col-form-label">Objetivo da Missão:</label>
                                <div class="col-sm-8">
                                    <textarea class="form-control form-control-premium" id="inputEditObjetivo" name="objetivo" required style="min-height: 100px; padding: 10px; border-radius: 8px;"></textarea>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="inputEditLocalApresentacao" class="col-sm-4 col-form-label">Local de Apresentação:</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control form-control-premium" name="local_apresentacao" id="inputEditLocalApresentacao" required>
                                </div>
                            </div>

                            <div class="form-group row mb-4 align-items-center">
                                <label for="inputEditHorarioSaidaMotorista" class="col-sm-7 col-form-label">Horário de Saída das Viaturas / Motoristas:</label>
                                <div class="col-sm-5">
                                    <input type="time" class="form-control form-control-premium" name="horario_saida_motorista" id="inputEditHorarioSaidaMotorista" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <fieldset class="fieldset-premium-cmg">
                                        <legend class="legend-premium-cmg legend-inicio"><i class="fas fa-play-circle"></i> Início</legend>
                                        <div class="form-group mb-2">
                                            <label for="inputEditDataInicio">Data</label>
                                            <input type="date" class="form-control form-control-premium" name="data_inicio" id="inputEditDataInicio" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="inputEditHorarioInicio">Horário</label>
                                            <input type="time" class="form-control form-control-premium" name="horario_inicio" id="inputEditHorarioInicio" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="inputEditLocalInicio">Local Partida</label>
                                            <input type="text" class="form-control form-control-premium" name="local_inicio" id="inputEditLocalInicio">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="inputEditVooInicio">Voo Vinculado</label>
                                            <input type="text" class="form-control form-control-premium" name="voo_inicio" id="inputEditVooInicio" placeholder="Nenhum">
                                        </div>
                                    </fieldset>
                                </div>

                                <div class="col-12 col-md-6">
                                    <fieldset class="fieldset-premium-cmg">
                                        <legend class="legend-premium-cmg legend-fim"><i class="fas fa-stop-circle"></i> Término</legend>
                                        <div class="form-group mb-2">
                                            <label for="inputEditDataFim">Data</label>
                                            <input type="date" class="form-control form-control-premium" name="data_fim" id="inputEditDataFim">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="inputEditHorarioFim">Horário</label>
                                            <input type="time" class="form-control form-control-premium" name="horario_fim" id="inputEditHorarioFim">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="inputEditLocalFim">Local Encerramento</label>
                                            <input type="text" class="form-control form-control-premium" name="local_fim" id="inputEditLocalFim">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="inputEditVooFim">Voo Retorno</label>
                                            <input type="text" class="form-control form-control-premium" name="voo_fim" id="inputEditVooFim" placeholder="Nenhum">
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="inputEditSolicitante" class="col-sm-3 col-form-label">Solicitante:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control form-control-premium" name="solicitante" id="inputEditSolicitante" required>
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label for="inputEditReferencia" class="col-sm-3 col-form-label">Documento Ref:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control form-control-premium" name="referencia" id="inputEditReferencia" required placeholder="Ex: Ofício ou CI nº 120/2026">
                                </div>
                            </div>

                            <div class="row my-4">
                                <div class="col-12 text-center">
                                    <button type="button" class="btn-action-premium btn-action-print w-100 btn-inserir-motorista-veiculo" id="btn-inserir-motorista-veiculo" style="height: 42px; background: #6366f1 !important; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);">
                                        <i class="fas fa-truck-moving"></i> GERENCIAR MOTORISTAS E VEÍCULOS VINCULADOS
                                    </button>
                                </div>
                                <div class="col-12 mt-3">
                                    <div class="tbody-motorista-veiculo-os"></div>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="inputEditCoordenador" class="col-sm-3 col-form-label">Coordenador:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control form-control-premium" name="coordenador" id="inputEditCoordenador">
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label for="inputEditObservacao" class="col-sm-3 col-form-label">Observações:</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control form-control-premium" name="observacao" id="inputEditObservacao" style="min-height: 80px; padding: 10px; border-radius: 8px;"></textarea>
                                </div>
                            </div>

                            <div class="row pt-3" style="border-top: 1px solid #e2e8f0;">
                                <div class="col-12 col-md-4 mb-2 mb-md-0">
                                    <button type="button" class="btn-action-premium btn-action-finish w-100" id="finalizar-os">
                                        <i class="fas fa-check-double"></i> Concluir Missão
                                    </button>
                                </div>
                                <div class="col-12 col-md-8">
                                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                                        <button type="button" class="btn-action-premium btn-action-print" id="btn-imprimir-modal-visual-os">
                                            <i class="fas fa-print"></i> Imprimir
                                        </button>
                                        <button type="button" class="btn-action-premium btn-action-delete" id="btn-excluir-modal-visual-os">
                                            <i class="fas fa-trash-alt"></i> Excluir
                                        </button>
                                        <button type="submit" class="btn-action-premium btn-action-save" id="btn-alterar-modal-visual-os">
                                            <i class="fas fa-save"></i> Salvar Alterações
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 24px;">
                <button type="button" class="btn btn-danger" data-dismiss="modal" style="border-radius: 8px; font-weight: 700; font-size: 12px; text-transform: uppercase;">Fechar Visualização</button>
            </div>

        </div>
    </div>
</div>