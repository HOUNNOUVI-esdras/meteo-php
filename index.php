<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Météo</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<h1>Météo</h1>

<form method="get">
  <input type="text" name="ville" placeholder="Votre ville" required>
  <button>Chercher</button>
</form>

<?php
function appeler($url) {
    $ctx = stream_context_create(['http' => [
        'timeout' => 8,
        'ignore_errors' => true,
        'header' => "User-Agent: MeteoPHP/1.0\r\nAccept: application/json\r\n",
    ]]);
    $corps = @file_get_contents($url, false, $ctx);
    $statut = 0;
    if (!empty($http_response_header[0]) &&
        preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $statut = (int)$m[1];
    }
    return [$corps, $statut];
}

if (!empty($_GET["ville"])) {
    [$corps, $statut] = appeler(
        "https://geocoding-api.open-meteo.com/v1/search?count=1&language=fr&name="
        . urlencode($_GET["ville"])
    );
    $resultats = json_decode($corps ?: '', true);

    if (empty($resultats["results"])) {
        echo "<p>Ville introuvable (code $statut).</p>";
    } else {
        $lieu = $resultats["results"][0];
        $cle = getenv('OWM_KEY') ?: ($_SERVER['OWM_KEY'] ?? '');
        echo "<p>Longueur de la clé : " . strlen($cle) . "</p>";

        [$corps, $statut] = appeler(
            "https://api.openweathermap.org/data/2.5/weather?units=metric&lang=fr"
            . "&lat=" . $lieu["latitude"]
            . "&lon=" . $lieu["longitude"]
            . "&appid=" . urlencode($cle)
        );
        $meteo = json_decode($corps ?: '', true);

        if (isset($meteo["main"]["temp"])) {
            echo "<p>" . htmlspecialchars($lieu["name"]) . " : "
               . round($meteo["main"]["temp"]) . " °C</p>";
            echo "<p>" . htmlspecialchars($meteo["weather"][0]["description"] ?? "") . "</p>";
        } else {
            echo "<p>Météo indisponible (code HTTP $statut).</p>";
        }
    }
}
?>
</main>
</body>
</html>