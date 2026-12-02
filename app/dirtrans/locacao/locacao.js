const url = 'app/dirtrans/locacao/controller.php'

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

//Icon de loading
    function loading(){
    Swal.fire({
        title: 'Aguarde!!!',
        showConfirmButton: false,
        html: `<div class="loading"></div>`
    });
    }

    //Função chamada da lista tela principal
    /**
     * Busca a lista de veículos via API.
     * @param {string} pesquisa - Termo para filtro (opcional)
     * @param {string} dataInicio - Data inicial do filtro (opcional)
     * @param {string} dataTermino - Data final do filtro (opcional)
     */
    function listarVeiculos(pesquisa = '', dataInicio = '', dataTermino = '') {
        loading(); // Inicia feedback visual

        // Criamos um objeto de parâmetros para facilitar a manutenção
        const params = {
            'lista-veiculos': true,
            'pesquisa': pesquisa,
            'data_inicio': dataInicio,
            'data_termino': dataTermino
        };

        // O Axios lida melhor com objetos no campo 'params', montando a URL sozinho
        axios.get(url, { params })
            .then(response => {//console.log(response.data)
                // Desestruturação para deixar o código mais limpo
                const  lista  = response.data;//console.log(lista)                    
                $('#lista-veiculo').html(lista);
            })
            .catch(error => {
                console.error("Erro ao carregar lista:", error);
                message('error', 'Falha ao carregar a lista de veículos.');
            })
            .finally(() => {
                Swal.close(); // Fecha o loading independente de sucesso ou erro
            });
    }

    // Chamada inicial
    listarVeiculos();

//Modal sweetAlert pesquisar
    $('#btn-pesquisa-periodo').on('click', async function() {
        const { value: filtros } = await Swal.fire({
            title: "FILTRAR VEÍCULOS",
            html: `
                <div class="mb-3 text-left">
                    <label class="form-label">Placa ou Modelo:</label>
                    <input type="text" class="form-control" id="swal-pesquisa" placeholder="Ex: ABC1234 ou Gol">
                </div>
                <div class="mb-3 text-left">
                    <label class="form-label">Data Início:</label>
                    <input type="date" class="form-control" id="swal-data-inicio">
                </div>
                <div class="mb-3 text-left">
                    <label class="form-label">Data Término:</label>
                    <input type="date" class="form-control" id="swal-data-termino">
                </div>
            `,
            footer: '<span class="text-warning"><i class="fas fa-info-circle"></i> Pesquise por PLACA ou MODELO, ou por intevalo de DATA</span>',
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Pesquisar',
            cancelButtonText: 'Cancelar',
            preConfirm: () => {
                return {
                    termo: document.getElementById("swal-pesquisa").value,
                    inicio: document.getElementById("swal-data-inicio").value,
                    fim: document.getElementById("swal-data-termino").value
                };
            }
        });

        // Se o usuário confirmou e não apenas fechou o modal
        if (filtros) {
            const { termo, inicio, fim } = filtros;

            $('#btn-imprimir-locacao')
                .data('pesquisa', termo)
                .data('inicio', inicio)
                .data('fim', fim);

            listarVeiculos(termo, inicio, fim);
        }
    });

    //Botão de impressão da página de pesquisa dos veículos locados
    $('#btn-imprimir-locacao').on('click', function() {
        // Recupera os dados salvos anteriormente
        const pesquisa = $(this).data('pesquisa') || '';
        const inicio   = $(this).data('inicio') || '';
        const fim      = $(this).data('fim') || '';

        // Se você quiser impedir a impressão sem filtros (opcional)
        if (!inicio && !fim && !pesquisa) {
            Swal.fire("Ops!", "Faça uma pesquisa antes de imprimir.", "warning");
            return;
        }

        // Constrói a URL para o PHP de impressão
        const url = `app/dirtrans/locacao/impressao/imprimir_locacao.php?pesquisa=${pesquisa}&data_inicio=${inicio}&data_termino=${fim}`;

        // Abre a janela de impressão elegante
        const win = window.open(url, '_blank', 'width=1000,height=800');
    });