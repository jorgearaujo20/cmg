const url = 'app/oficina/veiculo/controller.php'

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

//Icon de loading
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
            $('#lista-veiculo').html(resp.data.lista)
            select()
            Swal.close()
         })
}

lista()

//input de pesquisar as missões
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

//Preenchimento do select
function select(){
    axios.get(url+`?select`)
         .then(resp =>{//console.log(resp.data)
            $('#cadCategoriaVeiculo').html(resp.data.categoria)
            $('#cadPatrimonioVeiculo').html(resp.data.patrimonio)
            $('#editCategoriaVeiculo').html(resp.data.categoria)
            $('#editPatrimonioVeiculo').html(resp.data.patrimonio)
            $('#cadLocadoraVeiculo').html(resp.data.locadora)
            $('#editLocadoraVeiculo').html(resp.data.locadora)
         })
}

//Formulário de cadastramento de veículo
$('#form-adicionar-veiculo').submit(function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-adicionar-veiculo',1)
          select()
    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            message('success','Cadastrado com sucesso')
            setTimeout(() => {
                window.location.reload()
            }, 1800);
         })
})

//Função da chamada da visualização detalhes veículo
function visualizarDetalheVeiculo(id_veiculo){

  axios.get(url+`?visualizar-detalhes-veiculo&id=${id_veiculo}`)
       .then(resp =>{console.log(resp.data)   
          Swal.close()
          $('#visualizarVeiculoMissaoModal').modal('show')
          $('#lista-detalhe-veiculo').html(resp.data.lista)
          $('#accordion-lista-detalhe').html(resp.data.lista_deslocamento)
          $('#btn-visual-veiculo').html(resp.data.btn)
       })
}

//Botão de impressão dos detalhes do veículos emporegados ou não
$('body').on('click','.btn-impressao-veiculo',function(){
  let id_veiculo = $(this).data('id')

  window.open(`app/oficina/veiculo/impressao/detalhe_veiculo.php?id=${id_veiculo}`,'_blank','popup')
})

//Botão de visualização dos detalhes do veículo
$('body').on('click','.btn-visual',function(){
    let id_veiculo = $(this).data('id')
    loading()
    select()

    visualizarDetalheVeiculo(id_veiculo)
})



