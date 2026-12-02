<style>
    /* Estilização da Janela Flutuante do Modal */
    #editProfileModal .modal-content {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.15) !important;
        overflow: hidden;
        font-family: system-ui, -apple-system, sans-serif;
    }
    
    /* Cabeçalho do Modal */
    #editProfileModal .modal-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 24px;
    }
    #editProfileModal .modal-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.3px;
    }
    #editProfileModal .close {
        background: #e2e8f0;
        border: none;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        opacity: 0.8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #475569;
        transition: all 0.15s;
        outline: none !important;
        padding: 0;
        margin: 0;
    }
    #editProfileModal .close:hover {
        background: #cbd5e1;
        opacity: 1;
        color: #0f172a;
    }

    /* Corpo do Modal e Remoção de Bordas do Card Interno */
    #editProfileModal .modal-body {
        padding: 24px !important;
        background: #ffffff;
    }
    #editProfileModal .card {
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
        margin: 0 !important;
    }
    #editProfileModal .card-body {
        padding: 0 !important;
    }

    /* Estilização Elegante de Inputs e Labels */
    #editProfileModal .form-group {
        margin-bottom: 16px !important;
        padding: 0 !important;
    }
    #editProfileModal .form-group label {
        font-size: 11px;
        font-weight: 800;
        color: #4f46e5;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: block;
    }
    #editProfileModal .form-control {
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        padding: 0 14px;
        background: #f8fafc;
        transition: all 0.2s ease-in-out;
        width: 100%;
        box-sizing: border-box;
    }
    #editProfileModal .form-control:focus {
        background: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        outline: none;
    }
    #editProfileModal select.form-control {
        cursor: pointer;
    }
    
    /* Input desativado com visual clean */
    #editProfileModal .form-control:disabled {
        background: #e2e8f0 !important;
        color: #64748b !important;
        cursor: not-allowed;
        border-color: #cbd5e1 !important;
    }

    /* Botão de Submissão */
    #editProfileModal .btn-success {
        background: #22c55e !important;
        color: #ffffff !important;
        border: none !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        padding: 11px 24px !important;
        border-radius: 10px !important;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2) !important;
        transition: all 0.2s;
        cursor: pointer;
        letter-spacing: 0.3px;
    }
    #editProfileModal .btn-success:hover {
        background: #16a34a !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(34, 197, 94, 0.3) !important;
    }

    /* Rodapé da Janela */
    #editProfileModal .modal-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 14px 24px 18px 24px;
    }
    #editProfileModal .info-lock-text {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        display: block;
        margin-top: 4px;
    }
</style>

<div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileTitle">Altere seus Dados</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-edit-profile-modal">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="form-group col-12">
                                        <label for="inputMatricula">Matrícula:</label>
                                        <input type="number" class="form-control" id="inputMatricula">
                                        <input type="hidden" class="id_efetivo" name="id_efetivo">
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputGraduacao">Graduação</label>
                                        <select class="form-control" id="inputGraduacao" name="graduacao"></select>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputNome">Nome:</label>
                                        <input type="text" class="form-control" id="inputNome" name="nome">
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputInstituicao">Instituição:</label>
                                        <select class="form-control" id="inputInstituicao" name="instituicao"></select>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputCpf">CPF:</label>
                                        <input type="text" class="form-control" id="inputCpf" name="cpf" maxlength="11" placeholder="digite somente numeros" required>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputTelefone">Telefone:</label>
                                        <input type="tel" class="form-control" id="inputTelefone" name="telefone" required>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputCnh">Número CNH:</label>
                                        <input type="text" class="form-control" id="inputCnh" name="cnh" maxlength="11" placeholder="digite somente numeros" required>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputCategoria">Categoria:</label>
                                        <select class="form-control" id="inputCategoria" name="categoria" required>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="AB">AB</option>
                                            <option value="AC">AC</option>
                                            <option value="AD">AD</option>
                                            <option value="AE">AE</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="inputValidade">Data Validade CNH:</label>
                                        <input type="hidden" id="inputValidadeHidden" name="data">
                                        <input type="text" class="form-control" id="inputValidade" disabled>
                                        <span class="info-lock-text">
                                            <i class="fas fa-lock" style="margin-right: 3px; color: #4f46e5;"></i> Alteração restrita ao Chefe de Operações.
                                        </span>
                                    </div>
                                    <div class="form-group col-12 d-flex flex-row-reverse" style="margin-top: 24px !important; margin-bottom: 0 !important;">
                                        <button type="submit" class="btn btn-success">SALVAR</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                </form>
            </div>
        </div>
    </div>
</div>