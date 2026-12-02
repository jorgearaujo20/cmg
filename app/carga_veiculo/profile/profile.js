const url = 'app/carga_veiculo/profile/controller.php'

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
function dataProfile(){
    loading()
    axios.get(url+`?data-profile`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
                $('#matricula').text(resp.data.data.code).prop('disabled',true) 
                $('#nome').text(resp.data.data.nome)
                $('#graduacao').text(resp.data.data.pg)
                $('#instituicao').text(resp.data.data.instituicao)
                $('#cpf').text(resp.data.details.cpf)
                $('#cnh').text(resp.data.details.cnh)
                $('#categoria').text(resp.data.details.categoria)
                $('#validade').text(resp.data.details.vencimento_cnh)
                $('#telefone').text(resp.data.details.telefone)
         })
}

//########################################################################
function select(){
    axios.get(url+`?select`)
         .then(resp =>{//console.log(resp.data)
            $('#inputInstituicao').html(resp.data.instituicao)
            $('#inputGraduacao').html(resp.data.posto)
         })
}

select()
dataProfile()

//###################################################################################################
/**
 * MÓDULO PERFIL — SISTEMA CMG
 * Ação: Busca e preenchimento dos dados no modal de edição
 */
function listaDataProfile() {
    console.group("[DEBUG CMG] Executando: listaDataProfile()");
    console.log("-> Solicitando metadados do perfil para o modal...");

    axios.get(url + `?dados-profile-modal`)
         .then(resp => {
            console.log("-> Resposta DTO recebida do Back-end:", resp.data);
            
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            // Exibe o modal na tela
            $('#editProfileModal').modal('show');

            // 1. Alimenta os dados da tabela pai (efetivos)
            $('.id_efetivo').val(resp.data.data.id);
            $('#inputMatricula').val(resp.data.data.code).prop('disabled', true); 
            $('#inputGraduacao').val(resp.data.data.pg);
            $('#inputNome').val(resp.data.data.nome);
            $('#inputInstituicao').val(resp.data.data.instituicao);

            // 2. Verifica se o militar já possui histórico de CNH preenchido
            if (resp.data.details) {
                console.log("-> Registro estendido localizado. Preenchendo inputs e aplicando travas de segurança.");
                
                $('#inputCpf').val(resp.data.details.cpf);
                $('#inputTelefone').val(resp.data.details.telefone);
                $('#inputCnh').val(resp.data.details.cnh);
                $('#inputCategoria').val(resp.data.details.categoria);
                
                // Grava a data e desativa o input para usuários comuns (regra de negócio estabelecida)
                $('#inputValidade').val(resp.data.details.vencimento_cnh).prop('disabled', true);
                $('#inputValidadeHidden').val(resp.data.details.data_cnh);
            } else {
                console.warn("-> Atenção: Este militar ainda não possui dados de CNH. Inputs liberados para o primeiro cadastro.");
                
                // Reseta os campos para o primeiro preenchimento limpo
                $('#inputCpf').val('');
                $('#inputTelefone').val('');
                $('#inputCnh').val('');
                $('#inputCategoria').val('A'); // Categoria inicial padrão
                $('#inputValidade').val('').prop('disabled', false);
                $('#inputValidadeHidden').val('');
            }

            console.log("[DEBUG CMG] População dos elementos do modal concluída.");
            console.groupEnd();
         })
         .catch(error => {
             if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
             console.error("[DEBUG CMG] Erro crítico ao buscar dados do modal:", error);
             console.groupEnd();
         });
}

//#####################################################################################################
$('.btn-edit-profile').on('click',function(){
    loading()

    listaDataProfile()
})


//######################################################################################################
$('#form-edit-profile-modal').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-edit-profile',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
                if(resp.data){
                    message('success','Dados atualizados!')
                    setTimeout(() => {
                        window.location.reload()                   
                    }, 1700);
                }else{
                    Swal.fire('ATENÇÃO','O CPF E CNH são 11 digitos')
                }                  
         })
})