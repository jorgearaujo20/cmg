const url = 'app/dirtrans/relatorio/controller.php'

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

/* const dataCurrent = new Date()
const ano = dataCurrent.getFullYear()
const mes = dataCurrent.getMonth() + 1
const dia = dataCurrent.getDate() */

/* function listaDadosEvent(){
    const listVeiculo = []
    axios.get(url+`?lista-dados-veiculos`)
         .then(resp =>{//console.log(resp.data)
             resp.data.forEach(function(e){
                listVeiculo.push({title:e.title,start:e.start})
             })
         })
    return listVeiculo
} */

    var today = new Date();
    year = today.getFullYear();
    month = today.getMonth();
    day = today.getDate();

document.addEventListener('DOMContentLoaded', function() {   
    
    axios.get(url+`?lista-dados-veiculos`)
         .then(resp =>{//console.log(resp.data)
              const listVeiculo = resp.data.map(item=>{
                return {
                    title:item.title,
                    start:item.start
                }
              })  

    var calendarEl = document.getElementById('calendar');        
           
    var calendar = new FullCalendar.Calendar(calendarEl, {
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      locale: 'pt-br',
      themeSystem: 'bootstrap5',
      initialDate: new Date(year, month, day, 11, 30),
      navLinks: true, // can click day/week names to navigate views
      selectable: true,
      selectMirror: true,

      select: function(data) {
        axios.get(url+`?busca-relatorio&data=${data.startStr}`)
             .then(resp =>{//console.log(resp.data)
                if(!resp.data.status){
                    message('warning','Nenhum veículo nesse dia')
                }else{
                    $('#listaVeiculoModal').modal('show')
                    $('#lista').html(resp.data.lista)
                }                 
             })
      },

      /* eventClick: function(arg) {
        //console.log(arg)
      }, */

      editable: true,
      dayMaxEvents: true, // allow "more" link when too many events
      events: listVeiculo
    });

    calendar.render();

    })
  });