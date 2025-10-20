<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "connection/connection.php";

// Alleen medewerkers toegang
$allowed_roles = ['2','3', '4']; // use strings if session stores strings

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    echo "<p>Geen toegang</p>";
    exit;
}

// Haal alle films op
$films = $pdo->query("SELECT id, titel FROM films ORDER BY titel ASC")->fetchAll(PDO::FETCH_ASSOC);

// Bepaal automatisch het volgende zaalnummer
$maxZaal = $pdo->query("SELECT MAX(zaalnummer) FROM voorstellingen")->fetchColumn();
$nextZaal = $maxZaal + 1;

// Formulierverwerking
if (isset($_POST['add_show'])) {
    $film_id = $_POST['film_id'];
    $starttijd = $_POST['starttijd'];
    $eindtijd = $_POST['eindtijd'];

    // Optioneel: zaalinstellingen per zaal (aantal rijen en stoelen per rij)
    // Je kunt dit aanpassen of uitbreiden met dynamische invoer
    $rijen = range('A', 'F');       // rijen A t/m F
    $stoelenPerRij = 10;            // 10 stoelen per rij

    try {
        // Voeg voorstelling toe
        $sql = "INSERT INTO voorstellingen (film_id, zaalnummer, starttijd, eindtijd)
                VALUES (:film_id, :zaalnummer, :starttijd, :eindtijd)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':film_id' => $film_id,
            ':zaalnummer' => $nextZaal,
            ':starttijd' => $starttijd,
            ':eindtijd' => $eindtijd
        ]);

        // Haal ID van de nieuw aangemaakte voorstelling op
        $voorstelling_id = $pdo->lastInsertId();

        // --- Automatisch stoelen genereren ---
        $insertSeat = $pdo->prepare("
            INSERT INTO stoelen (voorstelling_id, rij, stoelnummer, beschikbaar)
            VALUES (:vid, :rij, :stoel, 1)
        ");

        foreach ($rijen as $rij) {
            for ($stoel = 1; $stoel <= $stoelenPerRij; $stoel++) {
                $insertSeat->execute([
                    ':vid' => $voorstelling_id,
                    ':rij' => $rij,
                    ':stoel' => $stoel
                ]);
            }
        }
        // --- Einde stoelen genereren ---

        echo "<div class='alert alert-success'>Nieuwe voorstelling toegevoegd met zaalnummer <strong>$nextZaal</strong> en stoelen automatisch aangemaakt!</div>";

        // Bereken automatisch het volgende zaalnummer
        $maxZaal = $pdo->query("SELECT MAX(zaalnummer) FROM voorstellingen")->fetchColumn();
        $nextZaal = $maxZaal + 1;

    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Fout bij toevoegen: " . $e->getMessage() . "</div>";
    }
}
?>

<h2>🎬 Voorstelling toevoegen</h2>

<form method="POST">
    <label for="film_id">Film:</label><br>
    <select name="film_id" id="film_id" required>
        <option value="">Kies een film...</option>
        <?php foreach ($films as $film): ?>
            <option value="<?= $film['id'] ?>"><?= htmlspecialchars($film['titel']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="starttijd">Starttijd:</label><br>
    <input type="datetime-local" name="starttijd" id="starttijd" required><br><br>

    <label for="eindtijd">Eindtijd:</label><br>
    <input type="datetime-local" name="eindtijd" id="eindtijd" required><br><br>

    <p>Zaalnummer wordt automatisch toegewezen: <strong><?= $nextZaal ?></strong></p>

    <button type="submit" name="add_show">Voorstelling toevoegen</button>
</form>

<style>
    form {
        background: #222;
        color: white;
        padding: 20px;
        border-radius: 10px;
        max-width: 500px;
    }
    input, select, button {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 5px;
        border: none;
    }
    button {
        background: #00cc00;
        color: white;
        cursor: pointer;
    }
    button:hover {
        background: #009900;
    }
    .alert {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .alert-success {
        background: #00cc00;
        color: white;
    }
    .alert-danger {
        background: #cc0000;
        color: white;
    }
</style>
"