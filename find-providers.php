
<?php
// ============================================
// HEALTHCARE PLUS - FIND DOCTORS & HOSPITALS
// OpenStreetMap + Leaflet
// ============================================

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$serviceNames = [
    'general' => 'General Checkup',
    'cardiology' => 'Cardiology',
    'dental' => 'Dental Care',
    'pediatrics' => 'Pediatrics',
    'eye' => 'Eye Care',
    'orthopedic' => 'Orthopedic Care',
    'dermatology' => 'Dermatology',
    'emergency' => 'Emergency Care',
    'pharmacy' => 'Pharmacy',
    'laboratory' => 'Laboratory'
];

$serviceFilters = [
    'general' => [
        '["amenity"~"hospital|clinic|doctors"]',
        '["healthcare"~"hospital|clinic|doctor"]'
    ],
    'cardiology' => [
        '["healthcare:speciality"~"cardiology|cardiologist",i]',
        '["amenity"="hospital"]'
    ],
    'dental' => [
        '["amenity"="dentist"]',
        '["healthcare"="dentist"]'
    ],
    'pediatrics' => [
        '["healthcare:speciality"~"paediatrics|pediatrics",i]',
        '["amenity"="hospital"]'
    ],
    'eye' => [
        '["healthcare:speciality"~"ophthalmology|optometry",i]',
        '["amenity"="hospital"]'
    ],
    'orthopedic' => [
        '["healthcare:speciality"~"orthopaedics|orthopedics",i]',
        '["amenity"="hospital"]'
    ],
    'dermatology' => [
        '["healthcare:speciality"~"dermatology",i]',
        '["amenity"="clinic"]'
    ],
    'emergency' => [
        '["emergency"="yes"]',
        '["amenity"="hospital"]'
    ],
    'pharmacy' => [
        '["amenity"="pharmacy"]',
        '["healthcare"="pharmacy"]'
    ],
    'laboratory' => [
        '["healthcare"="laboratory"]',
        '["healthcare"="laboratory_service"]'
    ]
];

$service = $_GET['service'] ?? 'general';

if (!isset($serviceNames[$service])) {
    $service = 'general';
}

$city = trim($_POST['city'] ?? '');

$places = [];
$error = '';
$searched = false;
$centerLat = null;
$centerLon = null;


// ============================================
// COMMON CURL FUNCTION
// ============================================

function apiRequest($url, $method = 'GET', $postData = null) {

    if (!function_exists('curl_init')) {
        throw new Exception(
            'PHP cURL extension is not enabled.'
        );
    }

    $ch = curl_init();

    $options = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_ENCODING => '',
        CURLOPT_USERAGENT => 'HealthcarePlus/1.0 (Healthcare provider search)',
        CURLOPT_HTTPHEADER => [
            'Accept: application/json'
        ]
    ];

    if ($method === 'POST') {

        $options[CURLOPT_POST] = true;

        $options[CURLOPT_POSTFIELDS] =
            http_build_query(['data' => $postData]);

        $options[CURLOPT_HTTPHEADER][] =
            'Content-Type: application/x-www-form-urlencoded';

    }

    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);

    $httpCode = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    $curlError = curl_error($ch);

    curl_close($ch);

    if ($response === false) {
        throw new Exception(
            'Connection failed: ' . $curlError
        );
    }

    if ($httpCode !== 200) {
        throw new Exception(
            'HTTP Error ' . $httpCode .
            ': ' . substr(strip_tags($response), 0, 200)
        );
    }

    $data = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception(
            'Invalid JSON response from API.'
        );
    }

    if (!is_array($data)) {
        throw new Exception('Invalid API response.');
    }

    return $data;
}


// ============================================
// FIND CITY LOCATION USING NOMINATIM
// ============================================

function findCity($city) {

    $url = 'https://nominatim.openstreetmap.org/search?' .

        http_build_query([
            'format' => 'jsonv2',
            'limit' => 1,
            'countrycodes' => 'in',
            'q' => $city
        ]);

    $results = apiRequest($url);

    if (empty($results)) {
        throw new Exception(
            'Location not found. Enter a valid city name.'
        );
    }

    return [
        'lat' => (float)$results[0]['lat'],
        'lon' => (float)$results[0]['lon'],
        'name' => $results[0]['display_name'] ?? $city
    ];
}


