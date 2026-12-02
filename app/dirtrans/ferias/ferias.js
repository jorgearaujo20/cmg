const url = 'app/dirtrans/ferias/controller.php'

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
//--------------------------------------------
function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}

//#######################################################
function listaFerias(){
    loading()

    axios.get(url+`?lista-plano-ferias`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            if(resp.data.status){                
                $('#btn-cad-plano-ferias').addClass('d-none')
            }else{
                $('#btn-cad-plano-ferias').removeClass('d-none')
            } 
            $('#lista-plano-ferias').html(resp.data.lista)  
            if(resp.data.dados.success){
                $('#conflito-data-ferias').html(resp.data.dados.html)
                $('#lista-data-repetidas').removeClass('d-none')
            }else{
                $('#lista-data-repetidas').addClass('d-none')
            }                     
         })
}



//#################################################################
//#################################################################
    
    $(document).ready(function() {

    listaFerias()

    var $modalCadFerias = $('#cadPlanoFeriasMissaoModal');

    /**
     * Oculta todos os títulos de seção e containers de datas e limpa os valores dos inputs de data
     */
    function ocultarTodosPeriodosFerias() {
        $modalCadFerias.find('#1opcao, #2opcao, #3opcao, #1periodo, #2periodo, #3periodo').addClass('d-none');
        $modalCadFerias.find('.bloco-datas-ferias').addClass('d-none');
        $modalCadFerias.find('.input-data-inicio-ferias').val('').prop('required', false);
        $modalCadFerias.find('.input-data-fim-preview').val('');
    }

    /**
     * Calcula a data final somando (dias - 1) à data de início (formato YYYY-MM-DD)
     * e retorna formatada no padrão brasileiro DD/MM/AAAA
     */
    function calcularDataFinalFormatada(dataInicioIso, quantidadeDias) {
        if (!dataInicioIso || !quantidadeDias) {
            return '';
        }

        var partes = dataInicioIso.split('-');
        if (partes.length !== 3) {
            return '';
        }

        var ano = parseInt(partes[0], 10);
        var mes = parseInt(partes[1], 10) - 1;
        var dia = parseInt(partes[2], 10);

        var dataObj = new Date(ano, mes, dia);
        if (isNaN(dataObj.getTime())) {
            return '';
        }

        dataObj.setDate(dataObj.getDate() + (parseInt(quantidadeDias, 10) - 1));

        var diaFim = String(dataObj.getDate()).padStart(2, '0');
        var mesFim = String(dataObj.getMonth() + 1).padStart(2, '0');
        var anoFim = dataObj.getFullYear();

        return diaFim + '/' + mesFim + '/' + anoFim;
    }

    /**
     * Considera a data "completa" somente quando o ano já tem 4 dígitos reais.
     * Evita calcular a data final enquanto o usuário ainda digita o ano (0002, 0020, 0202...).
     */
    function dataInicioCompleta(dataIso) {
        if (!dataIso || !/^\d{4}-\d{2}-\d{2}$/.test(dataIso)) {
            return false;
        }
        return parseInt(dataIso.substring(0, 4), 10) >= 1900;
    }

    /**
     * Exibe os blocos de datas correspondentes à quantidade de dias selecionada
     */
    function exibirCamposDataPorQuantidadeDias(valorDias) {
        ocultarTodosPeriodosFerias();

        if (valorDias === '10') {
            $modalCadFerias.find('#1periodo, #2periodo, #3periodo').removeClass('d-none');
            $modalCadFerias.find('#cad-periodo-10-plano-ferias-1, #cad-periodo-10-plano-ferias-2, #cad-periodo-10-plano-ferias-3')
                        .removeClass('d-none')
                        .find('.input-data-inicio-ferias').prop('required', true);

        } else if (valorDias === '15') {
            $modalCadFerias.find('#1periodo, #2periodo').removeClass('d-none');
            $modalCadFerias.find('#cad-periodo-15-plano-ferias-1, #cad-periodo-15-plano-ferias-2')
                        .removeClass('d-none')
                        .find('.input-data-inicio-ferias').prop('required', true);

        } else if (valorDias === '20_10') {
            $modalCadFerias.find('#1periodo, #2periodo').removeClass('d-none');
            $modalCadFerias.find('#cad-periodo-20-plano-ferias-1, #cad-periodo-20-plano-ferias-2')
                        .removeClass('d-none')
                        .find('.input-data-inicio-ferias').prop('required', true);

        } else if (valorDias === '30') {
            $modalCadFerias.find('#1opcao, #2opcao, #3opcao').removeClass('d-none');
            $modalCadFerias.find('#cad-periodo-30-plano-ferias-1, #cad-periodo-30-plano-ferias-2, #cad-periodo-30-plano-ferias-3')
                        .removeClass('d-none')
                        .find('.input-data-inicio-ferias').prop('required', true);
        }
    }

    /**
     * 1. Regra de seleção de Setor de Serviço:
     * - Setores 1, 2, 3 ou 4: Só mostra e habilita 30 dias.
     * - Setores 5, 6 ou 7: Mostra e habilita todas as opções (10+10+10, 15+15, 20+10 e 30 dias).
     */
    $modalCadFerias.on('change', 'select[name="setor"]', function() {
        var setorEscolhido = parseInt($(this).val(), 10) || 0;

        var $chip10   = $modalCadFerias.find('#chip-wrapper-10');
        var $chip15   = $modalCadFerias.find('#chip-wrapper-15');
        var $chip2010 = $modalCadFerias.find('#chip-wrapper-20-10');
        var $chip30   = $modalCadFerias.find('#chip-wrapper-30');

        var $radio10   = $modalCadFerias.find('#cadInlineradio1');
        var $radio15   = $modalCadFerias.find('#cadInlineradio2');
        var $radio2010 = $modalCadFerias.find('#cadInlineradio4');
        var $radio30   = $modalCadFerias.find('#cadInlineradio3');

        $modalCadFerias.find('input[name="qtn_dias"]').prop('checked', false).prop('disabled', true);
        ocultarTodosPeriodosFerias();

        if (setorEscolhido >= 1 && setorEscolhido <= 4) {
            $chip10.removeClass('d-none');
            $chip15.removeClass('d-none');
            $chip2010.removeClass('d-none');
            $chip30.removeClass('d-none');

            $radio10.prop('disabled', false);
            $radio15.prop('disabled', false);
            $radio2010.prop('disabled', false);
            $radio30.prop('disabled', false);

        } else if (setorEscolhido >= 5 && setorEscolhido <= 7) {
            $chip10.removeClass('d-none');
            $chip15.removeClass('d-none');
            $chip2010.removeClass('d-none');
            $chip30.removeClass('d-none');

            $radio10.prop('disabled', false);
            $radio15.prop('disabled', false);
            $radio2010.prop('disabled', false);
            $radio30.prop('disabled', false);

        } else {
            $chip10.removeClass('d-none');
            $chip15.removeClass('d-none');
            $chip2010.removeClass('d-none');
            $chip30.removeClass('d-none');
        }
    });

    /**
     * 2. Regra de escolha da Quantidade de Dias:
     * Exibe os respectivos inputs de Data de Início conforme a opção escolhida
     */
    $modalCadFerias.on('change', 'input[name="qtn_dias"]', function() {
        var valorEscolhido = $(this).val();
        exibirCamposDataPorQuantidadeDias(valorEscolhido);
    });

    /**
     * 3. Cálculo automático da Data Final ao lado ao escolher a Data de Início
     */
    $modalCadFerias.on('change', '.input-data-inicio-ferias', function() {
        var $inputInicio = $(this);
        var dataInicioVal = $inputInicio.val();
        var diasParcela = $inputInicio.data('dias');
        var $inputFim = $inputInicio.closest('.form-row').find('.input-data-fim-preview');

        if (!dataInicioCompleta(dataInicioVal)) {
            $inputFim.val('');
            return;
        }

        $inputFim.val(calcularDataFinalFormatada(dataInicioVal, diasParcela));
    });

    /**
     * Atualiza a pré-visualização da Data Final enquanto digita
     */
    $modalCadFerias.on('input', '.input-data-inicio-ferias', function() {
        var dataInicioVal = $(this).val();
        var diasParcela = $(this).data('dias');
        var $inputFim = $(this).closest('.form-row').find('.input-data-fim-preview');

        if (dataInicioCompleta(dataInicioVal)) {
            $inputFim.val(calcularDataFinalFormatada(dataInicioVal, diasParcela));
        } else {
            $inputFim.val('');
        }
    });

    /**
     * Resetar o estado do formulário quando o modal for fechado
     */
    $modalCadFerias.on('hidden.bs.modal', function() {
        var $form = $modalCadFerias.find('#form-cad-plano-ferias');
        if ($form.length > 0) {
            $form[0].reset();
        }
        $modalCadFerias.find('.input-data-inicio-ferias').removeAttr('min').removeAttr('max');
        $modalCadFerias.find('select[name="setor"]').val('0').trigger('change');
    });

});

