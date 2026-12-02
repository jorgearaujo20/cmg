const url = 'app/dirseg/cidade/controller.php'

//Função que emite a mensagem
function message(icon,title,time = 1500){
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timer: time
      });
}

//Função que chama a lista do cidade na tela principal
function lista(pesquisa = ''){
    axios.get(url+`?lista&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)
            $('#lista-cidade').html(resp.data)
            //selects()
         })
}

lista() //chama a função de listar o cidade

//Faz a pesquisa do policial
$('#pesquisar-cidade').keyup(function(){
    let pesquisa = $(this).val()
    if(pesquisa){
        lista(pesquisa)
    }else{
        lista()
    }
})

//Carrega o select do Modal de cadastro
function selects(){
    axios.get(url+`?selects`)
        .then(resp =>{//console.log(resp.data)
        $('.inputRegiao').html(resp.data.regiao)
        $('.inputUnidade').html(resp.data.unidade)
        $('#selecao-cidade').html(resp.data.cidade)
        
    })
}

//função para select da modal cadastrar detalhes das cidades
function selectHospedagem(id_cidade){
    axios.get(url+`?select-hospedagem&id=${id_cidade}`)
         .then(resp =>{//console.log(resp.data)
            $('#inputCadHospedagemGe').html(resp.data)
            $('#inputCadHospedagemEfetivo').html(resp.data)
         })    
}

//Botão de cadastro
$('.btn-cad-cidade').click(function(){
    selects()    
})

//Cadastrar dados do policial
$('#form-cad-cidade').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cad-cidade',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Cadastrado com sucesso')
            $('#cadastrarCidadeModal').modal('hide')
            $(this)[0].reset()
            lista()
         })
})

//Puxando dados para o formulário editar do policial
$('body').on('click','.btn-edit',function(){
    let id_cidade = $(this).data('id')    
    selects()
    axios.get(url+`?puxar-dados-editar&id=${id_cidade}`)
         .then(resp =>{//console.log(resp.data)
            $('#editarCidadeModal').modal('show') 
            $('#inputEditId').val(resp.data.id)           
            $('#inputEditCidade').val(resp.data.cidade)
            $('#inputEditRegiao').val(resp.data.regiao)
            $('#inputEditUnidade').val(resp.data.unidade)
        })
})

// Formmulário de alteração de dados do cidade
$('#form-edit-cidade').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-edit-cidade',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Alterado com sucesso!')
            $('#editarCidadeModal').modal('hide')
            lista()
         })

})

//Visualizando detalhes das informações das cidades
$('body').on('click','.btn-detalhes',function(){
    let id_cidade = $(this).data('id')
    let situacao = $(this).data('situacao')

    $('#id_cidade_cad_detalhe').val(id_cidade)
    
    if(situacao == 1){
        //selectHospedagem(id_cidade)
        $('#cadastrarDetalheCidadeModal').modal('show')
        $('#form-cad-detalhe-cidade')[0].reset()
    }else{
        $('#cadastrarVisualCidadeModal').modal('show')
    }

    axios.get(url+`?detalhe-cidade&id=${id_cidade}`)
         .then(resp =>{console.log(resp.data)
            $('#cadastrarDetalheCidadeTitle').text(resp.data.cidade+' / '+resp.data.regiao+' / '+resp.data.unidade)
            $('#cadastrarVisualCidadeTitle').html(`${resp.data.cidade} / ${resp.data.regiao} /  ${resp.data.unidade} <br><em>Atualizado: ${resp.data.data}</em>`)
            situacao != 1 ? $('#detalhe_cidade').html(resp.data.detalhe) : ''
            $('#btn-editar-detalhe').html(resp.data.btn_edit_detalhe_cidade)
         })
})

//Formulário de cadastro dos detalhes da cidade
$('#form-cad-detalhe-cidade').submit(function(e){
    e.preventDefault()

    Swal.fire({
        title: 'Aguarde!!!',
        showConfirmButton: false,
        html: `<div class="loading"></div>`
      });

    const form = new FormData(this)
          form.append('form-cad-detalhe-cidade',1)

    axios.post(url,form)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            message('success','Cadastrado com sucesso!')
            $(this)[0].reset()
            $('#cadastrarDetalheCidadeModal').modal('hide')
            lista()
         })
})

//Escolhendo outros na descrição do ZPH abrindo o INPUT para descrever o local
$('input[name="zph"]').on('change',function(){
    let valor = $(this).val()
    
    valor == 'outros' ? $('.zph_descricao_outros').removeClass('d-none') : $('.zph_descricao_outros').addClass('d-none')
})

//Abrindo o modal para adquirir as coordenadas geograficas no map
$('input[name="coordenadas"]').focusin(function(){
    //selects()
    //$('#mapCadDetalheCidadeModal').modal('show')
    navigator.geolocation.getCurrentPosition(function (position) {
        let latitude = position.coords.latitude
        let longitude = position.coords.longitude
        $('input[name="coordenadas"]').val(latitude+','+longitude)
    })
})

//Editar os dados dos detalhes da cidade 
$('body').on('click','.btn-edit-detalhe-cidade',function(){
    let id_cidade = $(this).data('id')
    $('#cadastrarVisualCidadeModal').modal('hide')

    axios.get(url+`?edit-detalhe-cidade&id=${id_cidade}`)
         .then(resp =>{//console.log(resp.data)
            $('#cadastrarVisualCidadeModal').on('hidden.bs.modal', function (e) {
                $('body').addClass('modal-open');
              })
            $('#editarDetalheCidadeModal').modal('show')
            $('#id_cidade_edit_detalhe').val(id_cidade)
            $('#id_detalhe_cidade').val(resp.data.id)
            
            $('#editHospital').val(resp.data.hospital)
            $('#editDelegacia').val(resp.data.delegacia)
            $('#editHotelGe').val(resp.data.hotel_ge)
            $('#editGeolocalizacaoHospedagemGe').val(resp.data.geolocalizacao_hospedagem_ge)
            $('#editEderecoHospedagemGe').val(resp.data.endereco_hospedagem_ge)
            $('#editHotelEfetivo').val(resp.data.hotel_efetivo)
            $('#editNomePrefeito').val(resp.data.nome_prefeito)
            $('#editResidenciaPrefeito').val(resp.data.residencia_prefeito)
            $('#editPartidoPolitico').val(resp.data.partido_politico)
            $('#editpartidoOposicao').val(resp.data.partido_oposicao)
            if(resp.data.emprego_veiculo == 'SIM'){
                $('#editRadioVeiculoSim').attr('checked','checked')
            }else{
                $('#editRadioVeiculoNao').attr('checked','checked')
            }
            const operadora_telefonica = resp.data.operadora_telefonica.split(',')
                  operadora_telefonica.map(item =>{
                    if(item == 'CLARO'){
                        $('#editRadioOperadoraClaro').attr('checked','checked')
                    }else if(item == 'TIM'){
                        $('#editRadioOperadoraTim').attr('checked','checked')
                    }else if(item == 'VIVO'){
                        $('#editRadioOperadoraVivo').attr('checked','checked')
                    }
                  })
            $('#editRodovia').val(resp.data.rodovia)
            $('#editFaccao').val(resp.data.faccao)
            $('#editObraGe').val(resp.data.obra_ge)
            $('#editCprRegiao').val(resp.data.cpr_regiao)
            $('#editCipeRegiao').val(resp.data.cipe_regiao)
            $('#editBombeiroRegiao').val(resp.data.bombeiro_regiao)
         })
})


$('input[type="file"]').change(function(e){       
    let file_ext = $(this).val().split('.').pop().toLowerCase()
    let allowed_ext = ['mp4','webm','avi','flv']
    let file_size = this.files[0].size
  
    if(allowed_ext.includes(file_ext)){
      if(file_size <= 70000000){
        let url = window.URL.createObjectURL(this.files[0])
        $('.visulizacao-local').html(`<video src="${url}" width="150" height="150" autoplay></video>`)              
      }else{
        message('warning','Video Ultrapassou o tamanho permitido, no máximo 70Mb',3000)
        $('.visulizacao-local').html('')
        $(this).val('')
      }
    }else{
        message('error','Arquivo com extensão incompatível')
        $(this).val('')
    }
  })

$('#form-edit-detalhe-cidade').submit(function(e){
    e.preventDefault()

    Swal.fire({
        title: 'Aguarde!!!',
        showConfirmButton: false,
        html: `<div class="loading"></div>`
      });

    const form = new FormData(this)
          form.append('form-edit-detalhe-cidade',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            message('success','Editado com sucesso!')
            $(this)[0].reset()
            $('#editarDetalheCidadeModal').modal('hide')
            setTimeout(() => {
                window.location.reload()
            }, 1800);
         })
})

//Clicando no input de geolocalização da hospedagem do GE
$('.geolocalizacao_hospedagem_ge').focusin(function(){
    
    $('#mapCadDetalheCidadeModal').modal('show')   
})



