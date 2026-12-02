const url = 'app/vistoriador/os/controller.php';

// ##### Componentes Globais de Feedback Visual (SweetAlert2) ##############
function message(icon, title, timerDuration = 1500) {
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timerProgressBar: true,
        timer: timerDuration
    });
}

function loading() {
    return Swal.fire({
        title: 'Aguarde!!!',
        showConfirmButton: false,
        html: `<div class="loading"></div>`
    });
} 

// ==========================================================================================================================
// ############################################ SUBSISTEMA: O.S SINISTROS ###################################################
// ==========================================================================================================================

let sinistroOsAbortController = null;
let sinistroOsTimeout = null;

/**
 * Alimenta e sincroniza os grids adaptativos de sinistros (Desktop + Mobile)
 */
function listaSinistro(pesquisa = '') {
    // System Design: Cancela requisições sobrepostas ativas na rede (Anti-Race Condition)
    if (sinistroOsAbortController) {
        sinistroOsAbortController.abort();
    }
    sinistroOsAbortController = new AbortController();

    if (typeof loading === 'function') loading();

    const termoHigienizado = encodeURIComponent(pesquisa.trim());
    const endpoint = `${url}?lista-sinistro=1&pesquisa=${termoHigienizado}`;

    axios.get(endpoint, { signal: sinistroOsAbortController.signal })
        .then(resp => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            const data = resp.data;
            
            // Injeção de estado atômico e síncrono na árvore do DOM
            $('#lista-os-sinistro-desktop').html(data.desktop || '');
            $('#lista-os-sinistro-mobile').html(data.mobile || '');
        })
        .catch(err => {
            if (axios.isCancel(err)) {
                console.log('[System Core] Requisição de O.S de sinistro sobreposta cancelada.');
                return;
            }
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error('[Network Error]', err);
            if (typeof message === 'function') {
                message('error', 'Falha ao sincronizar painel de O.S de sinistros.');
            }
        });
}

/**
 * Listener de Ação Delegada: Abertura e Hidratação do Modal de Dossiê de Sinistros
 */
$('body').on('click', '.btn-visual-os-sinistro', function(e) {
    e.preventDefault();
    
    const idSinistro = $(this).data('id');
    if (typeof loading === 'function') loading();

    axios.get(`${url}?visualizar-os=1&id=${idSinistro}`)
        .then(resp => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            const data = resp.data;

            if (data.success) {
                // 1. Popula identificadores e metadados estruturados
                $('#id_sinistro_os_oficina').val(idSinistro);
                $('#visualNumeroOsOf').text(data.numero_os);
                $('#situacao-preenchida-situacao-os').html(data.situacao_badge);
                
                // 2. Popula os dados relacionais de fluxo e os cards de mídias anexadas
                $('#dinamico-dados-fluxo').html(data.dados_fluxo);
                $('#lista-preenchida-sinistro-veiculo-os').html(data.anexos_html);

                // 3. Aciona a abertura reativa do componente modal
                $('#visualizarOsModal').modal('show');
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Dossiê não localizado',
                    text: data.message || 'Não existem dados ou anexos salvos para esta O.S.',
                    confirmButtonColor: '#6366f1'
                });
            }
        })
        .catch(err => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error('[API Error]', err);
            Swal.fire('Erro', 'Falha ao sincronizar dados da Ordem de Serviço.', 'error');
        });
});

// ==========================================================================================================================
// ############################################ SUBSISTEMA: O.S AVARIAS #####################################################
// ==========================================================================================================================

let avariaOsAbortController = null;
let avariaOsSearchTimeout = null;

/**
 * Alimenta e sincroniza os grids adaptativos de avarias (Desktop + Mobile)
 */
function listaAvaria(pesquisa = '') {
    if (avariaOsAbortController) {
        avariaOsAbortController.abort();
    }
    avariaOsAbortController = new AbortController();

    if (typeof loading === 'function') loading();

    const termoHigienizado = encodeURIComponent(pesquisa.trim());
    const endpoint = `${url}?lista-avaria=1&pesquisa=${termoHigienizado}`;

    axios.get(endpoint, { signal: avariaOsAbortController.signal })
        .then(resp => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            const data = resp.data;

            // Injeta simultaneamente nas duas views responsivas do painel principal
            $('#lista-os-avaria-desktop').html(data.desktop || '');
            $('#lista-os-avaria-mobile').html(data.mobile || '');
        })
        .catch(err => {
            if (axios.isCancel(err)) return;
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error('[Network Error]', err);
        });
}

// ==========================================================================================================================
// ##################################### CICLO DE VIDA E INICIALIZAÇÃO DE EVENTOS DOM #######################################
// ==========================================================================================================================

