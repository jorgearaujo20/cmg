
atributosMethods = {
    url:'app/controller.php',
    createdSeekEfeitvo(nome){

    },
    time: null,
    seekKeyup(pesquisa){
        clearTimeout(this.time)
        if(pesquisa != ''){
            time = setTimeout(() => {
            return lista(pesquisa)
        }, 1000); 
        }else{
        return lista()
        }
    }
}