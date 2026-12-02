const url = 'app/despachante/livro/controller.php';
// ==============================================================================
// FUNÇÕES GLOBAIS DE INTERFACE
// ==============================================================================
// Função de mensagem rápida para operações do sistema
function message(icon, title, time = 1500) {
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timerProgressBar: true,
        timer: time
    });
}
// Carregamento (Loading) travando a tela
function loading() {
    Swal.fire({
        title: 'Aguarde...',
        allowOutsideClick: false, // Impede fechamento clicando fora
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading(); // Usa a animação de loading nativa do SweetAlert2
        }
    });
}
// ==============================================================================
// REQUISIÇÕES HTTP (AXIOS)
// ==============================================================================

// Função chamada para renderizar a lista na tela principal
function lista(pesquisa = '') {
    // Adicionado "lista=1" na URL para garantir que o $_GET['lista'] do PHP reconheça
    axios.get(`${url}?lista=1&pesquisa=${pesquisa}`)
        .then(resp => {
            if (resp.data && resp.data.lista) {
                $('#lista-livro').html(resp.data.lista);
            } else {
                $('#lista-livro').html('<tr><td colspan="5" class="text-center text-muted">Nenhum dado retornado.</td></tr>');
            }
        })
        .catch(error => {
            console.error("Erro ao buscar a lista:", error);
            $('#lista-livro').html('<tr><td colspan="5" class="text-center text-danger">Erro ao carregar a comunicação com o servidor.</td></tr>');
            message('error', 'Erro ao carregar os dados', 2500);
        });
}
// Aguarda o documento carregar para executar as manipulações de DOM
$(document).ready(function() {    
    // Ajuste de altura para áreas de texto
    $('.textarea-area').css('min-height', '100px');
    // Evento: Dispara a busca automaticamente ao escolher uma data no input
    $('#pesquisa-livro').on('change', function() {
        let pesquisa = $(this).val();
        lista(pesquisa);
    });
    // Carregamento inicial da lista assim que a página abre
    lista();
});

//###################################################
 /**
 * Evento de Assinatura do Comandante
 * Usamos $(document).on para capturar o clique em botões criados dinamicamente.
 */
$(document).on('click', '#btn-assinar-livro-parte', function(e) {
    e.preventDefault();

    // Pegamos o ID do livro que foi preenchido na função visualizarLivro
    const id_livro = $('#id-livro-modal-visual').val();

    Swal.fire({
        title: "CONFIRMAR ASSINATURA?",
        text: "Você está conferindo e assinando este Livro de Parte oficialmente.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#28a745", // Verde para confirmar
        cancelButtonColor: "#d33",
        confirmButtonText: '<i class="fas fa-pen"></i> ASSINAR AGORA',
        cancelButtonText: "CANCELAR",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            loading(); // Sua função de animação de carga

            axios.get(url + `?assinar-livro-parte&id=${id_livro}`)
                .then(resp => {console.log(resp.data)
                    if (resp.data.situacao) {
                        Swal.close();                        
                        // Função de mensagem de sucesso
                        message('success', 'Livro ASSINADO com sucesso!');
                        // Aguarda um tempo para o usuário ler a mensagem e recarrega os dados
                        setTimeout(() => {
                            // Atualiza os detalhes no modal aberto
                            visualizarLivro(id_livro);
                            // Atualiza a lista principal (no fundo da tela)
                            if (typeof lista === "function") lista(); 
                        }, 1500);
                    } else {
                        Swal.fire('Erro', resp.data.mensagem || 'Não foi possível assinar.', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Erro Técnico', 'Falha na comunicação com o servidor.', 'error');
                });
        }
    });
});           

//###################################################
$('#btn-cad-livro').on('click',function(){
    loading()

    axios.get(url+`?catch-number-book`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#cadNumeroLivro').val(resp.data)
            $('#cadastrarLivroModal').modal('show')            
         })    
})

