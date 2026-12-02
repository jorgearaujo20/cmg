const url = 'app/dirtrans/home/controller.php';

// #################################################
// Configuração global de usabilidade para campos de texto
$('textarea').css('min-height', '150px');

/**
 * 🎯 NOTIFICAÇÃO CENTRAL CMG
 * Emite feedbacks visuais dinâmicos elegantes e centralizados.
 */
function message(icon, title, time = 1500) {    
    Swal.fire({
        icon: icon,
        title: title,
        position: 'center',
        showConfirmButton: false,
        timerProgressBar: true,
        timer: time,
        allowOutsideClick: true,
        didOpen: (popup) => {
            $(popup).css({
                'background': '#ffffff',
                'border-radius': '18px',
                'box-shadow': '0 25px 50px -12px rgba(15, 23, 42, 0.15)',
                'border': '1px solid #e2e8f0',
                'padding': '24px 16px'
            });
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
 * ⏳ INDICADOR DE CARREGAMENTO (LOADING) PREMIUM
 * Bloqueia a tela de forma elegante enquanto requisições assíncronas são processadas.
 */
function loading() {
    Swal.fire({
        title: '<div style="font-size: 16px; font-weight: 800; color: #0f172a;">Processando Requisição</div>',
        html: `
            <div style="display: flex; flex-direction: column; align-items: center; gap: 16px; padding: 10px 0;">
                <div class="spinner-premium-cmg"></div>
                <span style="font-size: 13px; font-weight: 600; color: #64748b;">Aguarde a resposta do servidor...</span>
            </div>
        `,
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: (popup) => {
            $(popup).css({
                'background': '#ffffff',
                'border-radius': '16px',
                'box-shadow': '0 25px 50px -12px rgba(15, 23, 42, 0.2)',
                'padding': '24px'
            });
            // Injeta a animação CSS do Spinner diretamente no escopo se não houver no arquivo principal
            if (!$('#spinner-style-cmg').length) {
                $('head').append(`
                    <style id="spinner-style-cmg">
                        .spinner-premium-cmg {
                            width: 40px;
                            height: 40px;
                            border: 4px solid rgba(79, 70, 229, 0.15);
                            border-left-color: #4f46e5;
                            border-radius: 50%;
                            animation: spinCmg 0.8s linear infinite;
                        }
                        @keyframes spinCmg { to { transform: rotate(360deg); } }
                    </style>
                `);
            }
        }
    });
}

/**
 * 📊 RENDERIZAÇÃO DA LISTA DA TELA PRINCIPAL
 * Consome o endpoint via Axios e injeta o HTML retornado na Grid Operacional.
 */
function lista(pesquisa = '') {
    loading();
    
    axios.get(`${url}?lista&pesquisa=${encodeURIComponent(pesquisa)}`)
        .then(resp => {
            console.log("[DEBUG CMG] Dados da lista recebidos com sucesso.");
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            // Injeta as linhas tratadas diretamente no container alvo
            $('#lista-missao-dirseg').html(resp.data.lista);
        })
        .catch(error => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error("[DEBUG CMG] Erro crítico ao carregar dados da lista:", error);
            message('error', 'Não foi possível carregar a listagem de missões.');
        });
}

// Inicialização automática comentada conforme escopo original
// lista();

/**
 * 🔍 INPUT DE PESQUISA INTELIGENTE (DEBOUNCE RESTRITO)
 * Captura a digitação do operador e aguarda a pausa do teclado para evitar sobrecarga no MySQL.
 */
let time = null;

$('#pesquisa-dirseg').on('keyup', function() {
    let nome = $(this).val().trim();
    clearTimeout(time);
    
    if (nome != '') {
        time = setTimeout(() => {
            console.log(`[DEBUG CMG] Executando busca filtrada por: "${nome}"`);
            lista(nome);
        }, 600); // Reduzido para 600ms para tornar a resposta de busca mais ágil (UX fluida)
    } else {
        lista();
    } 
});

$('#status-veiculo').on('click',function(){
  listaSituacaoVeiculo()
})

/**
 * 📊 CARREGA OS CARDS DE SITUAÇÃO OPERACIONAL DA FROTA
 * Consome o microsserviço unificado injetando o HTML tratado no Grid Accordion.
 */
function listaSituacaoVeiculo(pesquisa = '', cidade = '', data = '') {
    loading();

    // Montagem dinâmica dos parâmetros de rota via URL
    const queryParams = [
        `lista-situacao-veiculo`,
        `pesquisa=${encodeURIComponent(pesquisa)}`,
        `cidade=${encodeURIComponent(cidade)}`,
        `data=${encodeURIComponent(data)}`
    ].join('&');

    axios.get(`${url}?${queryParams}`)
        .then(resp => {
            console.log("[DEBUG CMG] Situação da frota carregada com sucesso.");
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            // Atualiza a listagem de blocos expansivos e o seletor correspondente
            $('#accordion').html(resp.data.lista);
            
            // Popula o combo apenas se houver árvore válida para preservar o foco
            if(resp.data.select) {
                $('#select-cidade').html(resp.data.select);
            }
        })
        .catch(error => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error("[DEBUG CMG] Erro ao buscar situação operacional:", error);
        });
}

/**
 * 🔍 INPUT TEXTUAL: BUSCA EM TEMPO REAL DE VIATURAS INDISPONÍVEIS
 */
let vtrTime = null;
$('#search-person-car').on('keyup', function() {
    let veiculo = $(this).val().trim();
    clearTimeout(vtrTime);
    
    if (veiculo !== '') {
        vtrTime = setTimeout(() => {
            console.log(`[DEBUG CMG] Filtrando frota indisponível por termo: "${veiculo}"`);
            listaSituacaoVeiculo(veiculo, '', '');
        }, 500); // Reduzido para 500ms ( UX ágil )
    } else {
        listaSituacaoVeiculo();
    } 
});

/**
 * 📅 BOTÃO: FILTRO POR INTERVALO DE DATAS OPERACIONAIS
 */
$('#btn-pesquisa-data').on('click', function(e) {
    e.preventDefault();
    
    let data1 = $('#date1').val();
    let data2 = $('#date2').val();

    if(data1 && data2) {
        // Envia as datas separadas por vírgula em string limpa estruturada
        const rangeDatas = `${data1},${data2}`;
        console.log(`[DEBUG CMG] Filtrando frota por período cronológico: ${rangeDatas}`);
        listaSituacaoVeiculo('', '', rangeDatas);
    } else {
        if (typeof message === 'function') {
            message('info', 'Por favor, defina os dois campos de data para o filtro.');
        }
    }
});

/**
 * 🏙️ COMBO SELECT: FILTRO GEOGRÁFICO POR CIDADE ALVO
 */
$('#select-cidade').on('change', function() {
    let valorSelect = $(this).val();
    console.log(`[DEBUG CMG] Filtrando frota indisponível na cidade ID: ${valorSelect}`);
    
    if(valorSelect !== '') {
        listaSituacaoVeiculo('', valorSelect, '');
    } else {
        listaSituacaoVeiculo();
    }
});

//Função para buscar dados para atrelar veículo na lista de autorização
function dadosAtrelarListaVeiculo(id_missao){

    loading()

    axios.get(url+`?atrelar-veiculo-missao&id=${id_missao}`)

         .then(resp =>{//console.log(resp.data)

            Swal.close()

            $('#atrelarVeiculoMissaoModal').modal('show')

           //$('#lista-efetivo').html(resp.data.lista)

            $('#cadNomeMissaoSepararVeiculo').val(resp.data.dados)

            $('#atrelarVeiculoMissaoTitle').html('Atrelar o Veículo da Missão '+resp.data.dados)

            $('#cadIdMissaoSepararVeiculo').val(id_missao)

         })

}



//Botão de Atrelar o veículo da missão

$('body').on('click','.btn-atrelar',function(){

    let id_missao = $(this).data('id')

    dadosAtrelarListaVeiculo(id_missao)

})



//Pesquisa de veículo para separação da missão

$('#cadSepararVeiculo').keyup(function(){

    let veiculo = $(this).val()  
    let id_missao = $('#cadIdMissaoSepararVeiculo').val()    

    clearTimeout(time)

    if(veiculo != ''){

        time = setTimeout(() => {

            separarVeiculoMissao(veiculo,id_missao)

      }, 700);      

    }else{

        separarVeiculoMissao()

    } 

})



//função de buscar veículo para ser separado para missão

function separarVeiculoMissao(veiculo,id_missao){

    loading()

    axios.get(url+`?pesquisa-veiculo-missao&veiculo=${veiculo}&id_missao=${id_missao}`)

         .then(resp =>{//console.log(resp.data)

            Swal.close()

            $('#lista-pesquisa-veiculo').html(resp.data.lista)

         })

}



//clicando selecionando o veiculo para separar da missão

$('body').on('click','.btn-selcionar-veiculo-missao',function(){

    let id_veiculo = $(this).data('id')

    let placa = $(this).data('placa')

    let modelo = $(this).data('modelo')    



    $('#lista-veiculo-escolhido').prepend(`<li class="list-group-item">${placa} - ${modelo} <input type="hidden" name="veiculo[]" value="${id_veiculo}"> <a href="#" class="btn-remove-veiculo-lista text-danger"><i class="fas fa-trash"></i></a></li>`)



})



//Remover da lista de veículo separado para missão

$(document).on('click','.btn-remove-veiculo-lista',function(e){

    e.preventDefault()



    let remove_item = $(this).parent()

        remove_item.remove()

})



//Formulário de cadastramento dos veículos escolhidos para separação da missão

$('#form-lista-veiculo-escolhido').submit(function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-lista-veiculo-escolhido',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#separarVeiculoMissaoModal').modal('hide')
            message('success','Cadastrado com sucesso!')
            setTimeout(() => {
                window.location.reload()
            }, 1800);
         })
})



