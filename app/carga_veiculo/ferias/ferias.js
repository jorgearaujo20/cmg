const url = 'app/carga_veiculo/ferias/controller.php'

// Função de mensagem para operações do sistema
function message(icon, title, time = 2000) {
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timerProgressBar: true,
        timer: time,
        width: '320px', // Tamanho de aplicativo
        background: '#ffffff',
        color: '#0f172a',
        backdrop: 'rgba(15, 23, 42, 0.4)', // Fundo escurecido
        didOpen: () => {
            // Aplica estilos diretamente (inline) nos elementos do alerta
            const popup = Swal.getPopup();
            if (popup) {
                popup.style.borderRadius = '24px';
                popup.style.boxShadow = '0 20px 50px rgba(0, 0, 0, 0.15)';
                popup.style.border = 'none';
                popup.style.padding = '24px 20px 30px 20px';
            }

            const titleObj = Swal.getTitle();
            if (titleObj) {
                titleObj.style.fontSize = '1.15rem';
                titleObj.style.fontWeight = '700';
                titleObj.style.marginTop = '15px';
                titleObj.style.letterSpacing = '-0.3px';
            }

            const progress = Swal.getTimerProgressBar();
            if (progress) {
                progress.style.backgroundColor = '#4f46e5'; // Cor da barra de tempo
                progress.style.height = '4px';
                progress.style.borderRadius = '4px';
            }
        }
    });
}

//--------------------------------------------

// Função de carregamento (trava a tela)
function loading(titleText = 'Aguarde...') {
    // Spinner feito 100% em SVG nativo (não precisa de CSS para girar)
    const svgSpinner = `
        <div style="display: flex; justify-content: center; align-items: center; margin-top: 20px;">
            <svg width="48" height="48" viewBox="0 0 50 50">
                <circle cx="25" cy="25" r="20" fill="none" stroke="#f1f5f9" stroke-width="4"></circle>
                <circle cx="25" cy="25" r="20" fill="none" stroke="#4f46e5" stroke-width="4" stroke-dasharray="35 150" stroke-linecap="round">
                    <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 25 25;360 25 25"></animateTransform>
                </circle>
            </svg>
        </div>
    `;

    Swal.fire({
        title: titleText,
        showConfirmButton: false,
        allowOutsideClick: false, // Trava o clique fora
        allowEscapeKey: false,    // Trava o ESC
        width: '320px',
        background: '#ffffff',
        color: '#0f172a',
        backdrop: 'rgba(15, 23, 42, 0.6)',
        html: svgSpinner,
        didOpen: () => {
            // Aplica os mesmos estilos inline para padronizar
            const popup = Swal.getPopup();
            if (popup) {
                popup.style.borderRadius = '24px';
                popup.style.boxShadow = '0 20px 50px rgba(0, 0, 0, 0.15)';
                popup.style.border = 'none';
                popup.style.padding = '24px 20px 30px 20px';
            }

            const titleObj = Swal.getTitle();
            if (titleObj) {
                titleObj.style.fontSize = '1.15rem';
                titleObj.style.fontWeight = '700';
                titleObj.style.marginTop = '15px';
                titleObj.style.letterSpacing = '-0.3px';
            }
        }
    });
}

//#######################################################
function listaFerias(){
    loading()

    axios.get(url+`?lista-plano-ferias`)
         .then(resp =>{console.log(resp.data)
            Swal.close()            
            $('#lista-plano-ferias').html(resp.data.lista) 
            resp.data.ano != '' ? $('#ano_ja_gozado').val(resp.data.ano) : ''
         })
}

listaFerias()

// Lista de setores
    const SETORES = {
        "1": "Chefe de Operações", "2": "Vistoriador", "3": "Auxiliar do Chefe de Operações",
        "4": "Motorista", "5": "Higienizador", "6": "Oficina",
        "7": "Administração"
    };

