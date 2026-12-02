const url = 'app/despachante/home/controller.php'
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
function showToast(type, message, position = 'topRight') {
    iziToast[type]({
      message: message,
      position: position
    });  
}
function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}
//Função chamada da lista tela principal
function lista(pesquisa = ''){
    loading()
    axios.get(url+`?lista&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#lista-pagar-veiculo').html(resp.data.lista)
         })
}
//lista()

let time = null

//input de pesquisar as missões
$('#pesquisa-missao').keyup(function(){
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

//Formulário de cadastramento da ficha da locadora de veiculos eventuais
  $('#form-cadastrar-ficha-locacao').on('submit',function(e){
      e.preventDefault()
      loading()

      const form = new FormData(this)
            form.append('form-cadastrar-ficha-locacao',1)

      axios.post(url,form)
          .then(resp =>{console.log(resp.data)
              Swal.close()
              if(resp.data.situacao){
                  $('#cadFichaLocacaoVeiculoModal').modal('hide')
                  message('success',resp.data.mensagem)
                  $(this)[0].reset() 
                  setTimeout(() => {
                      if(resp.data.tipo == 3){ 
                          listaVeiculoPagarOs(resp.data.id_os,resp.data.id_list_mv,1)
                        }else{
                          abrirModalPagamentoVeiculo(resp.data.id_veiculo)//Pagamento veículo individual
                        } 
                  }, 1800);
              }else{
                  Swal.fire({
                      title: resp.data.mensagem,
                      icon: "error"
                    });
              }                 
          })
  })
//Pesquisa de veículo para separação da missão
  $('#cadSepararVeiculo').keyup(function(){
      let veiculo = $(this).val() 
      clearTimeout(time)
      if(veiculo != ''){
          time = setTimeout(() => {
              separarVeiculoMissao(veiculo)
          }, 1000);
      }else{
          separarVeiculoMissao()
      } 
  })
//função de buscar veículo para ser separado para missão
  function separarVeiculoMissao(veiculo){
      loading() 
      axios.get(url+`?pesquisa-veiculo-missao&veiculo=${veiculo}`)
          .then(resp =>{//console.log(resp.data)
              Swal.close()
              $('#lista-pesquisa-veiculo').html(resp.data.lista)
          })
  }
//clicando selecionando o veiculo para separar da missão
  $('body').on('click','.btn-selcionar-veiculo-missao',function(){
      let id_veiculo = $(this).data('id')
      let placa = $(this).data('placa')
      let modelo = $(this).data('modelo')
      $('#lista-veiculo-escolhido').prepend(`<li class="list-group-item">${placa} <input type="text" class="form-conttrol" name="veiculo[${id_veiculo}]" placeholder="Km do Veículo" > <a href="#" class="btn-remove-veiculo-lista text-danger"><i class="fas fa-trash"></i></a></li>`)
  })
//Remover da lista de veículo separado para missão
  $(document).on('click','.btn-remove-veiculo-lista',function(e){
      e.preventDefault()
      let remove_item = $(this).parent()
          remove_item.remove()
  })
//Formulário de cadastramento dos veículos escolhidos para separação da missão
  $('#form-lista-veiculo-escolhido').submit(function(e){
      e.preventDefault()
      loading()
      const form = new FormData(this)
            form.append('form-lista-veiculo-escolhido',1)
      axios.post(url,form)
          .then(resp =>{//console.log(resp.data)
              Swal.close()
              $('#separarVeiculoMissaoModal').modal('hide')
              message('success','Cadastrado com sucesso!')
              setTimeout(() => {
                  window.location.reload()
              }, 1800);
          })
  })

//botão de detalhes do sinistro dentro do modal de visualização
  $('body').on('click','.btn-modal-detalhe-sinistro',function(){
      let id_veiculo = $(this).data('id')
      loading()
      axios.get(url+`?detalhe-sinistro-veiculo&id=${id_veiculo}`)
          .then(resp =>{//console.log(resp.data)
              Swal.close()
              Swal.fire(resp.data);
          })
    })
/* 
####################################################################################################################
####################################### PAGAMENTO VEÍCULOS INDIVIDUAL  #############################################
####################################################################################################################
*/
//Botão de listagem de veículos individuais Disponível 
$('#pagamento-individual').on('click',function(){
    listaPagamentoVeiculo()
})
//Função da listagem de veículo para a lista do modal de pagamento individual
// Carregamento sem bloquear a tela (esqueleto na própria tabela)
function listaPagamentoVeiculo(pesquisa = ''){
  const $tbody = $('#lista-pagamento-veiculo')
  $tbody.html(skeletonTabela(7)).attr('aria-busy', 'true')
  axios.get(url+`?lista-pagamento-veiculos&pesquisa=${pesquisa}`)
       .then(resp =>{//console.log(resp.data)
          $tbody.html(resp.data.lista)
          // Linhas com d-none (veículo em missão) são ocultadas pelo backend: se nenhuma ficar visível, mostra estado vazio
          if ($tbody.children('tr:not(.d-none)').length === 0) {
            $tbody.append(estadoVazioTabela(7, 'fas fa-car', 'Nenhum veículo disponível', 'Não há veículos disponíveis para pagamento no momento.'))
          }
       })
       .catch(error => {
          console.error('Erro ao carregar veículos para pagamento:', error)
          $tbody.html(estadoVazioTabela(7, 'fas fa-exclamation-triangle', 'Não foi possível carregar os veículos', 'Verifique a conexão e tente novamente.'))
       })
       .finally(() => $tbody.removeAttr('aria-busy'))
}
//Pesquisar veículo dentro do modal de lista de pagamento individual Disponível
$('#pesquisa-veiculo-pag-individual').on('keyup',function(){
    let pesquisa = $(this).val()
    clearTimeout(time)
    if(pesquisa != ''){
        time = setTimeout(() => {
            listaPagamentoVeiculo(pesquisa)
        }, 1000);
    }else{
        listaPagamentoVeiculo()
    }  
})
//Botão de pagamento de veículo individual
$('body').on('click','.btn-pag-individual',function(){
    const dados = $(this).data('dados')
    console.log(dados)
    abrirModalPagamentoVeiculo(dados.id_veiculo)
})
//Função para abrir o modal de pagamento
function abrirModalPagamentoVeiculo(id_veiculo){
    loading()
    axios.get(url+`?dados-preenchimento-pag-individual&id=${id_veiculo}`)
         .then(resp =>{console.log(resp.data) 
            Swal.close()
            $('#pagamentoIndividualVeiculoMissaoModal').modal('show')
            $('#pagamento-individual-veiculo').html(resp.data.lista)
         })
}
//#############################################################################
$('body').on('keyup','#nome-lista-motorista',function(){
  let pesquisa = $(this).val()
  $('#lista-busca-motorista-os').removeClass('d-none')
  clearTimeout(time)
  if(pesquisa != ''){
      time = setTimeout(() => {
        buscaAutomaticaMotorista(pesquisa)
    }, 1000); 
  }else{
    $('#lista-busca-motorista-os').addClass('d-none')
  }  
})  
//Função de busca automatica do motorista para a modal de busca
function buscaAutomaticaMotorista(pesquisa){
  loading()
  axios.get(url+`?busca-automatica-motorista&pesquisa=${pesquisa}`)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          $('#lista-busca-motorista-os').html(resp.data)
       })
}
//Escolhendo o motorista da lista do modal de busca de motorista
$('body').on('click','.btn-escolha-motorista',function(){
    let id_efetivo = $(this).data('id')
    let not_pay = $(this).data('not-pay')
    let id_km = $('#id-km-veiculo').val()
    let id_veiculo = $('#id-veiculo').val()
    let id_os = $('#id-os').val()
    let opcao = $('#opcao-escolha-motorista').val()
    loading()
    if(not_pay == 1){
      Swal.fire('NÃO PAGAMENTO DO VEÍCULO','HABILITAÇÃO VENCIDA')
    }else{
            axios.get(url+`?nome-motorista-pagamento-individual&efetivo=${id_efetivo}`)
                .then(resp =>{//console.log(resp.data)
                  Swal.close()
                  message('success','Inserindo na Lista')
                  $('#lista-busca-motorista-os').addClass('d-none')
                  //$('#buscaAutomaticaMissaoModal').modal('hide')
                  $('#nome-lista-motorista').val(resp.data)
                  $('#lista-motorista').val(id_efetivo)
                }) 
        }
})
//Formulário de pagamento de veículo individual 
$('#form-pagamento-individual-veiculo').on('submit',function(e){
    e.preventDefault()
    loading()
    const form = new FormData(this)
          form.append('form-pagamento-individual-veiculo',1)
    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            if(resp.data.status === 'success'){
              $('#pagamentoIndividualVeiculoMissaoModal').modal('hide')
              message('success',resp.data.message)
              setTimeout(() => {
                  window.location.reload()
              }, 1800);
            }else{
              message('error',resp.data.message,3000)
            }
         })
})

//############################################################################################################
//##################################   Lista de Devolução de veículo na tela home ########################################
//############################################################################################################
//Função da listagem de veículo para a lista do modal de pagamento individual
// Carregamento sem bloquear a tela (esqueleto na própria tabela)
function listaDevolucaoVeiculo(pesquisa = ''){
    const $tbody = $('#lista-devolucao-veiculo').first()
    $tbody.html(skeletonTabela(6)).attr('aria-busy', 'true')
    axios.get(url+`?lista-devolucao-veiculos&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)
            const lista = (resp.data && resp.data.lista) ? resp.data.lista.trim() : ''
            if (lista) {
              $tbody.html(lista)
            } else if (pesquisa) {
              $tbody.html(estadoVazioTabela(6, 'fas fa-search', 'Nenhum veículo encontrado', 'Nenhum veículo em missão corresponde à busca.'))
            } else {
              $tbody.html(estadoVazioTabela(6, 'fas fa-check', 'Nenhuma devolução pendente', 'Todos os veículos já foram devolvidos.'))
            }
         })
         .catch(error => {
            console.error('Erro ao carregar veículos para devolução:', error)
            $tbody.html(estadoVazioTabela(6, 'fas fa-exclamation-triangle', 'Não foi possível carregar os veículos', 'Verifique a conexão e tente novamente.'))
         })
         .finally(() => $tbody.removeAttr('aria-busy'))
}
//Botão de listagem de veículos individuais Indisponível ################################################################################
$('#devolucao-individual').on('click',function(){
    listaDevolucaoVeiculo()
})
//Pesquisar veículo dentro do modal de lista de pagamento individual Indisponível
$('#pesquisa-veiculo-dev-individual').on('keyup',function(){
    let pesquisa = $(this).val()
    clearTimeout(time)
    if(pesquisa != ''){
        time = setTimeout(() => {
            listaDevolucaoVeiculo(pesquisa)
        }, 1000);
    }else{
        listaDevolucaoVeiculo()
    }  
})
// Botão de devolução de pagamento do veículo
/**
 * ============================================================================
 * LOGÍSTICA DE VEÍCULOS: CASO DE USO - ACIONAMENTO DE DEVOLUÇÃO INDIVIDUAL
 * ============================================================================
 */
