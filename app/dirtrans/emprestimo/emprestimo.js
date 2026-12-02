const url = 'app/dirtrans/emprestimo/controller.php'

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
    let id_local_emprestimo = $(this).data('id')

    listaVeiculoEmprestado(id_local_emprestimo)
})

//Função de visualização dos veículos no local
function listaVeiculoEmprestado(id){
  loading()
    axios.get(url+`?visualizar-dados&id=${id}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#visualizarModal').modal('show')
            $('#lista-dados').html(resp.data)
         })
}

//#######################################################
$('body').on('click','.btn-editar-veiculo',async function(){
  let id_lista_local_emprestimo = $(this).data('id')
  let id_local_emprestimo = $(this).data('id_local')
  let data_emprestimo = $(this).data('emprestimo')
  console.log(data_emprestimo)

  const { value: formValues } = await Swal.fire({
      title: "Altere a Data Emprestimo",
      html: `<input type="date" class="form-control" id="data-emprestimo" value="${data_emprestimo}">`,
      focusConfirm: false,
      preConfirm: () => {
        return document.getElementById("data-emprestimo").value
        ;
      }
    });
    if (formValues) {
      axios.get(url+`?alterar-data-lista-emprestimo&id=${id_lista_local_emprestimo}&data=${formValues}`)
           .then(resp =>{console.log(resp.data)
             message('success','Data Alterada')
             setTimeout(() => {
              listaVeiculoEmprestado(id_local_emprestimo)
             }, 1800);             
           })
    }
})

//Função de ativar e desativar o veículo do local de emprestimo
$('body').on('click','.btn-status',function(){
  let id_local_emprestimo = $(this).data('id')
  let status = $(this).data('status')
  let local_emprestimo = $(this).data('local')

  situacao = status == 1 ? 'INATIVAR' : 'ATIVAR'

      Swal.fire({
        title: `Tem certeza que deseja ${situacao}?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
    }).then((result) => {
      if (result.isConfirmed) {
        axios.get(url+`?mudar-status-veiculo-emprestado&id=${id_local_emprestimo}&status=${status}`)
             .then(resp =>{console.log(resp.data)
               listaVeiculoEmprestado(local_emprestimo)
             })
      }
    });
})

//#### Inserir Veículo no Local Emprestado #######
$('body').on('click','.btn-inserir',function(){
  let id_local_emprestimo = $(this).data('id')
  
  $('#inserirVeiculoEMprestadoModal').modal('show')
  $('#id_local_Emprestimo').val(id_local_emprestimo)
})

//Procurando Veículo para lista de emprestimo
$('#cadVeiculoEmprestimo').keyup(function(){
    let pesquisa = $(this).val()
    
    clearTimeout(time)

    if(pesquisa != ''){
        time = setTimeout(() => {
          axios.get(url+`?lista-veiculo-emprestimo&pesquisa=${pesquisa}`)
               .then(resp =>{console.log(resp.data)
                 $('#lista-veiculo-emprestimo').html(resp.data)
               })
      }, 1000);      
    }else{
      $('#lista-veiculo-emprestimo').html('')
    }  
})

//Veículo escolhido
$('body').on('click','.btn-veiculo-escolhido',function(){
  let id_veiculo = $(this).data('id')

  $('#cadVeiculoEmprestimo').val($(this)[0].text)
  $('#IdCadVeiculoEmprestimo').val(id_veiculo)
  $('#lista-veiculo-emprestimo').html('')
})

//Formulário de Inserção do veículo no Emprestimo
$('#form-inserir-veiculo-emprestimo').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-inserir-veiculo-emprestimo',1)

  axios.post(url,form)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          message('success','Veículo Inserido!')
          $('#inserirVeiculoEMprestadoModal').modal('hide')
          setTimeout(() => {
            listaVeiculoEmprestado(resp.data)
            $(this)[0].reset()
          }, 1600);        
       })
})

//Deletando veículo do local de emprestimo
$('body').on('click','.btn-delete-veiculo',function(){
  let id_local_emprestimo = $(this).data('id')

    Swal.fire({
      title: "Tem certeza?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "SIM!"
  }).then((result) => {
    if (result.isConfirmed) {
      loading()
       axios.get(url+`?delete-veiculo-local-emprestimo&id=${id_local_emprestimo}`)
            .then(resp =>{console.log(resp.data)
              Swal.close()
              $('#inserirVeiculoEMprestadoModal').modal('hide')
              listaVeiculoEmprestado(id_local_emprestimo)
            })
    }
  });
})

//Abrindo modal de cadastramento
$('#cadastro').click(function(){
    $('#cadastrarModal').modal('show')
})

//Botão de visualizar dentro do modal visualizar
$('body').on('click','.btn-editar',function(){
    let id = $(this).data('id')

    axios.get(url+`?editar-dados&id=${id}`)
         .then(resp =>{//console.log(resp.data)
            $('#editarModal').modal('show')
            $('#visualizarModal').modal('hide')
            $('#editId').val(resp.data.id)
            $('#editNome').val(resp.data.nome)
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
            lista()
         })
})

//###########################################################
$('#visao-geral').on('click',function(){
  loading()

  axios.get(url+`?visao-geral-emprestimo`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          $('#visaoGeralModal').modal('show')
          $('#lista-local').html(resp.data.local)
          $('#lista-modelo').html(resp.data.modelo)
       })  
})

//#############################################################
$('body').on('click','.btn-print',function(){
  let id_local_emprestimo = $(this).data('id')
  window.open(`app/dirtrans/emprestimo/impressao/visao_individual.php?id=${id_local_emprestimo}`,'_blank','popup')
})

//#############################################################
$('#btn-imprimir-visao-geral').on('click',function(){
  window.open(`app/dirtrans/emprestimo/impressao/geral.php`,'_blank','popup')
})

//###############################################################
$('#pesquisa-veiculo').on('click',function(){  
  $('#pesquisaVeiculoModal').modal('show') 
  listaVeiculoEmprestados()    
})

//###########################################################
function listaVeiculoEmprestados(pesquisa = ''){
  loading()
  axios.get(url+`?lista-veiculos-emprestados&pesquisa=${pesquisa}`) 
       .then(resp =>{console.log(resp.data)
          Swal.close()          
          $('#lista-veiculo-emprestado').html(resp.data)
       })
}

//##############################################################
//input de pesquisar as missões
$('#pesquisa-veiculo-emprestimo').keyup(function(){
    let nome = $(this).val()
    
    clearTimeout(time)

    if(nome != ''){
        time = setTimeout(() => {
          listaVeiculoEmprestados(nome)
      }, 1000);      
    }else{
      listaVeiculoEmprestados()
    }  
})