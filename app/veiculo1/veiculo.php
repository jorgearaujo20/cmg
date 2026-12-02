<style>
    .UI-Card-Advanced {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background: #ffffff;
        transition: transform 0.2s ease;
    }
    .UI-Search-Wrapper {
        position: relative;
        max-width: 320px;
        width: 100%;
    }
    .UI-Search-Wrapper .form-control {
        padding-right: 40px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .UI-Search-Wrapper .btn-search-trigger {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
    }
    .Table-Modern th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        color: #64748b;
        border-bottom: 2px solid #edf2f7;
    }
    .Table-Modern tbody tr {
        transition: background 0.15s ease;
    }
    .Table-Modern tbody tr:hover {
        background-color: #f8fafc;
    }
    .Action-Buttons-Gap {
        gap: 8px;
    }
</style>

<section class="section animate__animated animate__fadeIn" style="font-size: 13px;">
    <div id="mostra-body">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    
                    <div class="card UI-Card-Advanced">
                        
                        <div class="card-header bg-transparent border-bottom-0 pt-4 pb-2">
                            <div class="container-fluid p-0">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center Action-Buttons-Gap">
                                    
                                    <div class="UI-Search-Wrapper">
                                        <div class="search-element">
                                            <input class="form-control" 
                                                   type="search" 
                                                   placeholder="Pesquise placa ou modelo..." 
                                                   aria-label="Pesquisar Veículo" 
                                                   id="pesquisa-veiculo">
                                            <button class="btn-search-trigger" type="button" aria-label="Executar Busca">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap Action-Buttons-Gap justify-content-end">
                                        
                                        <a href="#" class="btn btn-warning d-inline-flex align-items-center font-weight-bold" id="btn-disponibilidade" style="border-radius: 8px;">
                                            <i class="fas fa-car mr-2"></i> Veículos Em Missão
                                        </a>

                                        <a href="app/veiculo/excel/veiculos.php" class="btn btn-info d-inline-flex align-items-center font-weight-bold" style="border-radius: 8px;">
                                            <i class="fas fa-file-excel mr-2"></i> GERAR EXCEL
                                        </a>

                                        <a href="#" class="btn btn-success d-inline-flex align-items-center font-weight-bold btn-cad-missao" 
                                           data-toggle="modal" 
                                           data-target="#adicionarVeiculoModal" 
                                           style="border-radius: 8px;">
                                            <i class="fas fa-plus mr-2"></i> ADICIONAR VEÍCULO
                                        </a>
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="card-body pt-3">
                            <div class="table-responsive">
                                <table class="table Table-Modern table-hover vertical-align-middle">
                                    <thead>
                                        <tr>
                                            <th scope="col" width="12%">Placa</th>
                                            <th scope="col" width="23%">Modelo</th>
                                            <th scope="col" width="15%" class="d-none d-md-table-cell">Categoria</th>
                                            <th scope="col" width="15%" class="d-none d-md-table-cell">Patrimônio</th>
                                            <th scope="col" width="15%" class="d-none d-md-table-cell">Abastecimento</th>
                                            <th scope="col" width="10%">Disponibilidade</th>
                                            <th scope="col" width="10%" class="text-center">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-veiculo">
                                        </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div> </div>
            </div>
        </div>
    </div>
</section>

<?php
// 1. Configurações de Estado / Contexto da View
$timestampVersao = time();
$pesquisaAtual   = htmlspecialchars($_GET['busca'] ?? '', ENT_QUOTES, 'UTF-8');

// 2. Definição de Componentes Modais (Evita acoplamento rígido e duplicidade)
$modaisObrigatorios = [
    'lista_veiculo_disponibilidade',
    'adicionar_veiculo',
    'editar_veiculo',
    'visual_veiculo',
    'inserir_sinistro_veiculo', // Corrigida a duplicidade do arquivo original
    'visualizar_os_oficina',
    'devolucao_ficha_locacao',
    'editar_locacao_entrada',
    'cadastrar_ficha_locacao',
    'inserir_veiculo_substituto_locacao'
];
/**
 * Inclusão Isolada de Componentes Modais
 * Princípio Clean: Iteração limpa sobre arquivos de infraestrutura de visualização.
 */
foreach ($modaisObrigatorios as $modalFile) {
    $filePath = __DIR__ . "/modals/{$modalFile}.php";
    if (file_exists($filePath)) {
        include_once $filePath;
    }
}
?>

<script src="app/veiculo/veiculo.js?v=<?= $timestampVersao ?>"></script>