$('body').on('click', '.btn-devolucao-veiculo', async function() {
    // 1. DATA ADAPTER: Extração e Log do Payload de Dados Atrelado ao Botão
    const dados = $(this).data('dados');
    console.log("[Log Logística] Dados recebidos para devolução:", dados);

    if (!dados || !dados.id) {
        console.error("[Clean Arch Error] Payload de dados do veículo está inválido ou ausente.");
        return;
    }

    // 2. INFRASTRUCTURE LAYER: Feedback Visual de Carregamento Assíncrono
    loading();

    try {
        // 3. APPLICATION SERVICES: Busca unificada dos dados operacionais do KM
        const respPreenchimento = await axios.get(`${url}?dados-preenchimento-dev-individual&id=${dados.id}`);
        Swal.close(); // Libera a tela após a resposta do back-end

        // Persiste o ID da OS na camada oculta do modal conforme regra original
        $('.id_os_modal_devolucao').val(dados.id_os);

        // 4. BUSINESS RULE: Verificação de Regime de Contratação do Patrimônio (Locação Eventual)
        if (dados.ficha) {
            executarFluxoDecisaoLocadora(dados, respPreenchimento.data);
        } else {
            // Fluxo Padrão: Veículo de Frota Própria / Orgânica
            renderizarModalDevolucaoPadrao(respPreenchimento.data);
        }

    } catch (error) {
        Swal.close();
        console.error("[Error] Falha crítica ao processar preenchimento de devolução:", error);
    }
});

/**
 * ============================================================================
 * AUXILIARY DOMAIN SERVICES (FUNÇÕES AUXILIARES DE SUPORTE)
 * ============================================================================
 */

/**
 * Caso de Uso Subjacente: Gerencia a decisão de devolução de veículos locados
 */
function executarFluxoDecisaoLocadora(dadosVeiculo, dadosPreenchimento) {
    Swal.fire({
        title: "Atenção Operacional",
        text: "Este veículo pertence a uma LOCAÇÃO EVENTUAL. Deseja realizar a devolução diretamente para a Locadora contratada?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#27ae60", // Verde executivo para confirmação
        cancelButtonColor: "#dc3545",    // Vermelho padrão para negação
        confirmButtonText: "<i class='fa fa-check'></i> SIM",
        cancelButtonText: "<i class='fa fa-times'></i> NÃO",
        allowOutsideClick: false
    }).then(async (result) => {
        
        // Tratamento de segurança para cliques fora ou tecla Esc
        if (result.dismiss === Swal.DismissReason.backdrop) return;

        if (result.isConfirmed) {
            // Sub-Fluxo: Encaminha para fechamento da Ficha da Locadora
            loading();
            try {
                const respLocadora = await axios.get(`${url}?dados-locadora-veiculo-entrada&id=${dadosVeiculo.id_veiculo}`);
                Swal.close();

                // População sistêmica dos inputs da Ficha de Locação Externa (Mantido Rigorosamente)
                $('#devFichaLocadoraLocacaoVeiculo').val(respLocadora.data.locadora);
                $('#entFichaLocadoraLocacaoVeiculo').val(respLocadora.data.locadora);
                $('#id_locacao_entrada').val(respLocadora.data.id);
                $('#id_km_veiculo_ficha_devolucao').val(dadosVeiculo.id);
                
                $('#entFichaDataLocacaoVeiculo').val(respLocadora.data.data);
                $('#entFichaHoraLocacaoVeiculo').val(respLocadora.data.hora);
                $('#entFichaKmInicialLocacaoVeiculo').val(respLocadora.data.km);

                // Exibe o modal especializado da locadora com animação
                $('#devFichaLocacaoVeiculoModal').modal('show');
            } catch (err) {
                Swal.close();
                console.error("[Error DB] Falha ao capturar dados da locadora:", err);
            }

        } else if (result.isDismissed) {
            // Sub-Fluxo: O operador optou por devolver apenas internamente na Unidade
            renderizarModalDevolucaoPadrao(dadosPreenchimento);
        }
    });
}

/**
 * Caso de Uso Subjacente: Injeta o HTML e exibe o modal padrão de devolução do sistema
 */
