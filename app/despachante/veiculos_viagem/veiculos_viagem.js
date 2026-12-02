const url = 'app/despachante/veiculos_viagem/controller.php'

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
         .then(resp =>{console.log(resp.data)  
            Swal.close()
            $('#lista-veiculos').html(resp.data.lista)
         })
}

lista()

let time = null

//input de pesquisar as missões
$('#pesquisa-veiculo').keyup(function(){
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

//####################################################
$('body').on('submit','#form-cad-cartao',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-cad-cartao',1)

    axios.post(url,form)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            message('success','Cartão Inserido!')
            lista()
         })
})

//###############################################
$('body').on('click','.btn-delete-cartao',function(){
    const id_cartao = $(this).data('id')

    Swal.fire({
        title: "Tem Certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
        }).then((result) => {
        if (result.isConfirmed) {
            loading()
            axios.get(url+`?delete-cartao&id=${id_cartao}`)
                 .then(resp =>{
                    Swal.close()
                    message('success','Excluído!')
                    lista()
                 })
        }
    });
})
//#######################################################
$('#impressao-lista').on('click',function(){
    window.open('app/despachante/veiculos_viagem/imprimir/lista_veiculos.php','_blank','popup')
})