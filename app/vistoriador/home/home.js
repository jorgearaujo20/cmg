const url = 'app/vistoriador/home/controller.php'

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

// Controlador de requisições de rede para abortar chamadas obsoletas
let devolucaoAbortController = null;
let pesquisaTimeout = null;
/**
 * Core de Domínio: Busca Sincronizada de Veículos para Devolução
 * Distribui o payload dinamicamente entre as views Desktop (Tabela) e Mobile (Cards).
 */
function lista(pesquisa = '') {
    // 1. System Design: Evita condições de corrida abortando requisições pendentes na rede
    if (devolucaoAbortController) {
        devolucaoAbortController.abort();
    }
    devolucaoAbortController = new AbortController();

    // 2. Acionamento controlado do Loader visual de I/O
    if (typeof loading === 'function') loading();

    const termoHigienizado = encodeURIComponent(pesquisa.trim());
    const endpoint = `${url}?lista-devolucao-veiculos=1&pesquisa=${termoHigienizado}`;

    axios.get(endpoint, { signal: devolucaoAbortController.signal })
        .then(resp => {
            // Fecha os loaders de tela de forma sutil
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            const data = resp.data;

            // 3. Distribuição Atômica de Interface (Híbrida Adaptativa)
            // Alimenta a tabela estruturada para Desktops/Tablets
            $('#lista-devolucao-veiculo-desktop').html(data.desktop || data.lista || '');
            
            // Alimenta os Cards Fluidos para Smartphones
            $('#lista-devolucao-veiculo-mobile').html(data.mobile || '');
        })
        .catch(err => {
            // Ignora se o erro foi decorrente de um cancelamento planejado na digitação rápida
            if (axios.isCancel(err)) {
                console.log('[System Architecture] Requisição de busca sobreposta cancelada.');
                return;
            }
            
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error('[Network Error]', err);
            if (typeof message === 'function') {
                message('error', 'Falha ao sincronizar o ecossistema de devoluções.');
            }
        });
}

// ######################################################################################
// --- Ciclo de Vida e Vinculação de Eventos da Interface ---
$(document).ready(function() {
    // Carga Inicial: Popula os painéis assim que a página é montada
    lista();
    /**
     * Input Listeners com Mecanismo de Debounce Avançado
     * Substitui o keyup clássico pelo evento 'input', capturando também colagens e limpezas via mouse.
     */
    $('#pesquisa-devolucao').on('input', function() {
        const termoDigitado = $(this).val();

        clearTimeout(pesquisaTimeout);
        // Se o operador limpar o campo, a busca limpa executa imediatamente (0ms). 
        // Caso contrário, aguarda 500ms para poupar I/O no banco de dados.
        const delayConfigurado = termoDigitado.trim() !== '' ? 500 : 0;

        pesquisaTimeout = setTimeout(() => {
            lista(termoDigitado);
        }, delayConfigurado);
    });

});

//### Link de Direcionamento do checklist do motorista ########
$('body').on('click','.btn-checklist',function(){
    let id_missao_motorista = $(this).data('id')
       
    visualDetalheVeiculo(id_missao_motorista)
})
//Função de chamada da visualização do detalhe do veículo
/**
 * Busca e renderiza os detalhes da movimentação do veículo.
 * @param {string|number} idMissaoMotorista 
 */
