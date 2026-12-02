/**
 * Contexto: Fluxo de Controle de Multas - DIRTRANS
 * Padrão: Clean Architecture / Event-Driven UI Client
 * Biblioteca: Axios + jQuery Core + SweetAlert2 (Select Automático sem Avançar)
 */

const url = 'app/dirtrans/multas/controller.php';

// --- INJEÇÃO DE INTERFACE VISUAL PREMIUM (System Design UI/UX) ---
const customSwalStyles = `
    .swal2-popup-modern {
        border-radius: 16px !important;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif !important;
        padding: 30px !important;
        width: 450px !important;
    }
    .swal2-title-modern {
        font-size: 22px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        margin-bottom: 8px !important;
    }
    .swal2-html-container-modern {
        font-size: 14px !important;
        color: #64748b !important;
        margin-bottom: 15px !important;
        text-align: center !important;
    }
    
    /* Customização Avançada para o Select */
    .swal2-select-modern {
        width: 100% !important;
        max-width: 340px !important;
        height: 46px !important;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        padding: 0 12px !important;
        margin: 20px auto !important;
        display: block !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.2s ease !important;
        cursor: pointer !important;
    }
    .swal2-select-modern:focus {
        border-color: #27ae60 !important;
        box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.15) !important;
        outline: none !important;
    }
    
    /* Inputs de Texto e Data */
    .swal2-input-modern {
        height: 44px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 14px !important;
        padding: 0 15px !important;
        box-shadow: none !important;
        transition: all 0.2s ease !important;
        background: #f8fafc !important;
        margin: 15px auto 0 auto !important;
        width: 100% !important;
        max-width: 320px !important;
        display: block !important;
    }
    .swal2-input-modern:focus {
        border-color: #27ae60 !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.15) !important;
    }
    
    .swal2-confirm-modern {
        border-radius: 50px !important;
        padding: 12px 28px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
    }
    .swal2-cancel-modern {
        border-radius: 50px !important;
        padding: 12px 28px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
    }
`;

$('<style>').text(customSwalStyles).appendTo('head');

/**
 * Exibe notificação flutuante toast
 */
function message(icon, title, time = 1500) {
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timerProgressBar: true,
        timer: time,
        position: 'top-end',
        toast: true
    });
}

/**
 * Renderiza indicador de carregamento assíncrono interno na tabela
 */
function loading() {
    $('#lista-multas').html(`
        <tr>
            <td colspan="7" class="text-center" style="padding: 40px;">
                <div class="loading"></div>
                <span class="text-muted" style="font-size:12px; font-weight:500;">Buscando registros sob os critérios selecionados...</span>
            </td>
        </tr>
    `);
}

/**
 * Caso de Uso Principal: Busca e Renderização da Grade de Registros
 */
async function lista(pesquisa = '', criterio = 'geral', data_inicio = '', data_fim = '') {
    loading();

    try {
        const respostaServidor = await axios.get(url, {
            params: {
                'lista': true,
                'pesquisa': pesquisa,
                'criterio': criterio,      
                'data_inicio': data_inicio, 
                'data_fim': data_fim
            }
        });

        $('#lista-multas').html(respostaServidor.data.lista);
        
        if ($.isFunction($.fn.tooltip)) {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }

    } catch (erroConexao) {
        console.error("Falha na sincronização de dados:", erroConexao);
        $('#lista-multas').html(`
            <tr>
                <td colspan="7" class="text-center text-danger" style="padding: 20px; font-weight:600;">
                    <i class="fas fa-exclamation-triangle"></i> Falha na comunicação do filtro com a infraestrutura.
                </td>
            </tr>
        `);
    }
}

$(document).ready(function() {
    lista();
});

/**
 * INTERFACE COMPARTILHADA (UX): Árvore de Decisão Assíncrona via Select Dinâmico
 */
