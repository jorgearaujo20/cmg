const url = 'app/veiculo/controller.php'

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

//Icon de loading
function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}

// ============================================================================
// ESTADOS VISUAIS (não bloqueiam a tela)
// ============================================================================
function skeletonLinhas(colunas, linhas = 5) {
  let html = ''
  for (let i = 0; i < linhas; i++) {
    let tds = ''
    for (let c = 0; c < colunas; c++) {
      const meio = c > 0 && c < colunas - 1
      tds += `<td class="${meio ? 'd-none d-md-table-cell' : ''}"><span class="cmg-skeleton" style="width:${c === 0 ? '110px' : (c === colunas - 1 ? '60px' : '70%')}"></span></td>`
    }
    html += `<tr aria-hidden="true">${tds}</tr>`
  }
  return html
}

function skeletonBloco(linhas = 4) {
  let html = '<div class="cmg-section" aria-hidden="true">'
  for (let i = 0; i < linhas; i++) {
    html += `<span class="cmg-skeleton" style="width:${[90, 70, 80, 55][i % 4]}%; margin-bottom:12px;"></span>`
  }
  return html + '</div>'
}

function estadoVazio(colspan, icone, titulo, texto) {
  return `<tr class="cmg-empty"><td colspan="${colspan}">
            <div class="cmg-empty__icon"><i class="${icone}"></i></div>
            <div class="cmg-empty__title">${titulo}</div>
            <div class="cmg-empty__text">${texto}</div>
          </td></tr>`
}

// ============================================================================
// LISTA PRINCIPAL + RESUMO DA FROTA
// ============================================================================
let requisicaoLista = null

function lista(pesquisa = '') {
    const $tbody = $('#lista-veiculo')
    if (requisicaoLista) requisicaoLista.abort()
    requisicaoLista = new AbortController()

    $tbody.html(skeletonLinhas(6)).attr('aria-busy', 'true')
    $('#lista-veiculo-legenda').toggle(pesquisa === '')

    return axios.get(url + `?lista&pesquisa=${encodeURIComponent(pesquisa)}`, { signal: requisicaoLista.signal })
        .then(resp => {
            const html = (resp.data && resp.data.lista) ? resp.data.lista.trim() : ''
            if (html) {
                $tbody.html(html)
            } else {
                const textoBusca = $('<div>').text(pesquisa).html()
                $tbody.html(estadoVazio(6, 'fas fa-search', 'Nenhum veículo encontrado', pesquisa ? `Nenhum resultado para “${textoBusca}”.` : 'Nenhum veículo cadastrado.'))
            }
        })
        .catch(error => {
            if (error && error.name === 'CanceledError') return
            console.error(error)
            $tbody.html(estadoVazio(6, 'fas fa-exclamation-triangle', 'Não foi possível carregar a lista', 'Verifique a conexão e tente novamente.'))
        })
        .finally(() => $tbody.removeAttr('aria-busy'))
}

function resumoFrota() {
    return axios.get(url + '?resumo-frota')
        .then(resp => {
            const d = resp.data || {}
            $('#kpi-frota-ativos').text(d.ativos ?? '–')
            $('#kpi-frota-disponiveis').text(d.disponiveis ?? '–')
            $('#kpi-frota-indisponiveis').text(d.indisponiveis ?? '–')
            $('#kpi-frota-inativos').text(d.inativos ?? '–')
        })
        .catch(error => console.error('Erro ao carregar resumo da frota:', error))
}

// Atualiza lista e KPIs mantendo o termo pesquisado
function atualizarTela() {
    lista($('#pesquisa-veiculo').val() || '')
    resumoFrota()
}

// Carga inicial: selects uma única vez (antes eram recarregados a cada busca)
select()
selectMarca()
resumoFrota()
lista()

//input de pesquisar as missões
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

//Preenchimento select marca de veículos
function selectMarca(){
  return axios.get(url+`?select_marca`)
       .then(resp =>{
          $('#cadMarcaVeiculo').html(resp.data.marca)
          $('#editMarcaVeiculo').html(resp.data.marca)
          $('#editModeloVeiculo').html(resp.data.modelo)
       })
}

// Troca de marca recarrega os modelos do MESMO formulário (cadastro ou edição).
// Handler registrado uma única vez (antes era duplicado a cada busca).
$(document).on('change', 'select[name="marca"]', function(){
  const marca = $(this).val()
  const $modelo = $(this).closest('form').find('select[name="modelo"]')

  axios.get(url+`?modelo-referencia&id=${encodeURIComponent(marca)}`)
       .then(resp =>{
          $modelo.html(resp.data)
       })
})
//------------------------------------------------------------
//Abrindo a modal de adicionar modelo do veículo
$('#adicionar-modelo-veiculo').on('click',async function(){
  const id_marca = $('select[name="marca"]').val()
    if(id_marca === 'Selecione'){
      message('warning','Escolha uma Marca de Veículo!')
    }else{
      const { value: modelo } = await Swal.fire({
          input: "text",
          inputLabel: "Se não achou o Modelo do Veículo na lista abaixo, adicione-o",
          inputPlaceholder: "Digite somente o nome do veículo"
        });
          if (modelo) {
            axios.get(url+`?adicionar-modelo-veiculo&id=${encodeURIComponent(id_marca)}&modelo=${encodeURIComponent(modelo)}`)
                 .then(resp =>{
                    Swal.fire('Modelo Adicionado, Escolha novamente a marca para carregar o modelo novo!')
                    $('select[name="marca"]').val('')
                 })
          }
    }
})