//##################################################################
//##################################################################

// Configurações
    const CONFIG = {
        modalId: '#visualPlanoFeriasMissaoModal',
        apiBaseUrl: '/api/ferias',
        endpoints: {
            aprovar: '/aprovar',
            excluir: '/excluir'
        }
    };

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

/* // ============== FUNÇÕES UTILITÁRIAS ==============    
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
    } */
   // Formata 'YYYY-MM-DD' -> 'DD/MM/YYYY'
    function formatarData(dataString) {
        if (!dataString) return '';
        const [ano, mes, dia] = dataString.split('-');
        return `${dia}/${mes}/${ano}`;
    }
    // Soma (dias - 1) à data inicial, contando o próprio dia de início.
    // Ex.: 10 dias a partir de 2026-10-01 -> 2026-10-10
    function calcularDataFinal(dataString, dias) {
        if (!dataString || !dias) return '';
        const [ano, mes, dia] = dataString.split('-').map(Number);
        const dt = new Date(ano, mes - 1, dia);      // local, evita problema de timezone
        dt.setDate(dt.getDate() + (Number(dias) - 1));

        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }
    // Extrai os períodos do formato "[data1],[data2],..." e devolve
    // para cada item: data inicial, data final, versões formatadas e dias.
    function extrairPeriodos(periodoString, dias) {
        if (!periodoString) return [];

        const periodos = periodoString.match(/\[(.*?)\]/g);
        if (!periodos) return [];

        const diasParcela = parseInt(dias, 10) || 0;

        return periodos.map((p, index) => {
            const dataInicial = p.replace(/[\[\]]/g, '').trim();
            const dataFinal   = calcularDataFinal(dataInicial, diasParcela);

            return {
                id:             index + 1,
                data:           dataInicial,                 // 'YYYY-MM-DD' (início, para uso no BD)
                dataFinal:      dataFinal,                   // 'YYYY-MM-DD' (fim, para uso no BD)
                formatada:      formatarData(dataInicial),   // 'DD/MM/YYYY' (início, para exibição)
                formatadaFinal: formatarData(dataFinal),     // 'DD/MM/YYYY' (fim, para exibição)
                dias:           diasParcela,                 // ex.: 10, 15, 20, 30
                aprovado:       false
            };
        });
    }
