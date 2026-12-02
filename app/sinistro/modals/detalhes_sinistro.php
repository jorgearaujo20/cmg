<style>
    .info-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        border-left: 4px solid #0d6efd;
    }

    .info-box span {
        font-size: 0.85rem;
        color: #6c757d;
    }

    .info-box strong {
        font-size: 1rem;
    }

    .doc-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        text-decoration: none;
        color: #000;
        transition: all .2s ease;
    }

    .doc-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, .15);
    }

    .doc-card i {
        font-size: 2rem;
    }

    /* Estilo Premium para o botão de PDF */
    .btn-print-pdf {
        background: linear-gradient(135deg, #4135e5 0%, #2840c6 100%);
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(65, 53, 229, 0.3);
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        width: 100%;
        height: 100%;
        text-decoration: none;
    }

    .btn-print-pdf:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(65, 53, 229, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-print-pdf i {
        font-size: 0.5rem;
    }
</style>
<div class="modal fade" id="visualizarDetalhesSinistroModal" tabindex="-1" role="dialog" aria-labelledby="visualizarDetalhesSinistroTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarDetalhesSinistroTitle">Detalhes Sinistro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <!-- CARD PRINCIPAL -->
                <!-- <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4"> -->

                <!-- HEADER -->
                <div class="row mb-4 align-items-center">
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-1" id="marca-modelo"></h3>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <h3 class="fw-bold mb-1" id="placa"></h3>
                    </div>
                </div>

                <!-- CONTEÚDO -->
                <div class="row">

                    <!-- FOTO DO VEÍCULO -->
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm">
                            <img id="foto-sinistro" class="img-fluid rounded-3" alt="Foto do veículo">
                            <div class="card-body text-center">
                                <small class="text-muted">Foto do veículo</small>
                            </div>
                        </div>
                    </div>

                    <!-- INFORMAÇÕES -->
                    <div class="col-md-8">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="info-box">
                                    <span>Motorista:</span>
                                    <strong><span id="motorista"></span></strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <span>Deslocamento:</span>
                                    <strong><span id="deslocamento"></span></strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <span>Acidente de Trânsito:</span>
                                    <strong class="text-success"><span id="acidente"></span></strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <span>Encaminhado:</span>
                                    <strong class="text-success"><span id="situacao"></span></strong>
                                </div>
                            </div>

                            <div class="col-md-7 mb-3 mb-md-0">
                                <div class="info-box" style="height: 100%; justify-content: center;">
                                    <span>Data do Registro:</span>
                                    <strong><span id="data-registro"></span></strong>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <button type="button" id="btn-imprimir-sinistro" class="btn-print-pdf">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Dados Veículo
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- DOCUMENTOS -->
                <hr class="my-4">

                <h5 class="fw-bold mb-3">📂 Documentos Do Motorista</h5>

                <div class="row g-3">

                    <!-- PDF -->
                    <div class="col-md-4">
                        <a id="cnh" target="_blank" class="doc-card">
                            <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                            <span>CNH</span>
                        </a>
                    </div>

                    <div class="col-md-4">
                        <a id="ocorrencia" target="_blank" class="doc-card">
                            <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                            <span>Ocorrência</span>
                        </a>
                    </div>

                    <!-- IMAGEM -->
                    <div class="col-md-4">
                        <a id="ficha" target="_blank" class="doc-card">
                            <i class="bi bi-image-fill text-primary"></i>
                            <span>Ficha do Veículo</span>
                        </a>
                    </div>

                </div>

                <!-- </div>

            </div> -->
            </div>
            <div class="modal-footer bg-whitesmoke br d-flex justify-content-between">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>