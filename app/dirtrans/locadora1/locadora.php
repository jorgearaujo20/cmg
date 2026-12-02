<style>
/* CSS Premium - Logística & Frota */
:root {
    --fleet-primary: #0f172a; /* Slate escuro para o cabeçalho */
    --fleet-secondary: #3b82f6; /* Azul moderno para ações padrão */
    --fleet-accent: #10b981; /* Esmeralda para ações positivas (Nova Locadora) */
    --fleet-bg: #f8fafc; /* Fundo geral da seção */
    --fleet-text-main: #334155; 
    --fleet-text-muted: #64748b;
}

.fleet-dashboard-wrapper {
    background-color: var(--fleet-bg);
    font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", Roboto, sans-serif;
}

.card-premium {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid rgba(226, 232, 240, 0.8);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
    overflow: hidden; /* Mantém os cantos arredondados na tabela e header */
}

.card-header-premium {
    background: linear-gradient(135deg, var(--fleet-primary) 0%, #1e293b 100%);
    padding: 1.25rem 1.5rem;
    border-bottom: none;
}

/* Estilização do Input de Pesquisa para Fundo Escuro */
.input-group-search-premium {
    background: rgba(255, 255, 255, 0.08);
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.15);
    transition: all 0.3s ease;
}

.input-group-search-premium:focus-within {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.3);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
}

.search-input-premium {
    background: transparent !important;
    border: none !important;
    color: #ffffff !important;
    box-shadow: none !important;
    font-size: 0.9rem;
}

.search-input-premium::placeholder {
    color: rgba(255, 255, 255, 0.5) !important;
}

.search-btn-premium {
    color: rgba(255, 255, 255, 0.7);
    background: transparent;
    border: none;
    padding-right: 1.25rem;
}

.search-btn-premium:hover {
    color: #ffffff;
}

/* Botões de Ação */
.btn-fleet-action {
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.02em;
    padding: 0.6rem 1.25rem;
    border: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-fleet-primary {
    background-color: var(--fleet-secondary);
    color: #ffffff;
    box-shadow: 0 2px 4px rgba(59, 130, 246, 0.25);
}

.btn-fleet-primary:hover {
    background-color: #2563eb;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(59, 130, 246, 0.3);
}

.btn-fleet-success {
    background-color: var(--fleet-accent);
    color: #ffffff;
    box-shadow: 0 2px 4px rgba(16, 185, 129, 0.25);
}

.btn-fleet-success:hover {
    background-color: #059669;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(16, 185, 129, 0.3);
}

/* Tabela de Dados */
.table-premium {
    margin-bottom: 0;
    color: var(--fleet-text-main);
}

.table-premium thead th {
    background-color: #f8fafc;
    color: var(--fleet-text-muted);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 600;
    border-top: none;
    border-bottom: 1px solid #e2e8f0;
    padding: 1rem 1.5rem;
}

.table-premium tbody td {
    padding: 1rem 1.5rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.9rem;
    font-weight: 500;
}

.table-premium tbody tr {
    transition: background-color 0.2s ease;
}

.table-premium tbody tr:hover {
    background-color: #f1f5f9;
}
</style>

<section class="section animate__animated animate__fadeIn fleet-dashboard-wrapper py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-premium border-0">
                    
                    <!-- Header Escuro com Ações -->
                    <div class="card-header card-header-premium d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        
                        <!-- Pesquisa -->
                        <div class="w-100 mb-3 mb-md-0" style="max-width: 400px;">
                            <div class="input-group input-group-search-premium">
                                <input class="form-control search-input-premium" type="search" placeholder="Buscar locadora, veículo ou contrato..." aria-label="Search" id="pesquisa">
                                <div class="input-group-append">
                                    <button class="btn search-btn-premium" type="button">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Botões -->
                        <div class="d-flex flex-column flex-sm-row gap-2 w-100 justify-content-md-end" style="max-width: fit-content; gap: 10px;">
                            <button class="btn btn-fleet-action btn-fleet-primary mb-2 mb-sm-0 mr-sm-2 w-100" type="button" id="views-general">
                                <i class="fas fa-chart-line mr-2"></i> Visão Geral
                            </button>
                            <button class="btn btn-fleet-action btn-fleet-success w-100" type="button" id="cadastro">
                                <i class="fas fa-truck mr-2"></i> Nova Locadora
                            </button>
                        </div>
                        
                    </div>

                    <!-- Tabela -->
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-premium w-100 mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 45%;">Nome da Locadora</th>
                                        <th scope="col" style="width: 35%;">N° Contrato</th>
                                        <th scope="col" class="text-center" style="width: 20%;">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="lista">
                                    <!-- O conteúdo injetado pelo Axios/jQuery aparecerá aqui -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once 'modals/cadastrar.php';
include_once 'modals/editar.php';
include_once 'modals/visualizar.php';
include_once 'modals/details_veiculos.php';
include_once 'modals/views_general.php';
?>

<script src="app/dirtrans/locadora/locadora.js?v=<?= time() ?>"></script>