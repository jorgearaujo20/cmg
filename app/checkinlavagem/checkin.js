/**
 * Core de Controle: Check-in Lavagem Responsivo
 * Engine de Renderização Dupla (PC e Mobile)
 */
const url_checkin = 'app/checkinlavagem/controller.php';

function messageCheckin(icon, title) {
    Swal.fire({ icon: icon, title: title, showConfirmButton: false, timer: 1500, position: 'top-end', toast: true });
}

function loadingCheckin() {
    const loader = `<tr><td colspan="4" class="text-center py-4"><div class="loading"></div></td></tr>`;
    const loaderMobile = `<div class="text-center py-4"><div class="loading"></div></div>`;
    $('#lista-checkin-pc').html(loader);
    $('#lista-checkin-mobile').html(loaderMobile);
}

// Atualiza a assinatura do método listaCheckin original para aceitar opcionalmente as datas de controle temporal
async function listaCheckin(pesquisa = '', criterio = 'geral', data_inicio = '', data_fim = '') {
    loadingCheckin();
    try {
        const r = await axios.get(url_checkin, { 
            params: { 'lista': true, 'pesquisa': pesquisa, 'criterio': criterio, 'data_inicio': data_inicio, 'data_fim': data_fim } 
        });
        console.log(r.data);
        r.data.btn_cadastro ? $('#btn-novo-checkin').addClass('d-none') : $('#btn-novo-checkin').removeClass('d-none');
        $('#lista-checkin-pc').html(r.data.lista_pc);
        $('#lista-checkin-mobile').html(r.data.lista_mobile);
    } catch (err) {
        console.error(err);
    }
}

$(document).ready(function() { listaCheckin(); });

/**
 * INTERFACE FILTRO E IMPRESSÃO (UX): Suporte a Intervalo de Datas e Impressão via DOMPDF
 */
