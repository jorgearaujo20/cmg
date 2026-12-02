const url = 'app/oficina/home/controller.php'
let time = null

//#################################################
    $('textarea').css('min-height', '150px');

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

//################################################### O.S SINISTRO ###############################################################
//################################################################################################################################

//Função chamada da lista tela principal
function lista(pesquisa = ''){
  loading()

  axios.get(url+`?lista-sinistro&pesquisa=${pesquisa}`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          $('#lista-os-sinistro').html(resp.data.lista)
          listaRevisaoVeiculo()
       })
}

lista()

//input de pesquisar as missões
$('#pesquisa-os-sinistro').keyup(function(){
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

//############################################################################
function listaRevisaoVeiculo(){
  loading()

  axios.get(url+`?lista-revisao-veiculo`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          let html = '';

          revisaoHoje     = resp.data.hoje.veiculos;
          revisaoProximo  = resp.data.proximo.veiculos;
          revisaoAtrasado = resp.data.atrasado.veiculos;

          if(resp.data.hoje.total > 0){
            html += `<div class="alert alert-danger" role="alert">
                      <button type="button" class="btn btn-revisao-hoje position-relative" onclick="abrirModal('Revisões Hoje', revisaoHoje)">
                        Revisão no Limite
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                          ${resp.data.hoje.total}
                          <span class="visually-hidden">unread messages</span>
                        </span>
                      </button>
                     </div>`
          }
          
          if(resp.data.proximo.total > 0){
              html += `<div class="alert alert-warning" role="alert">
                      <button type="button" class="btn btn-revisao-proximo position-relative"  onclick="abrirModal('Revisões Limite', revisaoProximo)">
                        Revisão próximo do Limite
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                          ${resp.data.proximo.total}
                        </span>
                      </button>
                     </div>`
          }
          
          if(resp.data.atrasado.total > 0){
              html += `<div class="alert alert-danger" role="alert">
                      <button type="button" class="btn btn-revisao-proximo position-relative" onclick="abrirModal('Revisões Atrasado', revisaoAtrasado)">
                        Revisão passou do Limite
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info">
                          ${resp.data.atrasado.total}
                        </span>
                      </button>
                     </div>`
          }

          $('#alert-revisao-veiculo').html(html)
       })
}
//#############################################################################
  function abrirModal(titulo, veiculos) {

    console.log(titulo,veiculos)

      $('#visualizarRevisaoVeiculoModal').modal('show');
      $('#visualizarRevisaoVeiculoTitle').text(titulo);

      let linhas = '';

      veiculos.forEach(v => {
          linhas += `
                      <tr data-placa="${v.veiculo.toUpperCase()}">
                          <td>${v.veiculo}</td>
                          <td class="text-center">${v.km_atual}</td>
                          <td class="text-center">${v.km_revisao}</td>
                          <td class="text-center">
                            <button class="btn btn-mudar-km-revisao btn-warning" data-id="${v.id_veiculo}" data-km="${v.km_revisao}">
                               Alterar KM
                            </button>
                          </td>
                      </tr>`;
      });      
      
      $('#lista-revisao-veiculo').html(linhas);
  }
//---------------------------------------------------------------------------
$(document).on('keyup','#pesquisa-revisao-veiculo',function () {    

    let valor = $(this).val().toUpperCase();

    $('#lista-revisao-veiculo tr').each(function () {

        let placa = $(this).data('placa');

        if (placa.includes(valor)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});
//---------------------------------------------------------------------------
$('body').on('click','.btn-mudar-km-revisao',async function(){
  let id_veiculo = $(this).data('id')
  let km_revisao = $(this).data('km')

  const { value: formValues } = await Swal.fire({
      title: "Altere o KM Revisão",
      html: `<input type="number" class="form-control" id="km-revisao" value="${km_revisao}">`,
      focusConfirm: false,
      preConfirm: () => {
        return document.getElementById("km-revisao").value
      }
    });
    if (formValues) {
       loading()
       axios.get(url+`?alterar-km-revisao&id=${id_veiculo}&km=${formValues}`)
            .then(resp =>{console.log(resp.data)
              Swal.close()
              message('success','Km Revisão Alterado')
              setTimeout(() => {
                window.location.reload()
              }, 1800);
            })
    }
})


//############################################################################
function visualizacaoDadosOsSinistro(id_os_oficina,patrimonio){
  loading() 

   axios.get(url+`?detalhe-os-sinistro&id=${id_os_oficina}`)
        .then(resp =>{console.log(resp.data)
          Swal.close()  
            listaNomeSelect()
            $('.id_os_oficina').val(id_os_oficina)
            $('.id_tipo_servico').val(resp.data.dados.tipo_servico)
            $('.visualNumeroOsOf').val(resp.data.dados.numero_os)
            $('.situacao-preenchida-situacao-os').html(resp.data.dados.situacao)
            $('.observacao-preenchida-os').html(resp.data.dados.observacao)
            $('.lista-preenchida-sinistro-veiculo-os').html(resp.data.lista_preenchida_condutor)
            $('.lista-preenchida-chefe-operacoes-os').html(resp.data.lista_preenchida_chefe_operacao)
            $('#btn-imprimir').html(resp.data.btn)
          if(patrimonio == '1'){
            $('#resolverOsOficinaFrotaMissaoModal').modal('show')
            os_frota_avaliacao(id_os_oficina,resp.data.dados.tipo_servico)
            os_frota_controle(id_os_oficina,resp.data.dados.tipo_servico)
            os_frota_conclusao(id_os_oficina,resp.data.dados.tipo_servico)
            os_frota_btn_finalizar(id_os_oficina,resp.data.dados.tipo_servico)
            $('#btn-os-frota-avaliacao').text('Concluir').addClass('btn-success')
            $('#btn-os-frota-controle').text('Concluir').addClass('btn-success')
            $('#btn-os-frota-conclusao').text('Concluir').addClass('btn-success')
          }else{
            $('#resolverOsOficinaLocadoMissaoModal').modal('show')
            os_locado_avaliacao(id_os_oficina,resp.data.dados.tipo_servico)
            os_locado_controle(id_os_oficina,resp.data.dados.tipo_servico)
            os_locado_conclusao(id_os_oficina,resp.data.dados.tipo_servico)
            os_locado_btn_finalizar(id_os_oficina,resp.data.dados.tipo_servico)
            $('#btn-os-locado-avaliacao').text('Concluir').addClass('btn-success')
            $('#btn-os-locado-controle').text('Concluir').addClass('btn-success')
            $('#btn-os-locado-conclusao').text('Concluir').addClass('btn-success')
            $('#btn-finalizar-os-locados').prop('disabled',false)
          }          
        })
}

//######################################################
$('body').on('click','.btn-resolver-os-sinistro',function(){
  let id_os_oficina = $(this).data('id')
  let patrimonio = $(this).data('patrimonio')
  //console.log(id_os_oficina,patrimonio)
  visualizacaoDadosOsSinistro(id_os_oficina,patrimonio)
})

//######################################################
$('body').on('click','.btn-visual-os-sinistro',function(){
  let id_os_oficina = $(this).data('id')
  let tipo_os = $(this).data('tipo')

    Swal.fire({
      title: "Escolha uma opção?",
      showDenyButton: true,
      showCancelButton: false,
      confirmButtonText: "IMPRIMIR",
      denyButtonText: `ANEXOS`
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.open(`/app/oficina/imprimir/os_oficina.php?id=${id_os_oficina}&tipo=${tipo_os}`,'_blank','popup')
      } else if (result.isDenied) {
        axios.get(url+`?documentos-anexos&id=${id_os_oficina}`)
             .then(async resp =>{console.log(resp.data)
               const { value: formValues } = await Swal.fire({
                  title: "ANEXOS DOCUMENTOS",
                  html: `<div class="row">
                            <div class="col-sm-12 col-md-12 col-xs-12">
                              ${resp.data[0]} ${resp.data[1]} ${resp.data[2]}
                            </div>
                        </div>`,
                  focusConfirm: false,
                });
             })        
      }
  });  
})

//###################################################################
function listaNomeSelect(){
  axios.get(url+`?select-nome`)
       .then(resp =>{//console.log(resp.data)
          $('.selectNomeOs').html(resp.data)
       })
}

//####################################################################################
//###################### FORMULÁRIO DOS VEÍCULOS LOCADOS #############################
//####################################################################################

//#####################################################################################
$('#form-cad-locado-avaliacao-oficina-os').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-locado-avaliacao-oficina-os',1)

  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          message('success','Incluído as Informações')
          os_locado_avaliacao(resp.data[0],resp.data[1])
       })
})