//###################################################
function listaEfetivo(pesquisa = null){
    loading()

    axios.get(url+`?lista-efetivo&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#listaEfetivoServico').html(resp.data.lista)
         })
}
//####################################################
$('body').on('click','.btn-link-escolha-efetivo',async function(){
    let id_chefe = $(this).data('id')
    let nome_efetivo = $(this).text()
    let tipo = null

    const { value: servico } = await Swal.fire({
            title: "Tipo de Serviço",
            input: "select",
            inputOptions: {                
                1: "Chefe de Operações",
                2: "Motorista 12h",
                3: "Motorista 24h",
                4: "Motorista Ondina",
                5: "Higienização Veícular",
                6: "Vistoriador",
                7: "Coordenador de Operações",
                8: "Auxiliar de Operações"
            },
            showCancelButton: true,
            });
              if (servico) {   
                if(servico == 1){
                    tipo = 'Chefe de Operacoes'
                }else if(servico == 2){
                    tipo = 'Motorista 12h'
                }else if(servico == 3){
                    tipo = 'Motorista 24h'
                }else if(servico == 4){
                    tipo = 'Motorista Ondina'
                }else if(servico == 5){
                    tipo = 'Higienizacao Veicular'
                }else if(servico == 6){
                    tipo = 'Vistoriador'
                }else if(servico == 7){
                    tipo = 'Coordenador de Operacoes'
                }else{
                    tipo = 'Auxiliar de Operacoes'
                }

                $('#listaEfetivoServico').html('')
                $('#buscarEfetivoServico').val('')
                $('#lista-efetivo-servico').append(`<li>${nome_efetivo} - ${tipo} - <a href="#" class="btn-del-link-efetivo-servico"><i class="fas fa-trash text-danger"></i></a><input type="hidden" name="id_chefe[${id_chefe}]" value="${tipo}"></li>`)
              }
})
//####################################################
$('body').on('click','.btn-del-link-efetivo-servico',function(){
    let row_item = $(this).parent()
    $(row_item).remove()
})

setupDebouncedSearch('#buscarEfetivoServico', 1000, listaEfetivo)

//Função que faz uma busca automática de algum input
function setupDebouncedSearch(inputSelector, delay, searchCallback) {
    let debounceTimer; 

    $(inputSelector).on('keyup', function() {
        const inputValue = $(this).val();
        clearTimeout(debounceTimer);

        if (inputValue !== '') {           
         debounceTimer = setTimeout(() => {
                            searchCallback(inputValue); 
                        },delay);
        } else {
            searchCallback('');
        }
    });
}

// =====================================================================
// ADICIONAR MATERIAL
// =====================================================================
$('#btnCadMaterialCargo').on('click', async function(e) {
    e.preventDefault();
    $('#cadastrarLivroModal').modal('hide');
    
    const { value: material } = await Swal.fire({
        title: "Adicionar Material",
        input: "text",
        inputPlaceholder: "Descrição do material",
        confirmButtonColor: '#3182ce'
    });
    
    $('#cadastrarLivroModal').modal('show');
    
    if (material) {
        $('#lista-material').append(`
            <li class="d-flex justify-content-between align-items-center">
                <span><i class="fas fa-check text-success mr-2"></i> ${material}</span>
                <a href="#" class="btn-del-material text-danger p-1"><i class="fas fa-trash-alt"></i></a>
                <input type="hidden" name="material[]" value="${material}">
            </li>
        `);
    }
});

// Remover Material
$('body').on('click', '.btn-del-material', function(e) {
    e.preventDefault();
    $(this).closest('li').remove();
});

// =====================================================================
// ADICIONAR OCORRÊNCIA
// =====================================================================
$('#btnCadOcorrencia').on('click', async function(e) {
    e.preventDefault();
    $('#cadastrarLivroModal').modal('hide');
    
    const { value: ocorrencia } = await Swal.fire({
        title: "Adicionar Ocorrência",
        input: "textarea",
        inputPlaceholder: "Descrição da Ocorrência",
        confirmButtonColor: '#3182ce'
    });
    
    $('#cadastrarLivroModal').modal('show');
    
    if (ocorrencia) {
        $('#lista-ocorrencia').append(`
            <li class="d-flex justify-content-between align-items-center">
                <span><i class="fas fa-exclamation-circle text-warning mr-2"></i> ${ocorrencia}</span>
                <a href="#" class="btn-del-ocorrencia text-danger p-1"><i class="fas fa-trash-alt"></i></a>
                <input type="hidden" name="ocorrencia[]" value="${ocorrencia}">
            </li>
        `);
    }
});

// Remover Ocorrência
$('body').on('click', '.btn-del-ocorrencia', function(e) {
    e.preventDefault();
    $(this).closest('li').remove();
});

// =====================================================================
// SUBMIT DO FORMULÁRIO
// =====================================================================
$('#form-cadastro-livro').on('submit', function(e) {
    e.preventDefault();
    loading();
    $('#btn-form-cad-livro').prop('disabled', true);

    const form = new FormData(this);
    form.append('form-cadastro-livro', 1);

    axios.post(url, form)
        .then(resp => {
            Swal.close();
            $('#btn-form-cad-livro').prop('disabled', false);
            $('#cadastrarLivroModal').modal('hide'); // Fecha o modal
            message('success', 'Livro de Parte cadastrado com sucesso!');
            
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Erro', 'Ocorreu um erro ao salvar o livro.', 'error');
            $('#btn-form-cad-livro').prop('disabled', false);
        });
});

//####################################################
$('body').on('click','.btn-visualizar-livro',function(){
    let id_livro = $(this).data('id')
    $('#id-livro-modal-visual').val(id_livro)

    $('#visualizarLivroModal').modal('show')
    visualizarLivro(id_livro)
})
//====================================================
function visualizarLivro(id) {
    loading(); // Ativa o SweetAlert nativo que configuramos antes
    
    axios.get(`${url}?visualizar-detalhes-livro=1&id=${id}`)
        .then(resp => {
            const dados = resp.data;
            
            // 1. Preenche o ID oculto para futuras edições no modal
            $('#id-livro-modal-visual').val(id);

            // 2. Preenche os dados básicos e listas
            $('#data-head').text(dados.livro.data);
            
            // Se a lista vier vazia, injeta uma mensagem elegante para não ficar em branco
            $('#frota').html(dados.livro.frota || '<li class="text-muted"><i class="fas fa-minus mr-2"></i>Sem registro de frota</li>');
            $('#passagem-servico').html(dados.livro.passagem || '<em class="text-muted">Nenhuma alteração na passagem de serviço.</em>');
            $('#efetivo').html(dados.efetivo || '<li class="text-muted"><i class="fas fa-minus mr-2"></i>Sem registro de pessoal</li>');
            $('#material').html(dados.material || '<li class="text-muted"><i class="fas fa-minus mr-2"></i>Nenhum material adicionado</li>');
            $('#ocorrencia').html(dados.ocorrencia || '<li class="text-muted"><i class="fas fa-minus mr-2"></i>Sem alterações.</li>');
            
            // 3. Injeta o Texto de Assinatura
            $('#registro-assinatura-cmt').html(dados.assinatura_cmt);

            // 4. Injeta o Botão de Assinar (apenas para Comandantes autorizados)
            $('#btn-assinar-cmt-livro').html(dados.btn_assinatura_html);

            // 5. Lógica de Permissão do Chefe (Exibe/Esconde botões de Adição pontilhados)
            if (dados.livro.permissao) {
                $('.btn-acao-visual').removeClass('d-none');
            } else {
                $('.btn-acao-visual').addClass('d-none');
            }

            // Fecha o loading e abre o modal moderno
            Swal.close();
            $('#visualizarLivroModal').modal('show');
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Ops!',
                text: 'Não foi possível carregar os detalhes do livro de serviço.',
                confirmButtonColor: '#3182ce'
            });
        });
}
//-----------------------------------------------------
//########################################################################
$('body').on('click','.btn-edit-frota',async function(){
    let id_livro = $(this).data('id')
    $('#visualizarLivroModal').modal('hide')
    const inputValue = $(this).parent().text()

    const { value: frota } = await Swal.fire({
        title: "Descreva o texto desejado",
        input: "text",
        inputValue
    });
    if (frota) {
        loading()
        axios.get(url+`?editar-texto-frota-livro&id=${id_livro}&texto=${frota}`)
             .then(resp =>{console.log(resp.data)
                Swal.close()
                $('#visualizarLivroModal').modal('show')
                visualizarLivro(resp.data)
             })
    }
})
//########################################################################
$('body').on('click','.btn-edit-passagem',async function(){
    let id_livro = $(this).data('id')
    $('#visualizarLivroModal').modal('hide')
    const inputValue = $(this).parent().text()

    const { value: passagem } = await Swal.fire({
        title: "Descreva o texto desejado",
        input: "textarea",
        inputValue 
    });
    if (passagem) {
        loading()
        axios.get(url+`?editar-texto-passagem-livro&id=${id_livro}&texto=${passagem}`)
             .then(resp =>{console.log(resp.data)
                Swal.close()
                $('#visualizarLivroModal').modal('show')
                visualizarLivro(resp.data)
             })
    }
})
//########################################################################
$('body').on('click','.btn-edit-material',async function(){
    let id_material = $(this).data('id')
    let inputValue = $(this).data('material')
    let id_livro = $('#id-livro-modal-visual').val()

    $('#visualizarLivroModal').modal('hide')
    //const inputValue = $(this).parent().text()
    
    console.log(inputValue)

    const { value: material } = await Swal.fire({
        title: "Descreva o texto desejado",
        input: "textarea",
        inputValue 
    });
    if (material) {
        loading()
        axios.get(url+`?editar-texto-material-livro&id=${id_material}&texto=${material}`)
             .then(resp =>{console.log(resp.data)
                Swal.close()
                $('#visualizarLivroModal').modal('show')
                visualizarLivro(id_livro)
             })
    }
})
//########################################################################
$('body').on('click','.btn-edit-ocorrencia',async function(){
    let id_ocorrencia = $(this).data('id')
    $('#visualizarLivroModal').modal('hide')
    const inputValue = $(this).data('ocorrencia')
    let id_livro = $('#id-livro-modal-visual').val()

    const { value: ocorrencia } = await Swal.fire({
        title: "Descreva o texto desejado",
        input: "textarea",
        inputValue 
    });
    if (ocorrencia) {
        loading()
        axios.get(url+`?editar-texto-ocorrencia-livro&id=${id_ocorrencia}&texto=${ocorrencia}`)
             .then(resp =>{console.log(resp.data)
                Swal.close()
                $('#visualizarLivroModal').modal('show')
                visualizarLivro(id_livro)
             })
    }
})
//########################################################################
$('#btn-add-efetivo-modal-visual').on('click',async function(){
    $('#adiconarPessaolServicoLivroModal').modal('show')    
})

setupDebouncedSearch('#buscarEfetivoServicoModalVisual', 1000, listaAddPessoalServico)

function listaAddPessoalServico(pesquisa = null){
    loading()
    axios.get(url+`?buscar-pessoal-servico-modal-visual&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#listaEfetivoServicoModalVisual').html(resp.data.lista)

            $('.btn-pessoal-servico').on('click',async function(){
                let id_efetivo = $(this).data('id')
                let id_livro = $('#id-livro-modal-visual').val()

                const { value: servico } = await Swal.fire({
            title: "Tipo de Serviço",
            input: "select",
            inputOptions: {                
                1: "Chefe de Operações",
                2: "Motorista 12h",
                3: "Motorista 24h",
                4: "Motorista Ondina",
                5: "Higienização Veícular",
                6: "Vistoriador",
                7: "Coordenador de Operações",
                8: "Auxiliar de Operações"
            },
            showCancelButton: true,
            });
              if (servico) {   
                if(servico == 1){
                    tipo = 'Chefe de Operacoes'
                }else if(servico == 2){
                    tipo = 'Motorista 12h'
                }else if(servico == 3){
                    tipo = 'Motorista 24h'
                }else if(servico == 4){
                    tipo = 'Motorista Ondina'
                }else if(servico == 5){
                    tipo = 'Higienizacao Veicular'
                }else if(servico == 6){
                    tipo = 'Vistoriador'
                }else if(servico == 7){
                    tipo = 'Coordenador de Operacoes'
                }else{
                    tipo = 'Auxiliar de Operacoes'
                }                
                    
                    axios.get(url+`?inserindo-pessoal-servico&id_efetivo=${id_efetivo}&tipo=${tipo}&id_livro=${id_livro}`)
                        .then(resp =>{console.log(resp.data)
                            visualizarLivro(resp.data)
                            $('#listaEfetivoServicoModalVisual').html('')
                            $('#adiconarPessaolServicoLivroModal').modal('hide')
                        })
                   }
                })
         })
}
//#######################################################################
$('body').on('click','.btn-del-efetivo',function(){
    let id_efetivo = $(this).data('id')
    let id_livro = $('#id-livro-modal-visual').val()

    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
    }).then((result) => {
        if (result.isConfirmed) {
            loading()
            axios.get(url+`?deletar-efetivo-modal-visual&id=${id_efetivo}`)
                 .then(resp =>{
                    Swal.close()
                    visualizarLivro(id_livro)
                 })
        }
    });
})