//Preenchimento do select
function select(){

    axios.get(url+`?select`)
         .then(resp =>{console.log(resp.data)
            $('#cadCategoriaVeiculo').html(resp.data.categoria)
            $('#cadPatrimonioVeiculo').html(resp.data.patrimonio)
            $('#editCategoriaVeiculo').html(resp.data.categoria)
            $('#editPatrimonioVeiculo').html(resp.data.patrimonio)
            $('#cadLocadoraVeiculo').html(resp.data.locadora)
            $('#editLocadoraVeiculo').html(resp.data.locadora)
         })
}
//Formulário de cadastramento de veículo

  $('#form-adicionar-veiculo').submit(function(e){
      e.preventDefault();
      loading(); // Chama o seu SweetAlert de carregamento

      const form = new FormData(this);
      form.append('form-adicionar-veiculo', 1);
      
      // Supondo que select() seja para atualizar algum componente visual
      if(typeof select === "function") select();

      axios.post(url, form)
          .then(resp => {console.log(resp.data); // Para debug
              Swal.close();
              // resp.data agora contém {sucesso: true/false, erro: 'mensagem'}
              if(resp.data.sucesso){
                  message('success', 'Cadastrado com sucesso');
                  setTimeout(() => {
                      window.location.reload();
                  }, 1800);
              } else {
                  // Aqui exibimos a mensagem exata vinda do PHP (Clean Architecture)
                  // Pode ser "Placa já existe", "Campos obrigatórios" ou "Erro no banco"
                  message('error', resp.data.erro, 3000);                  
                  // Se o erro for especificamente sobre a placa, foca no campo
                  if(resp.data.erro.toLowerCase().includes('placa')){
                      $('#cadPlacaVeiculo').val('').focus();
                  }
              }            
          })
          .catch(err => {console.error(err);
              Swal.close();              
              message('error', 'Erro técnico na requisição.', 2500);
          });
  });

//Abrindo modal de imagem do crlv
$('body').on('click','.btn-imagem-crlv',async function(){
  let id_veiculo = $(this).data('id')
  let situacao = $(this).data('img')
  let anexo = $(this).data('anexo')
  let placa = $(this).data('placa')

  if(situacao == 'edit'){
        const { value: file } = await Swal.fire({
          title: "Selecione Imagem",
          input: "file",
          inputAttributes: {
            "accept": "image/*,.pdf,.pnp,.jpg,.jpeg"
          }
        });
        if (file) {
          loading()

          const form = new FormData()
                form.append('form-imagem-crlv',1)
                form.append('id',id_veiculo)
                form.append('crlv',file)       

          axios.post(url,form)
               .then(resp =>{console.log(resp.data)
                 Swal.close()
                 message('success','CRLV inserida')
                 visualizarDetalheVeiculo(id_veiculo)
               })
        }
  }else{
       
      open(`app/veiculo/crlv/${placa}/${anexo}`,'_blank','popup')
  }
})

//Botão de editar o crlv
$('body').on('click','.btn-edit-crlv',function(){
  let id_veiculo = $(this).data('id')
  loading()

  axios.get(url+`?editar-anexo-crlv&id=${id_veiculo}`)
       .then(async resp =>{console.log(resp.data)
         Swal.close()
         const { value: file } = await Swal.fire({
          title: "Selecione Imagem",
          input: "file",
          inputAttributes: {
            "accept": "image/*,.pdf,.pnp,.jpg,.jpeg"
          }
        });
        if (file) {
          loading()

          const form = new FormData()
                form.append('form-edit-imagem-crlv',1)
                form.append('id',id_veiculo)
                form.append('crlv',file)       

          axios.post(url,form)
               .then(resp =>{console.log(resp.data)
                 Swal.close()
                 message('success','CRLV alterada')
                 visualizarDetalheVeiculo(id_veiculo)
               })
        }
       })
})

//Procedimento para substituir veículo eventuais
$('body').on('click','.procedimento-veiculo-substituto',function(){
   Swal.fire("Para substituição de um veículo de locação eventual tem que dar baixa no veículo que vai ser substituído, sem fechar a locação, em seguida, abre a carga e a ficha de locação do veículo substituto. Quando o veículo substituto for devolvido, dar baixa, fecha a locação dele e também a locação do veículo substituído.");
})

