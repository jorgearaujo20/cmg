const url = 'app/dirtrans/patrimonio/controller.php'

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
    axios.get(url+`?lista&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)            
            $('#lista-patrimonio').html(resp.data.lista)
         })
}

lista()

//input de pesquisar as missões
$('#pesquisa-patrimonio').keyup(function(){
    let nome = $(this).val()
    if(nome != ''){
      lista(nome)
    }else{
      lista()
    }  
})

//Botão de visualização dos detalhes patrimonio
$('body').on('click','.btn-visual',function(){
    let id_patrimonio = $(this).data('id')

    axios.get(url+`?visualizar-dados-patrimonio&id=${id_patrimonio}`)
         .then(resp =>{//console.log(resp.data)
            $('#visualizarPatrimonioModal').modal('show')
            $('#lista-dados-patrimonio').html(resp.data)
         })
})

//Abrindo modal de cadastramento
$('#cadastro-patrimonio').click(function(){
    $('#cadastrarPatrimonioModal').modal('show')
})

//Botão de visualizar dentro do modal visualizar
$('body').on('click','.btn-editar-patrimonio',function(){
    let id_patrimonio = $(this).data('id')

    axios.get(url+`?editar-dados-patrimonio&id=${id_patrimonio}`)
         .then(resp =>{//console.log(resp.data)
            $('#editarPatrimonioModal').modal('show')
            $('#visualizarPatrimonioModal').modal('hide')
            $('#editIdPatrimonio').val(resp.data.id)
            $('#editNomePatrimonio').val(resp.data.nome)
         })
})

//Botão de excluir dentro do modal visualizar
$('body').on('click','.btn-deletar-patrimonio',function(){
    let id_patrimonio = $(this).data('id')  

            Swal.fire({
                title: "Tem certeza que deseja EXCLUIR?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "SIM, Convicto!"
              }).then((result) => {
                if (result.isConfirmed) {
                    axios.get(url+`?excluir-dados-patrimonio&id=${id_patrimonio}`)
                         .then(resp =>{//console.log(resp.data)
                            $('#visualizarPatrimonioModal').modal('hide')
                            message('success','Excluido com sucesso')
                            lista()
                        })
                }
              });
})

//Formulário de cadastramento da patrimonio do veículo
$('#form-cadastro-patrimonio').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cadastro-patrimonio',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Cadastrado com sucesso')
            $(this)[0].reset()
            $('#cadastrarPatrimonioModal').modal('hide')
            lista()
         })
})

//Formulário de editamento da patrimonio do veículo
$('#form-editar-patrimonio').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-editar-patrimonio',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Editado com sucesso')
            $('#editarPatrimonioModal').modal('hide')
            lista()
         })
})