function renderizarModalDevolucaoPadrao(dadosRender) {
    if (!dadosRender) return;

    // Injeção limpa nos containers receptivos ajustados no HTML anterior
    $('#devolucao-individual-veiculo').html(dadosRender.lista);
    $('#btn-devolucao-individual-veiculo').html(dadosRender.btn);
    $('#btn-descricao-problema-veiculo').html(dadosRender.btn_descricao_problema);

    // Dispara a abertura da janela modal estilizada
    $('#devolucaoIndividualVeiculoMissaoModal').modal('show');
}
//Button edit data modal return
$('body').on('click','.btn-edit-modal-devolucao',function(e){
  let id_km = $(this).data('id')
  loading()
  axios.get(url+`?editar-modal-devolucao&id=${id_km}`)
       .then(resp =>{//console.log(resp.data)
         Swal.close()
         $('.id_km').val(id_km)
         $('#edit-devolucao-placa').text(resp.data.placa)
         $('#edit-devolucao-modelo').text(resp.data.modelo)
         $('#edit-devolucao-deslocamento').html(resp.data.deslocamento)
         $('#edit-devolucao-motorista').text(resp.data.motorista)
         $('#edit-devolucao-km_saida').val(resp.data.km_saida)
         $('#edit_id_observacao_devolucao').val(resp.data.id_observacao)
         $('#edit_id_emprestimo_devolucao').val(resp.data.id_emprestimo)
         $('#edit-devolucao-giroflex').html(resp.data.select_giroflex)
         if(resp.data.observacao != null){
           $('#edit-observacao-devolucao-veiculo').removeClass('d-none')
           $('#edit-devolucao-observacao').val(resp.data.observacao)
         }  
         $('#editarDevolucaoVeiculoMissaoModal').modal('show')
         $('#devolucaoIndividualVeiculoMissaoModal').modal('hide')
       })
})
//#########################################################
$('#form-editar-devolucao-veiculo').on('submit',function(e){
  e.preventDefault()
  loading()
  const form = new FormData(this)
        form.append('form-editar-devolucao-veiculo',1)
  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
         Swal.close()
         message('success','DadosAlterados com sucesso!')
         setTimeout(() => {
           window.location.reload()
         }, 1800);
       })
})
//Button delete data modal return
$('body').on('click','.btn-del-modal-devolucao',function(e){
  let id_km = $(this).data('id')  
         Swal.fire({
          title: "Tem certezaque deseja EXCLUIR?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "SIM!"
        }).then((result) => {
          if (result.isConfirmed) {            
            axios.get(url+`?excluir-devolucao-veiculo&id=${id_km}`)
                 .then(resp =>{//console.log(resp.data)
                    if(resp.data){
                      message('error','Motorista já efetuou checklist, não pode excluir esse pagamento',3000)
                    }else{
                      message('success','pagamento excluído')
                      setTimeout(() => {
                        window.location.reload()
                      }, 1800);
                    } 
                 })
          }
        });
})
//Link de relato de problema do veículo
$('body').on('click','.btn-descricao-problema',function(){
    let id_km = $(this).data('id')
    axios.get(url+`?mostrar-relato-problema-veiculo&id=${id_km}`)
         .then(resp =>{//console.log(resp.data)
            Swal.fire(resp.data);
         })
})
//Encaminhamento do Sinistro do Veículo
$('input[name="encaminhamento"]').on('change',function(){
    let valor = $(this).val()
    switch (valor) {
        case '1':
            $('#cadSinistroVeiculo').addClass('d-none')
            $('#cadSinistroVeiculo').prop('required',false)
            break;    
        default:
            $('#cadSinistroVeiculo').removeClass('d-none')
            $('#cadSinistroVeiculo').prop('required',true)
            break;
    }
})
//Botão de cadastramento de sinistro no modal de devolução individual
$('body').on('click','.btn-cad-sinistro',async function(){
    let id_veiculo = $(this).data('id')
    let id_km = $(this).data('id_km')
    loading()
    axios.get(url+`?mostrar-relato-problema-veiculo&id=${id_km}`)
         .then(resp =>{
            Swal.close()
            $('#id_veiculo_modal_sinistro').val(id_veiculo)
            $('#id_km_modal_sinistro').val(id_km)
            $('#sinistroVeiculoMissaoModal').modal('show')
            $('#cadRelatoSinistroVeiculo').html(resp.data)
         })
})
//Formulario de cadastramento da devolução do veículo
$('#form-devolucao-individual-veiculo').on('submit', function(e) {
    e.preventDefault();
    loading();

    const form = new FormData(this);
    form.append('form-devolucao-individual-veiculo', 1);

    axios.post(url, form)
        .then(resp => {
            console.log(resp.data);
            Swal.close();

            // 1. VERIFICAÇÃO DE ERROS DE TRIGGER OU FRAUDE (2 DIAS / 8.000 KM)
            if (resp.data.erro_trigger) {
                Swal.fire({
                    title: "OPERAÇÃO BLOQUEADA!",
                    text: resp.data.erro_trigger,
                    icon: "error"
                });
                return; 
            }

            // 2. VERIFICAÇÃO DE QUILOMETRAGEM MENOR QUE A DE SAÍDA
            if (resp.data.km) {
                Swal.fire({
                    title: "KM RETORNO ERRADO!",
                    text: "O km informado de retorno do veículo é menor que o de saída.",
                    icon: "error"
                });
                return;
            }

            // 3. ALERTA DE GIROFLEX PENDENTE
            if (resp.data.giroflex) {
                message('warning', 'MOTORISTA COM GIROFLEX PENDENTE!');
                setTimeout(() => {
                    window.location.reload();
                }, 1800);
                return;
            }

            // 4. CASO DE SUCESSO DIRETO
            message('success', 'Devolução do veículo realizada com sucesso!');
            setTimeout(() => {
                window.location.reload();
            }, 1800);
        })
        .catch(err => {
            Swal.close();
            console.error(err);
            Swal.fire('Erro Técnico', 'Não foi possível processar a devolução no servidor.', 'error');
        });
});
//Fromulário de devolução do veículo para a locadora 
$('#form-devolucao-ficha-locacao').on('submit',function(e){
    e.preventDefault()
    loading()
    const form = new FormData(this)
          form.append('form-devolucao-ficha-locacao',1)
    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#devFichaLocacaoVeiculoModal').modal('hide')
            message('success','Devolução realizada')
            setTimeout(() => {
                window.location.reload()
            }, 1800);
         })
})
//Selecionando a situação para deslocar o veículo
$('body').on('change','select[name="deslocamento"]', function(){
    let deslocamento = $(this).val()
        switch (deslocamento) {
            case "2"://select ordem de serviço
                $('#lista-observacao').removeClass('d-none')
                $('#lista-motorista').removeClass('d-none')
                $('#obs-pagamento-individual').prop('required',false)
                axios.get(url+`?selecionar-os-pagamento-veiculo`)
                     .then(async resp =>{//console.log(resp.data)
                        const { value: selectValues } = await Swal.fire({
                            title: "Escolha Ordem Serviço",
                            html: resp.data,
                            focusConfirm: false,
                            preConfirm: () => {
                              return document.getElementById("select_os").value                              
                            }
                          });
                          if (selectValues) {
                            $('#id_os_modal_pagamento_veiculo').val(selectValues)
                          }
                     }) 
                break;
            case "3"://oficina
                $('#lista-motorista').addClass('d-none')
                $('#lista-observacao').addClass('d-none')
                $('#obs-pagamento-individual').prop('required',false)
                break;
            case "4"://outros
                $('#lista-motorista').removeClass('d-none')
                $('#lista-observacao').removeClass('d-none')
                $('#obs-pagamento-individual').prop('required',true)
                break;
            case "5"://emprestimo
                axios.get(url+`?lista-select-local-pagamento-individual`)
                     .then(async resp =>{//console.log(resp.data)
                        $('#lista-motorista').removeClass('d-none')
                        $('#lista-observacao').addClass('d-none')
                        $('#obs-pagamento-individual').prop('required',false)
                            listaLocal = {}
                        resp.data.forEach(function(item){
                            listaLocal[item.id] = item.nome
                        })
                        const { value: local } = await Swal.fire({
                            title: "SELECIONE LOCAL",
                            input: "select",
                            inputOptions: listaLocal,
                            inputPlaceholder: "LOCAL",
                            showCancelButton: true,
                          });
                          if (local) {
                            $('#local_emprestimo').val(local)
                          }
                     }) 
                break;       
            case "6"://locadora
                $('#lista-motorista').removeClass('d-none')
                $('#lista-observacao').removeClass('d-none')
                $('#edit-observacao-devolucao-veiculo').removeClass('d-none')
                $('#obs-pagamento-individual').prop('required',true)
                break;
            default:
                $('#lista-motorista').removeClass('d-none')
                $('#lista-observacao').addClass('d-none') 
                $('#obs-pagamento-individual').prop('required',false)
                break;
        }
})

//########################################################################################################################//
//######################################################### Criar Ordem de Serviço #######################################//
//########################################################################################################################//
//Mensagem para ser exibida quando necessário logo quando entrar no sistema, somwnrw uma vez
function msgBootTemplate(){
  axios.get(url+`?verificar-msg-inicio-sistema`)
       .then(resp =>{console.log(resp.data)
        if(resp.data){
          message('warning','Clique SHIFT+F5 para carregar as atualizações do sistema',5000)
          setTimeout(() => {
            axios.get(url+`?destroi-msg-inicio-sistema`)
                 .then(resp =>{console.log(resp.data)
                 })
          }, 5000);
        }          
       })
}
//#################################################################
//Criar ordem de serviço da oficina
  $('#criar-os-oficina').on('click',function(){
      loading()
      axios.get(url+`?verificar-existencia-os-oficina`)
          .then(resp =>{//console.log(resp.data)
              Swal.close()
              $('.visualNumeroOsOf').val(resp.data)
              $('#visualOsOficinaMissaoModal').modal('show')
          })
  })

