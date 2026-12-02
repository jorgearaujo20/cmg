const url = 'app/dirtrans/locadora/controller.php'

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

//carregamento loading...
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
            $('#lista').html(resp.data.lista)
         })
}

lista()

let time = null

//input de pesquisar as missões
$('#pesquisa').keyup(function(){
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

//Botão de visualização dos detalhes patrimonio
$('body').on('click','.btn-visual',function(){
    let id = $(this).data('id')

    axios.get(url+`?visualizar-dados&id=${id}`)
         .then(resp =>{//console.log(resp.data)
            $('#visualizarModal').modal('show')
            $('#lista-dados').html(resp.data)
         })
})

//Abrindo modal de cadastramento
$('#cadastro').click(function(){
    $('#cadastrarModal').modal('show')
})

//Botão de visualizar dentro do modal visualizar
$('body').on('click','.btn-editar',function(){
    let id = $(this).data('id')

    axios.get(url+`?editar-dados&id=${id}`)
         .then(resp =>{console.log(resp.data)
            $('#editarModal').modal('show')
            $('#visualizarModal').modal('hide')
            $('#editLocadoraId').val(resp.data.lista.id)
            $('#editNomeLocadora').val(resp.data.lista.nome)
            $('#editNumeroContrato').val(resp.data.lista.numero_contrato)
            resp.data.itens.forEach(function(item){
              $('#editar_intervalo').prepend(`
                  <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-row">
                      <div class="form-group col-md-3">
                          <input type="text" class="form-control" name="de[${item.id}]" value="${item.de}">
                      </div>
                      <div class="form-group col-md-3">
                          <input type="text" class="form-control" name="ate[${item.id}]" value="${item.ate}">
                      </div>
                      <div class="form-group col-md-4">
                          <input type="text" class="form-control" name="valor[${item.id}]" value="${item.valor}">
                      </div>
                    </div>
                  </div>
                `)
            })
         })
})

//Botão de excluir dentro do modal visualizar
$('body').on('click','.btn-deletar',function(){
    let id = $(this).data('id')  

            Swal.fire({
                title: "Tem certeza que deseja EXCLUIR?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "SIM, Convicto!"
              }).then((result) => {
                if (result.isConfirmed) {
                    axios.get(url+`?excluir-dados&id=${id}`)
                         .then(resp =>{//console.log(resp.data)
                            $('#visualizarModal').modal('hide')
                            message('success','Excluido com sucesso')
                            lista()
                        })
                }
              });
})

//Formulário de cadastramento da patrimonio do veículo
$('#form-cadastro').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cadastro',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Cadastrado com sucesso')
            $(this)[0].reset()
            $('#cadastrarModal').modal('hide')
            lista()            
         })
})

//Formulário de editamento da patrimonio do veículo
$('#form-editar').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-editar',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Editado com sucesso')
            $('#editarModal').modal('hide')
            setTimeout(() => {
              window.location.reload()
            }, 1800);
         })
})

//Selecionando o tipo de locação do veículo
$('select[name="tipo_locacao"]').on('change',function(){
  let valor = $(this).val()
    if(valor == 2){
      $('#adicionar_intervalo').removeClass('d-none')
    }else{
      $('#adicionar_intervalo').addClass('d-none')
    }
})

//Adicionando mais intervalos de dias com valores
$('.add_intervalo').on('click',function(e){
  e.preventDefault()
  $('#adicionar_intervalo').prepend(`
        <div class="col-xs-12 col-sm-12 col-md-12">
          <div class="form-row">
            <div class="form-group col-md-3">
                <input type="text" class="form-control" name="de[]" placeholder="De">
            </div>
            <div class="form-group col-md-3">
                <input type="text" class="form-control" name="ate[]" placeholder="Até">
            </div>
            <div class="form-group col-md-4">
                <input type="text" class="form-control" name="valor[]" placeholder="Valor dos dias">
            </div>
            <div class="form-group col-md-2">
                <button class="btn btn-danger remove_intervalo" data-toggle="tooltip" data-placement="top" title="Remover mais Intervalos."><i class="fas fa-trash"></i></button>
            </div>
          </div>
        </div>
    `)
})

//Removendo os itens de intervalos
$('body').on('click','.remove_intervalo',function(e){
  e.preventDefault()
  let row_item = $(this).parent().parent()
  $(row_item).remove()
})

//views car details
$('body').on('click','.btn-veiculo',function(){
  let id_locadora = $(this).data('id')
  $('#details-car-leased').html('')
  loading()

  axios.get(url+`?veiculos-locadora&id=${id_locadora}`)
       .then(resp =>{//console.log(resp.data)
         Swal.close()
         $('#detailsCarModal').modal('show')
         $('#details-car-leased').html(resp.data.details)

       })
})

//function de list general table
function listTable(data1 = '',data2 = ''){
  loading()

  axios.get(url+`?modal-views-general&data1=${data1}&data2=${data2}`)
       .then(resp =>{//console.log(resp.data)
         Swal.close()
         $('#viewsGeneralCarModal').modal('show')
         $('#footer-views-general').html(resp.data)
       })
}

//show modal views general table
$('#views-general').on('click',function(){
  listTable()
})

//Choose date for search list general table
$('#inputData2').on('change',function(){
  let data1 = $('#inputData1').val()
  let data2 = $(this).val()

  listTable(data1,data2)
})