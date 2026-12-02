const url = 'app/sinistro/controller.php'

//Função de mensagem para operaçoes do sistema
function message(icon,title,time = 1500){
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timerProgressBar: true,
        timer: time
      });
}
//--------------------------------------------------------------------------------------
function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}
//---------------------------------------------------------------------------------------
//Pesquisa personalizada com timeOut
  /**
 * Subsistema: Monitoramento Reativo de Sinistros (Frota/Ativos)
 * Diretrizes: Clean Code, System Design (Abordagem Anti-Race Condition), UX Fluida.
 */

// Controlador global para abortar requisições obsoletas trafegando na rede
let sinistroAbortController = null;

/**
 * Utilitário de Infraestrutura: Debounce de Input
 * Minimiza chamadas desnecessárias no servidor enquanto o operador digita.
 */
function pesquisarComDelay(seletor, callback, delay = 600) {
    let timeout = null;
    
    $(seletor).on('input', function() {
        const valor = $(this).val().trim();
        clearTimeout(timeout);
        
        // Se o input for limpo, executa imediatamente. Caso contrário, aguarda o delay.
        timeout = setTimeout(() => {
            callback(valor);
        }, valor ? delay : 0);
    });
}

/**
 * Core de Domínio: Busca Sincronizada de Sinistros
 * Realiza a leitura atômica dos dados via API interna.
 */
function listaSinistroVeiculo(termoBusca = '') {
    // 1. Cancelamento de requisições anteriores ativas (Evita Race Conditions no System Design)
    if (sinistroAbortController) {
        sinistroAbortController.abort();
    }
    sinistroAbortController = new AbortController();

    // 2. Acionamento controlado do Loader visual de I/O
    if (typeof loading === 'function') loading();

    // 3. Estruturação dos parâmetros da URL
    const termoHigienizado = encodeURIComponent(termoBusca);
    const endpoint = `${url}?lista-sinistro-veiculo=1&pesquisa=${termoHigienizado}`;

    axios.get(endpoint, { signal: sinistroAbortController.signal })
        .then(resp => {
            // Fecha os loaders de tela de forma elegante
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            // Injeta o HTML processado pelo PHP diretamente no container alvo
            $('#lista-sinistro').html(resp.data);
        })
        .catch(err => {
            // Verifica se o erro foi decorrente de um abort planejado pelo sistema
            if (axios.isCancel(err)) {
                console.log('[System Cache] Requisição de busca obsoleta cancelada.');
            } else {
                if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                console.error('[Network Error]', err);
                if (typeof message === 'function') {
                    message('error', 'Falha ao sincronizar o painel de sinistros.');
                }
            }
        });
}

// ######################################################################################
// --- Bloco de Inicialização e Vinculação de Escopos ---
$(document).ready(function() {    
    // 1. Carga Primária: Alimenta o Grid assim que o DOM estiver pronto
    listaSinistroVeiculo();
    // 2. Escuta Ativa Reativa: Liga o input de busca premium ao método com delay otimizado
    pesquisarComDelay('#pesquisa-sinistro-veiculo', function(valorDigitado) {
        listaSinistroVeiculo(valorDigitado);
    }, 500); // Reduzido para 500ms para tornar a resposta visual mais instantânea e fluida
    
});

//########################################################################################
$('body').on('click','.btn-detalhes-sinistro',function(){
  const id_sinistro = $(this).data('id')
  loading()

  axios.get(url+`?modal-detalhes-sinistro&id=${id_sinistro}`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          $('#visualizarDetalhesSinistroModal').modal('show')
          $('#btn-imprimir-sinistro').attr('data-id',resp.data.id)    
          $('#marca-modelo').text(resp.data.modelo)
          $('#placa').text(resp.data.placa)
          $('#motorista').text(resp.data.motorista)
          $('#deslocamento').text(resp.data.deslocamento)
          $('#motorista').text(resp.data.motorista)
          $('#acidente').text(resp.data.acidente)
          $('#situacao').text(resp.data.situacao)
          $('#data-registro').text(resp.data.data)
          $('#cnh').attr('href',resp.data.cnh)
          $('#ficha').attr('href',resp.data.ficha)
          $('#ocorrencia').attr('href',resp.data.ocorrencia)
          $('#foto-sinistro').attr('src',resp.data.foto_veiculo)
       })
})
//########################################################################################
$('body').on('click', '#btn-imprimir-sinistro', function() {
    const idSinistro = $(this).attr('data-id');
    
    if (!idSinistro) {
        Swal.fire('Erro', 'ID do registro não encontrado.', 'error');
        return;
    }
    // Abre o PDF em uma nova aba. 
    // Ajuste o caminho 'imprimir_sinistro.php' para a rota correta do seu servidor
    window.open(`app/sinistro/impressao/imprimir_detalhes_veiculo.php?id=${idSinistro}`, '_blank',popup='width=800,height=600,scrollbars=yes,resizable=yes');
});