//=============================================================
function extrairPeriodosAprovados(periodoAprovadoString) {
    if (!periodoAprovadoString) return [];
    return periodoAprovadoString.split(',').map(data => data.trim());
}

// ============== FUNÇÕES DE RENDERIZAÇÃO ==============
    
function renderizarPeriodosModal(dados) {
    const periodos = extrairPeriodos(dados.periodo, dados.dias);
    const periodosAprovados = extrairPeriodosAprovados(dados.periodo_aprovado);

    const $tbody = $('#modal-periodos-body');
    $tbody.empty();

    // Reinicia a seleção a cada abertura do modal; os já aprovados são adicionados no loop abaixo
    estado.periodosSelecionados = [];

    if (periodos.length === 0) {
        $tbody.html(`
            <tr>
                <td colspan="5" class="text-center text-muted py-3">
                    <i class="fas fa-calendar-times"></i> Nenhum período definido
                </td>
            </tr>
        `);
        return;
    }

    // Normaliza a modalidade (ex: "20_10", "20-10", "10" ou número 20)
    const modalidadeStr = String(dados.dias || '').replace('-', '_');

    periodos.forEach((periodo, index) => {
        const estaAprovado = periodosAprovados.includes(periodo.data);
        const statusTexto  = estaAprovado ? 'Aprovado' : 'Pendente';
        const statusClasse = estaAprovado ? 'bg-success' : 'bg-secondary';
        const checked      = estaAprovado ? 'checked' : '';
        const disabled     = estaAprovado ? 'disabled' : '';

        // Período já aprovado (vem marcado) entra na seleção, para não ser apagado ao salvar
        if (estaAprovado && !estado.periodosSelecionados.some(p => p.id === periodo.id)) {
            estado.periodosSelecionados.push({ id: periodo.id, value: periodo.data });
        }

        // Define os dias esperados com base na modalidade e na posição da parcela
        let diasEsperados = periodo.dias || 30;
        
        if (modalidadeStr === '20_10') {
            diasEsperados = (index === 0) ? 20 : 10;
        } else if (modalidadeStr === '15') {
            diasEsperados = 15;
        } else if (modalidadeStr === '10') {
            diasEsperados = 10;
        } else if (modalidadeStr === '30') {
            diasEsperados = 30;
        } else if (periodos.length === 2 && periodo.dias === 20) {
            // Fallback de segurança: se a modalidade não vier como string, 
            // mas houver 2 períodos e o backend mandou 20, a segunda parcela é 10.
            diasEsperados = (index === 0) ? 20 : 10;
        }

        // Calcula a data final (início + dias - 1)
        let dataFinalCalculada = periodo.formatadaFinal;
        if (periodo.formatada) {
            const partes = periodo.formatada.split('/');
            if (partes.length === 3) {
                const d = new Date(parseInt(partes[2], 10), parseInt(partes[1], 10) - 1, parseInt(partes[0], 10));
                d.setDate(d.getDate() + (diasEsperados - 1));
                
                const diaFim = String(d.getDate()).padStart(2, '0');
                const mesFim = String(d.getMonth() + 1).padStart(2, '0');
                const anoFim = d.getFullYear();
                dataFinalCalculada = `${diaFim}/${mesFim}/${anoFim}`;
            }
        }

        const $tr = $(`
            <tr class="periodo-modal-item" id="modal-periodo-${periodo.id}">
                <td class="align-middle">${index + 1}ª Opção</td>
                <td class="align-middle">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <i class="fas fa-calendar-alt text-info"></i>
                        <span class="fw-semibold">${periodo.formatada}</span>
                        <i class="fas fa-arrow-right text-muted"></i>
                        <span class="fw-semibold">${dataFinalCalculada}</span>
                        <span class="badge bg-info text-dark ms-1">
                            ${diasEsperados} dia${diasEsperados > 1 ? 's' : ''}
                        </span>
                    </div>
                </td>
                <td class="align-middle">
                    <span class="badge ${statusClasse} status-badge-modal">${statusTexto}</span>
                </td>
                <td class="text-center align-middle">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input periodo-checkbox-modal"
                               id="modal-checkbox-${periodo.id}"
                               data-id="${periodo.id}"
                               data-data="${periodo.data}"
                               data-value="${estaAprovado ? periodo.data : null}"
                               ${checked}>
                        <label class="custom-control-label" for="modal-checkbox-${periodo.id}"></label>
                    </div>
                </td>
                <td class="text-center align-middle">
                    <a href="#" class="btn-editar-periodo"
                            data-id="${periodo.id}"
                            data-original-date="${periodo.data}"
                            title="Editar data" ${disabled}>
                        <i class="fas fa-pencil-alt text-warning"></i>
                    </a>
                </td>
            </tr>
        `);

        $tbody.append($tr);
    });

    atualizarContadorModal();
}
    
//=======================================================================
    $('body').on('click','.btn-editar-periodo',async function(){
        const id_data_periodo = $(this).data('id')
        const id_plano_ferias = estado.dadosAtuais.id
        
        const { value: data } = await Swal.fire({
            title: "Data Desejada",
             html: `
                    <div class="form-group col-12">
                        <input type="date" class="form-control" id="nova-data">
                    </div>
                `,
                 preConfirm: () => {
                     const novaDataInput = document.getElementById('nova-data').value;
                        return novaDataInput
                }
            });
            if (data) {
               axios.get(url+`?alterar-data-periodo-ferias&id_plano_ferias=${id_plano_ferias}&id_data_periodo=${id_data_periodo}&data_nova=${data}`)
                    .then(resp =>{console.log(resp.data)
                        message('success','Data alterada!')
                        carregarDadosModal(resp.data)
                    })
            }
    })