//##############################################################################################################################
//###########################################  TELA PRINCIPAL DA VISUALIZAÇÃO ORDEM DE SERVIÇO #################################
//##############################################################################################################################
//################################################################################################################
//###################################   TUDO ORDEM DE SERVIÇO    #################################################
//################################################################################################################
//Listando todas as ordens criadas
//#################################################################
/**
 * UI Component: Input com Debounce (Evita sobrecarga no banco ao digitar)
 * Diretrizes: Performance Optimization, Clean UI.
 */
function createDebouncedSearchInput(inputSelector, delay, searchCallback) {
    let debounceTimer; 
    
    $(inputSelector).on('keyup', function() {
        const inputValue = $(this).val(); 
        
        clearTimeout(debounceTimer);

        if (inputValue !== '') {            
            debounceTimer = setTimeout(() => {
                searchCallback(inputValue); 
            }, delay);
        } else {
            searchCallback('');
        }
    });
}
/**
 * UI Component: Listagem Reativa de Ordens de Serviço Homologadas
 * Diretrizes: Clean Architecture (Sem regras de negócio no Front-end, o PHP decide quem pisca).
 */
// Estados visuais da tabela (não bloqueiam a tela: substituem o modal de "Aguarde")
// Esqueleto genérico: 1ª e última colunas sempre visíveis, as do meio somem no celular
function skeletonTabela(colunas, linhas = 4) {
    const larguras = ['110px', '80px', '70%', '60%', '90px', '80px'];
    let html = '';
    for (let i = 0; i < linhas; i++) {
        let tds = '';
        for (let c = 0; c < colunas; c++) {
            const meio = c > 0 && c < colunas - 1;
            tds += `<td class="${meio ? 'd-none d-md-table-cell' : ''}"><span class="cmg-skeleton" style="width:${c === colunas - 1 ? '90px' : larguras[c % larguras.length]}"></span></td>`;
        }
        html += `<tr aria-hidden="true">${tds}</tr>`;
    }
    return html;
}

function skeletonTabelaOS(linhas = 4) {
    const cel = (w, cls = '') => `<td class="${cls}"><span class="cmg-skeleton" style="width:${w}"></span></td>`;
    let html = '';
    for (let i = 0; i < linhas; i++) {
        html += `<tr aria-hidden="true">${cel('90px')}${cel('80px')}${cel('70%', 'd-none d-md-table-cell')}${cel('80px', 'd-none d-md-table-cell')}${cel('80px', 'd-none d-md-table-cell')}${cel('96px')}</tr>`;
    }
    return html;
}

function estadoVazioTabela(colspan, icone, titulo, texto) {
    return `<tr class="cmg-empty"><td colspan="${colspan}">
                <div class="cmg-empty__icon"><i class="${icone}"></i></div>
                <div class="cmg-empty__title">${titulo}</div>
                <div class="cmg-empty__text">${texto}</div>
            </td></tr>`;
}

let requisicaoListaOS = null;

/**
 * @param {string}  pesquisa    termo de busca
 * @param {boolean} silencioso  true = atualização em segundo plano (polling), sem esqueleto
 */
function listaOrdemServico(pesquisa = '', silencioso = false) {
    const $tbody = $('#lista-ordem-servico');

    // Cancela a requisição anterior se o usuário digitar de novo (evita resposta fora de ordem)
    if (requisicaoListaOS) requisicaoListaOS.abort();
    requisicaoListaOS = new AbortController();

    if (!silencioso) $tbody.html(skeletonTabelaOS()).attr('aria-busy', 'true');

    axios.get(url + '?lista-ordem-servico', {
            params: { pesquisa },
            signal: requisicaoListaOS.signal
        })
        .then(resp => {
            // Nota de Arquitetura: A classe 'classe-os-urgente-glow' já vem injetada do PHP se visualizado = 0
            const lista = (resp.data && resp.data.lista) ? resp.data.lista.trim() : '';
            if (lista) {
                $tbody.html(lista);
            } else if (pesquisa) {
                $tbody.html(estadoVazioTabela(6, 'fas fa-search', 'Nenhuma O.S encontrada', `Nenhum resultado para “${$('<div>').text(pesquisa).html()}”.`));
            } else {
                $tbody.html(estadoVazioTabela(6, 'fas fa-check', 'Nenhuma O.S pendente', 'Novas ordens homologadas aparecerão aqui automaticamente.'));
            }
        })
        .catch(error => {
            if (axios.isCancel && axios.isCancel(error)) return;
            if (error && error.name === 'CanceledError') return;
            console.error("[DEBUG CMG] Erro ao atualizar lista de Ordens de Serviço:", error);
            if (!silencioso) {
                $tbody.html(estadoVazioTabela(6, 'fas fa-exclamation-triangle', 'Não foi possível carregar as O.S', 'Verifique a conexão e tente novamente.'));
            }
        })
        .finally(() => $tbody.removeAttr('aria-busy'));
}

// KPI "O.S não visualizadas"
function atualizarKpiOsNovas(qtd) {
    $('#badge-qtd-os-novas').text(qtd);
    $('#box-kpi-os').toggleClass('is-active', qtd > 0);
}
/**
 * SYSTEM DESIGN: Polling Otimizado (Delta Check)
 * Consulta apenas um número (bytes) em vez de baixar a tabela HTML inteira.
 */
let quantidadeNaoLidasAnterior = -1; // Inicia negativo para forçar a sincronia na primeira carga

function checarNovasOS() {
    // Requisição ultra-leve (retorna apenas o total de OS não lidas)
    axios.get(url + '?checar-novas-os')
        .then(resp => {
            const qtdNaoLidasAtual = resp.data.nao_lidas;
            atualizarKpiOsNovas(qtdNaoLidasAtual);
            // Se o número de não lidas mudou, recarrega a lista em segundo plano (sem bloquear a tela)
            if (qtdNaoLidasAtual !== quantidadeNaoLidasAnterior && quantidadeNaoLidasAnterior !== -1) {
                console.log(`[SISTEMA] Mudança detectada! (De ${quantidadeNaoLidasAnterior} para ${qtdNaoLidasAtual} OS não lidas).`);
                listaOrdemServico($('#pesquisa-os').val() || '', true);
            }
            quantidadeNaoLidasAnterior = qtdNaoLidasAtual;
        })
        .catch(error => console.error("Erro no heartbeat de OS:", error));
}

function iniciarMonitoramentoOS() {
    checarNovasOS();                       // preenche o KPI imediatamente
    setInterval(checarNovasOS, 30000);     // a cada 30 segundos
}
/**
 * Event Listener de Domínio: Quando o Chefe de Operações clicar no botão "Visualizar"
 */
$(document).on('click', '.btn-os-visualizar', function(e) {
    const btn = $(this);
    const idOrdemServico = btn.data('id');    
    // Se o botão estiver piscando, avisamos o banco de dados que foi lido
    if (btn.hasClass('classe-os-urgente-glow')) {  
        // Remove a classe de piscar imediatamente na tela para resposta instantânea ao usuário (UX)
        btn.removeClass('classe-os-urgente-glow');        
        // Subtrai da variável de controle para o Polling não achar que a mudança veio de fora e recarregar a tabela atoa
        if (quantidadeNaoLidasAnterior > 0) {
            quantidadeNaoLidasAnterior--;
            atualizarKpiOsNovas(quantidadeNaoLidasAnterior);
        }
        // Envia para o PHP gravar no banco
        axios.get(url + `?marcar-visualizada&id_os=${idOrdemServico}`)
            .then(response => {
                console.log("[SISTEMA] Planejamento notificado! OS marcada como lida no banco de dados.");
            })
            .catch(error => console.error("Erro ao marcar OS como lida:", error));
    }
});
//##############################################################################################
$('#btn-imprimir-modal-visual-os').on('click',function(){
      let id_os = $('.inputIdOs').val()
      window.open(`app/dirtrans/impressao/ordem_servico_new.php?id=${id_os}`,'_blank','popup')
})
// ============================================================================
// 🚀 INICIALIZAÇÃO DO SISTEMA (Bootstrap)
// ============================================================================
$(document).ready(function() {
    // 1. Carrega a lista inicial de Ordens de Serviço
    listaOrdemServico();    
    // 2. Executa outras funções globais (se existirem)
    if (typeof buscarOcorrenciasPendentes === 'function') {
        buscarOcorrenciasPendentes();
    }    
    // 3. Inicia o Polling silencioso otimizado
    iniciarMonitoramentoOS();    
    // 4. Instancia a busca com Debounce
    createDebouncedSearchInput('#pesquisa-os', 1000, listaOrdemServico);
});

  //===================================================================
  $('#ordemViagem').on('click',function(){
        listaOrdemServico()
        // Executa imediatamente ao carregar a página
        buscarOcorrenciasPendentes();
  })

