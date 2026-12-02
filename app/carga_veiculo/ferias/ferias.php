<style>
    /* Card principal com sombra suave */
    .app-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background-color: #ffffff;
    }
    
    /* Botão estilo App */
    .btn-app-success {
        background-color: #10b981;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        color: #ffffff;
        box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
        transition: all 0.3s ease;
    }
    .btn-app-success:hover {
        background-color: #059669;
        transform: translateY(-2px);
    }

    /* Cards individuais da lista de férias */
    .list-group-item-app {
        border: 1px solid #e2e8f0;
        border-left: 5px solid #4f46e5; /* Cor de destaque para o motorista */
        border-radius: 10px !important;
        margin-bottom: 12px;
        padding: 16px;
        transition: background-color 0.2s ease;
    }
    .list-group-item-app:hover {
        background-color: #f8fafc;
        cursor: pointer;
    }
    
    /* Tipografia da lista */
    .driver-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .driver-info {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }
    .badge-status {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 6px;
    }
</style>

<section class="section animate__animated animate__fadeInUp">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                
                <div class="card app-card">
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                        <h6 class="m-0 font-weight-bold text-primary" style="color: #4f46e5;">Gestão de Férias</h6>
                        <button class="btn btn-app-success" id="btn-cad-plano-ferias">
                            <i class="fas fa-plus mr-1"></i> Cadastrar
                        </button>
                    </div>
                    
                    <div class="card-body p-3">
                        <div class="list-group" id="lista-plano-ferias">
                            
                            </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>

<?php
    include_once 'modals/cadastrar.php';
    include_once 'modals/visualizar.php';
?>
<script src="app/carga_veiculo/ferias/ferias.js?v=<?=time()?>"></script>