//=======================================================================
    function carregarDadosModal(dados) {
        // Salvar dados no estado
        estado.dadosAtuais = dados;
        const anoSeguinte = parseInt(dados.ano) + 1;
        // Dados principais
        // Sigla (Graduação) e Nome Completo do militar
        let graduacao = dados.graduacao ? dados.graduacao : '';
        let nomeCompleto = dados.nome_completo ? dados.nome_completo : '';
        let identificacaoMilitar = (graduacao ? graduacao + ' - ' : '') + nomeCompleto;

        $('#modal-periodo-display').text(`${dados.ano}/${anoSeguinte}` || 'N/A');
        $('#modal-dias-display').text(`${dados.dias || '0'} dias`);
        $('#modal-efetivado-display').text(formatarData(dados.efetivado) || 'N/A');
        $('#modal-servidor-nome-display').text(identificacaoMilitar);
        
        // Setor
        const setorNome = SETORES[dados.setor] || `Setor ${dados.setor}`;
        $('#modal-setor-display').html(`
            <span class="badge bg-warning text-dark">${setorNome}</span>
        `);
        $('#setor-efetivo').html(`
            <span class="badge bg-primary px-3 py-2 text-uppercase font-weight-bold">
                <i class="bi bi-person-badge mr-1"></i> ${setorNome}
            </span>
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
//===================================================================
    function limparSelecoesModal() {
        // Usar SweetAlert para confirmação
                    Swal.fire({
                        title: "Deseja limpar todas as seleções?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "SIM!"
                        }).then((result) => {
                        if (result.isConfirmed) {
                            $('.periodo-checkbox-modal').prop('checked', false);
                            $('.periodo-modal-item').removeClass('table-primary');
                            estado.periodosSelecionados = [];
                            atualizarContadorModal();
                        }
                    });
    }

    // ============== FUNÇÕES DE AÇÃO ==============
    
    function aprovarPeriodosModal() {
        if (estado.periodosSelecionados.length === 0) {
                Swal.fire("Selecione pelo menos um período para aprovar.")
            return;
        }        
        // Criar lista formatada dos períodos selecionados
        const listaPeriodos = estado.periodosSelecionados.map(p => 
            `${formatarData(p.value)} (${p.id}ª Opção)`
        ).join('<br>');
        
                Swal.fire({
                    title: "Confirmar Aprovação?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "SIM"
                    }).then((result) => {
                    if (result.isConfirmed) {
                        // Preparar dados para envio
                        const dadosEnvio = {
                            periodos: estado.periodosSelecionados,
                            dadosGerais: estado.dadosAtuais
                        };
                        loading()

                        const form = new FormData()
                              form.append('adicionar-opcao-selecionada',1)
                              form.append('dados',JSON.stringify(dadosEnvio))

                        axios.post(url,form)    
                             .then(resp =>{console.log(resp.data)
                                Swal.close()
                                message('success','Aprovação registrada!')
                                setTimeout(() => {
                                    window.location.reload()
                                }, 1600);
                             })
                    }
                });
    }

//----------------------------------------------------------------------
    function excluirDadosModal() {
        loading()
                Swal.fire({
                    title: "Você está prestes a excluir todos os dados desta solicitação de férias. Deseja realmente continuar?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "SIM"
                    }).then((result) => {
                    if (result.isConfirmed) {
                        // Preparar dados para envio
                        const dadosExclusao = {
                                id: estado.dadosAtuais.id || 0
                            };
                        axios.get(url+`?excluir-planos-ferias&id=${estado.dadosAtuais.id}`)
                             .then(resp =>{console.log(resp.data)
                                Swal.close()
                                message('success','Excluído com sucesso!')
                                setTimeout(() => {
                                    window.location.reload()
                                }, 1600);
                             })
                    }
                });
    }

// Listener de clique para carregar os detalhes do plano de férias
$('body').on('click', '.btn-detalhes-plano-ferias', function() {
    let id_plano_ferias = $(this).data('id');
    loading();

    axios.get(url + `?detalhes-plano-ferias&id=${id_plano_ferias}`)
         .then(resp => {
             console.log(resp.data);
             Swal.close();
             $('#visualPlanoFeriasMissaoModal').modal('show');
             carregarDadosModal(resp.data);
         })
         .catch(error => {
             Swal.close();
             console.error('Erro ao consultar detalhes do plano de férias:', error);
             Swal.fire({
                 icon: 'error',
                 title: 'Erro!',
                 text: 'Não foi possível carregar os detalhes do planejamento selecionado.'
             });
         });
});

//------------------------------------------------------------------
$('body').on('change','.periodo-checkbox-modal',function(){
    const $this = $(this);
    const id = $this.data('id');
    const isChecked = $this.is(':checked');

    // checked → Aprovado / bg-success e value = data do período
    // unchecked → Pendente / bg-secondary e value = null
    const statusClasse = isChecked ? 'bg-success' : 'bg-secondary';
    const statusTexto  = isChecked ? 'Aprovado' : 'Pendente';
    const value        = isChecked ? String($this.attr('data-data')) : null;

    $this.attr('data-value', value).data('value', value);
    $(`#modal-periodo-${id} .status-badge-modal`)
        .removeClass('bg-success bg-secondary')
        .addClass(statusClasse)
        .text(statusTexto);

    const periodo = { id, value };

        if (isChecked) {
            if (!estado.periodosSelecionados.some(p => p.id === id)) {
                estado.periodosSelecionados.push(periodo);
            }
            $(`#modal-periodo-${id}`).addClass('table-primary');
        } else {
            estado.periodosSelecionados = estado.periodosSelecionados.filter(p => p.id !== id);
            $(`#modal-periodo-${id}`).removeClass('table-primary');
        }
            
        atualizarContadorModal();
})