$('#pesquisa-multas').on('click', async function() {
    $(this).blur();

    // Passo 1: Abre o modal contendo o dropdown com gatilho instantâneo (change)
    const { value: filtroSelecionado } = await Swal.fire({
        title: 'Filtro de Consulta',
        text: 'Selecione o indicador de busca para prosseguir:',
        icon: 'question',
        showConfirmButton: false, // Remove o botão de avançar de forma permanente
        showCancelButton: true,
        cancelButtonColor: '#94a3b8',
        cancelButtonText: 'Cancelar',
        input: 'select',
        inputOptions: {
            '': 'Escolha uma opção...',
            'empresa': 'Empresa Autuada',
            'documento': 'Nº do Documento (SEI)',
            'veiculo': 'Veículo ou Placa',
            'setor': 'Setor Interno',
            'condutor': 'Condutor Infrator',
            'datas': 'Intervalo de Datas'
        },
        customClass: {
            popup: 'swal2-popup-modern',
            title: 'swal2-title-modern',
            htmlContainer: 'swal2-html-container-modern',
            input: 'swal2-select-modern',
            cancelButton: 'swal2-cancel-modern'
        },
        // O segredo do gatilho automático: monitora o ciclo de renderização e fecha com o valor
        didOpen: () => {
            const selectElement = Swal.getInput();
            $(selectElement).on('change', function() {
                const valorEscolhido = $(this).val();
                if (valorEscolhido !== '') {
                    Swal.clickConfirm(); // Simula o clique invisível para fechar e avançar o fluxo
                }
            });
        }
    });

    if (!filtroSelecionado) return;

    // Passo 2: Direcionamento imediato e reativo com base no valor retornado
    if (filtroSelecionado === 'datas') {
        const { value: rangeDatas } = await Swal.fire({
            title: 'Filtrar por Período',
            html: `
                <div style="display:flex; flex-direction:column; gap:8px; text-align:left; max-width:280px; margin:0 auto;">
                    <label style="font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.5px;">Data Inicial:</label>
                    <input id="swal-data-inicio" class="swal2-input-modern" type="date" style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.5px;">Data Final:</label>
                    <input id="swal-data-fim" class="swal2-input-modern" type="date">
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#27ae60',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Pesquisar',
            cancelButtonText: 'Voltar',
            focusConfirm: false,
            customClass: {
                popup: 'swal2-popup-modern',
                title: 'swal2-title-modern',
                confirmButton: 'swal2-confirm-modern',
                cancelButton: 'swal2-cancel-modern'
            },
            preConfirm: () => {
                const inicio = document.getElementById('swal-data-inicio').value;
                const fim = document.getElementById('swal-data-fim').value;
                if (!inicio || !fim) {
                    Swal.showValidationMessage('Insira o intervalo completo!');
                }
                return { data_inicio: inicio, data_fim: fim };
            }
        });

        if (rangeDatas) {
            $('#pesquisa-multas').val(`Período: ${rangeDatas.data_inicio} até ${rangeDatas.data_fim}`);
            lista('', 'datas', rangeDatas.data_inicio, rangeDatas.data_fim);
        }

    } else {
        const rotulos = {
            'empresa': 'o nome da Empresa',
            'documento': 'o Número do Documento / SEI',
            'veiculo': 'a Placa ou Modelo',
            'setor': 'o nome do Setor',
            'condutor': 'o nome do Condutor'
        };

        const { value: termoDigitado } = await Swal.fire({
            title: `Buscar por ${filtroSelecionado.charAt(0).toUpperCase() + filtroSelecionado.slice(1)}`,
            input: 'text',
            inputLabel: `Digite ${rotulos[filtroSelecionado]}:`,
            inputPlaceholder: 'Escreva o termo aqui...',
            showCancelButton: true,
            confirmButtonColor: '#27ae60',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Pesquisar',
            cancelButtonText: 'Voltar',
            customClass: {
                popup: 'swal2-popup-modern',
                title: 'swal2-title-modern',
                input: 'swal2-input-modern',
                confirmButton: 'swal2-confirm-modern',
                cancelButton: 'swal2-cancel-modern'
            },
            inputValidator: (value) => {
                if (!value.trim()) return 'Você precisa digitar algo para pesquisar!';
            }
        });

        if (termoDigitado) {
            $('#pesquisa-multas').val(termoDigitado.trim());
            lista(termoDigitado.trim(), filtroSelecionado);
        }
    }
});

/**
 * Delegação de Evento: Gatilho para abertura do modal de cadastro original
 */
$(document).on('click', '#cadastro-multas', function() {
    $('#modalCadMultas').modal('show'); 
});

/**
 * Caso de Uso: Submissão e Higienização de Nova Infração via Ajax/Axios
 */
$('#form-cadastrar-multa').on('submit', async function(evento) {
    evento.preventDefault();
    
    // Serializa todos os campos do formulário de forma automatizada
    const dadosFormulario = new FormData(this);
    dadosFormulario.append('salvar_nova_multa', true);

    // Feedback visual de processamento na camada do cliente
    Swal.fire({
        title: 'Salvando infração...',
        text: 'Gravando dados no livro de registros.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    try {
        const resposta = await axios.post(url, dadosFormulario);

        if (resposta.data.sucesso) {
            // Fecha o modal e limpa o formulário nativo
            $('#modalCadMultas').modal('hide');
            $('#form-cadastrar-multa')[0].reset();

            // Mensagem de sucesso flutuante e recarga limpa da grade (limitada a 20)
            message('success', 'Multa cadastrada com sucesso!');
            lista(); // Recarrega a listagem de forma assíncrona
        } else {
            Swal.fire('Falha na Operação', resposta.data.erro || 'Erro desconhecido.', 'error');
        }
    } catch (erro) {
        console.error("Erro na mutação de salvamento:", erro);
        Swal.fire('Erro Crítico', 'Falha na comunicação com o servidor (HTTP 500).', 'error');
    }
});

/**
 * Filtro de Interface: Máscara simples e higienização para o campo de Valor Monetário
 */
$('#cad-valor-multa').on('input', function() {
    let valor = $(this).val().replace(/\D/g, "");
    valor = (valor / 100).toFixed(2) + "";
    valor = valor.replace(".", ",");
    valor = valor.replace(/(\d)(\d{3},)/g, "$1.$2");
    $(this).val(valor ? "R$ " + valor : "");
});
/**
 * Caso de Uso: Consulta Hidratada de Detalhes da Infração via ID (Gatilho da Tabela)
 */
$(document).on('click', '.btn-visual', async function(evento) {
    evento.preventDefault();
    
    const idRegistro = $(this).data('id');
    if (!idRegistro) return;

    // Dispara a exibição imediata do modal e ativa o estado de loading
    $('#modalVisualizarMultas').modal('show');
    $('#view-modal-content-area').hide();
    $('#loading-view-spinner').show();
    $('#view-id-display').text(`#${idRegistro}`);

    try {
        // Envia requisição assíncrona ao controller de dados
        const resposta = await axios.get(url, {
            params: {
                'detalhe_individual': true,
                'id': idRegistro
            }
        });

        if (resposta.data.sucesso) {
            const multa = resposta.data.registro;

            // Injeta reativamente cada dado de domínio nos campos correspondentes
            $('#view-ord').text(multa.ord || '-');
            $('#view-empresa').text(multa.empresa || '-');
            $('#view-chegada-nai').text(multa.data_chegada_nai_dt || '-');
            $('#view-numero-doc').text(multa.numero_doc || '-');
            $('#view-envio-nai').text(multa.data_envio_nai_dt || '-');
            $('#view-setor').text(multa.setor || '-');
            $('#view-notificacao').text(multa.numero_notificacao || '-');
            $('#view-tipo-infracao').text(multa.tipo_infracao || '-');

            $('#view-btn-excluir').attr('data-id', idRegistro);
            $('#view-btn-editar').attr('data-id', idRegistro);
            
            // Tratamento visual para o valor financeiro
            const valorFormatado = multa.valor ? 'R$ ' + parseFloat(multa.valor).toLocaleString('pt-BR', { minimumFractionDigits: 2 }) : 'R$ 0,00';
            $('#view-valor').text(valorFormatado);
            
            $('#view-data-infracao').text(multa.data_infracao || '-');
            $('#view-placa').text(multa.placa || '-');
            $('#view-modelo').text(multa.modelo || '-');
            $('#view-grad').text(multa.grad || '-');
            $('#view-condutor').text(multa.condutor || '-');
            $('#view-matricula').text(multa.matricula || '-');
            $('#view-prazo-resposta').text(multa.data_prazo_resposta || '-');
            $('#view-retorno-nai').text(multa.data_retorno_nai || '-');
            $('#view-prazo-apresentacao').text(multa.data_prazo_apresentacao_condutor || '-');
            $('#view-solicitou-nip').text(multa.condutor_solicitou_nip || 'Não informado');
            $('#view-pagamento').text(multa.pagamento || 'Em aberto');
            
            $('#view-procedimentos').text(multa.procedimentos || 'Nenhum procedimento registrado.');
            $('#view-procedimentos2').text(multa.procedimentos2 || 'Nenhum procedimento complementar.');
            $('#view-observacao').text(multa.observacao || '');
            $('#view-outros').text(multa.outros || '');

            // Alterna o estado visual revelando a ficha cadastral hidratada
            $('#loading-view-spinner').hide();
            $('#view-modal-content-area').fadeIn(200);
        } else {
            $('#modalVisualizarMultas').modal('hide');
            Swal.fire('Erro no Servidor Umbler', resposta.data.erro || JSON.stringify(resposta.data), 'error');
        }
    } catch (erro) {
        console.error("Falha no barramento de busca individual:", erro);
        $('#modalVisualizarMultas').modal('hide');
        Swal.fire('Erro Crítico', 'Não foi possível ler a ficha deste registro no momento (HTTP 500).', 'error');
    }
});
//Botão de visualizar dentro do modal visualizar
$('body').on('click','.btn-editar-multas',function(){
    let id_multas = $(this).data('id')

    axios.get(url+`?editar-dados-multas&id=${id_multas}`)
         .then(resp =>{//console.log(resp.data)
            $('#editarCategoriaModal').modal('show')
            $('#visualizarCategoriaModal').modal('hide')
            $('#editIdCategoria').val(resp.data.id)
            $('#editNomeCategoria').val(resp.data.nome)
         })
})

/**
 * Caso de Uso: Cancelamento / Exclusão Atômica de Infração com Barreira de Confirmação
 */
$(document).on('click', '#view-btn-excluir', function(evento) {
    evento.preventDefault();
    const idRegistro = $(this).attr('data-id');
    if (!idRegistro) return;

    // Barreira Defensiva de Interface Humana (UX System Design)
    Swal.fire({
        title: 'Excluir Definitivamente?',
        text: `Você está prestes a remover a multa de ID #${idRegistro} do banco físico. Esta operação não pode ser revertida!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: '<i class="fas fa-trash-alt"></i> Sim, Excluir',
        cancelButtonText: 'Cancelar',
        customClass: {
            popup: 'swal2-popup-modern',
            title: 'swal2-title-modern',
            confirmButton: 'swal2-confirm-modern'
        }
    }).then(async (result) => {
        if (result.isConfirmed) {
            
            // Ativa overlay de processamento na rede
            Swal.fire({
                title: 'Expurgando registro...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            try {
                const payload = new FormData();
                payload.append('deletar_multa', true);
                payload.append('id', idRegistro);

                const resposta = await axios.post(url, payload);

                if (resposta.data.sucesso) {
                    $('#modalVisualizarMultas').modal('hide');
                    message('success', 'Registro removido permanentemente.');
                    lista(); // Sincroniza e recarrega a grade em background
                } else {
                    Swal.fire('Falha Crítica', resposta.data.erro || 'O banco rejeitou a exclusão.', 'error');
                }
            } catch (falhaRede) {
                console.error("Erro no barramento de deleção:", falhaRede);
                Swal.fire('Erro 500', 'Não foi possível se comunicar com o servidor de descarte.', 'error');
            }
        }
    });
});

/**
 * Caso de Uso: Transição de Tela e Invocação da Edição de Registro
 */
$(document).on('click', '#view-btn-editar', function(evento) {
    evento.preventDefault();
    const idRegistro = $(this).attr('data-id');
    if (!idRegistro) return;

    // Fecha o modal de visualização atual para liberar espaço
    $('#modalVisualizarMultas').modal('hide');

    // Aguarda o término da animação de saída do modal antigo e invoca o modal especialista de edição
    setTimeout(() => {
        if (typeof abrirModalEditarMulta === "function") {
            abrirModalEditarMulta(idRegistro);
        } else {
            // Fallback caso o script do modal de edição ainda utilize abertura simples por gatilhos de ID
            $('#modalEditarMultas').modal('show');
            // Se o formulário do seu arquivo modals/editar_multas.php possuir um input hidden de id, injete:
            // $('#form-editar-multa input[name="id"]').val(idRegistro);
        }
    }, 300);
});

/**
 * CASO DE USO: Função Especialista para Hidratar e Abrir o Modal de Edição (Invocado pelo botão da Ficha)
 */
async function abrirModalEditarMulta(idRegistro) {
    // Abre indicador flutuante de carregamento antes do Ajax responder
    Swal.fire({
        title: 'Buscando dados...',
        text: 'Carregando ficha de alteração.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    try {
        const resposta = await axios.get(url, {
            params: { 'detalhe_individual': true, 'id': idRegistro }
        });

        if (resposta.data.sucesso) {
            const multa = resposta.data.registro;

            // Função interna utilitária para converter datas do padrão brasileiro "dd/mm/aaaa" para "aaaa-mm-dd" (aceito pelo input date HTML)
            const formatarParaInputDate = (dataBr) => {
                if (!dataBr) return '';
                const partes = dataBr.split('/');
                return partes.length === 3 ? `${partes[2]}-${partes[1]}-${partes[0]}` : '';
            };

            // Hidratação Reativa de todos os inputs do formulário de edição
            $('#edit-id').val(multa.id);
            $('#edit-id-badge').text(`#${multa.id}`);
            $('#edit-ord').val(multa.ord);
            $('#edit-empresa').val(multa.empresa);
            $('#edit-numero-doc').val(multa.numero_doc);
            
            $('#edit-data-chegada').val(formatarParaInputDate(multa.data_chegada_nai_dt));
            $('#edit-data-envio').val(multa.data_envio_nai_dt);
            $('#edit-setor').val(multa.setor);
            $('#edit-notificacao').val(multa.numero_notificacao);
            $('#edit-tipo-infracao').val(multa.tipo_infracao);

            // Formata o valor financeiro do banco para "R$ 130,16" na caixa de texto
            const valorFormatado = multa.valor ? 'R$ ' + parseFloat(multa.valor).toLocaleString('pt-BR', { minimumFractionDigits: 2 }) : '';
            $('#edit-valor').val(valorFormatado);

            $('#edit-data-infracao').val(formatarParaInputDate(multa.data_infracao));
            $('#edit-placa').val(multa.placa);
            $('#edit-modelo').val(multa.modelo);
            $('#edit-grad').val(multa.grad);
            $('#edit-condutor').val(multa.condutor);
            $('#edit-matricula').val(multa.matricula);

            $('#edit-prazo-resposta').val(formatarParaInputDate(multa.data_prazo_resposta));
            $('#edit-retorno-nai').val(formatarParaInputDate(multa.data_retorno_nai));
            $('#edit-prazo-apresentacao').val(formatarParaInputDate(multa.data_prazo_apresentacao_condutor));
            
            $('#edit-solicitou-nip').val(multa.condutor_solicitou_nip || '');
            $('#edit-pagamento').val(multa.pagamento);
            $('#edit-procedimentos').val(multa.procedimentos);
            $('#edit-procedimentos2').val(multa.procedimentos2);
            $('#edit-observacao').val(multa.observacao);
            $('#edit-outros').val(multa.outros);

            // Fecha o loading e ativa o modal de edição hidratado na tela
            Swal.close();
            $('#modalEditarMultas').modal('show');
        } else {
            Swal.fire('Falha do Servidor', resposta.data.erro || 'Erro ao carregar dados.', 'error');
        }
    } catch (erro) {
        console.error("Falha no barramento de edição:", erro);
        Swal.fire('Erro Crítico', 'Não foi possível contatar o servidor (HTTP 500).', 'error');
    }
}

/**
 * CASO DE USO: Submissão do Formulário de Edição (Update Mutation Trigger)
 */
$('#form-editar-multa').on('submit', async function(evento) {
    evento.preventDefault();

    const dadosFormulario = new FormData(this);
    dadosFormulario.append('atualizar_multa', true);

    Swal.fire({
        title: 'Atualizando registro...',
        text: 'Salvando modificações no banco de dados.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    try {
        const resposta = await axios.post(url, dadosFormulario);

        if (resposta.data.sucesso) {
            $('#modalEditarMultas').modal('hide');
            message('success', 'Infração atualizada com sucesso!');
            lista(); // Recarrega instantaneamente a grade
        } else {
            Swal.fire('Erro na Validação', resposta.data.erro || 'Ocorreu um erro ao gravar.', 'error');
        }
    } catch (erro) {
        console.error("Falha na execução da mutation de atualização:", erro);
        Swal.fire('Erro 500', 'Falha fatal na comunicação com a rota de destino.', 'error');
    }
});

// Vincula a máscara monetária ao campo de edição de valor também
$('#edit-valor').on('input', function() {
    let valor = $(this).val().replace(/\D/g, "");
    valor = (valor / 100).toFixed(2) + "";
    valor = valor.replace(".", ",");
    valor = valor.replace(/(\d)(\d{3},)/g, "$1.$2");
    $(this).val(valor ? "R$ " + valor : "");
});