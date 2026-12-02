
const url = "app/oficina/pecas/controller.php"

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
async function listaPecas(pesquisa = ''){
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

listaPecas()
createDebouncedSearchInput('#pesquisa-peca', 1000, listaPecas);

//Cadastrar Modal de cadastramento das Peças
$('#form-cad-peca').on('submit', async function(e) {
    e.preventDefault();
    
    try {
        loading(); // Feedback visual (Inicia Loader)

        const formData = new FormData(this);
              formData.append('form-cad-peca', 1);

        // Envia os dados e aguarda a resposta
        const response = await axios.post(url, formData);
        const { situacao, mensagem } = response.data;
        console.log(response.data)
        Swal.close();

        if (situacao) {
            // Sucesso: Notifica, limpa o formulário e fecha o modal
            message('success', mensagem || 'Peça cadastrada com sucesso!');
            $(this)[0].reset(); 
            $('#cadastrarPecaModal').modal('hide'); // Ajuste o ID conforme seu HTML            
            // Atualiza a lista automaticamente sem recarregar a página
            listaPecas(); 
        } else {
            // Erro de validação/negócio vindo do PHP
            Swal.fire({
                icon: 'warning',
                title: 'Atenção',
                text: mensagem || 'Não foi possível salvar os dados.'
            });
        }
    } catch (error) {
        // Erro técnico (Conexão, Erro 500, etc)
        Swal.close();
        console.error("Erro ao cadastrar peça:", error);
        Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
    }
});

//Botão abertura do modal de Detalhes da Peça
/**
 * Objeto de estado da Peça (Namespace)
 * Usamos um método 'set' para garantir que o objeto seja atualizado de uma vez.
 */
const DetalhesPeca = {
    id: null,
    nome: null,
    veiculo: null,
    quantidade: null,

    // Atualiza o estado do objeto e pode disparar a abertura do modal
    atualizar(novosDados) {
        // Desestruturação: mapeia as chaves do JSON diretamente para o objeto
        Object.assign(this, novosDados);        
        console.log("Estado atualizado:", this);        
        // Próximo passo lógico: abrir a interface
        this.exibirModal();
    },

    exibirModal() {
        // Lógica para preencher os campos do modal e mostrar
        //$('#modal-detalhes-nome').text(this.nome);
        $('#detalhesPecaModal').modal('show');     
        detalhesDados()   
    }
};

//============================================================
function detalhesDados(){
    $('#nome-peca-detalhe').text(DetalhesPeca.nome)
    $('#quantidade-peca-detalhe').text(DetalhesPeca.quantidade)
    $('#veiculo-peca-detalhe').text(DetalhesPeca.veiculo)
}

// Evento Delegado
$('body').on('click', '.btn-detalhes-peca', function(e) {
    e.preventDefault();    
    // Captura o JSON que preparamos no PHP
    const dados = $(this).data('dados');

    if (dados) {
        DetalhesPeca.atualizar(dados);
    }
});

//Botão de Editar Dados da Peça
$('#btn-editar-peca').on('click',async function(e){
    e.preventDefault()

    $('#editarPecaModal').modal('show')
    $('#editNomePeca').val(DetalhesPeca.nome)
    $('#editQunatidadePeca').val(DetalhesPeca.quantidade)
    $('#editVeiculoPeca').val(DetalhesPeca.veiculo)
})
//===================================================
//Formulário para editar peça
$('#form-edit-peca').on('submit', async function(e) {
    e.preventDefault();
    
    try {
        loading(); // Feedback visual (Inicia Loader)

        const formData = new FormData(this);
              formData.append('form-edit-peca', 1);
              formData.append('id',DetalhesPeca.id)

        // Envia os dados e aguarda a resposta
        const response = await axios.post(url, formData);
        const { situacao, mensagem } = response.data;
        console.log(response.data)
        Swal.close();

        if (situacao) {
            // Sucesso: Notifica, limpa o formulário e fecha o modal
            message('success', mensagem || 'Peça Alterada com sucesso!');
            $(this)[0].reset(); 
            $('#editarPecaModal').modal('hide'); // Ajuste o ID conforme seu HTML   
            $('#detalhesPecaModal').modal('hide');         
            // Atualiza a lista automaticamente sem recarregar a página
            listaPecas()
        } else {
            // Erro de validação/negócio vindo do PHP
            Swal.fire({
                icon: 'warning',
                title: 'Atenção',
                text: mensagem || 'Não foi possível alterar os dados.'
            });
        }
    } catch (error) {
        // Erro técnico (Conexão, Erro 500, etc)
        Swal.close();
        console.error("Erro ao editar peça:", error);
        Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
    }
});

//Botão excluir peça
$('#btn-exluir-peca').on('click', async function(e) {
    e.preventDefault();

    // 1. Confirmação do usuário (Clean UI)
    const result = await Swal.fire({
        title: "Tem certeza?",
        text: "Esta ação não poderá ser revertida!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Sim, excluir!",
        cancelButtonText: "Cancelar"
    });

    // Se o usuário cancelou, interrompemos aqui (Early Return)
    if (!result.isConfirmed) return;

    try {
        loading(); // Feedback visual

        // 2. Requisição de exclusão
        const response = await axios.get(url, {
            params: {
                'excluir-peca': true,
                'id': DetalhesPeca.id
            }
        });

        const { situacao, mensagem } = response.data;

        if (situacao) {
            // 3. Sucesso: Feedback, fecha modal e atualiza lista
            message('success', mensagem || 'Peça excluída com sucesso!');
            $('#detalhesPecaModal').modal('hide'); // Fecha o modal de detalhes
            listaPecas(); // Atualiza a tabela principal automaticamente
        } else {
            // Erro de regra de negócio vindo do PHP
            Swal.fire('Erro', mensagem || 'Não foi possível excluir a peça.', 'error');
        }

    } catch (error) {
        console.error("Erro na exclusão:", error);
        Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
    } finally {
        // Garante que o loader do Swal não fique preso
        if (!result.isConfirmed) Swal.close(); 
    }
});