//#######################################################################
$('body').on('click','.btn-del-material',function(){
    let id_material = $(this).data('id')
    let id_livro = $('#id-livro-modal-visual').val()

    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
    }).then((result) => {
        if (result.isConfirmed) {
            loading()
            axios.get(url+`?deletar-material-modal-visual&id=${id_material}`)
                 .then(resp =>{
                    Swal.close()
                    visualizarLivro(id_livro)
                 })
        }
    });
})

//#######################################################################
$('body').on('click','.btn-del-ocorrencia',function(){
    let id_ocorrencia = $(this).data('id')
    let id_livro = $('#id-livro-modal-visual').val()

    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
    }).then((result) => {
        if (result.isConfirmed) {
            loading()
            axios.get(url+`?deletar-ocorrencia-modal-visual&id=${id_ocorrencia}`)
                 .then(resp =>{
                    Swal.close()
                    visualizarLivro(id_livro)
                 })
        }
    });
})

//#######################################################################################################
$('#btn-add-material-modal-visual').on('click',async function(){
    let id_livro = $('#id-livro-modal-visual').val()
    $('#visualizarLivroModal').modal('hide')

    const { value: material } = await Swal.fire({
        title: "Descrição do Material",
        input: "textarea"
    });
    if (material) {
        loading()
        axios.get(url+`?inserir-texto-material-livro&id=${id_livro}&texto=${material}`)
             .then(resp =>{console.log(resp.data)
                Swal.close()
                $('#visualizarLivroModal').modal('show')
                visualizarLivro(id_livro)
             })
    }
})

//#######################################################################################################
$('#btn-add-ocorrencia-modal-visual').on('click',async function(){
    let id_livro = $('#id-livro-modal-visual').val()
    $('#visualizarLivroModal').modal('hide')

    const { value: ocorrencia } = await Swal.fire({
        title: "Descrição da Ocorrência",
        input: "textarea"
    });
    if (ocorrencia) {
        loading()
        axios.get(url+`?inserir-texto-ocorrencia-livro&id=${id_livro}&texto=${ocorrencia}`)
             .then(resp =>{console.log(resp.data)
                Swal.close()
                $('#visualizarLivroModal').modal('show')
                visualizarLivro(id_livro)
             })
    }
})

//#############################################################################################
$('#btn-imprimir-livro').on('click',function(){
    let id_livro = $('#id-livro-modal-visual').val()

    Swal.fire({
        title: "Deseja IMPRIMIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
    }).then((result) => {
        if (result.isConfirmed) {
            window.open(`app/despachante/livro/imprimir/livro.php?id=${id_livro}`,'_blank','popup')
        }
    });
})

//################################################################################################
$('#pesquisa-livro').on('change',function(){
    let data = $(this).val()

    lista(data)
})