//-----------------------------------------------------------------
// Botão aprovar
    $('#btn-aprovar-selecionados').on('click',function(e){
        e.preventDefault()
        aprovarPeriodosModal()
    })       
// Botão excluir
    $('#modal-btn-excluir-tudo').on('click',function(e){
        e.preventDefault()
        excluirDadosModal()
    }) 
// Botão limpar
    $('#modal-btn-limpar').on('click',function(e){
        e.preventDefault()
        limparSelecoesModal()
    }) 
//######################################################
$('body').on('click','.btn-del-planos-ferias',function(){
    let id_plano_ferias = $(this).data('id')
    Swal.fire({
            title: "Tem certeza que deseja EXCLUIR?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "SIM!"
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.get(url+`?excluir-planos-ferias&id=${id_plano_ferias}`)
                         .then(resp =>{console.log(resp.data)
                            message('success','Excluído com sucesso!')
                            setTimeout(() => {
                                window.location.reload()
                            }, 1600);
                         })
                }
            });
})

//######################################################
$('body').on('click','.btn-aprovar-planos-ferias',function(){
    let id_plano_ferias = $(this).data('id')
    Swal.fire({
            title: "Tem certeza que deseja ACEITAR?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "SIM!"
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.get(url+`?aprovar-planos-ferias&id=${id_plano_ferias}`)
                         .then(resp =>{console.log(resp.data)
                            message('success','Aprovado com sucesso!')
                            setTimeout(() => {
                                window.location.reload()
                            }, 1600);
                         })
                }
            });
})

//#######################################################
/* $('#btn-cad-plano-ferias').on('click',function(){
    //$('#cadPlanoFeriasMissaoModal').modal('show')
}) */