//###################################################################################
$('#form-cad-locado-controle-os').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-locado-controle-os',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Incluído as Informações')
          os_locado_controle(resp.data[0],resp.data[1])
       })
})

//###################################################################################
$('#form-cad-locado-conclusao').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-locado-conclusao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Incluído as Informações')
          os_locado_conclusao(resp.data[0],resp.data[1])
       })
})

//#############################################################################################
$('#form-locado-finalizar-os').on('submit',function(e){
  e.preventDefault()

  const form = new FormData(this)
        form.append('form-locado-finalizar-os',1)
  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
         if(!resp.data){
          message('error','O.S não pode ser finalizada sem concluir todas as etapas',3000)
         }else{
          message('success','O.S finalizada!')
          setTimeout(() => {
             window.location.reload()
          }, 1700);
         }          
       })
})

//########################################################################################
//############################# FUNÇÕES DAS OS LOCADOS  ##################################
//########################################################################################
function os_locado_avaliacao(id_os_oficina,tipo_servico){
  $('#id_os_avaliacao_locado').val(id_os_oficina)
  $('#id_tipo_servico_avaliacao_locado').val(tipo_servico)
  
  axios.get(url+`?os_oficina_avalicoes&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)
          if(resp.data != ''){            
            $('#cadNomeAvaliacaoOficinaOs').val(resp.data.id_efetivo)
            $('#cadDataAvaliacaoOficinaOs').val(resp.data.data)
            $('#cadDescricaoAvaliacaoOs').val(resp.data.descricao)
            $('input[name="encaminhamento_locado"]').each(function(){
              let val = $(this).val()
              if(val == resp.data.encaminhamento) $(this).prop('checked',true)
            })
            $('#btn-os-locado-avaliacao').text('Alterar').addClass('btn-warning')
          }
       })
}

//##########################################################################################
function os_locado_controle(id_os_oficina,tipo_servico){
  $('#id_os_controle_locado').val(id_os_oficina)
  $('#id_tipo_servico_controle_locado').val(tipo_servico)

  axios.get(url+`?os_locado_controles&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)
          if(resp.data != ''){            
            $('#cadNomeControleAdmOs').val(resp.data.id_efetivo)
            $('#cadDataControleAdmOs').val(resp.data.data)
            $('#cadDescricaoAdmOs').val(resp.data.descricao)
            $('input[name="conclusao_adm"]').each(function(){
              let val = $(this).val()
              if(val == resp.data.encaminhamento) $(this).prop('checked',true)
            })
            $('#btn-os-locado-controle').text('Alterar').addClass('btn-warning')
          }
       })
}

