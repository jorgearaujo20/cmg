const url = 'app/carga_veiculo/home/controller.php'

// Função de mensagem para operaçoes do sistema
function message(icon, title, time = 1500){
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
function detectarOS() {
    const ua = navigator.userAgent;

    if (/Android/i.test(ua)) {
        return "Android";
    }

    // Detecta iOS e também iPadOS 13+
    if (/iPhone|iPad|iPod/i.test(ua) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)) {
        return "iOS";
    }

    return "Outro";
}
//----------------------------------------------------------------------------------------
function detectarSO() {
    const userAgent = navigator.userAgent.toLowerCase();

    if (/android/.test(userAgent)) {
        return "Android";
    }

    // Detectar iOS (iPhone, iPad, iPod)
    if (/iphone|ipad|ipod/.test(userAgent)) {
        return "iOS";
    }

    return "Outro";
}

//console.log(detectarSO())
//########################################################################################
function select(){
    axios.get(url+`?select`)
         .then(resp =>{//console.log(resp.data)
           $('#inputHomeInstituicao').html(resp.data.instituicao)
           $('#inputHomeGraduacao').html(resp.data.posto)
         })
}

// Função chamada da lista tela principal
/**
 * Função principal para listar veículos e gerenciar o fluxo de alertas e autenticação.
 * Utiliza axios para comunicação com o backend e SweetAlert2 (Swal) para modais.
 * * @param {string} [pesquisa=''] - Termo de pesquisa opcional.
 */
function lista(pesquisa = '') {
    // 1. Inicia o indicador de carregamento (função global 'loading').
    loading();

    // 🚀 CORREÇÃO DE ESCOPO: Estas variáveis agora servem como o buffer central da função 'lista'
    let choose = null;
    let fotos  = 0;

    // 2. Realiza a requisição GET para buscar a lista de veículos e dados de status.
    axios.get(url + `?lista&pesquisa=${pesquisa}`)
        .then(response => {
            const data = response.data;
            console.log(data)
            // 3. Fecha o indicador de carregamento do SweetAlert2.
            Swal.close();

            // 4. Atualiza a lista de veículos na interface.
            $('#lista-veiculo').html(data.lista);

            // 5. Exibe alertas de habilitação e permuta, se existirem.
            if (data.alert_hab) {
                $('#alert_hab').html(data.alert_hab);
            }
            if (data.alert_permuta) {
                $('#alert_per').html(data.alert_permuta);
            }

            // 6. Inicia a cadeia de verificação de status (prioridade: Perfil > Termo > Alertas).
            if (!data.profile) {
                handleProfileCheck();
            } else if (!data.ciente) {
                handleCienteCheck(data);
            } else {
                handleAlerts(data);
            }
        })
        .catch(error => {
            console.error("Erro na requisição da lista:", error);
            Swal.fire('Erro', 'Não foi possível carregar a lista de veículos.', 'error');
        });

    /**
     * Trata o caso de perfil incompleto, solicitando o cadastro de dados pessoais.
     */
    function handleProfileCheck() {
        Swal.fire({
            title: 'Tem informações para serem cadastradas nos seus dados pessoais.',
            icon: "warning",
            showCancelButton: false,
            confirmButtonColor: "#3085d6",
            confirmButtonText: "SIM!"
        }).then((result) => {
            if (result.isConfirmed || result.dismiss === 'backdrop') {
                window.location = 'carga_veiculo.php?link=2';
            }
        });
    }

    /**
     * Trata o caso de Termo de Ciência pendente, solicitando a aceitação.
     */
    function handleCienteCheck(data) {
        Swal.fire({
            text: 'Declaro que fui devidamente orientado (a) e tomei ciência de que o veículo que possuir Cartão de Transporte de Frota (CTF) ativo, fica terminantemente proibido o seu abastecimento por meio de cartão TICKET LOG em Salvador/RMS, ou qualquer outro meio diverso do estipulado oficialmente. Comprometo-me a seguir rigorosamente as orientações recebidas, estando ciente de que o descumprimento poderá acarretar responsabilizações administrativas, conforme a legislação vigente.',
            icon: "warning",
            showCancelButton: false,
            confirmButtonColor: "#3085d6",
            allowOutsideClick: false, 
            confirmButtonText: "Li e firmo Termo de Ciência"
        }).then((result) => {
            if (result.isConfirmed) {
                axios.get(url + `?ciente-abastecimento`)
                    .then(() => {
                        message('success', 'Foi constado sua leitura e o presente Termo de Ciência.', 2000);
                        setTimeout(() => {
                            window.location.reload();
                        }, 2001);
                    })
                    .catch(error => {
                        console.error("Erro ao confirmar termo:", error);
                        Swal.fire('Erro', 'Falha ao registrar o Termo de Ciência.', 'error');
                    });
            }
        });
    }

    /**
     * MÓDULO LOGÍSTICA — SISTEMA CMG
     * Ação: Orquestração e Tratamento Estruturado de Alertas Operacionais de Cargas
     */
    function handleAlerts(data) {
        choose = null;
        fotos  = 0;

        switch (parseInt(data.alert)) {
            case 1:
                Swal.fire({
                    title: '<div style="font-size: 18px; font-weight: 800; color: #0f172a;"><i class="fas fa-bell text-primary animate__animated animate__swing animate__infinite" style="margin-right: 8px;"></i> Notificação de Logística</div>',
                    html: `
                        <div style="text-align: center; padding: 10px 0;">
                            <p style="font-size: 14px; font-weight: 600; color: #334155; margin: 0;">Existe uma <strong style="color: #4f46e5;">CARGA de VEÍCULO</strong> aguardando sua liberação no sistema!</p>
                            <small style="color: #94a3b8; display: block; margin-top: 8px; font-weight: 600;">Verifique o painel de missões para atualizar seu turno.</small>
                        </div>
                    `,
                    icon: "info",
                    confirmButtonColor: "#4f46e5",
                    confirmButtonText: '<i class="fas fa-th-list mr-1"></i> Entendido',
                    customClass: {
                        popup: 'rounded-4 shadow-lg p-3',
                        confirmButton: 'font-weight-bold px-4'
                    }
                });
                break;

            case 2:
                Swal.fire({
                    title: `<div style="font-size: 17px; font-weight: 800; color: #0f172a;"><i class="fas fa-exchange-alt text-warning" style="margin-right: 6px;"></i> Decisão de Recebimento</div>`,
                    html: `
                        <div style="text-align: left; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; margin: 12px 0 4px 0;">
                            <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Descrição da Solicitação</span>
                            <p style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin: 0; line-height: 1.4;">${data.alert_descricao}</p>
                        </div>
                    `,
                    icon: "warning",
                    width: "460px",
                    showCancelButton: true,
                    confirmButtonColor: "#22c55e", 
                    cancelButtonColor: "#ef4444",  
                    confirmButtonText: '<i class="fas fa-check-circle mr-1"></i> ACEITAR',
                    cancelButtonText: '<i class="fas fa-times-circle mr-1"></i> REJEITAR',
                    reverseButtons: true, 
                    allowOutsideClick: false,
                    customClass: {
                        popup: 'rounded-4 shadow-lg p-3',
                        htmlContainer: 'm-0 p-0',
                        confirmButton: 'font-weight-bold px-4 mx-1',
                        cancelButton: 'font-weight-bold px-4 mx-1'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        choose = 1; // Grava no escopo pai da função lista
                        fotos  = 0; 
                        
                        if (typeof handlePhotoCheck === 'function') {
                            handlePhotoCheck(data);
                        }
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        choose = 2; // Grava no escopo pai da função lista
                        fotos  = 0;
                        
                        if (typeof finalizeLoadDecision === 'function') {
                            finalizeLoadDecision(data, choose, fotos);
                        }
                    }
                });
                break;
                
            default:
                break;
        }
    }

    /**
     * Trata a verificação de fotos do check-list após aceitar a carga (Alert 2).
     */
    function handlePhotoCheck(data) {
        loading(); 
        
        axios.get(url + `?fotos-veiculo-passagem-carga&id=${data.id_km}`)
            .then(response => {
                if (typeof Swal !== 'undefined' && Swal.close) Swal.close();

                Swal.fire({
                    title: '<div style="font-size: 18px; font-weight: 800; color: #0f172a;"><i class="fas fa-paste text-primary" style="margin-right: 6px;"></i> Manter FOTOS e o Check-List anterior? Se não quiser manter o check-list, vai precisar fazer todo o processo novamente.</div>',
                    html: response.data, 
                    icon: "question",
                    width: "480px",
                    showCancelButton: true,
                    confirmButtonColor: "#4f46e5", 
                    cancelButtonColor: "#64748b",  
                    confirmButtonText: '<i class="fas fa-check mr-1"></i> MANTER',
                    cancelButtonText: '<i class="fas fa-trash-alt mr-1"></i> DESCATAR',
                    reverseButtons: true, 
                    allowOutsideClick: false,
                    customClass: {
                        popup: 'rounded-4 shadow-lg p-3',
                        htmlContainer: 'm-0 p-0 mt-1'
                    },
                    didOpen: () => {
                        $('<style>')
                            .prop('type', 'text/css')
                            .html(`
                                .wrapper-foto-checklist { transition: transform 0.15s ease-in-out, box-shadow 0.15s; cursor: pointer; }
                                .wrapper-foto-checklist:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important; z-index: 10; }
                            `)
                            .appendTo('head');
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fotos = 1; 
                    } else {
                        fotos = 0; 
                    }
                    
                    if (typeof finalizeLoadDecision === 'function') {
                        finalizeLoadDecision(data, choose, fotos);
                    }
                });
            })
            .catch(error => {
                if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                console.error("[Exceção Crítica Fotos Carga]", error);
                
                if (typeof finalizeLoadDecision === 'function') {
                    finalizeLoadDecision(data, choose, 0);
                }
            });
    }

    /**
     * Envia a decisão final de aceitação/rejeição da carga para o backend.
     */
    function finalizeLoadDecision(data, choose_val, fotos_val) {
        let targetChoose = choose_val !== null ? choose_val : choose;
        let targetFotos  = fotos_val  !== null ? fotos_val  : fotos;

        if (targetChoose === null || targetChoose === undefined) return;

        loading();

        axios.get(url + `?aceitando-carga-veiculo=1&id=${data.id_km}&choose=${targetChoose}&fotos=${targetFotos}`)
            .then((resp) => {
                console.log("[DEBUG CMG] Resposta do Aceite de Carga (JSON Debug):", resp.data);            
                
                if (typeof Swal !== 'undefined' && Swal.close) {
                    Swal.close();
                }

                const msg  = targetChoose === 1 ? 'Carga Transferida com Sucesso!' : 'Solicitação de Carga Rejeitada!';
                const type = targetChoose === 1 ? 'success' : 'warning';            
                
                message(type, msg); 

                setTimeout(() => {
                    if (typeof visualDetalheVeiculo === 'function' && data.id_missao) {
                        visualDetalheVeiculo(data.id_missao);
                    } else {
                        window.location.reload();
                    }
                }, 1800);
            })
            .catch(error => {
                if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                console.error("[Exceção Crítica Finalizar Carga]", error);
                message('error', 'Falha na comunicação: Não foi possível registrar a decisão da carga.');
            });
    }
}

