<?php
// Save RDV to rdv.json without sending emails.
// Basic sanitization and validation.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Méthode non autorisée";
    exit;
}

function clean($v) { return trim(filter_var($v, FILTER_SANITIZE_STRING)); }

$nom = isset($_POST["nom"]) ? clean($_POST["nom"]) : "";
$telephone = isset($_POST["telephone"]) ? clean($_POST["telephone"]) : "";
$prestation = isset($_POST["prestation"]) ? clean($_POST["prestation"]) : "";
$date = isset($_POST["date"]) ? clean($_POST["date"]) : "";
$heure = isset($_POST["heure"]) ? clean($_POST["heure"]) : "";

if (!$nom || !$telephone || !$prestation || !$date || !$heure) {
    http_response_code(400);
    echo "Champs manquants.";
    exit;
}

$entry = [
    "nom" => $nom,
    "telephone" => $telephone,
    "prestation" => $prestation,
    "date" => $date,
    "heure" => $heure,
    "created_at" => date("c")
];

$file = __DIR__ . "/rdv.json";
$rdvs = [];
if (file_exists($file)) {
    $json = file_get_contents($file);
    $rdvs = json_decode($json, true);
    if (!is_array($rdvs)) $rdvs = [];
}
$rdvs[] = $entry;

file_put_contents($file, json_encode($rdvs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Redirect back with a simple thank you.
header("Location: rdv.html?ok=1");
exit;
?>
