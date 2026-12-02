const url = 'app/oficina/checklist/controller.php'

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

function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}

//<a href="#" class="btn disabled btn-primary btn-progress">Progress</a>
//##################################################################
   // Controladores globais de ciclo de vida e requisições concorrentes
let carAbortController = null;
let carSearchTimeout = null;

    /**
     * Core de Domínio: Busca Sincronizada de Ativos e Condutores
     * Alimenta a tabela (Desktop) e os cards (Mobile) de forma atômica simultaneamente.
     */
    function listCar(search = '') {
        // 1. System Design: Cancela requisições obsoletas trafegando na rede (Anti-Race Condition)
        if (carAbortController) {
            carAbortController.abort();
        }
        carAbortController = new AbortController();
        // 2. Dispara o Loader visual de infraestrutura de forma controlada
        if (typeof loading === 'function') loading();

        const termoHigienizado = encodeURIComponent(search.trim());
        const endpoint = `${url}?list-car=1&search=${termoHigienizado}`;

        axios.get(endpoint, { signal: carAbortController.signal })
            .then(resp => {
                // Fecha os loaders visuais de forma sutil
                if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                
                const data = resp.data;
                // 3. Distribuição Unificada na Interface Adaptativa
                // Alimenta o container da tabela estruturada (Desktops/Tablets)
                $('#list-car-desktop').html(data.desktop || data.lista || '');                
                // Alimenta o container de cards fluidos (Smartphones)
                $('#list-car-mobile').html(data.mobile || '');
            })
            .catch(err => {
                // Se a requisição foi abortada pelo input rápido do operador, ignora o erro silenciosamente
                if (axios.isCancel(err)) {
                    console.log('[System Core] Requisição sobreposta cancelada pelo debounce.');
                    return;
                }
                
                if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                console.error('[Network Error]', err);
                if (typeof message === 'function') {
                    message('error', 'Falha crítica ao sincronizar painel de veículos.');
                }
            });
    }

// ######################################################################################
    // --- Inicialização e Escuta de Eventos Reativos ---
    $(document).ready(function() {
        // Carga Primária: Popula os painéis na abertura da tela
        listCar();
        /**
         * Mecanismo de Debounce Avançado
         * Substitui o keyup clássico pelo evento 'input', capturando deleções rápidas e colagens via mouse.
         */
        $('#search-car').on('input', function() {
            const valorDigitado = $(this).val();

            clearTimeout(carSearchTimeout);
            // Se o operador limpar o campo, a resposta é instantânea (0ms).
            // Caso contrário, aguarda 500ms (Ponto ideal de UX para poupar I/O de processamento no PHP).
            const delayConfigurado = valorDigitado.trim() !== '' ? 500 : 0;

            carSearchTimeout = setTimeout(() => {
                listCar(valorDigitado);
            }, delayConfigurado);
        });

    });

//#########################################################################
    $('body').on('click', '.btn-views-details', function() {
    let id_checklist = $(this).data('id'); 
    let $btn = $(this);

    // 1. Ativa loaders visuais no botão para evitar cliques concorrentes
    $btn.addClass('disabled btn-progress');   
    if (typeof loading === 'function') loading();
    
    axios.get(url + `?views-details-checklist&id=${id_checklist}`)
        .then(resp => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            // 2. Remove loaders visuais do botão (usando a referência $btn corrigida)
            $btn.removeClass('btn-progress disabled');                

            // 3. Abre o modal e injeta TODOS os detalhes textuais enviados pelo back-end
            $('#viewsDetailsMissaoModal').modal('show');
            $('.data-details').html(resp.data.dados);

            // 4. Limpa placeholders e caminhos antigos para evitar cache de vistorias anteriores
            for (let i = 0; i < 4; i++) {
                $(`#img-${i}`).attr('src', 'assets/img/image-placeholder.png');
                $(`#link-foto-${i}`).attr('href', '#').removeAttr('data-src');
            }

            // 5. Varre e popula as fotos dinâmicas injetando o 'data-src' essencial para o Zoom
            if (resp.data.fotos && resp.data.fotos.length > 0) {
                $.each(resp.data.fotos, function(index, value) {
                    const caminhoFoto = `app/carga_veiculo/foto_veiculo/${resp.data.id_km_veiculo}/${value}`;
                    
                    $(`#link-foto-${index}`)
                        .attr('href', caminhoFoto)
                        .attr('data-src', caminhoFoto) // Alimenta o motor de zoom por gesto (pinça)
                        .show();

                    $(`#img-${index}`)
                        .attr('src', caminhoFoto)
                        .show();
                });
            }

            // 6. REINICIALIZAÇÃO DO ECOSSISTEMA LIGHTGALLERY
            const galeriaContainer = document.getElementById('animated-thumbnails');
            if (galeriaContainer) {
                // Se o container já tiver sido iniciado, destrói a instância anterior para renovar os caminhos
                if (galeriaContainer.lgId) {
                    if (window.lgData && window.lgData[galeriaContainer.lgId]) {
                        window.lgData[galeriaContainer.lgId].destroy(true);
                    }
                }
                
                // Ativa a galeria com o plugin de zoom multitouch
                lightGallery(galeriaContainer, {
                    selector: '.Gallery-Item-Premium',
                    plugins: [lgZoom],
                    download: false,
                    counter: true,
                    enableZoomFromOrigin: true,
                    mobileSettings: {
                        controls: true,
                        showCloseIcon: true,
                        download: false
                    }
                });
            }
        })
        .catch(err => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            $btn.removeClass('btn-progress disabled');
            console.error('[API Error]', err);
            if (typeof Swal !== 'undefined' && Swal.fire) {
                Swal.fire('Erro', 'Não foi possível carregar os detalhes do checklist.', 'error');
            }
        });
});