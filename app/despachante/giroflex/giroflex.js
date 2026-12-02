const url = 'app/despachante/giroflex/controller.php'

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
    axios.get(url+`?lista-giroflex&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)            
            $('#lista-giroflex').html(resp.data)
         })
}

lista()

setupDebouncedSearch('#pesquisa-giroflex', 1000, lista)

//Função que faz uma busca automática de algum input
function setupDebouncedSearch(inputSelector, delay, searchCallback) {
    let debounceTimer; 

    $(inputSelector).on('keyup', function() {
        const inputValue = $(this).val();
        clearTimeout(debounceTimer);

        if (inputValue !== '') {           
         debounceTimer = setTimeout(() => {
                            searchCallback(inputValue); 
                        },delay);
        } else {
            searchCallback('');
        }
    });
}