// Estado da aplicação
    const estado = {
        dadosAtuais: null,
        periodosSelecionados: [],
        modalAberto: false
    };

     // ============== FUNÇÕES UTILITÁRIAS ==============
    
    function formatarData(dataString) {
        if (!dataString) return '';
        const [ano, mes, dia] = dataString.split('-');
        return `${dia}/${mes}/${ano}`;
    }
//==============================================================
    function extrairPeriodos(periodoString) {
        if (!periodoString) return [];

        const periodos = periodoString.match(/\[(.*?)\]/g);
        if (!periodos) return [];
        
        return periodos.map((p, index) => {
            const data = p.replace(/[\[\]]/g, '');
            return {
                id: index + 1,
                data: data,
                formatada: formatarData(data),
                aprovado: false
            };
        });
    }
//=============================================================
function extrairPeriodosAprovados(periodoAprovadoString) {
    if (!periodoAprovadoString) return [];
    return periodoAprovadoString.split(',').map(data => data.trim());
}

//####################################################################################
$('body').on('click','.btn-detalhes-plano-ferias',function(){
    let id_plano_ferias = $(this).data('id')
    loading()

    axios.get(url+`?detalhes-plano-ferias&id=${id_plano_ferias}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#visualPlanoFeriasMissaoModal').modal('show')
            carregarDadosModal(resp.data)
         })
})

//#####################################################################################
// ============== FUNÇÕES DE RENDERIZAÇÃO ==============
    
    function renderizarPeriodosModal(dados) {
        // Extrair períodos da string periodo (com colchetes)
        const periodos = extrairPeriodos(dados.periodo);
        // Extrair períodos aprovados (separados por vírgula, sem colchetes)
        const periodosAprovados = extrairPeriodosAprovados(dados.periodo_aprovado);

        const $tbody = $('#modal-periodos-body');        
        $tbody.empty();
        
        if (periodos.length === 0) {
            $tbody.html(`
                <tr>
                    <td colspan="3" class="text-center text-danger">
                        Nenhum período definido
                    </td>
                </tr>
            `);
            return;
        }
        
            periodos.forEach(periodo => {
                // A lógica original foi mantida
                const estaAprovado = periodosAprovados.includes(periodo.data);
                
                const statusTexto = estaAprovado ? 'Aprovado' : 'Pendente';
                
                // AQUI MUDOU: Trocando classes do Bootstrap por classes App
                const statusClasse = estaAprovado ? 'badge-app-success' : 'badge-app-pending';
                const checked = estaAprovado ? 'checked' : '';
                const disabled = estaAprovado ? 'disabled' : 'disabled';

                // AQUI MUDOU: O HTML da linha foi ajustado visualmente
                const $tr = $(`
                    <tr>
                        <td class="text-center" style="color: #0f172a;"><strong>${periodo.id}ª</strong></td>
                        <td class="text-center">${periodo.formatada}</td>
                        <td class="text-center">
                            <span class="${statusClasse} status-badge-modal">${statusTexto}</span>
                        </td>                    
                    </tr>
                `);
                
                $tbody.append($tr);
            });
        
        atualizarContadorModal();
    }

    //=======================================================================
    function carregarDadosModal(dados) {
        // Salvar dados no estado
        estado.dadosAtuais = dados;
        const anoSeguinte = parseInt(dados.ano) + 1;
        // Dados principais
        $('#modal-periodo-display').text(`${dados.ano}/${anoSeguinte}` || 'N/A');
        $('#modal-dias-display').text(`${dados.dias || '0'} dias`);
        $('#modal-efetivado-display').text(formatarData(dados.efetivado) || 'N/A');
        
        // Setor
        const setorNome = SETORES[dados.setor] || `Setor ${dados.setor}`;
        $('#modal-setor-display').html(`
            <span class="badge bg-warning text-dark">${setorNome}</span>
        `);
        
        // Renderizar períodos
        renderizarPeriodosModal(dados);
    }

    //===================================================================
    function atualizarContadorModal() {
        const selecionados = estado.periodosSelecionados.length;
        const total = $('.periodo-checkbox-modal').length;
        
        $('#modal-contador-selecionados').text(selecionados);
        $('#modal-total-periodos').text(total);
        
        const $resumo = $('#modal-resumo-selecao');
        if (selecionados > 0) {
            $resumo.show();
        } else {
            $resumo.hide();
        }
    }

//#######################################################
$('#btn-cad-plano-ferias').on('click',function(){
    $('#cadPlanoFeriasMissaoModal').modal('show')        
})
//------------------------------------------------------
$('select[name=setor]').on('change',function(){
    let value = parseInt($(this).val())
    
    if(value >= 1 && value <= 4){
        $('#cadInlineradio1').prop('disabled',true)
        $('#cadInlineradio2').prop('disabled',true)
        $('#cadInlineradio3').prop('disabled',false).prop('required',true)
        $('#1opcao').removeClass('d-none')
        $('#2opcao').removeClass('d-none')
        $('#3opcao').removeClass('d-none')
        $('#1periodo').addClass('d-none')
        $('#2periodo').addClass('d-none')
        $('#3periodo').addClass('d-none')
    }else{
        $('#cadInlineradio1').prop('disabled',false)
        $('#cadInlineradio2').prop('disabled',false)
        $('#cadInlineradio3').prop('disabled',false)
        $('#1opcao').addClass('d-none')
        $('#2opcao').addClass('d-none')
        $('#3opcao').addClass('d-none')
        $('#1periodo').removeClass('d-none')
        $('#2periodo').removeClass('d-none')
        $('#3periodo').removeClass('d-none')
    }
})
//------------------------------------------------------
$('input[type=radio][name=qtn_dias]').on('change',function(){
    const dias = parseInt($(this).val())
    const setor = parseInt($('select[name=setor]').val())

    if(setor == 0){
        Swal.fire("Escolha primeiramente o setor de serviço")
        $('select[name=setor]').focus()
        return
    }
    
    switch (dias) {        
        case 10:
            $('#cad-periodo-10-plano-ferias-1').removeClass('d-none')
            $('#cad-periodo-15-plano-ferias-1').addClass('d-none')
            $('#cad-periodo-30-plano-ferias-1').addClass('d-none')

            $('#cad-periodo-10-plano-ferias-2').removeClass('d-none')
            $('#cad-periodo-15-plano-ferias-2').addClass('d-none')
            $('#cad-periodo-30-plano-ferias-2').addClass('d-none')

            $('#cad-periodo-10-plano-ferias-3').removeClass('d-none')
            $('#cad-periodo-15-plano-ferias-3').addClass('d-none')
            $('#cad-periodo-30-plano-ferias-3').addClass('d-none')

            $('input[name="data10_1[]"]').prop('required',true)
            $('input[name="data10_2[]"]').prop('required',true)
            $('input[name="data10_3[]"]').prop('required',true)

            $('input[name="data15_1[]"]').prop('required',false).val('')
            $('input[name="data15_2[]"]').prop('required',false).val('')

            $('input[name="data30[]"]').prop('required', false).val('')

            $('#3periodo').removeClass('d-none')
        break;
        case 15:
            $('#cad-periodo-10-plano-ferias-1').addClass('d-none')
            $('#cad-periodo-15-plano-ferias-1').removeClass('d-none')
            $('#cad-periodo-30-plano-ferias-1').addClass('d-none')

            $('#cad-periodo-10-plano-ferias-2').addClass('d-none')
            $('#cad-periodo-15-plano-ferias-2').removeClass('d-none')
            $('#cad-periodo-30-plano-ferias-2').addClass('d-none')

            $('#cad-periodo-10-plano-ferias-3').addClass('d-none')            
            //$('#cad-periodo-15-plano-ferias-3').removeClass('d-none')
            $('#cad-periodo-30-plano-ferias-3').addClass('d-none')

            $('input[name="data10_1[]"]').prop('required',false).val('')
            $('input[name="data10_2[]"]').prop('required',false).val('')
            $('input[name="data10_3[]"]').prop('required',false).val('')

            $('input[name="data15_1[]"]').prop('required',true)
            $('input[name="data15_2[]"]').prop('required',true)

            $('input[name="data30[]"]').prop('required', false).val('')
            
            $('#2periodo').removeClass('d-none')
            $('#3periodo').addClass('d-none')
        break;
        default:
            $('#cad-periodo-10-plano-ferias-1').addClass('d-none')
            $('#cad-periodo-15-plano-ferias-1').addClass('d-none')
            $('#cad-periodo-30-plano-ferias-1').removeClass('d-none')

            $('#cad-periodo-10-plano-ferias-2').addClass('d-none')
            $('#cad-periodo-15-plano-ferias-2').addClass('d-none')
            $('#cad-periodo-30-plano-ferias-2').removeClass('d-none')

            $('#cad-periodo-10-plano-ferias-3').addClass('d-none')
            $('#cad-periodo-15-plano-ferias-3').addClass('d-none')
            $('#cad-periodo-30-plano-ferias-3').removeClass('d-none')

            $('input[name="data10_1[]"]').prop('required',false).val('')
            $('input[name="data10_2[]"]').prop('required',false).val('')
            $('input[name="data10_3[]"]').prop('required',false).val('')

            $('input[name="data15_1[]"]').prop('required',false).val('')
            $('input[name="data15_2[]"]').prop('required',false).val('')

            $('input[name="data30[]"]').prop('required', true)

            setor > 4 ? $('#3periodo').removeClass('d-none') : $('#3opcao').removeClass('d-none')
        break;
    }
})
//------------------------------------------------------------------------------------
$('select[name="ano"]').on('change',function(){
    const value = $(this).val()
    const anoValue = $('#ano_ja_gozado').val()

    if(parseInt(value) === parseInt(anoValue)){
        message('error','De novo, no mesmo período?',2000)
        $(this).val('')
    }
})

//######################################################################################
$('input[name="data30[]"]').each(function () {
    this.dataset.touched = "0"; // marca como não tocado inicialmente
});

$('input[name="data30[]"]').on('focus', function () {
    // Quando entrar no campo pela primeira vez no iOS,
    // ele preenche automaticamente com a data atual.
    if (this.dataset.touched === "0") {
        $(this).val("");               // limpa valor inserido pelo iOS
        this.dataset.touched = "1";    // marca como "tocado"
    }
});

//######################################################################################
$('input[name="data30[]"]').on('change',function(){
    const dataSelecionada = $(this).val() // pega o valor no formato yyyy-mm-dd
    const dataPraca = $('input[name=efetivacao]').val()
    const setor = $('select[name=setor]').val()
    const anoGozo = $('select[name=ano]').val()    
    
    if (dataSelecionada && dataPraca) {
      const [ano, mes, dia] = dataSelecionada.split('-').map(Number)
      const [anoI, mesI, diaI] = dataPraca.split('-').map(Number)
      const anoAtual = new Date().getFullYear();
      const anoPeriodo = parseInt(anoGozo) === parseInt(anoAtual) ? parseInt(anoAtual) + 1 : anoAtual      
         //anoAtual = anoAtual + 1;
      // Verifica se a segunda data é posterior
      if(anoPeriodo === ano){
            if (mes < mesI || (mes === mesI && dia <= diaI)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Data incorreta!',
                    text: 'Escolha uma data depois da sua data de praça.',
                });
            $(this).val('')
            return
        }else{
            if (dia !== 1 && dia !== 15 && setor < 5) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Data inválida!',
                        text: 'Você só pode selecionar os dias 01 ou 15 de cada mês.',
                    });
                $(this).val('') // limpa o campo
                return
            }
        }
      }else{
            if (dia !== 1 && dia !== 15) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Data inválida!',
                        text: 'Você só pode selecionar os dias 01 ou 15 de cada mês.',
                    });
                $(this).val('') // limpa o campo
                return
            }
      }      
    }
})
//######################################################################################
$('input[name="data10_1[]"]').each(function () {
    this.dataset.touched = "0"; // marca como não tocado inicialmente
});

$('input[name="data10_1[]"]').on('focus', function () {
    // Quando entrar no campo pela primeira vez no iOS,
    // ele preenche automaticamente com a data atual.
    if (this.dataset.touched === "0") {
        $(this).val("");               // limpa valor inserido pelo iOS
        this.dataset.touched = "1";    // marca como "tocado"
    }
});
//######################################################################################
$('input[name="data10_1[]"]').on('change', function(){
    const dataSelecionada = $(this).val();
    const dataPraca = $('input[name=efetivacao]').val();
    const anoGozo = $('select[name=ano]').val();
    
    if (dataSelecionada && dataPraca) {
      const [ano, mes, dia] = dataSelecionada.split('-').map(Number)
      const [anoI, mesI, diaI] = dataPraca.split('-').map(Number)
      const anoAtual = new Date().getFullYear();
      const anoPeriodo = parseInt(anoGozo) === parseInt(anoAtual) ? parseInt(anoAtual) + 1 : anoAtual      
         //anoAtual = anoAtual + 1;
      // Verifica se a segunda data é posterior
      if(anoPeriodo === ano){
            if (mes < mesI || (mes === mesI && dia <= diaI)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Data incorreta!',
                    text: 'Escolha uma data depois da sua data de praça.',
                });
            $(this).val('')
            return
        }
      }     
    }
});
//######################################################################################
$('input[name="data15_1[]"]').each(function () {
    this.dataset.touched = "0"; // marca como não tocado inicialmente
});

$('input[name="data15_1[]"]').on('focus', function () {
    // Quando entrar no campo pela primeira vez no iOS,
    // ele preenche automaticamente com a data atual.
    if (this.dataset.touched === "0") {
        $(this).val("");               // limpa valor inserido pelo iOS
        this.dataset.touched = "1";    // marca como "tocado"
    }
});
//######################################################################################
$('input[name="data15_1[]"]').on('change',function(){
    const dataSelecionada = $(this).val()
    const dataPraca = $('input[name=efetivacao]').val()
    const anoGozo = $('select[name=ano]').val()

    if(dataSelecionada && dataPraca){
        const [ano, mes, dia] = dataSelecionada.split('-').map(Number)
        const [anoI, mesI, diaI] = dataPraca.split('-').map(Number)
        const anoAtual = new Date().getFullYear();
        const anoPeriodo = parseInt(anoGozo) === parseInt(anoAtual) ? parseInt(anoAtual) + 1 : anoAtual      
         //anoAtual = anoAtual + 1;
      // Verifica se a segunda data é posterior
      if(anoPeriodo === ano){
            if(mes < mesI || (mes === mesI && dia <= diaI)){
                Swal.fire({
                    icon: 'error',
                    title: 'Data inválida!',
                    text: 'Escolha uma data depois da sua data de praça.',
                });
             $(this).val('') // limpa o campo
             return
           }
        }        
    }
})

//######################################################################################
$('#form-cad-plano-ferias').on('submit',function(e) {
    e.preventDefault()
    loading()
        
    const form = new FormData(this)
          form.append('form-cad-plano-ferias',1)

    axios.post(url,form)
         .then(resp =>{console.log(resp.data)
            Swal.close()    
            if(resp.data){
                message('success','Cadastrado com sucesso!')        
                setTimeout(() => {
                    window.location.reload()
                }, 1600);
            }else{
                Swal.fire("Não é permitido DATAS REPETIDAS!")
            }
                       
         })
})