//Botão de editar veiculo
$('body').on('click','.btn-editar-veiculo',function(){
    let id_veiculo = $(this).data('id')
    loading()
    
    $('#visualizarVeiculoMissaoModal').modal('hide')

    axios.get(url+`?editar-veiculo&id=${id_veiculo}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#editarVeiculoMissaoModal').modal('show')
            $('#editIdVeiculo').val(resp.data.id)
            $('#editPlacaVeiculo').val(resp.data.placa)
            $('#editModeloMarcaVeiculo').val(resp.data.modelo)
            $('#editCategoriaVeiculo').val(resp.data.id_categoria)
            $('#editPatrimonioVeiculo').val(resp.data.id_pertence)
            resp.data.id_pertence == 2 ? $('.mostrar-tipo-patrimonio').removeClass('d-none') : $('.mostrar-tipo-patrimonio').addClass('d-none')
            if(resp.data.id_tipo_patrimonio == 1){
              $('#editRadioPatrimonioFixo').prop('checked',true)
              $('.mostrar-opcao-locadora').addClass('d-none')
            }else{
              $('#editRadioPatrimonioEventual').prop('checked',true)
              $('.mostrar-opcao-locadora').removeClass('d-none')
            }  
            if(resp.data.abastecimento == 'CARTAO'){
              $('#editRadioAbastecimentoCartao').prop('checked',true)
            }else if(resp.data.abastecimento == 'CTF'){
              $('#editRadioAbastecimentoCtf').prop('checked',true)
            }else{
              $('#editRadioAbastecimentoCartaoCtf').prop('checked',true)
            }
            $('#editLocadoraVeiculo').val(resp.data.locadora)
            $('#editRenavamVeiculo').val(resp.data.renavam)
            $('#editCorVeiculo').val(resp.data.cor)
            $('#editAnoVeiculo').val(resp.data.ano)
            $('#editKmInicial').val(resp.data.km_inicial)
            $('#editKmFinal').val(resp.data.km_chegada)
            $('#editKmRevisao').val(resp.data.km_revisao)
            $('#editKmRodado').val(resp.data.km_total).prop('disabled',true)
         })
})

//Formulário de editar de veículo
$('#form-editar-veiculo').submit(function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-editar-veiculo',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#editarVeiculoMissaoModal').modal('hide')
            message('success','Alterado com sucesso')
            setTimeout(() => {              
              window.location.reload()
            }, 1700);
         })
})

//Exclusão do veículo
$('body').on('click','.btn-delete-veiculo',function(){
    let id_veiculo = $(this).data('id')
    loading()

    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Convicto!"
      }).then((result) => {
        if (result.isConfirmed) {
          axios.get(url+`?excluir-veiculo&id=${id_veiculo}`)
               .then(resp =>{
                    Swal.close()
                    if(resp.data){
                      message('success','Excluído com sucesso')
                      setTimeout(() => {
                          window.location.reload()
                      }, 1800);
                    }else{
                      message('error','Esse veículo não pode ser EXCLUÍDO')
                    }
               })
        }

      });
})

//Seleção para selecionar o patrimonio locado
$('select[name="patrimonio"]').change(function(){
  let patrimonioVeiculo = $(this).val()

          switch (patrimonioVeiculo) {
            case '1':
              $('.mostrar-abastecimento').removeClass('d-none')
              $('.mostrar-tipo-patrimonio').addClass('d-none')
              $('.mostrar-opcao-locadora').addClass('d-none')
              $('#editLocadoraVeiculo').val('')
              break;
            case '2':
              $('.mostrar-tipo-patrimonio').removeClass('d-none')
              $('.mostrar-abastecimento').removeClass('d-none')
              $('.mostrar-opcao-locadora').removeClass('d-none')
              break;          
            default:
                $('.mostrar-tipo-patrimonio').addClass('d-none')
                $('.mostrar-opcao-locadora').addClass('d-none')
                $('.mostrar-abastecimento').addClass('d-none')
                $('#editLocadoraVeiculo').val('')
              break;
          }  
})

//Seleção para selecionar o tipo de patrimonio locado
$('input[name="tipo_patrimonio"]').change(function(){

  let TipoPatrimonioVeiculo = $(this).val()

          switch (TipoPatrimonioVeiculo) {
            case '2':
                $('.mostrar-opcao-locadora').removeClass('d-none')
              break;          
            default:
                $('.mostrar-opcao-locadora').addClass('d-none')
              break;
          }  
})



//Botão para ativar/inativar a situação do veiculo

$('body').on('click','.btn-status-veiculo',function(){

  let id_veiculo = $(this).data('id')

  let status = $(this).data('status')

  loading()

  let titleStatus = status == 1 ? 'INATIVAR' : 'ATIVAR' 



  Swal.fire({

    title: `${titleStatus} veículo?`,

    icon: "warning",

    showCancelButton: true,

    confirmButtonColor: "#3085d6",

    cancelButtonColor: "#d33",

    confirmButtonText: "SIM, Convicto!"

  }).then((result) => {

    if (result.isConfirmed) {

      axios.get(url+`?mudar-status-veiculo&id=${id_veiculo}&status=${status}`)

           .then(resp =>{
                Swal.close()
                message('success',`Veículo ${titleStatus}`)
                visualizarDetalheVeiculo(id_veiculo)
           })
    }
  });
})

//Botão de cadastramento de sinistro no modal de devolução individual
$('body').on('click','.btn-cad-sinistro',async function(){
  let id_veiculo = $(this).data('id')

  $('#id_veiculo_modal_sinistro').val(id_veiculo)
  $('#sinistroVeiculoMissaoModal').modal('show')
})

//Formulario de cadastramento de sinistro no veículo
$('#form-sinistro-veiculo').on('submit',function(e){
  e.preventDefault()
  loading()

  const form = new FormData(this)
        form.append('form-sinistro-veiculo',1)

  axios.post(url,form)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          $(this)[0].reset()
          message('success','Sinistro Inserido')
          $('#sinistroVeiculoMissaoModal').modal('hide')                        
       })
})

//botão de detalhes do sinistro dentro do modal de visualização
$('body').on('click','.btn-modal-detalhe-sinistro',function(){
  let id_veiculo = $(this).data('id')
  loading()

  axios.get(url+`?detalhe-sinistro-veiculo&id=${id_veiculo}`)
       .then(resp =>{//console.log(resp.data)
          Swal.close()
          Swal.fire(resp.data.sinistro);
       })
})