lista()

let time = null

//input de pesquisar as missões
$('#pesquisa-veiculo').keyup(function(){
    let nome = $(this).val()
    clearTimeout(time)
    if(nome != ''){
        time = setTimeout(() => {
          lista(nome)
      }, 1000);      
    }else{
      lista()
    }  
})

/**
 * Controlador de Checklist Operacional - CMG Logística Premium
 * Funcionalidade: Compressão em Tempo Real, Validação de 4 Fotos e Fluxo Reativo 2x2
 */

// Array em memória para gerenciar a stack de Blobs locais (Sem tabela temporária no banco)
let fotosChecklistStack = [];
// Ative para analisar o comportamento dos arquivos no console do navegador
const CONFIG_DEBUG = true;
function registrarLog(etapa, payload) {
    if (CONFIG_DEBUG) {
        console.log(`%c[CHECKLIST DEBUG - ${etapa}]`, 'background: #4f46e5; color: #fff; padding: 2px 6px; border-radius: 4px;', payload);
    }
}

// ==========================================================================================================================
// ############################ MOTOR DE COMPRESSÃO CLIENT-SIDE (HTML5 CANVAS INTERNO) #####################################
// ==========================================================================================================================
function processarEReduzirImagem(arquivoOriginal, larguraMax, alturaMax, qualidadeJpeg, callback) {
    registrarLog('Compressão Iniciada', { nome: arquivoOriginal.name, tamanhoOriginal: (arquivoOriginal.size / 1024).toFixed(2) + ' KB' });
    
    const reader = new FileReader();
    reader.readAsDataURL(arquivoOriginal);
    reader.onload = function (event) {
        const imagemElement = new Image();
        imagemElement.src = event.target.result;
        imagemElement.onload = function () {
            let larguraOrig = imagemElement.width;
            let alturaOrig = imagemElement.height;
            let novaLargura = larguraOrig;
            let novaAltura = alturaOrig;

            // Cálculo de proporção de aspecto (Aspect Ratio) para não deformar o veículo
            if (larguraOrig > alturaOrig) {
                if (larguraOrig > larguraMax) {
                    novaAltura = Math.round((alturaOrig * larguraMax) / larguraOrig);
                    novaLargura = larguraMax;
                }
            } else {
                if (alturaOrig > alturaMax) {
                    novaLargura = Math.round((larguraOrig * alturaMax) / alturaOrig);
                    novaAltura = alturaMax;
                }
            }

            const canvas = document.createElement('canvas');
            canvas.width = novaLargura;
            canvas.height = novaAltura;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(imagemElement, 0, 0, novaLargura, novaAltura);

            // Transforma o desenho do Canvas em um arquivo comprimido super leve
            canvas.toBlob(function (blobResultado) {
                registrarLog('Compressão Finalizada', { tamanhoComprimido: (blobResultado.size / 1024).toFixed(2) + ' KB' });
                callback(blobResultado);
            }, 'image/jpeg', qualidadeJpeg);
        };
    };
}

// ==========================================================================================================================
// ################################# INTERCEPTOR REATIVO DO MODAL DE CHECKLIST ############################################
// ==========================================================================================================================

// Gatilho executado logo após a abertura do modal Bootstrap para vincular os eventos táteis
$('#cadCargaVeiculoModal').on('shown.bs.modal', function () {
    registrarLog('Modal Inicializado', 'Pilha de fotos resetada para nova vistoria.');
    fotosChecklistStack = [];
    $('#preview-upload-grid-container').empty();
    atualizarPainelUploadUI();
});

// UX TRIGGER: Vincula o clique na área visual ao input invisível
$('body').on('click', '#trigger-upload-area-premium', function() {
    if (fotosChecklistStack.length >= 4) return false;
    $('#ajax-file-upload-input').click();
});

// ==========================================================================================================================
// 🚀 IMPLEMENTAÇÃO SOLICITADA: MÁQUINA DE ESTADOS E INTERCEPTAÇÃO DO CLIQUE NATIVO (CÂMERA vs GALERIA)
// ==========================================================================================================================

// Variável de controle de estado (Impede o loop infinito na propagação)
let estadoIntercepcaoUpload = true;