//Formulário de devolução do veículo

$('#form-devolucao-veiculo-missao').submit(function(e){

    e.preventDefault()

    loading()



    const form = new FormData(this)

          form.append('form-devolucao-veiculo-missao',1)



    axios.post(url,form)

         .then(resp =>{//console.log(resp.data)

            Swal.close()

            $('#devolucaoVeiculoMissaoModal').modal('hide')

            message('success','Devolução com sucesso!')

            setTimeout(() => {

                window.location.reload()

            }, 1800);

         })

})



//Ocultando na modal de pagamento veículo 

$('#cadPagamentoDeslocamentoVeiculo').change(function(){

    $(this).val() == 3 ? $('#select-pagamento-motorista').addClass('d-none') : $('#select-pagamento-motorista').removeClass('d-none')

})



//Formulário de pagamento do veículo

$('#form-pagamento-veiculo').submit(function(e){

    e.preventDefault()

    loading()



    const form = new FormData(this)

          form.append('form-pagamento-veiculo',1)



    axios.post(url,form)

         .then(resp =>{//console.log(resp.data) 

            Swal.close()           

            $('#pagamentoVeiculoMissaoModal').modal('hide')

            message('success','Pagamento de veículo efetuado!')

            setTimeout(() => {

                window.location.reload()

            }, 1800);

         })

})



//Botão na tela principal da Home listando os veículos separados para autorização

$('body').on('click','.btn-autorizar',function(){

    let id_missao = $(this).data('id')

    loading()

    buscaDadosVeiculosAutorizacao(id_missao)
})



//formulário para alterar o status da lista do veículo

$('#form-autorizacao-veiculo-escolhido').submit(async function(e){

    e.preventDefault()

    loading()

    $('#autorizacaoVeiculoMissaoModal').modal('hide')

     const form = new FormData(this)
           form.append('form-autorizacao-veiculo-escolhido',1)

           const { value: formValues } = await Swal.fire({
            title: "Login e Senha",
            html: `
              <input id="code" type="text" class="swal2-input" placeholder="matrícula">
              <input id="senha" type="password" class="swal2-input" placeholder="senha">
            `,
            focusConfirm: true,
            preConfirm: () => {
              return [
                document.getElementById("code").value,
                document.getElementById("senha").value
              ];
            }
          });
          if (formValues) {
            axios.get(url+`?confirmacao-login-senha-autorizacao-veiculo&code=${formValues[0]}&senha=${formValues[1]}`)
                 .then(resp =>{//console.log(resp.data)
                    if(resp.data.situacao){
                        Swal.close()
                        form.append('id_usuario',resp.data.id_usuario)
                        Swal.fire({
                            title: "Deseja passar informações ao chefe de operações?",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            cancelButtonText: "SIM, Descreva!",
                            confirmButtonText: "NÃO, Completa!"
                          }).then(async(result) => {
                            if (result.isConfirmed) {
                                axios.post(url,form)
                                     .then(resp =>{//console.log(resp.data)
                                        message('success','Veículos Separados e Encaminhados')
                                        setTimeout(() => {
                                            window.location.reload()
                                        }, 1800);
                                   })
                               }else{
                                    const { value: descricao } = await Swal.fire({
                                        title: "Descreva a Informação",
                                        input: "text"
                                    });

                                    if (descricao) {
                                        form.append('descricao',descricao)
                                        axios.post(url,form)
                                             .then(resp =>{//console.log(resp.data)
                                                message('success','Veículos Separados e Encaminhados')
                                                setTimeout(() => {
                                                    window.location.reload()
                                                }, 1800);
                                          })
                                    }
                               }
                          });   

                    }else{
                        message('error','Login ou Senha INCORRETO!')
                    }
                 })
          }
})



//função para buscar dados para lista de autorização dos veículos e visualização

function buscaDadosVeiculosAutorizacao(id_missao){

    axios.get(url+`?lista-autorizacao-veiculo&id=${id_missao}`)

         .then(resp =>{//console.log(resp.data)

            Swal.close()

            $('#id_missao_os').val(resp.data.id_missao)

            $('#autorizacaoVeiculoMissaoModal').modal('show')

            $('#lista-autorizacao-veiculo').html(resp.data.lista)

            $('.nome-missao').text(resp.data.missao)

            $('#impressao-ordem-servico').html(resp.data.btnImpressao)

            !resp.data.autoriza ? $('#btn-autoriza-veiculo').addClass('d-none') : $('#btn-autoriza-veiculo').removeClass('d-none')            

            if(resp.data.descricao != ''){

                $('#mesagem-chefe-operacao').removeClass('d-none')

                $('#mesagem-descricao').text(resp.data.descricao)

            }else{

                $('#mesagem-chefe-operacao').addClass('d-none')

            }

         })

}

//Formulário de cadastramento da ordem de serviço 
$('#form-ordem-servico').on('submit',function(e){
    e.preventDefault()

    loading()

    const form = new FormData(this)
          form.append('form-ordem-servico',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $(this)[0].reset()
            $('#gerarOrdemServicoMissaoModal').modal('hide')
            buscaDadosVeiculosAutorizacao(resp.data)
         })
})



//Botão de visualização dos veículos encaminhados para o chefe do transporte

$('body').on('click','.btn-visualizar',function(){

    let id_missao = $(this).data('id')
    loading()

    buscaDadosVeiculosAutorizacao(id_missao)

})



//Excluir da lista de autorização o veículo
$('body').on('click','.btn-delete-lista-autorizacao',function(){
    let id_veiculo = $(this).data('id')
    let id_missao = $(this).data('missao')
    loading()

    Swal.fire({
        title: "EXCLUIR veículo da lista?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, pode deletar!"
      }).then((result) => {
        if (result.isConfirmed) {
            axios.get(url+`?delete-veiculo-lista-autorizacao&id=${id_veiculo}`)
                 .then(resp =>{//console.log(resp.data)
                    Swal.close()
                    message('success','Excluído com sucesso')
                    buscaDadosVeiculosAutorizacao(id_missao)
                 })
        }

      });    
})



//Adicionar Veículo na lista de autorização

$('body').on('click','.btn-adicionar-lista-autorizacao',function(){

    let id_missao = $(this).data('missao')

    $('#autorizacaoVeiculoMissaoModal').modal('hide')

    setTimeout(() => {

        $('#autorizacaoVeiculoMissaoModal').on('hidden.bs.modal', function (e) {

            $('body').addClass('modal-open');

          })

          dadosAtrelarListaVeiculo(id_missao)

    }, 500);    

})



//Lista de veículo após autorização com detalhes do veículo

$('body').on('click','.btn-detalhe-lista-veiculo',function(){

    let id_missao = $(this).data('missao')

    loading()

     axios.get(url+`?lista-detalhe-veiculo&id=${id_missao}`)

          .then(resp =>{//console.log(resp.data)

            Swal.close()

            $('#listaDetalheVeiculoMissaoModal').modal('show')

            $('#lista-detalhe-veiculo').html(resp.data.lista)

          })

})

//Abrindo o modal de cadastramento da missão Distrans
$('#cad-missao-distrans').on('click',function(){
    $('#cadMissaoDistransMissaoModal').modal('show') 
    selectPreenchimentoModalCadMissao()       
})

///Função de alimentação dos selects 
function selectPreenchimentoModalCadMissao(){
    loading()

    axios.get(url+`?select-preenchimento-modal-cad-missao`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#cadCidadeMissao').html(resp.data.cidade)
            $('#editCidadeMissao').html(resp.data.cidade)
            $('#cadEfetivoMissao').html(resp.data.efetivo)
         })
}

//Formulário de cadastramento do modal missão distrans
$('#form-cad-missao-distrans').on('submit',function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cad-missao-distrans',1)

    loading()   

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $(this)[0].reset()
            $('#cadMissaoDistransMissaoModal').modal('hide') 
            $('#cadEscolhidoMissao').html('')           
            $('#addEfetvioMissaoModal').modal('show')
            $('#cadIdMissao').val(resp.data)
         })
})

//Clicando no botão de finalizar escolha do efetivo da missão distrans
$('#btn-finalizar-escolha-efetivo').on('click',function(){
    let id_missao = $('#cadIdMissao').val()
    
    listaMissaoDistrans()
    chamadaDetalhesMissaoDistrans(id_missao)
    
})

//Função de chamada das lista dos policiais escolhidos para missão distrans
function listaEscolhidoMissaoDistrans(id_missao){
    loading()
    axios.get(url+`?lista-escolhido-missao-distrans&id=${id_missao}`)
         .then(resp =>{
            Swal.close()
            $('#cadEscolhidoMissao').html(resp.data)
         })
}