// ============================================
// OVERPASS API SEARCH
// POST REQUEST
// ============================================

function searchProviders($lat, $lon, $service) {

    global $serviceFilters;

    $queryParts = [];

    foreach ($serviceFilters[$service] as $filter) {

        $queryParts[] =
            'nwr(around:10000,' .
            $lat . ',' . $lon . ')' .
            $filter . ';';

    }

    $query =
        '[out:json][timeout:40];' .
        '(' .
        implode('', $queryParts) .
        ');' .
        'out center tags;';


    // India is in the Asia region
    $servers = [

        'https://ovp.dresel.systems/api-as/interpreter',

        'https://overpass.private.coffee/api/interpreter',

        'https://overpass-api.de/api/interpreter'

    ];

    $errors = [];

    foreach ($servers as $server) {

        try {

            // POST request
            $result = apiRequest(
                $server,
                'POST',
                $query
            );

            if (
                !isset($result['elements']) ||
                !is_array($result['elements'])
            ) {

                throw new Exception(
                    'Invalid Overpass response.'
                );

            }

            return $result['elements'];

        } catch (Exception $ex) {

            $errors[] =
                basename(dirname($server)) .
                ': ' . $ex->getMessage();

        }

    }

    throw new Exception(
        'All Overpass servers failed. ' .
        implode(' | ', $errors)
    );
}


// ============================================
// PROCESS SEARCH
// ============================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $searched = true;

    if ($city === '') {

        $error = 'Please enter your city or location.';

    } elseif (strlen($city) > 100) {

        $error = 'City name is too long.';

    } else {

        try {

            // Step 1: Find city
            $location = findCity($city);

            $centerLat = $location['lat'];
            $centerLon = $location['lon'];

            // Step 2: Search providers
            $results = searchProviders(
                $centerLat,
                $centerLon,
                $service
            );

            // Step 3: Prepare provider information
            foreach ($results as $place) {

                $lat = $place['lat']
                    ?? $place['center']['lat']
                    ?? null;

                $lon = $place['lon']
                    ?? $place['center']['lon']
                    ?? null;

                if ($lat === null || $lon === null) {
                    continue;
                }

                $tags = $place['tags'] ?? [];

                $name = $tags['name']
                    ?? $tags['name:en']
                    ?? 'Healthcare Provider';

                $type = $tags['amenity']
                    ?? $tags['healthcare']
                    ?? 'Healthcare Facility';

                $addressParts = [];

                foreach ([
                    'addr:housenumber',
                    'addr:street',
                    'addr:suburb',
                    'addr:city',
                    'addr:postcode'
                ] as $key) {

                    if (!empty($tags[$key])) {
                        $addressParts[] = $tags[$key];
                    }

                }

                $address = !empty($addressParts)
                    ? implode(', ', $addressParts)
                    : 'Address not available';

                $phone = $tags['phone']
                    ?? $tags['contact:phone']
                    ?? 'Not available';

                $website = $tags['website']
                    ?? $tags['contact:website']
                    ?? '';

                $places[] = [
                    'name' => $name,
                    'type' => $type,
                    'address' => $address,
                    'phone' => $phone,
                    'website' => $website,
                    'lat' => (float)$lat,
                    'lon' => (float)$lon
                ];

            }

        } catch (Exception $ex) {

            $error = $ex->getMessage();

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Find Doctors & Hospitals | Healthcare Plus</title>

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f6fafb;
    color: #172b4d;
}

a {
    text-decoration: none;
}

/* NAVBAR */

.navbar {
    background: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #172b4d;
}

.logo span {
    color: #12b89a;
}

.nav-links {
    display: flex;
    gap: 22px;
    flex-wrap: wrap;
}

.nav-links a {
    color: #52627a;
    font-size: 14px;
    font-weight: bold;
}

.nav-links a:hover {
    color: #12a98e;
}

/* HERO */

.hero {
    text-align: center;
    padding: 55px 20px;
    background: linear-gradient(120deg,#e5f8f4,#f0f4ff);
}

.hero small {
    color: #12a98e;
    font-weight: bold;
    letter-spacing: 2px;
}

.hero h1 {
    font-size: 34px;
    margin: 15px 0;
}

.hero h1 span {
    color: #12b89a;
}

.hero p {
    color: #68788f;
    line-height: 1.8;
}

/* MAIN */

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 22px;
}

.back {
    display: inline-block;
    color: #12a98e;
    font-weight: bold;
    margin-bottom: 20px;
}

/* SEARCH BOX */

.search-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(23,43,77,.06);
    margin-bottom: 30px;
}