//##############################################################
  // Função com responsabilidade única: Atualizar a UI com base nos dados
    function renderizarAlertasDeFrota(qtdAvarias, qtdSinistros) {
        // KPIs ficam sempre visíveis; só ganham cor (is-active) quando há pendência
        qtdAvarias = parseInt(qtdAvarias, 10) || 0;
        qtdSinistros = parseInt(qtdSinistros, 10) || 0;

        $('#badge-qtd-avarias').text(qtdAvarias);
        $('#box-alerta-avaria').toggleClass('is-active', qtdAvarias > 0);

        $('#badge-qtd-sinistros').text(qtdSinistros);
        $('#box-alerta-sinistro').toggleClass('is-active', qtdSinistros > 0);
    }

    // Função de infraestrutura: Buscar dados do servidor
    function buscarOcorrenciasPendentes() {
        axios.get(url+'?api_alertas_frota')
             .then(response => {console.log("Dados de alertas de frota recebidos:", response.data);
                // O Axios coloca o retorno do PHP dentro da propriedade 'data'
                if (response.data.sucesso) {
                    renderizarAlertasDeFrota(
                        response.data.dados.qtd_avarias, 
                        response.data.dados.qtd_sinistros
                    );
                }
            })
            .catch(error => {
                console.error("Falha ao sincronizar alertas da frota: ", error);
            });
    }
//#################################################################
/**
 * Formata valores de horário vindos do banco (remove 00:00:00 para inputs vazios)
 */
    const formatTimeForInput = (time) => (time === '00:00:00' ? '' : time);

    /**
     * Gerencia a visibilidade dos botões de ação baseado no status da OS
     */
    const toggleActionButtons = (status) => {
        const isLocked = (status === '2' || status === '3');
        $('#btn-pagar-veiculo, #btn-finalizar-os').toggleClass('d-none', isLocked);
    };
//========================================================================================
// Função global reutilizável para formatar data YYYY-MM-DD para DD/MM/YYYY
  function formatarDataBR(dataBanco) {
      if (!dataBanco) return '-';      
      // Se a data vier com hora (DATETIME), isola apenas a parte da data (YYYY-MM-DD)
      const apenasData = dataBanco.includes(' ') ? dataBanco.split(' ')[0] : dataBanco;
      
      const partes = apenasData.split('-');      
      // Verifica se a string realmente foi dividida em 3 partes para evitar erros de renderização
      if (partes.length === 3) {
          return `${partes[2]}/${partes[1]}/${partes[0]}`;
      }      
      return dataBanco; // Retorna o valor original caso não consiga formatar
  }
/**
 * Preenche todos os campos do modal com os dados retornados do servidor
 */
    const fillOSModal = (data, id_os) => {
        // Referências de ID
        $('.btn-inserir-motorista-veiculo').attr('data-id', id_os);
        $('.inputIdOs').val(id_os);
        
        // Dados Básicos
        $('#visual-os-numero').text(data.numero_ordem);
        $('#visual-os-cidade').text(data.cidade);
        $('#visual-os-objetivo').text(data.objetivo);
        $('#visual-os-apresentacao').text(data.local_apresentacao);
        $('#visual-os-horario-saida').text(formatTimeForInput(data.horario_saida));

        // Cronograma: Início
        $('#visual-os-data-inicio').text(formatarDataBR(data.data_inicio));
        $('#visual-os-horario-inicio').text(formatTimeForInput(data.horario_inicio));
        $('#visual-os-local-inicio').text(data.local_inicio);
        $('#visual-os-voo-inicio').text(data.voo_inicio);

        // Cronograma: Fim
        $('#visual-os-data-termino').text(formatarDataBR(data.data_fim));
        $('#visual-os-horario-termino').text(formatTimeForInput(data.horario_fim));
        $('#visual-os-local-termino').text(data.local_fim);
        $('#visual-os-voo-termino').text(data.voo_fim);

        // Detalhes Administrativos
        $('#visual-os-solicitante').text(data.solicitante);
        $('#visual-os-referencia').text(data.referencia_doc);
        $('#visual-os-coordenador').text(data.coordenador);
        $('#visual-os-observacao').text(data.observacao);
    };

//===========================================================================================
    $('body').on('click', '.btn-visual', async function() {
        const id_os = $(this).data('id');
        
        try {
            loading(); // Inicia animação de carregamento
            // 1. Carrega dependências (Selects) de forma paralela para ganhar performance
            await Promise.all([
                selectMotoristaOs(),
                selectVeiculoOs()
            ]);
            // 2. Busca os dados da Ordem de Serviço
            const response = await axios.get(`${url}?visualizar-ordem-servico&id=${id_os}`);
            const osData = response.data;
            console.log(osData)

            Swal.close();

            // 3. Preenche a Interface
            fillOSModal(osData, id_os);
            // 4. Aplica regras de status nos botões
            toggleActionButtons(osData.status);
            // 5. Exibe o Modal
            $('#visualizarOsModal').modal('show');

            listarMotoristaVeiculoOs(id_os)

        } catch (error) {
            Swal.close();
            console.error("Erro ao carregar OS:", error);
            Swal.fire({
                icon: 'error',
                title: 'Erro de Conexão',
                text: 'Não foi possível obter os detalhes da Ordem de Serviço.'
            });
        }
    });
  //======================================================================================
  //Botão de finalização de O.S 
    $('#btn-finalizar-os').on('click',function(){
      let id_os = $(".inputIdOs").val()
      let obs = ''

      Swal.fire({
        title: "Finalizar Ordem de Serviço?",
        text: "O.S pode ser FINALIZADA caso tenha ocorrido tudo certo, e pode ser CANCELADA caso a missão tenha caído",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Finalizar O.S",
        cancelButtonText: "Cancelar O.S"
      }).then(async (result) => {//console.log(result)
          loading()
        if (result.isConfirmed) {
            axios.get(url+`?finalizar-os&id=${id_os}&obs=${obs}`)
                  .then(resp =>{//console.log(resp.data)
                    Swal.close()
                    message('success','Finalizada com sucesso')
                    setTimeout(() => {
                        window.location.reload()
                    }, 1700);
              })
          }else if(result.dismiss == 'cancel'){
            $('#visualizarOsMissaoModal').modal('hide')
            const { value: obs } = await Swal.fire({
              title: "Descreva a Situação do Cancelamento da O.S",
              input: "text",
            });
            if (obs) {
              axios.get(url+`?finalizar-os&id=${id_os}&obs=${obs}`)
                  .then(resp =>{//console.log(resp.data)
                    Swal.close()
                    message('success','Cancelada com sucesso')
                    setTimeout(() => {
                      window.location.reload()
                  }, 1700);
              })
            }
          }      
      });  
    })
//#######################################################################################
    function selectMotoristaOs(){
        axios.get(url+`?select-motorista-os`)
             .then(resp =>{//console.log(resp.data)
                $('.inputCadMotoristaOs').html(resp.data)
             })
      }      
//######################################################################################
      function selectVeiculoOs(){
        axios.get(url+`?select-veiculo-os`)
             .then(resp =>{//console.log(resp.data)
                $('.inputCadVeiculoOs').html(resp.data)
             })
      }