// Interceptador Central de Domínio: Bloqueia propagação cíclica e decide de onde vem a foto
$('body').on('click', '#ajax-file-upload-input', function(evento) {
    
    // 1. Isola o evento para não estourar a pilha do body
    evento.stopPropagation();

    const inputDomNativo = this;

    // 2. State Machine: Verifica se é um clique natural do usuário ou forçado pelo código
    if (estadoIntercepcaoUpload) {
        evento.preventDefault(); // Impede a abertura instantânea da galeria do celular

        Swal.fire({
            title: 'Origem da Imagem',
            text: 'De onde você deseja capturar a foto do veículo?',
            icon: 'question',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonText: '📸 Câmera',
            denyButtonText: '🖼️ Galeria',
            cancelButtonText: '❌ Cancelar',
            confirmButtonColor: '#4f46e5', // Cores adaptadas ao seu layout premium
            denyButtonColor: '#0f172a'
        }).then((resultado) => {
            // Caso o usuário não feche nem cancele o modal
            if (resultado.isConfirmed || resultado.isDenied) {
                
                if (resultado.isConfirmed) {
                    // Escolheu Câmera: Injeta atributo para forçar a lente do mobile
                    $(inputDomNativo).attr('capture', 'environment');
                } else if (resultado.isDenied) {
                    // Escolheu Galeria: Remove a trava da câmera
                    $(inputDomNativo).removeAttr('capture');
                }
                
                // Desliga a interceptação temporariamente
                estadoIntercepcaoUpload = false;
                
                // Dispara o clique no componente real. Agora o navegador abrirá o explorador correto.
                inputDomNativo.click();
            }
        });
    } else {
        // Se a execução cair aqui, significa que o SweetAlert forçou o clique com sucesso.
        // Retornamos ao estado inicial para a próxima foto que o usuário for enviar.
        estadoIntercepcaoUpload = true;
    }
});


// Estilização dinâmica por clique dos Radio Cards de combustível
$('body').on('click', '.fuel-card-wrapper', function() {
    $('.fuel-card-wrapper').css({'border-color': '#e2e8f0', 'background-color': '#fff'}).find('span').css('color', '#475569');
    $(this).css({'border-color': '#4f46e5', 'background-color': '#f5f3ff'}).find('span').css('color', '#4f46e5');
    $(this).find('input[type="radio"]').prop('checked', true);
    
    // Mostra o botão Enviar caso os requisitos comecem a ser satisfeitos
    verificarLiberacaoBotaoSalvar();
});

// ==========================================================================================================================
// ############################ PIPELINE DE CAPTURA, REDUÇÃO E EXIBIÇÃO EM MATRIZ 2X2 #######################################
// ==========================================================================================================================
$('body').on('change', '#ajax-file-upload-input', function() {
    const arquivo = this.files[0];
    if (!arquivo) return;

    if (fotosChecklistStack.length >= 4) {
        Swal.fire('Limite Atingido', 'O sistema aceita no máximo 4 fotos por vistoria.', 'warning');
        return false;
    }

    // Altera o título temporariamente para feedback visual
    $('#label-upload-title-ui').text('Otimizando tamanho da mídia...').css('color', '#7c3aed');

    // Reduz a imagem para no máximo 800px (largura ou altura) com 75% de qualidade JPEG
    processarEReduzirImagem(arquivo, 800, 800, 0.75, function(blobLeve) {
        
        const idFotoUnica = Date.now();
        
        // Insere na nossa pilha em memória
        fotosChecklistStack.push({
            id: idFotoUnica,
            blob: blobLeve
        });

        registrarLog('Item Adicionado à Stack', { id: idFotoUnica, totalPilha: fotosChecklistStack.length });

        // Gera a URL de visualização local na memória do aparelho
        const urlPreviewLocal = URL.createObjectURL(blobLeve);

        // Injeta na matriz 2x2 com o botão de exclusão "X" acoplado
        $('#preview-upload-grid-container').append(`
            <div class="photo-card-item animate__animated animate__fadeInUp" id="container-midia-${idFotoUnica}">
                <button type="button" class="photo-delete-btn" data-remover-id="${idFotoUnica}">
                    <i class="fas fa-times"></i>
                </button>
                <img src="${urlPreviewLocal}">
            </div>
        `);

        atualizarPainelUploadUI();
    });

    // Limpa o input para permitir capturar novamente o mesmo arquivo caso necessário
    $(this).val('');
});

// LÓGICA DO BOTÃO "X": Remove o item da memória e da tela
$('body').on('click', '.photo-delete-btn', function(e) {
    e.preventDefault();
    const idParaDeletar = parseInt($(this).attr('data-remover-id'));

    // Remove do array de Blobs
    fotosChecklistStack = fotosChecklistStack.filter(item => item.id !== idParaDeletar);
    registrarLog('Item Removido da Stack', { id: idParaDeletar, restantePilha: fotosChecklistStack.length });

    // Remove o card visual com efeito fade
    $(`#container-midia-${idParaDeletar}`).addClass('animate__animated animate__fadeOutDown').one('animationend', function() {
        $(this).remove();
    });

    atualizarPainelUploadUI();
});

// ==========================================================================================================================
// ############################ ROTINAS DE VALIDAÇÃO E ENVIO UNIFICADO (ATÔMICO) ###########################################
// ==========================================================================================================================
function atualizarPainelUploadUI() {
    const total = fotosChecklistStack.length;
    const $contador = $('#contador-fotos-premium');
    
    $contador.text(`${total} / 4 Imagens`);

    if (total < 4) {
        $contador.css({'color':'#ef4444', 'background':'#fef2f2', 'border-color':'#fca5a5'});
        $('#trigger-upload-area-premium').removeClass('upload-bloqueado upload-area-disabled');
        $('#icon-camera-box-ui').css('background', '#4f46e5');
        $('#label-upload-title-ui').text('Anexar Imagem Requerida').css('color', '#0f172a');
        $('#label-upload-subtitle-ui').text('O sistema exige exatamente 4 fotos (Câmera ou Galeria)');
    } else {
        $contador.css({'color':'#166534', 'background':'#f0fdf4', 'border-color':'#bbf7d0'}).text('Concluído (4 / 4)');
        $('#trigger-upload-area-premium').addClass('upload-bloqueado upload-area-disabled');
        $('#icon-camera-box-ui').css('background', '#64748b');
        $('#label-upload-title-ui').text('Limite de fotos atingido').css('color', '#64748b');
        $('#label-upload-subtitle-ui').text('As 4 fotos obrigatórias foram salvas na memória');
    }

    verificarLiberacaoBotaoSalvar();
}

function verificarLiberacaoBotaoSalvar() {
    const totalFotos = fotosChecklistStack.length;
    
    registrarLog('Checando Liberação do Botão', { total_fotos: totalFotos });

    // REGRA DE NEGÓCIO: O botão "Finalizar Checklist" aparece assim que todas as 4 imagens estiverem incluídas
    if (totalFotos === 4) {
        registrarLog('Critério Satisfeito', 'Exibindo botão de envio para o motorista.');
        $('#btn-salvar-checklist').removeClass('d-none animate__fadeOut').addClass('animate__animated animate__fadeIn');
    } else {
        $('#btn-salvar-checklist').addClass('d-none');
    }
}
// ==========================================================================================================================
// ############################ INTERCEPTAÇÃO DO SUBMIT DO FORMULÁRIO (ENVIO DIRETO) #######################################
// ==========================================================================================================================
$('body').on('submit', '#form-cadastrar-carga-veiculo', function(e) {
    e.preventDefault();

    const combustivelMarcado = $('input[name="combustivel"]:checked').val();

    if (!combustivelMarcado) {
        registrarLog('Validação Falhou', 'Tentativa de envio sem selecionar o combustível.');
        
        Swal.fire({
            icon: 'warning',
            title: 'Nível de Combustível Requerido',
            text: 'Por favor, selecione o nível corrente de combustível da viatura antes de finalizar o procedimento.',
            confirmButtonColor: '#4f46e5'
        });
        return false;
    }

    if (fotosChecklistStack.length !== 4) {
        Swal.fire('Imagens Ausentes', 'O sistema exige exatamente 4 fotos comprimidas para protocolar a carga.', 'warning');
        return false;
    }

    const formDataEnvioDireto = new FormData(this);

    fotosChecklistStack.forEach((item, index) => {
        formDataEnvioDireto.append('fotos_checklist[]', item.blob, `vistoria_reduzida_${index}_${Date.now()}.jpg`);
    });

    registrarLog('Disparando Pacote Consolidado', { combustivel: combustivelMarcado, fotos: fotosChecklistStack.length });

    $('#cadCargaVeiculoModal').modal('hide');
    
    Swal.fire({
        title: 'Transmitindo dados compactados...',
        text: 'Gravando conformidades e mídias diretamente no banco de dados.',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => { Swal.showLoading(); }
    });

    axios.post(`${url}?salvar-carga-veiculo-direto=1`, formDataEnvioDireto, {
        headers: { 'Content-Type': 'multipart/form-data' }
    }).then(respostaServer => {
        if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
        
        const res = respostaServer.data;
        if (res.success) {
            Swal.fire({ 
                icon: 'success', 
                title: 'Checklist Registrado!', 
                text: res.message, 
                confirmButtonColor: '#22c55e' 
            }).then(() => {
                if (typeof lista === 'function') lista();
            });
        } else {
            Swal.fire('Atenção', res.message, 'warning');
        }
    }).catch(err => {
        if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
        console.error('[Erro Crítico ao Salvar Checklist]', err);
        Swal.fire('Erro Técnico', 'Não foi possível estabelecer contato com a base operacional para salvar a carga.', 'error');
    });
});

