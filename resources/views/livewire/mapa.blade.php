<div>
    <div id="map"></div> 
   
    <script>

        document.addEventListener("DOMContentLoaded", function() {
            var map = L.map('map').setView([51.505, -0.09], 13); 

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            map.on('click', function(e) {
                var lat = e.latlng.lat;
                var lng = e.latlng.lng;
                
                Livewire.emit('setCoordinates', lat, lng);

                document.getElementById('lat').innerText = lat;
                document.getElementById('lng').innerText = lng;
            });
        });

        function initMap() {
            var location = { lat: -19.571613, lng: -65.766780 };
            var location2 = { lat: -19.572221, lng: -65.764238 };
            var location3 = { lat: -19.574650, lng: -65.765055 };
            var map = new google.maps.Map(document.getElementById("map"), {
                center: location,
                zoom: 15,
            });

            var marker = new google.maps.Marker({
                position: location,
                map: map,
                title: "Ubicación Central"
            });
            var marker = new google.maps.Marker({
                position: location2,
                map: map,
                title: "Ubicación"
            });
            var marker = new google.maps.Marker({
                position: location3,
                map: map,
                title: "Home Sweet Home"
            });
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDzpYr0EzkEAyemPCbHHf-kXraetEyzZ7s&callback=initMap" async defer></script>
</div>
