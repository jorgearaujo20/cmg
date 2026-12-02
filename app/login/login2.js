const url = 'app/login/controller.php'

/**
 * Emite feedbacks visuais dinâmicos e elegantes centralizados na tela.
 * @param {string} icon - Tipo do alerta ('success', 'error', 'warning', 'info', 'question')
 * @param {string} title - Texto principal da mensagem
 * @param {number} timer - Tempo de exibição em milissegundos (Padrão: 1800ms)
 */
function message(icon, title, timer = 1800) {
    console.log(`[DEBUG CMG] Notificação Central -> Tipo: [${icon.toUpperCase()}] | Mensagem: "${title}" | Tempo: ${timer}ms`);

    Swal.fire({
        icon: icon,
        title: title,
        position: 'center', //Posiciona exatamente no centro da tela
        showConfirmButton: false,
        timer: timer,
        timerProgressBar: true, // Barra de progresso visual correndo no rodapé do alerta
        allowOutsideClick: true,
        customClass: {
            popup: 'premium-swal-center'
        },
        didOpen: (popup) => {
            // Customização de estilos internos para manter a identidade visual do Sistema CMG
            $(popup).css({
                'background': '#ffffff',
                'border-radius': '18px',
                'box-shadow': '0 25px 50px -12px rgba(15, 23, 42, 0.15)',
                'border': '1px solid #e2e8f0',
                'padding': '24px 16px'
            });

            // Ajusta a tipografia e espaçamento do título principal
            $(popup).find('.swal2-title').css({
                'font-size': '15px',
                'font-weight': '800',
                'color': '#0f172a',
                'margin-top': '16px',
                'line-height': '1.4',
                'font-family': 'system-ui, -apple-system, sans-serif'
            });
        }
    });
}

/**
 * MÓDULO AUTENTICAÇÃO - SISTEMA CMG
 * Evento: Verificação de Código de Usuário com Diagnóstico Avançado de Erros
 */
$('#code').focusout(function() {

    let code = $('input[name="code"]').val();

    if (code != '') {
        console.log("%c[DEBUG JS 1] Iniciando checagem do código:", "background: #0284c7; color: #fff; padding: 2px;", code);

        axios.get(url + `?confirma-code&code=${code}`)
             .then(resp => {
                console.log("%c[DEBUG JS 2] Resposta de confirma-code recebida:", "background: #22c55e; color: #fff; padding: 2px;", resp.data);
                
                if (resp.data.id) {
                    console.log(`-> Usuário ID: ${resp.data.id} encontrado. Verificando nível de acesso: ${resp.data.acesso}`);
                    
                    if (resp.data.acesso == 0) {
                        message('warning', 'Precisa configurar uma senha para acessar o sistema');
                        
                        setTimeout(async () => {
                            const { value: password } = await Swal.fire({
                                title: 'Digite uma SENHA',
                                text: 'Escolha uma senha forte para o seu acesso (caracteres especiais e tamanhos grandes são permitidos).',
                                input: 'password',
                                inputPlaceholder: 'Crie sua nova senha aqui...',
                                confirmButtonColor: '#2641dc',
                                confirmButtonText: 'Confirmar Senha',
                                allowOutsideClick: false,
                                inputAttributes: {
                                    autocapitalize: 'off',
                                    autocorrect: 'off'
                                }
                            });

                            if (password) {
                                // Objeto DTO que vai no corpo (body) do POST
                                const dadosSenhaNova = {
                                    'senha-nova': 1,
                                    'id': resp.data.id,
                                    'senha': password
                                };

                                console.log("%c[DEBUG JS 3] Pacote montado para envio via POST (dadosSenhaNova):", "background: #f59e0b; color: #000; padding: 2px;", dadosSenhaNova);

                                // Enviamos via POST e adicionamos o parâmetro na URL também como garantia para o gatilho IF do PHP
                                axios.post(url + '?senha-nova=1', dadosSenhaNova)
                                     .then(respFinal => {
                                         // LOG DE DEBUG 4: Resposta crua devolvida pelo servidor PHP
                                         console.log("%c[DEBUG JS 4] Resposta de salvamento do PHP:", "background: #10b981; color: #fff; padding: 2px;", respFinal.data);
                                         
                                         if (respFinal.data && respFinal.data.sucesso === true) {
                                             message('success', 'Senha Alterada com sucesso!');
                                             $('input[name="senha"]').focus();
                                         } else {
                                             console.warn("[DEBUG JS AVISO] O PHP processou a requisição, mas retornou sucesso falso:", respFinal.data);
                                             message('error', respFinal.data.erro || 'O servidor recusou a gravação da nova senha.');
                                         }
                                     })
                                     .catch(err => {
                                         console.error("%c[DEBUG JS ERRO CRÍTICO AXIOS POST]:", "background: #ef4444; color: #fff; padding: 2px;", err);
                                         
                                         // Se o servidor retornar algum HTML de erro amigável, imprime aqui
                                         if (err.response) {
                                             console.error("Dados de resposta do erro do servidor:", err.response.data);
                                             console.error("Status do erro HTTP:", err.response.status);
                                         }
                                         message('error', 'Ocorreu um erro crítico de rede ao salvar sua senha no servidor.');
                                     });
                            } else {
                                console.log("[DEBUG JS] Nenhuma senha foi digitada no SweetAlert.");
                            }
                        }, 1700);
                    }
                    
                } else {
                    console.log("[DEBUG JS] Código verificado, mas não consta na tabela de efetivos.");
                    message('warning', 'Usuário não cadastrado, procure o chefe de operações para cadastrar seu acesso.',6000);                    
                }
             })
             .catch(err => {
                 console.error("%c[DEBUG JS ERRO CRÍTICO AXIOS GET confirma-code]:", "background: #ef4444; color: #fff; padding: 2px;", err);
             });
    }     
});