//=========================================================================================================================================================
// Demais funções nativas do seu código (Visualização, Exclusão de Avarias, Dropzones Extras...)
// Foram mantidas integralmente e exatamente como você construiu, preservando as Regras de Negócio e a Base Front-end.

$('body').on('click','.delete-carga',function(){
  let id_km = $(this).data('id')
  Swal.fire({
      title: "Excluir Passagem do Veículo?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "SIM"
    }).then((result) => {
      if (result.isConfirmed) {
        loading()
        axios.get(url+`?delete-passagem-carga&id=${id_km}`)
             .then(resp =>{console.log(resp.data)
                Swal.close()
                message('success','Passagem de Carga Excluída!')
                setTimeout(() => {
                  visualDetalheVeiculo(resp.data)
                }, 1600);                
             })      
      }
    });
})

function openCheckListDriver(id_km,id_missao_motorista){
  loading()

  axios.get(url+`?verificar-sinistro-veiculo&id=${id_missao_motorista}&id_km=${id_km}`)
      .then(resp =>{
        Swal.close()
        $('#cad-idkm-foto').val(id_km)
        $('#cad-idkm-checklist').val(id_km)
        $('#cad_id_missao_motorista').val(id_missao_motorista)
        $('#cadCargaVeiculoModal').modal('show')
        resp.data != '' ? $('#lista-sinistro').html(`<label>Sinistro Relatado</label>
                            <textarea class="form-control" rows="3" disabled>${resp.data}</textarea>`) : ''
      })
}

$('body').on('click','.btn-carguear',function(){
    let id_missao_motorista = $(this).data('id')
    let id_km = $(this).data('id_km')
    openCheckListDriver(id_km,id_missao_motorista)
})

function visualizacaoFotoModalCheckList(id_km){
  axios.get(url+`?visualizacao-foto-modal-checklist&id=${id_km}`)
       .then(resp =>{
         if(resp.data.lista != ''){
            $('#cad-file-foto').prop('disabled',true)
            $('#btn-salvar-checklist').removeClass('d-none')
         }
          $('.visual-foto-checklist').html(resp.data.lista)
          $('#cad-cont-foto').val(resp.data.cont)
       })
}

function visualDetalheVeiculo(id_missao_motorista){  
  axios.get(url + `?visualizar-detalhes=1&id=${id_missao_motorista}`)
       .then(resp => {
          if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
          
          const data = resp.data;
          $('#visualizacaoCargaVeiculoMissaoModal').modal('show');
          $('#detalhe-veiculo').html(data.visual);          
          $('#id_km_veiculo_problema').val(data.id_km_veiculo);          
          $('#link-collapse-avaria').attr('data-id_veiculo', data.id_veiculo);
          $('#link-collapse-avaria').attr('data-id_deslocamento', data.id_deslocamento);
          
          if (data.detalhes_problema !== '') {
              $('textarea[name="report_problem_car"]').val(data.detalhes_problema).prop('disabled', true);
              $('#btn-cad-avaria').prop('disabled', true).addClass('d-none');
              $('#foto-avaria').parent().addClass('d-none'); 
              $('#img-avaria').html(data.foto_avaria); 
          } else {
              $('textarea[name="report_problem_car"]').val('').prop('disabled', false);
              $('#btn-cad-avaria').prop('disabled', false).removeClass('d-none');
              $('#foto-avaria').parent().removeClass('d-none');
              $('#img-avaria').html(''); 
          } 
       })
       .catch(err => {
           if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
           console.error('[Erro Crítico ao Visualizar Dossiê]', err);
           Swal.fire('Falha de Leitura', 'Não foi possível ler as especificações desta viatura.', 'error');
       });
}

$('body').on('click', '.btn-visual', function(e){
  e.preventDefault();
  let id_missao_motorista = $(this).data('id') || $(this).attr('data-id');
  
  loading();
  $('#detalhe-veiculo').empty();
  visualDetalheVeiculo(id_missao_motorista);
});

    $('body').on('click', '.dropzone-trigger-saas', function(e) {
        e.preventDefault();
        const inputId = $(this).attr('data-click-input');
        $(`#${inputId}`).click();
    });
    
    const inputsIdList = ['cnh-sinistro', 'ocorrencia-sinistro', 'ficha-sinistro', 'foto-veiculo'];
    inputsIdList.forEach(id => {
        $('body').on('click', `#${id}`, function(e) { e.stopPropagation(); });
    });

    const configVisual = {
        'cnh-sinistro': 'link-cnh',
        'ocorrencia-sinistro': 'link-ocorrencia',
        'ficha-sinistro': 'img-ficha',
        'foto-veiculo': 'img-veiculo'
    };

    inputsIdList.forEach(id => {
        $('body').on('change', `#${id}`, function() {
            const arquivo = this.files[0];
            const targetContainerId = configVisual[id];
            const $boxPreview = $(`#${targetContainerId}`);
            
            $boxPreview.empty(); 

            if (arquivo) {
                const tamanhoKB = (arquivo.size / 1024).toFixed(1);
                const isPDF = arquivo.type === 'application/pdf' || arquivo.name.toLowerCase().endsWith('.pdf');
                
                let markupPreview = '';
                if (isPDF) {
                    markupPreview = `<div class="preview-sinistro-pdf-icon"><i class="fas fa-file-pdf"></i></div>`;
                } else {
                    const urlBlob = URL.createObjectURL(arquivo);
                    markupPreview = `<img src="${urlBlob}">`;
                }

                $boxPreview.html(`
                    <div class="preview-sinistro-box animate__animated animate__fadeInUp" id="card-preview-item-${id}">
                        <button type="button" class="btn-x-delete-saas" data-reset-input="${id}" data-target-box="${targetContainerId}">
                            <i class="fas fa-times"></i>
                        </button>
                        ${markupPreview}
                    </div>
                `);

                const $trigger = $(`[data-click-input="${id}"]`);
                $trigger.css('border-color', '#22c55e');
                $trigger.find('.title-label').text('Documento Carregado!').css('color', '#166534');
                $trigger.find('.sub-label').text(`${arquivo.name} (${tamanhoKB} KB)`).css('color', '#15803d');
            }
        });
    });

    $('body').on('click', '.btn-x-delete-saas', function(e) {
        e.preventDefault(); e.stopPropagation();

        const inputId = $(this).attr('data-reset-input');
        const boxId = $(this).attr('data-target-box');

        $(`#card-preview-item-${inputId}`).remove();
        $(`#${inputId}`).val('');

        const $trigger = $(`[data-click-input="${inputId}"]`);
        $trigger.css('border-color', '#cbd5e1');
        $trigger.find('.title-label').text(inputId === 'foto-veiculo' || inputId === 'ficha-sinistro' ? 'Fotografar Documento' : 'Selecionar Arquivo').css('color', '#0f172a');
        $trigger.find('.sub-label').text('Toque para carregar mídia').css('color', '#94a3b8');
        $(`#${boxId}`).empty();
    });
  