.search-box label {
    display: block;
    font-weight: bold;
    margin-bottom: 12px;
}

.search-row {
    display: flex;
    gap: 12px;
}

.search-row input {
    flex: 1;
    padding: 14px;
    border: 1px solid #dce6e8;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

.search-row input:focus {
    border-color: #12a98e;
}

.search-row button {
    padding: 14px 25px;
    background: #12a98e;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.search-row button:hover {
    background: #087e70;
}

/* RESULTS */

.section-heading {
    margin: 30px 0 20px;
}

.section-heading h2 {
    font-size: 23px;
    margin-bottom: 8px;
}

.section-heading p {
    color: #78869a;
    font-size: 13px;
}

.message {
    padding: 18px;
    background: white;
    border-radius: 10px;
    margin-bottom: 20px;
    color: #52627a;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.error {
    color: #b42318;
    background: #fff0ef;
}

.results {
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 20px;
}

.place-card {
    background: white;
    padding: 24px;
    border: 1px solid #e8eff0;
    border-radius: 13px;
    transition: .3s;
}

.place-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(23,43,77,.08);
}

.place-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #e5f8f4;
    font-size: 23px;
    margin-bottom: 15px;
}

.place-card h3 {
    font-size: 18px;
    margin-bottom: 12px;
}

.place-card p {
    font-size: 13px;
    color: #68788f;
    line-height: 1.8;
    margin-bottom: 12px;
    overflow-wrap: anywhere;
}

.place-link {
    display: inline-block;
    color: #12a98e;
    font-size: 13px;
    font-weight: bold;
}

#map {
    width: 100%;
    height: 430px;
    border-radius: 15px;
    margin: 25px 0;
    border: 1px solid #e0eeee;
    z-index: 1;
}

/* FOOTER */

.footer {
    background: #101f39;
    color: white;
    text-align: center;
    padding: 25px;
    margin-top: 60px;
}

.footer span {
    color: #12b89a;
}

/* RESPONSIVE */

@media(max-width:700px) {

    .navbar {
        flex-direction: column;
        gap: 18px;
    }

    .nav-links {
        justify-content: center;
    }

    .search-row {
        flex-direction: column;
    }

    .results {
        grid-template-columns: 1fr;
    }

    .hero h1 {
        font-size: 28px;
    }

    #map {
        height: 350px;
    }

}

</style>

</head>

<body>

<header class="navbar">

    <a href="index.php" class="logo">
        Healthcare <span>Plus.</span>
    </a>

    <nav class="nav-links">

        <a href="index.php">Home</a>

        <a href="services.php">Services</a>

        <a href="appointment.php">Appointment</a>

        <a href="contact.php">Contact</a>

    </nav>

</header>


<section class="hero">

    <small>HEALTHCARE RECOMMENDATIONS</small>

    <h1>
        Find Doctors & <span>Hospitals</span>
    </h1>

    <p>
        Find healthcare providers for
        <?php echo e($serviceNames[$service]); ?>.
    </p>

</section>


