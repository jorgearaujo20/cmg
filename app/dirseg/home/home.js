const url = 'app/dirseg/home/controller.php'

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

//Função chamada da lista tela principal
function lista(pesquisa = ''){
    axios.get(url+`?lista&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)
            $('#lista-missao').html(resp.data)
         })
}

lista()

//Função do Select da Modal de Cadastro das Missões
function selectModalCadastro(){
    axios.get(url+`?select`)
         .then(resp =>{//console.log(resp.data)
            $('#inputSuper').html(resp.data)
            $('#inputCoord').html(resp.data)
        }) 
}

//função para puxar dados do select de edição dos membros do efetivo da precursão
function selectEfetivoPrecursao(){
  axios.get(url+`?select_efetivo_precursao`)
       .then(resp =>{//console.log(resp.data)
        $('#inputAddEfetivo').html(resp.data.efetivo)
        $('#inputAddTipo').html(resp.data.tipo)
       })
}

//Select do Modal de cadastro da Missão
$('.btn-cad-missao').click(function(){
    selectModalCadastro()   
})

//input de pesquisar as missões
$('#pesquisa-missao').keyup(function(){
    let nome = $(this).val()   

    if(nome != ''){
      lista(nome)
    }else{
      lista()
    }  
})

//função para pesquisar a cidade autocomplete
function listaCidades(cidade){
  axios.get(url+`?pesquisa-cidade&cidade=${cidade}`)
       .then(resp =>{//console.log(resp.data)
          $('#lista-cidade').html(resp.data)
       })
}

//pesquisa a cidade para cadastrar a missão
$('#inputMissao').keyup(function(){
  let cidade = $(this).val()
  
    if(cidade != ''){
      listaCidades(cidade)
    }else{

    }
})

//Evento após do clique para seleção da cidade
$('body').on('click','.btn-selecao-cidade',function(){
  let id_cidade = $(this).data('id')
  axios.get(url+`?get-nome-cidade-pesquisa&id=${id_cidade}`)
       .then(resp =>{//console.log(resp.data.nome)
          $('#inputMissao').val(resp.data.nome)
          $('#lista-cidade').html('')
          $('#inputIdCidade').val(id_cidade)
       })
})

//Botão de cadastro da missão avançando para a tela de escolha do efetivo
$('#btn-avancar').click(function(){
    let id_cidade = $('#inputIdCidade').val()
    let missao = $('#inputMissao').val()
    let superv = $('#inputSuper').val()
    let coord = $('#inputCoord').val()

    axios.get(url+`?cadastrar-missao&missao=${missao}&super=${superv}&coord=${coord}&id_cidade=${id_cidade}`)
         .then(resp =>{//console.log(resp.data)
            if(resp.data){
                $('.id_missao').val(resp.data.id_missao)
                $('#primeira-parte').addClass('animate__animated animate__fadeOutLeft')
                setTimeout(() => {
                    $('#primeira-parte').addClass('d-none')
                }, 500);
                $('#segunda-parte').addClass('animate__animated animate__fadeInRight')
                setTimeout(() => {
                    $('#segunda-parte').removeClass('d-none')
                    $('#btn-cancelar').addClass('d-none')
                    $('#btn-finalizar').removeClass('d-none')
                    $(this).addClass('d-none')
                    $(this).text('Finalizar').removeClass('btn-primary').addClass('btn-success')
                }, 500);

            }else{
                message('error','Preencha corretamente os campos')
            } 
        })
})



$('#btn-cancelar').click(function(){
    window.location.reload()
})

$('#btn-finalizar').click(function(){
    window.location.reload()
})


//input de pesquisar efetivo e incluir na missão
$('#pesquisa-efetivo').keyup(function(){
    let nome = $(this).val()

    if(nome != ''){
        axios.get(url+`?pesquisa-efetivo&nome=${nome}`)
             .then(resp =>{//console.log(resp.data)
                $('#lista-selecao-efetivo').html(resp.data)
             })
    }else{
        $('#lista-selecao-efetivo').html('')
    }
})

//Cadastrando policial na missão
$('body').on('click','.btn-selecao-efetivo',function(){

    let id_efetivo = $(this).data('id')
    let id_missao = $('.id_missao').val()

    axios.get(url+`?cadastrar-efetivo-pesquisar&idefetivo=${id_efetivo}&idmissao=${id_missao}`)
         .then(resp =>{//console.log(resp.data)
            if(resp.data){
                message('warning','Já existe esse POLICIAL na missão')
            }
            listaPolicialCadastradoMissao(id_missao)
         })
})



//Listando os policias após serem cadastrados na missão
function listaPolicialCadastradoMissao(idMissao){

    axios.get(url+`?lista-policial-cadastrado-missao&idmissao=${idMissao}`)
         .then(resp =>{//console.log(resp.data)
            $('#lista-cadastrado-missao').html(resp.data)
        })

}

//Apagando o policial que foi selecionado na missão
$('body').on('click','.btn-delete-efetivo-missao',function(){
    let id_efetivo = $(this).data('id')
    let id_missao = $(this).data('id_missao')

    Swal.fire({
        title: "Tem certeza que deseja DELETAR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, delete!"
      }).then((result) => {

        if (result.isConfirmed) {
            axios.get(url+`?delete-policial-missao&id=${id_efetivo}`)
                 .then(resp =>{
                    message('success','Registro deletado!')
                    listaPolicialCadastradoMissao(id_missao)
                  })
        }
      }); 
})

//Verifica se a situação se é ZPH ou Deslocamento 
$('input[name="situacao"]').change(function(){

  let situacao = $(this).val()
  let id_missao = $('.id_missao').val()

  if(situacao == 'zph'){
    $('#mostra-video').removeClass('d-none')
    $('#mostra-modo').addClass('d-none')
    $('.mostra-dist-tempo').addClass('d-none')

    axios.get(url+`?verificacao-video-zph&id=${id_missao}`)
         .then(resp =>{//console.log(resp.data)
            if(resp.data != ''){
              $('#video').addClass('d-none')
              $('#video_prewel').html(resp.data)
            }
         })
  }else{
    $('#mostra-video').addClass('d-none')
    $('#mostra-modo').removeClass('d-none')
    $('.mostra-dist-tempo').removeClass('d-none')
  }
})



//################################################ Começando o cadastro da precursão ####################################

//Clicando no botão iniciar Missão
$('body').on('click','.btn-iniciar',function(){
    let idMissao = $(this).data('id_missao')
    let idCidade = $(this).data('id_cidade')
    let situacao = $(this).data('situacao')

    $('.id_missao').val(idMissao)
    $('.id_cidade').val(idCidade)
    
    if(situacao == 1){

      $('#deslocamentoPrecursaoModal').modal('show')

    }else{

      axios.get(url+`?dados-missao&id=${idMissao}`)
      .then(resp =>{//console.log(resp.data)
       $('#cadDetalheCidadePrecursaoModal').modal('show') 
       if(resp.data){
         $('#cadHospitalPrecursao').val(resp.data.hospital)
         $('#cadDelegaciaPrecursao').val(resp.data.delegacia)
         $('#cadHotelGePrecursao').val(resp.data.hotel_ge)
         $('#cadGeolocalizacaoPrecursao').val(resp.data.geolocalizacao_hospedagem_ge)
         $('#cadEnderecoPrecursao').val(resp.data.endereco_hospedagem_ge)
         $('#cadHotelEfetivoPrecursao').val(resp.data.hotel_efetivo)
         $('#cadNomePrefeitoPrecursao').val(resp.data.nome_prefeito)
         $('#cadResidenciaPrefeitoPrecursao').val(resp.data.residencia_prefeito)
         $('#cadPartidoPoliticoPrecursao').val(resp.data.partido_politico)
         $('#cadPartidoOposicaoPrecursao').val(resp.data.partido_oposicao)
         if(resp.data.emprego_veiculo == 'SIM'){
             $('#cadRadioEmpregoVeiculoSim').prop('checked',true)
         }else{
             $('#cadRadioEmpregoVeiculoNao').prop('checked',true)
         }
         const operadora_telefonica = resp.data.operadora_telefonica.split(',')
               operadora_telefonica.map(item =>{
                 if(item == 'CLARO'){
                     $('#cadOperadoraTelefonicaClaro').prop('checked',true)
                 }else if(item == 'TIM'){
                     $('#cadOperadoraTelefonicaTim').prop('checked',true)
                 }else if(item == 'VIVO'){
                     $('#cadOperadoraTelefonicaVivo').prop('checked',true)
                 }
               })
         $('#cadRodoviaPrecursao').val(resp.data.rodovia)
         $('#cadFaccaoPrecursao').val(resp.data.faccao)          
         $('#cadObraGePrecursao').val(resp.data.obra_ge)
         $('#cadCprRegiaoPrecursao').val(resp.data.cpr_regiao)
         $('#cadCipeRegiaoPrecursao').val(resp.data.cipe_regiao)
         $('#cadBombeiroRegiaoPrecursao').val(resp.data.bombeiro_regiao)
       }
     })

    }    
})



//Cadastrando a primeira parte do formulario de detalhe da cidade no modal da precursão
$('#form-cad-detalhe-cidade-precursao').submit(function(e){
  e.preventDefault()

  const form = new FormData(this)
        form.append('form-cad-detalhe-cidade-precursao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
           $(this)[0].reset()

            Swal.fire({
              title: "Escolha uma opção?",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Local de Pouso",
              cancelButtonText: "Deslocamento"
            }).then((result) => {
              if (result.isConfirmed) {
                $('#cadDetalheCidadePrecursaoModal').addClass('animate__animated animate__fadeOutUp')
                $('#cadDetalheCidadePrecursaoModal').modal('hide')
                $('#cadDetalheCidadePrecursaoModal').on('hidden.bs.modal', function (e) {
                  $('body').addClass('modal-open');
                })
                $('#localPousoPrecursaoModal').modal('show')
              }else{
                $('#cadDetalheCidadePrecursaoModal').addClass('animate__animated animate__fadeOutUp')
                $('#cadDetalheCidadePrecursaoModal').modal('hide')
                $('#cadDetalheCidadePrecursaoModal').on('hidden.bs.modal', function (e) {
                  $('body').addClass('modal-open');
                })
                $('#cadDetalheCidadePrecursaoModal').addClass('animate__animated animate__fadeInUpBig')
                $('#deslocamentoPrecursaoModal').modal('show')
              }
            });
       })
})

//cadastrando local de pouso da aeronave
$('#form-cad-local-pouso-precursao').submit(function(e){
  e.preventDefault()  

      Swal.fire({
        title: 'Aguarde!!!',
        showConfirmButton: false,
        html: `<div class="loading"></div>`
      });

  const form = new FormData(this)
        form.append('form-cad-local-pouso-precursao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data) 
        Swal.close()  
        $('#localPousoPrecursaoModal').modal('hide')    
        $('#localPousoPrecursaoModal').on('hidden.bs.modal', function (e) {
          $('body').addClass('modal-open');
        })
          $(this)[0].reset()
          $('#deslocamentoPrecursaoModal').modal('show')
       })
})

//cadastrando deslocamento da precursão
$('#form-cad-deslocamento-precursao').submit(function(e){
  e.preventDefault()

  const form = new FormData(this)
        form.append('form-cad-deslocamento-precursao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data.id_missao)
         $(this)[0].reset()          
       })
})

//formulário de conclusão do deslocamento
$('#form-cad-concluir-precursao').submit(function(e){
  e.preventDefault()

      Swal.fire({
        title: "Tem certeza que deseja Finalizar?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
      }).then((result) => {
        if (result.isConfirmed) {
          
          let nome_local = $('#cadNomeLocalDeslocamento').val()
          let modo = $('input[name="modo"]:checked').val()
          let modo_outro = $('#inputCadOutroPrecursao').val()
          let data = $('#cadDataDeslocamentoPrecursao').val()
          let distancia = $('#cadDistanciaPrecursao').val()
          let tempo = $('#cadTempoPrecursao').val()
          let observacao = $('#cadObservacaoDeslocamentoPrecursao').val()
          
          const form = new FormData(this)
                form.append('form-cad-concluir-precursao',1)
                form.append('nome_local',nome_local)
                form.append('modo',modo)
                form.append('modo_outro',modo_outro)
                form.append('data',data)
                form.append('distancia',distancia)
                form.append('tempo',tempo)
                form.append('observacao',observacao)
        
          axios.post(url,form)
               .then(resp =>{//console.log(resp.data)
                 $(this)[0].reset()
                 message('success','Concluído com sucesso!')
                 setTimeout(() => {
                    window.location.reload()
                 }, 1800);
               })
        }
      }); 
})


//Abrindo o modal do mapa para acesso a rodovia
/* $('#cadMostraMapaRodovia').change(function(){
  $('#mapCadDetalheCidadeModal').modal('show')
}) */


//################################################### fim #################################################


//fechamento da tela do map 
$('#btn-fecha-map').click(function(){
    window.location.reload()
})


//Controlando o tamanho o tipo de arquivo
$('input[name="arquivo"]').change(function(e){
  let file_ext = $(this).val().split('.').pop().toLowerCase()
  let allowed_ext = ['pdf','doc','docx','xls','xlsx','txt']

  if(!allowed_ext.includes(file_ext)){    
      message('warning','Extensão de arquivo não permitido',3000)
      $(this).val('')
  }
})

//verificando o tamanho do video do ZPH dentro do modal de cadastramento da precursão
$('input[name="video"]').change(function(e){       
  let file_ext = $(this).val().split('.').pop().toLowerCase()
  let allowed_ext = ['mp4','webm','avi','flv']
  let file_size = this.files[0].size

  if(allowed_ext.includes(file_ext)){
    if(file_size <= 70000000){            
      let url = window.URL.createObjectURL(this.files[0])
      $('#visulizacao-video-local').html(`<video src="${url}" width="300" height="150" autoplay></video>`) 
      $('#editar-visulizacao-video-local').html(`<video src="${url}" width="300" height="150" autoplay></video>`)             
    }else{
      message('warning','Video Ultrapassou o tamanho permitido, no máximo 70Mb',3000)
      $('.visulizacao-local').html('')
      $(this).val('')
    }
  }else{
      message('error','Arquivo com extensão incompatível')
      $(this).val('')
  }
})


//Clicando o botão visualizar precurssão 
$('body').on('click','.btn-visual',function(){
  let idMissao = $(this).data('id')  
  visualDadosPrecussao(idMissao)  
})

//função de visualização dos dados da PRECUSSÃO
function visualDadosPrecussao(idMissao){
  axios.get(url+`?dados-visual&id=${idMissao}`)
       .then(resp =>{//console.log(resp.data)
          $('#visualPrecussaoModalCenter').modal('show')
          $('#dados-missao').html(resp.data.dados)
          $('#accordion').html(resp.data.precurssao)
          $('#print-missao').html(resp.data.id_missao)
          $('#btn-detalhes-cidade').html(resp.data.btn_detalhe_cidade)
       })
}

//adicionando a classe de manipulação do modal
$('body').on('click','.accordion-header',function(){
  $('body').addClass('modal-open');
})

//Botão detalhe cidade no modal visualização
$('body').on('click','.btn-detalhe-cidade',function(){
  let id_cidade = $(this).data('id')

    axios.get(url+`?detalhes-cidade-modal-precussao&id=${id_cidade}`)
       .then(resp =>{//console.log(resp.data)
          if(!resp.data.dados){
            message('warning','Cidade não tem informações cadastradas')
          }else{
            $('#detalheCidadeModal').modal('show')
            $('#detalheCidadeTitle').text(resp.data.detalhes.cidade+' / '+resp.data.detalhes.regiao+' / '+resp.data.detalhes.unidade)
            $('#detalhe_cidade').html(resp.data.detalhes.detalhe)
           // $('#btn-editar-detalhe-cidade').html(resp.data.detalhes.btn_edit_detalhe_cidade)
          }                  
       })
})

//Editar os dados dos detalhes da cidade 
$('body').on('click','.btn-edit-detalhe-cidade',function(){
  let id_cidade = $(this).data('id')
  
  axios.get(url+`?edit-detalhe-cidade&id=${id_cidade}`)
       .then(resp =>{//console.log(resp.data)
          $('#cadastrarVisualCidadeModal').on('hidden.bs.modal', function (e) {
              $('body').addClass('modal-open');
            })

          $('#editarDetalheCidadeTitle').text(resp.data.cidade+ ' / '+resp.data.regiao+ ' / '+resp.data.unidade)
          $('#editarDetalheCidadeModal').modal('show')
          
          $('.nome_cidade').val(resp.data.cidade)
          $('#id_cidade_edit_detalhe').val(id_cidade)
          $('#id_detalhe_cidade').val(resp.data.id)
          $('#editHospital').val(resp.data.hospital)
          $('#editDelegacia').val(resp.data.delegacia)
          $('#editHotelGe').val(resp.data.hotel_ge)
          $('#editGeolocalizacaoHospedagemGe').val(resp.data.geolocalizacao_hospedagem_ge)
          $('#editEderecoHospedagemGe').val(resp.data.endereco_hospedagem_ge)
          $('#editHotelEfetivo').val(resp.data.hotel_efetivo)
          $('#editNomePrefeito').val(resp.data.nome_prefeito)
          $('#editResidenciaPrefeito').val(resp.data.residencia_prefeito)
          $('#editPartidoPolitico').val(resp.data.partido_politico)
          $('#editpartidoOposicao').val(resp.data.partido_oposicao)
          if(resp.data.emprego_veiculo == 'SIM'){
              $('#editRadioVeiculoSim').prop('checked',true)
          }else{
              $('#editRadioVeiculoNao').prop('checked',true)
          }
          const operadora_telefonica = resp.data.operadora_telefonica.split(',')
                operadora_telefonica.map(item =>{
                  if(item == 'CLARO'){
                      $('#editRadioOperadoraClaro').prop('checked',true)
                  }else if(item == 'TIM'){
                      $('#editRadioOperadoraTim').prop('checked',true)
                  }else if(item == 'VIVO'){
                      $('#editRadioOperadoraVivo').prop('checked',true)
                  }
                })
          $('#editRodovia').val(resp.data.rodovia)
          $('#editFaccao').val(resp.data.faccao)          
          $('#editObraGe').val(resp.data.obra_ge)
          $('#editCprRegiao').val(resp.data.cpr_regiao)
          $('#editCipeRegiao').val(resp.data.cipe_regiao)
          $('#editBombeiroRegiao').val(resp.data.bombeiro_regiao)
       })
})



//Botão de cadastrar precursão dentro do modal de visualização
$('body').on('click','.btn-cad-precursao',function(){
  let situacao = $(this).data('situacao') //identifica se é o primeiro cadastro da precursão, 0 não tem e 1 tem informação
  let id_missao = $(this).data('id_missao') //pegando a informação do id da missão
  let id_cidade = $(this).data('id_cidade') //pegando a informação do id da missão
  $('#id_missao').val(id_missao)
  $('#id_cidade_cad_precursao').val(id_cidade)

  axios.get(url+`?buscando-dados-cidade-cad-precursao&id=${id_cidade}`)
       .then(resp =>{//console.log(resp.data)
          $('#cadPrecursaoModalCenter').modal('show')
          if(resp.data){
            if(situacao == 0){
              $('#zph').prop('checked',true)
              if(resp.data.zph == 'ESTADIO'){
                $('#radioEstagio').prop('checked',true)
              }else if(resp.data.zph == 'CAMPO FUTEBOL'){
                  $('#radioCampo').prop('checked',true)
              }else if(resp.data.zph == 'GRAMADO'){
                  $('#radioGramado').prop('checked',true)
              }else if(resp.data.zph == 'AEROPORTO'){
                  $('#radioAeroporto').prop('checked',true)
              }else if(resp.data.zph == 'AERODROMO'){
                  $('#radioAerodromo').prop('checked',true)
              }else{
                  $('#radioOutros').prop('checked',true)
                  $('.zph_descricao_outros').removeClass('d-none')
                  $('#descricaoOutros').val(resp.data.zph)
              }
              $('#cadPrecursaoNomeLocal').val(resp.data.nome_local)
              $('#text-deslocamento').text('')
              $('#mostra-zph').removeClass('d-none')
              $('#cadPrecursaoCoordenadas').val(resp.data.coordenada)
              $('.visulizacao-local').html(`<video src="app/dirseg/videos/${resp.data.video}" width="250" height="150" autoplay></video>`)
              $('#cadPrecursaoVideoAntigo').val(resp.data.video)
              if(resp.data.operacao == 'DIURNO'){
                $('#radioDiurno').prop('checked',true)
              }else{
                  $('#radioDiurnoNortuno').prop('checked',true)
              }
            }else{
              $('#tipo_deslocamento').prop('checked',true)
              $('#text-deslocamento').text('Nome do Deslocamento:')
              $('#mostra-modo').removeClass('d-none')
              $('#mostra-zph').addClass('d-none')
            }
          }else{
            if(situacao == 0){
              $('#zph').prop('checked',true)
              $('#text-deslocamento').text('')
              $('#mostra-zph').removeClass('d-none')
              $('#mostra-modo').addClass('d-none')
            }else{
              $('#tipo_deslocamento').prop('checked',true)
              $('#text-deslocamento').text('Nome do Deslocamento:')
              $('#mostra-modo').removeClass('d-none')
              $('#mostra-zph').addClass('d-none')
            }
          }
          
       })
})


//Form de cadastro da Precurssão
$('#form-cad-precussao').submit(function(e){
  e.preventDefault()

  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });

  const form = new FormData(this)
        form.append('form-cad-precussao',1)
  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
           message('success','Cadastrada Precursão')
          setTimeout(() => {
             window.location.reload() 
          }, 1800); 
      })
})

//Pegando o nome da escolha do zph para descrição do deslocamento
$('input[name="zph"]').change(function(){
  let valor = $(this).val()

  if(valor == 'outros'){
    $('.zph_descricao_outros').removeClass('d-none')
    $('#text-cad-deslocamento').text('')
    $('#text-edit-deslocamento').text('')
    $('input[name="deslocamento"]').addClass('d-none')
  }else{
    $('.zph_descricao_outros').addClass('d-none')
    $('input[name="deslocamento"]').removeClass('d-none')
    $('#text-cad-deslocamento').text('Nome '+valor+':')
    $('#text-edit-deslocamento').text('Nome '+valor+':')
  } 
})

//Formulário de cadastro dos detalhes da cidade
$('#form-cad-detalhe-cidade').submit(function(e){
  e.preventDefault()

  Swal.fire({
      title: 'Aguarde!!!',
      showConfirmButton: false,
      html: `<div class="loading"></div>`
    });

  const form = new FormData(this)
        form.append('form-cad-detalhe-cidade',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Cadastrado com sucesso!')
          setTimeout(() => {
            window.location.reload()
          }, 1800);
       })
})

//Formulário de editar detalhes da cidade
$('#form-edit-detalhe-cidade').submit(function(e){
  e.preventDefault()

  Swal.fire({
      title: 'Aguarde!!!',
      showConfirmButton: false,
      html: `<div class="loading"></div>`
    });

  const form = new FormData(this)
        form.append('form-edit-detalhe-cidade',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Editado com sucesso!')
          setTimeout(() => {
            window.location.reload()
          }, 1800)
       })
})


//Clicando no input de geolocalização da hospedagem do GE
$('.geolocalizacao_hospedagem_ge').focusin(function(){      
  $('#mapCadDetalheCidadeModal').modal('show')
})

//Botão de Exclusão da Precurssão
$('body').on('click','.btn-del',function(){
  let idMissao = $(this).data('id')

  axios.get(url+`?get-dados-link-video-arquivo&id=${idMissao}`)
       .then(resp =>{//console.log(resp.data)
          Swal.fire({
            title: "Deseja EXCLUIR a Precursão ou Missão Completa?",
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: "PRECURSÃO",
            denyButtonText: `MISSÃO`
          }).then((result) => {            

            if (result.isConfirmed) {

              axios.get(url+`?excluir-precussao&id=${resp.data.id}&video=${resp.data.video}&arquivo=${resp.data.arquivo}`)
                .then(resp =>{//console.log(resp.data)
                  message('success','Precursão Excluída')
                  setTimeout(() => {
                    window.location.reload()
                  }, 1800);
                })

            } else if (result.isDenied) {

              axios.get(url+`?excluir-missao&id=${resp.data.id}&video=${resp.data.video}&arquivo=${resp.data.arquivo}`)
                .then(resp =>{//console.log(resp.data)
                  message('success','Missão Excluída')
                  setTimeout(() => {
                    window.location.reload()
                  }, 1800);
                })
            }
          });
        })
})



//Botão finalizar Missão
$('body').on('click','.btn-fim',function(){

  let idMissao = $(this).data('id')

  Swal.fire({
    title: "Tem certeza que deseja FINALIZAR?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SIM, Certeza!"
  }).then((result) => {

    if (result.isConfirmed) {
      axios.get(url+`?finalizar-missao&id=${idMissao}`)
          .then(resp =>{//console.log(resp.data)
              message('success','Missão Finalizada!')
              setTimeout(() => {
                window.location.reload()
              }, 1800);
          })
    }
  });
})



//Botão reativar Missão
$('body').on('click','.btn-ativar',function(){
  let idMissao = $(this).data('id')

  Swal.fire({
    title: "Tem certeza que deseja REATIVAR?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SIM, Certeza!"
  }).then(async (result) => {

    if (result.isConfirmed) {
      const { value: password } = await Swal.fire({
        title: "Confirmando Acesso",
        input: "password",
        inputLabel: "Digite sua senha",
      });

      if (password) {

        axios.get(url+`?reativar-missao&id=${idMissao}&password=${password}`)
          .then(resp =>{//console.log(resp.data)
            if(resp.data){
              message('success','Missão Reativada!')
                  setTimeout(() => {
                    window.location.reload()
                  }, 1800);
            }else{
              message('warning','Usuário não tem Permissão!')
            } 
          })
      }
    }
  }); 
})

//Botão desabilitado
$('body').on('click','.btn-disabled',function(){
  message('error','Precussão Finalizada')
})

//Botão de editar efetivo dentro da missão da precursão
$('body').on('click','.btn-edit-efetivo-missao',function(){
  let id_efetivo = $(this).data('id')
  
  axios.get(url+`?editar-efetivo-precursao&id=${id_efetivo}`)
       .then(resp =>{//console.log(resp.data)
          $('#editarEfetivoPrecursaoModalCenter').modal('show')
          $('#inputEditMissao').val(resp.data.missao)
          $('#inputEditEfetivo').val(resp.data.missao)
          $('#inputEditTipo').val(resp.data.missao)
       })
})

//Botão de deletar efetivo dentro da missão da precursão
$('body').on('click','.btn-del-efetivo-missao',function(){
  let id_efetivo = $(this).data('id')
  let id_missao = $(this).data('id_missao')

  Swal.fire({
    title: "Tem certeza que deseja EXCLUIR?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "SIM, Certeza!"
  }).then((result) => {
    if (result.isConfirmed) {
      axios.get(url+`?deletar-efetivo-precursao&id=${id_efetivo}`)
          .then(resp =>{//console.log(resp.data)
              message('success','Membro EXCLUÍDO!')
              visualDadosPrecussao(id_missao)
          })
    }
  });
})


//Adicionando um membro na missão no modal de viaulização da precursão
$('body').on('click','.btn-add-efetivo-missao',function(){
  let id_missao = $(this).data('id_missao')
  $('#inputAddIdMissao').val(id_missao)
  selectEfetivoPrecursao()
  $('#addEfetivoPrecursaoModalCenter').modal('show')
})

//Formulário de adicionar o policial na MIssão
$('#form-add-efetivo-missao').submit(function(e){
  e.preventDefault()

  const form = new FormData(this)
        form.append('form-add-efetivo-missao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          if(resp.data.policial){
            message('warning','Policial já existe')
          }else if(resp.data.funcao){
            message('warning','Tipo da função já existe')
          }else{
            message('success','Cadastrado')
            $('#addEfetivoPrecursaoModalCenter').modal('hide')
            visualDadosPrecussao(resp.data.id_missao)
          } 
       })
})

//Modal de Editar precursão dentro do modal de visualização
$('body').on('click','.btn-edit-precursao-zph',function(){
  let id_local_pouso = $(this).data('id')

  axios.get(url+`?editar-precursao-zph&id=${id_local_pouso}`)
       .then(resp =>{//console.log(resp.data)
          
          $('#editarLocalPousoPrecursaoModal').modal('show')

          $('#id_local_pouso').val(resp.data.id)
           
          if(resp.data.local_pouso == 'ESTADIO'){
            $('#editRadioEstagioPrecursao').prop('checked',true)
        }else if(resp.data.local_pouso == 'CAMPO FUTEBOL'){
            $('#editRadioCampoPrecursao').prop('checked',true)
        }else if(resp.data.local_pouso == 'GRAMADO'){
            $('#editRadioGramadoPrecursao').prop('checked',true)
        }else if(resp.data.local_pouso == 'AEROPORTO'){
            $('#editRadioAeroportoPrecursao').prop('checked',true)
        }else if(resp.data.local_pouso == 'AERODROMO'){
            $('#editRadioAerodromoPrecursao').prop('checked',true)
        }else{
            $('#editRadioOutroPrecursao').prop('checked',true)            
        }  
        $('#editNomeLocalPousoPrecursao').val(resp.data.nome_local)
          if(resp.data.video != null || resp.data.video != ''){
                $('#editar-visulizacao-video-local').html(`<video src="app/dirseg/videos/${resp.data.video}" width="250" height="150" autoplay></video>`)
                $('#editVideoAntigo').val(resp.data.video)
          } 
          if(resp.data.arquivo != null || resp.data.arquivo != ''){            
            $('#editArquivoAntigo').val(resp.data.arquivo)
      }           
          if(resp.data.operacao == 'DIURNO'){
                $('#editRadioDiurnoPrecursao').prop('checked',true)
          }else{
                $('#editRadioDiurnoNortunoPrecursao').prop('checked',true)
          }
            $('#editPrecursaoCoordenadas').val(resp.data.coordenada)
            $('#editDataPrecursao').val(resp.data.data)
        })
})

//Formulário de editar precusão do zph no modal visualizar
$('#form-edit-local-pouso-precursao').submit(function(e){
  e.preventDefault()

  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });

  const form = new FormData(this)
        form.append('form-edit-local-pouso-precursao',1)

  axios.post(url,form)
       .then(resp =>{
          Swal.close()
          $(this)[0].reset()
          message('success','Editado com sucesso!')
          setTimeout(() => {
              window.location.reload()
          }, 1800);
       })
})

//Modal de editar a precursão 
$('body').on('click','.btn-edit-precursao-deslocamento',function(){
  let id_precursao = $(this).data('id')   

  axios.get(url+`?editar-precursao-deslocamento&id=${id_precursao}`)
       .then(resp =>{//console.log(resp.data)          
          $('#editardeslocamentoPrecursaoModal').modal('show')

            $('#id_precursao').val(resp.data.id)
            $('#editNomeLocalDeslocamento').val(resp.data.nome_local)
            $('#editDataDeslocamentoPrecursao').val(resp.data.data)
            $('#editObservacaoPrecursao').val(resp.data.observacao)
             
            if(resp.data.modo_deslocamento == 'ANDANDO'){
              $('#editAndandoPrecursao').prop('checked',true)
            }else if(resp.data.modo_deslocamento == 'CARRO'){
              $('#editCarroPrecursao').prop('checked',true)
            }else{
              $('#editOutroPrecursao').prop('checked',true)
              $('#inputeditOutroPrecursao').removeClass('d-none').val(resp.data.modo_deslocamento)
            }
              $('#editDistanciaPrecursao').val(resp.data.distancia)
              $('#editTempoPrecursao').val(resp.data.tempo)
       })
})

$('#form-edit-deslocamento-precursao').submit(function(e){
  e.preventDefault()

  const form = new FormData(this)
        form.append('form-edit-deslocamento-precursao',1)

  axios.post(url,form)
       .then(resp =>{
          $(this)[0].reset()
          message('success','Editado com sucesso!')
          setTimeout(() => {
              window.location.reload()
          }, 1800);
       })
})

//Formulário de edição para precursão
$('#form-editar-precussao').submit(function(e){
  e.preventDefault()

  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });

  const form = new FormData(this)
        form.append('form-editar-precussao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
           Swal.close()
           $('#editarPrecussaoModalCenter').modal('hide')
           message('success','Editado com sucesso!')
           setTimeout(() => {
              window.location.reload()
           }, 1800);
       })
})

//Analisando o radio button da opção de outro deslocamento
$('input[name="modo"]').change(function(){
  let valor = $(this).val()
  
    if(valor == 'OUTRO'){
      $('#inputOutroPrecursao').removeClass('d-none').val('')
      $('#inputCadOutroPrecursao').removeClass('d-none').val('')
      $('#inputeditOutroPrecursao').removeClass('d-none').val('')
    }else{
      $('#inputOutroPrecursao').addClass('d-none').val('')
      $('#inputCadOutroPrecursao').addClass('d-none').val('')
      $('#inputeditOutroPrecursao').addClass('d-none').val('')
    }       
})

//Abrindo modal do mapa dentro do cadastramento da precursão para buscar a geolocalização
$('#cadRemacarLocalizacao').click(function(){
  let valor = $('input[name="remarcar_localizacao"]:checked').val()
  if(valor == 'on'){
    $('#mapCadDetalheCidadeModal').modal('show')
  }
})

//Abrindo modal do mapa dentro do editar da precursão para buscar a geolocalização
$('#editRemacarLocalizacao').click(function(){
  let valor = $('input[name="remarcar_localizacao"]:checked').val()
  if(valor == 'on'){
    $('#mapCadDetalheCidadeModal').modal('show')
  }
})