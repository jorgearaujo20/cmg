<style>
    /* ✨ Customização e Suavização da Janela Modal */
    #criarOsMissaoModal .modal-content {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.15) !important;
        background: #ffffff !important;
        overflow: hidden;
    }

    /* Cabeçalho Minimalista Institucional */
    #criarOsMissaoModal .modal-header-premium {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 16px 24px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #criarOsMissaoModal .modal-title-premium {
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

    /* Elementos de Formulário */
    #criarOsMissaoModal .form-group label {
        font-size: 12px !important;
        font-weight: 700 !important;
        color: #475569 !important;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        display: inline-block;
        margin-bottom: 6px;
    }

    #criarOsMissaoModal .form-control-premium {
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

    #criarOsMissaoModal .form-control-premium:focus {
        background: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        outline: none !important;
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
        height: 40px;
        padding: 0 20px;
        font-size: 12px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        border: none !important;
        cursor: pointer;
        transition: all 0.2s ease;
        text-transform: uppercase;
    }

    .btn-action-success {
        background: #22c55e !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.15);
    }

    .btn-action-success:hover {
        background: #16a34a !important;
        transform: translateY(-1px);
    }
</style>

<div class="modal fade cmg-modal" id="criarOsMissaoModal" tabindex="-1" role="dialog" aria-labelledby="criarOsMissaoModalTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">

            <div class="modal-header-premium">
                <h5 class="modal-title-premium" id="criarOsMissaoModalTitle">
                    <i class="fas fa-plus-circle" style="color: #4f46e5;"></i> Emitir Ordem de Serviço
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: transparent; border: none; color: #64748b; font-size: 18px; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="modal-body" style="padding: 24px;">

                <div class="timbre-institucional-cmg text-center">
                    <p>CASA MILITAR DO GOVERNADOR</p>
                    <span>Diretoria de Transportes e Planejamento</span>
                </div>

                <div id="firt-part">
                    <form id="form-cad-os">
                        <div class="card" style="border: 1px solid #e2e8f0 !important; border-radius: 12px !important; background: #fff !important; box-shadow: none !important;">
                            <div class="card-body" style="padding: 20px;">

                                <div class="form-group row align-items-center mb-3">
                                    <label for="inputCadNumeroOs" class="col-12 col-sm-4 col-form-label" style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 0;">
                                        Número Ordem Serviço:
                                    </label>

                                    <div class="col-12 col-sm-8 col-md-6">
                                        <div class="input-group" style="display: flex; width: 100%;">
                                            <span class="input-group-text" style="background: #e2e8f0; border: 1px solid #cbd5e1; border-right: none; font-weight: 800; color: #475569; border-top-left-radius: 8px; border-bottom-left-radius: 8px; padding: 0 14px; display: flex; align-items: center; height: 40px;">
                                                DT-
                                            </span>

                                            <input type="number" class="form-control form-control-premium" name="numero_os" id="inputCadNumeroOs" required placeholder="00" style="border-radius: 0 !important; height: 40px !important; border: 1px solid #cbd5e1; background: #f8fafc; font-size: 13px; font-weight: 600; color: #0f172a; flex: 1; padding: 0 14px;">

                                            <span class="input-group-text" style="background: #e2e8f0; border: 1px solid #cbd5e1; border-left: none; font-weight: 700; color: #475569; border-top-right-radius: 8px; border-bottom-right-radius: 8px; padding: 0 14px; display: flex; align-items: center; height: 40px;">
                                                <?= date('Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row mb-3">
                                    <label for="inputCadCidade" class="col-sm-3 col-form-label">Cidade da Missão:</label>
                                    <div class="col-sm-9">
                                        <select class="form-control form-control-premium inputCidade" name="cidade" id="inputCadCidade" required></select>
                                    </div>
                                </div>

                                <div class="form-group row mb-3">
                                    <label for="inputCadObjetivo" class="col-sm-3 col-form-label">Objetivo da Missão:</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control form-control-premium" id="inputCadObjetivo" name="objetivo" style="min-height: 100px; padding: 10px; border-radius: 8px; text-align: justify;" required>DISPONIBILIZAR VEÍCULOS PARA FICAREM A DISPOSIÇÃO DA DIRETORIA DE SEGURANÇA EM MISSÃO COM O EXM° SR GOVERNADOR DO ESTADO (PREC 0 E MISSÃO), CONFORME SOLICITAÇÃO.</textarea>
                                    </div>
                                </div>

                                <div class="form-group row mb-3">
                                    <label for="inputCadLocalApresentacao" class="col-sm-3 col-form-label">Local Apresentação:</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control form-control-premium" name="local_apresentacao" id="inputCadLocalApresentacao"  placeholder="Ex: DIRTRANS - CMG">
                                    </div>
                                </div>

                                <div class="form-group row mb-4 align-items-center">
                                    <label for="inputCadHorarioSaidaMotorista" class="col-sm-7 col-form-label">Horário de Saída do(s) Motorista(s) para Missão:</label>
                                    <div class="col-sm-5">
                                        <input type="time" class="form-control form-control-premium" name="horario_saida_motorista" id="inputCadHorarioSaidaMotorista">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <fieldset class="fieldset-premium-cmg">
                                            <legend class="legend-premium-cmg legend-inicio"><i class="fas fa-play-circle"></i> Início da Missão</legend>
                                            <div class="form-group mb-2">
                                                <label for="inputCadDataInicio">Data:</label>
                                                <input type="date" class="form-control form-control-premium" name="data_inicio" id="inputCadDataInicio" required>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="inputCadHorarioInicio">Horário:</label>
                                                <input type="time" class="form-control form-control-premium" name="horario_inicio" id="inputCadHorarioInicio">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="inputCadLocalInicio">Local:</label>
                                                <input type="text" class="form-control form-control-premium" name="local_inicio" id="inputCadLocalInicio">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label for="inputCadVooInicio">Voo:</label>
                                                <input type="text" class="form-control form-control-premium" name="voo_inicio" id="inputCadVooInicio">
                                            </div>
                                        </fieldset>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <fieldset class="fieldset-premium-cmg">
                                            <legend class="legend-premium-cmg legend-fim"><i class="fas fa-stop-circle"></i> Término da Missão</legend>
                                            <div class="form-group mb-2">
                                                <label for="inputCadDataFim">Data:</label>
                                                <input type="date" class="form-control form-control-premium" name="data_fim" id="inputCadDataFim">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="inputCadHorarioFim">Horário:</label>
                                                <input type="time" class="form-control form-control-premium" name="horario_fim" id="inputCadHorarioFim">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="inputCadLocalFim">Local:</label>
                                                <input type="text" class="form-control form-control-premium" name="local_fim" id="inputCadLocalFim">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label for="inputCadVooFim">Voo:</label>
                                                <input type="text" class="form-control form-control-premium" name="voo_fim" id="inputCadVooFim">
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>

                                <div class="form-group row mb-3">
                                    <label for="inputCadSolicitante" class="col-sm-3 col-form-label">Solicitante:</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control form-control-premium" name="solicitante" id="inputCadSolicitante" required placeholder="Ex: Diretoria de Segurança / DLR">
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label for="inputCadReferencia" class="col-sm-5 col-form-label">Referência do Documento:</label>
                                    <div class="col-sm-7">
                                        <input type="text" class="form-control form-control-premium" name="referencia" id="inputCadReferencia" required placeholder="Ex: e-mail">
                                    </div>
                                </div>

                                <div class="form-group row mb-3">
                                    <label for="inputCadCoordenador" class="col-sm-3 col-form-label">Coordenador:</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control form-control-premium" name="coordenador" id="inputCadCoordenador" placeholder="Ex: Ten PM / Cap PM / Maj PM">
                                    </div>
                                </div>
                                <div class="form-group row mb-4">
                                    <label for="inputCadObservacao" class="col-sm-3 col-form-label">Observação:</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control form-control-premium" name="observacao" id="inputCadObservacao" style="min-height: 70px; padding: 10px; border-radius: 8px;"></textarea>
                                    </div>
                                </div>

                                <div class="d-flex flex-row-reverse" style="border-top: 1px solid #e2e8f0; padding-top: 15px;">
                                    <button type="submit" class="btn-action-premium btn-action-success"><i class="fas fa-arrow-right"></i> CONTINUAR PARA FROTA</button>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>

                <!-- <div class="animate__animated animate__fadeInUp cmg-part-2 d-none" id="second-part">
                    <div class="card" style="border: 1px solid #e2e8f0 !important; border-radius: 12px !important; background: #fff !important; box-shadow: none !important;">
                        <div class="card-body" style="padding: 20px;">

                            <form id="form-add-motorista-veiculo">
                                <input type="hidden" class="inputIdOs" name="id_os">

                                <div class="row mb-4">
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group row align-items-center">
                                            <label for="inputCadDataOs" class="col-sm-3 col-form-label">DATA OS:</label>
                                            <div class="col-sm-9">
                                                <input type="date" class="form-control form-control-premium" id="inputCadDataOs" name="data_cad_os" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3 align-items-end mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 16px; border-radius: 12px;">
                                    <div class="col-12 col-sm-5">
                                        <div class="form-group mb-0">
                                            <label for="inputCadMotoristaOs" class="form-label">Selecionar Motorista</label>
                                            <select class="form-control form-control-premium inputCadMotoristaOs" id="inputCadMotoristaOs" name="motorista_cad_os"></select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-5">
                                        <div class="form-group mb-0">
                                            <label for="inputCadVeiculoOs" class="form-label">Selecionar Viatura / Veículo</label>
                                            <select class="form-control form-control-premium inputCadVeiculoOs" id="inputCadVeiculoOs" name="veiculo_cad_os"></select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-2">
                                        <button type="submit" class="btn-action-premium btn-action-success w-100" style="height: 40px;"><i class="fas fa-plus"></i> ATRELAR</button>
                                    </div>
                                </div>
                            </form>

                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="tbody-motorista-veiculo-os"></div>
                                </div>
                            </div>

                            <div class="d-flex flex-row-reverse" style="border-top: 1px solid #e2e8f0; padding-top: 15px;">
                                <button type="button" class="btn-action-premium btn-action-success" id="btn-finalizar" style="background: #4f46e5 !important; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);"><i class="fas fa-check-double"></i> CONCLUIR E EMITIR</button>
                            </div>

                        </div>
                    </div>
                </div> -->
            </div>

            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 24px;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 700; font-size: 12px; text-transform: uppercase;">Cancelar Emissão</button>
            </div>

        </div>
    </div>
</div>