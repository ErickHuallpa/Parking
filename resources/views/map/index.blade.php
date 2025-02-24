<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDzpYr0EzkEAyemPCbHHf-kXraetEyzZ7s&callback=initMap" async defer></script>

</head>

<body style="margin: 0; padding: 0; height: 100vh; display: flex; flex-direction: row;">
    <aside style="width: 200px; background: #333; color: white; padding: 20px; box-sizing: border-box;">
        <h1> MENÚ </h1>
        <nav>
            <ul style="list-style: none; padding: 0;">
                <li><a href="#" style="color: white; text-decoration: none;">Home</a></li>
                <li><a href="#" style="color: white; text-decoration: none;">About</a></li>
                <li><a href="#" style="color: white; text-decoration: none;">Services</a></li>
                <li><a href="#" style="color: white; text-decoration: none;">Contact</a></li>
            </ul>
        </nav>
    </aside>
    <div style="flex-grow: 1; display: flex; flex-direction: column; position: relative;">
        <header style="background: rgb(255, 73, 73); text-align: center; color: white; font-size: 24px; padding: 10px;">
            PARKING
        </header>
        <div id="map" style="flex-grow: 1;"></div>
        <button style="position: absolute; top: 60px; right: 60px; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Iniciar Sesión
        </button>
    </div>
    <div>
        <script>
            function initMap() {
                var mapOptions = {
                    center: { lat: -19.571613, lng: -65.766780 },
                    zoom: 14
                };
                var map = new google.maps.Map(document.getElementById('map'), mapOptions);
            }
        </script>
    </div>
</body>
</html>