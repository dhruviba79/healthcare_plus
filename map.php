
<!DOCTYPE html>
<html>
<head>
    <title>Healthcare Plus - Map</title>

    <link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            padding: 20px;
            background: #f4f9fc;
        }

        h2 {
            color: #176b87;
        }

        #map {
            height: 500px;
            width: 100%;
            border-radius: 12px;
        }

        button {
            padding: 12px 20px;
            background: #159eaa;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<h2>Healthcare Plus - Find Nearby Hospitals</h2>

<button onclick="findLocation()">
    Find My Location
</button>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

// Default location
var map = L.map('map').setView([21.7645, 72.1519], 13);

// OpenStreetMap layer
L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap contributors'
    }
).addTo(map);

// Default marker
L.marker([21.7645, 72.1519])
    .addTo(map)
    .bindPopup('Healthcare Plus Location')
    .openPopup();

// Find current location
function findLocation() {

    if (navigator.geolocation) {

        navigator.geolocation.getCurrentPosition(function(position) {

            var lat = position.coords.latitude;
            var lng = position.coords.longitude;

            map.setView([lat, lng], 15);

            L.marker([lat, lng])
                .addTo(map)
                .bindPopup('Your Current Location')
                .openPopup();

        }, function() {
            alert('Unable to find your location.');
        });

    } else {
        alert('Geolocation is not supported.');
    }
}

</script>

</body>
</html>
