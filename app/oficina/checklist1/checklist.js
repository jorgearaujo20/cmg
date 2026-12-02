const url = 'app/oficina/checklist/controller.php'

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

function loading(){
  Swal.fire({
    title: 'Aguarde!!!',
    showConfirmButton: false,
    html: `<div class="loading"></div>`
  });
}

//<a href="#" class="btn disabled btn-primary btn-progress">Progress</a>
//##################################################################
    function listCar(search = ''){
        loading()

        axios.get(url+`?list-car&search=${search}`) 
            .then(resp =>{//console.log(resp.data)
              Swal.close()
              $('#list-car').html(resp.data)
            })
    }

    listCar()

    let time = null
    //input de pesquisar as missões
    $('#search-car').keyup(function(){
        let car = $(this).val()
        clearTimeout(time)
            if(car != ''){
                time = setTimeout(() => {
                    listCar(car)
            }, 1000);      
        }else{
           listCar()
        }  
    })

//#########################################################################
    $('body').on('click','.btn-views-details',function(){
        let id_checklist = $(this).data('id') 
        $(this).addClass('disabled btn-progress')   
        loading()
        
        axios.get(url+`?views-details-checklist&id=${id_checklist}`)
             .then(resp =>{//console.log(resp.data)
                Swal.close()
                $(this).removeClass('disabled btn-progress')
                $('#viewsDetailsMissaoModal').modal('show')
                $('.data-details').html(resp.data.dados)
                //$('.gallery').html(resp.data.photo)
                $.each(resp.data.fotos,function(index,value){
                  $(`#link-foto-${index}`).attr('href',`app/carga_veiculo/foto_veiculo/${resp.data.id_km_veiculo}/${value}`)
                  $(`#img-${index}`).attr('src',`app/carga_veiculo/foto_veiculo/${resp.data.id_km_veiculo}/${value}`)
                  //console.log(index,value)
                })
             })
    })