<style>
    /* =========================================
       MODAL BOTTOM SHEET (ESTILO GAVETA)
       ========================================= */
    .modal-content-app {
        border: none;
        box-shadow: 0 -10px 40px rgba(0,0,0,0.15);
    }
    
    @media (max-width: 768px) {
        .modal-dialog-mobile {
            display: flex;
            align-items: flex-end;
            min-height: 100%;
            margin: 0;
        }
        .modal-content-app {
            border-radius: 24px 24px 0 0 !important;
            width: 100%;
            max-height: 95vh;
        }
    }

    .modal-drag-handle {
        width: 40px;
        height: 5px;
        background-color: #cbd5e1;
        border-radius: 10px;
        margin: 12px auto 0 auto;
    }

    .modal-header-app {
        border-bottom: none;
        padding: 16px 24px 8px 24px;
    }
    
    .modal-title-app {
        font-weight: 700;
        color: #0f172a;
        font-size: 1.25rem;
    }

    /* =========================================
       FORMULÁRIOS ESTILO APP
       ========================================= */
    .form-group-app label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control-app {
        height: 52px; /* Altura ideal para o dedo */
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        color: #0f172a;
        font-size: 16px; /* Evita zoom automático no iPhone */
        padding: 0 16px;
        width: 100%;
        box-shadow: none !important;
        transition: all 0.2s;
    }
    .form-control-app:focus {
        border-color: #4f46e5;
        background-color: #ffffff;
    }

    .form-control-app-readonly {
        background-color: #eef2ff !important;
        border-color: #c7d2fe !important;
        color: #3730a3 !important;
        font-weight: 700;
        cursor: not-allowed;
        text-align: center;
    }

    /* =========================================
       CORREÇÃO DO INPUT DATE PARA iOS (iPHONE)
       ========================================= */
    .ios-date-fix {
        -webkit-appearance: none;
        display: block;
        width: 100%;
        min-height: 52px;
        line-height: 52px;
        background-color: #f8fafc;
        align-items: center; 
    }

    /* =========================================
       RADIO BUTTONS ESTILO "CHIPS" (MODERNO)
       ========================================= */
    .chip-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 8px;
    }
    .radio-chip-input {
        display: none;
    }
    .radio-chip-label {
        background-color: #f1f5f9;
        color: #64748b;
        border: 1.5px solid transparent;
        padding: 10px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        margin: 0;
        user-select: none;
    }
    /* Quando o Chip for selecionado */
    .radio-chip-input:checked + .radio-chip-label {
        background-color: #e0e7ff;
        color: #4f46e5;
        border-color: #4f46e5;
    }
    /* Quando o Chip estiver desabilitado */
    .radio-chip-input:disabled + .radio-chip-label {
        opacity: 0.45;
        cursor: not-allowed;
    }

    /* =========================================
       SEÇÕES E BOTÃO FINAL
       ========================================= */
    .section-title {
        font-size: 11px;
        font-weight: 700;
        color: #ef4444;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 20px 0 10px 0;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 6px;
    }

    .btn-app-submit {
        background-color: #10b981;
        color: #ffffff;
        height: 56px;
        border-radius: 14px;
        font-size: 16px;
        font-weight: bold;
        width: 100%;
        border: none;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        transition: background-color 0.2s;
    }
    .btn-app-submit:hover {
        background-color: #059669;
    }
</style>