//##########################################################################################
function os_locado_conclusao(id_os_oficina,tipo_servico){
  $('#id_os_conclusao_locado').val(id_os_oficina)
  $('#id_tipo_servico_conclusao_locado').val(tipo_servico)

  axios.get(url+`?os_locado_conclusao&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)
          if(resp.data != ''){          
            $('#cadNomeLocadoConclusaoOs').val(resp.data.id_efetivo)
            $('#cadKmLocadoConclusaoOs').val(resp.data.km)
            $('#cadDataLocadoConclusaoOs').val(resp.data.data)
            $('#cadDescricaoConclusaoOs').val(resp.data.descricao)
            $('input[name="conclusao"]').each(function(){
              let val = $(this).val()
              if(val == resp.data.conclusao) $(this).prop('checked',true)
            })
            $('#btn-os-locado-conclusao').text('Alterar').addClass('btn-warning')
            $('#btn-finalizar-os-locados').removeClass('d-none')
          }
       })
}

//#############################################################################################
function os_locado_btn_finalizar(id_os_oficina,tipo_servico){
  $('#id_os_finalizar_locado').val(id_os_oficina)
  $('#id_tipo_servico_finalizar_locado').val(tipo_servico)

  axios.get(url+`?os_locado_btn_finalizar&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)          
          if(resp.data){
            $('#btn-finalizar-os-locados').removeClass('d-none')
          }
       })
}