//selecionando um policial do efetivo para missão distrans
$('#cadEfetivoMissao').on('change',async function(){
    let id_efetivo = $(this).val()
    let id_missao = $('#cadIdMissao').val()
    
    const { value: tipo } = await Swal.fire({
        title: "Função do Policial na Missão",
        input: "select",
        inputOptions: {          
          1: "SUPERVISOR",
          2: "COORDENADOR",
          3: "AUXILIARES"
        },
        inputPlaceholder: "Selecione a Função",
        showCancelButton: true,
      });
      if (tipo) {
            axios.get(url+`?cad-efetivo-missao-distrans&id=${id_efetivo}&tipo=${tipo}&id_missao=${id_missao}`)
                 .then(resp =>{//console.log(resp.data)
                    listaEscolhidoMissaoDistrans(resp.data)
                 })
      }
  })

  //Botão de exclusão do policial da missão da distrans]
  $('body').on('click','.btn-excluir-efetivo',function(){
    let id_missao_efetivo = $(this).data('id')
    let id_missao = $(this).data('id_missao')
    
    loading()

    axios.get(url+`?exluindo-policial-lista-escolhido&id=${id_missao_efetivo}`)
         .then(resp =>{
            Swal.close()
            listaEscolhidoMissaoDistrans(id_missao)
            message('success','Excluído')
         })
  })

  //Função de chamda das missões da distrans
  function listaMissaoDistrans(pesquisa = ''){
    loading()

    axios.get(url+`?lista-missao-distrans&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#lista-missao-distrans').html(resp.data.lista_distrans)
         })
  }

  //Pesquisa das missões da distrans 
  $('#pesquisa-distrans').keyup(function(){
    let nome = $(this).val()
    clearTimeout(time)
    if(nome != ''){
        time = setTimeout(() => {
            listaMissaoDistrans(nome)
      }, 1000);
    }else{
        listaMissaoDistrans()
    } 
})

  listaMissaoDistrans()

//Botão de visualização dos detalhes da missão
$('body').on('click','.btn-visualizar-missao-distrans',function(){

    let id_missao = $(this).data('id')

    $('#btn-autorizar-missao-distrans').html('')

    $('#visualIdMissao').val(id_missao)

    $('#visualizarDetalhesMissaoModal').modal('show')

    chamadaDetalhesMissaoDistrans(id_missao)

})

//Função de chamada da visualização dos detalhes da missão distrans
function chamadaDetalhesMissaoDistrans(id_missao){
    loading()

    axios.get(url+`?chamada-detalhes-missao-distrans&id=${id_missao}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#lista-detalhe-missao').html(resp.data.missao)
            $('#lista-detalhe-efetivo').html(resp.data.efetivo)
            $('#lista-detalhe-veiculo').html(resp.data.veiculo)
            $('#btn-funcoes-gerais').html(resp.data.btn_funcao)
            resp.data.btn_autorizar != '' ? $('#btn-autorizar-missao-distrans').html(resp.data.btn_autorizar) : $('#btn-autorizar-missao-distrans').html(resp.data.btn_gerar_os)
            $('#btn-adicionar-efetivo').html(resp.data.btn_add_efetivo)
         })
}

//Botão de autorização dentro do modal de visualização da missão da distrans
$('body').on('click','.btn-gerar-os-veiculo-missao',function(){
    let id_missao = $(this).data('id')
    
    $('#visualizarDetalhesMissaoModal').modal('hide')
    $('#gerarOrdemServicoMissaoModal').modal('show')

    $('#id_missao_os').val(id_missao)
})

//Botão de autorização dentro do modal de visualização da missão da distrans
$('body').on('click','.btn-autorizar-veiculo-missao',async function(){
    let id_missao = $(this).data('id')   
    
    $('#visualizarDetalhesMissaoModal').modal('hide')

           const { value: formValues } = await Swal.fire({
            title: "Login e Senha",
            html: `
              <input id="code" type="text" class="swal2-input" placeholder="matrícula">
              <input id="senha" type="password" class="swal2-input" placeholder="senha">
            `,
            focusConfirm: true,
            preConfirm: () => {
              return [
                document.getElementById("code").value,
                document.getElementById("senha").value
              ];
            }
          });
          if (formValues) {
            axios.get(url+`?confirmacao-login-senha-autorizacao-veiculo&code=${formValues[0]}&senha=${formValues[1]}`)
                 .then(resp =>{//console.log(resp.data)
                    if(resp.data.situacao){
                        Swal.close()
                        
                        Swal.fire({
                            title: "Deseja passar informações ao chefe de operações?",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            cancelButtonText: "SIM, Descreva!",
                            confirmButtonText: "NÃO, Completa!"
                          }).then(async(result) => {
                            if (result.isConfirmed) {
                                axios.post(url,form)
                                     .then(resp =>{//console.log(resp.data)
                                        message('success','Veículos Separados e Encaminhados')
                                        setTimeout(() => {
                                            window.location.reload()
                                        }, 1800);
                                   })
                               }else{
                                    const { value: descricao } = await Swal.fire({
                                        title: "Descreva a Informação",
                                        input: "text"
                                    });

                                    if (descricao) {                                        
                                        axios.get(url+`?autorizacao-veiculos-missao-distrans&id_missao=${id_missao}&descricao=${descricao}&id_usuario=${resp.data.id_usuario}`)
                                             .then(resp =>{//console.log(resp.data)
                                                message('success','Veículos Separados e Encaminhados')
                                                setTimeout(() => {
                                                    window.location.reload()
                                                }, 1800);
                                          })
                                    }
                               }
                          });   

                    }else{
                        message('error','Login ou Senha INCORRETO!')
                    }
                 })
          }
})

//Excluindo o policial da lista do efetivo da missão distrans
$('body').on('click','.btn-excluir-efetivo-modal-visualizar',function(){
    let id_missao_efetivo = $(this).data('id') 
    let id_missao = $(this).data('id_missao')    
    
    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Convicto!"
      }).then((result) => {
        if (result.isConfirmed) {
            loading()
          axios.get(url+`?excluir-efetivo-lista-missao&id=${id_missao_efetivo}`)
               .then(resp =>{//console.log(resp.data)
                    Swal.close()
                    message('success','Excluido')
                    chamadaDetalhesMissaoDistrans(id_missao)
               })
        }
      });
})

//Excluindo o veículo da lista de veículo da missão distrans
$('body').on('click','.btn-excluir-veiculo-modal-visualizar',function(){
    let id_lista_veiculo = $(this).data('id') 
    let id_missao = $(this).data('id_missao')    
    
    Swal.fire({
        title: "Tem certeza que deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Convicto!"
      }).then((result) => {
        if (result.isConfirmed) {
            loading()
          axios.get(url+`?excluir-veiculo-lista-missao&id=${id_lista_veiculo}`)
               .then(resp =>{//console.log(resp.data)
                    Swal.close()
                    message('success','Excluido')
                    chamadaDetalhesMissaoDistrans(id_missao)
               })
        }
      });
})

//Adicionar membros na lista da missão distrans dentro do modal visualizar
$('body').on('click','.btn-modal-visualizar-add-efetivo',function(){
    let id_missao = $(this).data('id')
    $('#cadIdMissao').val(id_missao)   
    
    $('#cadEscolhidoMissao').html('')
    $('#addEfetvioMissaoModal').modal('show')
    selectPreenchimentoModalCadMissao()

})

//Botão de editar a missão distrans
$('body').on('click','.btn-modal-visualizar-editar',function(){
    let id_missao = $(this).data('id')
    loading()    
    selectPreenchimentoModalCadMissao()

    axios.get(url+`?btn-editar-missao-distrans&id=${id_missao}`)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#editarNomeMissaoModal').modal('show')            
            $('#editCidadeMissao').val(resp.data.id_cidade)
            $('#editNomeMissao').val(resp.data.missao)
            $('#editIdMissao').val(resp.data.id_missao)
         })
})

//Formulário de edição do modal visualizar da missão distrans
$('#form-editar-missao-distrans').on('submit',function(e){
    e.preventDefault()
    loading()

    const form = new FormData(this)
          form.append('form-editar-missao-distrans',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            Swal.close()
            $('#editarNomeMissaoModal').modal('hide')
            $(this)[0].reset()
            message('success','Editado')
            chamadaDetalhesMissaoDistrans(resp.data)
         })
})

//Excluir Missão distrans dentro do modal de visualização
$('body').on('click','.btn-modal-visualizar-excluir',function(){
    let id_missao = $(this).data('id')
    loading()

    Swal.fire({
        title: "Deseja EXCLUIR?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Convicto!"
      }).then((result) => {
        if (result.isConfirmed) {
          axios.get(url+`?excluir-missao-modal-visualizar&id=${id_missao}`)
               .then(resp =>{//console.log(resp.data)
                 Swal.close()
                 message('success','EXCLUIDO')
                 setTimeout(() => {
                    window.location.reload()
                 }, 1800);
               })
        }
      });
})

