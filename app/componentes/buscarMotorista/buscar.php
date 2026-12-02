
<div class="form-row">
    <div class="form-group col-md-4">
        <label for="inputBuscarMotorista">Motorista:</label>
        <input type="text" class="form-control" name="input-motorista" id="inputBuscarMotorista">
        <div class="list-group d-none" id="list-driver">
            
        </div>
    </div>
</div>
<script>
//###########################################################
function loading(){
    Swal.fire({
      title: 'Aguarde!!!',
      showConfirmButton: false,
      html: `<div class="loading"></div>`
    });
  }
  //###########################################################
  function lista(pesquisa = ''){
    loading()

    axios.get(`app/componentes/buscarMotorista/buscar.php?lista-motoristas&pesquisa=${pesquisa}`)
         .then(resp =>{console.log(resp.data)
            Swal.close()
            $('#list-driver').html(resp.data.lista)
         })
  }
 
//input de pesquisar as missões
$('#inputBuscarMotorista').keyup(function(){
    let nome = $(this).val()
    clearTimeout(time)

    if(nome != ''){
        $('#list-driver').removeClass('d-none')
        time = setTimeout(() => {
          lista(nome)
      }, 1000); 
    } 
})
</script>

<?php

if(isset($_GET['lista'])){

    $query = !empty($_GET['pesquisa']) ? 'WHERE e.code LIKE "%'.$_GET['pesquisa'].'%" OR e.nome LIKE "%'.$_GET['pesquisa'].'%"' : '';

    $sql = mysqli_query($conn,"SELECT e.code,e.nome,pg.sigla FROM efetivo e
                                      INNER JOIN posto_grads pg ON pg.id = e.id_posto_grad
                               $query");

        $dados['lista'] = '';
    while($row = mysqli_fetch_assoc($sql)){
        $dados['lista'] .= '<a href="#" class="list-group-item list-group-item-action active">
                                '.$row['code'].' '.$row['sigla'].' - '.$row['nome'].'
                            </a>';
    }

}

echo json_encode($dados);

?>
 