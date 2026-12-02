const url = 'app/vistoriador/home/controller.php'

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

//Função chamada da lista tela principal
function lista(pesquisa = ''){
    loading()

    axios.get(url+`?lista-devolucao-veiculos&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#lista-devolucao-veiculo').html(resp.data.lista)
         })
}

lista()

let time = null
//input de pesquisar as missões
$('#pesquisa-devolucao').keyup(function(){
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

//### Link de Direcionamento do checklist do motorista ########
$('body').on('click','.btn-checklist',function(){
    let id_missao_motorista = $(this).data('id')
       
    visualDetalheVeiculo(id_missao_motorista)
})

//Função de chamada da visualização do detalhe do veículo
function visualDetalheVeiculo(id_missao_motorista){
    loading() 

    axios.get(url+`?visualizar-detalhes&id=${id_missao_motorista}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#visualizacaoCargaVeiculoMissaoModal').modal('show')
            $('#detalhe-veiculo-1').html(resp.data.visual_1)
            $('#detalhe-veiculo-2').html(resp.data.visual_2)
            $('#id_km_veiculo_problema').val(resp.data.id_km_veiculo)            
            $('#textarea-relato-motorista').val(resp.data.detalhes_problema)
            $('#textarea-relato-motorista').prop('disabled',true)  
            if(resp.data.avaria_vistoriador != ''){
                $('#relato-vistoriador').val(resp.data.avaria_vistoriador)
                $('#relato-vistoriador').prop('disabled',true)
                $('#descricao-vistoriador').html(resp.data.vistoriador)
                $('#btn-cad-avaria-vistoriador').addClass('d-none')
            }else{
                $('#relato-vistoriador').val(resp.data.avaria_vistoriador)
                $('#relato-vistoriador').prop('disabled',false)
                $('#descricao-vistoriador').html('')
                $('#btn-cad-avaria-vistoriador').removeClass('d-none')
            } 
            $.each(resp.data.fotos,function(index,value){
              $(`#link-foto-${index}`).attr('href',`app/carga_veiculo/foto_veiculo/${resp.data.id_km_veiculo}/${value}`)
              $(`#img-${index}`).attr('src',`app/carga_veiculo/foto_veiculo/${resp.data.id_km_veiculo}/${value}`)
              //console.log(index,value)
            })
         })
  }
//### formulario de cadastramento da avaria relatada pelo motorista ########
$('#form-cad-problema-veiculo').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-cad-problema-veiculo',1)

    axios.post(url,form)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            message('success','Relato cadastrado!')
            visualDetalheVeiculo(resp.data)
         })
})

//##### Botão para chamar a tela modal de devolução de veículo ##############
$('body').on('click','.btn-devolucao-veiculo',function(){
    let id_km = $(this).data('id')
    loading()
    
    axios.get(url+`?dados-preenchimento-dev-individual&id=${id_km}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#devolucaoIndividualVeiculoMissaoModal').modal('show')
            $('#devolucao-individual-veiculo').html(resp.data.lista)
            /* $('.id_os_modal_devolucao').val(id_os)
            $('#btns-modal-devolucao').html(resp.data.btn)            
            $('#devolucaoIndividualVeiculoMissaoModal').modal('show')//devolucao_pagamento_veiculo.php
              */           
         })
})

//Formulario de cadastramento da devolução do veículo
$('#form-devolucao-individual-veiculo').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-devolucao-individual-veiculo',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            message('success','Devolução do veículo realizado')
            setTimeout(() => {
                window.location.reload()
            }, 1800);            
         })
})