//Visualizar a ordem de serviço
  //######################################################################################
  //Verifica se o veículo que locado eventual já tem a ficha da locadora preenchida
  $('body').on('click','.btn-cad-ficha-locadora',function(){
      const dados = $(this).data('dados')
      loading()    
      console.log(dados)
      axios.get(url+`?verifica-locacao-eventual-veiculo&id=${dados.id_veiculo}`)
          .then(resp =>{console.log(resp.data)
              Swal.close()
              $('#pagarVeiculoOsMissaoModal').modal('hide')
              $('#cadFichaLocacaoVeiculoModal').modal('show')
              $('#cad_ficha_id_veiculo').val(dados.id_veiculo)
              $('#cad_ficha_id_os').val(dados.id_os)
              $('#id_list_mv').val(dados.id_list_mv)
              $('#tipo_solicitacao').val(dados.tipo)
              $('#cadFichaLocadoraLocacaoVeiculo').val(resp.data.locadora)
              $('#cadFichaKmInicialLocacaoVeiculo').val(resp.data.km)
          })
  })
  //#######################################################################################
  function listarMotoristaVeiculoOs(id_os){
    loading()
    axios.get(url+`?lista-motorista-veiculo-os&id=${id_os}`)
         .then(resp =>{//console.log(resp.data)
           Swal.close()
           $('.tbody-motorista-veiculo-os').html(resp.data)
         })
  }
  //#################################################################################################
  $('body').on('click','.btn-data-vencida',function(){
    Swal.fire("O pagamento do veículo só pode ser efetuado no mesmo dia da DATA CADASTRADA, pode ser feito o pagamento pelo metódo individual e escolher o deslocamento O.S");
  })
  //#######################################################################################################################
    $('body').on('click','.btn-excluir-motorista-veiculo-os',function(){
        let id_lista_os = $(this).data('id')
        let id_os = $(this).data('id_os')
        let tipo = $(this).data('tipo') 

            Swal.fire({
              title: `Tem certeza que deseja EXCLUIR ${tipo}?`,
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "SIM"
              }).then((result) => {
              if (result.isConfirmed) {
                  axios.get(url+`?excluir-item-lista-os&id_lista_os=${id_lista_os}&tipo=${tipo}`)
                      .then(resp =>{console.log(resp.data)
                          message('success','Excluído')
                          setTimeout(() => {
                          listarMotoristaVeiculoOs(id_os)
                          }, 1700);                  
                      })
              }
            });
    })
 //#################################################################################################################
