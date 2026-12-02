<style>
    /* Estilos do Modal App */
    .modal-content-app {
        border: none;
        box-shadow: 0 -10px 40px rgba(0,0,0,0.15);
    }
    
    /* Configuração específica para Mobile (Bottom Sheet) */
    @media (max-width: 768px) {
        .modal-dialog-mobile {
            display: flex;
            align-items: flex-end; /* Alinha o modal no fundo da tela */
            min-height: 100%;
            margin: 0;
        }
        .modal-content-app {
            border-radius: 24px 24px 0 0 !important; /* Arredonda apenas o topo */
            width: 100%;
            max-height: 90vh; /* Ocupa até 90% da tela se tiver muito conteúdo */
        }
    }

    /* O "puxador" visual da gaveta (tracinho no topo) */
    .modal-drag-handle {
        width: 40px;
        height: 5px;
        background-color: #cbd5e1;
        border-radius: 10px;
        margin: 12px auto 0 auto;
    }

    .modal-header-app {
        border-bottom: 1px solid #f1f5f9;
        padding: 12px 24px 20px 24px;
    }
    
    .modal-title-app {
        font-weight: 700;
        color: #0f172a;
        font-size: 1.25rem; /* Um pouco maior para leitura no celular */
    }

    /* Ajustes na Tabela para toque do dedo (Touch Targets) */
    .table-app th {
        border-top: none !important;
        color: #64748b;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table-app td {
        vertical-align: middle;
        color: #334155;
        font-size: 15px; /* Fonte maior para melhor leitura no celular */
        font-weight: 500;
        border-bottom: 1px solid #f8fafc;
        padding: 18px 8px; /* Mais espaço vertical (área de toque do dedo) */
    }
    
    /* Badges Modernas para Status */
    .badge-app-success {
        background-color: #d1fae5;
        color: #059669;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 12px;
    }
    .badge-app-pending {
        background-color: #f1f5f9;
        color: #64748b;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 12px;
    }

    /* Botão de Fechar */
    .btn-app-close {
        background-color: #fee2e2;
        color: #ef4444;
        border: none;
        border-radius: 12px; /* Botão mais arredondado */
        padding: 14px 20px; /* Botão mais alto para facilitar o clique */
        font-weight: 600;
        width: 100%; /* Botão ocupando a largura total (padrão mobile) */
        transition: background-color 0.2s;
    }
    .btn-app-close:hover {
        background-color: #fecaca;
    }
    .close-icon-top {
        font-size: 28px; /* Aumenta o "X" no topo para o dedo acertar fácil */
        font-weight: 300;
        color: #94a3b8;
    }
</style>

<div class="modal fade" id="visualPlanoFeriasMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualPlanoFeriasMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-mobile modal-dialog-scrollable" role="document">
        <div class="modal-content modal-content-app">
            
            <div class="modal-drag-handle"></div>
            
            <div class="modal-header modal-header-app border-0">
                <h5 class="modal-title modal-title-app" id="visualPlanoFeriasMissaoTitle">Detalhes das Férias</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="close-icon-top">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-0">
                <div class="px-3 py-2">
                    <table class="table table-app mb-0 w-100">
                        <thead>
                            <tr>
                                <th class="text-center">Opção</th>
                                <th class="text-center">Data</th>
                                <th class="text-center">Situação</th>
                            </tr>
                        </thead>
                        <tbody id="modal-periodos-body"></tbody>
                    </table>
                </div>
            </div>
            
            <div class="modal-footer border-top-0 p-4">
                <button type="button" class="btn btn-app-close" data-dismiss="modal">Fechar</button>
            </div>
            
        </div>
    </div>
</div>
<script>
    //####################################################################################
$('body').on('click','.btn-detalhes-plano-ferias',function(){
    let id_plano_ferias = $(this).data('id')
    loading()

    axios.get(url+`?detalhes-plano-ferias&id=${id_plano_ferias}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#visualPlanoFeriasMissaoModal').modal('show')
            carregarDadosModal(resp.data)
         })
})

//#####################################################################################
// ============== FUNÇÕES DE RENDERIZAÇÃO ==============
    
    function renderizarPeriodosModal(dados) {
        // Extrair períodos da string periodo (com colchetes)
        const periodos = extrairPeriodos(dados.periodo);
        // Extrair períodos aprovados (separados por vírgula, sem colchetes)
        const periodosAprovados = extrairPeriodosAprovados(dados.periodo_aprovado);

        const $tbody = $('#modal-periodos-body');        
        $tbody.empty();
        
        if (periodos.length === 0) {
            $tbody.html(`
                <tr>
                    <td colspan="3" class="text-center text-danger">
                        Nenhum período definido
                    </td>
                </tr>
            `);
            return;
        }
        
            periodos.forEach(periodo => {
                // A lógica original foi mantida
                const estaAprovado = periodosAprovados.includes(periodo.data);
                
                const statusTexto = estaAprovado ? 'Aprovado' : 'Pendente';
                
                // AQUI MUDOU: Trocando classes do Bootstrap por classes App
                const statusClasse = estaAprovado ? 'badge-app-success' : 'badge-app-pending';
                const checked = estaAprovado ? 'checked' : '';
                const disabled = estaAprovado ? 'disabled' : 'disabled';

                // AQUI MUDOU: O HTML da linha foi ajustado visualmente
                const $tr = $(`
                    <tr>
                        <td class="text-center" style="color: #0f172a;"><strong>${periodo.id}ª</strong></td>
                        <td class="text-center">${periodo.formatada}</td>
                        <td class="text-center">
                            <span class="${statusClasse} status-badge-modal">${statusTexto}</span>
                        </td>                    
                    </tr>
                `);
                
                $tbody.append($tr);
            });
        
        atualizarContadorModal();
    }

    //=======================================================================
    function carregarDadosModal(dados) {
        // Salvar dados no estado
        estado.dadosAtuais = dados;
        const anoSeguinte = parseInt(dados.ano) + 1;
        // Dados principais
        $('#modal-periodo-display').text(`${dados.ano}/${anoSeguinte}` || 'N/A');
        $('#modal-dias-display').text(`${dados.dias || '0'} dias`);
        $('#modal-efetivado-display').text(formatarData(dados.efetivado) || 'N/A');
        
        // Setor
        const setorNome = SETORES[dados.setor] || `Setor ${dados.setor}`;
        $('#modal-setor-display').html(`
            <span class="badge bg-warning text-dark">${setorNome}</span>
        `);
        
        // Renderizar períodos
        renderizarPeriodosModal(dados);
    }
</script>