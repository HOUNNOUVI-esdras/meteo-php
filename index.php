<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Météo</title>
<link rel="stylesheet" href="style.css">
<main>
<h1>Météo</h1>

<form method="get">
  <input type="text" name="ville" placeholder="Votre ville" required>
  <button>Chercher</button>
</form>

<?php
if (!empty($_GET["ville"])) {
    $url = "https://geocoding-api.open-meteo.com/v1/search?count=1&language=fr&name="
         . urlencode($_GET["ville"]);
    $reponse = @file_get_contents($url);

    if ($reponse === false) {
        exit("Impossible de joindre le service. Vérifiez la connexion.");
    }

    $resultats = json_decode($reponse, true);

    if (empty($resultats["results"])) {
        exit("Ville introuvable.");
    }

    $lieu = $resultats["results"][0];

    $url = "https://api.open-meteo.com/v1/forecast?current=temperature_2m"
         . "&latitude=" . $lieu["latitude"]
         . "&longitude=" . $lieu["longitude"];
    $reponse = @file_get_contents($url);

    if ($reponse === false) {
        exit("Météo indisponible pour le moment.");
    }

    $meteo = json_decode($reponse, true);

    echo htmlspecialchars($lieu["name"]) . " : "
       . $meteo["current"]["temperature_2m"] . " °C";
       
}