//Botão para atrelar veículo na missão distrans dentro do modal visualizar
$('#btn-atrelar-veiculo-missao').on('click',function(){
    let id_missao = $('#visualIdMissao').val()
    
    $('#visualizarDetalhesMissaoModal').modal('hide')
    dadosAtrelarListaVeiculo(id_missao)
})



















//########################################################################################################################//
//######################################################### Criar Ordem de Serviço #######################################//
//########################################################################################################################//

// Estado global estável dos filtros para a paginação não se perder
let filtroAtual = {
    pesquisa: '',
    cidade: '',
    dataStart: '',
    dataEnd: '',
    pagina: 1
};

/**
 * 📊 CARREGA A LISTAGEM OPERACIONAL DE ORDENS DE SERVIÇO
 */
function listaOrdemServico() {
    loading();

    const queryParams = [
        `lista-ordem-servico`,
        `solicitante=${encodeURIComponent(filtroAtual.pesquisa)}`,
        `cidade=${encodeURIComponent(filtroAtual.cidade)}`,
        `data-start=${encodeURIComponent(filtroAtual.dataStart)}`,
        `data-end=${encodeURIComponent(filtroAtual.dataEnd)}`,
        `pagina=${filtroAtual.pagina}`
    ].join('&');

    axios.get(`${url}?${queryParams}`)
        .then(resp => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            // PC — tabela
            $('#lista-ordem-servico').html(resp.data.lista);
            // Mobile — cards
            $('#lista-ordem-servico-cards').html(resp.data.cards);
            // Paginação (compartilhada)
            $('#paginacao-os').html(resp.data.paginacao);

            $('#total-os').text(resp.data.total);

            if (resp.data.select) {
                $('.select-cidade-os, #select-cidade').html(resp.data.select);
            }

            if (typeof carregamentoSelectCidade === 'function') carregamentoSelectCidade();
        })
        .catch(error => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            console.error("[DEBUG CMG] Falha na requisição:", error);
            message('error', 'Erro interno no servidor ao processar listagem.');
        });
}
/**
 * SYSTEM DESIGN: Polling Otimizado (Delta Check)
 * Consulta apenas um número (bytes) em vez de baixar a tabela HTML inteira.
 */
let quantidadeNaoLidasAnterior = -1; // Inicia negativo para forçar a sincronia na primeira carga

function iniciarMonitoramentoOS() {
    setInterval(function() {
        // Faz uma requisição ultra-leve (retorna apenas o total de OS não lidas)
        axios.get(url+'?checar-novas-os')
            .then(resp => {
                const qtdNaoLidasAtual = resp.data.nao_lidas;                
                // Se o número de não lidas mudou (aumentou ou diminuiu), o estado do sistema mudou!
                if (qtdNaoLidasAtual !== quantidadeNaoLidasAnterior) {
                    console.log(`[SISTEMA] Mudança detectada no banco! (De ${quantidadeNaoLidasAnterior} para ${qtdNaoLidasAtual} OS não lidas).`);
                    // Evita rodar a query dupla no carregamento inicial da página
                    if (quantidadeNaoLidasAnterior !== -1) {
                        listaOrdemServico(); 
                    }
                } 
                // Atualiza a referência para a próxima checagem
                quantidadeNaoLidasAnterior = qtdNaoLidasAtual;
            })
            .catch(error => console.error("Erro no heartbeat de OS:", error));        
    }, 30000); // A cada 30 segundos
}

// Execução inicial imediata
$(document).ready(function() {
    listaOrdemServico();
    // 3. Inicia o Polling silencioso otimizado
    iniciarMonitoramentoOS();
});

/**
 * UI Event Listener: Gerenciador Reativo de Assinaturas e Autorizações de OS
 * Executa os fluxos combinados de aprovação ou abertura de caixas de texto estruturadas.
 */
