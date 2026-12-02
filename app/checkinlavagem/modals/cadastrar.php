<div class="modal fade" id="modalCadCheckin" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mx-2 mx-sm-auto" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 15px 20px;">
                <h5 class="modal-title" style="font-weight: 700; color: #0f172a; font-size:16px;"><i class="fas fa-plus text-primary mr-1"></i> Abrir Check-in</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="form-cadastrar-checkin">
                <div class="modal-body" style="padding: 20px; font-size: 14px;">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-muted mb-1">ID do Veículo</label>
                        <input type="number" class="form-control" name="id_veiculo" required style="height:44px; border-radius:8px;">
                    </div>
                    <div class="form-group mb-1">
                        <label class="font-weight-bold text-muted mb-1">ID da Categoria</label>
                        <input type="number" class="form-control" name="id_categoria" required style="height:44px; border-radius:8px;">
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8fafc; padding: 12px 20px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius:50px; font-size:13px; font-weight:600;">Cancelar</button>
                    <button type="submit" class="btn btn-primary" style="border-radius:50px; font-size:13px; font-weight:700; background:#3498db !important; border:none;">Salvar Check-in</button>
                </div>
            </form>
        </div>
    </div>
</div>