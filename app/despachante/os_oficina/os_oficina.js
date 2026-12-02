const url = 'app/despachante/os_oficina/controller.php'
let time = null

//##### Mensagem ##############
function message(icon,title,time = 1500){
      Swal.fire({
            icon: icon,
            title: title,
            showConfirmButton: false,
            timerProgressBar: true,
            timer: time
          });
}
//########### Carregamento #################
function loading(){
  return Swal.fire({
          title: 'Aguarde!!!',
          showConfirmButton: false,
          html: `<div class="loading"></div>`
        });
} 


//############################################ O.S AVARIAS ###############################################################
//##########################################################################################################################

$('#OSavarias').on('click',function(){
  listaAvaria()
})

//####################### função de lista das AVARIAS ########################################
function listaAvaria(pesquisa = ''){
  loading()
  axios.get(url+`?lista-avaria&pesquisa=${pesquisa}`)
       .then(resp =>{console.log(resp.data)
          Swal.close()
          $('#lista-os-avaria').html(resp.data.lista)
       })
}

$('#pesquisa-os-avarias').on('keyup',function(){
  let pesquisa = $(this).val()
  clearTimeout(time)
    if(pesquisa != ''){
        time = setTimeout(() => {
          listaAvaria(pesquisa)
      }, 1000); 
    }else{
      listaAvaria()
    }
})


//######################################################################
$('body').on('click','.btn-criar-os-avaria',function(){
  let id_avaria = $(this).data('id')
  $('#id_os_avaria').val(id_avaria)
  criarOsAvaria(id_avaria)
})


//######################################################################
function criarOsAvaria(id){
  loading()
  axios.get(url+`?criar-os-avaria&id=${id}`)
       .then(resp =>{console.log(resp.data)
         Swal.close()
         $('#numero-os-avaria').val(resp.data.numero_os)
         $('#lista-avaria-veiculo-os').html(resp.data.dados_os)
         $('#criarOsOficinaAvariaMissaoModal').modal('show')
         $('#lista-chefe-op-avaria').html(resp.data.chefe_op)
       })
}

//################################ Formulário Criação O.S Avaria ############################################
$('#form-cad-os-avaria').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-os-avaria',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
        Swal.close()
        message('success','O.S Cadastrada')
        setTimeout(() => {
          window.location.reload()
        }, 1800);
       })
})





//############################################ O.S SINSITROS ###############################################################
//##########################################################################################################################
function listaSinistro(pesquisa = ''){
  loading()
  axios.get(url+`?lista-sinistro&pesquisa=${pesquisa}`)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          $('#lista-os-sinistro').html(resp.data.lista)
       })
}

listaSinistro()

$('#pesquisa-veiculo-sinistro').on('keyup',function(){
  let pesquisa = $(this).val()
  clearTimeout(time)
    if(pesquisa != ''){
        time = setTimeout(() => {
          listaSinistro(pesquisa)
      }, 1000); 
    }else{
      listaSinistro()
    }
})


//######################################################################
$('body').on('click','.btn-criar-os',function(){
  let id_sinistro = $(this).data('id')
  $('#id_os_sinistro').val(id_sinistro)
  criarOsSinistro(id_sinistro)
})

//#######################################################################
$('body').on('click','.btn-visualizar-os',function(){
  let id_sinistro = $(this).data('id')
  
  axios.get(url+`?visualizar-os&id=${id_sinistro}`)
       .then(async resp =>{console.log(resp.data)
          if(resp.data){
            const { value: formValues } = await Swal.fire({
              title: "Detelhes da O.S",
              html: `${resp.data[0]} ${resp.data[1]} ${resp.data[2]}`,
              focusConfirm: false,
            });
          }else{
            const { value: formValues } = await Swal.fire({
              title: "Detelhes da O.S",
              html: `SEM ANEXOS DE SINISTRO`,
              focusConfirm: false,
            });
          }          
       })
})

//######################################################################
function criarOsSinistro(id){
  loading()
  axios.get(url+`?criar-os-sinistro&id=${id}`)
       .then(resp =>{//console.log(resp.data)
         Swal.close()
         $('#numero-os-sinistro').val(resp.data.numero_os)
         $('#lista-sinistro-veiculo-os').html(resp.data.dados_os)
         $('#criarOsOficinaSinistroMissaoModal').modal('show')
         $('#lista-chefe-operacao-os').html(resp.data.chefe_op)
       })
}

