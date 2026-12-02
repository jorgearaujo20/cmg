const url = 'app/carga_veiculo/permuta/controller.php'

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

function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}

//################## Function call list the exchange #######################
function listaPermuta(pesquisa = ''){
  loading()
  let solicitacao = null
console.log('minha pica')
  axios.get(url+`?lista-permuta-geral&pesquisa=${pesquisa}`)
       .then(resp =>{//console.log(resp.data)
         Swal.close()
         $('#lista-permuta').html(resp.data.lista)
         if(resp.data.alert_aceitacao != ''){
          Swal.fire({
            title: resp.data.alert_aceitacao,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "SIM, Aceito!",
            cancelButtonText: "NÃO Aceito!"
          }).then((result) => {//console.log(result)
            if (result.isConfirmed) {
              solicitacao = 1; //Soliciatação aceita
            }else if(result.dismiss == "cancel"){
              solicitacao = 2; //Soliciatação recusada
            }
            axios.get(url+`?solicitacao-permuta&id=${resp.data.id}&solic=${solicitacao}`)
                 .then(resp =>{//console.log(resp.data)
                    message('success','Decisão da Permuta realizada')
                    setTimeout(() => {
                      window.location.reload()
                    }, 1700);
                 })
          });
         }        
       })
}

listaPermuta()

let time = null
//input de pesquisar as missões
$('#pesquisa-permuta').keyup(function(){
    let nome = $(this).val()
    clearTimeout(time)
    if(nome != ''){
        time = setTimeout(() => {
          listaPermuta(nome)
      }, 1000);      
    }else{
      listaPermuta()
    }  
})

//####################### button call modal register exchange ###################
$('#btn-cad-modal-permuta').on('click',function(){
  $('#cadPermutaModal').modal('show')
  selectExchangeAll()
})


//################### Function the call select ####################################
function selectExchangeAll(){

  axios.get(url+`?select-exchange-all`)
       .then(resp =>{//console.log(resp.data)
          $('#cadPermutante').html(resp.data.effective)
          $('#editPermutante').html(resp.data.effective)
          //$('#editExchangePermutante').html(resp.data.effective)
       })
}

//############################### Form cad Permuta ######################################
$('#form-cad-permuta').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-permuta',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
         Swal.close()
         $(this)[0].reset()
         message('success','Permuta Solicitada')
         setTimeout(() => {
            window.location.reload()
         }, 1700);
       })
})

//################################ button view exchange ####################################
$('body').on('click','.btn-visual',function(){
  let id_permuta = $(this).data('id')
  let tipo = $(this).data('tipo')
  selectExchangeAll()
  loading()  

  axios.get(url+`?view-exchange&id=${id_permuta}&tipo=${tipo}`)
       .then(resp =>{//console.log(resp.data)
        Swal.close()
        $('#visualPermutaModal').modal('show')
        $('#permutado').text(resp.data.permutado)
        $('#code-permutado').text(resp.data.code_permutado)
        $('#data-permutado').text(resp.data.data_escalado)
        $('#permutante').text(resp.data.permutante)
        $('#code-permutante').text(resp.data.code_permutante)
        $('#data-permutante').text(resp.data.data_permutante)
        $('#motivo-permutado').text(resp.data.motivo)
        $('#visual-solicitacao').html(resp.data.solicitacao)
        $('#visual-autorizacao').html(resp.data.autorizacao)
        $('#visual-btn').html(resp.data.btn)
       })
})

//#################################### button modal view edit #################################
$('body').on('click','.btn-visual-edit',function(){
  let id_permuta = $(this).data('id')
  loading()

  axios.get(url+`?editar-permuta&id=${id_permuta}`)
       .then(resp =>{console.log(resp.data)
         Swal.close()
         $('#visualPermutaModal').modal('hide')
         $('#editPermutaModal').modal('show')
         $('#editIdPermuta').val(id_permuta)
         $('#editDataEscalado').val(resp.data.data_escalado)
         $('#editDataPermuta').val(resp.data.data_permutante)
         $('#editPermutante').val(resp.data.id_permutante)
         $('#editMotivo').val(resp.data.motivo)
       })
})

//################################# Form View Edit exchange Data #############################################
$('#form-edit-permuta').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-edit-permuta',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          message('success','Dados Alterados')
          setTimeout(() => {
            window.location.reload()
          }, 1700);
       })
})

//############################### Button del excahnge modal view #############################################
$('body').on('click','.btn-visual-del',function(){
  let id_permuta = $(this).data('id')
  loading()

        Swal.fire({
          title: 'Tem certeza que deseja EXCLUIR?',
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "SIM",
        }).then((result) => {//console.log(result)
          if (result.isConfirmed) {
            axios.get(url+`?delete-permuta&id=${id_permuta}`)
               .then(resp =>{//console.log(resp.data)
                Swal.close()
                  message('success','Permuta Excluída')
                  setTimeout(() => {
                    window.location.reload()
                  }, 1700);
               })
          }          
        });
})

//####################################### button print exchange #############################################
$('body').on('click','.btn-visual-print',function(){
  let id_permuta = $(this).data('id')

  window.open(`/app/carga_veiculo/permuta/imprimir/solicitacao.php?id=${id_permuta}`,'_blank','popup')
  /* axios.get(url+`?print-request-exchange&id=${id_permuta}`)
       .then(resp =>{console.log(resp.data)
          
       }) */  
})