//Função da chamada da visualização detalhes veículo
function visualizarDetalheVeiculo(id_veiculo){
  const $modal = $('#visualizarVeiculoMissaoModal')

  // Abre o modal na hora com esqueleto (sem travar a tela com "Aguarde")
  if (!$modal.hasClass('show')) {
    $('#lista-detalhe-veiculo').html(skeletonBloco(5) + skeletonBloco(4))
    $('#accordion-lista-detalhe').html(skeletonBloco(6))
    $('#btn-visual-veiculo').html('')
    $modal.modal('show')
  }

  return axios.get(url+`?visualizar-detalhes-veiculo&id=${id_veiculo}`)
       .then(resp =>{
          Swal.close()
          $('#lista-detalhe-veiculo').html(resp.data.lista)
          $('#accordion-lista-detalhe').html(resp.data.lista_deslocamento)
          $('#btn-visual-veiculo').html(resp.data.btn)
       })
       .catch(error => {
          console.error(error)
          $('#lista-detalhe-veiculo').html('<div class="cmg-section"><div class="cmg-empty__title">Não foi possível carregar os detalhes.</div><div class="cmg-empty__text">Feche e tente novamente.</div></div>')
          $('#accordion-lista-detalhe').html('')
       })
}
//#########################################################
//Botão para alterar as datas de pagamento e devolução do veículo
  $('body').on('click', '.btn-edit-missao-veiculo', function() {
      const id_km = $(this).data('id_km');

      // 1. Busca os dados atuais do registro
      axios.get(url + `?dados-saida-devolucao-veiculo&id=${id_km}`)
          .then(async resp => {
              console.log("Dados recebidos:", resp.data);

              // Flag para verificar se o veículo já retornou (conforme lógica do back-end)
              const jaRetornou = resp.data.data_chegada && resp.data.data_chegada !== "";

              // 2. Abre o Modal SweetAlert2
              const { value: formValues } = await Swal.fire({
                  title: jaRetornou ? "Saída & Devolução Veículo" : "Editar Saída de Veículo",
                  width: '600px',
                  html: `
                  <div class="container-fluid" style="text-align: left;">
                      <div class="row">
                          <div class="col-md-12">
                              <h5 style="border-bottom: 1px solid #eee; padding-bottom: 5px; color: #1a237e;">
                                  <i class="glyphicon glyphicon-export"></i> Informações de Saída
                              </h5>
                          </div>
                          <div class="form-group col-xs-4">
                              <label>KM Saída:</label>
                              <input type="number" class="form-control" id="km-saida" value="${resp.data.km_saida || ''}">
                          </div>
                          <div class="form-group col-xs-4">
                              <label>Data Saída:</label>
                              <input type="date" class="form-control" id="data-saida" value="${resp.data.data_saida || ''}">
                          </div>
                          <div class="form-group col-xs-4">
                              <label>Hora Saída:</label>
                              <input type="time" class="form-control" id="horario-saida" value="${resp.data.horario_saida || ''}">
                          </div>
                      </div>

                      ${jaRetornou ? `
                      <div class="row" style="margin-top: 15px;">
                          <div class="col-md-12">
                              <h5 style="border-bottom: 1px solid #eee; padding-bottom: 5px; color: #d32f2f;">
                                  <i class="glyphicon glyphicon-import"></i> Informações de Chegada
                              </h5>
                          </div>
                          <div class="form-group col-xs-4">
                              <label>KM Chegada:</label>
                              <input type="number" class="form-control" id="km-chegada" value="${resp.data.km_chegada || ''}">
                          </div>
                          <div class="form-group col-xs-4">
                              <label>Data Chegada:</label>
                              <input type="date" class="form-control" id="data-chegada" value="${resp.data.data_chegada || ''}">
                          </div>
                          <div class="form-group col-xs-4">
                              <label>Hora Chegada:</label>
                              <input type="time" class="form-control" id="horario-chegada" value="${resp.data.horario_chegada || ''}">
                          </div>
                      </div>
                      ` : `
                          <input type="hidden" id="data-chegada" value="">
                          <input type="hidden" id="horario-chegada" value="">
                          <input type="hidden" id="km-chegada" value="">
                      `}
                  </div>
                  `,
                  focusConfirm: false,
                  preConfirm: () => {
                      // Coleta os valores garantindo que existam no DOM
                      const ds = document.getElementById("data-saida").value;
                      const hs = document.getElementById("horario-saida").value;
                      const dc = document.getElementById("data-chegada").value;
                      const hc = document.getElementById("horario-chegada").value;
                      const ks = document.getElementById("km-saida").value;
                      const kc = document.getElementById("km-chegada").value;

                      // Validação de segurança básica
                      if (!ds || !hs || !ks) {
                          Swal.showValidationMessage('Preencha os dados de saída obrigatórios!');
                          return false;
                      }

                      return [ds, hs, dc, hc, ks, kc];
                  }
              });

              // 3. Se o usuário confirmou o modal e passou na validação
              if (formValues) {
                  loading();
                  
                  // Envia os dados via GET (conforme seu back-end espera o explode de 'dados')
                  axios.get(url + `?editar-saida-devolucao-veiculo&id=${id_km}&dados=${formValues}`)
                      .then(resUpdate => {
                          console.log("Resposta Update:", resUpdate.data);
                          Swal.close();

                          if (resUpdate.data) {
                              message('success', 'Dados alterados com sucesso!');
                              setTimeout(() => {
                                  // Chama a função de atualização da view enviando o ID do veículo retornado
                                  visualizarDetalheVeiculo(resUpdate.data);
                              }, 1600);
                          } else {
                              message('error', 'Erro ao atualizar os dados no banco.');
                          }
                      })
                      .catch(err => {
                          Swal.close();
                          console.error("Erro no Update:", err);
                          message('error', 'Falha ao processar atualização.');
                      });
              }
          })
          .catch(err => {
              console.error("Erro ao buscar dados:", err);
              message('error', 'Não foi possível carregar os dados do registro.');
          });
  });