// Evento de clique para buscar o militar/funcionário antes de abrir o modal de cadastro
$('#btn-cad-plano-ferias').on('click', function() {
    var timeoutBuscaEfetivo = null;

    Swal.fire({
        title: 'Selecionar Militar / Funcionário',
        html: `
            <div style="text-align: left; font-family: Arial, sans-serif; font-size: 14px;">
                <label for="swal-input-pesquisa-efetivo" style="font-weight: 600; color: #333; margin-bottom: 6px; display: block;">
                    Pesquisar por Nome ou Matrícula:
                </label>
                <div style="position: relative; margin-bottom: 12px;">
                    <input type="text" 
                           id="swal-input-pesquisa-efetivo" 
                           placeholder="Digite o nome ou matrícula..." 
                           autocomplete="off"
                           style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; box-sizing: border-box; outline: none;">
                </div>
                <div id="swal-status-pesquisa" style="font-size: 12px; color: #6c757d; margin-bottom: 8px;">
                    Digite ao menos 2 caracteres para buscar na Diretoria de Transportes.
                </div>
                <div id="swal-lista-resultados-efetivo" 
                     style="max-height: 240px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 6px; background: #fff; display: none;">
                </div>
            </div>
        `,
        showConfirmButton: false,
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        cancelButtonColor: '#6c757d',
        allowOutsideClick: false,
        didOpen: function() {
            var $popup = $(Swal.getPopup());
            var $inputPesquisa = $popup.find('#swal-input-pesquisa-efetivo');
            var $statusPesquisa = $popup.find('#swal-status-pesquisa');
            var $listaResultados = $popup.find('#swal-lista-resultados-efetivo');

            $inputPesquisa.trigger('focus');

            // Função interna para buscar no backend via Axios
            function executarPesquisaEfetivo(termoDigitado) {
                $statusPesquisa.html('<i class="fa fa-spinner fa-spin"></i> Buscando efetivo...');

                axios.get(url + `?pesquisar-efetivo-ferias&termo=${encodeURIComponent(termoDigitado)}`)
                    .then(function(resp) {
                        var resposta = resp.data;
                        $listaResultados.empty();

                        if (!resposta || resposta.success === false || !Array.isArray(resposta.efetivos) || resposta.efetivos.length === 0) {
                            $statusPesquisa.text('Nenhum militar encontrado com esse nome ou matrícula.');
                            $listaResultados.hide();
                            return;
                        }

                        $statusPesquisa.text(`Encontrado(s) ${resposta.efetivos.length} registro(s). Clique para selecionar:`);
                        $listaResultados.show();

                        $.each(resposta.efetivos, function(index, servidor) {
                            var itemHtml = `
                                <a href="#" 
                                   class="swal-item-selecionar-efetivo" 
                                   data-id="${servidor.id}" 
                                   data-sigla="${servidor.sigla}" 
                                   data-nome="${servidor.nome}" 
                                   data-code="${servidor.code}"
                                   style="display: flex; justify-content: space-between; align-items: center; padding: 10px 12px; border-bottom: 1px solid #f1f3f5; text-decoration: none; color: #212529; transition: background 0.15s ease;">
                                    <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; padding-right: 10px;">
                                        <strong style="color: #0056b3;">${servidor.sigla}</strong> - <span>${servidor.nome}</span>
                                    </div>
                                    <span style="background: #e9ecef; color: #495057; font-size: 11px; font-weight: 600; padding: 3px 7px; border-radius: 4px; flex-shrink: 0;">
                                        Mat: ${servidor.code}
                                    </span>
                                </a>
                            `;
                            $listaResultados.append(itemHtml);
                        });
                    })
                    .catch(function(erro) {
                        console.error('Erro na pesquisa de efetivo:', erro);
                        $statusPesquisa.html('<span style="color: #dc3545;">Erro ao consultar o banco de dados.</span>');
                        $listaResultados.hide();
                    });
            }

            // Evento de digitação com debounce para otimizar requisições
            $inputPesquisa.on('input', function() {
                var termo = $.trim($(this).val());

                if (timeoutBuscaEfetivo) {
                    clearTimeout(timeoutBuscaEfetivo);
                }

                if (termo.length < 2) {
                    $listaResultados.empty().hide();
                    $statusPesquisa.text('Digite ao menos 2 caracteres para buscar na Diretoria de Transportes.');
                    return;
                }

                timeoutBuscaEfetivo = setTimeout(function() {
                    executarPesquisaEfetivo(termo);
                }, 300);
            });

            // Efeito visual hover nos itens da lista (inline para não depender de CSS externo)
            $listaResultados.on('mouseenter', '.swal-item-selecionar-efetivo', function() {
                $(this).css('background-color', '#f8f9fa');
            }).on('mouseleave', '.swal-item-selecionar-efetivo', function() {
                $(this).css('background-color', '#ffffff');
            });

            // Evento de seleção de um usuário da lista
            $listaResultados.on('click', '.swal-item-selecionar-efetivo', function(e) {
                e.preventDefault();

                var idEfetivoSelecionado = $(this).data('id');
                var siglaEfetivo = $(this).data('sigla');
                var nomeEfetivo = $(this).data('nome');
                var matriculaEfetivo = $(this).data('code');
                var descricaoCompleta = `${siglaEfetivo} - ${nomeEfetivo}`;

                // Fecha o modal SweetAlert
                Swal.close();

                // Insere o id do efetivo dentro do modal de cadastro (#cadPlanoFeriasMissaoModal)
                var $modalCadastro = $('#cadPlanoFeriasMissaoModal');

                // Garante o preenchimento tanto se o input hidden/select já existir quanto se precisar injetá-lo no form
                if ($modalCadastro.find('input[name="id_efetivo"]').length > 0) {
                    $modalCadastro.find('input[name="id_efetivo"]').val(idEfetivoSelecionado);
                } else if ($modalCadastro.find('#id_efetivo').length > 0) {
                    $modalCadastro.find('#id_efetivo').val(idEfetivoSelecionado);
                } else {
                    $modalCadastro.find('form').prepend(`<input type="hidden" name="id_efetivo" id="id_efetivo" value="${idEfetivoSelecionado}">`);
                }

                // Também popula o atributo data-id-efetivo no próprio modal para fácil leitura em scripts de salvamento
                $modalCadastro.attr('data-id-efetivo', idEfetivoSelecionado);
                $modalCadastro.data('id-efetivo', idEfetivoSelecionado);

                // Exibe visualmente o nome e graduação do militar selecionado no topo do modal de cadastro
                if ($modalCadastro.find('#badge-efetivo-selecionado-ferias').length === 0) {
                    $modalCadastro.find('.modal-body').prepend(`
                        <div id="badge-efetivo-selecionado-ferias" class="alert alert-primary d-flex justify-content-between align-items-center py-2 px-3 mb-3">
                            <div>
                                <small class="text-uppercase font-weight-bold d-block">Militar Selecionado:</small>
                                <strong id="texto-efetivo-selecionado-ferias">${descricaoCompleta}</strong>
                            </div>
                            <span class="badge badge-light border text-dark" id="matricula-efetivo-selecionado-ferias">Mat: ${matriculaEfetivo}</span>
                        </div>
                    `);
                } else {
                    $modalCadastro.find('#texto-efetivo-selecionado-ferias').text(descricaoCompleta);
                    $modalCadastro.find('#matricula-efetivo-selecionado-ferias').text('Mat: ' + matriculaEfetivo);
                }

                // Abre o modal de cadastro do plano de férias
                $modalCadastro.modal('show');
            });
        }
    });
});

//------------------------------------------------------
$('select[name=setor]').on('change',function(){
    let value = parseInt($(this).val())
    
    if(value >= 1 && value <= 4){
        $('#cadInlineradio1').prop('disabled',true)
        $('#cadInlineradio2').prop('disabled',true)
        $('#cadInlineradio3').prop('disabled',false).prop('required',true)
    }else{
        $('#cadInlineradio1').prop('disabled',false)
        $('#cadInlineradio2').prop('disabled',false)
        $('#cadInlineradio3').prop('disabled',false)
    }
})
//------------------------------------------------------
//######################################################################################


//######################################################################################
$('#form-cad-plano-ferias').on('submit',function(e) {
    e.preventDefault()
    loading()
        
    const form = new FormData(this)
          form.append('form-cad-plano-ferias',1)

    axios.post(url,form)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#cadPlanoFeriasMissaoModal').modal('hide')
            listaFerias()            
         })
})

//#######################################################################################
$('#btn-excel-plano-ferias').on('click',async function(){
     const { value: anoPeriodo } = await Swal.fire({
                title: "SELECIONE ANO PERÍODO",
                input: "select",
                inputOptions: {
                    2024: "2024/2025",
                    2025: "2025/2026",
                    2026: "2026/2027"
                },
                inputPlaceholder: "SELECIONE",
                showCancelButton: true,
            });
            if (anoPeriodo) {
                window.location.href = `app/dirtrans/ferias/excel/dados_completo_ferias.php?ano=${anoPeriodo}`
            }
})
//##########################################################################################
/* $('#btn-print-plano-ferias').on('click',function(){
    loading()

    axios.get(url+`?dados-print-pdf`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            window.open(`app/dirtrans/ferias/impressao/gerar_pdf_plano_ferias.php`,'_blank','popup')
         })
}) */

