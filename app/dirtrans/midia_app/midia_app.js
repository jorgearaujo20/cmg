/**
 * Contexto: Mídias do Aplicativo do Motorista - DIRTRANS
 * Biblioteca: Axios + jQuery + SweetAlert2
 */

const url = 'app/dirtrans/midia_app/controller.php';

const MIDIA_LIMITES = {
    imagem: { bytes: 2 * 1024 * 1024,  tipos: ['image/jpeg', 'image/png', 'image/webp'], rotulo: '2MB' },
    video:  { bytes: 20 * 1024 * 1024, tipos: ['video/mp4', 'video/webm'],               rotulo: '20MB' }
};

let filtroAtual = 'todos';
let pesquisaAtual = '';
let objectUrlPreview = null;

/** Toast flutuante */
function message(icon, title, time = 1700) {
    Swal.fire({ icon, title, showConfirmButton: false, timerProgressBar: true, timer: time, position: 'top-end', toast: true });
}

function escapeHtml(texto) {
    return $('<div>').text(texto ?? '').html();
}

function dataBr(iso) {
    if (!iso) return '';
    const [a, m, d] = iso.split('-');
    return `${d}/${m}/${a}`;
}

// =============================================================================
// LISTAGEM
// =============================================================================
async function lista() {
    $('#lista-midias').html(`
        <div class="col-12 text-center" style="padding:40px;">
            <div class="loading"></div>
            <span class="text-muted" style="font-size:12px;font-weight:500;">Carregando mídias...</span>
        </div>`);

    try {
        const { data } = await axios.get(url, { params: { lista: true, pesquisa: pesquisaAtual, filtro: filtroAtual } });
        $('#lista-midias').html(data.lista || '');

        if (data.contagem) {
            $('#stat-total').text(data.contagem.total);
            $('#stat-exibindo').text(data.contagem.exibindo);
            $('#stat-imagem').text(data.contagem.imagem);
            $('#stat-video').text(data.contagem.video);
        }
        if (!data.sucesso && data.erro && !data.lista) {
            message('error', data.erro, 3000);
        }
    } catch (erro) {
        console.error('Falha ao listar mídias:', erro);
        $('#lista-midias').html(`
            <div class="col-12"><div class="midia-vazio text-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <h6>Falha na comunicação com o servidor</h6>
            </div></div>`);
    }
}

$(document).ready(lista);

// Pesquisa com debounce
let timerPesquisa = null;
$('#pesquisa-midia').on('input', function () {
    clearTimeout(timerPesquisa);
    const termo = $(this).val().trim();
    timerPesquisa = setTimeout(() => { pesquisaAtual = termo; lista(); }, 400);
});

// Filtros
$(document).on('click', '.midia-filtro', function () {
    $('.midia-filtro').removeClass('ativo');
    $(this).addClass('ativo');
    filtroAtual = $(this).data('filtro');
    lista();
});

// =============================================================================
// FORMULÁRIO (cadastro / edição)
// =============================================================================
function limparPreview() {
    if (objectUrlPreview) { URL.revokeObjectURL(objectUrlPreview); objectUrlPreview = null; }
    $('#midia-preview').empty();
    $('#midia-dropzone').removeClass('com-arquivo');
}

function renderPreview(src, tipo, nome, tamanhoTexto) {
    const midia = tipo === 'video'
        ? `<video src="${src}" muted autoplay loop playsinline preload="metadata"></video>`
        : `<img src="${src}" alt="">`;

    $('#midia-preview').html(`
        ${midia}
        <div class="dz-info">
            <span class="dz-nome"><i class="fas ${tipo === 'video' ? 'fa-film' : 'fa-image'} mr-1"></i>${escapeHtml(nome)}${tamanhoTexto ? ' · ' + tamanhoTexto : ''}</span>
            <button type="button" class="dz-trocar">Trocar</button>
        </div>`);
    $('#midia-dropzone').addClass('com-arquivo');
}

function formatarTamanho(bytes) {
    return bytes >= 1048576 ? (bytes / 1048576).toFixed(1).replace('.', ',') + ' MB' : Math.round(bytes / 1024) + ' KB';
}

/** Valida o arquivo no cliente (o servidor valida novamente) */
function validarArquivo(file) {
    const tipo = file.type.startsWith('video/') ? 'video' : (file.type.startsWith('image/') ? 'imagem' : null);
    if (!tipo || !MIDIA_LIMITES[tipo].tipos.includes(file.type)) {
        return 'Formato não permitido. Use JPG, PNG, WEBP, MP4 ou WEBM.';
    }
    if (file.size > MIDIA_LIMITES[tipo].bytes) {
        return `${tipo === 'video' ? 'Vídeo' : 'Imagem'} acima do limite de ${MIDIA_LIMITES[tipo].rotulo} (${formatarTamanho(file.size)}).`;
    }
    return null;
}