$('body').on('click', '#trigger-upload-avaria-pro', function(e) {
    e.preventDefault();
    $('#foto-avaria').click();
});

$('body').on('click', '#foto-avaria', function(e) {
    e.stopPropagation();
});

$('body').on('change', '#foto-avaria', function() {
    const fileTarget = this.files[0];
    const $previewContainer = $('#img-avaria');
    
    $previewContainer.empty();
    
    if (fileTarget) {
        const tamanhoKbytes = (fileTarget.size / 1024).toFixed(1);
        const urlPreviewLocal = URL.createObjectURL(fileTarget);
        
        $previewContainer.html(`
            <div class="photo-card-item animate__animated animate__fadeInUp" id="wrapper-avaria-preview" style="position: relative; border-radius: 12px; overflow: hidden; border: 1px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.03); grid-column: span 2;">
                <button type="button" class="photo-delete-btn" id="btn-remover-avaria-local" style="position: absolute; top: 6px; right: 6px; background: rgba(239, 68, 68, 0.9); color: #fff; border: none; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; transition: all 0.2s; z-index: 10;" title="Remover Imagem">
                    <i class="fas fa-times"></i>
                </button>
                <img src="${urlPreviewLocal}" style="width: 100%; height: 110px; object-fit: cover; display: block;">
            </div>
        `);
        
        $('#trigger-upload-avaria-pro').css('border-color', '#22c55e');
        $('#label-avaria-title-ui').text('Imagem de avaria carregada!').css('color', '#166534');
        $('#label-avaria-subtitle-ui').html(`<i class="fas fa-file-image"></i> ${fileTarget.name} (${tamanhoKbytes} KB)`).css('color', '#15803d');
        
        registrarLog('Evidência de Avaria Injetada na View', { nome: fileTarget.name });
    } else {
        resetarInterfaceUploadAvaria();
    }
});

$('body').on('click', '#btn-remover-avaria-local', function(e) {
    e.preventDefault();
    e.stopPropagation(); 

    registrarLog('Gatilho "X" Acionado', 'Limpando arquivo e resetando memória do input.');

    $('#wrapper-avaria-preview').addClass('animate__animated animate__fadeOutDown').one('animationend', function() {
        $(this).remove();
    });

    $('#foto-avaria').val('');
    resetarInterfaceUploadAvaria();
});

function resetarInterfaceUploadAvaria() {
    $('#trigger-upload-avaria-pro').css('border-color', '#cbd5e1');
    $('#label-avaria-title-ui').text('Fotografar Dano / Lataria').css('color', '#0f172a');
    $('#label-avaria-subtitle-ui').text('Toque para abrir a Câmera ou Galeria do aparelho').css('color', '#64748b');
    $('#img-avaria').empty();
}

$('body').on('click','.btn-delete-carguear',function(){
  let id_check_list = $(this).data('id')
  loading()

    Swal.fire({
      title: "Tem certeza que deseja EXCLUIR?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "SIM, Convicto!"
    }).then((result) => {
      if (result.isConfirmed) {
        axios.get(url+`?delete-check-list&id=${id_check_list}`)
             .then(resp =>{
                Swal.close()
                message('success','Excluído com sucesso!')
                setTimeout(() => {
                    window.location.reload()
                }, 1800);
              })
        }
    });
})

let timeoutBuscaMotorista = null;