async function visualDetalheVeiculo(idMissaoMotorista) {
    loading(); 

    try {
        const response = await axios.get(`${url}?visualizar-detalhes&id=${idMissaoMotorista}`);
        const data = response.data;
        
        Swal.close();

        if (data.error) {
            console.error('Erro na resposta:', data.message);
            return;
        }

        const $modal = $('#visualizacaoCargaVeiculoMissaoModal');
        
        // Injeção dos Visuais Iniciais
        $('#detalhe-veiculo-1').html(data.visual_1);
        $('#detalhe-veiculo-2').html(data.visual_2);
        $('#id_km_veiculo_problema').val(data.id_km_veiculo);

        // -------------------------------------------------------------
        // TRATAMENTO: RELATO E IMAGEM DO MOTORISTA
        // -------------------------------------------------------------
        $('#textarea-relato-motorista').val(data.detalhes_problema).prop('disabled', true);

        if (data.imagem_avaria) {
            // ATENÇÃO: Ajuste a rota "app/carga_veiculo/foto_avaria/" conforme o caminho real da sua aplicação
            const caminhoAvaria = `app/carga_veiculo/foto_avaria/${data.id_km_veiculo}/${data.imagem_avaria}`;
            $('#img-avaria-motorista').attr('src', caminhoAvaria);
            $('#link-img-avaria').attr('href', caminhoAvaria); // Abre a imagem maior em nova aba
            $('#container-img-avaria').fadeIn();
        } else {
            $('#container-img-avaria').hide();
        }

        // -------------------------------------------------------------
        // TRATAMENTO: PARECER E IMAGEM DO VISTORIADOR
        // -------------------------------------------------------------
        if (data.avaria_vistoriador !== '') {
            // Se já tem parecer, bloqueia o campo e esconde o botão de salvar
            $('#relato-vistoriador').val(data.avaria_vistoriador).prop('disabled', true);
            $('#descricao-vistoriador').html(data.vistoriador);
            $('#btn-cad-avaria-vistoriador').addClass('d-none');
            $('#area-upload-vistoriador').hide(); // Esconde o Dropzone (área de upload)

            // Renderiza a imagem do Vistoriador, se existir
            if (data.imagem_vistoriador) {
                // ATENÇÃO: Ajuste a rota "app/vistoriador/imagem_avarias/" conforme o caminho real
                const caminhoVistoria = `app/vistoriador/imagem_avarias/${data.id_km_veiculo}/${data.imagem_vistoriador}`;
                $('#img-parecer-vistoriador').attr('src', caminhoVistoria);
                $('#link-img-vistoriador').attr('href', caminhoVistoria);
                $('#container-img-vistoriador').fadeIn();
            } else {
                $('#container-img-vistoriador').hide();
            }

        } else {
            // Se NÃO tem parecer (Aguardando Vistoriador agir)
            $('#relato-vistoriador').val('').prop('disabled', false);
            $('#descricao-vistoriador').html('');
            $('#btn-cad-avaria-vistoriador').removeClass('d-none');
            $('#area-upload-vistoriador').show(); // Mostra o Dropzone para ele enviar a foto
            $('#container-img-vistoriador').hide();
        }

        // -------------------------------------------------------------
        // GALERIA DE FOTOS DO CHECKLIST INICIAL
        // -------------------------------------------------------------
        if (data.fotos && data.fotos.length > 0) {
            data.fotos.forEach((foto, index) => {
                const caminhoFoto = `app/carga_veiculo/foto_veiculo/${data.id_km_veiculo}/${foto.trim()}`;
                $(`#link-foto-${index}`).attr('href', caminhoFoto);
                $(`#img-${index}`).attr('src', caminhoFoto);
            });
        }

        // Abre o Modal
        $modal.modal('show');

    } catch (error) {
        Swal.close();
        console.error('Falha ao processar os detalhes do veículo:', error);
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Falha de conexão com o servidor.' });
        }
    }
}
/* function visualDetalheVeiculo(id_missao_motorista){
    loading() 

    axios.get(url+`?visualizar-detalhes&id=${id_missao_motorista}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#visualizacaoCargaVeiculoMissaoModal').modal('show')
            $('#detalhe-veiculo-1').html(resp.data.visual_1)
            $('#detalhe-veiculo-2').html(resp.data.visual_2)
            $('#id_km_veiculo_problema').val(resp.data.id_km_veiculo)            
            $('#textarea-relato-motorista').val(resp.data.detalhes_problema)
            $('#textarea-relato-motorista').prop('disabled',true)  
            if(resp.data.avaria_vistoriador != ''){
                $('#relato-vistoriador').val(resp.data.avaria_vistoriador)
                $('#relato-vistoriador').prop('disabled',true)
                $('#descricao-vistoriador').html(resp.data.vistoriador)
                $('#btn-cad-avaria-vistoriador').addClass('d-none')
            }else{
                $('#relato-vistoriador').val(resp.data.avaria_vistoriador)
                $('#relato-vistoriador').prop('disabled',false)
                $('#descricao-vistoriador').html('')
                $('#btn-cad-avaria-vistoriador').removeClass('d-none')
            } 
            $.each(resp.data.fotos,function(index,value){
              $(`#link-foto-${index}`).attr('href',`app/carga_veiculo/foto_veiculo/${resp.data.id_km_veiculo}/${value}`)
              $(`#img-${index}`).attr('src',`app/carga_veiculo/foto_veiculo/${resp.data.id_km_veiculo}/${value}`)
              //console.log(index,value)
            })
         })
  } */