function aplicarArquivo(file) {
    const erro = validarArquivo(file);
    if (erro) {
        $('#midia-arquivo').val('');
        Swal.fire({ icon: 'warning', title: 'Arquivo inválido', text: erro, confirmButtonColor: '#27ae60' });
        return;
    }
    limparPreview();
    objectUrlPreview = URL.createObjectURL(file);
    renderPreview(objectUrlPreview, file.type.startsWith('video/') ? 'video' : 'imagem', file.name, formatarTamanho(file.size));

    // Sugere o título a partir do nome do arquivo
    if (!$('#midia-titulo').val().trim()) {
        $('#midia-titulo').val(file.name.replace(/\.[^.]+$/, '').replace(/[_-]+/g, ' '));
    }
}

$('#midia-arquivo').on('change', function () {
    if (this.files && this.files[0]) aplicarArquivo(this.files[0]);
});

$(document).on('click', '.dz-trocar', function (e) {
    e.preventDefault();
    e.stopPropagation();
    $('#midia-arquivo').trigger('click');
});

// Clicar na pré-visualização não reabre o seletor (use o botão "Trocar")
$(document).on('click', '#midia-preview video, #midia-preview img', function (e) { e.preventDefault(); });

// Arrastar e soltar
$('#midia-dropzone')
    .on('dragover dragenter', function (e) { e.preventDefault(); $(this).addClass('arrastando'); })
    .on('dragleave dragend drop', function (e) { e.preventDefault(); $(this).removeClass('arrastando'); })
    .on('drop', function (e) {
        const file = e.originalEvent.dataTransfer.files[0];
        if (!file) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        $('#midia-arquivo')[0].files = dt.files;
        aplicarArquivo(file);
    });

function prepararFormulario(modoEdicao) {
    $('#form-midia')[0].reset();
    $('#midia-id').val('');
    $('#midia-ativo').prop('checked', true);
    $('#midia-ordem').val(0);
    limparPreview();
    $('#modalMidiaTitulo').text(modoEdicao ? 'Editar Mídia' : 'Nova Mídia');
    $('#btn-salvar-midia span').text(modoEdicao ? 'Salvar Alterações' : 'Salvar Mídia');
    $('#midia-dica-edicao').toggleClass('d-none', !modoEdicao).toggleClass('d-block', modoEdicao);
}

$('#modalMidia').on('hidden.bs.modal', limparPreview);

// Abrir cadastro
$('#btn-nova-midia').on('click', function () {
    prepararFormulario(false);
    $('#modalMidia').modal('show');
});

