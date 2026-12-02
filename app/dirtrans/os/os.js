const url = 'app/dirtrans/os/controller.php'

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
            $('#id-os').val(resp.data.os.id)
            $('#numero-os').val(resp.data.os.numero_ordem)
            $('#objetivo-os').val(resp.data.os.objetivo)
            $('#local-os').val(resp.data.os.local_apresentacao)
            $('#local-inicio-os').val(resp.data.os.local_apresentacao)
            $('#data-inicio-os').val(resp.data.os.data_inicio)
            $('#horario-os').val(resp.data.os.horario)
            $('#hora-inicio-os').val(resp.data.os.horario)
            $('#solicitante-os').val(resp.data.os.solicitante)
            $('#referencia-os').val(resp.data.os.tipo_solicitacao)
            $('#lista-veiculos-os').html(resp.data.veiculo)
            $('.btn-os').html(resp.data.btn)
         })
})

//Formulário de edtção da OS
$('#form-editar-os').on('submit',function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-editar-os',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            $(this)[0].reset()
            window.location.reload()
         })
})

//Botão de editar os
$('body').on('click','.btn-print',function(){
    let id_os = $(this).data('id')

    window.location = `app/dirtrans/impressao/ordem_servico.php?id=${id_os}`
    
})

//Botão de ecluir OS
$('body').on('click','.btn-excluir',function(){
    let id_os = $(this).data('id')

    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Certeza!"
      }).then((result) => {
        if (result.isConfirmed) {
            axios.get(url+`?excluir-os&id=${id_os}`)
                 .then(resp =>{//console.log(resp.data)
                    window.location.reload()
                 })
        }
      });
})
