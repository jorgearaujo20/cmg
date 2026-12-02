const url = 'app/usuario/controller.php'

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
$('body').on('click', '.btn-situacao', function () {
    let id_efetivo = $(this).data('id');
    let situacaoAtual = $(this).data('situacao');

    // Mapeia o rótulo da situação atual para exibir no select
    const situacoes = {
        'ATIVO':    { valor: 1, rotulo: '✅ ATIVAR (Ativo)',           cor: 'success' },
        'INATIVO':  { valor: 2, rotulo: '🔒 INATIVAR (Sem acesso)',    cor: 'danger'  },
        'IMPEDIDO': { valor: 3, rotulo: '🚫 IMPEDIR CARGA (Bloqueado)', cor: 'warning' }
    };

    Swal.fire({
        title: 'Alterar situação do usuário',
        html: `
            <p style="margin-bottom: 10px; font-size: 13px; color: #666;">
                Situação atual: <strong>${situacaoAtual}</strong>
            </p>
            <select id="swal-situacao" class="swal2-select" style="width: 100%; padding: 8px; font-size: 14px;">
                ${Object.entries(situacoes).map(([key, s]) =>
                    `<option value="${key}" ${key === situacaoAtual ? 'selected' : ''}>
                        ${s.rotulo}
                    </option>`
                ).join('')}
            </select>
        `,
        showCancelButton: true,
        confirmButtonText: 'Confirmar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d',
        focusConfirm: false,
        preConfirm: () => {
            const novaSituacao = document.getElementById('swal-situacao').value;

            if (novaSituacao === situacaoAtual) {
                Swal.showValidationMessage('Selecione uma situação diferente da atual.');
                return false;
            }
            return novaSituacao;
        }
    }).then((result) => {
        if (!result.isConfirmed) return;

        const novaSituacao = result.value;
        loading();

        // Mensagem de feedback
        const mensagens = {
            'ATIVO':    'Usuário ATIVADO com sucesso.',
            'INATIVO':  'Usuário INATIVADO com sucesso.',
            'IMPEDIDO': 'Usuário IMPEDIDO de efetuar carga com sucesso.'
        };

        axios.get(url + `?mudando-situacao-usuario&id=${id_efetivo}&situacao=${novaSituacao}`)
            .then(resp => {console.log(resp.data);
                Swal.close();
                message('success', mensagens[novaSituacao] || 'Situação alterada.');
                $('#visualizarUsuarioModal').modal('hide')
                lista();
            })
            .catch(err => {
                Swal.close();
                message('error', 'Erro ao alterar situação do usuário.');
                console.error(err);
            });
    });
});

//Inserção de Novo usuario para mmanipulação do sistema em DIRTRANS
$('#cadastro-usuario').click(function(){
    $('#cadastrarUsuarioModal').modal('show')
    select()
})

//###################################################################
$('#cadMatriculaUsuario').on('focusout',function(){
   let code = $(this).val()
   loading()
   axios.get(url+`?verificar-code-existente&code=${code}`)
        .then(resp =>{console.log(resp.data)
          Swal.close()
          if(resp.data){
            message('warning','Matrícula já existe!',2000)
            $(this).val('').focus()
          }
        })
})

//Preenchimento do select
function select(){
    axios.get(url+`?select`)
         .then(resp =>{console.log(resp.data)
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
         .then(resp =>{console.log(resp.data)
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
         .then(resp =>{console.log(resp.data)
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
                 .then(resp =>{console.log(resp.data)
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
         .then(resp =>{console.log(resp.data)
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
         .then(resp =>{console.log(resp.data)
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
                 .then(resp =>{console.log(resp.data)
                  Swal.close()
                    message('success','Usuário excluido com sucesso')
                    $('#visualizarUsuarioModal').modal('hide')
                    lista()
                  })
        }
      });    
})