// Abrir edição
$(document).on('click', '.btn-editar-midia', async function () {
    const id = $(this).data('id');
    Swal.fire({ title: 'Carregando...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

    try {
        const { data } = await axios.get(url, { params: { detalhe: true, id } });
        if (!data.sucesso) {
            Swal.fire('Atenção', data.erro || 'Não foi possível carregar a mídia.', 'error');
            return;
        }
        const m = data.registro;
        prepararFormulario(true);
        $('#midia-id').val(m.id);
        $('#midia-titulo').val(m.titulo);
        $('#midia-legenda').val(m.legenda || '');
        $('#midia-data-inicio').val(m.data_inicio || '');
        $('#midia-data-fim').val(m.data_fim || '');
        $('#midia-ordem').val(m.ordem);
        $('#midia-ativo').prop('checked', parseInt(m.ativo, 10) === 1);
        renderPreview(m.url, m.tipo, 'Arquivo atual', m.tamanho_f);

        Swal.close();
        $('#modalMidia').modal('show');
    } catch (erro) {
        console.error(erro);
        Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
    }
});

// Salvar (cadastro ou edição)
$('#form-midia').on('submit', async function (e) {
    e.preventDefault();

    const edicao = !!$('#midia-id').val();
    const arquivo = $('#midia-arquivo')[0].files[0];

    if (!edicao && !arquivo) {
        Swal.fire({ icon: 'warning', title: 'Selecione um arquivo', text: 'Escolha uma imagem ou vídeo para continuar.', confirmButtonColor: '#27ae60' });
        return;
    }
    const inicio = $('#midia-data-inicio').val();
    const fim = $('#midia-data-fim').val();
    if (inicio && fim && fim < inicio) {
        Swal.fire({ icon: 'warning', title: 'Período inválido', text: 'A data final não pode ser anterior à data inicial.', confirmButtonColor: '#27ae60' });
        return;
    }

    const formData = new FormData(this);
    formData.append(edicao ? 'atualizar_midia' : 'salvar_midia', true);
    if (!arquivo) formData.delete('arquivo');

    Swal.fire({
        title: edicao ? 'Salvando alterações...' : 'Enviando mídia...',
        html: arquivo ? `
            <div style="background:#e2e8f0;border-radius:50px;height:10px;overflow:hidden;margin-top:10px;">
                <div id="midia-progresso" style="background:#27ae60;height:100%;width:0;transition:width .2s;"></div>
            </div>
            <small id="midia-progresso-txt" class="text-muted d-block mt-2">0%</small>` : '',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => { if (!arquivo) Swal.showLoading(); }
    });

    try {
        const { data } = await axios.post(url, formData, {
            onUploadProgress: (ev) => {
                if (!ev.total) return;
                const pct = Math.round((ev.loaded * 100) / ev.total);
                $('#midia-progresso').css('width', pct + '%');
                $('#midia-progresso-txt').text(pct < 100 ? `${pct}%` : 'Processando...');
            }
        });

        if (data.sucesso) {
            $('#modalMidia').modal('hide');
            message('success', edicao ? 'Mídia atualizada!' : 'Mídia cadastrada!');
            lista();
        } else {
            Swal.fire({ icon: 'error', title: 'Não foi possível salvar', text: data.erro || 'Erro desconhecido.', confirmButtonColor: '#27ae60' });
        }
    } catch (erro) {
        console.error(erro);
        const tamanhoExcedido = erro.response && erro.response.status === 413;
        Swal.fire('Erro', tamanhoExcedido ? 'Arquivo maior que o permitido pelo servidor.' : 'Falha na comunicação com o servidor.', 'error');
    }
});

// =============================================================================
// ATIVAR / DESATIVAR
// =============================================================================
$(document).on('change', '.toggle-ativo-midia', async function () {
    const $chk = $(this);
    const ativo = $chk.is(':checked');
    const payload = new FormData();
    payload.append('alternar_status', true);
    payload.append('id', $chk.data('id'));
    payload.append('ativo', ativo ? 1 : 0);

    try {
        const { data } = await axios.post(url, payload);
        if (data.sucesso) {
            message('success', ativo ? 'Mídia ativada' : 'Mídia desativada');
            lista();
        } else {
            $chk.prop('checked', !ativo);
            message('error', data.erro || 'Falha ao alterar status');
        }
    } catch (erro) {
        $chk.prop('checked', !ativo);
        message('error', 'Falha na comunicação com o servidor');
    }
});

// =============================================================================
// EXCLUIR
// =============================================================================
$(document).on('click', '.btn-excluir-midia', function () {
    const id = $(this).data('id');
    const titulo = $(this).data('titulo');

    Swal.fire({
        title: 'Excluir mídia?',
        html: `A mídia <b>${escapeHtml(titulo)}</b> e seu arquivo serão removidos permanentemente.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: '<i class="fas fa-trash-alt"></i> Sim, excluir',
        cancelButtonText: 'Cancelar'
    }).then(async (r) => {
        if (!r.isConfirmed) return;

        const payload = new FormData();
        payload.append('deletar_midia', true);
        payload.append('id', id);

        try {
            const { data } = await axios.post(url, payload);
            if (data.sucesso) {
                message('success', 'Mídia excluída');
                lista();
            } else {
                Swal.fire('Erro', data.erro || 'Não foi possível excluir.', 'error');
            }
        } catch (erro) {
            Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
        }
    });
});

// =============================================================================
// PRÉ-VISUALIZAÇÃO
// =============================================================================
$(document).on('click', '.btn-preview-midia', async function () {
    const id = $(this).data('id');
    const $palco = $('#vis-midia-palco');
    $palco.find('img, video').remove();
    $('#vis-midia-loading').show();
    $('#vis-midia-titulo, #vis-midia-legenda, #vis-midia-situacao, #vis-midia-periodo, #vis-midia-ordem, #vis-midia-tamanho').text('');
    $('#modalVisualizarMidia').modal('show');

    try {
        const { data } = await axios.get(url, { params: { detalhe: true, id } });
        if (!data.sucesso) {
            $('#modalVisualizarMidia').modal('hide');
            Swal.fire('Atenção', data.erro || 'Mídia não localizada.', 'error');
            return;
        }
        const m = data.registro;
        const $midia = m.tipo === 'video'
            ? $('<video controls autoplay playsinline>').attr('src', m.url)
            : $('<img alt="">').attr('src', m.url);

        $('#vis-midia-loading').hide();
        $palco.append($midia);

        $('#vis-midia-titulo').text(m.titulo);
        $('#vis-midia-legenda').text(m.legenda || '');
        $('#vis-midia-situacao').text(m.situacao);
        $('#vis-midia-periodo').text(
            (m.data_inicio || m.data_fim)
                ? `${m.data_inicio ? dataBr(m.data_inicio) : 'Sempre'} até ${m.data_fim ? dataBr(m.data_fim) : 'sem fim'}`
                : 'Exibição contínua'
        );
        $('#vis-midia-ordem').text(m.ordem);
        $('#vis-midia-tamanho').text(m.tamanho_f);
    } catch (erro) {
        console.error(erro);
        $('#modalVisualizarMidia').modal('hide');
        Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
    }
});

// Para o vídeo ao fechar o preview
$('#modalVisualizarMidia').on('hidden.bs.modal', function () {
    $('#vis-midia-palco video').each(function () { this.pause(); });
    $('#vis-midia-palco').find('img, video').remove();
});
