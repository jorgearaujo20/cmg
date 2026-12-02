<!-- Design System Premium — Modal de Cadastro com Scroll Destravado -->
<style>
    /* 🚀 CORREÇÃO CRÍTICA: Destrava o scroll do modal e impede congelamento do body */
    #cadastrarUsuarioModal {
        overflow-y: auto !important;
    }
    
    #cadastrarUsuarioModal .modal-dialog-scrollable .modal-body {
        max-height: calc(100vh - 210px) !important; /* Limita a altura do corpo à tela atual */
        overflow-y: auto !important; /* Força a barra de rolagem elegante apenas no miolo */
    }

    /* Estilização da Janela do Modal */
    #cadastrarUsuarioModal .modal-content {
        border: none !important;
        border-radius: 20px !important;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.18) !important;
        overflow: hidden;
        font-family: system-ui, -apple-system, sans-serif;
    }
    
    /* Cabeçalho do Modal */
    #cadastrarUsuarioModal .modal-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 20px 24px;
    }
    #cadastrarUsuarioModal .modal-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    #cadastrarUsuarioModal .close {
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
    #cadastrarUsuarioModal .close:hover {
        background: #cbd5e1;
        opacity: 1;
        color: #0f172a;
    }

    /* Corpo do Modal e Limpeza de Bordas Legadas */
    #cadastrarUsuarioModal .modal-body {
        padding: 24px !important;
        background: #ffffff;
    }
    #cadastrarUsuarioModal .card-body {
        padding: 0 !important;
    }

    /* Grid e Labels Modernos */
    #cadastrarUsuarioModal .form-group {
        margin-bottom: 18px !important;
    }
    #cadastrarUsuarioModal .form-group label {
        font-size: 11px !important;
        font-weight: 800 !important;
        color: #4f46e5 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px;
        margin-bottom: 4px !important;
        display: inline-block;
    }
    #cadastrarUsuarioModal .form-group em.text-danger {
        font-style: normal !important;
        font-weight: 600 !important;
        color: #64748b !important;
        margin-left: 6px;
    }

    /* Divisória de Seção Interna */
    #cadastrarUsuarioModal .section-divider-title {
        font-size: 11px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #eef2f6;
        padding-bottom: 6px;
        margin: 24px 0 16px 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Inputs e Selects Premium */
    #cadastrarUsuarioModal .form-control {
        height: 44px !important;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 0 14px !important;
        background: #f8fafc !important;
        transition: all 0.2s ease-in-out !important;
        width: 100%;
        box-sizing: border-box;
    }
    #cadastrarUsuarioModal .form-control:focus {
        background: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        outline: none !important;
    }
    
    /* Botão de Sucesso */
    #cadastrarUsuarioModal .btn-success {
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
    #cadastrarUsuarioModal .btn-success:hover {
        background: #16a34a !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(34, 197, 94, 0.3) !important;
    }

    /* Rodapé com margem interna de segurança ampla */
    #cadastrarUsuarioModal .modal-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 20px 24px 34px 24px !important; 
    }
</style>

<div class="modal fade" id="cadastrarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarEfetivoTitle" aria-hidden="true" data-backdrop="static">
    <!-- 🚀 Adicionada a classe modal-dialog-scrollable nativa para ativar o motor de rolagem -->
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarEfetivoTitle">
                    <i class="fas fa-user-plus text-primary" style="font-size: 14px;"></i> Cadastrar Usuário
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="form-cad-usuario" autocomplete="off">
                <div class="modal-body">
                    <div class="card-body">
                        
                        <!-- SEÇÃO 1: DADOS OPERACIONAIS DE ACESSO -->
                        <div class="section-divider-title" style="margin-top: 0 !important;">
                            <i class="fas fa-id-card-alt"></i> Credenciais de Sistema
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputCode">Matrícula</label>
                                <em class="text-danger" style="font-size:10px;">(sem ponto e sem dígito)</em>
                                <input type="text" class="form-control" id="inputCode" name="code" placeholder="Ex: 12345678" maxlength="8" required>
                            </div>
                            
                            <div class="form-group col-md-8">
                                <label for="inputNome">Nome</label>
                                <em class="text-danger" style="font-size:10px;">(completo)</em>
                                <input type="text" class="form-control" id="inputNome" name="nome" placeholder="Digite seu nome completo" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputSit">Situação</label>
                                <select class="form-control" name="situacao" required>
                                    <!-- Conteúdo dinâmico -->
                                </select>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="inputInst">Instituição</label>
                                <select class="form-control" name="instituicao" required>
                                    <!-- Conteúdo dinâmico -->
                                </select>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="inputPost">Posto/Graduação</label>
                                <select class="form-control" name="posto_grad" required>
                                    <!-- Conteúdo dinâmico -->
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="selectDiretoria">Diretoria</label>
                                <select class="form-control" name="diretoria" id="selectDiretoria" required>
                                    <!-- Conteúdo dinâmico -->
                                </select>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="inputPassword">Escolha uma Senha</label>
                                <input type="password" class="form-control" id="inputPassword" name="senha" placeholder="Mínimo 6 caracteres" required>
                            </div>
                        </div>

                        <!-- SEÇÃO 2: DETALHES COMPLEMENTARES DO CONDUTOR -->
                        <div class="section-divider-title">
                            <i class="fas fa-id-card"></i> Detalhes do Motorista / Habilitação
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="inputCpf">CPF</label>
                                <input type="text" class="form-control" id="inputCpf" name="cpf" maxlength="11" placeholder="Somente números" required>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="inputTelefone">Telefone</label>
                                <input type="tel" class="form-control" id="inputTelefone" name="telefone" placeholder="Ex: 71999999999" required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-bottom: 10px !important;">
                            <div class="form-group col-md-5">
                                <label for="inputCnh">Número CNH</label>
                                <input type="text" class="form-control" id="inputCnh" name="cnh" maxlength="11" placeholder="Somente números" required>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputCategoria">Categoria</label>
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

                            <div class="form-group col-md-4">
                                <label for="inputValidade">Data Validade CNH</label>
                                <input type="date" class="form-control" id="inputValidade" name="data" required>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
                <div class="modal-footer bg-whitesmoke br">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle" style="margin-right: 4px;"></i> Cadastrar Usuário
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</div>