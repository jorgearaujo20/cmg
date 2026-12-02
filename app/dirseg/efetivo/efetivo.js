const url = 'app/dirseg/efetivo/controller.php'

//Função que emite a mensagem

function message(icon,title,time = 1500){
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timer: time
      });
}

//Função que chama a lista do efetivo na tela principal

function lista(pesquisa = ''){
    axios.get(url+`?lista&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)
            $('#lista-efetivo').html(resp.data.lista)
            //selects()
         })
}

lista() //chama a função de listar o efetivo

//Faz a pesquisa do policial

$('#pesquisar-efetivo').keyup(function(){
    let pesquisa = $(this).val()
    if(pesquisa){
        lista(pesquisa)
    }else{
        lista()
    }
})

//Carrega o select do Modal de cadastro

function selects(){
    axios.get(url+`?selects`)
        .then(resp =>{//console.log(resp.data)
        $('.inputSit').html(resp.data.situacao)
        $('.inputInst').html(resp.data.instituicao)
        $('.inputPost').html(resp.data.posto_grad)
        $('.inputTipo').html(resp.data.tipo)
        $('.inputNivel').html(resp.data.nivel)
        $('.inputDiretoria').html(resp.data.diretoria)
    })
}

//Selecionando o Tipo amostra o nível

$('.inputTipo').change(function(){
    let tipo = $(this).val()
    tipo == 1 ? $('.selectNivel').removeClass('d-none') : $('.selectNivel').addClass('d-none')
})

//Botão de cadastro

$('.btn-cad-efetivo').click(function(){
    selects()    
})

//Cadastrar dados do policial

$('#form-cad-efetivo').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cad-efetivo',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Cadastrado com sucesso')
            $('#cadastrarEfetivoModal').modal('hide')
            $(this)[0].reset()
            lista()
         })
})

//Puxando dados para o formulário editar do policial

$('body').on('click','.btn-edit',function(){
    let id_efetivo = $(this).data('id')
    selects()

    $('#visualizarEfetivoModal').modal('hide')

    axios.get(url+`?puxar-dados-editar&id=${id_efetivo}`)
         .then(resp =>{//console.log(resp.data)
            $('#visualizarEfetivoModal').on('hidden.bs.modal', function (e) {
                $('body').addClass('modal-open');
              })
            $('#editarEfetivoModal').modal('show') 
            $('#inputId-edit').val(resp.data.id)           
            $('#inputCode-edit').val(resp.data.code)
            $('#inputNome-edit').val(resp.data.nome)
            $('#inputSit-edit').val(resp.data.sit)
            $('#inputInst-edit').val(resp.data.insti)
            $('#inputPost-edit').val(resp.data.pg)
            $('#inputDiretoria-edit').val(resp.data.diretoria)
            $('#inputTipo-edit').val(resp.data.tipo)
            $('#inputNivel-edit').val(resp.data.nivel)
            resp.data.tipo >= 2 ? $('.selectNivel').addClass('d-none') : $('.selectNivel').removeClass('d-none')
        })
})

// Formmulário de alteração de dados do Efetivo

$('#form-edit-efetivo').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-edit-efetivo',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Alterado com sucesso!')
            $('#editarEfetivoModal').modal('hide')
            lista()
         })

})

//Apagando dados do policial

$('body').on('click','.btn-del',function(){
    let id_efetivo = $(this).data('id')

        Swal.fire({
            title: "Tem certeza que deseja APAGAR?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "SIM, Convicto!"
        }).then((result) => {
            if (result.isConfirmed) {
                axios.get(url+`?delete-efetivo&id=${id_efetivo}`)
                     .then(resp =>{
                        $('#visualizarEfetivoModal').modal('hide')
                        message('success','Apagado com sucesso!')
                        lista()
                     })
            }
        });
})

//VBot]ao de visualização dos detalhes do usuário efetivo cmg
$('body').on('click','.btn-visual',function(){
    let id_efetivo = $(this).data('id')

    axios.get(url+`?visualizacao-efetivo&id=${id_efetivo}`)
         .then(resp =>{//console.log(resp.data)
            $('#visualizarEfetivoModal').modal('show')
            $('#lista-visual-efetivo').html(resp.data.detalhe)
            $('#btn-editar-excluir').html(resp.data.btns)
         })
})

//Botão para zerar senha do usuario
$('body').on('click','.btn-senha',function(){
    let id_efetivo = $(this).data('id')

    Swal.fire({
        title: "Deseja ZERAR a senha do Usuário do Sistema?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, pode zerar!"
    }).then((result) => {
        if (result.isConfirmed) {
            axios.get(url+`?zerar-senha-efetivo&id=${id_efetivo}`)
                 .then(resp =>{
                    message('success','Senha zerada!')
                    $('#visualizarEfetivoModal').modal('hide')
                    lista()
                 })
        }
    });
})

