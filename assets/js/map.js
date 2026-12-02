//Função do Mapa google API

let map;
let marker;
let map_zph;
let marker_zph;
let geocoder;

function initMap() {
    var origemMarker = null;
    var destinoMarker = null;    

      navigator.geolocation.getCurrentPosition(function (position) {
        //do_something(position.coords.latitude, position.coords.longitude);
       let latitude = position.coords.latitude
       let longitude = position.coords.longitude

        map = new google.maps.Map(document.getElementById("map"), {
          center: { lat: latitude, lng: longitude },
          zoom: 12,
          //zoomControl: boolean,
          mapTypeControl: false,
          //scaleControl: boolean,
          //streetViewControl: true,
          //rotateControl: boolean,
          //fullscreenControl: boolean
        }); 

       marker = new google.maps.Marker({
          map: map,
          position: { lat: latitude, lng: longitude },
        });
        
        map_zph = new google.maps.Map(document.getElementById("map_zph"), {
          center: { lat: latitude, lng: longitude },
          zoom: 16,
          mapTypeControl: false,
        });

        marker_zph = new google.maps.Marker({
          map: map_zph,
          position: { lat: latitude, lng: longitude },
        });

        geocoder = new google.maps.Geocoder();

        const inputText = document.createElement("input")
              inputText.type = "text"
              inputText.placeholder = "Digite a Localização"

        const inputText2 = document.createElement("input")
              inputText2.type = "text"
              inputText2.placeholder = "Digite a Localização"

        const submitButton = document.createElement("input")
              submitButton.type = "button";
              submitButton.value = "Buscar";
              submitButton.classList.add("button", "button-primary");

        const submitButton2 = document.createElement("input")
              submitButton2.type = "button";
              submitButton2.value = "Buscar";
              submitButton2.classList.add("button", "button-primary");

        const clearButton = document.createElement("input");
              clearButton.type = "button";
              clearButton.value = "Clear";
              clearButton.classList.add("button", "button-secondary");

              map.controls[google.maps.ControlPosition.TOP_CENTER].push(inputText);
              map.controls[google.maps.ControlPosition.TOP_CENTER].push(submitButton);
              map.controls[google.maps.ControlPosition.TOP_CENTER].push(clearButton);

              map_zph.controls[google.maps.ControlPosition.TOP_CENTER].push(inputText2);
              map_zph.controls[google.maps.ControlPosition.TOP_CENTER].push(submitButton2);

              submitButton.addEventListener("click", () =>
                  geocode({ address: inputText.value }),
                );
              clearButton.addEventListener("click", () => {
                  clear();
                }); 
                
              submitButton2.addEventListener("click", () =>
                  geocode({ address: inputText2.value }),
                ); 

        $('#latitude').val(latitude)
        $('#longitude').val(longitude)

        $('#lat_lng').val(latitude + ", " + longitude)

        map_zph.addListener('click', function(e){
          marker_zph.setMap(null)

          $('#latitude').val(e.latLng.lat())
          $('#longitude').val(e.latLng.lng())

          $('#lat_lng').val(e.latLng.lat() + ", " + e.latLng.lng())

          marker_zph = new google.maps.Marker({
            map: map_zph,
            position: { lat: e.latLng.lat(), lng: e.latLng.lng() },
          });
        })

 var directionsRenderer = new google.maps.DirectionsRenderer({
      map: map,
    });    

    map.addListener("click", function (event) {

      marker.setMap(null)

      if (origemMarker == null) {
          origemMarker = new google.maps.Marker({
          position: event.latLng,
          map: map,
        });
        
        document.getElementById("origem").value =
          event.latLng.lat() + ", " + event.latLng.lng();

      } else if (destinoMarker == null) {
        destinoMarker = new google.maps.Marker({
          position: event.latLng,
          map: map,
        });

        document.getElementById("destino").value =
          event.latLng.lat() + ", " + event.latLng.lng();

        var directionsService = new google.maps.DirectionsService();

        var request = {
          origin: document.getElementById("origem").value,
          destination: document.getElementById("destino").value,
          travelMode: "DRIVING",
        };

        directionsService.route(request, function (result, status) {
          if (status == "OK") {
            directionsRenderer.setDirections(result);
          } else {
            alert("Não foi possível calcular a rota.");
          }
        });

        const requests = {
          origins: [document.getElementById("origem").value],
          destinations: [document.getElementById("destino").value],
          travelMode: google.maps.TravelMode.DRIVING,
          unitSystem: google.maps.UnitSystem.METRIC,
          avoidHighways: false,
          avoidTolls: false,
        };

    /* document.getElementById("request").innerText = 
    JSON.stringify(requests,null,2,); */

    const service = new google.maps.DistanceMatrixService() 

    service.getDistanceMatrix(requests)
           .then((response) => {
              
              const originList = response.originAddresses;
              const destinationList = response.destinationAddresses;

              for (let i = 0; i < originList.length; i++) {
                $('#inicio').text(response.originAddresses)
                $('#fim').text(response.destinationAddresses)
                  const results = response.rows[i].elements;

                  $('#inputDist').val((results[0].distance.value/1000).toFixed(2))
                  $('#inputDura').val((results[0].duration.value/60).toFixed(2))
                  
                }
         })


      } else {

        origemMarker.setMap(null);
        destinoMarker.setMap(null);

        origemMarker = new google.maps.Marker({
          position: event.latLng,
          map: map,
        });

        destinoMarker = null;

        document.getElementById("origem").value =
          event.latLng.lat() + ", " + event.latLng.lng();
        document.getElementById("destino").value = "";
        directionsRenderer.set("directions", null);
      }
    });

  });
}

function clear() {
  marker.setMap(null);
  marker_zph.setMap(null);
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

      map_zph.setCenter(results[0].geometry.location);
      marker_zph.setPosition(results[0].geometry.location);
      marker_zph.setMap(map_zph);

      /* responseDiv.style.display = "block";
      response.innerText = JSON.stringify(result, null, 2); */
      return results;
    })
    .catch((e) => {
      //alert("Geocode was not successful for the following reason: " + e);
      Swal.fire({
        icon: 'error',
        title: 'Não conseguimos localizar esse endereço!',
        showConfirmButton: true,
      });
    });
}

window.initMap = initMap;