//Botão de impressão para a ficha de locação individual
$('body').on('click','.btn-print-locacao-individual',function(){
  let id_locacao_entrada = $(this).data('id')

    window.open(`app/veiculo/impressao/locacao_individual.php?id=${id_locacao_entrada}`,'_blank','popup')
})

//Botão de editar os dados da locação dos veículos eventuais
$('body').on('click','.btn-editar-locacao',function(){
  let id_locacao_entrada = $(this).data('id')
  loading()

  axios.get(url+`?editar-dados-locacao-entrada&id=${id_locacao_entrada}`)
       .then(resp =>{console.log(resp.data)
         Swal.close()
         $('#locacaoEntradaSaidaModal').modal('show')
         $('#id_locacao_entrada_edit').val(resp.data.id_in)
         $('#id_locacao_saida_edit').val(resp.data.id_out)
         $('#dataAberturaLocacao').val(resp.data.data_in)
         $('#horaAberturaLocacao').val(resp.data.hora_in)
         $('#dataFechamentoLocacao').val(resp.data.data_out)
         $('#horaFechamentoLocacao').val(resp.data.hora_out)
       })
})

//Botão para editar a locação de entrada
$('body').on('click','.btn-editar-locacao-entrada',async function(){
  let id_locacao_entrada = $(this).data('id')
  let data = $(this).data('data')
  let hora = $(this).data('hora')
    
      const { value: formValues } = await Swal.fire({
      title: "Alterar Dados Entrada",
      html: `
        <div class="row">
          <div class="col-12">
            <div class="form-group col-md-12">
                <label>data:</label>
                <input type="date" class="form-control" id="dataAberturaLocacaoEntrada" name="data_in" value="${data}">
            </div>
            <div class="form-group col-md-12">
                <label>Hora:</label>
                <input type="time" class="form-control" id="timeAberturaLocacaoEntrada" name="time_in" value="${hora}">
            </div>
          </div>
        </div>
      `,
      focusConfirm: false,
      preConfirm: () => {
        return [
          document.getElementById("dataAberturaLocacaoEntrada").value,
          document.getElementById("timeAberturaLocacaoEntrada").value
        ];
      }
    });
    if (formValues) {
        loading()

        const form = new FormData()
              form.append('edita-so-locacao-entrada',1)
              form.append('id',id_locacao_entrada)
              form.append('data',formValues[0])
              form.append('hora',formValues[1])
      
        axios.post(url,form)
             .then(resp =>{console.log(resp.data)
               Swal.close()
               visualizarDetalheVeiculo(resp.data)
             })
    }
})

//Botão para adicionar um outro veículo substituto e manter a locação unica
$('body').on('click','.btn-add-locacao-substituto',async function(){
    $('#idLocacaoVeiculo').val($(this).data('id'))
    
    $('#locacaoVeiculoSubstitutoModal').modal('show')
})

//###########################################################
$('#inputCadSeekVeiculoOs').keyup(function(){
  let placa = $(this).val()
  $('#list-veiculo-select').removeClass('d-none')
    clearTimeout(time)

    if(placa != ''){
        time = setTimeout(() => {
          axios.get(url+`?busca-veiculo-substituto-locacao&placa=${placa}`)
               .then(resp =>{console.log(resp.data)
                  $('#list-veiculo-select').html(resp.data)
                  $('.btn-keep-veiculo').on('click',function(){
                    $('#idVeiculo').val($(this).data('id'))
                    $('#inputCadSeekVeiculoOs').val($(this).text())
                    $('#list-veiculo-select').addClass('d-none')
                  })
               })
      }, 1000); 
    } 
})

//#######################################################
$('#form-inserir-veiculo-substituto').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-inserir-veiculo-substituto',1)

  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
        Swal.close()
        $('#locacaoVeiculoSubstitutoModal').modal('hide')
        visualizarDetalheVeiculo(resp.data)
       })
})

//Botão excluir locação eventual
$('body').on('click','.btn-del-locacao',function(){
  let id_locacao_entrada = $(this).data('id')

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

            axios.get(url+`?excluir-locacao-entrada&id=${id_locacao_entrada}`)
                 .then(resp =>{console.log(resp.data)
                    Swal.close()
                    visualizarDetalheVeiculo(resp.data)
                 })
          }
        });
})

//############################################################################
$('body').on('click','.btn-del-substituto-locacao',async function(){
    let id_veiculo_substituto = $(this).data('id')
  console.log(id_veiculo_substituto)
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
                axios.get(url+`?delete-veiculo-substituto&id=${id_veiculo_substituto}`)
                     .then(resp =>{
                       Swal.close()
                       visualizarDetalheVeiculo(resp.data)
                     })
              }
            });
})

