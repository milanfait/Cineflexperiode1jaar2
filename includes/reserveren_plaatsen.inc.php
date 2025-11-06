<h1>🎬 Reserveren</h1>

<?php
include "connection/connection.php";

$id = $_GET['id'] ?? null;
if (!$id) die("❌ Geen film geselecteerd.");

// 🎥 Film ophalen
$sql = "SELECT * FROM films WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$film = $stmt->fetch();
if (!$film) die("❌ Film niet gevonden.");

// 📅 Voorstellingen ophalen
$sql = "SELECT v.id, v.starttijd, v.zaalnummer
        FROM voorstellingen v
        WHERE v.film_id = :film_id
        ORDER BY v.starttijd ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':film_id' => $id]);
$voorstellingen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="get" action="index.php">
    <input type="hidden" name="page" value="stoel_selectie">
    <input type="hidden" name="film_id" value="<?= htmlspecialchars($id) ?>">

    <div class="form-group">
        <label for="film_naam">🎞️ Film:</label>
        <input type="text" id="film_naam" value="<?= htmlspecialchars($film['titel']) ?>" readonly>
    </div>

    <div class="form-group">
        <label for="voorstelling">🕒 Kies een datum/tijd:</label>
        <select name="voorstelling_id" id="voorstelling" required>
            <option value="">-- Kies een voorstelling --</option>
            <?php foreach ($voorstellingen as $v): ?>
                <option value="<?= htmlspecialchars($v['id']) ?>">
                    <?= htmlspecialchars(date('d-m-Y H:i', strtotime($v['starttijd'])) . ' (zaal ' . $v['zaalnummer'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="aanmelden_login">🎟️ Stoelen kiezen</button>
</form>

<style>
    .form-group {
        margin-bottom: 1em;
    }
    label {
        display: block;
        font-weight: bold;
        margin-bottom: 0.4em;
    }
    input[readonly] {
        background: #f4f4f4;
        border: 1px solid #ccc;
        padding: 8px;
        width: 100%;
    }
    select {
        padding: 8px;
        width: 100%;
    }
    .aanmelden_login {
        background: #00cc00;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }
    .aanmelden_login:hover {
        background: #009900;
    }
</style>