//####################################################################################
//###################### FORMULÁRIO DOS VEÍCULOS FROTA #############################
//####################################################################################

//#####################################################################################
$('#form-cad-frota-avaliacao').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-frota-avaliacao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Incluído as Informações')
          os_frota_avaliacao(resp.data[0],resp.data[1])
       })
})

//###################################################################################
$('#form-cad-frota-controle').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-frota-controle',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Incluído as Informações')
          os_frota_controle(resp.data[0],resp.data[1])
       })
})

//###################################################################################
$('#form-cad-frota-conclusao').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-frota-conclusao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Incluído as Informações')
          os_frota_conclusao(resp.data[0],resp.data[1])
       })
})

//#############################################################################################
$('#form-frota-finalizar-os').on('submit',function(e){
  e.preventDefault()

  const form = new FormData(this)
        form.append('form-frota-finalizar-os',1)
  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
        if(!resp.data){
          message('error','O.S não pode ser finalizada sem concluir todas as etapas',4000)
         }else{
          message('success','O.S finalizada!')
          setTimeout(() => {
             window.location.reload()
          }, 1700);
         }
       })
})

//########################################################################################
//############################# FUNÇÕES DAS OS FROTA  ##########################################
//########################################################################################
function os_frota_avaliacao(id_os_oficina,tipo_servico){
  $('#id_os_avaliacao_frota').val(id_os_oficina)
  $('#id_tipo_servico_avaliacao_frota').val(tipo_servico)

  axios.get(url+`?os_frota_avalicoes&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)
          if(resp.data != ''){            
            $('#cadNomeAvaliacaoFrotaOs').val(resp.data.id_efetivo)
            $('#cadDataAvaliacaoFrotaOs').val(resp.data.data)
            $('#cadDescricaoAvaliacaoFrota').val(resp.data.descricao)
            $('input[name="encaminhamento_frota"]').each(function(){
              let val = $(this).val()
              if(val == resp.data.encaminhamento) $(this).prop('checked',true)
            })
            $('#btn-os-frota-avaliacao').text('Alterar').addClass('btn-warning')
          }
       })
}

//##########################################################################################
function os_frota_controle(id_os_oficina,tipo_servico){
  $('#id_os_controle_frota').val(id_os_oficina)
  $('#id_tipo_servico_controle_frota').val(tipo_servico)

  axios.get(url+`?os_frota_controles&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)
          if(resp.data != ''){            
            $('#cadNomeControleAlmoOs').val(resp.data.id_efetivo)
            $('#cadSmvControleAlmoOs').val(resp.data.smv)
            $('#cadDataControleAlmoOs').val(resp.data.data)
            $('#cadDescricaoAlmoOs').val(resp.data.descricao)
            $('#btn-os-frota-controle').text('Alterar').addClass('btn-warning')
          }
       })
}