$(document).ready(function() {
    
    // 1. Carga Primária de Inicialização de Tela
    listaSinistro();

    // 2. Escuta Ativa Aba Sinistros: Input de busca com Debounce Inteligente
    $('#pesquisa-os-sinistro').on('input', function() {
        const valorDigitado = $(this).val();
        clearTimeout(sinistroOsTimeout);

        const delayConfigurado = valorDigitado.trim() !== '' ? 500 : 0;

        sinistroOsTimeout = setTimeout(() => {
            listaSinistro(valorDigitado);
        }, delayConfigurado);
    });

    // 3. Escuta Ativa Aba Avarias: Gatilho disparado apenas ao clicar na Tab de navegação
    $('#OSavarias').on('click', function() {
        listaAvaria();
    });

    // 4. Escuta Ativa Aba Avarias: Input de busca com Debounce Inteligente
    $('#pesquisa-os-avarias').on('input', function() {
        const valor = $(this).val();
        clearTimeout(avariaOsSearchTimeout);

        const delay = valor.trim() !== '' ? 500 : 0;

        avariaOsSearchTimeout = setTimeout(() => {
            listaAvaria(valor);
        }, delay);
    });

    // Gatilho 1: Dispara a carga primária de dados quando o vistoriador clicar na Tab de Revisão
    $('#OSrevisao').on('click', function() {
        listaVeiculoRevisao();
    });

    // Gatilho 2: Mecanismo de Busca Reativa por input com Debounce Inteligente de 500ms
    $('#pesquisa-os-revisao').on('input', function() {
        const valorDigitado = $(this).val();
        clearTimeout(revisaoOsSearchTimeout);

        // Se limpar o campo de texto, a resposta é instantânea (0ms), poupando I/O no PHP
        const delayConfigurado = valorDigitado.trim() !== '' ? 500 : 0;

        revisaoOsSearchTimeout = setTimeout(() => {
            listaVeiculoRevisao(valorDigitado);
        }, delayConfigurado);
    });
});
//############################################ O.S REVISÃO ###############################################################
//########################################################################################################################
// ==========================================================================================================================
// ########################################### SUBSISTEMA: O.S REVISÕES #####################################################
// ==========================================================================================================================

let revisaoOsAbortController = null;
let revisaoOsSearchTimeout = null;

/**
 * Alimenta e sincroniza os grids adaptativos de revisões (Desktop + Mobile)
 */
function listaVeiculoRevisao(pesquisa = '') {
    // 1. System Design: Cancela requisições sobrepostas ativas na rede (Anti-Race Condition)
    if (revisaoOsAbortController) {
        revisaoOsAbortController.abort();
    }
    revisaoOsAbortController = new AbortController();

    // Dispara o feedback de carregamento da infraestrutura
    if (typeof loading === 'function') loading();

    const termoHigienizado = encodeURIComponent(pesquisa.trim());
    const endpoint = `${url}?lista-revisao=1&pesquisa=${termoHigienizado}`;

    axios.get(endpoint, { signal: revisaoOsAbortController.signal })
        .then(resp => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            const data = resp.data;

            // 2. Distribuição Unificada da Interface Híbrida Adaptativa
            $('#lista-os-revisao-desktop').html(data.desktop || '');
            $('#lista-os-revisao-mobile').html(data.mobile || '');
        })
        .catch(err => {
            // Se a requisição foi abortada pelo input rápido do operador, ignora o erro de rede
            if (axios.isCancel(err)) {
                console.log('[System Core] Requisição de O.S de revisão sobreposta cancelada.');
                return;
            }
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error('[Network Error]', err);
            if (typeof message === 'function') {
                message('error', 'Falha ao sincronizar painel de O.S de revisões.');
            }
        });
}

// ==========================================================================================================================
// ############################ OPERAÇÕES VISUAIS: GERENCIAMENTO DE REVISÕES (COLLAPSE) #####################################
// ==========================================================================================================================

// Interpolação de estados quando o painel de revisão expandir (Abrir)
$('body').on('show.bs.collapse', '[id^="collapse-revisao-"]', function () {
    let $btn = $(`[data-target="#${$(this).attr('id')}"], [href="#${$(this).attr('id')}"]`);
    $btn.removeClass('btn-light text-info').addClass('btn-secondary text-dark');
    $btn.find('i').removeClass('fa-eye').addClass('fa-eye-slash');
    $btn.find('.txt-btn-collapse').text('Fechar');
});

// Interpolação de estados quando o painel de revisão recolher (Fechar)
$('body').on('hide.bs.collapse', '[id^="collapse-revisao-"]', function () {
    let $btn = $(`[data-target="#${$(this).attr('id')}"], [href="#${$(this).attr('id')}"]`);
    $btn.removeClass('btn-secondary text-dark').addClass('btn-light text-info');
    $btn.find('i').removeClass('fa-eye-slash').addClass('fa-eye');
    $btn.find('.txt-btn-collapse').text('Visualizar');
});
