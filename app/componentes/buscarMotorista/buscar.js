const path_url = 'app/componentes/buscarMotorista/controller.php'

//###########################################################
function loading(){
    Swal.fire({
      title: 'Aguarde!!!',
      showConfirmButton: false,
      html: `<div class="loading"></div>`
    });
  }

//###########################################################
  function lista(pesquisa = ''){
    loading()

    axios.get(path_url+`?lista-motoristas&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#list-driver').html(resp.data.lista)
         })
  }

  lista()

  //##########################################################
  let time = null
//input de pesquisar as missões
$('#inputBuscarMotorista').keyup(function(){
    let nome = $(this).val()
    clearTimeout(time)

    if(nome != ''){
        $('#list-driver').removeClass('d-none')
        time = setTimeout(() => {
          lista(nome)
      }, 1000); 
    } 
})