$('body').on('click','.btn-escolher-motorista',function(){
    let id_lista_os = $(this).data('id')
    let id_os = $(this).data('id_os')
    $(this).parent().append(`<input type="text" class="form-control" id="inputDriver">
                              <ul class="list-group" id="list-element-driver"></ul>`)   
     setTimeout(() => {
          $('#inputDriver').focus();
      }, 10);
    $(this).remove()
    $('#inputDriver').on('keyup',function(){
      let pesquisa = $(this).val()    
      clearTimeout(time)
      $('#list-element-driver').html('')
        if (pesquisa != '') {
              time = setTimeout(() => {
                  axios.get(url + `?list-driver-car-modal-views-os&pesquisa=${pesquisa}&id_os=${id_os}`)
                      .then(resp => {
                          $('#list-element-driver').html(''); // Limpa a lista de motoristas

                          if (resp.data['driver'] && resp.data['driver'] != '') {
                              $.each(resp.data['driver'], function(index, value) {
                                  
                                  // 1. CASO NORMAL: CNH em dia (Verde)
                                    if (value['situacao'] === 'ok') {
                                        $('#list-element-driver').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center">
                                                <a href="#" class="btn-chose-driver" data-id="${value['id']}" style="font-weight: 700; text-decoration: none;">
                                                    <i class="fas fa-user text-success" style="margin-right: 8px;"></i>${value['sigla']} - ${value['nome']}
                                                </a>
                                                <span class="badge badge-success" style="font-weight: bold; padding: 5px 10px;">${value['code']}</span>
                                            </li>
                                        `);
                                    }
                                    // 2. CASO ALERTA: Faltando menos de 30 dias para vencer (Amarelo)
                                    else if (value['situacao'] === 'alerta') {
                                        $('#list-element-driver').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #fffdf5; border-left: 4px solid #ecc94b;">
                                                <div style="flex: 1;">
                                                    <a href="#" class="btn-chose-driver" data-id="${value['id']}" style="font-weight: 700; text-decoration: none; color: #b7791f;">
                                                        <i class="fas fa-exclamation-circle text-warning" style="margin-right: 8px;"></i>${value['sigla']} - ${value['nome']}
                                                    </a>
                                                    <small style="color: #b7791f; font-size: 11px; display: block; padding-left: 22px; font-weight: 600;">
                                                        ⚠️ ${value['legenda']} (Vencimento: ${value['vencimento_cnh']})
                                                    </small>
                                                </div>
                                                <span class="badge badge-warning" style="font-weight: bold; padding: 5px 10px; color:#fff; background-color:#d69e2e !important;">${value['code']}</span>
                                            </li>
                                        `);
                                    }
                                    // 3. CASO VENCIDO ATÉ 30 DIAS: Vencido, fica vermelho mas DEIXA SELECIONAR
                                    else if (value['situacao'] === 'vencido') {
                                        $('#list-element-driver').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #fdf2f2; border-left: 4px solid #ef4444;">
                                                <div style="flex: 1;">
                                                    <a href="#" class="btn-chose-driver" data-id="${value['id']}" style="font-weight: 700; text-decoration: none; color: #b91c1c;">
                                                        <i class="fas fa-hand-paper text-danger" style="margin-right: 8px;"></i>${value['sigla']} - ${value['nome']}
                                                    </a>
                                                    <small style="color: #ef4444; font-size: 11px; display: block; padding-left: 22px; font-weight: 600;">
                                                        * Habilitação Vencida. Liberada para seleção temporária.
                                                    </small>
                                                </div>
                                                <span class="badge badge-danger" style="font-weight: bold; padding: 5px 10px; background-color:#ef4444 !important;">${value['legenda']}</span>
                                            </li>
                                        `);
                                    }
                                    // 4. CASO BLOQUEADO TOTAL: Passou de 30 dias do vencimento (NÃO DEIXA CLICAR/PAGAR)
                                    else if (value['situacao'] === 'bloqueado') {
                                        $('#list-element-driver').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #fafafa; border-left: 4px solid #475569; opacity: 0.75;">
                                                <div style="flex: 1;">
                                                    <span style="color: #475569; font-weight: 700; display: block;">
                                                        <i class="fas fa-user-times text-secondary" style="margin-right: 8px;"></i>${value['sigla']} - ${value['nome']}
                                                    </span>
                                                    <small style="color: #64748b; font-size: 11px; display: block; padding-left: 22px; font-weight: bold;">
                                                        🚫 Impedido: ${value['legenda']} (${value['vencimento_cnh']})
                                                    </small>
                                                </div>
                                                <span class="badge badge-dark" style="font-weight: bold; padding: 5px 10px; background-color: #475569 !important;">IMPEDIDO</span>
                                            </li>
                                        `);
                                    }
                                    // 5. CASO MOTORISTA INATIVO: id_status = 2 (NÃO DEIXA CLICAR/PAGAR)
                                    else if (value['situacao'] === 'inativo') {
                                        $('#list-element-driver').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #fafafa; border-left: 4px solid #475569; opacity: 0.75;">
                                                <div style="flex: 1;">
                                                    <span style="color: #475569; font-weight: 700; display: block;">
                                                        <i class="fas fa-user-slash text-secondary" style="margin-right: 8px;"></i>${value['sigla']} - ${value['nome']}
                                                    </span>
                                                    <small style="color: #64748b; font-size: 11px; display: block; padding-left: 22px; font-weight: bold;">
                                                        🚫 Usuário INATIVO — sem acesso ao sistema.
                                                    </small>
                                                </div>
                                                <span class="badge badge-dark" style="font-weight: bold; padding: 5px 10px; background-color: #475569 !important;">INATIVO</span>
                                            </li>
                                        `);
                                    }
                                    // 6. CASO MOTORISTA IMPEDIDO: id_status = 3 (NÃO DEIXA CLICAR/PAGAR)
                                    else if (value['situacao'] === 'impedido') {
                                        $('#list-element-driver').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #fafafa; border-left: 4px solid #475569; opacity: 0.75;">
                                                <div style="flex: 1;">
                                                    <span style="color: #475569; font-weight: 700; display: block;">
                                                        <i class="fas fa-ban text-secondary" style="margin-right: 8px;"></i>${value['sigla']} - ${value['nome']}
                                                    </span>
                                                    <small style="color: #64748b; font-size: 11px; display: block; padding-left: 22px; font-weight: bold;">
                                                        🚫 Motorista IMPEDIDO de efetuar carga de veículo.
                                                    </small>
                                                </div>
                                                <span class="badge badge-dark" style="font-weight: bold; padding: 5px 10px; background-color: #475569 !important;">IMPEDIDO</span>
                                            </li>
                                        `);
                                    }
                              });
                          } else {
                              $('#list-element-driver').append(`<li class="list-group-item text-center"><span class="text-danger" style="font-weight: bold;">Nenhum motorista encontrado!</span></li>`);
                          }

                          // Configura o gatilho de clique. (Só funcionará para quem tem a classe .btn-chose-driver)
                          $('.btn-chose-driver').off('click').on('click', async function(e) {
                                e.preventDefault();
                                
                                const id_motorista = $(this).data('id');
                                
                                if (typeof loading === 'function') loading();

                                try {
                                    // 1. FAZ A CHECAGEM INICIAL
                                    const resp = await axios.get(`${url}?inserir-motorista-lista-os=1&id_lista_os=${id_lista_os}&id_efetivo=${id_motorista}`);
                                    const dados = resp.data;
                                    
                                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                                    // 2. SE ELE TIVER VEÍCULO, ABRE O SWEET ALERT DE DECISÃO
                                    if (dados.tem_veiculo) {
                                        
                                        const decisao = await Swal.fire({
                                            title: '<span style="color: #f59e0b;"><i class="fas fa-exclamation-triangle"></i> Atenção</span>',
                                            text: dados.message,
                                            icon: 'question',
                                            showCancelButton: true,
                                            showDenyButton: true,
                                            showCloseButton: true,
                                            confirmButtonColor: '#10b981', // Verde
                                            denyButtonColor: '#3b82f6',    // Azul
                                            cancelButtonColor: '#f1f5f9',  // Cinza
                                            cancelButtonText: '<span style="color: #475569">Cancelar</span>',
                                            confirmButtonText: '<i class="fas fa-car"></i> Sim, atrelar veículo',
                                            denyButtonText: '<i class="fas fa-user"></i> Não, apenas motorista',
                                            customClass: { popup: 'modern-swal-popup' } // Use as classes CSS premium que te passei antes
                                        });
                                        // Preparação do payload para envio POST
                                        const formData = new FormData();
                                        formData.append('confirmar-motorista-veiculo', '1');
                                        formData.append('id_lista_os', id_lista_os);
                                        formData.append('id_efetivo', id_motorista);
                                        // Analisa a decisão do usuário
                                        if (decisao.isConfirmed) {
                                            // "Sim, atrelar veículo"
                                            formData.append('id_veiculo', dados.id_veiculo);
                                        } else if (decisao.isDenied) {
                                            // "Não, apenas motorista" -> Não anexa o id_veiculo no formData
                                        } else {
                                            // Clicou em Cancelar ou no 'X' -> Aborta tudo silenciosamente
                                            return; 
                                        }
                                        // Envia a decisão final para o backend
                                        if (typeof loading === 'function') loading();
                                        
                                        const reqFinal = await axios.post(url, formData);
                                        if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                                        message('success', reqFinal.data.message);

                                    } else {
                                        // 3. SE NÃO TIVER VEÍCULO, SÓ MOSTRA O SUCESSO DA ROTA 1
                                        message('success', dados.message);
                                    }
                                    // Finalizações de tela em comum (Sucesso Limpo ou Sucesso com Veículo)
                                    $('#list-element-driver').html('');
                                    setTimeout(() => {
                                        listarMotoristaVeiculoOs(id_os);
                                    }, 1700);

                                } catch (err) {
                                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                                    console.error("[ERRO INSERIR MOTORISTA]", err);
                                    message('error', 'Falha de comunicação. Não foi possível associar o motorista.');
                                }
                            });
                          /* $('.btn-chose-driver').off('click').on('click', function(e) {
                              e.preventDefault();
                              let id_motorista = $(this).data('id');
                              
                              loading();
                              // Altere o parâmetro da URL conforme o nome da sua rota de inserção de motorista se necessário
                              axios.get(url + `?inserir-motorista-lista-os&id_lista_os=${id_lista_os}&id_efetivo=${id_motorista}`)
                                  .then(resp => {
                                      if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                                      message('success', 'Motorista Escalado com Sucesso!');
                                      $('#list-element-driver').html('');
                                      
                                      setTimeout(() => {
                                          listarMotoristaVeiculoOs(id_os);
                                      }, 1700);
                                  })
                                  .catch(err => {
                                      if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                                      console.error("[ERRO INSERIR MOTORISTA]", err);
                                      message('error', 'Falha ao associar motorista à OS.');
                                  });
                          }); */
                      });
              }, 1000);
          } else {
              $('#list-element-driver').html('');
          }
    })
  })  
  //#################################################################################################################
  $('body').on('click','.btn-escolher-veiculo',function(){
    let id_lista_os = $(this).data('id')
    let id_os = $(this).data('id_os')

    $(this).parent().append(`<input type="text" class="form-control" id="inputCar">
                             <ul class="list-group" id="list-element-car"></ul>`) 

    $(this).remove()

    $('#inputCar').on('keyup',function(){
      let pesquisa = $(this).val() 

      clearTimeout(time)

      $('#list-element-car').html('')

        if (pesquisa != '') {
                time = setTimeout(() => {
                    axios.get(url + `?list-driver-car-modal-views-os&pesquisa=${pesquisa}&id_os=${id_os}`)
                        .then(resp => {
                            // Limpa a lista antes de renderizar os novos resultados da busca
                            $('#list-element-car').html('');

                            if (resp.data['car'] && resp.data['car'] != '') {
                                $.each(resp.data['car'], function(index, value) {
                                    console.log("[VEÍCULO ENCONTRADO]", value);

                                    // 1. Caso 1: Veículo liberado (Sem pendências)
                                    if (value['situacao'] === 'ok') {
                                        $('#list-element-car').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center">
                                                <a href="#" class="btn-chose-car" data-id="${value['id']}" style="font-weight: 700; text-decoration: none;">
                                                    <i class="fas fa-car text-success" style="margin-right: 8px;"></i>${value['placa']} - ${value['modelo']}
                                                </a>
                                                <span class="badge badge-success" style="font-weight: bold; padding: 5px 10px;">${value['legenda']}</span>
                                            </li>
                                        `);
                                    } 
                                    // 🚀 2. Caso 2: AJUSTADO — Veículo com Pagamento Aberto (Deixa clicar e selecionar normalmente)
                                    else if (value['situacao'] === 'bloqueado') {
                                          $('#list-element-car').append(`
                                              <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #fdf2f2; border-left: 4px solid #ef4444; padding: 10px 15px;">
                                                  <div style="min-width: 0; flex: 1;">
                                                      <a href="#" class="btn-chose-car" data-id="${value['id']}" style="font-weight: 700; text-decoration: none; color: #b91c1c; display: block;">
                                                          <i class="fas fa-exclamation-triangle text-danger" style="margin-right: 8px;"></i><strong>${value['placa']}</strong> - ${value['modelo']}
                                                      </a>
                                                      
                                                  </div>
                                                  <span class="badge badge-danger text-uppercase" style="font-weight: bold; padding: 5px 10px; background-color: #ef4444 !important; color: #fff; flex-shrink: 0; margin-left: 10px;">
                                                      ${value['legenda']}
                                                  </span>
                                              </li>
                                          `);
                                      }
                                    // 3. Caso 3: Veículo já adicionado nesta Ordem de Serviço atual (Impedimento real)
                                    else if (value['situacao'] === 'os') {
                                        $('#list-element-car').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #f8fafc;">
                                                <span style="color: #64748b; font-weight: 600;">${value['placa']} - ${value['modelo']}</span>
                                                <span class="badge badge-secondary" style="font-weight: bold; padding: 5px 10px;">${value['legenda']}</span>
                                            </li>
                                        `);
                                    } 
                                    // 4. Caso 4: Veículo Inativo pelo Status Geral (id_status = 2) (Impedimento real)
                                    else if (value['situacao'] === 'inativo') {
                                        $('#list-element-car').append(`
                                            <li class="list-group-item text-left d-flex justify-content-between align-items-center" style="background: #fefcbf; border-left: 4px solid #ecc94b;">
                                                <span style="color: #744210; font-weight: 700;">${value['placa']} - ${value['modelo']}</span>
                                                <span class="badge badge-warning text-uppercase" style="font-weight: bold; padding: 5px 10px; background-color: #d69e2e !important; color: #fff;">
                                                    <a href="#" class="btn-ativar-veiculo-os" data-id="${value['id']}">${value['legenda']}</a>
                                                </span>
                                            </li>
                                        `);
                                    }
                                });
                            } else {
                                $('#list-element-car').append(`<li class="list-group-item text-center"><span class="text-danger" style="font-weight: bold;">Nenhum veículo encontrado!</span></li>`);
                            }

                            // Vincula o evento de clique (Funcionará tanto para o status 'ok' quanto para o 'bloqueado')
                            $('.btn-chose-car').off('click').on('click', function(e) {
                                e.preventDefault();
                                let id_veiculo = $(this).data('id');
                                
                                loading();
                                axios.get(url + `?inserir-veiculo-lista-os&id_lista_os=${id_lista_os}&id_veiculo=${id_veiculo}`)
                                    .then(resp => {
                                        if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                                        message('success', 'Veículo Inserido com Sucesso!');
                                        $('#list-element-car').html('');
                                        
                                        setTimeout(() => {
                                            listarMotoristaVeiculoOs(id_os);
                                        }, 1700);
                                    })
                                    .catch(err => {
                                        if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                                        console.error("[ERRO INSERIR VEÍCULO]", err);
                                        message('error', 'Falha ao associar veículo à OS.');
                                    });
                            });
                        });
                }, 1000);
            } else {
                $('#list-element-car').html('');
            }
      })
  })