//Formulário de editação do dados da locação de entrada e saída de veículos
$('#form-editar-dados-locacao').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-editar-dados-locacao',1)

  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
        Swal.close()
        message('success','Dados alterados')
        setTimeout(() => {
          $('#locacaoEntradaSaidaModal').modal('hide')
          visualizarDetalheVeiculo(resp.data)
        }, 1800);
       })
})

  //Botão de Abrir Locação Veículos Eventuais
  $('body').on('click','.btn-abrir-locacao',function(){
    let id_veiculo = $(this).data('id')
    loading()

    axios.get(url+`?abrir-ficha-locacao&id=${id_veiculo}`)
        .then(resp =>{console.log(resp.data)
          Swal.close()
          $('#cadFichaLocacaoVeiculoModal').modal('show')
          $('#cadFichaLocadoraLocacaoVeiculo').val(resp.data)
          $('#cad_ficha_id_veiculo').val(id_veiculo)
        })
  })

  //Formulário de Locação de inserção do veículo
  $('#form-cadastrar-ficha-locacao').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-cadastrar-ficha-locacao',1)
    
    axios.post(url,form)
        .then(resp =>{console.log(resp.data)
          Swal.close()
          visualizarDetalheVeiculo(resp.data.id_veiculo)
          $('#cadFichaLocacaoVeiculoModal').modal('hide')
          $(this)[0].reset()
        })
  })

//Botão para ativar ou inativar o veículo
$('body').on('click','.btn-ativar-inativar-veiculo',function(){
  let id_veiculo = $(this).data('id')
  let status = $(this).data('status')

    Swal.fire({
      title: `Tem certeza que deseja mudar a situação do veículo?`,
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "SIM, Ceterza!"
    }).then((result) => {
      if (result.isConfirmed) {
        axios.get(url+`?ativar-inativar-veiculo&id=${id_veiculo}&status=${status}`)
             .then(resp =>{
                message('success',`Veículo ${status}`)
                setTimeout(() => {
                  visualizarDetalheVeiculo(id_veiculo)
                  atualizarTela()
                }, 1700);
             })
      }
    });  
})

//Botão de impressão dos detalhes do veículos emporegados ou não
$('body').on('click','.btn-impressao-veiculo',function(){
  let id_veiculo = $(this).data('id')

      Swal.fire({
        title: "Escolha o Modelo de Impressão",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "COMPLETA",
        cancelButtonText: "SIMPLES"
      }).then((result) => {console.log(result)
        if (result.isConfirmed) {
          window.open(`app/veiculo/impressao/detalhe_veiculo.php?id=${id_veiculo}&print=1`,'_blank','popup')
        }else if(result.dismiss == 'cancel'){
          window.open(`app/veiculo/impressao/detalhe_veiculo.php?id=${id_veiculo}&print=2`,'_blank','popup')
        }        
      });
})

//Botão de devolução do veículo para locadora
$('body').on('click','.btn-devolucao-veiculo-locadora',function(){
  let id_locacao_entrada = $(this).data('id')
  loading()

  axios.get(url+`?dados-locadora-veiculo-entrada&id=${id_locacao_entrada}`)
       .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#devFichaLocadoraLocacaoVeiculo').val(resp.data.locadora)
            $('#entFichaLocadoraLocacaoVeiculo').val(resp.data.locadora)
            $('#id_locacao_entrada').val(id_locacao_entrada)
            $('#entFichaDataLocacaoVeiculo').val(resp.data.data)
            $('#entFichaHoraLocacaoVeiculo').val(resp.data.hora)
            $('#entFichaKmInicialLocacaoVeiculo').val(resp.data.km)
            $('#devFichaLocacaoVeiculoModal').modal('show')
    })
})

//Botão de visualização dos detalhes do veículo
$('body').on('click','.btn-visual',function(e){
    e.preventDefault()
    let id_veiculo = $(this).data('id')
    // Vindo da lista "Veículos em missão": fecha a lista antes de abrir os detalhes
    if ($(this).closest('#listaDisponibilidadeModal').length) {
      $('#listaDisponibilidadeModal').modal('hide')
    }
    // Recarrega os selects para a edição refletir modelos recém-adicionados
    select()
    selectMarca()

    visualizarDetalheVeiculo(id_veiculo)
})



