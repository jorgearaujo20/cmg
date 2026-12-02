<style>
    /* Reaproveita o estilo moderno criado anteriormente */
    .modal-moderno .form-control {
        border-radius: 8px;
        border: 1px solid #cbd5e0;
        box-shadow: none;
        padding: 10px 15px;
        color: #4a5568;
    }
    .modal-moderno .form-control:focus {
        border-color: #3182ce;
        box-shadow: 0 0 0 3px rgba(49,130,206,0.1);
    }
    .modal-moderno label {
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 5px;
    }
    /* Lista de itens (Material/Ocorrência) */
    .list-custom-cad {
        list-style: none;
        padding: 0;
        margin: 0 0 10px 0;
    }
    .list-custom-cad li {
        padding: 8px 10px;
        border-bottom: 1px dashed #e2e8f0;
        background: #f7fafc;
        border-radius: 5px;
        margin-bottom: 5px;
    }
</style>

<div class="modal fade modal-moderno" id="cadastrarLivroModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarLivroTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarLivroTitle"><i class="fas fa-plus-circle text-primary mr-2"></i> Cadastrar Livro de Serviço</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body" style="font-size:13px; color: #4a5568; padding: 20px 25px;">
                <form id="form-cadastro-livro">
                    
                    <div class="section-card mb-4">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="cadNumeroLivro">Número:</label>
                                <input type="tel" class="form-control" id="cadNumeroLivro" name="numero" placeholder="Ex: 001/2026" required>
                            </div>
                            <div class="form-group col-md-8">
                                <label for="cadDataLivro">Data do Serviço:</label>
                                <input type="date" class="form-control" id="cadDataLivro" name="data" value="<?=date('Y-m-d')?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="section-card">
                        <div class="section-header">
                            <div class="icon-box" style="background: #e6fffa; color: #38b2ac;"><i class="fas fa-users"></i></div>
                            <h5 class="section-title-text">I - EFETIVO DE SERVIÇO</h5>
                        </div>
                        <div class="form-group">
                            <em><i class="text-danger mb-2 d-block">* Insira o Efetivo de acordo com a ordem hierárquica do setor.</i></em>
                            <input type="text" class="form-control mb-2" id="buscarEfetivoServico" placeholder="Pesquise pela matrícula ou nome...">
                            <ul class="list-group" id="listaEfetivoServico"></ul>
                            <ul id="lista-efetivo-servico" class="list-custom-cad mt-3"></ul>
                        </div>
                    </div>

                    <div class="section-card">
                        <div class="section-header">
                            <div class="icon-box" style="background: #ebf8ff; color: #3182ce;"><i class="fas fa-box-open"></i></div>
                            <h5 class="section-title-text">II - MATERIAL A CARGO</h5>
                        </div>
                        
                        <ul id="lista-material" class="list-custom-cad">
                            <li class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check text-success mr-2"></i> CELULAR MOTOROLA COM CARREGADOR</span>
                                <a href="#" class="btn-del-material text-danger p-1"><i class="fas fa-trash-alt"></i></a>
                                <input type="hidden" name="material[]" value="CELULAR MOTOROLA COM CARREGADOR">
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check text-success mr-2"></i> TABLET SANSUMG</span>
                                <a href="#" class="btn-del-material text-danger p-1"><i class="fas fa-trash-alt"></i></a>
                                <input type="hidden" name="material[]" value="TABLET SANSUMG">
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check text-success mr-2"></i> RADIO COMUNICADOR MOTOROLA</span>
                                <a href="#" class="btn-del-material text-danger p-1"><i class="fas fa-trash-alt"></i></a>
                                <input type="hidden" name="material[]" value="RADIO COMUNICADOR MOTOROLA">
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check text-success mr-2"></i> 05 GIROFLEX</span>
                                <a href="#" class="btn-del-material text-danger p-1"><i class="fas fa-trash-alt"></i></a>
                                <input type="hidden" name="material[]" value="05 GIROFLEX">
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check text-success mr-2"></i> CABO DE TRANSMISSÃO DE CARGA VEICULAR</span>
                                <a href="#" class="btn-del-material text-danger p-1"><i class="fas fa-trash-alt"></i></a>
                                <input type="hidden" name="material[]" value="CABO DE TRANSMISSAO DE CARGA VEICULAR">
                            </li>
                        </ul>
                        
                        <a href="#" class="btn-add-app" id="btnCadMaterialCargo">
                            <i class="fas fa-plus mr-2"></i> Adicionar Outro Material
                        </a>
                    </div>

                    <div class="section-card">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="cadFrotaVeiculo">III - Frota de Veículos:</label>
                                <input type="text" class="form-control" id="cadFrotaVeiculo" name="frota" value="Conforme saída diária, realizada em “appscmg.com.br”.">
                            </div>
                            
                            <div class="form-group col-md-12 mt-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="mb-0">IV - Ocorrências (Informo a V.S.ª que):</label>
                                    <a href="#" class="btn-add-app mt-0" id="btnCadOcorrencia">
                                        <i class="fas fa-plus mr-1"></i> Registrar
                                    </a>
                                </div>
                                <ul id="lista-ocorrencia" class="list-custom-cad"></ul>
                            </div>
                        </div>
                    </div>

                    <div class="section-card mb-0">
                        <div class="section-header border-0 mb-0 pb-0">
                            <div class="icon-box" style="background: #faf5ff; color: #805ad5;"><i class="fas fa-exchange-alt"></i></div>
                            <h5 class="section-title-text">V - PASSAGEM DE SERVIÇO</h5>
                        </div>
                        <div class="form-group mt-3 mb-0">
                            <textarea class="form-control textarea-area" name="passagem_servico" id="cadPassagemServico" style="min-height: 120px; background: #f8fafc;">Fi-lo ao meu substituto legal ao SGT PM PROXIMO, a quem passo todas as ordens emanadas pelo diretor de transporte, bem como todas as alterações.</textarea>
                        </div>
                    </div>

            </div>
            
            <div class="modal-footer d-flex justify-content-end align-items-center bg-light" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-light shadow-sm font-weight-bold mr-2" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary shadow-sm font-weight-bold" id="btn-form-cad-livro">
                    <i class="fas fa-save mr-1"></i> Cadastrar Livro
                </button>
                </form> </div>
            
        </div>
    </div>
</div>