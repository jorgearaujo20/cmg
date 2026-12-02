const url = "app/servicos/controller.php"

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

//Função de carregamento de espera
function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}

//Função genérica para consulta 
/**
 * Função Debounce Genérica
 * @param {Function} callback - A função que você quer executar (ex: lista)
 * @param {Number} delay - Tempo de espera em milissegundos
 * @returns {Function}
 */
function createDebouncedSearchInput(inputSelector, delay, searchCallback) {
    let debounceTimer; 
    
    $(inputSelector).on('keyup', function() {
        const inputValue = $(this).val(); 
        
        clearTimeout(debounceTimer);

        if (inputValue !== '') {            
            debounceTimer = setTimeout(() => {
                searchCallback(inputValue); 
            }, delay);
        } else {
                searchCallback('');
        }
    });
}
/* createDebouncedSearchInput('#pesquisa-os', 1000, listaOrdemServico); */

//Lista de peça cadastradas no sistema
async function listaServicos(pesquisa = ''){
    try {
        // 1. Feedback visual imediato
        loading(); 
        // 2. Requisição utilizando Template Strings de forma limpa
        const response = await axios.get(url, {
            params: {
                'lista-pecas': true,
                'pesquisa': pesquisa
            }
        })
        // 3. Desestruturação para clareza
        const { lista } = response.data;
        console.log(response.data)
        // 4. Manipulação do DOM (Apenas o necessário)
        $('#lista-pecas').html(lista);

    } catch (error) {
        console.error("Erro ao listar OS:", error);        
        // Notifica o usuário em caso de falha técnica
        message('error','Erro na chamada da lista')
    } finally {
        // O loader fecha independentemente de ter dado erro ou sucesso
        Swal.close();
    }
}

listaServicos()
createDebouncedSearchInput('#pesquisa-servico', 1000, listaServicos);