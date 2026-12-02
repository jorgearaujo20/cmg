const url = 'app/dirtrans/locadora/controller.php'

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
    loading()
    axios.get(url+`?lista&pesquisa=${pesquisa}`)
         .then(resp =>{//console.log(resp.data)  
            Swal.close()
            $('#lista').html(resp.data.lista)
         })
}

lista()

let time = null

//input de pesquisar as missões
$('#pesquisa').keyup(function(){
    let nome = $(this).val()    
    clearTimeout(time)

    if(nome != ''){
        time = setTimeout(() => {
          lista(nome)
      }, 1000);      
    }else{
      lista()
    }  
})

//Botão de visualização dos detalhes patrimonio
// Botão de visualização dos detalhes e contratos da locadora
$('body').on('click', '.btn-visual', function() {
    let id_locadora = $(this).data('id');
    let $listaDados = $('#lista-dados');
    
    // Indicador de carregamento enquanto o Axios trabalha
    $listaDados.html(`
        <div class="text-center py-4 text-muted">
            <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
            <p class="mb-0 font-weight-bold" style="font-size: 0.85rem;">Sincronizando dados...</p>
        </div>
    `);
    
    $('#visualizarModal').modal('show');

    // Consumo limpo da API (O Backend agora devolve JSON puro)
    axios.get(url + `?visualizar-dados&id=${id_locadora}`)
         .then(resp => {
            let detalhes = resp.data.locadora;
            let valores_contrato = resp.data.valores_contrato;

            // Construção da UI orientada a alta densidade de dados
            let html = `
                <div class="bg-white p-3 rounded shadow-sm border mb-4" style="border-color: #e5e7eb !important;">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <span class="text-uppercase text-muted font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Nome da Locadora</span>
                        <span class="text-dark font-weight-bold" style="font-size: 0.95rem;">${detalhes.nome}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pb-1">
                        <span class="text-uppercase text-muted font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">N° Contrato</span>
                        <span class="badge badge-primary font-weight-bold px-2 py-1">${detalhes.numero_contrato}</span>
                    </div>
                </div>
            `;

            if (valores_contrato && valores_contrato.length > 0) {
                html += `<h6 class="text-uppercase text-muted font-weight-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">Precificação por Período</h6>`;
                
                valores_contrato.forEach(item => {
                    html += `
                        <div class="bg-white border rounded shadow-sm mb-2 transition-hover" style="border-color: #e5e7eb !important;">
                            <div class="p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.65rem;">Intervalo (Dias)</small>
                                    <span class="text-dark font-weight-bold"><i class="far fa-calendar-alt text-secondary mr-1"></i> ${item.de} a ${item.ate}</span>
                                </div>
                                <div class="text-right">
                                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.65rem;">Valor da Diária</small>
                                    <span class="text-success font-weight-bold" style="font-size: 1.05rem;">R$ ${item.valor}</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                html += `
                    <div class="alert alert-light text-center border text-muted py-3" style="border-radius: 8px;">
                        <i class="fas fa-info-circle mr-1"></i> Nenhum intervalo de valor cadastrado para este contrato.
                    </div>
                `;
            }

            // Injeção de botões de ação isolados na parte inferior
            html += `
                <div class="d-flex justify-content-end mt-4 pt-3 border-top" style="gap: 10px;">
                    <button class="btn btn-logistics-outline text-warning btn-editar shadow-sm d-flex align-items-center" data-id="${detalhes.id}" data-toggle="tooltip" title="Alterar parâmetros da Locadora">
                        <i class="fas fa-pencil-alt mr-2"></i> Editar Ativo
                    </button>
                    <button class="btn btn-logistics-outline text-danger btn-deletar shadow-sm d-flex align-items-center" data-id="${detalhes.id}" data-toggle="tooltip" title="Excluir contrato e Locadora">
                        <i class="fas fa-trash-alt mr-2"></i> Excluir Contrato
                    </button>
                </div>
            `;

            $listaDados.html(html);
            $('[data-toggle="tooltip"]').tooltip();
         })
         .catch(err => {
            $listaDados.html(`
                <div class="alert alert-danger border-0 shadow-sm text-center">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                    Falha de conexão. Não foi possível recuperar os dados.
                </div>
            `);
         });
});

//Abrindo modal de cadastramento
$('#cadastro').click(function(){
    $('#cadastrarModal').modal('show')
})

//Botão de visualizar dentro do modal visualizar
$('body').on('click','.btn-editar',function(){
    let id = $(this).data('id')

    axios.get(url+`?editar-dados&id=${id}`)
         .then(resp =>{console.log(resp.data)
            $('#editarModal').modal('show')
            $('#visualizarModal').modal('hide')
            $('#editLocadoraId').val(resp.data.lista.id)
            $('#editNomeLocadora').val(resp.data.lista.nome)
            $('#editNumeroContrato').val(resp.data.lista.numero_contrato)
            resp.data.itens.forEach(function(item){
              $('#editar_intervalo').prepend(`
                  <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-row">
                      <div class="form-group col-md-3">
                          <input type="text" class="form-control" name="de[${item.id}]" value="${item.de}">
                      </div>
                      <div class="form-group col-md-3">
                          <input type="text" class="form-control" name="ate[${item.id}]" value="${item.ate}">
                      </div>
                      <div class="form-group col-md-4">
                          <input type="text" class="form-control" name="valor[${item.id}]" value="${item.valor}">
                      </div>
                    </div>
                  </div>
                `)
            })
         })
})

//Botão de excluir dentro do modal visualizar
$('body').on('click','.btn-deletar',function(){
    let id = $(this).data('id')  

            Swal.fire({
                title: "Tem certeza que deseja EXCLUIR?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "SIM, Convicto!"
              }).then((result) => {
                if (result.isConfirmed) {
                    axios.get(url+`?excluir-dados&id=${id}`)
                         .then(resp =>{//console.log(resp.data)
                            $('#visualizarModal').modal('hide')
                            message('success','Excluido com sucesso')
                            lista()
                        })
                }
              });
})

//Formulário de cadastramento da patrimonio do veículo
$('#form-cadastro').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-cadastro',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Cadastrado com sucesso')
            $(this)[0].reset()
            $('#cadastrarModal').modal('hide')
            lista()            
         })
})

//Formulário de editamento da patrimonio do veículo
$('#form-editar').submit(function(e){
    e.preventDefault()

    const form = new FormData(this)
          form.append('form-editar',1)

    axios.post(url,form)
         .then(resp =>{//console.log(resp.data)
            message('success','Editado com sucesso')
            $('#editarModal').modal('hide')
            setTimeout(() => {
              window.location.reload()
            }, 1800);
         })
})

//Selecionando o tipo de locação do veículo
$('select[name="tipo_locacao"]').on('change',function(){
  let valor = $(this).val()
    if(valor == 2){
      $('#adicionar_intervalo').removeClass('d-none')
    }else{
      $('#adicionar_intervalo').addClass('d-none')
    }
})

//Adicionando mais intervalos de dias com valores
$('.add_intervalo').on('click',function(e){
  e.preventDefault()
  $('#adicionar_intervalo').prepend(`
        <div class="col-xs-12 col-sm-12 col-md-12">
          <div class="form-row">
            <div class="form-group col-md-3">
                <input type="text" class="form-control" name="de[]" placeholder="De">
            </div>
            <div class="form-group col-md-3">
                <input type="text" class="form-control" name="ate[]" placeholder="Até">
            </div>
            <div class="form-group col-md-4">
                <input type="text" class="form-control" name="valor[]" placeholder="Valor dos dias">
            </div>
            <div class="form-group col-md-2">
                <button class="btn btn-danger remove_intervalo" data-toggle="tooltip" data-placement="top" title="Remover mais Intervalos."><i class="fas fa-trash"></i></button>
            </div>
          </div>
        </div>
    `)
})

//Removendo os itens de intervalos
$('body').on('click','.remove_intervalo',function(e){
  e.preventDefault()
  let row_item = $(this).parent().parent()
  $(row_item).remove()
})

//views car details
// Exibição dos detalhes de veículos da frota locada
$('body').on('click', '.btn-veiculo', function() {
    let id_locadora = $(this).data('id');
    let $tbodyDados = $('#details-car-leased');
    
    // Indicador de carregamento enquanto o Axios trabalha (Skeleton View)
    $tbodyDados.html(`
        <tr>
            <td colspan="7" class="text-center py-5 text-muted">
                <i class="fas fa-spinner fa-spin fa-2x mb-3"></i>
                <p class="mb-0 font-weight-bold" style="font-size: 0.85rem;">Mapeando ativos em campo...</p>
            </td>
        </tr>
    `);
    
    $('#detailsCarModal').modal('show');

    // Consumo da API: O backend agora é limpo e devolve JSON puro
    axios.get(url + `?veiculos-locadora&id=${id_locadora}`)
         .then(resp => {
             let dados = resp.data;
             let ativos = dados.ativos_locados;
             let html = '';

             // Tratamento de saída (Sem veículos)
             if (!ativos || ativos.length === 0) {
                 html = `
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-truck-slash fa-2x mb-2 text-light"></i><br>
                            Nenhum veículo alocado para este contrato no momento.
                        </td>
                    </tr>`;
             } else {
                 // Construção da UI orientada a componentes a partir do JSON
                 ativos.forEach(ativo => {
                     let valor_dias = ativo.dias_faturados ? ativo.dias_faturados : '-';
                     let valor_custo = ativo.custo_formatado ? `<span class="text-success font-weight-bold">R$ ${ativo.custo_formatado}</span>` : '-';
                     let data_out = ativo.data_saida_formatada ? ativo.data_saida_formatada : '<span class="badge badge-warning">Em Operação</span>';

                     html += `
                         <tr>
                             <td>
                                 <span class="font-weight-bold text-dark">${ativo.placa}</span>
                                 <small class="text-muted d-block text-uppercase">${ativo.modelo}</small>
                             </td>
                             <td>${ativo.nome_locadora}</td>
                             <td><span class="badge badge-primary px-2 py-1">${ativo.numero_contrato}</span></td>
                             <td>${ativo.data_entrada_formatada || '-'}</td>
                             <td>${data_out}</td>
                             <td class="text-center font-weight-bold">${valor_dias}</td>
                             <td>${valor_custo}</td>
                         </tr>
                     `;
                 });

                 // Linha de fechamento de faturamento da frota
                 html += `
                     <tr style="background-color: var(--logistics-dark, #0a0a0a); color: #ffffff;">
                         <th colspan="6" class="text-right text-uppercase font-weight-bold" style="font-size: 0.85rem; letter-spacing: 0.05em; vertical-align: middle;">
                             Custo Total Consolidado
                         </th>
                         <td class="font-weight-bold text-success" style="font-size: 1.15rem;">
                             R$ ${dados.total_faturamento_formatado}
                         </td>
                     </tr>
                 `;
             }

             $tbodyDados.html(html);
         })
         .catch(err => {
             $tbodyDados.html(`
                 <tr>
                     <td colspan="7" class="text-center py-4 text-danger">
                         <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                         Falha na sincronização dos dados da frota. Tente novamente.
                     </td>
                 </tr>
             `);
         });
});

//function de list general table
function listTable(data1 = '',data2 = ''){
  loading()

  axios.get(url+`?modal-views-general&data1=${data1}&data2=${data2}`)
       .then(resp =>{console.log(resp.data)
         Swal.close()
         $('#viewsGeneralCarModal').modal('show')
         $('#footer-views-general').html(resp.data)
       })
}

//show modal views general table
$('#views-general').on('click',function(){
  listTable()
})

//Choose date for search list general table
$('#inputData2').on('change',function(){
  let data1 = $('#inputData1').val()
  let data2 = $(this).val()

  listTable(data1,data2)
})