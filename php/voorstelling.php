<?php
session_start();
include "connection/connection.php";

// 📌 Formulierverwerking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $film_id   = $_POST['film_id'];
    $starttijd = $_POST['starttijd'];
    $eindtijd  = $_POST['eindtijd'];

    // Zaalnummer standaard op 1 (kan je later uitbreiden)
    $zaalnummer = 1;

    $sql = "INSERT INTO voorstelling (film_id, zaalnummer, starttijd, eindtijd)
            VALUES (:film_id, :zaalnummer, :starttijd, :eindtijd)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':film_id'    => $film_id,
        ':zaalnummer' => $zaalnummer,
        ':starttijd'  => $starttijd,
        ':eindtijd'   => $eindtijd
    ]);

    $melding = "✅ Voorstelling succesvol toegevoegd!";
}

// 📌 Films ophalen
$films = $pdo->query("SELECT id, titel FROM films ORDER BY titel ASC")->fetchAll(PDO::FETCH_ASSOC);

// 📌 Gekozen film via URL
$selectedFilmId = isset($_GET['film_id']) ? (int)$_GET['film_id'] : null;

// 📌 Filmnaam ophalen (voor bovenaan)
$selectedFilmName = null;
if ($selectedFilmId) {
    $stmt = $pdo->prepare("SELECT titel FROM films WHERE id = :id");
    $stmt->execute([':id' => $selectedFilmId]);
    $selectedFilmName = $stmt->fetchColumn();
}

// 📌 HTML tonen via aparte include
include "includes/voorstelling_form.inc.php";
?>