// Adicione este bloco no mesmo arquivo onde encontra-se o evento '.btn-escolher-veiculo'
$(document).on('click', '.btn-ativar-veiculo-os', function(evento_clique) {
    evento_clique.preventDefault();
    // Linguagem Ubíqua: capturando a identificação exata do domínio
    let id_veiculo_inativo = $(this).data('id');
    let $input_pesquisa = $('#inputCar');
    // Validação de segurança para garantir que a biblioteca SweetAlert está instanciada
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Ativar Veículo?',
            text: "Deseja realmente ativar este veículo para uso na Ordem de Serviço?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745', // Cor alinhada ao Bootstrap success
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sim, ativar!',
            cancelButtonText: 'Cancelar'
        }).then((resultado_confirmacao) => {            
            if (resultado_confirmacao.isConfirmed) {
                
                if (typeof loading === 'function') loading();
                // Mantendo o padrão arquitetural do projeto (Procedural + Axios via GET)
                // A rota backend sugerida é '?ativar-veiculo-frota-os', certifique-se de capturá-la no _controller.php
                axios.get(url + `?ativar-veiculo-frota-os&id_veiculo=${id_veiculo_inativo}`)
                    .then(resposta_ativacao => {                        
                        if (Swal.close) Swal.close();
                        if (typeof message === 'function') message('success', 'Veículo ativado com sucesso!');                        
                        // Gatilho inteligente: força a re-renderização da lista chamando o evento keyup original
                        // Isso garante que o status venha atualizado do banco sem recarregar a página
                        $input_pesquisa.trigger('keyup');                        
                    })
                    .catch(erro_ativacao => {                        
                        if (Swal.close) Swal.close();
                        console.error("[ERRO ATIVAR VEÍCULO INATIVO]", erro_ativacao);
                        if (typeof message === 'function') message('error', 'Falha ao ativar o veículo.');                        
                    });
            }
        });
    } else {
        console.error("[SISTEMA] SweetAlert não está carregado nesta View.");
    }
});
//#####################################################################################################################################
//função para listar os veículos para pagar dentro do modal da ordem de serviço
function listaVeiculoPagarOs(id_os, id_lista_motorista_veiculo,km_origem) {
    loading(); // Dispara o indicador de processamento nativo
    // Realiza a chamada GET passando as chaves para validação no back-end
    axios.get(url + `?buscar-dados-pagar-veiculo-os&id=${id_os}&id-lista-mv=${id_lista_motorista_veiculo}&km-origem=${km_origem}`)
         .then(resp => {
            console.log("[DEBUG CMG] Retorno do pagamento:", resp.data);
            
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();             
            // 🔹 FLUXO NORMAL: Militar não está no livro, renderiza e exibe o modal padrão
                $('#pagar-veiculo-id-os').val(id_os);         
                $('#pagarVeiculoOsMissaoModal').modal('show');                
                // Alimenta os nós de texto e HTML com o retorno limpo do PHP
                $('#lista-pagar-veiculo-os').html(resp.data.html);
                $('#os-pagamento-motorista').text(resp.data.dados.nome);
                $('#os-pagamento-veiculo').text(resp.data.dados.veiculo);
                $('#os-pagamento-abastecimento').text(resp.data.dados.abastecimento);
                $('#os-pagamento-sinistro').text(resp.data.dados.sinistro);
         })
         .catch(err => {
             if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
             console.error('[Exceção Crítica Get Pagamento]', err);
             message('error', 'Não foi possível buscar as informações operacionais.');
         });
}  
 //Pay car in modal the views
  $('body').on('click','.btn-pagamento-os',function(){
    let id_lista_motorista_veiculo = $(this).data('id')
    let id_os = $(this).data('id_os')    
    //console.log(id_lista_motorista_veiculo,id_os)
    listaVeiculoPagarOs(id_os,id_lista_motorista_veiculo,2)
  })
//#####################################################################################################################################
//Formulário de pagamaneto do veículo dentro do modal de pagar veículo na orde de serviço
    $('#form-pagar-veiculo-os').on('submit',function(e){
      e.preventDefault()
      loading()
      
      const form = new FormData(this)
            form.append('form-pagar-veiculo-os',1)
            
      axios.post(url,form)
          .then(resp =>{console.log(resp.data)
              Swal.close()
              if(resp.data.situacao){
                message('success',resp.data.mensagem)
                setTimeout(() => { 
                    window.location.reload()
                }, 1000);
              }else{
                Swal.fire({
                  text: resp.data.mensagem,
                  icon: "error"
                });
              }            
          })
    })
//#####################################################################################################################################
//#####################################################################################################################################
//#####################################################################################################################################
//Pesquisando Veiculos para selecionar na ordem de serviço
$('.inputCadVeiculoOs').keyup(function(){
    let pesquisa = $(this).val()
    let id_os = $('.inputIdOs').val()
    clearTimeout(time)
    if(pesquisa != ''){
        time = setTimeout(() => {
          listaVeiculosOs(pesquisa,id_os)
      }, 1000);
    }
  })
  //Função para procurar os veiculos
  function listaVeiculosOs(pesquisa,id_os){
    loading()
    axios.get(url+`?pesquisa-veiculo-os&pesquisa=${pesquisa}&id=${id_os}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('.lista-escolha-veiculo-os').html(resp.data)
         })
  }
  //função que lista a tabela de motorista com veículos escolhidos
function listaMotoristaVeiculo(id_os){
    loading()
    axios.get(url+`?lista-tabela-motorista-veiculo&id=${id_os}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('.lista-motorista-veiculo-os').html(resp.data)
         })
  }
  //Botão de adicionar motorista atrelado ao veículo da ordem de serviço
  $('body').on('click','.btn-add-motorista',function(){
    let id_km = $(this).data('id')
    let id_os = $(this).data('id_os')
    loading()
    $('#id-km-veiculo').val(id_km)
    $('#id-os').val(id_os)
    $('#opcao-escolha-motorista').val(1)
    axios.get(url+`?selecionar-motorista-atrelar-veiculo&id=${id_os}`)
                 .then( async resp =>{//console.log(resp.data)
                    Swal.close()
                    $('#buscaAutomaticaMissaoModal').modal('show')
                })
  })
//Excluir motorista veiculo da lista da ordem de serviço
$('body').on('click','.btn-excluir-motorista-veiculo',function(){
    let id_km = $(this).data('id')
    let id_os = $(this).data('id_os')
    loading()
    Swal.fire({
      title: "Tem certeza Exclusão?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "SIM, Certeza!"
    }).then((result) => {
      if (result.isConfirmed) {
        axios.get(url+`?excluir-motorista-veiculo-os&id=${id_km}`)
             .then(resp =>{
              Swal.close()
                message('success','Excluído com sucesso')
                listaMotoristaVeiculo(id_os)
             })
      }
    });
})
//Escolhendo o veículo para a ordem de serviço
$('body').on('click','.link-pesquisa-veiculo-os',function(){
    let id_veiculo = $(this).data('id')
    let id_os = $(this).data('id_os')    
    $('#id-veiculo').val(id_veiculo)
    $('#id-os').val(id_os)
    $('#opcao-escolha-motorista').val(2)
    $('#buscaAutomaticaMissaoModal').modal('show')     
  })
  

  
