let map;
let marker; 
let geocoder;

function initMap(){   

  $('#mapCadDetalheCidadeModal').on('hidden.bs.modal', function (e) {
    $('body').addClass('modal-open');
  })

  const directionsService = new google.maps.DirectionsService();
  const directionsRenderer = new google.maps.DirectionsRenderer();
  const service = new google.maps.DistanceMatrixService(); 

    navigator.geolocation.getCurrentPosition(function (position) {
        let latitude = position.coords.latitude
        let longitude = position.coords.longitude

        const requests = {
          origins: [latitude+', '+longitude],
          destinations: [latitude+', '+longitude],
          travelMode: google.maps.TravelMode['DRIVING'],
          unitSystem: google.maps.UnitSystem.METRIC,
          avoidHighways: false,
          avoidTolls: false,
        };

        service.getDistanceMatrix(requests)
           .then((response) => {//console.log(response)
             //document.querySelector('.origem').value = response.originAddresses[0]
         })
       
        $('.latitude').text(latitude)
        $('.longitude').text(longitude)

        $('.zph_lat_lng').val(latitude+','+longitude)
        $('input[name="coordenadas"]').val(latitude+','+longitude)

         map = new google.maps.Map(document.getElementById("map"), {
            center: { lat: latitude, lng: longitude },
            zoom: 18,
            mapTypeControl: false,
            mapTypeId: 'hybrid'
          });

          marker = new google.maps.Marker({
            map: map,
            position: { lat: latitude, lng: longitude },
          });     
          
          geocoder = new google.maps.Geocoder();
          directionsRenderer.setMap(map);
        
          map.addListener("click", (e) => { //console.log(e.latLng.lat())
              geocode({ location: e.latLng });            
          });   

          $('#cadMostraMapaRodovia').click(function(){
            onChangeHandler()
          })
    })

    const onChangeHandler = function () {
      calculateAndDisplayRoute(directionsService, directionsRenderer);
    }; 
}
        function clear() {
            marker.setMap(null);            
        }

        function geocode(request) {
            clear()
            geocoder
            .geocode(request)
            .then((result) => {
                const { results } = result;
        
                map.setCenter(results[0].geometry.location);
                marker.setPosition(results[0].geometry.location);
                marker.setMap(map);
                console.log(results[0])
                $('.geolocalizacao_hospedagem_ge').val(results[0].geometry.location.lat()+','+results[0].geometry.location.lng())
                /* $('#cadPrecursaoCoordenadas').val(results[0].geometry.location.lat()+','+results[0].geometry.location.lng())
                $('#editCoordenadasPrecursao').val(results[0].geometry.location.lat()+','+results[0].geometry.location.lng()) */
                $('.endereco_hospedagem_ge').val(results[0].formatted_address)
                //evento do modal depois de fechar
                
                return results;
            })
            .catch((e) => {
                alert("Geocode was not successful for the following reason: " + e);
            });
        }

        function calculateAndDisplayRoute(directionsService, directionsRenderer) {
          clear()
          directionsService
            .route({
              origin: {
                query: 'salvador',
              },
              destination: {
                query: $('.nome_cidade').val(),
              },
              travelMode: google.maps.TravelMode.DRIVING,
            })
            .then((response) => {//console.log(response)
              directionsRenderer.setDirections(response);
              $('#cadMostraMapaRodovia').prop('checked',false)
            })
            .catch((e) => window.alert("Directions request failed due to " + status));
        }

window.initMap = initMap