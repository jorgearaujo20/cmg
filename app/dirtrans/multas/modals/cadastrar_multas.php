<div class="modal fade" id="modalCadMultas" tabindex="-1" role="dialog" aria-labelledby="modalCadMultasLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 20px 24px; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title" id="modalCadMultasLabel" style="font-weight: 700; color: #0f172a; font-size: 18px;">
                    <i class="fas fa-file-invoice text-success" style="margin-right: 8px;"></i> Cadastrar Nova Infração
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true" style="font-size: 24px; color: #94a3b8;">&times;</span>
                </button>
            </div>

            <form id="form-cadastrar-multa" autocomplete="off">
                <div class="modal-body" style="padding: 24px; max-height: 70vh; overflow-y: auto; font-size: 13px;">
                    
                    <h6 style="font-weight: 700; color: #27ae60; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        1. Dados de Controle e Origem
                    </h6>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">ORD</label>
                            <input type="number" class="form-control input-moderno" name="ord" placeholder="Ex: 1">
                        </div>
                        <div class="form-group col-md-5">
                            <label class="font-weight-600 text-muted">Empresa Locadora</label>
                            <input type="text" class="form-control input-moderno" name="empresa" required placeholder="Ex: LM ou CS Brasil">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Número do Doc (SEI/CI)</label>
                            <input type="text" class="form-control input-moderno" name="numero_doc" required placeholder="Ex: SEI 0000592-27">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Chegada da NAI na DT</label>
                            <input type="date" class="form-control input-moderno" name="data_chegada_nai_dt">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Envio da NAI pela DT</label>
                            <input type="text" class="form-control input-moderno" name="data_envio_nai_dt" placeholder="Ex: jan/26 ou data">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Setor Destino</label>
                            <input type="text" class="form-control input-moderno" name="setor" placeholder="Ex: Dirseg">
                        </div>
                    </div>

                    <hr style="border-top: 1px dashed #e2e8f0; margin: 20px 0;">

                    <h6 style="font-weight: 700; color: #27ae60; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        2. Dados da Infração e Valor
                    </h6>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Nº da Notificação</label>
                            <input type="text" class="form-control input-moderno" name="numero_notificacao" required placeholder="Ex: R007239228">
                        </div>
                        <div class="form-group col-md-5">
                            <label class="font-weight-600 text-muted">Tipo de Infração</label>
                            <input type="text" class="form-control input-moderno" name="tipo_infracao" placeholder="Ex: Velocidade">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">Valor (R$)</label>
                            <input type="text" class="form-control input-moderno" name="valor" placeholder="0,00" id="cad-valor-multa">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Data da Infração</label>
                            <input type="date" class="form-control input-moderno" name="data_infracao" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Veículo / Placa</label>
                            <input type="text" class="form-control input-moderno" name="placa" required placeholder="Ex: SJQ0I31" style="text-transform: uppercase;">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Modelo do Veículo</label>
                            <input type="text" class="form-control input-moderno" name="modelo" placeholder="Ex: COROLLA" style="text-transform: uppercase;">
                        </div>
                    </div>

                    <hr style="border-top: 1px dashed #e2e8f0; margin: 20px 0;">

                    <h6 style="font-weight: 700; color: #27ae60; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        3. Identificação do Condutor Infrator e Prazos
                    </h6>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">GRAD.</label>
                            <input type="text" class="form-control input-moderno" name="grad" placeholder="Ex: SD PM">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-600 text-muted">Nome do Condutor</label>
                            <input type="text" class="form-control input-moderno" name="condutor" placeholder="Nome completo">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">Matrícula / Cadastro</label>
                            <input type="text" class="form-control input-moderno" name="matricula" placeholder="Apenas números">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Prazo de Resposta</label>
                            <input type="date" class="form-control input-moderno" name="prazo_resposta">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Retorno da NAI</label>
                            <input type="date" class="form-control input-moderno" name="retorno_nai">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Prazo Apresentação</label>
                            <input type="date" class="form-control input-moderno" name="prazo_apresentacao_condutor">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Condutor Solicitou NIP?</label>
                            <select class="form-control input-moderno" name="condutor_solicitou_nip">
                                <option value="">Não Informado</option>
                                <option value="Sim">Sim</option>
                                <option value="Não">Não</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Status do Pagamento</label>
                            <input type="text" class="form-control input-moderno" name="pagamento" placeholder="Ex: Pago / Em aberto">
                        </div>
                    </div>

                    <hr style="border-top: 1px dashed #e2e8f0; margin: 20px 0;">

                    <h6 style="font-weight: 700; color: #27ae60; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        4. Histórico de Procedimentos e Observações
                    </h6>
                    <div class="form-group">
                        <label class="font-weight-600 text-muted">Procedimentos (Parte 1)</label>
                        <textarea class="form-control textarea-moderno" name="procedimentos" rows="2" placeholder="Descreva os procedimentos tomados..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-600 text-muted">Procedimentos (Parte 2)</label>
                        <textarea class="form-control textarea-moderno" name="procedimentos2" rows="2" placeholder="Descreva complementos se houver..."></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-600 text-muted">Observação Geral</label>
                            <textarea class="form-control textarea-moderno" name="observacao" rows="2"></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-600 text-muted">Outros Detalhes</label>
                            <textarea class="form-control textarea-moderno" name="outros" rows="2"></textarea>
                        </div>
                    </div>

                </div>

                <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 15px 24px; border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 50px; padding: 8px 20px; font-weight: 600; font-size: 13px;">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-success" style="background: #27ae60 !important; border: none; border-radius: 50px; padding: 8px 24px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(39, 174, 96, 0.15);">
                        Salvar Registro <i class="fas fa-save" style="margin-left: 5px;"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
    .input-moderno {
        height: 40px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #f8fafc !important;
        font-size: 13px !important;
        color: #334155 !important;
        transition: all 0.2s ease !important;
    }
    .input-moderno:focus, .textarea-moderno:focus {
        border-color: #27ae60 !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.1) !important;
        outline: none !important;
    }
    .textarea-moderno {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #f8fafc !important;
        font-size: 13px !important;
        color: #334155 !important;
    }
    .font-weight-600 { font-weight: 600; }
</style>