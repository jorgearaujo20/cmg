<style>
    .Canvas-Card-Premium {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.03), 0 1px 2px rgba(0, 0, 0, 0.02) !important;
        background: #ffffff;
        overflow: hidden;
    }
    
    /* Input de Busca Integrado e Elegante */
    .Wrapper-Search-Premium {
        position: relative;
        max-width: 340px;
        width: 100%;
    }
    .Wrapper-Search-Premium .form-control {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding-left: 14px;
        padding-right: 42px;
        height: 38px;
        font-size: 13px;
        color: #0f172a;
        transition: all 0.2s ease-in-out;
    }
    .Wrapper-Search-Premium .form-control:focus {
        background-color: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    .Wrapper-Search-Premium .btn-trigger-search {
        position: absolute;
        right: 4px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 6px 10px;
        transition: color 0.15s ease;
    }
    .Wrapper-Search-Premium .btn-trigger-search:hover {
        color: #475569;
    }

    /* Tabela sem Bordas Pesadas - Foco nos Dados Complexos */
    .Table-Premium-Clean {
        margin-bottom: 0;
    }
    .Table-Premium-Clean thead th {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.8px;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 14px 20px !important;
    }
    .Table-Premium-Clean tbody tr {
        transition: background-color 0.15s ease;
    }
    .Table-Premium-Clean tbody tr:hover {
        background-color: #f8fafc;
    }
    .Table-Premium-Clean tbody td {
        border-top: 1px solid #f1f5f9 !important;
        padding: 16px 20px !important;
        vertical-align: middle !important;
        color: #334155;
        font-size: 13px;
    }
    
    /* Semântica Textual do Domínio de Logística */
    .Text-Vehicle-Primary {
        font-weight: 600;
        color: #0f172a;
    }
    .Text-Driver-Info {
        color: #475569;
        font-weight: 500;
    }
</style>

<section class="section animate__animated animate__fadeIn">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                
                <div class="card Canvas-Card-Premium">
                    
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4">
                        <div class="container-fluid p-0">
                            <div class="d-flex align-items-center justify-content-between">
                                
                                <div class="Wrapper-Search-Premium">
                                    <div class="search-element">
                                        <input class="form-control" 
                                               type="search" 
                                               placeholder="Pesquise por placa do veículo..." 
                                               aria-label="Pesquisar Sinistro" 
                                               id="pesquisa-sinistro-veiculo">
                                        <button class="btn-trigger-search" type="button" aria-label="Executar Filtro">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div></div>
                                
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table Table-Premium-Clean table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" width="20%">Veículo</th>
                                        <th scope="col" width="25%" class="d-none d-md-table-cell text-center">Motorista</th>
                                        <th scope="col" width="20%" class="d-none d-md-table-cell text-center">Acidente Trânsito</th>
                                        <th scope="col" width="15%" class="d-none d-md-table-cell text-center">Data Saída</th>
                                        <th scope="col" width="10%" class="d-none d-md-table-cell text-center">Deslocamento</th>
                                        <th scope="col" width="10%" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-sinistro">
                                    </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div> </div>
        </div>
    </div>
</section>

<?php
  include_once 'modals/detalhes_sinistro.php';
?>

<script src="app/sinistro/sinistro.js?v=<?=time()?>"></script>