//Botão de editar veiculo
$('body').on('click','.btn-editar-veiculo',function(){
    let id_veiculo = $(this).data('id')
    loading()

    $('#visualizarVeiculoMissaoModal').modal('hide')

    axios.get(url+`?editar-veiculo&id=${id_veiculo}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#visualizarVeiculoMissaoModal').on('hidden.bs.modal', function (e) {
                $('body').addClass('modal-open');
            })
            $('#editarVeiculoMissaoModal').modal('show')
            $('#editIdVeiculo').val(resp.data.id)
            $('#editPlacaVeiculo').val(resp.data.placa)
            $('#editModeloMarcaVeiculo').val(resp.data.modelo)
            $('#editCategoriaVeiculo').val(resp.data.id_categoria)
            $('#editPatrimonioVeiculo').val(resp.data.id_pertence)
            $('#editMarcaVeiculo').val(resp.data.id_marca_veiculo)
            $('#editModeloVeiculo').val(resp.data.id_modelo_veiculo)
            $('#editDescricaoVeiculo').val(resp.data.veiculo_descricao || '')

            // Escopo restrito ao modal de edição (antes alterava também o modal de cadastro)
            const $edit = $('#editarVeiculoMissaoModal')
            $edit.find('.mostrar-tipo-patrimonio').toggleClass('d-none', resp.data.id_pertence != 2)
            if(resp.data.id_tipo_patrimonio == 1){
              $('#editRadioPatrimonioFixo').prop('checked',true)
              $edit.find('.mostrar-opcao-locadora').addClass('d-none')
              $('#editLocadoraVeiculo').prop('required',false)
            }else{
              $('#editRadioPatrimonioEventual').prop('checked',true)
              $edit.find('.mostrar-opcao-locadora').removeClass('d-none')
              $('#editLocadoraVeiculo').prop('required',true)
            }

            // Abastecimento: marca a opção correspondente (sem valor → nenhuma marcada)
            const radiosAbastecimento = {
              'CARTAO': '#editRadioAbastecimentoCartao',
              'CTF': '#editRadioAbastecimentoCtf',
              'CARTAO/CTF': '#editRadioAbastecimentoCartaoCtf',
              'ELETRICO': '#editRadioAbastecimentoEletrico'
            }
            $edit.find('input[name="abastecimento"]').prop('checked', false)
            if (radiosAbastecimento[resp.data.abastecimento]) {
              $(radiosAbastecimento[resp.data.abastecimento]).prop('checked', true)
            }
            $('#editLocadoraVeiculo').val(resp.data.locadora)
            $('#editRenavamVeiculo').val(resp.data.renavam)
            $('#editCorVeiculo').val(resp.data.cor)
            $('#editAnoVeiculo').val(resp.data.ano)
            $('#editCartaoVeiculo').val(resp.data.numero_cartao)
         })
})

//Formulário de editar de veículo
 $('#form-editar-veiculo').submit(function(e) {
    e.preventDefault();
    loading(); 

    const form = new FormData(this);
    form.append('form-editar-veiculo', 1);

    axios.post(url, form)
        .then(resp => {console.log(resp.data);
            const dados = resp.data;
            
            if (dados.sucesso) {
                Swal.close();
                $('#editarVeiculoMissaoModal').modal('hide');
                
                setTimeout(() => {
                    $('#editarVeiculoMissaoModal').on('hidden.bs.modal', function() {
                        if ($('.modal.show').length > 0) {$('body').addClass('modal-open');
                        }
                    });
                    
                    message('success', 'Alterado com sucesso'); 
                    
                    // Atualiza a listagem geral (mantendo o termo pesquisado) e os KPIs
                    atualizarTela();
                }, 500);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro na Edição',
                    text: dados.erro || 'Não foi possível atualizar os dados.',
                    confirmButtonColor: '#d33'
                });
            }
        })
        .catch(error => {
            console.error(error);
            Swal.fire("Erro Crítico", "Falha na comunicação com o servidor.", "error");
        });
});

//Exclusão do veículo
$('body').on('click','.btn-delete-veiculo',function(){
    let id_veiculo = $(this).data('id')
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
          axios.get(url+`?excluir-veiculo&id=${id_veiculo}`)
               .then(resp =>{
                    Swal.close()
                    if(resp.data){
                      message('success','Excluído com sucesso')
                      setTimeout(() => {
                          window.location.reload()
                      }, 1800);
                    }else{
                      message('error','Esse veículo não pode ser EXCLUÍDO')
                    }
               })
        }

      });
})



//Seleção para selecionar o patrimonio locado (afeta apenas o formulário de origem)
$('select[name="patrimonio"]').change(function(){

  const patrimonioVeiculo = $(this).val()
  const $form = $(this).closest('form')

      switch (patrimonioVeiculo) {
        case '1':
          $form.find('.mostrar-abastecimento').removeClass('d-none')
          $form.find('.mostrar-tipo-patrimonio').addClass('d-none')
          break;
        case '2':
          $form.find('.mostrar-tipo-patrimonio').removeClass('d-none')
          $form.find('.mostrar-abastecimento').removeClass('d-none')
          break;
        default:
            $form.find('.mostrar-tipo-patrimonio').addClass('d-none')
            $form.find('.mostrar-opcao-locadora').addClass('d-none')
          break;
      }
})


document.addEventListener('change', function(e) {
    // Verifica se o alvo do clique é o rádio 'tipo_patrimonio'
    if (e.target && e.target.name === 'tipo_patrimonio') {

        const valor = e.target.value;
        // Correção: usa o select/contêiner do próprio formulário (cadastro ou edição)
        const form = e.target.closest('form');
        const selectLocadora = form.querySelector('select[name="locadora"]');
        const containerLocadora = form.querySelector('.mostrar-opcao-locadora');

        if (valor === '2') {
            // 1. Mostra o container (Removendo a classe d-none do Bootstrap)
            containerLocadora.classList.remove('d-none');            
            // 2. Torna o select obrigatório
            selectLocadora.required = true;            
            // Opcional: Garante que o select não tenha um valor 'falso positivo' como "0"
            if(selectLocadora.value === "0") selectLocadora.value = "";
            
        } else {
            // 1. Esconde o container
            containerLocadora.classList.add('d-none');            
            // 2. Remove a obrigatoriedade
            selectLocadora.required = false;            
            // 3. Limpa o valor para evitar envio de dados incorretos
            selectLocadora.value = "";
        }
    }
});

//Botão para ativar/inativar a situação do veiculo

$('body').on('click','.btn-status-veiculo',function(){
  let id_veiculo = $(this).data('id')
  let status = $(this).data('status')
  loading()

  let titleStatus = status == 1 ? 'INATIVAR' : 'ATIVAR'

  Swal.fire({
    title: `${titleStatus} veículo?`,
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SIM, Convicto!"
  }).then((result) => {
    if (result.isConfirmed) {
      axios.get(url+`?mudar-status-veiculo&id=${id_veiculo}&status=${status}`)
           .then(resp =>{
                Swal.close()
                message('success',`Veículo ${titleStatus}`)
                visualizarDetalheVeiculo(id_veiculo)
           })
    }
  });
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

//Formulario de cadastramento de sinistro no veículo
$('#form-sinistro-veiculo').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-sinistro-veiculo',1)

  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
          let id_os_oficina = resp.data
          Swal.close()
          $(this)[0].reset()
          message('success','Sinistro Inserido')
          $('#sinistroVeiculoMissaoModal').modal('hide')
          setTimeout(() => {
              axios.get(url+`?abertura-os-ofinica&id=${id_os_oficina}`)
                   .then(resp =>{console.log(resp.data)
                      $('#visualOsOficinaMissaoModal').modal('show')
                      $('#visualNumeroOsOf').val(resp.data.numero_os)
                   })    
          }, 1800);                        
       })
})

//botão de detalhes do sinistro dentro do modal de visualização
$('body').on('click','.btn-modal-detalhe-sinistro',function(){
  let id_veiculo = $(this).data('id')
  loading()

  axios.get(url+`?detalhe-sinistro-veiculo&id=${id_veiculo}`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          Swal.fire(resp.data.sinistro);
       })
})

//Formulario de cadastramento da devolução do veículo
$('#form-devolucao-ficha-locacao').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-devolucao-ficha-locacao',1)

  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          message('success','Devolução do veículo realizado')
          setTimeout(() => {
              window.location.reload()
          }, 1800);            
       })
})

//Botão "Veículos em missão": lista veículos ativos com saída em aberto (regra do endpoint existente)
$('#btn-veiculos-em-missao').on('click', function(e) {
    e.preventDefault()
    const $corpo = $('#lista-veiculo-disponibilidade')
    $corpo.html(skeletonBloco(6))
    $('#listaDisponibilidadeModal').modal('show')

    axios.get(url + '?disponibilidade-veiculo&disponibilidade=2')
         .then(resp => {
            const itens = (resp.data && resp.data.lista) ? resp.data.lista : []
            if (!itens.length) {
              $corpo.html(`<div class="cmg-empty" style="text-align:center; padding:32px 0;">
                              <div class="cmg-empty__icon"><i class="fas fa-check"></i></div>
                              <div class="cmg-empty__title">Nenhum veículo em missão</div>
                              <div class="cmg-empty__text">Todos os veículos ativos estão na base.</div>
                           </div>`)
              return
            }
            const esc = (t) => $('<div>').text(t ?? '').html()
            const linhas = itens.map(v => `
                <li>
                  <div class="cmg-vehicle">
                    <span class="cmg-plate">${esc(v.placa)}</span>
                    <span class="cmg-vehicle__model">${esc(v.modelo)}</span>
                  </div>
                  <a href="#" class="btn-visual cmg-link" data-id="${esc(v.id)}"><i class="fas fa-eye"></i> Ver</a>
                </li>`).join('')
            $corpo.html(`<div class="cmg-vlist__total"><span>Total em missão</span><span class="cmg-pill cmg-pill--indisponivel">${itens.length}</span></div>
                         <ul class="cmg-vlist">${linhas}</ul>`)
         })
         .catch(error => {
            console.error(error)
            $corpo.html('<div class="cmg-empty__title">Não foi possível carregar a lista.</div>')
         })
})

//Botão "Análise de pico" de veículos fora da base
$('#btn-analise-pico').on('click', async function(e) {
    e.preventDefault()
    
    // 1. Abre o SweetAlert para escolher as datas (Visual Moderno)
    const { value: formValues } = await Swal.fire({
        title: '<h3 style="color: #2b6cb0; font-weight: bold; margin-bottom: 0;">Análise de Frota</h3>',
        html: `
            <p style="font-size: 14px; color: #718096; margin-bottom: 20px;">Selecione o período para descobrir o dia de maior pico de veículos fora da base.</p>
            
            <div style="display: flex; gap: 15px; justify-content: center; align-items: center; margin-top: 10px; background: #f7fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">
                <div style="text-align: left; width: 45%;">
                    <label style="font-size: 12px; color: #4a5568; font-weight: bold; display: block; margin-bottom: 5px;"><i class="far fa-calendar-alt"></i> Data Inicial</label>
                    <input type="date" id="swal-data-inicio" class="swal2-input" style="width: 100%; margin: 0; height: 40px; font-size: 14px; border-radius: 8px;">
                </div>
                
                <span style="color: #a0aec0; margin-top: 20px; font-weight: bold;">Até</span>
                
                <div style="text-align: left; width: 45%;">
                    <label style="font-size: 12px; color: #4a5568; font-weight: bold; display: block; margin-bottom: 5px;"><i class="far fa-calendar-check"></i> Data Final</label>
                    <input type="date" id="swal-data-fim" class="swal2-input" style="width: 100%; margin: 0; height: 40px; font-size: 14px; border-radius: 8px;">
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-search"></i> Pesquisar Pico',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#3182ce',
        cancelButtonColor: '#e2e8f0',
        customClass: {
            cancelButton: 'text-dark'
        },
        background: '#ffffff',
        backdrop: `rgba(43, 108, 176, 0.2)`, // Fundo levemente azulado
        preConfirm: () => {
            const inicio = document.getElementById('swal-data-inicio').value;
            const fim = document.getElementById('swal-data-fim').value;
            
            // Validações em tempo real dentro do modal
            if (!inicio || !fim) {
                Swal.showValidationMessage('<i class="fas fa-exclamation-triangle"></i> Por favor, preencha as duas datas!');
                return false;
            }
            if (inicio > fim) {
                Swal.showValidationMessage('<i class="fas fa-exclamation-circle"></i> A Data Inicial não pode ser maior que a Final!');
                return false;
            }
            return { data_inicio: inicio, data_fim: fim };
        }
    });

    // Se o usuário clicou em pesquisar e os dados passaram na validação
    if (formValues) {
        
        // 2. Chama a animação de Loading visualmente agradável
        Swal.fire({
            title: 'Analisando Histórico...',
            html: '<span style="color: #718096; font-size: 14px;">Cruzando dados de saídas e retornos.</span>',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            // 3. Faz a requisição ao Backend via AXIOS
            const resp = await axios.get(url + `?analise_pico=true&data_inicio=${formValues.data_inicio}&data_fim=${formValues.data_fim}`);
            
            if (resp.data.status === 'sucesso') {
                
                // 4. Modal de Sucesso: Mostra o resultado de forma inovadora
                Swal.fire({
                    icon: 'success',
                    title: '<h2 style="color: #276749; margin-bottom: 0;">Resultado da Análise</h2>',
                    html: `
                        <div style="background: linear-gradient(135deg, #f0fff4 0%, #c6f6d5 100%); border: 1px solid #9ae6b4; padding: 25px 20px; border-radius: 15px; margin-top: 15px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                            
                            <p style="font-size: 14px; color: #2f855a; margin-bottom: 5px; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">Dia de Maior Movimento</p>
                            <div style="font-size: 28px; font-weight: 900; color: #22543d; margin-bottom: 15px;">
                                <i class="far fa-calendar-alt text-success"></i> ${resp.data.dia}
                            </div>
                            
                            <hr style="border-color: rgba(72, 187, 120, 0.3); margin: 15px 0;">
                            
                            <p style="font-size: 13px; color: #2f855a; margin-bottom: 5px;">Veículos Simultâneos Fora da Base</p>
                            <div style="font-size: 42px; font-weight: 900; color: #38a169; line-height: 1;">
                                ${resp.data.quantidade}
                                <span style="font-size: 16px; font-weight: 600; vertical-align: middle;">veículos</span>
                            </div>
                        </div>
                    `,
                    confirmButtonColor: '#38a169',
                    confirmButtonText: '<i class="fas fa-check"></i> Concluir'
                });
                
            } else {
                message('error', resp.data.mensagem || 'Erro ao calcular indicador.', 3500);
            }
        } catch (error) {
            message('error', 'Falha de comunicação com o servidor.', 3000);
            console.error("Erro Axios:", error);
        }
    }
});


//Destravando o modal 
$(document).on('hidden.bs.modal', '.modal', function () {
    // Verifica se ainda existe alguma modal aberta após fechar uma
    if ($('.modal.show').length > 0) {
        $('body').addClass('modal-open');
    }
});

//Efetuar pagamento do veiculo locado
$('body').on('click','.btn-locacao-pagamento',function(){
  const id_locacao_entrada = $(this).data('id')
  const id_veiculo = $(this).data('id-veiculo')
  //console.log(id_veiculo)
  Swal.fire({
    title: "Tem certeza que deseja confirmar o PAGAMENTO?",
    text: "A confirmação do pagamento da locação do veículo!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SIM!"
  }).then((result) => {
    if (result.isConfirmed) {
      loading()
      axios.get(url+`?confirmacao-pagamento-locacao&id=${id_locacao_entrada}`)
           .then(resp =>{//console.log(resp.data)
            Swal.close()
            message('success','Confirmação do Pagamento Realizada!')
            setTimeout(() => {
              visualizarDetalheVeiculo(id_veiculo)
            }, 1600);
           })
    }
  })
})