$('body').on('click', '.btn-passar-carga', function(e) {
    e.preventDefault();

    const idKm = parseInt($(this).attr('data-id-km'));
    const idVeiculo = parseInt($(this).attr('data-id-veiculo'));
    const idDeslocamento = parseInt($(this).attr('data-id-deslocamento'));
    const id_missao_motorista = parseInt($(this).attr('data-id-missao')); 
    
    $('#visualizacaoCargaVeiculoMissaoModal').modal('hide');

    const htmlFormPassagem = `
    <div style="font-family:system-ui, -apple-system, sans-serif; text-align:left; width:100%; overflow-x:hidden;">                
        <form id="form-transferencia-carga-pro" autocomplete="off">
            <div style="margin-bottom:16px;">
                <label style="font-size:11px; font-weight:800; color:#4f46e5; text-transform:uppercase; letter-spacing:0.5px; display:block; margin-bottom:6px;">Quilometragem Final (KM) <span class="text-danger">*</span></label>
                <input type="number" id="input-km-final-passagem" class="form-control" placeholder="Ex: 14520" style="height:46px; border-radius:10px; border:1px solid #cbd5e1; font-size:14px; font-weight:600; padding-left:14px; width:100%;">
            </div>

            <div style="margin-bottom:5px; position:relative;">
                <label style="font-size:11px; font-weight:800; color:#4f46e5; text-transform:uppercase; letter-spacing:0.5px; display:block; margin-bottom:6px;">Selecionar Motorista Recebedor <span class="text-danger">*</span></label>
                <div id="wrapper-busca-motorista" style="display:flex; align-items:center; background:#f8fafc; border:1px solid #cbd5e1; border-radius:10px; padding:0 14px; transition: all 0.2s;">
                    <i class="fas fa-user-check text-muted me-2" style="margin-right:6px;"></i>
                    <input type="text" id="pesquisa-motorista-passar-carga" placeholder="Digite o nome ou matrícula militar..." style="width:100%; height:44px; border:none; background:transparent; font-size:13.5px; font-weight:600; color:#0f172a; outline:none;">
                </div>
                
                <input type="hidden" id="selected-driver-id-value" value="">

                <div id="lista-pesquisa-motorista-dropdown" style="display:none; position:absolute; top:74px; left:0; right:0; background:#ffffff; border:1px solid #cbd5e1; border-top:none; border-radius:0 0 12px 12px; box-shadow:0 12px 30px rgba(15, 23, 42, 0.18); max-height:190px; overflow-y:auto; z-index:9999; padding:6px; box-sizing:border-box;">
                </div>
            </div>
        </form>
    </div>`;

    Swal.fire({
        title: '<div style="display:flex; align-items:center; gap:10px; font-size:17px; font-weight:800; color:#0f172a;"><i class="fas fa-exchange-alt" style="color:#4f46e5;"></i> Solicitar Passagem de Carga</div>',
        html: htmlFormPassagem,
        width: '500px',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="fas fa-paper-plane mr-1"></i>Passar Carga',
        cancelButtonText: 'Voltar',
        reverseButtons: true,
        allowOutsideClick: false,
        customClass: { popup: 'rounded-4 shadow-lg p-3', htmlContainer: 'm-0 p-0 mt-2' },
        didOpen: () => {
            
            const $inputBusca = $('#pesquisa-motorista-passar-carga');
            const $dropdown = $('#lista-pesquisa-motorista-dropdown');
            const $wrapper = $('#wrapper-busca-motorista');
            let timeoutBuscaMotorista;

            $inputBusca.on('input', function() {
                const termo = $(this).val();
                
                $dropdown.hide().empty();
                $wrapper.css({'border-radius': '10px', 'border-color': '#cbd5e1', 'background': '#f8fafc'});
                $('#selected-driver-id-value').val(''); 

                clearTimeout(timeoutBuscaMotorista);
                if (termo.trim().length < 2) return;

                $wrapper.css({'border-color': '#4f46e5'});
                $dropdown.html('<div style="padding:14px; font-size:12px; color:#64748b; text-align:center; font-weight:600;"><i class="fas fa-spinner fa-spin text-primary" style="margin-right:6px;"></i> Pesquisando na base de efetivos...</div>').show();

                timeoutBuscaMotorista = setTimeout(() => {
                    axios.get(`${url}?pesquisa-motorista-passagem-carga=1&pesquisa=${encodeURIComponent(termo)}`)
                        .then(resp => {
                            const res = resp.data;
                            $dropdown.empty();

                            if (res.success && res.motoristas.length > 0) {
                                // Modernização do wrapper com foco em UI premium (sombras e bordas refinadas)
                                $wrapper.css({
                                    'border-radius': '8px 8px 0 0', // Bordas ajustadas para conectar perfeitamente com o dropdown
                                    'border-color': '#4f46e5', 
                                    'background': '#ffffff',
                                    'box-shadow': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)'
                                });

                                // Instrução de usabilidade renderizada condicionalmente se houver muitos motoristas
                                let avisoRolagem = res.motoristas.length > 3 
                                    ? `<div style="background: #eef2ff; color: #4338ca; padding: 8px 12px; border-radius: 6px; font-size: 11.5px; margin: 0 10px 8px 10px; display: flex; align-items: center; gap: 8px; font-weight: 600; border: 1px solid #e0e7ff;">
                                        <i class="fas fa-arrows-alt-v fa-fw"></i> Role a lista para ver todas as opções disponíveis
                                    </div>` 
                                    : '';

                                // Header sticky (fixo no topo) - Removido o border-radius no topo para colar no input
                                let htmlItems = `
                                    
                                    ${avisoRolagem}
                                    <div style="padding: 0 10px 10px 10px;">
                                `;
                                
                                // Nomenclatura ajustada para 'motorista' visando clareza (Linguagem Ubíqua)
                                res.motoristas.forEach(motorista => {
                                    htmlItems += `
                                        <div class="item-driver-selectable" data-id="${motorista.id}" data-full-name="${motorista.nome_completo}" style="padding: 12px 14px; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #0f172a; background: #ffffff; border: 1px solid #e2e8f0; cursor: pointer; transition: all 0.2s ease-in-out; margin-bottom: 6px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                            <span style="display: flex; align-items: center; gap: 10px;">
                                                <span style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; background: #f0fdf4; border-radius: 50%; color: #16a34a;">
                                                    <i class="fas fa-user" style="font-size: 11px;"></i>
                                                </span>
                                                ${motorista.nome_completo}
                                            </span>
                                            <small style="font-size: 10.5px; background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;">
                                                Disponível
                                            </small>
                                        </div>`;
                                });

                                htmlItems += `</div>`;

                                // Aplicação de momentum scrolling e correção do gap visual entre input e dropdown
                                $dropdown.css({
                                    'max-height': '240px',
                                    'overflow-y': 'auto',
                                    '-webkit-overflow-scrolling': 'touch', // Crucial para rolagem suave no iOS
                                    'border-radius': '0 0 8px 8px',
                                    'box-shadow': '0 10px 15px -3px rgba(0, 0, 0, 0.1)',
                                    'background': '#f8fafc',
                                    'position': 'relative',
                                    'margin-top': '-85px', // Elimina o grande espaço branco (gap) visto na imagem
                                    'border-top': '1px solid #e2e8f0', // Linha de divisão sutil com o input
                                    'z-index': '9' // Fica um nível abaixo do wrapper para um encaixe de borda perfeito
                                }).html(htmlItems).show();

                            } else {
                                // Feedback visual moderno para erro/ausência
                                $wrapper.css({
                                    'border-radius': '8px 8px 0 0', 
                                    'border-color': '#ef4444',
                                    'background': '#fff'
                                });
                                
                                $dropdown.css({
                                    'border-radius': '0 0 8px 8px',
                                    'box-shadow': '0 10px 15px -3px rgba(0, 0, 0, 0.1)',
                                    'background': '#fef2f2',
                                    'margin-top': '-4px',
                                    'border-top': '1px solid #fca5a5',
                                    'position': 'relative',
                                    'z-index': '9'
                                }).html(`
                                    <div style="padding: 20px 14px; font-size: 13px; color: #991b1b; text-align: center; font-weight: 600;">
                                        <i class="fas fa-user-times fa-lg" style="margin-bottom: 10px; display: block; opacity: 0.8;"></i> 
                                        Nenhum motorista liberado localizado.
                                    </div>
                                `).show();
                            }

                            /* if (res.success && res.motoristas.length > 0) {
                                $wrapper.css({'border-radius': '10px 10px 0 0', 'border-color': '#4f46e5', 'background': '#fff'});

                                let htmlItems = `<div style="padding: 4px 12px 6px 12px; font-size: 10.5px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #f1f5f9; margin-bottom: 4px;"><i class="fas fa-list"></i> Sugestões encontradas (Toque para selecionar)</div>`;
                                
                                res.motoristas.forEach(m => {
                                    //if (m.disponivel) {
                                        htmlItems += `
                                        <div class="item-driver-selectable" data-id="${m.id}" data-full-name="${m.nome_completo}" style="padding:10px 12px; border-radius:8px; font-size:13px; font-weight:700; color:#1e293b; cursor:pointer; transition:all 0.15s; margin-bottom:2px; display:flex; align-items:center; justify-content:between;">
                                            <span style="display:flex; align-items:center; gap:8px;"><i class="fas fa-user-check text-success" style="font-size:12px;"></i> ${m.nome_completo}</span>
                                            <small style="font-size:10px; background:#e2f8e9; color:#15803d; padding:2px 6px; border-radius:4px; font-weight:800; text-transform:uppercase;">Disponível</small>
                                        </div>`;
                                    } else {
                                        htmlItems += `
                                        <div style="padding:10px 12px; border-radius:8px; font-size:13px; color:#94a3b8; background:#f8fafc; margin-bottom:3px; cursor:not-allowed; border:1px dashed #e2e8f0;">
                                            <span style="font-weight:700; color:#cbd5e1; display:block;"><i class="fas fa-user-slash text-muted" style="margin-right:6px;"></i>${m.nome_completo}</span>
                                            <small style="color:#f59e0b; font-weight:700; display:block; margin-top:2px; font-size:11px;"><i class="fas fa-ban"></i> Indisponível: Possui carga em aberto</small>
                                        </div>`;
                                    }
                                });

                                $dropdown.html(htmlItems).show();
                            } else {
                                $wrapper.css({'border-radius': '10px 10px 0 0', 'border-color': '#ef4444'});
                                $dropdown.html('<div style="padding:14px; font-size:12.5px; color:#94a3b8; text-align:center; font-weight:600;"><i class="fas fa-user-times text-danger" style="margin-right:6px;"></i> Nenhum motorista liberado localizado.</div>').show();
                            } */
                        });
                }, 350); 
            });

            $dropdown.on('click', '.item-driver-selectable', function(e) {
                e.preventDefault();
                const motoristaId = $(this).attr('data-id');
                const nomeCompleto = $(this).attr('data-full-name');

                $('#selected-driver-id-value').val(motoristaId);
                $inputBusca.val(nomeCompleto).css({'color': '#4f46e5'});
                $wrapper.css({'border-radius': '10px', 'border-color': '#22c55e', 'background': '#f5f3ff'});
                $dropdown.hide().empty();
            });

            $(document).on('click.fecharDropdownCarga', function(e) {
                if (!$(e.target).closest('#form-transferencia-carga-pro').length) {
                    $dropdown.hide();
                    if ($('#selected-driver-id-value').val() == '') {
                        $wrapper.css({'border-radius': '10px', 'border-color': '#cbd5e1', 'background': '#f8fafc'});
                    } else {
                        $wrapper.css({'border-radius': '10px', 'border-color': '#22c55e'});
                    }
                }
            });

            $('<style>')
                .prop('type', 'text/css')
                .html(`
                    .item-driver-selectable:hover { background: #4f46e5 !important; color: #ffffff !important; padding-left: 16px !important; }
                    .item-driver-selectable:hover small { background: rgba(255,255,255,0.2) !important; color: #ffffff !important; }
                    #lista-pesquisa-motorista-dropdown::-webkit-scrollbar { width: 6px; }
                    #lista-pesquisa-motorista-dropdown::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 0 0 12px 0; }
                    #lista-pesquisa-motorista-dropdown::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
                `)
                .appendTo('head');
        },
        willClose: () => {
            $(document).off('click.fecharDropdownCarga');
        },
        preConfirm: () => {
            const kmFinal = parseInt($('#input-km-final-passagem').val());
            const idRecebedor = $('#selected-driver-id-value').val();

            if (!kmFinal || kmFinal <= 0) {
                Swal.showValidationMessage('Informe o hodômetro (KM Final) válido do encerramento do turno.');
                return false;
            }

            if (!idRecebedor) {
                Swal.showValidationMessage('Selecione obrigatoriamente um motorista da lista de sugestões.');
                return false;
            }

            return {
                id_km_veiculo: idKm,
                km_final: kmFinal,
                id_efetivo_recebendo: parseInt(idRecebedor)
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            
            Swal.fire({
                title: 'Processando repasse...',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => { Swal.showLoading(); }
            });

            axios.post(`${url}?efetivar-passagem-carga=1`, result.value)
                .then(resp => {
                    Swal.close();
                    const r = resp.data;
                    if (r.success) {
                        Swal.fire({ icon: 'success', title: 'Sucesso!', text: r.message, confirmButtonColor: '#22c55e' })
                        .then(() => {
                            if (typeof visualDetalheVeiculo === 'function') visualDetalheVeiculo(id_missao_motorista);
                        });
                    } else {
                        Swal.fire('Atenção', r.message, 'warning');
                    }
                })
                .catch(err => {
                    Swal.close();
                    console.error('[Repasse Carga Error]', err);
                    Swal.fire('Erro', 'Não foi possível completar o trâmite de passagem.', 'error');
                });
        }
    });
});