//################################ Formulário Criação O.S Sinistro ############################################
$('#form-cad-os-sinistro').on('submit',function(e){
  e.preventDefault()
  loading()

  Swal.fire({
        title: "QUAL A ESPECÍFICIDADE DO SINISTRO?",
        showDenyButton: true,
        showCancelButton: false,
        confirmButtonText: "ACIDENTE TRÂNSITO",
        denyButtonText: "OUTROS"
      }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
              acidente = 1
        } else if (result.isDenied) {
              acidente = 0
        }

          const form = new FormData(this)
            form.append('form-cad-os-sinistro',1)
            form.append('acidente',acidente)

          axios.post(url,form)
              .then(resp =>{console.log(resp.data)
                Swal.close()
                  message('success','O.S Cadastrada')
                  setTimeout(() => {
                    window.location.reload()
                  }, 1800);
              })
      });
})

//############################################ O.S REVISÃO ###############################################################
//##########################################################################################################################

$('#OSrevisao').on('click',function(){
  listaVeiculoRevisao()
})

//################################################### Função chama lista dos veículos da O.S ##############################
function listaVeiculoRevisao(pesquisa = ''){
  loading()
  axios.get(url+`?lista-veiculos-revisao&pesquisa=${pesquisa}`)
       .then(resp =>{//console.log(resp.data)
          Swal.close()          
          $('#lista-veiculo-revisao-os').html(resp.data.lista)
       })
}

$('#pesquisa-veiculo-revisao').on('keyup',function(){
  let pesquisa = $(this).val()
  clearTimeout(time)
    if(pesquisa != ''){
        time = setTimeout(() => {
          listaVeiculoRevisao(pesquisa)
      }, 1000); 
    }else{
      listaVeiculoRevisao()
    }
})

//#################################################  Botão criar lista de veículos #########################################
$('#criar-lista-veiculo').on('click',function(){
  $('#criarOsOficinaRevisaoMissaoModal').modal('show')  
})

$('#pesquisar-veiculo-os-oficina-revisao').on('keyup',function(){
  let pesquisa = $(this).val()
  clearTimeout(time)

  if(pesquisa != ''){
      time = setTimeout(() => {
        listaSelecionarVeiculoOsOfRevisao(pesquisa)
    }, 700); 
  }else{
      listaSelecionarVeiculoOsOfRevisao()
  } 
})

//######################################################
function listaSelecionarVeiculoOsOfRevisao(pesquisa = ''){
  loading()

  axios.get(url+`?listar-veiculos-os-oficina-revisao&pesquisa=${pesquisa}`)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          $('#lista-escolha-veiculo-os-ofinica-revisao').html(resp.data)
       })
}

//################################################################################
$('body').on('click','.link-escolha-veiculo-lista-revisao',function(){
  let id_km = $(this).data('id')
  loading()

  axios.get(url+`?buscar-dados-veiculo-revisao&id=${id_km}`)
       .then(resp =>{//console.log(resp.data)
          Swal.close()        
          $('#lista-escolha-veiculo-os-ofinica-revisao').html('')
          $('#lista-revisao-veiculo-os').prepend(`
              <tr>
                <td class="text-center">${resp.data.placa}</td>
                <td class="text-center">${resp.data.modelo}</td>
                <td class="text-center">
                  <input type="text" class="form-control" name="situacao[${resp.data.id_km}]" value="Revisão de Viagem"/>
                </td>
                <td class="text-center">${resp.data.updated}</td>
                <td class="text-center">
                    <a href="#" class="text-danger btn-del-list btn"><i class="fas fas fa-trash"></i></a>
                </td>
              </tr>  
          `)
       })
})
 //#################################################################################
 $('body').on('click','.btn-del-list',function(){
  let row_item = $(this).parent().parent()
      $(row_item).remove()
 })

//###################################################################################
$('#form-cad-lista-revisao').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-cad-lista-revisao',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
            $('tr').parent('#lista-revisao-veiculo-os').remove()
            message('success','Cadastrado com sucesso!')
            $('#criarOsOficinaRevisaoMissaoModal').modal('hide')
            setTimeout(() => {
              listaVeiculoRevisao()
            }, 1700); 
       })
})

//######################### Link deletar veiculo da lista de revisão ###########################
$('body').on('click','.btn-delete-veiculo-lista',function(){
  let id_lista_veiculo_revisao = $(this).data('id')  

      Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Pode!"
      }).then((result) => {
        loading()
        if (result.isConfirmed) {
          axios.get(url+`?delete-veiculo-lista-revisao&id=${id_lista_veiculo_revisao}`)
               .then(resp =>{//console.log(resp.data)
                Swal.close()
                message('success','Veículo excluído da lista')
                listaVeiculoRevisao()
              })
        }
        Swal.close()
      });  
})

