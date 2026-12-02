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
    let id = $(this).data('id')

    axios.get(url+`?visualizar-dados&id=${id}`)
         .then(resp =>{//console.log(resp.data)
            $('#visualizarModal').modal('show')
            $('#lista-dados').html(resp.data)
         })
})

//Abrindo modal de cadastramento
$('#cadastro').click(function(){
    $('#pesquisaVeiculoModal').modal('show')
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

//#######################################################
$('#pesquisa-veiculo').click(function(){
  console.log('Minha Pica')
})