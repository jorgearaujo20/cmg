const url = 'app/dirseg/hospedagem/controller.php'

//Função que emite a mensagem

function message(icon,title,time = 1500){
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timer: time
      });
}

//Função que chama a lista do cidade na tela principal

function lista(pesquisa = ''){
    axios.get(url+`?lista&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)
            $('#lista-hospedagem').html(resp.data)
            //selects()
         })
}

lista() //chama a função de listar o cidade
selects() //chamada do select

//Faz a pesquisa do policial

$('#pesquisar-hospedagem').keyup(function(){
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
        $('#inputSelectCidade').html(resp.data.cidade_id)
        $('#inputEditSelectCidade').html(resp.data.cidade_id)
        $('#inputSelectCidadeNome').html(resp.data.cidade_nome)
    })
}

/* //Botão de cadastro
$('.btn-cad-hospedagem').click(function(){
    //selects()    
}) */

//Selecionando a cidade para direcionar para o mapa
/* $('#inputSelectCidade').change(function(){
    let valorSelect = $(this).val()
    
}) */

$('#form-cad-hospedagem').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cad-hospedagem',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Cadastrado com sucesso')
            $('#cadastrarHospedagemModal').modal('hide')
            $(this)[0].reset()
            lista()
         })
})

//Puxando dados para o formulário editar do policial
$('body').on('click','.btn-edit',function(){
    let id_cidade = $(this).data('id')    
    selects()
    axios.get(url+`?puxar-dados-editar&id=${id_cidade}`)
         .then(resp =>{//console.log(resp.data)
            $('#editarHospedagemModal').modal('show') 
            $('#inputEditId').val(resp.data.id)           
            $('#inputEditCidade').val(resp.data.cidade)
            $('#inputEditRegiao').val(resp.data.regiao)
            $('#inputEditUnidade').val(resp.data.unidade)
        })
})

// Formmulário de alteração de dados do cidade
$('#form-edit-hospedagem').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-edit-hospedagem',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Alterado com sucesso!')
            $('#editHospedagemModal').modal('hide')
            lista()
         })
})

//Abrindo modal do mapa para pegar o endereço da hospedagem
$('#inputEnderecoHospedagem').focusin(function(){
    
    $('#mapCadDetalheCidadeModal').modal('show')   
})

$('#inputEditEndereco').focusin(function(){
    
    $('#mapCadDetalheCidadeModal').modal('show')   
})

//Função para visualizar ou editar 
function visualizarEditarHospedagem(modal,link,id){
    axios.get(url+`?${link}&id=${id}`)
    .then(resp =>{//console.log(resp.data)        
        $(modal).modal('show')
        $('#visual_hospedagem').html(resp.data.detalhe)
        $('#inputEditId').val(resp.data.id)
        $('#inputEditSelectCidade').val(resp.data.id_cidade)
        $('#inputEditGeolocalizacao').val(resp.data.geolocalizacao)
        $('#inputEditNomeLocal').val(resp.data.nome)
        $('#inputEditEndereco').val(resp.data.endereco)
        $('#inputEditPontoReferencia').val(resp.data.ponto_referencia)
        $('#inputEditObservacao').val(resp.data.observacao)
    })
} 

//botão de visualização dos detelhes da hospedagem
$('body').on('click','.btn-visual',function(){
    let id_hospedagem = $(this).data('id')
    
    visualizarEditarHospedagem('#visualHospedagemModal','visual-hospedagem',id_hospedagem)
})

//botão editar dados da hospedagem
$('body').on('click','.btn-edit',function(){
    let id_hospedagem = $(this).data('id')
    
    visualizarEditarHospedagem('#editHospedagemModal','editar-hospedagem',id_hospedagem)
})

$('body').on('click','.btn-del',function(){
    let id_hospedagem = $(this).data('id')
    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Confirmado!"
      }).then((result) => {
        if (result.isConfirmed) {
          axios.get(url+`?delete-hospedagem&id=${id_hospedagem}`)
               .then(resp =>{console.log(resp.data)
                    message('success','Excluído com sucesso!')
                    setTimeout(() => {
                        window.location.reload()
                    }, 1800);
               })
        }
      });
})