<main class="container">

    <a class="back" href="services.php">
        ← Back to Services
    </a>

    <section class="search-box">

        <label for="city">
            Enter City or Location
        </label>

        <form method="POST"
        action="?service=<?php echo e($service); ?>">

            <div class="search-row">

                <input
                    type="text"
                    id="city"
                    name="city"
                    placeholder="Example: Ahmedabad, Gujarat"
                    value="<?php echo e($city); ?>"
                    maxlength="100"
                    required
                >

                <button type="submit">
                    Search Providers
                </button>

            </div>

        </form>

    </section>


    <?php if ($error): ?>

        <div class="message error">

            <strong>Search Error:</strong><br>

            <?php echo e($error); ?>

        </div>


    <?php elseif ($searched && empty($places)): ?>

        <div class="message">

            No healthcare providers found.

            Please try another city or location.

        </div>


    <?php elseif (!empty($places)): ?>

        <div class="section-heading">

            <h2>Recommended Healthcare Providers</h2>

            <p>

                Results for
                <?php echo e($serviceNames[$service]); ?>

                in <?php echo e($city); ?>.

                Found <?php echo count($places); ?> locations.

            </p>

        </div>


        <div class="section-heading">

            <h2>Healthcare Locations Map</h2>

            <p>
                View provider locations on the interactive map.
            </p>

        </div>


        <div id="map"></div>


        <div class="section-heading">

            <h2>Healthcare Provider Details</h2>

        </div>


        <div class="results">

            <?php foreach ($places as $place): ?>

                <article class="place-card">

                    <div class="place-icon">
                        🏥
                    </div>

                    <h3>
                        <?php echo e($place['name']); ?>
                    </h3>

                    <p>
                        <strong>Type:</strong>
                        <?php echo e($place['type']); ?>
                    </p>

                    <p>
                        <strong>Address:</strong><br>
                        <?php echo e($place['address']); ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?php echo e($place['phone']); ?>
                    </p>

                    <?php if (
                        !empty($place['website']) &&
                        filter_var(
                            $place['website'],
                            FILTER_VALIDATE_URL
                        ) &&
                        in_array(
                            parse_url(
                                $place['website'],
                                PHP_URL_SCHEME
                            ),
                            ['http', 'https'],
                            true
                        )
                    ): ?>

                        <p>

                            <a
                                class="place-link"
                                href="<?php echo e($place['website']); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Visit Website →
                            </a>

                        </p>

                    <?php endif; ?>

                    <a
                        class="place-link"
                        href="https://www.openstreetmap.org/?mlat=<?php echo e($place['lat']); ?>&mlon=<?php echo e($place['lon']); ?>#map=17/<?php echo e($place['lat']); ?>/<?php echo e($place['lon']); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View Location on Map →
                    </a>

                </article>

            <?php endforeach; ?>

        </div>


        <p style="margin-top:20px;color:#78869a;font-size:12px">

            Map data © OpenStreetMap contributors.

            Provider information may be incomplete.
            Please confirm details before visiting.

        </p>

    <?php else: ?>

        <div class="message">

            Enter your city or location above to find
            healthcare providers.

        </div>

    <?php endif; ?>

</main>


<footer class="footer">

    © 2026 Healthcare <span>Plus.</span>

    All Rights Reserved.

</footer>


<?php if (!empty($places) && $centerLat !== null): ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

const centerLat = <?php echo json_encode($centerLat); ?>;

const centerLon = <?php echo json_encode($centerLon); ?>;

const places = <?php

echo json_encode(
    $places,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
);

?>;

const map = L.map('map').setView(
    [centerLat, centerLon],
    13
);

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }
).addTo(map);

const markers = [];

places.forEach(function(place) {

    const marker = L.marker([
        place.lat,
        place.lon
    ]).addTo(map);

    const popup = document.createElement('div');

    const title = document.createElement('strong');
    title.textContent = place.name;

    const type = document.createElement('p');
    type.textContent = place.type;

    const address = document.createElement('p');
    address.textContent = place.address;

    popup.appendChild(title);
    popup.appendChild(type);
    popup.appendChild(address);

    marker.bindPopup(popup);

    markers.push(marker);

});

if (markers.length > 0) {

    const group = L.featureGroup(markers);

    map.fitBounds(group.getBounds().pad(0.15));

}

</script>

<?php endif; ?>

<?php include_once __DIR__ . '/chatbot-widget.php'; ?>

</body>
</html>