function listaMotoristaPassagemCarga(nome){
  loading()
  axios.get(url+`?pesquisa-motorista-passagem-carga&pesquisa=${nome}`)
       .then(resp =>{
         Swal.close()
         $('#lista-pesquisa-motorista').html(resp.data)
         $('.link-escolha-motorista').on('click',function(){
           let id_efetivo =  $(this).data('id')
           let nome = $(this).text()
           $('#pesquisa-motorista-passar-carga').val(nome)
           $('#value_id_efetivo').val(id_efetivo)
           $('#lista-pesquisa-motorista').addClass('d-none')           
         })
       })
}

$('#form-passar-carga').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-passar-carga',1)

  axios.post(url,form)
       .then(resp =>{
          Swal.close()          
          message('success','Veículo Aguardando ser Cargueado',3000)
          $(this)[0].reset()
          setTimeout(() => {
            window.location.reload()
          }, 1800);
       })
})

$('#link-collapse-avaria').on('click',function(){
  $(this).addClass('d-none')
})

$('body').on('click','.link-show-anexos',function(){
  let link_anexo = $(this).data('arquivo')
  let id_km_veiculo = $(this).data('id_km')

  window.open(`app/carga_veiculo/documentos/${id_km_veiculo}/${link_anexo}`,'_blank','popup')
})

$('a.link-sinistro-pdf').on('mouseover',function(){
  $(this).addClass('active')
})

$('a.link-sinistro-pdf').on('mouseout',function(){
  $(this).removeClass('active')
})

$('a.link-sinistro-pdf').on('click',function(e){
   e.preventDefault()
  let href = $(this).attr('href')
  window.open(`mobile/pdf/${href}`,'_blank','popup')
})

$('body').on('click','.btn-edit-anexos',async function(){
   let id_sinistro = $(this).data('id')
   let anexo = $(this).data('anexo')  
   
   const { value: file } = await Swal.fire({
    title: "Selecione o Arquivo",
    input: "file",
    inputAttributes: {
      "accept": "image/*,application/pdf"
    }
  });
  if (file) {
    loading()
    
    const form = new FormData()
        form.append('form-edit-anexos-sinistro',1)
        form.append('id',id_sinistro)
        form.append('anexo',anexo)
        form.append('arquivo',file)

    axios.post(url,form)
        .then(resp =>{console.log(resp.data)
          Swal.close()
          location.reload()
        })
  }
})

$('body').on('click', '.upload-zone-trigger', function(e) {
    e.preventDefault();
    const inputId = $(this).attr('data-trigger-for');
    $(`#${inputId}`).click();
});

['cnh-sinistro', 'ocorrencia-sinistro', 'ficha-sinistro', 'foto-veiculo'].forEach(id => {
    $('body').on('click', `#${id}`, function(e) { e.stopPropagation(); });
});

$('body').on('click','.btn-problema-veiculo',function(){
    let id_veiculo = $(this).data('id_veiculo')
    let id_km = $(this).data('id_km')
    let id_missao_motorista = $(this).data('id_mm')
    
    $('#link-cnh').html('')
    $('#link-ocorrencia').html('')
    $('#img-ficha').html('')
    $('#img-veiculo').html('')
    $('#form-descricao-problema')[0].reset();
    
    $('#cadDescricaoProblemaVeiculoModal').modal('show')

    $('#id_veiculo_sinistro').val(id_veiculo)
    $('#id_km_sinistro').val(id_km)
    $('#id_missao_motorista').val(id_missao_motorista)
})

$('#cnh-sinistro').on('change',function(){
    if(!this.files[0]) return;
    loading()

    let file_ext = $(this).val().split('.').pop().toLowerCase()
    let allowed_ext = ['jpg','jpeg','png','pdf']
    let file_size = this.files[0].size

    if(allowed_ext.includes(file_ext)){
        if(file_size <= 8000000){
            if(typeof Swal !== 'undefined' && Swal.close) Swal.close()
            $('#link-cnh').html(`
                <div style="display: flex; align-items: center; justify-content: space-between; background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px 14px; border-radius: 10px; margin-top: 8px; box-sizing: border-box; width: 100%;">
                    <span style="font-size: 13px; font-weight: 700; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 85%; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-file-alt text-primary" style="font-size: 14px;"></i> ${this.files[0].name}
                    </span>
                    <a href="#" class="btn-del-cnh" style="color: #dc2626 !important; font-size: 14px; text-decoration: none !important;">
                        <i class="fas fa-times-circle"></i>
                    </a>
                </div>`)
        }else{
            if(typeof Swal !== 'undefined' && Swal.close) Swal.close()
            $('#link-cnh').html('')
            message('error','Escolha uma imagem até 8 MB de tamanho')      
        }
    }else{
        if(typeof Swal !== 'undefined' && Swal.close) Swal.close()
        $('#link-cnh').html('')
        $('#cnh-sinistro').val('')
        message('error','Arquivo Inválido!')
    }
})

$('body').on('click','.btn-del-cnh',function(e){
    e.preventDefault();
    Swal.fire({ title: "Deseja Deletar o Arquivo?", icon: "warning", showCancelButton: true, confirmButtonColor: "#3085d6", cancelButtonColor: "#d33", confirmButtonText: "SIM!" }).then((result) => {
        if (result.isConfirmed) { $('#cnh-sinistro').val(''); $('#link-cnh').html(''); }
    });
})