function acessoTelaSistema(){

      axios.get(url+`?acesso-tela-sistema`)
           .then(async resp =>{//console.log(resp.data)
            if(resp.data.super == 1){
                  const { value: tela } = await Swal.fire({
                              title: '<div style="font-size: 18px; font-weight: 800; color: #0f172a;"><i class="fas fa-user-shield text-primary" style="margin-right: 8px;"></i> Opção de Acesso</div>',
                              html: '<p style="font-size: 13px; font-weight: 600; color: #64748b; margin: 0 0 10px 0; text-align: center;">Selecione o perfil operacional para inicializar a sessão:</p>',
                              input: "select",
                              inputOptions: { 
                                    2: "DIRTRANS",
                                    3: "CHEFE OPERAÇÕES",
                                    4: "OFICINA",
                                    5: "CARGA VEÍCULO",
                                    6: "VISTORIADOR"
                              },
                              inputPlaceholder: "SELECIONE SEU PERFIL",
                              showCancelButton: true,
                              confirmButtonColor: "#4f46e5", // Cor padrão do ecossistema CMG
                              cancelButtonColor: "#64748b",  // Cinza discreto para recusa
                              confirmButtonText: '<i class="fas fa-check-circle mr-1"></i> CONFIRMAR',
                              cancelButtonText: '<i class="fas fa-times mr-1"></i> VOLTAR',
                              reverseButtons: true, // Mantém ação afirmativa à direita, seguindo guias de UX
                              allowOutsideClick: false,
                              customClass: {
                                    popup: 'rounded-4 shadow-lg p-3',
                                    input: 'form-control premium-swal-select', // Casa com a folha de estilos geral
                                    confirmButton: 'font-weight-bold px-4 mx-1',
                                    cancelButton: 'font-weight-bold px-4 mx-1'
                              },
                              didOpen: () => {
                                    // Estilização fina do combo-box dinâmico injetado
                                    $('.premium-swal-select').css({
                                          'height': '44px',
                                          'border-radius': '10px',
                                          'font-size': '13.5px',
                                          'font-weight': '700',
                                          'color': '#0f172a',
                                          'background-color': '#f8fafc',
                                          'border': '1px solid #cbd5e1',
                                          'box-shadow': 'none',
                                          'margin': '12px auto 6px auto',
                                          'width': '100%',
                                          'max-width': '90%',
                                          'cursor': 'pointer'
                                    });
                                    
                                    console.log("[DEBUG CMG] Assistente de múltiplos perfis renderizado com sucesso.");
                              }
                              });

                      if (tela) {
                        message('success','Seja Bem-vindo ao Sistema!')
                        setTimeout(() => {
                              window.location = telaAcessoSistema(resp.data.pg,tela)
                        }, 1800);  
                      }

            }else if(resp.data.posto > 2){

                  if(resp.data.acesso == 3){
                        message('success','Seja Bem-vindo ao Sistema!')
                        setTimeout(() => {
                              window.location = resp.data.pg+'/carga_veiculo.php'
                        }, 1800);
                  }else if(resp.data.acesso == 5){
                        message('success','Seja Bem-vindo ao Sistema!')
                        setTimeout(() => {
                               window.location = resp.data.pg+'/lavagem.php'
                        }, 1800);
                  }else{

                        const { value: tela } = await Swal.fire({
                                    title: '<div style="font-size: 18px; font-weight: 800; color: #0f172a;"><i class="fas fa-layer-group text-primary" style="margin-right: 8px;"></i> Opção de Acesso</div>',
                                    html: '<p style="font-size: 13px; font-weight: 600; color: #64748b; margin: 0 0 10px 0; text-align: center;">Escolha o módulo operacional que deseja inicializar:</p>',
                                    input: "select",
                                    inputOptions: {  
                                          1: "SERVIÇO ADMINISTRATIVO",
                                          2: "CARGA VEÍCULO"
                                    },
                                    inputPlaceholder: "SELECIONE O MÓDULO",
                                    showCancelButton: true,
                                    confirmButtonColor: "#4f46e5", // Cor primária CMG
                                    cancelButtonColor: "#64748b",  // Cinza sóbrio para cancelamento
                                    confirmButtonText: '<i class="fas fa-sign-in-alt mr-1"></i> ENTRAR',
                                    cancelButtonText: '<i class="fas fa-times mr-1"></i> VOLTAR',
                                    reverseButtons: true, // Mantém ação primária à direita (UX Padrão)
                                    allowOutsideClick: false,
                                    customClass: {
                                          popup: 'rounded-4 shadow-lg p-3',
                                          input: 'form-control premium-swal-select', // Aplica a mesma altura e borda dos seus formulários
                                          confirmButton: 'font-weight-bold px-4 mx-1',
                                          cancelButton: 'font-weight-bold px-4 mx-1'
                                    },
                                    didOpen: () => {
                                          // Injeta uma pequena lapidação estética no select nativo do SweetAlert de forma limpa
                                          $('.premium-swal-select').css({
                                                'height': '44px',
                                                'border-radius': '10px',
                                                'font-size': '13.5px',
                                                'font-weight': '700',
                                                'color': '#0f172a',
                                                'background-color': '#f8fafc',
                                                'border': '1px solid #cbd5e1',
                                                'box-shadow': 'none',
                                                'margin': '10px auto 5px auto',
                                                'width': '100%',
                                                'max-width': '90%'
                                          });
                                          
                                          console.log("[DEBUG CMG] Assistente de duplo acesso renderizado na tela.");
                                    }
                                    });

                            if (tela) {

                              if(tela == '1'){
                                    message('success','Seja Bem-vindo ao Sistema!')
                                    setTimeout(() => {//console.log(telaAcessoSistema(resp.data.pg,resp.data.tela))
                                          window.location = telaAcessoSistema(resp.data.pg,resp.data.tela)
                                    }, 1800);
                              }else{
                                    message('success','Seja Bem-vindo ao Sistema!')
                                    setTimeout(() => {
                                          window.location = resp.data.pg+'/carga_veiculo.php'
                                    }, 1800);   
                              }

                            } 
                  }
            }else{

                  message('success','Seja Bem-vindo ao Sistema!')
                  $tela = resp.data.tela == 1 ? 'dirseg.php' : 'dirtrans.php'
                  setTimeout(() => {
                        window.location = resp.data.pg+'/'+$tela
                  }, 1800);
            }
       })
}

