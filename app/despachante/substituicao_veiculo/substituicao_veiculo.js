const url = 'app/despachante/substituicao_veiculo/controller.php'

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

//input de pesquisar as missões
$('#pesquisa-veiculo').keyup(function(){
    configurarPesquisa('#pesquisa-veiculo', lista); 
})

//###########################################################
function configurarPesquisa(seletor, funcaoCallback) {
    let time;
    const elemento = document.querySelector(seletor);
    
    elemento.addEventListener('input', function() {
        let nome = this.value;
        
        clearTimeout(time);
        
        if (nome !== '') {
            time = setTimeout(() => {
                funcaoCallback(nome);
            }, 1000);
        } else {
            funcaoCallback();
        }
    });
}

// Uso:
//configurarPesquisa('#pesquisa-veiculo', lista);

//###################################################################
$('#cad-veiculo').on('click',function(){
    $('#cadastrarVeiculoModal').modal('show')
     $('#lista-veiculo-substituido').html('')
     $('#veiculo-substituido').val('')

     $('#lista-veiculo-substituto').html('')
     $('#veiculo-substituto').val('')
     $('#form-cad-veiculos')[0].reset()

})

//###################################################################
$('#veiculo-substituido').on('keyup',function(){
    configurarPesquisa('#veiculo-substituido', listaVeiculosSubstituido);
})

//#################################################################
function listaVeiculosSubstituido(pesquisa){
    loading()  

    axios.get(url+`?lista-veiculos&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#lista-veiculo-substituido').html(resp.data)
            $('.link-inserir-veiculo').on('click',function(){
                const id_veiculo = $(this).data('id')
                $('#id_veiculo_substituido').val(id_veiculo)
                $('#veiculo-substituido').val($(this).parent().text())
                $('#lista-veiculo-substituido').html('')
            })
         })
}

//###################################################################
$('#veiculo-substituto').on('keyup',function(){
    configurarPesquisa('#veiculo-substituto', listaVeiculosSubstituto);
})

//#################################################################
function listaVeiculosSubstituto(pesquisa){
    loading()

    axios.get(url+`?lista-veiculos&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#lista-veiculo-substituto').html(resp.data)
            $('.link-inserir-veiculo').on('click',function(){
                const id_veiculo = $(this).data('id')
                $('#id_veiculo_substituto').val(id_veiculo)
                $('#veiculo-substituto').val($(this).parent().text())
                $('#lista-veiculo-substituto').html('')
            })
         })
}

//#####################################################################
$('#form-cad-veiculos').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-cad-veiculos',1)

    axios.post(url,form)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            message('success','Veículos Inseridos!')
            $(this)[0].reset()
            $('#cadastrarVeiculoModal').modal('hide')
            lista()
         })
})

//################################################
$('body').on('click','.btn-pendencia',function(){
    const id_veiculo_substituido = $(this).data('id')

    Swal.fire({
        title: "Situação do veículo RESOLVIDO?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM!"
        }).then((result) => {
        if (result.isConfirmed) {
            loading()
            axios.get(url+`?situacao-resolvida-veiculo-substituido&id=${id_veiculo_substituido}`)
                 .then(resp =>{
                    Swal.close()
                    message('success','Pendência RESOLVIDA!')
                    lista()
                 })
        }
    });
})

//######################################################
$('body').on('click','.btn-editar',function(){
    const id_veiculo_substituido = $(this).data('id')

    
})

//###############################################
$('body').on('click','.btn-delete',function(){
    const id_veiculo_substituido = $(this).data('id')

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
            axios.get(url+`?delete-veiculo-substituido&id=${id_veiculo_substituido}`)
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