$('#btn-print-plano-ferias').on('click', function() {
    Swal.fire({
        title: 'Filtrar Plano de Férias',
        html: `
            <div style="text-align: left; font-size: 14px; margin-bottom: 15px;">
                <label style="font-weight: 600; margin-bottom: 8px; display: block;">Selecione o tipo de filtro:</label>
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                        <input type="radio" name="swal_tipo_filtro" value="exercicio" checked id="radio_tipo_exercicio"> Exercício
                    </label>
                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                        <input type="radio" name="swal_tipo_filtro" value="ano" id="radio_tipo_ano"> Ano das Férias
                    </label>
                </div>

                <div id="container-select-exercicio" style="margin-bottom: 10px;">
                    <label for="swal_select_exercicio" style="display: block; margin-bottom: 5px; font-weight: 500;">Exercício:</label>
                    <select id="swal_select_exercicio" class="swal2-select" style="width: 100%; margin: 0; box-sizing: border-box; display: block;">
                        <option value="">Selecione o exercício...</option>
                        <option value="2023/2024">2023/2024</option>
                        <option value="2024/2025">2024/2025</option>
                        <option value="2025/2026">2025/2026</option>
                        <option value="2026/2027">2026/2027</option>
                    </select>
                </div>

                <div id="container-select-ano" style="display: none; margin-bottom: 10px;">
                    <label for="swal_select_ano" style="display: block; margin-bottom: 5px; font-weight: 500;">Ano:</label>
                    <select id="swal_select_ano" class="swal2-select" style="width: 100%; margin: 0; box-sizing: border-box; display: block;">
                        <option value="">Selecione o ano...</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                        <option value="2027">2027</option>
                    </select>
                </div>
            </div>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Gerar Relatório',
        cancelButtonText: 'Cancelar',
        didOpen: function() {
            var $popup = $(Swal.getPopup());
            var $containerExercicio = $popup.find('#container-select-exercicio');
            var $containerAno = $popup.find('#container-select-ano');
            var $selectExercicio = $popup.find('#swal_select_exercicio');
            var $selectAno = $popup.find('#swal_select_ano');

            $popup.find('input[name="swal_tipo_filtro"]').on('change', function() {
                var tipoSelecionado = $(this).val();

                if (tipoSelecionado === 'exercicio') {
                    $containerExercicio.show();
                    $containerAno.hide();
                    $selectAno.val('');
                } else if (tipoSelecionado === 'ano') {
                    $containerAno.show();
                    $containerExercicio.hide();
                    $selectExercicio.val('');
                }
            });
        },
        preConfirm: function() {
            var $popup = $(Swal.getPopup());
            var tipoSelecionado = $popup.find('input[name="swal_tipo_filtro"]:checked').val();
            var valorFinal = '';

            if (tipoSelecionado === 'exercicio') {
                valorFinal = $popup.find('#swal_select_exercicio').val();
                if (!valorFinal) {
                    Swal.showValidationMessage('Por favor, selecione um Exercício válido.');
                    return false;
                }
            } else if (tipoSelecionado === 'ano') {
                valorFinal = $popup.find('#swal_select_ano').val();
                if (!valorFinal) {
                    Swal.showValidationMessage('Por favor, selecione um Ano válido.');
                    return false;
                }
            } else {
                Swal.showValidationMessage('Selecione uma opção de filtro.');
                return false;
            }

            return {
                tipo: tipoSelecionado,
                valor: valorFinal
            };
        }
    }).then(function(resultadoModal) {
        if (resultadoModal.isConfirmed && resultadoModal.value) {
            loading();

            var tipoFiltro = encodeURIComponent(resultadoModal.value.tipo);
            var valorFiltro = encodeURIComponent(resultadoModal.value.valor);

            axios.get(url + `?dados-print-pdf&tipo_filtro=${tipoFiltro}&valor_filtro=${valorFiltro}`)
                .then(function(resp) {console.log(resp.data);
                    Swal.close();
                    window.open(`app/dirtrans/ferias/impressao/gerar_pdf_plano_ferias.php?tipo_filtro=${tipoFiltro}&valor_filtro=${valorFiltro}`, '_blank', 'popup');
                })
                .catch(function(error) {
                    Swal.close();
                    console.error('Falha ao obter os dados para impressão:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: 'Ocorreu um problema ao carregar os dados para impressão.'
                    });
                });
        }
    });
});


//#################################################################
// PESQUISA DINÂMICA DE FÉRIAS POR EFETIVO (matrícula ou nome)
//#################################################################
$(function () {
    const $input     = $('#input-pesquisa-ferias');
    const $resultado = $('#resultado-pesquisa-ferias');
    const $spinner   = $('#spinner-pesquisa-ferias');
    const $limpar    = $('#btn-limpar-pesquisa-ferias');
    let timerDebounce = null;
    let sequenciaRequisicao = 0;

    const escaparHtml = (txt) => String(txt ?? '').replace(/[&<>"']/g, c => (
        { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
    ));

    // Destaca o termo pesquisado no texto (já escapado)
    const destacarTermo = (texto, termo) => {
        const seguro = escaparHtml(texto);
        if (!termo) return seguro;
        const termoRegex = escaparHtml(termo).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return seguro.replace(new RegExp(`(${termoRegex})`, 'gi'), '<span class="mark-pesquisa">$1</span>');
    };

    const isoParaBr = (iso) => { const [a, m, d] = iso.split('-'); return `${d}/${m}/${a}`; };

    const somarDias = (iso, dias) => {
        const [a, m, d] = iso.split('-').map(Number);
        const dt = new Date(a, m - 1, d);
        dt.setDate(dt.getDate() + (Number(dias) || 1) - 1);
        return `${String(dt.getDate()).padStart(2, '0')}/${String(dt.getMonth() + 1).padStart(2, '0')}/${dt.getFullYear()}`;
    };

    const extrairDatas = (str) => (String(str || '').match(/\d{4}-\d{2}-\d{2}/g) || []);

    function renderizarPlano(plano) {
        const aprovado  = plano.aprovacao === 1;
        const aprovadas = extrairDatas(plano.periodo_aprovado);
        const datas     = extrairDatas(plano.periodo);

        const chips = datas.length
            ? datas.map(dt => {
                  const ok = aprovadas.includes(dt);
                  return `<span class="ferias-periodo-chip ${ok ? 'aprovado' : ''}">
                              ${ok ? '<i class="fa fa-check mr-1"></i>' : '<i class="far fa-calendar mr-1"></i>'}
                              ${isoParaBr(dt)} a ${somarDias(dt, plano.dias)}
                          </span>`;
              }).join('')
            : '<span class="text-muted small">Sem períodos informados</span>';

        const badgeStatus = aprovado
            ? '<span class="badge badge-success"><i class="fa fa-check mr-1"></i>Aprovado</span>'
            : '<span class="badge badge-warning text-dark"><i class="fa fa-clock mr-1"></i>Pendente</span>';

        return `
            <div class="ferias-plano-item btn-detalhes-plano-ferias" data-id="${plano.id}" title="Clique para ver os detalhes">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="mb-1">
                        <span class="badge badge-light border text-dark font-weight-bold mr-1">Exercício ${plano.ano}/${plano.ano + 1}</span>
                        <span class="badge badge-light border text-secondary mr-1">${plano.dias} dias</span>
                        <span class="small text-muted">${escaparHtml(plano.setor)}</span>
                    </div>
                    ${badgeStatus}
                </div>
                <div>${chips}</div>
            </div>`;
    }

    function renderizarResultados(efetivos, termo) {
        if (!efetivos.length) {
            $resultado.html(`
                <div class="text-center text-muted py-4 border rounded-lg bg-light">
                    <i class="fa fa-user-slash fa-2x mb-2 d-block"></i>
                    Nenhum efetivo com férias encontrado para "<strong>${escaparHtml(termo)}</strong>".
                </div>`).removeClass('d-none');
            return;
        }

        const html = efetivos.map(ef => {
            const inicial = escaparHtml((ef.nome || '?').trim().charAt(0).toUpperCase());
            const qtd = ef.ferias.length;
            return `
                <div class="ferias-efetivo-card">
                    <div class="ferias-efetivo-header">
                        <div class="ferias-efetivo-avatar">${inicial}</div>
                        <div class="flex-grow-1 text-truncate">
                            <p class="ferias-efetivo-nome text-truncate">${escaparHtml(ef.sigla)} - ${destacarTermo(ef.nome, termo)}</p>
                            <span class="ferias-efetivo-sub">Matrícula: ${destacarTermo(ef.matricula, termo)}</span>
                        </div>
                        <span class="badge badge-primary">${qtd} ${qtd === 1 ? 'plano' : 'planos'}</span>
                    </div>
                    ${ef.ferias.map(renderizarPlano).join('')}
                </div>`;
        }).join('');

        $resultado.html(`
            <div class="small text-muted mb-2">${efetivos.length} efetivo(s) encontrado(s)</div>
            ${html}`).removeClass('d-none');
    }

    function limparPesquisa() {
        clearTimeout(timerDebounce);
        sequenciaRequisicao++;
        $input.val('');
        $resultado.addClass('d-none').empty();
        $spinner.addClass('d-none');
        $limpar.addClass('d-none');
        $('#lista-plano-ferias').removeClass('d-none');
    }

    function pesquisar(termo) {
        const minhaSequencia = ++sequenciaRequisicao;
        $spinner.removeClass('d-none');

        axios.get(url + `?pesquisar-ferias-efetivo&termo=${encodeURIComponent(termo)}`)
            .then(resp => {
                if (minhaSequencia !== sequenciaRequisicao) return; // ignora respostas antigas
                renderizarResultados(resp.data.efetivos || [], termo);
                $('#lista-plano-ferias').addClass('d-none');
            })
            .catch(err => {
                if (minhaSequencia !== sequenciaRequisicao) return;
                console.error('Erro na pesquisa de férias:', err);
                $resultado.html('<div class="alert alert-danger mb-0">Não foi possível realizar a pesquisa.</div>').removeClass('d-none');
            })
            .finally(() => {
                if (minhaSequencia === sequenciaRequisicao) $spinner.addClass('d-none');
            });
    }

    $input.on('input', function () {
        const termo = $(this).val().trim();
        clearTimeout(timerDebounce);
        $limpar.toggleClass('d-none', termo.length === 0);

        if (termo.length < 2) {
            sequenciaRequisicao++;
            $spinner.addClass('d-none');
            $resultado.addClass('d-none').empty();
            $('#lista-plano-ferias').removeClass('d-none');
            return;
        }

        timerDebounce = setTimeout(() => pesquisar(termo), 350);
    });

    $input.on('keydown', function (e) {
        if (e.key === 'Escape') limparPesquisa();
    });

    $limpar.on('click', function () {
        limparPesquisa();
        $input.trigger('focus');
    });
});