$('#ocorrencia-sinistro').on('change',function(){
    if(!this.files[0]) return;
    loading()

    let file_ext = $(this).val().split('.').pop().toLowerCase()
    let allowed_ext = ['jpg','jpeg','png','pdf']
    let file_size = this.files[0].size

    if(allowed_ext.includes(file_ext)){
        if(file_size <= 8000000){
            if(typeof Swal !== 'undefined' && Swal.close) Swal.close()
            $('#link-ocorrencia').html(`
                <div style="display: flex; align-items: center; justify-content: space-between; background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px 14px; border-radius: 10px; margin-top: 8px; box-sizing: border-box; width: 100%;">
                    <span style="font-size: 13px; font-weight: 700; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 85%; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-file-invoice text-info" style="font-size: 14px;"></i> ${this.files[0].name}
                    </span>
                    <a href="#" class="btn-del-ocorrencia" style="color: #dc2626 !important; font-size: 14px; text-decoration: none !important;">
                        <i class="fas fa-times-circle"></i>
                    </a>
                </div>`)
        }else{
            if(typeof Swal !== 'undefined' && Swal.close) Swal.close()
            $('#link-ocorrencia').html('')
            message('error','Escolha uma imagem até 8 MB de tamanho')
        }
    }else{
        if(typeof Swal !== 'undefined' && Swal.close) Swal.close()
        $('#link-ocorrencia').html('')
        $('#ocorrencia-sinistro').val('')
        message('error','Arquivo Inválido!')
    }
})

$('body').on('click','.btn-del-ocorrencia',function(e){
    e.preventDefault();
    Swal.fire({ title: "Deseja Deletar o Arquivo?", icon: "warning", showCancelButton: true, confirmButtonColor: "#3085d6", cancelButtonColor: "#d33", confirmButtonText: "SIM!" }).then((result) => {
        if (result.isConfirmed) { $('#ocorrencia-sinistro').val(''); $('#link-ocorrencia').html(''); }
    });
})

$('#ficha-sinistro').on('change', function() {
    if (!this.files[0]) return;
    loading();
    let file_ext = $(this).val().split('.').pop().toLowerCase();
    let allowed_ext = ['jpg', 'jpeg', 'png'];
    let file_size = this.files[0].size;

    if (allowed_ext.includes(file_ext)) {
        if (file_size <= 8000000) {
            let urlBlob = window.URL.createObjectURL(this.files[0]);
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            $('#img-ficha').html(`
                <div class="preview-image-card" style="position: relative; display: inline-block; margin-top: 6px; padding: 2px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; width: 64px !important; height: 49px !important; box-sizing: border-box;">
                    <button type="button" class="btn-del-foto btn-del-floating" style="position: absolute; top: -6px; right: -6px; background: #dc2626; color: #fff !important; border: none; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.15);"><i class="fas fa-times"></i></button>
                    <img src="${urlBlob}" style="width: 60px !important; height: 45px !important; object-fit: cover !important; display: block !important; border-radius: 4px; max-width: none !important;">
                </div>`);
        } else {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            $('#img-veiculo').empty(); $(this).val('');
            message('error', 'Escolha uma imagem até 8 MB de tamanho');      
        }
    } else {
        if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
        $('#img-veiculo').empty(); $(this).val('');
        message('error', 'Imagem da Avaria Inválida!');
    }
});

$('body').on('click','.btn-del-ficha',function(e){
    e.preventDefault();
    Swal.fire({ title: "Deseja Deletar a IMAGEM?", icon: "warning", showCancelButton: true, confirmButtonColor: "#3085d6", cancelButtonColor: "#d33", confirmButtonText: "SIM!" }).then((result) => {
        if (result.isConfirmed) { $('#ficha-sinistro').val(''); $('#img-ficha').html(''); }
    });
})

$('#foto-veiculo').on('change', function() {
    if (!this.files[0]) return;
    loading();
    let file_ext = $(this).val().split('.').pop().toLowerCase();
    let allowed_ext = ['jpg', 'jpeg', 'png'];
    let file_size = this.files[0].size;

    if (allowed_ext.includes(file_ext)) {
        if (file_size <= 8000000) {
            let urlBlob = window.URL.createObjectURL(this.files[0]);
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            $('#img-veiculo').html(`
                <div class="preview-image-card" style="position: relative; display: inline-block; margin-top: 6px; padding: 2px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; width: 64px !important; height: 49px !important; box-sizing: border-box;">
                    <button type="button" class="btn-del-foto btn-del-floating" style="position: absolute; top: -6px; right: -6px; background: #dc2626; color: #fff !important; border: none; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.15);"><i class="fas fa-times"></i></button>
                    <img src="${urlBlob}" style="width: 60px !important; height: 45px !important; object-fit: cover !important; display: block !important; border-radius: 4px; max-width: none !important;">
                </div>`);
        } else {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            $('#img-veiculo').empty(); $(this).val('');
            message('error', 'Escolha uma imagem até 8 MB de tamanho');      
        }
    } else {
        if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
        $('#img-veiculo').empty(); $(this).val('');
        message('error', 'Imagem da Avaria Inválida!');
    }
});

$('body').on('click','.btn-del-foto',function(e){
    e.preventDefault();
    Swal.fire({ title: "Deseja Deletar a IMAGEM?", icon: "warning", showCancelButton: true, confirmButtonColor: "#3085d6", cancelButtonColor: "#d33", confirmButtonText: "SIM!" }).then((result) => {
        if (result.isConfirmed) { $('#foto-veiculo').val(''); $('#img-veiculo').html(''); }
    });
})

$('#form-descricao-problema').on('submit', function(e) {
    e.preventDefault();
    loading(); 

    const form = new FormData(this);
    form.append('form-descricao-problema', 1);

    axios.post(url, form)
        .then(resp => {
            console.log("[DEBUG CMG] Retorno do servidor:", resp.data);
            
            if (typeof Swal !== 'undefined' && Swal.close) {
                Swal.close();
            }

            if (resp.data && !isNaN(resp.data)) {
                
                message('success', 'Ocorrência enviada com sucesso!');
                
                $('#cadDescricaoProblemaVeiculoModal').modal('hide');
                
                $('#form-descricao-problema')[0].reset();
                
                $('#link-cnh').empty();
                $('#link-ocorrencia').empty();
                $('#img-ficha').empty();
                $('#img-veiculo').empty();

                if (typeof visualDetalheVeiculo === 'function') {
                    visualDetalheVeiculo(resp.data);
                }
                
            } else {
                message('error', 'Ocorreu um erro interno ao registrar os dados no servidor.');
            }
        })
        .catch(err => {
            if (typeof Swal !== 'undefined' && Swal.close) {
                Swal.close();
            }
            console.error('[Exceção Crítica Axios Sinistro]', err);
            message('error', 'Falha de rede ou tamanho dos arquivos excedeu o limite do servidor.');
        });
});
//###################################################################################################################################
$('#form-cad-problema-veiculo').on('submit', function(e) {
    e.preventDefault();  

    const form = new FormData(this);
    form.append('form-cad-problema-veiculo', 1);

    Swal.fire({
        title: "Tem certeza das Informações Relatadas?",
        text: "Certifique-se de que a foto e a descrição batem com a avaria real.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            loading(); 

            axios.post(url, form)
                .then(resp => {
                    console.log("[DEBUG AVARIA] Retorno do servidor:", resp.data);
                    
                    if (typeof Swal !== 'undefined' && Swal.close) {
                        Swal.close();
                    }

                    if (resp.data && !isNaN(resp.data)) {
                        message('success', 'Enviado com sucesso!');
                        
                        if ($('#cadProblemaVeiculoModal').length > 0) {
                            $('#cadProblemaVeiculoModal').modal('hide');
                        }
                        
                        $('#form-cad-problema-veiculo')[0].reset();
                        $('#img-avaria-preview').empty(); 

                        if (typeof visualDetalheVeiculo === 'function') {
                            visualDetalheVeiculo(resp.data);
                        }
                    } else {
                        message('error', 'Ocorreu um erro interno de processamento no banco.');
                    }
                })
                .catch(err => {
                    if (typeof Swal !== 'undefined' && Swal.close) {
                        Swal.close();
                    }
                    console.error('[Exceção Crítica Axios Avaria]', err);
                    message('error', 'Falha de rede ou upload bloqueado pelo servidor.');
                });
        }
    });
});