function telaAcessoSistema(pg,tela){

      switch (tela) {
            case '1':
                  return pg+'/dirseg.php'
                  break;    

            case '2':
                  return pg+'/dirtrans.php'
                  break;

            case '3':
                  return pg+'/despachante.php'
                  break;

            case '4':
                  return pg+'/oficina.php'
                  break;

            case '5':
                  return pg+'/carga_veiculo.php'
                  break;

            case '6':
                  return pg+'/vistoriador.php'
                  break;
      }
}



$('#form-login').submit(function(e){
    e.preventDefault();

    const form = new FormData(this);
    form.append('form-login', 1);

    axios.post(url, form)
         .then(resp => {
            if (resp.data.existe) {
                  acessoTelaSistema(); // Chamada limpa, sem passar parâmetro exposto
            } else if (resp.data.bloqueado) {
                  message('warning', 'Muitas tentativas falhas! Aguarde 2 minutos para tentar novamente.', 4000);
            } else {
                  message('error', 'MATRÍCULA OU SENHA INCORRETA! Entre em contato com o chefe de operações.');
                  $('input[name="senha"]').val('').focus();
            }
         });
});

//função preeenchimento do select 
function showSelectOptions(){

      axios.get(url+`?select_options`)
           .then(resp =>{//console.log(resp.data)
              $('select[name="situacao"]').html(resp.data.situacao)
              $('select[name="instituicao"]').html(resp.data.instituicao)
              $('select[name="posto_grad"]').html(resp.data.posto_grad)
              $('select[name="diretoria"]').html(resp.data.diretoria)
           })

}

//Formulário de Cadastramento do usuário do sistema
$('#form-cad-usuario').submit(function(e){
   e.preventDefault()

   const form = new FormData(this)
         form.append('form-cad-usuario',1)

   axios.post(url,form)
      .then(resp =>{//console.log(resp.data)
            if(resp.data == 'existe'){//Já existe essa matricula no sistema
                  message('error','Matrícula já existe')
            }else if(resp.data == 'qtn'){//quantidade de digitos menor que o padrão
                  message('error','Número de digitos INCORRETOS, digite os 8 números da sua matrícula')
            }else{
                  message('success','Cadastro com sucesso')
                  setTimeout(() => {
                     window.location.reload()
                  }, 1700);
            }
      })
})