//### formulario de cadastramento da avaria relatada pelo motorista ########
/* $('#form-cad-problema-veiculo').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-cad-problema-veiculo',1)

    axios.post(url,form)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            message('success','Relato cadastrado!')
            visualDetalheVeiculo(resp.data)
         })
}) */
$('#form-cad-problema-veiculo').on('submit', async function(e) {
    e.preventDefault();
    
    const $form = $(this);
    const $btnSubmit = $('#btn-cad-avaria-vistoriador');
    const relatoDescricao = $('#relato-vistoriador').val().trim();
    
    if (!relatoDescricao) {
        Swal.fire('Atenção', 'Por favor, insira o parecer/descrição antes de salvar.', 'warning');
        return;
    }
    
    const formData = new FormData(this);
    formData.append('form-cad-problema-veiculo', 1);
    
    $btnSubmit.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Salvando...');
    if (typeof loading === 'function') loading();
    
    try {
        // CORREÇÃO: O Axios não precisa (e não deve) receber o header manual aqui!
        const response = await axios.post(url, formData);
        console.log(response.data);
        
        if (typeof Swal !== 'undefined') Swal.close();
        
        if (typeof message === 'function') message('success', 'Parecer e fotos salvos com sucesso!');
        
        if (typeof visualDetalheVeiculo === 'function') {
            visualDetalheVeiculo(response.data);
        }
        
        $form[0].reset();
        $('#preview-foto-container').fadeOut('fast');
        $('#preview-foto').attr('src', '');
        $('#nome-arquivo-foto').text('Nenhuma foto selecionada');
        
    } catch (error) {
        console.error("Erro na requisição Axios:", error);
        if (typeof Swal !== 'undefined') Swal.close();
        
        Swal.fire({
            icon: 'error',
            title: 'Ops! Falha no envio',
            text: 'Não foi possível salvar o parecer. Verifique a conexão e tente novamente.'
        });
    } finally {
        $btnSubmit.prop('disabled', false).html('<i class="fas fa-save"></i> SALVAR PARECER');
    }
});
//=====================================================================================================
// Função auxiliar: Detecta se o usuário está em um Celular/Tablet
    const isMobileDevice = () => {
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    };
// Ação ao clicar no botão de anexar foto
    $('#btn-anexar-foto').on('click', function(e) {
        e.preventDefault();
console.log(isMobileDevice());
        if (isMobileDevice()) {
            // Se for mobile, pergunta: Câmera ou Galeria?
            // Verifica se o SweetAlert2 está instalado no sistema
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Adicionar Foto',
                    text: 'De onde você deseja selecionar a imagem?',
                    icon: 'question',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: '<i class="fas fa-camera"></i> Câmera',
                    denyButtonText: '<i class="fas fa-images"></i> Galeria',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#3b82f6',
                    denyButtonColor: '#10b981'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#input-foto-camera').click(); // Abre direto a câmera
                    } else if (result.isDenied) {
                        $('#input-foto-galeria').click(); // Abre a galeria de arquivos
                    }
                });
            } else {
                // Fallback elegante caso não tenha SweetAlert2
                if(confirm("Pressione OK para abrir a CÂMERA ou CANCELAR para abrir a GALERIA.")) {
                    $('#input-foto-camera').click();
                } else {
                    $('#input-foto-galeria').click();
                }
            }
        } else {
            // Se for Computador (Desktop), abre o seletor de arquivos normal
            $('#input-foto-galeria').click();
        }
    });

    // Função Universal para tratar a foto escolhida (Preview)
    function processarEscolhaDeFoto(event) {
        const file = event.target.files[0];
        
        if (file) {
            // Valida se é realmente uma imagem (Segurança Front-end)
            if (!file.type.match('image.*')) {
                alert("Por favor, selecione apenas arquivos de imagem.");
                $(this).val('');
                return;
            }

            // Exibe o nome do arquivo
            $('#nome-arquivo-foto').text(file.name);
            
            // Cria o Preview visual
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-foto').attr('src', e.target.result);
                $('#preview-foto-container').fadeIn('fast');
            };
            reader.readAsDataURL(file);
            
            // UX: Se escolheu na câmera, limpa o input da galeria (e vice-versa)
            // Para não enviar duas fotos duplicadas pro servidor
            if (event.target.id === 'input-foto-camera') {
                $('#input-foto-galeria').val('');
            } else {
                $('#input-foto-camera').val('');
            }
        }
    }

    // Escuta a mudança de ambos os inputs ocultos
    $('#input-foto-camera, #input-foto-galeria').on('change', processarEscolhaDeFoto);

    // Ação do botão "X" para remover a foto e resetar
    $('#btn-remover-foto').on('click', function() {
        $('#input-foto-camera').val('');
        $('#input-foto-galeria').val('');
        $('#preview-foto').attr('src', '');
        $('#preview-foto-container').fadeOut('fast');
        $('#nome-arquivo-foto').text('Nenhuma foto selecionada');
    });

//##### Botão para chamar a tela modal de devolução de veículo ##############
$('body').on('click','.btn-devolucao-veiculo',function(){
    let id_km = $(this).data('id')
    loading()
    
    axios.get(url+`?dados-preenchimento-dev-individual&id=${id_km}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#devolucaoIndividualVeiculoMissaoModal').modal('show')
            $('#devolucao-individual-veiculo').html(resp.data.lista)
            /* $('.id_os_modal_devolucao').val(id_os)
            $('#btns-modal-devolucao').html(resp.data.btn)            
            $('#devolucaoIndividualVeiculoMissaoModal').modal('show')//devolucao_pagamento_veiculo.php
              */           
         })
})

//Formulario de cadastramento da devolução do veículo
$('#form-devolucao-individual-veiculo').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-devolucao-individual-veiculo',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            message('success','Devolução do veículo realizado')
            setTimeout(() => {
                window.location.reload()
            }, 1800);            
         })
})