$('#pesquisa-checkin').on('click', async function() {
    $(this).blur();
    let valorTemporarioSelect = "";

    // Passo 1: Dropdown Estilizado
    const { value: filtro } = await Swal.fire({
        title: 'Filtrar Check-ins',
        text: 'Selecione um critério relacional abaixo:',
        icon: 'question',
        input: 'select',
        inputOptions: {
            '': 'Escolha um critério...',
            'placa': 'Placa do Veículo',
            'modelo': 'Modelo do Veículo',
            'categoria': 'Categoria do Veículo',
            'datas': 'Período (Entre Datas)' // <-- Nova opção adicionada
        },
        showCancelButton: true,
        showConfirmButton: true,
        confirmButtonText: 'Avançar',
        cancelButtonColor: '#94a3b8',
        cancelButtonText: 'Cancelar',
        customClass: {
            popup: 'swal2-popup-modern',
            title: 'swal2-title-modern',
            input: 'swal2-select-modern',
            cancelButton: 'swal2-cancel-modern',
            confirmButton: 'd-none'
        },
        didOpen: () => {
            const selectElement = Swal.getInput();
            $(selectElement).off('change').on('change', function() {
                valorTemporarioSelect = $(this).val();
                if (valorTemporarioSelect) {
                    setTimeout(() => { Swal.clickConfirm(); }, 50);
                }
            });
        },
        preConfirm: () => { return valorTemporarioSelect; }
    });

    if (!filtro) return;

    // Fluxo condicional para o Passo 2 com base na seleção
    if (filtro === 'datas') {
        // Passo 2A: Captura de Intervalo de Datas de forma Mobile-First
        const { value: rangeDatas } = await Swal.fire({
            title: 'Filtrar por Período',
            html: `
                <div style="display:flex; flex-direction:column; gap:8px; text-align:left; width:100%; max-width:280px; margin:0 auto;">
                    <label style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Data Inicial:</label>
                    <input id="swal-data-inicio" class="swal2-input-modern" type="date" style="margin-bottom:12px; width:100%; height:44px;">
                    <label style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Data Final:</label>
                    <input id="swal-data-fim" class="swal2-input-modern" type="date" style="width:100%; height:44px;">
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#3498db',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Aplicar Filtro',
            cancelButtonText: 'Voltar',
            focusConfirm: false,
            customClass: { popup: 'swal2-popup-modern', title: 'swal2-title-modern', confirmButton: 'swal2-confirm-modern', cancelButton: 'swal2-cancel-modern' },
            preConfirm: () => {
                const inicio = document.getElementById('swal-data-inicio').value;
                const fim = document.getElementById('swal-data-fim').value;
                if (!inicio || !fim) {
                    Swal.showValidationMessage('Insira o intervalo completo!');
                }
                return { inicio, fim };
            }
        });

        if (rangeDatas) {
            $('#pesquisa-checkin').val(`Período: ${rangeDatas.inicio} até ${rangeDatas.fim}`);
            // Salva os parâmetros globais no escopo temporário da janela para a engine de impressão ler
            window.currentPesquisa = "";
            window.currentCriterio = "datas";
            window.currentDataInicio = rangeDatas.inicio;
            window.currentDataFim = rangeDatas.fim;

            // Alimenta a listagem passando os delimitadores cronológicos
            listaCheckin("", "datas", rangeDatas.inicio, rangeDatas.fim);
            exibirBotaoImpressaoHeader(true);
        }

    } else {
        // Passo 2B: Entrada de Texto para Critérios Convencionais
        const placeholders = {
            'placa': 'Ex: ABC1234...',
            'modelo': 'Ex: Corolla, Hilux...',
            'categoria': 'Ex: Frota Própria...'
        };

        const { value: termo } = await Swal.fire({
            title: 'Termo de Pesquisa',
            text: `Digite o padrão para filtrar por ${filtro === 'placa' ? 'Placa' : filtro === 'modelo' ? 'Modelo' : 'Categoria'}:`,
            input: 'text',
            inputPlaceholder: placeholders[filtro] || 'Digite a palavra-chave...',
            showCancelButton: true,
            confirmButtonColor: '#3498db',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: '<i class="fas fa-search"></i> Pesquisar',
            cancelButtonText: 'Voltar',
            customClass: { popup: 'swal2-popup-modern', title: 'swal2-title-modern', input: 'swal2-input-modern', confirmButton: 'swal2-confirm-modern', cancelButton: 'swal2-cancel-modern' },
            inputValidator: (v) => { if (!v || !v.trim()) return 'Você precisa digitar algo para realizar a busca!'; }
        });

        if (termo && termo.trim() !== '') {
            const termoSanitizado = termo.trim();
            $('#pesquisa-checkin').val(termoSanitizado);
            
            // Registra as variáveis de estado de busca
            window.currentPesquisa = termoSanitizado;
            window.currentCriterio = filtro;
            window.currentDataInicio = "";
            window.currentDataFim = "";

            listaCheckin(termoSanitizado, filtro);
            exibirBotaoImpressaoHeader(true);
        }
    }
});
/**
 * Injeta ou remove reativamente o botão de impressão ao lado da caixa de busca
 */
function exibirBotaoImpressaoHeader(exibir) {
    $('#btn-imprimir-filtro').remove(); // Evita duplicações
    if (!exibir) return;

    const btnHtml = `
        <button id="btn-imprimir-filtro" class="btn btn-info ml-md-2" type="button" style="height:48px; border-radius:50px; font-weight:700; font-size:13px; text-transform:uppercase; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(0, 180, 216, 0.15);">
            <i class="fas fa-print"></i> Imprimir
        </button>
    `;    
    // Insere o botão de impressão logo após a caixa de pesquisa do HTML central
    $('.caixa-pesquisa-moderna').after(btnHtml);
}
/**
 * Gatilho de Impressão: Constrói os parâmetros de estado da URL e despacha para a janela do DOMPDF
 */
$(document).on('click', '#btn-imprimir-filtro', function() {
    const p = window.currentPesquisa || '';
    const c = window.currentCriterio || 'geral';
    const ini = window.currentDataInicio || '';
    const fim = window.currentDataFim || '';

    const urlImpressao = `app/checkinlavagem/impressao/imprimir.php?pesquisa=${encodeURIComponent(p)}&criterio=${encodeURIComponent(c)}&data_inicio=${encodeURIComponent(ini)}&data_fim=${encodeURIComponent(fim)}`;
    
    // Abre em uma nova aba do navegador preservando a sessão original segura
    window.open(urlImpressao, '_blank','popup');
});
/**
 * CASO DE USO: Assistente de Criação com Busca Dinâmica (Live Search Engine)
 */
$(document).on('click', '#btn-novo-checkin', async function() {
    let idVeiculoSelecionado = null;
    let identificacaoVeiculo = "";

    // ETAPA 1: Localizador de Ativo em Tempo Real via SweetAlert2
    const { value: veiculoConfirmado } = await Swal.fire({
        title: 'Localizar Veículo',
        text: 'Digite qualquer trecho da placa ou modelo:',
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Avançar',
        showConfirmButton: false, // Oculta o avançar: a seleção do botão do carro já avança o fluxo
        html: `      
            <input id="swal-busca-veiculo" class="swal2-input" placeholder="Digite trecho da placa ou modelo..." autocomplete="off" style="margin-bottom: 15px; max-width: 100%;">      
            <div id="swal-resultado-veiculos" style="max-height: 200px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; text-align: left;">
                <p class="text-center text-muted" style="font-size: 13px; margin: 10px 0;">Digite pelo menos 2 caracteres para iniciar a busca...</p>
            </div>            
        `,
        customClass: { popup: 'swal2-popup-modern', title: 'swal2-title-modern' },
        didOpen: () => {
            const inputBusca = document.getElementById('swal-busca-veiculo');
            const containerResultado = document.getElementById('swal-resultado-veiculos');
            let timerDebounce;
            // Foca automaticamente no input ao abrir
            inputBusca.focus();
            // Monitora a digitação com atraso defensivo (Debounce de 300ms) para não sobrecarregar a Umbler
            $(inputBusca).on('input', function() {
                clearTimeout(timerDebounce);
                const termo = $(this).val().trim();

                if (termo.length < 2) {
                    containerResultado.innerHTML = '<p class="text-center text-muted" style="font-size: 13px; margin: 10px 0;">Digite pelo menos 2 caracteres...</p>';
                    return;
                }

                timerDebounce = setTimeout(async () => {
                    containerResultado.innerHTML = '<div class="text-center py-2"><div class="loading" style="width:20px; height:20px;"></div></div>';
                    
                    try {
                        const resposta = await axios.get(url_checkin, { params: { 'buscar_veiculos_live': true, 'termo': termo } });
                        
                        if (resposta.data.sucesso && resposta.data.resultados.length > 0) {
                            containerResultado.innerHTML = '';
                            resposta.data.resultados.forEach(carro => {
                                const botaoCarro = document.createElement('button');
                                botaoCarro.type = 'button';
                                botaoCarro.className = 'btn btn-light text-left d-flex justify-content-between align-items-center p-3 style-botao-lista-busca';
                                botaoCarro.style.cssText = "width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; transition: all 0.2s; background: #f8fafc; text-align: left;";
                                botaoCarro.innerHTML = `
                                    <div>
                                        <strong style="color:#0f172a; text-transform: uppercase;">${carro.placa}</strong>
                                        <div style="font-size:11.5px; color:#64748b; text-transform: uppercase;">${carro.modelo}</div>
                                    </div>
                                    <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
                                `;
                                
                                // Evento interno de seleção do card do carro
                                $(botaoCarro).on('click', function() {
                                    idVeiculoSelecionado = carro.id;
                                    identificacaoVeiculo = `${carro.placa} - ${carro.modelo}`;
                                    Swal.clickConfirm(); // Fecha a etapa 1 disparando o sucesso
                                });

                                containerResultado.appendChild(botaoCarro);
                            });
                        } else {
                            containerResultado.innerHTML = '<p class="text-center text-muted py-2" style="font-size: 13px;">Nenhum veículo localizado.</p>';
                        }
                    } catch {
                        containerResultado.innerHTML = '<p class="text-center text-danger py-2" style="font-size: 13px;">Erro ao consultar ativos.</p>';
                    }
                }, 300);
            });
        }
    });

    if (!idVeiculoSelecionado) return;
    // ETAPA 2: Atribuição de Categoria Dinâmica e Data Carregada via API do Servidor
    Swal.fire({
        title: 'Detalhes do Check-in',
        html: `
            <div style="text-align: left; margin-bottom: 15px;">
                <small class="text-muted text-uppercase font-weight-bold" style="font-size: 10px; display: block; margin-bottom: 4px;">Ativo Vinculado</small>
                <div style="background: #f1f5f9; padding: 10px 14px; border-radius: 8px; font-weight: 700; color: #1e293b; text-transform: uppercase; font-size: 13.5px;">
                    <i class="fas fa-car text-primary mr-1"></i> ${identificacaoVeiculo}
                </div>
            </div>

            <div style="text-align: left; margin-bottom: 15px;">
                <label class="font-weight-bold text-muted mb-1" style="font-size: 13px;">Data do Check-in:</label>
                <input type="date" id="swal-input-data-checkin" class="swal2-input" style="margin: 0; max-width: 100%; height: 40px; font-size: 14px;" value="${new Date().toISOString().split('T')[0]}">
            </div>

            <div style="text-align: left;">
                <label class="font-weight-bold text-muted mb-1" style="font-size: 13px;">Selecione o Fluxo de Categoria:</label>
                <select id="swal-select-categoria-dinamica" class="swal2-select-modern" style="margin: 0; max-width: 100%;">
                    <option value="">Carregando categorias...</option>
                </select>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Cadastrar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#3498db',
        customClass: { popup: 'swal2-popup-modern', title: 'swal2-title-modern', confirmButton: 'swal2-confirm-modern' },
        didOpen: async () => {
            const dropdown = document.getElementById('swal-select-categoria-dinamica');
            try {
                const resposta = await axios.get(url_checkin, { params: { 'buscar_categorias_dropdown': true } });
                if (resposta.data.sucesso) {
                    dropdown.innerHTML = '<option value="">Escolha uma categoria...</option>';
                    resposta.data.categorias.forEach(cat => {
                        const opt = document.createElement('option');
                        opt.value = cat.id;
                        opt.textContent = cat.nome_categoria;
                        dropdown.appendChild(opt);
                    });
                } else {
                    dropdown.innerHTML = '<option value="">Erro ao carregar categorias.</option>';
                }
            } catch {
                dropdown.innerHTML = '<option value="">Falha de comunicação 500.</option>';
            }
        },
        preConfirm: () => {
            // Captura tanto a categoria quanto a data
            const idCategoria = document.getElementById('swal-select-categoria-dinamica').value;
            const dataCheckin = document.getElementById('swal-input-data-checkin').value;
            
            if (!dataCheckin) {
                Swal.showValidationMessage('A data do check-in é obrigatória!');
                return false;
            }
            if (!idCategoria) {
                Swal.showValidationMessage('Você precisa selecionar uma categoria válida!');
                return false;
            }
            
            // Retorna um objeto com os dois valores
            return { idCategoria: idCategoria, dataCheckin: dataCheckin };
        }
    }).then(async (result) => {
        if (result.isConfirmed) {
            // Extrai os valores do objeto retornado pelo preConfirm
            const idCategoriaSelecionada = result.value.idCategoria;
            const dataCheckinSelecionada = result.value.dataCheckin;

            // Despacha a gravação final contendo as chaves e a data extraídas
            Swal.fire({ title: 'Persistindo check-in...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

            try {
                const fd = new FormData();
                fd.append('salvar_novo_checkin', true);
                fd.append('id_veiculo', idVeiculoSelecionado);
                fd.append('id_categoria', idCategoriaSelecionada);
                fd.append('data_checkin', dataCheckinSelecionada); // <-- Enviando a data!

                const envio = await axios.post(url_checkin, fd);
                console.log(envio.data);
                
                if (envio.data.sucesso) {
                    messageCheckin('success', 'Entrada de lavagem gravada com sucesso!');
                    listaCheckin(); // Sincroniza a tela
                } else {
                    Swal.fire('Rejeitado', envio.data.erro || 'Falha de validação.', 'error');
                }
            } catch {
                Swal.fire('Erro 500', 'Falha física de persistência com o servidor.', 'error');
            }
        }
    });
});

// Abertura e Hidratação de Ficha
$(document).on('click', '.btn-visual-checkin', async function(e) {
    e.preventDefault();
    const id = $(this).data('id');
    $('#modalVisualizarCheckin').modal('show');
    $('#view-checkin-content').hide();
    $('#view-loading-checkin').show();

    try {
        const resp = await axios.get(url_checkin, { params: { 'detalhe_individual': true, 'id': id } });
        if (resp.data.sucesso) {
            const d = resp.data.registro;
            $('#v-id').text(`#${d.id}`);
            $('#v-placa-modelo').text(`${d.placa} - ${d.modelo}`);
            $('#v-categoria').text(d.nome || 'Não cadastrado');
            $('#v-nome-efetivo').text(`${d.sigla} - ${d.nome_efetivo}`);
            $('#v-created').text(d.data_criacao_formatada);
            
            $('#btn-view-excluir').attr('data-id', d.id);
            $('#btn-view-editar').attr('data-id', d.id);

            $('#view-loading-checkin').hide();
            $('#view-checkin-content').show();
        }
    } catch { $('#modalVisualizarCheckin').modal('hide'); }
});

// Deleção Defensiva
$(document).on('click', '#btn-view-excluir', function() {
    const id = $(this).attr('data-id');
    Swal.fire({
        title: 'Tem certeza?',
        text: "Essa operação não poderá ser desfeita!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, deletar!'
    }).then(async (result) => {
        if (result.isConfirmed) {
            const fd = new FormData();
            fd.append('deletar_checkin', true);
            fd.append('id', id);
            const resp = await axios.post(url_checkin, fd);
            if (resp.data.sucesso) {
                $('#modalVisualizarCheckin').modal('hide');
                messageCheckin('success', 'Registro excluído!');
                listaCheckin();
            }
        }
    });
});