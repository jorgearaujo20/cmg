const url = 'app/despachante/usuario/controller.php'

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
            $('#lista-usuario').html(resp.data.lista)
         })
}

lista()

let time = null
//input de pesquisar as missões
$('#pesquisa-usuario').keyup(function(){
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

//Botão resetar senha do usuario
$('body').on('click','.btn-reset-senha',function(){
    let id_efetivo = $(this).data('id')

    Swal.fire({
        title: "Tem certeza que deseja RESETAR A SENHA?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, convicto!"
      }).then((result) => {
        if (result.isConfirmed) {
            axios.get(url+`?resetar-senha-usuario&id=${id_efetivo}`)
                 .then(resp =>{//console.log(resp.data)
                    message('success','Senha resetada')
                    $('#visualizarUsuarioModal').modal('hide')
                  })
        }
      });    
})

