<div class="modal fade" id="editDescricaoProblemaVeiculoModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="editDescricaoProblemaVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDescricaoProblemaVeiculoTitle">Documentos Sinistro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:11px;">
                <form id="form-edit-anexos-sinistro" enctype="multipart/form-data">

                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <label>Anexar CNH:</label>
                            <input type="file" class="form-control" name="cnh" id="-cnh-sinistro" accept=".pdf,.jpg,.png">
                            <!-- <input type="hidden" id="edit-cnh-sinistro" name="cnh-sinistro-old"><br> 
                            <label>Anexar OCORRÊNCIA:</label>
                            <input type="file" class="form-control" name="ocorrencia" accept=".pdf,.jpg,.png">
                             <input type="hidden" id="edit-ocorrencia-sinistro" name="ocorrencia-sinistro-old"><br> 
                            <label>Anexar FOTO FICHA SINISTRO:</label>
                            <input type="file" class="form-control" name="ficha" accept=".pdf,.jpg,.png">
                             <input type="hidden" id="edit-ficha-sinistro" name="ficha-sinistro-old"><br> -->
                        </div>
                        <!-- <div class="col-xs-12 col-sm-12 col-md-12"><br>
                            <div class="list-group">
                                <a href="FichaSinistroCS.pdf" class="list-group-item list-group-item-action link-sinistro-pdf" target="_blank">
                                    Ficha Sinistro CS.pdf
                                </a>
                                <a href="FichaSinistroLM.pdf" class="list-group-item list-group-item-action link-sinistro-pdf" target="_blank">
                                    Ficha Sinistro LM.pdf
                                </a>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12"><br>
                            <div class="form-group">
                                <label>Alguma Observação a ser relatada?</label>
                                <textarea class="form-control" name="descricao" placeholder="Descreva a observação aqui"></textarea>
                                <input type="hidden" name="id" id="id_edit_sinistro">
                            </div>
                        </div> -->
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Enviar</button>
                </form>
            </div>
        </div>
    </div>
</div>