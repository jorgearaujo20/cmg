const url = 'app/oficina/sinistro/controller.php'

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

//################################################
function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}

//Pesquisa personalizada com timeOut
  function pesquisarComDelay(seletor, callback, delay = 1000) {
        let timeout = null;
        
        $(seletor).on('input', function() {
            const valor = $(this).val();
            clearTimeout(timeout);
            
            timeout = setTimeout(() => {
                callback(valor);
            }, valor ? delay : 0);
        });
    }

//#####################################################################
    function listaSinistro(pesquisa = ''){
        loading()
    
            axios.get(url+`?lista-sinistro&pesquisa=${pesquisa}`)
                 .then(resp =>{console.log(resp.data)
                    Swal.close()
                    $('#lista-sinistro').html(resp.data)
                })
        
    }

    listaSinistro()
//-----------------------------------------------------------------
    pesquisarComDelay('#pesquisa-sinistro', listaSinistro, delay = 1000)

//#####################################################################
$('body').on('click','.btn-visual-sinistro',function(){
    let id_sinistro = $(this).data('id')
    loading()

    axios.get(url+`?visual-sinistro&id=${id_sinistro}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#visualizarDetalhesModal').modal('show')
            $('#detalhe-sinistro').html(resp.data)
         })
})