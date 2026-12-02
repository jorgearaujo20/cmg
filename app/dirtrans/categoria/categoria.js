const url = 'app/dirtrans/categoria/controller.php'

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
            $('#lista-categoria').html(resp.data.lista)
         })
}

lista()

//input de pesquisar as missões
$('#pesquisa-categoria').keyup(function(){
    let nome = $(this).val()
    if(nome != ''){
      lista(nome)
    }else{
      lista()
    }  
})

//Botão de visualização dos detalhes categoria
$('body').on('click','.btn-visual',function(){
    let id_categoria = $(this).data('id')

    axios.get(url+`?visualizar-dados-categoria&id=${id_categoria}`)
         .then(resp =>{//console.log(resp.data)
            $('#visualizarCategoriaModal').modal('show')
            $('#lista-dados-categoria').html(resp.data)
         })
})

//Abrindo modal de cadastramento
$('#cadastro-categoria').click(function(){
    $('#cadastrarCategoriaModal').modal('show')
})

//Botão de visualizar dentro do modal visualizar
$('body').on('click','.btn-editar-categoria',function(){
    let id_categoria = $(this).data('id')

    axios.get(url+`?editar-dados-categoria&id=${id_categoria}`)
         .then(resp =>{//console.log(resp.data)
            $('#editarCategoriaModal').modal('show')
            $('#visualizarCategoriaModal').modal('hide')
            $('#editIdCategoria').val(resp.data.id)
            $('#editNomeCategoria').val(resp.data.nome)
         })
})

//Botão de excluir dentro do modal visualizar
$('body').on('click','.btn-deletar-categoria',function(){
    let id_categoria = $(this).data('id')  

            Swal.fire({
                title: "Tem certeza que deseja EXCLUIR?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "SIM, Convicto!"
              }).then((result) => {
                if (result.isConfirmed) {
                    axios.get(url+`?excluir-dados-categoria&id=${id_categoria}`)
                         .then(resp =>{//console.log(resp.data)
                            $('#visualizarCategoriaModal').modal('hide')
                            message('success','Excluido com sucesso')
                            lista()
                        })
                }
              });
})

//Formulário de cadastramento da categoria do veículo
$('#form-cadastro-categoria').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cadastro-categoria',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Cadastrado com sucesso')
            $(this)[0].reset()
            $('#cadastrarCategoriaModal').modal('hide')
            lista()
         })
})

//Formulário de editamento da categoria do veículo
$('#form-editar-categoria').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-editar-categoria',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Editado com sucesso')
            $('#editarCategoriaModal').modal('hide')
            lista()
         })
})