//##########################################################################################
function os_frota_conclusao(id_os_oficina,tipo_servico){
  $('#id_os_conclusao_frota').val(id_os_oficina)
  $('#id_tipo_servico_conclusao_frota').val(tipo_servico)

  axios.get(url+`?os_frota_conclusao&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)
          if(resp.data != ''){            
            $('#cadNomeFrotaConclusaoOs').val(resp.data.id_efetivo)
            $('#cadFicalPcConclusaoOs').val(resp.data.fiscal_pc)
            $('#cadDataFrotaConclusaoOs').val(resp.data.data)
            $('#cadValorFrotaConclusaoOs').val(resp.data.valor)
            $('#cadFicalSvConclusaoOs').val(resp.data.fiscal_sv)
            $('#cadKmFrotaConclusaoOs').val(resp.data.km)
            $('#cadDescricaoFrotaConclusaoOs').val(resp.data.descricao)
            $('#btn-os-frota-conclusao').text('Alterar').addClass('btn-warning')
            $('#btn-finalizar-os-frota').removeClass('d-none')
          }
       })
}

//#############################################################################################
function os_frota_btn_finalizar(id_os_oficina,tipo_servico){
  $('#id_os_finalizar_frota').val(id_os_oficina)
  $('#id_tipo_servico_finalizar_frota').val(tipo_servico)

  axios.get(url+`?os_frota_btn_finalizar&id=${id_os_oficina}&tipo=${tipo_servico}`)
       .then(resp =>{console.log(resp.data)          
          if(resp.data){
            $('#btn-finalizar-os-frota').removeClass('d-none')
          }
       })
}




//######################################################################################################################
//################################################ O.S AVARIAS #########################################################
//######################################################################################################################
$('#OSavarias').on('click',function(){
  listaOsAvaria()
})

//######################################################################################################################
function listaOsAvaria(pesquisa = ''){
  loading()

  axios.get(url+`?lista-avaria&pesquisa=${pesquisa}`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          $('#lista-os-avaria').html(resp.data.lista)
       })
}
//input de pesquisar as missões
$('#pesquisa-os-avaria').keyup(function(){
  let nome = $(this).val()
  clearTimeout(time)

  if(nome != ''){
      time = setTimeout(() => {
        listaOsAvaria(nome)
    }, 1000); 
  }else{
    listaOsAvaria()
  }  
})
//######################################################
function visualizacaoDadosOsAvaria(id_os_oficina,patrimonio){
  loading() 

   axios.get(url+`?detalhe-os-avaria&id=${id_os_oficina}`)
        .then(resp =>{console.log(resp.data)
          Swal.close()             
          listaNomeSelect()
            $('.id_os_oficina').val(id_os_oficina)
            $('.id_tipo_servico').val(resp.data.dados.tipo_servico)
            $('.visualNumeroOsOf').val(resp.data.dados.numero_os)
            $('.situacao-preenchida-situacao-os').html(resp.data.dados.situacao)
            $('.observacao-preenchida-os').html(resp.data.dados.observacao)
            $('.lista-preenchida-sinistro-veiculo-os').html(resp.data.lista_preenchida_condutor)
            $('.lista-preenchida-chefe-operacoes-os').html(resp.data.lista_preenchida_chefe_operacao)
            $('#btn-imprimir').html(resp.data.btn)
          if(patrimonio == '1'){
            $('#resolverOsOficinaFrotaMissaoModal').modal('show')
            os_frota_avaliacao(id_os_oficina,resp.data.dados.tipo_servico)
            os_frota_controle(id_os_oficina,resp.data.dados.tipo_servico)
            os_frota_conclusao(id_os_oficina,resp.data.dados.tipo_servico)
            os_frota_btn_finalizar(id_os_oficina,resp.data.dados.tipo_servico)
            $('#btn-os-frota-avaliacao').text('Concluir').addClass('btn-success')
            $('#btn-os-frota-controle').text('Concluir').addClass('btn-success')
            $('#btn-os-frota-conclusao').text('Concluir').addClass('btn-success')
          }else{
            $('#resolverOsOficinaLocadoMissaoModal').modal('show')
            os_locado_avaliacao(id_os_oficina,resp.data.dados.tipo_servico)
            os_locado_controle(id_os_oficina,resp.data.dados.tipo_servico)
            os_locado_conclusao(id_os_oficina,resp.data.dados.tipo_servico)
            os_locado_btn_finalizar(id_os_oficina,resp.data.dados.tipo_servico)
            $('#btn-os-locado-avaliacao').text('Concluir').addClass('btn-success')
            $('#btn-os-locado-controle').text('Concluir').addClass('btn-success')
            $('#btn-os-locado-conclusao').text('Concluir').addClass('btn-success')            
          }         
        })
}
//######################################################
$('body').on('click','.btn-resolver-os-avaria',function(){
  let id_os_oficina = $(this).data('id')
  let patrimonio = $(this).data('patrimonio')
  visualizacaoDadosOsAvaria(id_os_oficina,patrimonio)
})

//######################################################
$('body').on('click','.btn-visual-os-avaria',function(){
  let id_os_avaria = $(this).data('id')
  let tipo_os = $(this).data('tipo')

  window.open(`/app/oficina/imprimir/os_oficina.php?id=${id_os_avaria}&tipo=${tipo_os}`,'_blank','popup')
})



//#################################################### FIM O.S AVARIAS #################################################



//######################################################################################################################
//################################################ SERVICES ORDER REVIEWS ##############################################
//######################################################################################################################

$('#OSrevisao').on('click',function(){
  listaOsRevisao()
})

//#############################################################################################################
function listaOsRevisao(pesquisa = ''){
  loading()

  axios.get(url+`?lista-revisao&pesquisa=${pesquisa}`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          $('#lista-os-revisao').html(resp.data.lista)
       })
}
//input de pesquisar as missões
$('#pesquisa-os-revisao').keyup(function(){
  let nome = $(this).val()
  clearTimeout(time)

  if(nome != ''){
      time = setTimeout(() => {
        listaOsRevisao(nome)
    }, 1000); 
  }else{
    listaOsRevisao()
  }  
})

//######################################################
$('body').on('click','.btn-visual-os-revisao',function(){
  let id_os_revisao = $(this).data('id')
  let tipo_os = $(this).data('tipo')

  window.open(`/app/oficina/imprimir/os_oficina.php?id=${id_os_revisao}&tipo=${tipo_os}`,'_blank','popup')
})

//######################################################
function visualizacaoDadosOsRevisao(id_os_oficina,patrimonio,tipo_servico){
  loading() 

   axios.get(url+`?detalhe-os-revisao&id=${id_os_oficina}`)
        .then(resp =>{console.log(resp.data)
          Swal.close() 
          listaNomeSelect()
            $('.id_os_oficina').val(id_os_oficina)
            $('.id_tipo_servico').val(tipo_servico)
            $('.visualNumeroOsOf').val(resp.data.dados.numero_os)
            $('.situacao-preenchida-situacao-os').html(resp.data.dados.situacao)
            $('.observacao-preenchida-os').html(resp.data.dados.observacao)
            $('.lista-preenchida-sinistro-veiculo-os').html(resp.data.lista_preenchida_condutor)
            $('.lista-preenchida-chefe-operacoes-os').html(resp.data.lista_preenchida_chefe_operacao)
            $('#btn-imprimir').html(resp.data.btn)
          if(patrimonio == '1'){
            $('#resolverOsOficinaFrotaMissaoModal').modal('show')
            os_frota_avaliacao(id_os_oficina,tipo_servico)
            os_frota_controle(id_os_oficina,tipo_servico)
            os_frota_conclusao(id_os_oficina,tipo_servico)
            os_frota_btn_finalizar(id_os_oficina,tipo_servico)
            $('#btn-os-frota-avaliacao').text('Concluir').addClass('btn-success')
            $('#btn-os-frota-controle').text('Concluir').addClass('btn-success')
            $('#btn-os-frota-conclusao').text('Concluir').addClass('btn-success')
          }else{
            $('#resolverOsOficinaLocadoMissaoModal').modal('show')
            os_locado_avaliacao(id_os_oficina,tipo_servico)
            os_locado_controle(id_os_oficina,tipo_servico)
            os_locado_conclusao(id_os_oficina,tipo_servico)
            os_locado_btn_finalizar(id_os_oficina,tipo_servico)
            $('#btn-os-locado-avaliacao').text('Concluir').addClass('btn-success')
            $('#btn-os-locado-controle').text('Concluir').addClass('btn-success')
            $('#btn-os-locado-conclusao').text('Concluir').addClass('btn-success')
          }         
        })
}
//##############################################################################################################
$('body').on('click','.btn-resolver-os-revisao',function(){
  let id_os_revisao = $(this).data('id')
  let id_patrimonio = $(this).data('patrimonio')

  visualizacaoDadosOsRevisao(id_os_revisao,id_patrimonio,3)
})











//######################################################################################################################
//################################################ LISTA DE VEICULOS REVISÃO ###########################################
//######################################################################################################################

$('#ListaVeiculoRevisao').on('click',function(){
  listaVeiculoRevisao()
})

//################################################### Função chama lista dos veículos da O.S ##############################
function listaVeiculoRevisao(pesquisa = ''){
  loading()
  axios.get(url+`?lista-veiculos-revisao&pesquisa=${pesquisa}`)
       .then(resp =>{//console.log(resp.data)
          Swal.close()          
          $('#lista-veiculo-revisao-os').html(resp.data.lista)
       })
}

$('#pesquisa-veiculo-revisao').on('keyup',function(){
  let pesquisa = $(this).val()
  clearTimeout(time)
    if(pesquisa != ''){
        time = setTimeout(() => {
          listaVeiculoRevisao(pesquisa)
      }, 1000); 
    }else{
      listaVeiculoRevisao()
    }
})

//####################################################################################################
$('body').on('click','.btn-criar-os',function(){
  let id_lista_veiculos = $(this).data('id')
  loading()

  axios.get(url+`?abrir-modal-criar-os&id=${id_lista_veiculos}`)
       .then(resp =>{console.log(resp.data)
         Swal.close()
         $('#numero-os-revisao').val(resp.data.numero_os)
         $('#lista-revisao-veiculo-os').html(resp.data.lista)
         $('.lista-chefe-operacao-os').html(resp.data.chefe_operacoes)
         $('#criarOsOficinaRevisaoMissaoModal').modal('show')
         listaVeiculoRevisao()
       })
})

//#######################################################################################################
$('body').on('click','.btn-realizada-revisao',function(){
  let id_lista_veiculos = $(this).data('id')

    Swal.fire({
      title: "Serviço de Revisão Realizado?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "SIM, Realizado!"
    }).then((result) => {
      if (result.isConfirmed) {
       loading()
       axios.get(url+`?servico-revisao-realizado&id=${id_lista_veiculos}`)
            .then(resp =>{console.log(resp.data)
              Swal.close()
              resp.data ? message('success','Revisão Concluída') : message('error','Problema na atualização do serviço')
              listaVeiculoRevisao()
            })
      }
    });
})

//########################################################################################################################
$('#form-cad-os-revisao').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-os-revisao',1)

  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
         Swal.close()
         if(resp.data.situacao){
           message('success','O.S criada')
           setTimeout(() => {
            location.reload()
           }, 1800);
         }else{
          message('error','Error na Inserção dos dados')
          $('#criarOsOficinaRevisaoMissaoModal').modal('hide')
         }
       })
})
  