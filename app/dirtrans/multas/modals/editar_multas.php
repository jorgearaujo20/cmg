<div class="modal fade" id="modalEditarMultas" tabindex="-1" role="dialog" aria-labelledby="modalEditarMultasLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 20px 24px; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title" id="modalEditarMultasLabel" style="font-weight: 700; color: #0f172a; font-size: 18px;">
                    <i class="fas fa-edit text-warning" style="margin-right: 8px;"></i> Editar Registro de Infração <span id="edit-id-badge" class="badge bg-warning text-dark" style="font-size: 12px; font-weight: 700; margin-left: 5px;"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true" style="font-size: 24px; color: #94a3b8;">&times;</span>
                </button>
            </div>

            <form id="form-editar-multa" autocomplete="off">
                <input type="hidden" name="id" id="edit-id">

                <div class="modal-body" style="padding: 24px; max-height: 70vh; overflow-y: auto; font-size: 13px;">
                    
                    <h6 style="font-weight: 700; color: #ffc107; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        1. Dados de Controle e Origem
                    </h6>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">ORD</label>
                            <input type="number" class="form-control input-moderno" name="ord" id="edit-ord">
                        </div>
                        <div class="form-group col-md-5">
                            <label class="font-weight-600 text-muted">Empresa Locadora</label>
                            <input type="text" class="form-control input-moderno" name="empresa" id="edit-empresa" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Número do Doc (SEI/CI)</label>
                            <input type="text" class="form-control input-moderno" name="numero_doc" id="edit-numero-doc" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Chegada da NAI na DT</label>
                            <input type="date" class="form-control input-moderno" name="data_chegada_nai_dt" id="edit-data-chegada">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Envio da NAI pela DT</label>
                            <input type="text" class="form-control input-moderno" name="data_envio_nai_dt" id="edit-data-envio">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Setor Destino</label>
                            <input type="text" class="form-control input-moderno" name="setor" id="edit-setor">
                        </div>
                    </div>

                    <hr style="border-top: 1px dashed #e2e8f0; margin: 20px 0;">

                    <h6 style="font-weight: 700; color: #ffc107; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        2. Dados da Infração e Valor
                    </h6>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Nº da Notificação</label>
                            <input type="text" class="form-control input-moderno" name="numero_notificacao" id="edit-notificacao" required>
                        </div>
                        <div class="form-group col-md-5">
                            <label class="font-weight-600 text-muted">Tipo de Infração</label>
                            <input type="text" class="form-control input-moderno" name="tipo_infracao" id="edit-tipo-infracao">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">Valor (R$)</label>
                            <input type="text" class="form-control input-moderno" name="valor" id="edit-valor" placeholder="0,00">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Data da Infração</label>
                            <input type="date" class="form-control input-moderno" name="data_infracao" id="edit-data-infracao" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Veículo / Placa</label>
                            <input type="text" class="form-control input-moderno" name="placa" id="edit-placa" required style="text-transform: uppercase;">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Modelo do Veículo</label>
                            <input type="text" class="form-control input-moderno" name="modelo" id="edit-modelo" style="text-transform: uppercase;">
                        </div>
                    </div>

                    <hr style="border-top: 1px dashed #e2e8f0; margin: 20px 0;">

                    <h6 style="font-weight: 700; color: #ffc107; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        3. Identificação do Condutor Infrator e Prazos
                    </h6>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">GRAD.</label>
                            <input type="text" class="form-control input-moderno" name="grad" id="edit-grad">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-600 text-muted">Nome do Condutor</label>
                            <input type="text" class="form-control input-moderno" name="condutor" id="edit-condutor">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-600 text-muted">Matrícula / Cadastro</label>
                            <input type="text" class="form-control input-moderno" name="matricula" id="edit-matricula">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Prazo de Resposta</label>
                            <input type="date" class="form-control input-moderno" name="prazo_resposta" id="edit-prazo-resposta">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Retorno da NAI</label>
                            <input type="date" class="form-control input-moderno" name="retorno_nai" id="edit-retorno-nai">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Prazo Apresentação</label>
                            <input type="date" class="form-control input-moderno" name="prazo_apresentacao_condutor" id="edit-prazo-apresentacao">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Condutor Solicitou NIP?</label>
                            <select class="form-control input-moderno" name="condutor_solicitou_nip" id="edit-solicitou-nip">
                                <option value="">Não Informado</option>
                                <option value="Sim">Sim</option>
                                <option value="Não">Não</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-600 text-muted">Status do Pagamento</label>
                            <input type="text" class="form-control input-moderno" name="pagamento" id="edit-pagamento">
                        </div>
                    </div>

                    <hr style="border-top: 1px dashed #e2e8f0; margin: 20px 0;">

                    <h6 style="font-weight: 700; color: #ffc107; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; margin-bottom: 15px;">
                        4. Histórico de Procedimentos e Observações
                    </h6>
                    <div class="form-group">
                        <label class="font-weight-600 text-muted">Procedimentos (Parte 1)</label>
                        <textarea class="form-control textarea-moderno" name="procedimentos" id="edit-procedimentos" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-600 text-muted">Procedimentos (Parte 2)</label>
                        <textarea class="form-control textarea-moderno" name="procedimentos2" id="edit-procedimentos2" rows="2"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-600 text-muted">Observação Geral</label>
                            <textarea class="form-control textarea-moderno" name="observacao" id="edit-observacao" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-600 text-muted">Outros Detalhes</label>
                            <textarea class="form-control textarea-moderno" name="outros" id="edit-outros" rows="2"></textarea>
                        </div>
                    </div>

                </div>

                <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 15px 24px; border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 50px; padding: 8px 20px; font-weight: 600; font-size: 13px;">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-warning text-dark" style="background: #ffc107 !important; border: none; border-radius: 50px; padding: 8px 24px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(255, 193, 7, 0.15);">
                        Atualizar Infração <i class="fas fa-save" style="margin-left: 5px;"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>