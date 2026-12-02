<section class="section animate__animated animate__backInDown">
    <div class="section-body">
        <div class="row">
            <div class="col-12 d-none" id="lista-data-repetidas">
                <a href="#" data-toggle="modal" data-target="#visualConflitoPlanoFeriasModal">
                    <div class="alert alert-warning text-center" role="alert">
                        Conflito na Data de Férias
                    </div>
                </a>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="d-flex justify-content-end m-2">
                        <button class="btn btn-success" id="btn-cad-plano-ferias">Cadastrar</button>&nbsp;&nbsp;
                        <button class="btn btn-info" id="btn-excel-plano-ferias">Gerar Excel</button>&nbsp;&nbsp;
                        <button class="btn btn-warning" id="btn-print-plano-ferias">Imprimir</button>
                    </div>
                    <div class="card-body">
                        <!-- Pesquisa dinâmica de férias por efetivo -->
                        <div class="pesquisa-ferias-wrapper mb-4">
                            <label for="input-pesquisa-ferias" class="pesquisa-ferias-label">
                                <i class="fa fa-search mr-1"></i> Consultar férias do efetivo
                            </label>
                            <div class="pesquisa-ferias-box">
                                <i class="fa fa-user-clock pesquisa-ferias-icone"></i>
                                <input type="text" id="input-pesquisa-ferias" class="form-control pesquisa-ferias-input"
                                       placeholder="Digite a matrícula ou o nome do efetivo..." autocomplete="off">
                                <span class="pesquisa-ferias-spinner d-none" id="spinner-pesquisa-ferias">
                                    <i class="fa fa-circle-notch fa-spin"></i>
                                </span>
                                <button type="button" class="pesquisa-ferias-limpar d-none" id="btn-limpar-pesquisa-ferias" title="Limpar pesquisa">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                            <small class="text-muted d-block mt-1">Mínimo de 2 caracteres. Os resultados aparecem enquanto você digita.</small>

                            <div id="resultado-pesquisa-ferias" class="mt-3 d-none"></div>
                        </div>

                        <div class="list-group" id="lista-plano-ferias">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .pesquisa-ferias-label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6c757d;margin-bottom:6px}
    .pesquisa-ferias-box{position:relative}
    .pesquisa-ferias-input{height:48px !important;padding-left:46px !important;padding-right:80px !important;border-radius:24px !important;border:1px solid #e3e6f0 !important;background:#f8f9fc !important;font-size:15px;transition:all .2s ease}
    .pesquisa-ferias-input:focus{background:#fff !important;border-color:#6777ef !important;box-shadow:0 0 0 .2rem rgba(103,119,239,.15) !important}
    .pesquisa-ferias-icone{position:absolute;left:18px;top:50%;transform:translateY(-50%);color:#6777ef;font-size:16px;pointer-events:none}
    .pesquisa-ferias-spinner{position:absolute;right:50px;top:50%;transform:translateY(-50%);color:#6777ef}
    .pesquisa-ferias-limpar{position:absolute;right:10px;top:50%;transform:translateY(-50%);width:30px;height:30px;border:0;border-radius:50%;background:#e9ecef;color:#6c757d;cursor:pointer;transition:all .2s}
    .pesquisa-ferias-limpar:hover{background:#dc3545;color:#fff}
    .ferias-efetivo-card{border:1px solid #eef0f5;border-radius:12px;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.04);margin-bottom:14px;overflow:hidden;animation:feriasFadeIn .25s ease}
    .ferias-efetivo-header{display:flex;align-items:center;padding:14px 16px;border-bottom:1px solid #f1f3f8;background:linear-gradient(90deg,#f8f9ff,#fff)}
    .ferias-efetivo-avatar{width:42px;height:42px;border-radius:50%;background:#6777ef;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;flex-shrink:0;margin-right:12px}
    .ferias-efetivo-nome{font-weight:700;color:#34395e;margin:0;line-height:1.2}
    .ferias-efetivo-sub{font-size:12px;color:#8a8fa8}
    .ferias-plano-item{padding:12px 16px;border-bottom:1px dashed #eef0f5;cursor:pointer;transition:background .15s}
    .ferias-plano-item:last-child{border-bottom:0}
    .ferias-plano-item:hover{background:#f8f9fc}
    .ferias-periodo-chip{display:inline-block;font-size:12px;padding:4px 10px;border-radius:14px;margin:4px 6px 0 0;background:#f1f3f8;color:#495057;border:1px solid #e3e6f0}
    .ferias-periodo-chip.aprovado{background:#e6f7ec;color:#1e7e34;border-color:#b7e4c7;font-weight:600}
    .mark-pesquisa{background:#fff3cd;padding:0 2px;border-radius:3px}
    @keyframes feriasFadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
</style>

<?php
include_once 'modals/visualizar.php';
include_once 'modals/visualizar_conflito_ferias.php';
include_once 'modals/cadastrar.php';
?>
<script src="app/dirtrans/ferias/ferias.js?v=<?=time()?>"></script>