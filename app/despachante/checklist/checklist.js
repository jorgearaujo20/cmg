const url = 'app/despachante/checklist/controller.php'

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
function listaChecklist(pesquisa = ''){
    loading()

    axios.get(url+`?lista-checklist&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)  
            Swal.close()
            $('#lista-checklist').html(resp.data.lista)
         })
}

listaChecklist()

let time = null
//input de pesquisar as missões
$('#pesquisa-checklist').keyup(function(){
    let nome = $(this).val()
    
    clearTimeout(time)

    if(nome != ''){
        time = setTimeout(() => {
            listaChecklist(nome)
      }, 1000);      
    }else{
        listaChecklist()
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