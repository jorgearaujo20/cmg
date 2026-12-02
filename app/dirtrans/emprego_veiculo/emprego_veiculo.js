const url = 'app/dirtrans/emprego_veiculo/controller.php'

// Função de mensagem para operações do sistema
function message(icon, title, time = 1500) {
    Swal.fire({
        icon: icon,
        title: title,
        showConfirmButton: false,
        timerProgressBar: true,
        timer: time
    });
}

// Carregamento loading...
function loading() {
    Swal.fire({
        title: 'Aguarde!!!',
        showConfirmButton: false,
        html: `<div class="loading"></div>`
    });
}

// Função chamada da lista tela principal
function lista(pesquisa = '') {
    loading()
    axios.get(url + `?lista&pesquisa=${pesquisa}`)
        .then(resp => { //console.log(resp.data)  
            Swal.close()
            $('#lista').html(resp.data.lista)
        })
}

lista()

let time = null

// Input de pesquisar as missões
$('#pesquisa').keyup(function() {
    let nome = $(this).val()

    clearTimeout(time)

    if (nome != '') {
        time = setTimeout(() => {
            lista(nome)
        }, 1000);
    } else {
        lista()
    }
})

// =========================================================
// INÍCIO DO CÓDIGO DO PAINEL DE FROTAS (KPI)
// =========================================================

function buscarPicoFrotaPorPeriodo() {
    let dataInicio = $('#filtro_data_inicio').val();
    let dataFim = $('#filtro_data_fim').val();

    // Validação usando a sua própria função de mensagem (SweetAlert)
    if (!dataInicio || !dataFim) {
        message('warning', 'Selecione a Data Inicial e a Data Final!', 2500);
        return;
    }

    if (dataInicio > dataFim) {
        message('error', 'A Data Inicial não pode ser maior que a Final!', 2500);
        return;
    }

    let $card = $('#kpi-pico-frota');

    // Oculta o resultado e mostra o loader nativo do cardzinho para não travar a tela inteira com o Swal
    $card.find('.kpi-resultado').hide();
    $card.find('.loader').fadeIn(200);

    $.ajax({
        // IMPORTANTE: Ajuste o caminho abaixo para onde o seu backend do painel foi salvo
        url: url, 
        type: 'GET',
        data: {
            data_inicio: dataInicio,
            data_fim: dataFim
        },
        dataType: 'json',
        success: function(response) {
            $card.find('.loader').hide();

            if (response.status === 'sucesso') {
                $('#total-veiculos').text(response.quantidade);
                $('#dia-pico').text(response.dia);
                $card.find('.kpi-resultado').fadeIn(400);
            } else {
                message('error', response.mensagem, 3000);
            }
        },
        error: function(xhr, status, error) {
            $card.find('.loader').hide();
            message('error', 'Falha ao comunicar com o servidor.', 3000);
            console.error("Erro AJAX:", error);
        }
    });
}

$(document).ready(function() {
    // Escuta o clique no botão de pesquisa de datas (ícone da lupa)
    $('#btn-buscar-pico').on('click', function() {
        buscarPicoFrotaPorPeriodo();
    });
});