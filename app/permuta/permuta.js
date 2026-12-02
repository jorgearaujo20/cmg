const url = 'app/permuta/controller.php'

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

//function loading seel data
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
            $('#lista-permuta').html(resp.data.lista)
         })
}

lista()

let time = null
//input de pesquisar as missões
$('#pesquisa-permuta').keyup(function(){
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

//#################################### button authorization #################
$('body').on('click','.btn-autorizacao',function(){
    let id_permuta = $(this).data('id')
    let authorization = null
    loading()

    Swal.fire({
        title: "Autorizar a PERMUTA?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "DEFERIR",
        cancelButtonText: "INDEFERIR"
      }).then(async(result) => {
        Swal.close()
        if (result.isConfirmed) {
          authorization = 1
        }else if(result.dismiss == 'cancel'){
          authorization = 2
        }
          const { value: formValues } = await Swal.fire({
            title: "Confirmar Senha Autorização",
            html: `<div class="form-group row">
                    <label for="inputCode" class="col-sm-3 col-form-label">Matrícula</label>
                      <div class="col-sm-9">
                      <input type="text" class="form-control" id="inputCode" required maxlength=8>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="inputSenha" class="col-sm-3 col-form-label">Senha</label>
                      <div class="col-sm-9">
                      <input type="password" class="form-control" id="inputSenha">
                    </div>
                  </div>`,
            focusConfirm: false,
            preConfirm: () => {
              return [
                document.getElementById("inputCode").value,
                document.getElementById("inputSenha").value
              ];
            }
          });
          if (formValues) {
            loading()
            axios.get(url+`?autorizacao-permuta&id=${id_permuta}&auto=${authorization}&code=${formValues[0]}&senha=${formValues[1]}`)
                 .then(resp =>{//console.log(resp.data)
                   Swal.close()
                   message('warning',resp.data,3000)
                   setTimeout(() => {
                    window.location.reload()
                   }, 1700);
                 })
          }
        });
})

//################################################ button print exchange #############################
$('body').on('click','.btn-print',function(){
    let id_permuta = $(this).data('id')
    
    window.open(`/app/permuta/imprimir/solicitacao.php?id=${id_permuta}`,'_blank','popup')
})