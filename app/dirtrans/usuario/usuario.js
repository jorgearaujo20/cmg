const url = 'app/dirtrans/usuario/controller.php'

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
            $('#lista-usuario').html(resp.data.lista)
         })
}

lista()

let time = null
//input de pesquisar as missões
$('#pesquisa-usuario').keyup(function(){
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

//Botão de ativar e inativar o usuário
$('body').on('click','.btn-situacao',function(){
    let id_efetivo = $(this).data('id')
    let situacao = $(this).data('situacao')
    loading()

    let estadoUsuario = situacao == 'ATIVO' ? 'Usuário INATIVADO' : 'Usuário ATIVADO'

    axios.get(url+`?mudando-situacao-usuario&id=${id_efetivo}&situacao=${situacao}`)
         .then(resp =>{//console.log(resp.data)
          Swal.close()
            message('success',`${estadoUsuario}`)
            lista()
         })
})

//Inserção de Novo usuario para mmanipulação do sistema em DIRTRANS
$('#cadastro-usuario').click(function(){
    $('#cadastrarUsuarioModal').modal('show')
    select()
})

//Preenchimento do select
function select(){
    axios.get(url+`?select`)
         .then(resp =>{//console.log(resp.data)
            $('select[name="instituicao"]').html(resp.data.instituicao)
            $('select[name="posto_grad"]').html(resp.data.posto_grad)
            $('select[name="tela"]').html(resp.data.tela)
            $('select[name="tipo_acesso"]').html(resp.data.tipo_acesso)
            $('select[name="nivel_acesso"]').html(resp.data.nivel_acesso)
            $('select[name="diretoria"]').html(resp.data.diretoria)
         })
}

//Formulário de cadastramento do usuário no sistema
$('#form-cadastro-usuario').submit(function(e){
    e.preventDefault()  
    loading()  

    const form = new FormData(this)
          form.append('form-cadastro-usuario',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
          Swal.close()
            $('#cadastrarUsuarioModal').modal('hide')
            $(this)[0].reset()
            message('success','Usuário Cadastrado com sucesso')
            lista()
         })
})

//Botão de visualizar dados do Usuário
$('body').on('click','.btn-infor',function(){
    let id_efetivo = $(this).data('id')
    loading()
    select()
    axios.get(url+`?visualizar-dados-usuario&id=${id_efetivo}`)
         .then(resp =>{//console.log(resp.data)
          Swal.close()
            $('#visualizarUsuarioModal').modal('show')
            $('#lista-dados-usuario').html(resp.data)
         })
})

//Botão resetar senha do usuario
$('body').on('click','.btn-reset-senha',function(){
    let id_efetivo = $(this).data('id')
    loading()

    Swal.fire({
        title: "Tem certeza que deseja RESETAR A SENHA?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, convicto!"
      }).then((result) => {
        if (result.isConfirmed) {
            axios.get(url+`?resetar-senha-usuario&id=${id_efetivo}`)
                 .then(resp =>{//console.log(resp.data)
                  Swal.close()
                    message('success','Senha resetada')
                    $('#visualizarUsuarioModal').modal('hide')
                  })
        }
      });    
})

//Botão Editar dados usuario
$('body').on('click','.btn-editar-usuario',function(){
    let id_efetivo = $(this).data('id')
    loading()

    axios.get(url+`?editar-dados-usuario&id=${id_efetivo}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#visualizarUsuarioModal').modal('hide')
            $('#editarUsuarioModal').modal('show')
            $('#editIdUsuario').val(resp.data.efetivo_id)
            $('#editMatriculaUsuario').val(resp.data.code)
            $('#editNomeUsuario').val(resp.data.nome)
            $('#editIntituicaoUsuario').val(resp.data.id_instituicao)
            $('#editPostoGradUsuario').val(resp.data.id_posto_grad)
            $('#editDiretoriaUsuario').val(resp.data.id_diretoria)
            $('#editTelaUsuario').val(resp.data.id_tela)
            $('#editTipoAcessoUsuario').val(resp.data.id_tipo_acesso)
            $('#editNivelAcessoUsuario').val(resp.data.id_nivel_acesso)
            $('#editCpfUsuario').val(resp.data.cpf)
            $('#editCnhUsuario').val(resp.data.cnh)
            $('#editCategoriaUsuario').val(resp.data.categoria)
            $('#editValidadeUsuario').val(resp.data.vencimento_cnh)
            $('#editTelefoneUsuario').val(resp.data.telefone)
         })
})

//Formulário de Alteração do usuário no sistema
$('#form-editar-usuario').submit(function(e){
    e.preventDefault()
    loading()    

    const form = new FormData(this)
          form.append('form-editar-usuario',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
          Swal.close()
            $('#editarUsuarioModal').modal('hide')
            message('success','Usuário Editado com sucesso')
            lista()
         })
})

//Botão excluir dados do usuario
$('body').on('click','.btn-deletar-usuario',function(){
    let id_efetivo = $(this).data('id')
    loading()

    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, convicto!"
      }).then((result) => {
        if (result.isConfirmed) {
            axios.get(url+`?excluir-dados-usuario&id=${id_efetivo}`)
                 .then(resp =>{//console.log(resp.data)
                  Swal.close()
                    message('success','Usuário excluido com sucesso')
                    $('#visualizarUsuarioModal').modal('hide')
                    lista()
                  })
        }
      });    
})