$(document).on('click', '.btn-action-assinatura', function(e) {
    e.preventDefault();
    
    const idOrdemServico = $(this).data('id');
    const modoExecucao = $(this).data('modo'); // 'novo' ou 'corrigir'
    
    const tituloModal = modoExecucao === 'corrigir' ? 'Corrigir Ordem de Serviço' : 'Autorização de Ordem de Serviço';

    // Primeiro Modal: Escolha da Ação de Fluxo de Trabalho (Aprovar ou Ajustar)
    Swal.fire({
        title: `<div style="font-size: 18px; font-weight: 800; color: #0f172a;"><i class="fas fa-file-signature text-warning"></i> ${tituloModal}</div>`,
        html: `
            <div style="text-align: center; padding: 5px 0;">
                <p style="font-size: 14px; font-weight: 600; color: #475569; margin: 0;">
                    Selecione a ação operacional desejada para esta Ordem de Serviço:
                </p>
            </div>
        `,
        icon: "question",
        showCancelButton: true,
        showDenyButton: true,
        confirmButtonColor: "#10b981", // Verde Sucesso para Autorizar
        denyButtonColor: "#ef4444",    // Vermelho para Ajustar
        cancelButtonColor: "#64748b",  // Cinza Voltar
        confirmButtonText: '<i class="fas fa-check mr-1"></i> AUTORIZAR',
        denyButtonText: '<i class="fas fa-tools mr-1"></i> SOLICITAR AJUSTE',
        cancelButtonText: '<i class="fas fa-times mr-1"></i> FECHAR',
        reverseButtons: true,
        allowOutsideClick: false,
        customClass: {
            popup: 'rounded-4 shadow-lg p-3',
            confirmButton: 'font-weight-bold px-3 mx-1',
            denyButton: 'font-weight-bold px-3 mx-1',
            cancelButton: 'font-weight-bold px-3 mx-1'
        }
    }).then((result) => {
        
        if (result.isConfirmed) {
            // --- FLUXO 1: AUTORIZAR DIRETAMENTE ---
            executarRequisicaoAssinatura(idOrdemServico, 'autorizar', null);

        } else if (result.isDenied) {
            // --- FLUXO 2: SOLICITAR AJUSTE (ABRE TEXTAREA) ---
            Swal.fire({
                title: '<div style="font-size: 17px; font-weight: 800; color: #0f172a;"><i class="fas fa-edit text-danger"></i> Detalhes do Ajuste</div>',
                html: `
                    <div style="padding: 5px 0; text-align: left;">
                        <label style="font-size: 13px; font-weight: 700; color: #334155; display:block; margin-bottom:6px;">Descreva o que precisa ser corrigido:</label>
                        <textarea id="swal-txt-motivo-ajuste" class="form-control" rows="4" placeholder="Digite detalhadamente as alterações necessárias..." style="font-size: 13.5px; font-weight: 600; border-radius: 10px; resize: none;"></textarea>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: "#ef4444",
                cancelButtonColor: "#64748b",
                confirmButtonText: '<i class="fas fa-paper-plane mr-1"></i> ENVIAR AJUSTE',
                cancelButtonText: '<i class="fas fa-times mr-1"></i> VOLTAR',
                allowOutsideClick: false,
                preConfirm: () => {
                    const motivoText = document.getElementById('swal-txt-motivo-ajuste').value.trim();
                    if (!motivoText) {
                        Swal.showValidationMessage('É obrigatório descrever o motivo do ajuste.');
                    }
                    return motivoText;
                },
                customClass: {
                    popup: 'rounded-4 shadow-lg p-3',
                    confirmButton: 'font-weight-bold px-3',
                    cancelButton: 'font-weight-bold px-3'
                }
            }).then((inputResult) => {
                if (inputResult.isConfirmed) {
                    executarRequisicaoAssinatura(idOrdemServico, 'ajustar', inputResult.value);
                }
            });
        }
    });
});

/**
 * Função Auxiliar de Infraestrutura: Transmissão de Comando via Axios
 */
function executarRequisicaoAssinatura(idOs, acaoOperacional, motivoTexto) {
    if (typeof loading === 'function') loading();

    // Montagem dos parâmetros usando o formato nativo estrito esperado pelo Post
    const formData = new FormData();
    formData.append('processar-assinatura-os', 1);
    formData.append('id_os', idOs);
    formData.append('acao', acaoOperacional);
    if (motivoTexto) formData.append('motivo', motivoTexto);

    axios.post(url, formData)
        .then(response => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            
            // Exibe mensagem utilizando sua função de feedbacks premium customizada
            if (typeof exibirMensagemFeedbackNotificacao === 'function') {
                exibirMensagemFeedbackNotificacao('success', 'Assinatura atualizada com sucesso!');
            } else {
                Swal.fire({ icon: 'success', title: 'Sucesso!', text: 'Operação realizada.', timer: 1500, showConfirmButton: false });
            }

            // Força a atualização reativa da sua tabela sem quebrar o estado da página
            if (typeof listaOrdemServico === 'function') {
                listaOrdemServico(); // Chama sua função padrão de recarregar a listagem AJAX
            } else {
                location.reload();
            }
        })
        .catch(error => {
            if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
            const mensagemErro = error.response && error.response.data && error.response.data.erro ? error.response.data.erro : 'Falha ao processar assinatura.';
            
            if (typeof exibirMensagemFeedbackNotificacao === 'function') {
                exibirMensagemFeedbackNotificacao('error', mensagemErro);
            } else {
                Swal.fire({ icon: 'error', title: 'Erro!', text: mensagemErro });
            }
        });
}

/**
 * 🎯 ESCUTA DO CLIQUE DA PAGINAÇÃO DINÂMICA
 */
$(document).on('click', '.pagination-page-item a', function(e) {
    e.preventDefault();
    
    const pai = $(this).parent();
    const paginaAlvo = pai.attr('data-page');
    
    if (paginaAlvo && !pai.hasClass('active') && !pai.hasClass('disabled')) {
        filtroAtual.pagina = parseInt(paginaAlvo);
        listaOrdemServico();
    }
});

/**
 * 🔍 DISPARO DO MODAL DE PESQUISA
 */
$('#pesquisa-personalizada').on('click', function() {
    $('#pesquisaPersonalizadaModal').modal('show');
    $('.btn-print-os-custom').remove();  
});

/**
 * 📄 SUBMISSÃO DO FORMULÁRIO DE FILTROS
 */
$('#form-pesquisa-personalizada-os').on('submit', function(e) {
    e.preventDefault();

    // Seta o estado global dos filtros com a pesquisa do usuário
    filtroAtual.pesquisa  = $('#inputPesquisaSolicitacao').val() ? $('#inputPesquisaSolicitacao').val().trim() : '';
    filtroAtual.dataStart = $('#inputPesquisaDataIn').val() || '';
    filtroAtual.dataEnd   = $('#inputPesquisaDataOut').val() || '';
    filtroAtual.cidade    = $('#inputPesquisaCidade').val() || '';   
    filtroAtual.pagina    = 1; // Sempre reseta para a página 1 numa nova busca
    
    listaOrdemServico(); 
    
    $('#btn-print-os-custom').empty().append(`
        <button type="button" class="btn-premium-icon btn-warning-premium btn-print-os-custom" 
                data-solicitante="${filtroAtual.pesquisa}" data-cidade="${filtroAtual.cidade}" 
                data-in="${filtroAtual.dataStart}" data-out="${filtroAtual.dataEnd}"
                style="background: #ea580c !important; color: #fff !important; margin-top: 15px; height: 42px;">
            <i class="fas fa-print"></i> IMPRIMIR RELATÓRIO DE BUSCA
        </button>
    `);
    
    $(this)[0].reset();
    $('#pesquisaPersonalizadaModal').modal('hide');
});

//#######################################
$('body').on('click','.btn-print-os-custom',function(){
  
  let solicitante = $(this).data('solicitante')
  let cidade = $(this).data('cidade')
  let data_in = $(this).data('in')
  let data_out = $(this).data('out')

  open(`app/dirtrans/impressao/custom_os1.php?s=${solicitante}&c=${cidade}&di=${data_in}&do=${data_out}`,'_blank','popup')
  //console.log(solicitante,cidade,data_in,data_out)
})

//########################################
$('#select-cidade-os').on('change',function(){
  let valorSelect = $(this).val()

  listaOrdemServico('',valorSelect,'','')
})

//Botão de pesquisa por intervalo de data as O.S
$('#btn-pesquisa-os-data').on('click',function(e){
  e.preventDefault()

  let dataStart = $('#data-start').val()
  let dataEnd = $('#data-end').val()

  listaOrdemServico('','',dataStart,dataEnd)
})

//Visualizar a ordem de serviço
$('body').on('click','.btn-visual',function(){
  let id_os = $(this).data('id')
  loading()
  selectMotoristaOs()
  selectVeiculoOs()

  axios.get(url+`?visualizar-ordem-servico&id=${id_os}`)
       .then(resp =>{console.log(resp.data)
          Swal.close()   
          $('.btn-inserir-motorista-veiculo').attr('data-id',id_os)           
          $('.inputIdOs').val(id_os)
          $('#visualizarOsMissaoModal').modal('show')//modals/visualizar_ordem_servico.php
          $('#alert-situacao-os').html(``)
          const observacaoAjusteTexto = resp.data.obs_ajuste ? resp.data.obs_ajuste.trim() : '';
            if (observacaoAjusteTexto !== '' && observacaoAjusteTexto !== 'NULL') {
                $('#alert-visual-ajuste').removeClass('d-none').html(observacaoAjusteTexto);
            } else {
                $('#alert-visual-ajuste').addClass('d-none');
            }
          if(resp.data.status == '1' || resp.data.status == '3'){
            resp.data.situacao ? $('#alert-situacao-os').html(`<div class="alert alert-danger" role="alert">${resp.data.situacao}</div>`) : ''; 
            listarMotoristaVeiculoOs(id_os)
            alertMessageOsEncerrada(resp.data)
          }else{ 
          $('.inputEditNumeroOs').val(resp.data.numero_ordem).prop('disabled',false)
          $('.inputCidade').val(resp.data.id_cidade).prop('disabled',false)
          $('#inputEditObjetivo').val(resp.data.objetivo).prop('disabled',false)
          $('#inputEditLocalApresentacao').val(resp.data.local_apresentacao).prop('disabled',false)
          $('#inputEditHorarioSaidaMotorista').val(resp.data.horario_saida).prop('disabled',false)
          $('#inputEditDataInicio').val(resp.data.data_inicio).prop('disabled',false)
          $('#inputEditHorarioInicio').val(resp.data.horario_inicio).prop('disabled',false)
          $('#inputEditLocalInicio').val(resp.data.local_inicio).prop('disabled',false)
          $('#inputEditVooInicio').val(resp.data.voo_inicio).prop('disabled',false)           
          $('#inputEditDataFim').val(resp.data.data_fim).prop('disabled',false)
          $('#inputEditHorarioFim').val(resp.data.horario_fim).prop('disabled',false)
          $('#inputEditLocalFim').val(resp.data.local_fim).prop('disabled',false)
          $('#inputEditVooFim').val(resp.data.voo_fim).prop('disabled',false)
          $('#inputEditSolicitante').val(resp.data.solicitante).prop('disabled',false)
          $('#inputEditReferencia').val(resp.data.referencia_doc).prop('disabled',false)
          $('#inputEditCoordenador').val(resp.data.coordenador).prop('disabled',false)
          $('#inputEditObservacao').val(resp.data.observacao).prop('disabled',false) 
          $('#btn-inserir-motorista-veiculo').removeClass('d-none')
          $('#finalizar-os').removeClass('d-none')
          $('#btn-alterar-modal-visual-os').removeClass('d-none')
          $('#btn-excluir-modal-visual-os').removeClass('d-none')
          listarMotoristaVeiculoOs(id_os)
          }
       })
})

//############################################################################################################
    function alertMessageOsEncerrada(data){
      $('.inputEditNumeroOs').val(data.numero_ordem).prop('disabled',true)
      $('.inputCidade').val(data.id_cidade).prop('disabled',true)
      $('#inputEditObjetivo').val(data.objetivo).prop('disabled',true)
      $('#inputEditLocalApresentacao').val(data.local_apresentacao).prop('disabled',true)
      $('#inputEditHorarioSaidaMotorista').val(data.horario_saida).prop('disabled',true)
      $('#inputEditDataInicio').val(data.data_inicio).prop('disabled',true)
      $('#inputEditHorarioInicio').val(data.horario_inicio).prop('disabled',true)
      $('#inputEditLocalInicio').val(data.local_inicio).prop('disabled',true)
      $('#inputEditVooInicio').val(data.voo_inicio).prop('disabled',true)
      $('#inputEditDataFim').val(data.data_fim).prop('disabled',true)
      $('#inputEditHorarioFim').val(data.horario_fim).prop('disabled',true)
      $('#inputEditLocalFim').val(data.local_fim).prop('disabled',true)
      $('#inputEditVooFim').val(data.voo_fim).prop('disabled',true)
      $('#inputEditSolicitante').val(data.solicitante).prop('disabled',true)
      $('#inputEditReferencia').val(data.referencia_doc).prop('disabled',true)
      $('#inputEditCoordenador').val(data.coordenador).prop('disabled',true)
      $('#inputEditObservacao').val(data.observacao).prop('disabled',true)
      //$('#btn-inserir-motorista-veiculo').addClass('d-none')
      $('#finalizar-os').addClass('d-none')
      $('#btn-alterar-modal-visual-os').addClass('d-none')
      $('#btn-excluir-modal-visual-os').addClass('d-none')
    }

//Formulário de alteração dos dados da ordem de serviço
    /* $('#form-edit-os').on('submit',function(e){
      e.preventDefault()
      loading()

      const form = new FormData(this)
            form.append('form-edit-os',1)

      axios.post(url,form)
          .then(resp =>{//console.log(resp.data)
              Swal.close()
              window.location.reload()
          })
    }) */

/* $('#form-edit-os').on('submit', function(e) {
    e.preventDefault();
    loading();

    const form = new FormData(this);
    form.append('form-edit-os', 1);

    axios.post(url, form)
        .then(resp => {console.log(resp.data);
            const dados = resp.data;
            // ✅ Validação correta
            if (dados) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Erro ao editar',
                    text: dados.erro || 'Não foi possível salvar a O.S.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            Swal.close();

            const $modal = $('#visualizarOsMissaoModal');
                  $modal.modal('hide');

            $modal.on('hidden.bs.modal', function() {
                if ($('.modal.show').length > 0) {
                    $('body').addClass('modal-open');
                }
                // 1️⃣ Mostra a mensagem de sucesso
                if (typeof message === 'function') {
                    message('success', 'O.S. alterada com sucesso');
                }
                // 2️⃣ Aguarda a animação/leitura antes de recarregar a lista
                setTimeout(() => {
                    if (typeof listaOrdemServico === 'function') {
                        listaOrdemServico().then(() => {
                            const $pesquisa = $('#inputPesquisaSolicitacao');
                            const pos = $pesquisa.val() ? $pesquisa.val().length : 0;
                            $pesquisa.focus();
                            if ($pesquisa[0]) {
                                $pesquisa[0].setSelectionRange(pos, pos);
                            }
                        });
                    }
                }, 1500); // ⏱️ 1.5s — ajuste conforme a duração do seu Swal
            });
        })
        .catch(error => {
            Swal.close();
            console.error(error);
            Swal.fire("Erro Crítico", "Falha na comunicação com o servidor.", "error");
        });
}); */

$('#form-edit-os').on('submit', function(e) {
    e.preventDefault();
    loading();

    const form = new FormData(this);
    form.append('form-edit-os', 1);

    axios.post(url, form)
        .then(resp => {
            const dados = resp.data;

            // ✅ Só entra aqui se o backend sinalizar erro
            if (dados && dados.sucesso === false) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Erro ao editar',
                    text: dados.erro || 'Não foi possível salvar a O.S.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            // ✅ Sucesso: fecha o modal e recarrega a lista
            Swal.close();
            $('#visualizarOsMissaoModal').modal('hide');

            // Mensagem de sucesso
            if (typeof message === 'function') {
                message('success', 'O.S. alterada com sucesso');
            }

            // Recarrega a lista preservando a pesquisa
            setTimeout(() => {
                if (typeof listaOrdemServico === 'function') {
                    listaOrdemServico().then(() => {
                        const $pesquisa = $('#inputPesquisaSolicitacao');
                        const pos = $pesquisa.val() ? $pesquisa.val().length : 0;
                        $pesquisa.focus();
                        if ($pesquisa[0]) {
                            $pesquisa[0].setSelectionRange(pos, pos);
                        }
                    });
                }
            }, 1500);
        })
        .catch(error => {
            Swal.close();
            console.error(error);
            Swal.fire("Erro Crítico", "Falha na comunicação com o servidor.", "error");
        });
});

//Abrindo o modal para preenchimento da ordem de serviço
    $('#criar-os').on('click',function(){
      loading()
      axios.get(url+`?verifica-existencia-os`)
          .then(resp =>{//console.log(resp.data)
              Swal.close()
              selectMotoristaOs()
              selectVeiculoOs()
              $('#criarOsMissaoModal').modal('show')
              $('#inputCadNumeroOs').val(resp.data)
              carregamentoSelectCidade()
          })  
    })

//Função de carregamento do select das cidades
    function carregamentoSelectCidade(){  
      axios.get(url+`?carregamento-select-cidade`)
          .then(resp =>{//console.log(resp.data)          
              $('.inputCidade').html(resp.data)
          })
    }

// Função para atualizar os números da lista
    function atualizarNumeracao() {
        $(".linha-observacao").each(function(index) {
            $(this).find(".numero-obs").text((index + 1) + ".");
        });
    }

//Formulário de inserção das informações da ordem de serviço
  $('#form-cad-os').on('submit', function(e) {
      e.preventDefault();
      loading(); // Feedback visual de processamento

      const form = new FormData(this);
      form.append('form-cad-os', 1);

      axios.post(url, form)
          .then(resp => {
              console.log("Resposta do Servidor:", resp.data);
              Swal.close();
              /**
               * Validação da Resposta (System Design)
               * O back-end deve retornar o ID (sucesso) ou false/erro.
               */
              if (resp.data && resp.data !== false) {
                  // Caso de Sucesso
                  message('success', 'Ordem de Serviço cadastrada com sucesso!');
                  
                  $(this)[0].reset(); // Limpa o formulário

                  setTimeout(() => {
                      window.location.reload();
                  }, 1700);
              } else {
                  // Caso o back-end retorne erro de processamento
                  message('error', 'Erro ao processar o cadastro. Verifique os dados.');
              }
          })
          .catch(err => {
              Swal.close();
              console.error("Erro na Requisição:", err);
              message('error', 'Falha crítica de comunicação com o servidor.');
          });
  });

//Finalizar o botão de fechamento do modal de cadastro da ordem de serviço
    $('#btn-finalizar').on('click',function(){
      message('success','Finalizado com sucesso')
      setTimeout(() => {
        window.location.reload()
      }, 1800);
    })


//Pesquisando Veiculos para selecionar na ordem de serviço
    $('.inputCadVeiculoOs').keyup(function(){
      let pesquisa = $(this).val()
      let id_os = $('.inputIdOs').val()
      
      clearTimeout(time)
      if(pesquisa != ''){
          time = setTimeout(() => {
            listaVeiculosOs(pesquisa,id_os)
        }, 1000);
      }
    })

//Função para procurar os veiculos
    function listaVeiculosOs(pesquisa,id_os){
      loading()
      axios.get(url+`?pesquisa-veiculo-os&pesquisa=${pesquisa}&id=${id_os}`)
          .then(resp =>{//console.log(resp.data)
              Swal.close()
              $('.lista-escolha-veiculo-os').html(resp.data)
          })
    }

//função que lista a tabela de motorista com veículos escolhidos
    function listaMotoristaVeiculo(id_os){
      loading()
      axios.get(url+`?lista-tabela-motorista-veiculo&id=${id_os}`)
          .then(resp =>{
              Swal.close()
              $('.lista-motorista-veiculo-os').html(resp.data)
          })
    }

//Excluir motorista veiculo da lista da ordem de serviço
    $('body').on('click','.btn-excluir-motorista-veiculo',function(){
      let id_km = $(this).data('id')
      let id_os = $(this).data('id_os')
      loading()

      Swal.fire({
        title: "Tem certeza Exclusão?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Certeza!"
      }).then((result) => {
        if (result.isConfirmed) {
          axios.get(url+`?excluir-motorista-veiculo-os&id=${id_km}`)
              .then(resp =>{
                Swal.close()
                  message('success','Excluído com sucesso')
                  listaMotoristaVeiculo(id_os)
              })
        }
      });
    })

//Botão de excluir ordem de serviço por completo
    $('#btn-excluir-modal-visual-os').on('click',function(){
      let id_os = $('.inputIdOs').val()
      loading()

      Swal.fire({
        title: "Tem certeza Exclusão?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Certeza!"
      }).then((result) => {
        if (result.isConfirmed) {
          axios.get(url+`?excluir-modal-visual-os&id=${id_os}`)
              .then(resp =>{
                  Swal.close()
                  message('success','Excluído com sucesso')
                  window.location.reload()
              })
        }
      });
    })

//Buscar motorista automaticamente no modal de busca
    $('#pesquisa-motorista').on('keyup',function(){
      let pesquisa = $(this).val()
      clearTimeout(time)

      if(pesquisa != ''){
          time = setTimeout(() => {
            buscaAutomaticaMotorista(pesquisa)
        }, 1000); 
      }else{
          buscaAutomaticaMotorista()
      }  
    })

//Função de busca automatica do motorista para a modal de busca
    function buscaAutomaticaMotorista(pesquisa){
      axios.get(url+`?busca-automatica-motorista&pesquisa=${pesquisa}`)
          .then(resp =>{//console.log(resp.data)
              $('#lista-busca-motorista').html(resp.data)
          })
    }

//Escolhendo o veículo para a ordem de serviço
    $('body').on('click','.link-pesquisa-veiculo-os',function(){
      let id_veiculo = $(this).data('id')
      let id_os = $(this).data('id_os')
      loading()

          Swal.fire({
            title: "Tem MOTORISTA para esse Veículo?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            cancelButtonText: "NÃO",
            confirmButtonText: "SIM"
          }).then((result) => {//console.log(result)
              Swal.close()
            if(result.dismiss != "backdrop"){
              if (result.isConfirmed) {
                axios.get(url+`?selecionar-motorista-atrelar-veiculo&id=${id_os}`)
                    .then( async resp =>{//console.log(resp.data)
                        
                        const { value: motorista } = await Swal.fire({
                          title: "Lista de Motorista",
                          html: resp.data,
                          focusConfirm: false,
                          preConfirm: () => {
                            return document.getElementById("id_efetivo").value
                          }
                        });
                  if (motorista) {
                          axios.get(url+`?atrelar-motorista-veiculo-os&efetivo=${motorista}&veiculo=${id_veiculo}&id_os=${id_os}`)
                              .then(resp =>{//console.log(resp.data)
                                    message('success','Inserindo na Lista')
                                    listaMotoristaVeiculo(id_os)
                                    $('.inputCadVeiculoOs').val('')
                            })
                        }
                    })
              }else if(result.isDismissed){
                axios.get(url+`?atrelar-veiculo-os&veiculo=${id_veiculo}&id_os=${id_os}`)
                    .then(resp =>{//console.log(resp.data)                    
                          message('success','Inserindo na Lista')
                          listaMotoristaVeiculo(id_os)
                          $('.inputCadVeiculoOs').val('')
                    })
              }
            }        
          });
    })

//Botão de seleção de motoristas para colocar na lista
    $('body').on('click','.btn-escolha-motorista-os',function(){
      let id_efetivo = $(this).data('id')
      let id_veiculo = $('#id-veiculo').val()
      let id_os = $('#id-os').val()
      loading()

            axios.get(url+`?atrelar-motorista-veiculo-os&efetivo=${id_efetivo}&veiculo=${id_veiculo}&id_os=${id_os}`)
                  .then(resp =>{//console.log(resp.data)
                    Swal.close()
                    message('success','Inserindo na Lista')
                    $('#buscaAutomaticaMissaoModal').modal('hide')
                    listaMotoristaVeiculo(id_os)
                  })
    })

//Impressão da ordem de serviço
    $('#btn-imprimir-modal-visual-os').on('click',function(){
      let id_os = $('.inputIdOs').val()
      window.open(`app/dirtrans/impressao/ordem_servico_new.php?id=${id_os}`,'_blank','popup')
    })

//#################################################################################################
//################################  MODAL CRIAR ORDEM DE SERVIÇO  #################################
//#################################################################################################

    function selectMotoristaOs(){
      axios.get(url+`?select-motorista-os`)
          .then(resp =>{//console.log(resp.data)
              $('.inputCadMotoristaOs').html(resp.data)
          })
    }

//######################################################################################
    function selectVeiculoOs(){
      axios.get(url+`?select-veiculo-os`)
          .then(resp =>{//console.log(resp.data)
              $('.inputCadVeiculoOs').html(resp.data)
          })
    }
//#######################################################################################
    $('#btn-insert-driver-car').on('click',function(){
      loading()

      const form = new FormData()
            form.append('form-add-motorista-veiculo',1)
            form.append('id_os',$('.inputIdOs').val())
            form.append('id_efetivo',$('#id-efetivo').val())
            form.append('data',$('#inputCadInserirDataOs').val())
            form.append('id_veiculo',$('#id-veiculo').val()) 

            if($('#inputCadInserirDataOs').val() != ''){
                axios.post(url,form)
                    .then(resp =>{//console.log(resp.data)
                      Swal.close()                
                      message('success','Inserido')
                      $('#buscaAutomaticaMissaoModal').modal('hide')
                      listarMotoristaVeiculoOs(resp.data) 
                      $('#id-efetivo').val('')
                      $('#id-veiculo').val('')
                      $('#inputCadInserirDataOs').val('')
                      $('#inputCadSeekMotoristaOs').val('')
                      $('#inputCadSeekVeiculoOs').val('')
                  })
            }else{
              message('error','Preencha a DATA corretamente')
            }        
    })

//#########################################################################################
    function listarMotoristaVeiculoOs(id_os){
      loading()
      axios.get(url+`?lista-motorista-veiculo-os&id=${id_os}`)
          .then(resp =>{console.log(resp.data)
            Swal.close()
            $('.tbody-motorista-veiculo-os').html(resp.data)
          })
    }

//#########################################################################################
    $('#btn-continuar-os').on('click',function(){
      if($('#inputCadCidade').val() != '' && $('#inputCadObjetivo').val() != '' && $('#inputCadDataInicio').val() != ''){
        $('#firt-part').addClass('d-none')
        $('#second-part').removeClass('d-none')
      }
    })

//##############################################################################################
    $('.btn-inserir-motorista-veiculo').on('click',function(){
      let id_os = $(this).data('id');
      console.log(id_os)
      listandoDadosModalBuscaMotoristaVeiculoOs()

      $('#inputCadInserirDataOs').on('change',function(){
        let data = $(this).val()
        
        listandoDadosModalBuscaMotoristaVeiculoOs(data)
      })
      
    })

//######################################################################################################
    function listandoDadosModalBuscaMotoristaVeiculoOs(data = ''){
      loading()
      axios.get(url+`?abrindo-modal-inserir-motorista-veiculo&data=${data}`)
          .then(async resp =>{//console.log(resp.data)
                Swal.close()
                $('#buscaAutomaticaMissaoModal').modal('show')            
                //$('#inputCadSelVeiculoOs').html(resp.data.veiculo)
            })
    }

//#######################################################################################################
    /**
 * 🔍 AUTOCOMPLETE: BUSCA EM TEMPO REAL DE VEÍCULOS
 * Captura a digitação, valida a viewport de data e alimenta as sugestões de frota.
 */
$('#inputCadSeekVeiculoOs').on('keyup', function() {
    let pesquisa = $(this).val().trim();
    let data = $('#inputCadInserirDataOs').val(); // Captura a data selecionada na modal
    
    clearTimeout(time);
    $('#list-veiculo-select').removeClass('d-none');
    
    if (pesquisa !== '') {      
        // 🛡️ TRAVA DE UX: Não permite buscar veículos sem definir a data primeiro
        if (!data) {
            $('#list-veiculo-select').addClass('d-none');
            $(this).val(''); // Limpa a digitação
            
            Swal.fire({
                icon: 'info',
                title: '<span style="font-size:16px; font-weight:800; color:#0f172a;">Data Obrigatória</span>',
                html: '<span style="font-size:13px; color:#64748b;">Por favor, selecione a <b>Data do Vínculo</b> antes de pesquisar uma vtr para cruzar a agenda da frota.</span>',
                confirmButtonColor: '#4f46e5'
            });
            $('#inputCadInserirDataOs').focus();
            return false;
        }

        time = setTimeout(() => {
            loading();
            
            // Requisição Axios segura passando a query e a data indexada
            axios.get(`${url}?inserir-veiculo-os&pesquisa=${encodeURIComponent(pesquisa)}&data=${encodeURIComponent(data)}`)
                .then(resp => {
                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                    
                    // Injeta o HTML com os badges e estilos devolvidos pelo PHP
                    $('#list-veiculo-select').html(resp.data);
                })
                .catch(error => {
                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                    console.error("[DEBUG CMG] Erro ao buscar veículos:", error);
                    $('#list-veiculo-select').addClass('d-none');
                });
        }, 1200); // Reduzido para 500ms para uma experiência mais fluida e reativa
    } else {
        $('#list-veiculo-select').addClass('d-none').empty();
        $('#id-veiculo').val('');
    }
});

/**
 * 🎯 CLIQUE (SUCESSO): SELEÇÃO DE VEÍCULO DISPONÍVEL
 * Atribui os dados da viatura liberada ao formulário operacional da OS.
 */
$('body').on('click', '.link-veiculo-chose', function(e) {
    e.preventDefault();
    
    let id_veiculo  = $(this).data('id');
    let placaModelo = $(this).data('placamodelo');
    
    console.log(`[DEBUG CMG] Viatura alocada com sucesso: ID ${id_veiculo} - ${placaModelo}`);

    $('#id-veiculo').val(id_veiculo);
    $('#inputCadSeekVeiculoOs').val(placaModelo);
    
    // Esconde a lista flutuante liberando espaço visual
    $('#list-veiculo-select').addClass('d-none');
});

/**
 * 🔒 CLIQUE (INTERCEPTOR): BLOQUEIO DE OPÇÕES INDISPONÍVEIS
 * Captura o clique em opções inativas, em missão ou agendadas e emite feedback visual instrutivo.
 */
$('body').on('click', '.disabled-car-option', function(e) {
    e.preventDefault();
    
    // Resgata os metadados de impedimento enviados pelo Back-end PHP
    const motivo = $(this).data('motivo');
    const viatura = $(this).data('placamodelo');

    Swal.fire({
        icon: 'warning',
        title: '<span style="font-size:16px; font-weight:800; color:#0f172a;">Viatura Indisponível</span>',
        html: `<span style="font-size:13px; color:#64748b;">A viatura <b>${viatura}</b> não pode ser vinculada porque o seu estado atual é: <br><b class="text-danger" style="display:inline-block; margin-top:5px;">${motivo}</b>.</span>`,
        confirmButtonColor: '#4f46e5'
    });
    
    // Reseta o input para obrigar uma nova escolha válida
    $('#inputCadSeekVeiculoOs').val('').focus();
    $('#id-veiculo').val('');
});

//#######################################################################################################
    /**
 * 🔍 AUTOCOMPLETE: BUSCA EM TEMPO REAL DE MOTORISTAS (EFETIVO)
 * Captura a digitação e alimenta o contêiner de sugestões flutuantes.
 */
$('#inputCadSeekMotoristaOs').on('keyup', function() {
    let pesquisa = $(this).val().trim();
    clearTimeout(time);
    
    // Exibe o contêiner flutuante de resultados
    $('#list-driver-select').removeClass('d-none');

    if (pesquisa !== '') {      
        time = setTimeout(() => {
            loading();
            
            // Consome o endpoint tratando o escape correto de caracteres especiais
            axios.get(`${url}?inserir-motorista-os&pesquisa=${encodeURIComponent(pesquisa)}`)
                .then(resp => {
                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                    
                    // Como o PHP devolve a string HTML das linhas montadas, injetamos direto
                    $('#list-driver-select').html(resp.data);
                })
                .catch(error => {
                    if (typeof Swal !== 'undefined' && Swal.close) Swal.close();
                    console.error("[DEBUG CMG] Erro ao buscar motoristas:", error);
                    $('#list-driver-select').addClass('d-none');
                });
        }, 1200); // Reduzido para 500ms para uma resposta mais instantânea e fluida
    } else {
        $('#list-driver-select').addClass('d-none').empty();
        $('#id-efetivo').val('');
    } 
});

/**
 * 🎯 CLIQUE: SELEÇÃO DO MOTORISTA NA LISTA FLUTUANTE
 * Captura os metadados do link injetado e aplica as travas de CNH e Status Operacional.
 */
$('body').on('click', '.link-driver-chose', function(e) {
    e.preventDefault();
    
    // Captura atômica dos novos atributos enviados pelo Back-end
    const id_efetivo = $(this).data('id');
    const not_pay    = parseInt($(this).data('not-pay'));
    const status     = parseInt($(this).data('status'));
    const nome       = $(this).data('nome');

    // 🛡️ TRAVA 1: Impede a seleção se o militar estiver INATIVO (id_status = 2)
    if (status === 2) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="font-size:16px; font-weight:800; color:#0f172a;">Militar Inativo</span>',
            html: `<span style="font-size:13px; color:#64748b;">O motorista <b>${nome}</b> está inativo no sistema e não pode ser escalado nesta missão.</span>`,
            confirmButtonColor: '#4f46e5'
        });
        $('#inputCadSeekMotoristaOs').val('').focus();
        $('#id-efetivo').val('');
        return false; // Corta a execução imediatamente
    }

    // 🛡️ TRAVA 2: Impede a seleção se a HABILITAÇÃO (CNH) estiver VENCIDA (not_pay = 1)
    if (not_pay === 1) {
        Swal.fire({
            icon: 'error',
            title: '<span style="font-size:16px; font-weight:800; color:#ef4444;">Habilitação Vencida!</span>',
            html: `<span style="font-size:13px; color:#64748b;">A CNH do motorista <b>${nome}</b> excedeu o prazo legal de renovação. Selecione outro condutor habilitado.</span>`,
            confirmButtonColor: '#ef4444'
        });
        $('#inputCadSeekMotoristaOs').val('').focus();
        $('#id-efetivo').val('');
        return false;
    }

    // Fluxo de Sucesso: Se passou em todas as regras, vincula à Ordem de Serviço
    console.log(`[DEBUG CMG] Motorista selecionado com sucesso: ID ${id_efetivo} - ${nome}`);
    
    $('#id-efetivo').val(id_efetivo);
    $('#inputCadSeekMotoristaOs').val(nome);
    
    // Esconde a lista flutuante liberando a tela para o próximo input
    $('#list-driver-select').addClass('d-none');
});

//###############################################################################################################

//#################################################################################################################
    $('body').on('click','.btn-escolher-motorista',function(){
      let id_lista_os = $(this).data('id')
      let id_os = $(this).data('id_os')
      //Abre o Modal de pesquisa_motorista_keyup para buscar o motorista
      $('#pesquisaMotoristaModal').modal('show')
      $('#id_lista_os_modal_pesquisa_motorista').val(id_lista_os)   
      $('#id_os_modal_pesquisa_motorista').val(id_os) 

    })

//###############################################################################################################
    $('#pesquisarMotoristaModal').on('keyup',function(){
        let motorista = $(this).val()
        let id_lista_os = $('#id_lista_os_modal_pesquisa_motorista').val()
        clearTimeout(time)
        if(motorista != ''){
            time = setTimeout(() => {
              axios.get(url+`?pesquisar-motorista-modal-os&motorista=${motorista}&id_lista_os=${id_lista_os}`)
                  .then(resp =>{console.log(resp.data)
                      $('#lista-pesquisa-motorista-modal').html(resp.data).css('font-size','10px')

                      $('.link-escolher-motorista-modal').on('click',function(){
                        let id_efetivo = $(this).data('id_efetivo')
                        
                        $('#pesquisarMotoristaModal').val($(this).text())
                        $('#id_pesquisa_efetivo_modal').val(id_efetivo)
                        $('#lista-pesquisa-motorista-modal').html('')
                      })

                  })
          }, 1200);
        }
    })


//################################################################################################################
    $('#btn-inserir-motorista-modal').on('click',function(){
      let id_lista_os = $('#id_lista_os_modal_pesquisa_motorista').val()
      let id_efetivo = $('#id_pesquisa_efetivo_modal').val()
      let id_os = $('#id_os_modal_pesquisa_motorista').val()
      loading()

      axios.get(url+`?inserir-motorista-pesquisa-modal&id_efetivo=${id_efetivo}&id_lista_os=${id_lista_os}`)
          .then(resp =>{console.log(resp.data)
            Swal.close()
            message('success','Motorista Inserido na O.S')
            $('#pesquisaMotoristaModal').modal('hide')
            $('#id_lista_os_modal_pesquisa_motorista').val('')
            $('#id_pesquisa_efetivo_modal').val('')
            $('#id_os_modal_pesquisa_motorista').val('')
            listarMotoristaVeiculoOs(id_os)
          })
    })

//#################################################################################################################
    $('body').on('click','.btn-escolher-veiculo',function(){
      let id_lista_os = $(this).data('id')
      let id_os = $(this).data('id_os')
      //Abre o Modal de pesquisa_motorista_keyup para buscar o motorista
      $('#pesquisaVeiculoModal').modal('show')
      $('#id_lista_os_modal_pesquisa_veiculo').val(id_lista_os)   
      $('#id_os_modal_pesquisa_veiculo').val(id_os) 

    })

//###############################################################################################################
    $('#pesquisarVeiculoModal').on('keyup',function(){
        let veiculo = $(this).val()
        let id_lista_os = $('#id_lista_os_modal_pesquisa_veiculo').val()
        clearTimeout(time)
        if(veiculo != ''){
            time = setTimeout(() => {
              axios.get(url+`?pesquisar-veiculo-modal-os&veiculo=${veiculo}&id_lista_os=${id_lista_os}`)
                  .then(resp =>{console.log(resp.data)
                      $('#lista-pesquisa-veiculo-modal').html(resp.data).css('font-size','10px')

                      $('.link-escolher-veiculo-modal').on('click',function(){
                        let id_veiculo = $(this).data('id_veiculo')
                        
                        $('#pesquisarVeiculoModal').val($(this).text())
                        $('#id_pesquisa_veiculo_modal').val(id_veiculo)
                        $('#lista-pesquisa-veiculo-modal').html('')
                      })

                  })
          }, 1200);
        }
    })

//################################################################################################################
    $('#btn-inserir-veiculo-modal').on('click',function(){
      let id_lista_os = $('#id_lista_os_modal_pesquisa_veiculo').val()
      let id_veiculo = $('#id_pesquisa_veiculo_modal').val()
      let id_os = $('#id_os_modal_pesquisa_veiculo').val()
      loading()

      axios.get(url+`?inserir-veiculo-pesquisa-modal&id_veiculo=${id_veiculo}&id_lista_os=${id_lista_os}`)
          .then(resp =>{console.log(resp.data)
            Swal.close()
            message('success','Veículo Inserido na O.S')
            $('#pesquisaVeiculoModal').modal('hide')
            $('#id_lista_os_modal_pesquisa_veiculo').val('')
            $('#id_pesquisa_veiculo_modal').val('')
            $('#id_os_modal_pesquisa_veiculo').val('')
            listarMotoristaVeiculoOs(id_os)
          })
    })

//######################################################################################################################

//#######################################################################################################################
    $('body').on('click','.btn-excluir-motorista-veiculo-os',function(){
      let id_lista_os = $(this).data('id')
      let id_os = $(this).data('id_os')

          Swal.fire({
            title: "Tem certeza que deseja EXCLUIR?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "SIM"
          }).then((result) => {
            if (result.isConfirmed) {
              axios.get(url+`?excluir-item-lista-os&id_lista_os=${id_lista_os}`)
                  .then(resp =>{//console.log(resp.data)
                      message('success','Excluído')
                      setTimeout(() => {
                        listarMotoristaVeiculoOs(id_os)
                      }, 1700);                  
                  })
            }
          });
    })

//#################################################################################
    $('#finalizar-os').on('click',function(){
      let id_os = $('.inputIdOs').val()
      loading()
      Swal.showLoading();

      Swal.fire({
        title: "Tem certeza que deseja FINALIZAR essa O.S?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "SIM, Tenho!"
      }).then(async(result) => {
        if (result.isConfirmed) {
          $('#visualizarOsMissaoModal').modal('hide')
          const { value: situacao } = await Swal.fire({
            title: "Informe a Situação da Finalização",
            input: "text"
          });
          if (situacao) {
            axios.get(url+`?finalizar-os&id=${id_os}&situacao=${situacao}`)
                .then(resp =>{//console.log(resp.data)
                    Swal.close()
                    if(!resp.data){
                      message('error','Essa O.S já REALIZADA')
                    }else{
                      message('success','O.S Finalizada!')
                      setTimeout(() => {
                        window.location.reload()
                      }, 1700);
                    }              
                })
            }      
          }
      });
    })