<div class="modal fade" id="cadPlanoFeriasMissaoModal" tabindex="-1" role="dialog" aria-labelledby="cadPlanoFeriasMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-mobile modal-dialog-scrollable" role="document">
        <div class="modal-content modal-content-app">
            
            <div class="modal-drag-handle"></div>
            
            <div class="modal-header modal-header-app">
                <h5 class="modal-title modal-title-app" id="cadPlanoFeriasMissaoTitle">Cadastrar Férias</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size: 28px; color: #94a3b8;">&times;</span>
                </button>
            </div>
            
            <div class="modal-body px-4 pb-2 pt-0">
                <form id="form-cad-plano-ferias">
                    <input type="hidden" id="ano_ja_gozado">
                    
                    <div class="form-row">
                        <div class="form-group form-group-app col-12 mt-3">
                            <label>Período Aquisitivo</label>
                            <select class="form-control-app" name="ano" required>
                                <option value="">Selecione...</option>
                                <option value="2024">2024/2025</option>
                                <option value="2025">2025/2026</option>
                                <option value="2026">2026/2027</option>
                                <option value="2027">2027/2028</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group form-group-app col-12">
                            <label>Data de Praça</label>
                            <input type="date" class="form-control-app ios-date-fix" name="efetivacao" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group form-group-app col-12">
                            <label>Setor de Serviço</label>
                            <select class="form-control-app" name="setor" id="cad-select-setor" required>
                                <option value="0">Selecione...</option>
                                <option value="1">Chefe de Operações</option>
                                <option value="2">Vistoriador</option>
                                <option value="3">Auxiliar do Chefe de Operações</option>
                                <option value="4">Motorista</option>
                                <option value="5">Higienizador</option>
                                <option value="6">Oficina</option>
                                <option value="7">Administração</option>
                            </select>
                        </div>
                    </div>                            
                    
                    <div class="form-row">
                        <div class="form-group form-group-app col-12 mb-1">
                            <label>Quantidades de Dias</label>
                            <div class="chip-group">
                                <div id="chip-wrapper-10" class="chip-item-wrapper">
                                    <input class="radio-chip-input" type="radio" name="qtn_dias" id="cadInlineradio1" value="10" disabled>
                                    <label class="radio-chip-label" for="cadInlineradio1">10+10+10</label>
                                </div>
                                <div id="chip-wrapper-15" class="chip-item-wrapper">
                                    <input class="radio-chip-input" type="radio" name="qtn_dias" id="cadInlineradio2" value="15" disabled>
                                    <label class="radio-chip-label" for="cadInlineradio2">15+15</label>
                                </div>
                                <div id="chip-wrapper-20-10" class="chip-item-wrapper">
                                    <input class="radio-chip-input" type="radio" name="qtn_dias" id="cadInlineradio4" value="20_10" disabled>
                                    <label class="radio-chip-label" for="cadInlineradio4">20+10</label>
                                </div>
                                <div id="chip-wrapper-30" class="chip-item-wrapper">
                                    <input class="radio-chip-input" type="radio" name="qtn_dias" id="cadInlineradio3" value="30" disabled>
                                    <label class="radio-chip-label" for="cadInlineradio3">30 dias</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ================= BLOCO 1 ================= -->
                    <h6 id="1opcao" class="section-title d-none">1º Opção</h6>
                    <h6 id="1periodo" class="section-title d-none">1º Período</h6>
                    
                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-10-plano-ferias-1">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (10d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data10_1[]" data-dias="10">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-15-plano-ferias-1">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (15d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data15_1[]" data-dias="15">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-20-plano-ferias-1">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (20d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data20_1[]" data-dias="20">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-30-plano-ferias-1">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (30d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data30[]" data-dias="30">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <!-- ================= BLOCO 2 ================= -->
                    <h6 id="2opcao" class="section-title d-none">2º Opção</h6>
                    <h6 id="2periodo" class="section-title d-none">2º Período</h6>
                    
                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-10-plano-ferias-2">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (10d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data10_1[]" data-dias="10">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-15-plano-ferias-2">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (15d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data15_1[]" data-dias="15">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-20-plano-ferias-2">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (10d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data20_1[]" data-dias="10">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-30-plano-ferias-2">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (30d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data30[]" data-dias="30">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <!-- ================= BLOCO 3 ================= -->
                    <h6 id="3opcao" class="section-title d-none">3º Opção</h6>
                    <h6 id="3periodo" class="section-title d-none">3º Período</h6>
                    
                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-10-plano-ferias-3">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (10d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data10_1[]" data-dias="10">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-15-plano-ferias-3">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (15d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data15_1[]" data-dias="15">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="form-row d-none bloco-datas-ferias" id="cad-periodo-30-plano-ferias-3">
                        <div class="form-group form-group-app col-6">
                            <label>Data de Início (30d)</label>
                            <input type="date" class="form-control-app ios-date-fix input-data-inicio-ferias" name="data30[]" data-dias="30">
                        </div>
                        <div class="form-group form-group-app col-6">
                            <label>Data Final</label>
                            <input type="text" class="form-control-app form-control-app-readonly input-data-fim-preview" placeholder="dd/mm/aaaa" readonly tabindex="-1">
                        </div>
                    </div>

            </div>
            
            <div class="modal-footer border-0 p-4">
                <button type="submit" class="btn-app-submit">Concluir Cadastro</button>
            </div>
            </form>
            
        </div>
    </div>
</div>