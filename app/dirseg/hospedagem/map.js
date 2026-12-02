let map;
let marker; 
let geocoder;

function initMap1(){   

  $('#mapCadDetalheCidadeModal').on('hidden.bs.modal', function (e) {
    $('body').addClass('modal-open');
  })

    navigator.geolocation.getCurrentPosition(function (position) {
        let latitude = position.coords.latitude
        let longitude = position.coords.longitude

         map = new google.maps.Map(document.getElementById("map"), {
            center: { lat: latitude, lng: longitude },
            zoom: 16,
            mapTypeControl: false,
            mapTypeId: 'hybrid'
          });

          marker = new google.maps.Marker({
            map: map,
            position: { lat: latitude, lng: longitude },
          });     
          
          geocoder = new google.maps.Geocoder();

          map.addListener("click", (e) => {
            geocode({ location: e.latLng });
          });

          document.querySelector("#inputSelectCidade").addEventListener("change", () =>
            axios.get(`app/dirseg/hospedagem/controller.php?selecao-cidade-map&id_cidade=${document.querySelector("#inputSelectCidade").value}`)
                 .then(resp =>{//console.log(resp.data)
                  geocode({ address: resp.data.nome })
                 })
          );
          document.querySelector("#inputEditSelectCidade").addEventListener("change", () =>
            axios.get(`app/dirseg/hospedagem/controller.php?selecao-cidade-map&id_cidade=${document.querySelector("#inputEditSelectCidade").value}`)
                 .then(resp =>{//console.log(resp.data)
                  geocode({ address: resp.data.nome })
                 })
          );
    })
}

        function clear() {
            marker.setMap(null);
        }

        function geocode(request) {
            clear();
            geocoder
            .geocode(request)
            .then((result) => {
                const { results } = result;
        
                map.setCenter(results[0].geometry.location);
                marker.setPosition(results[0].geometry.location);
                marker.setMap(map);
                //console.log(results[0].formatted_address)
                $('.geolocalizacao').val(results[0].geometry.location.lat()+','+results[0].geometry.location.lng())
                $('.endereco').val(results[0].formatted_address)
                //evento do modal depois de fechar
                
                return results;
            })
            .catch((e) => {
                alert("Geocode was not successful for the following reason: " + e);
            });
        }

window.initMap1 = initMap1