<h1>🎬 Reserveren</h1>

<?php
$id = $_GET['id'] ?? null;
if (!$id) die("❌ Geen film geselecteerd.");

$sql = "SELECT * FROM films WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$film = $stmt->fetch();

if (!$film) die("❌ Film niet gevonden.");

// Haal alle voorstellingen op
$sql = "SELECT i.id AS info_id, d.datum, t.tijd, z.zaal
        FROM reserveren_info AS i
        INNER JOIN datum AS d ON d.id = i.datum_id
        INNER JOIN tijd AS t ON t.id = i.tijd_id
        INNER JOIN zaal AS z ON z.id = i.zaal_id
        ORDER BY d.datum, t.tijd";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$infos = $stmt->fetchAll();
?>

<form method="post" action="php/reserveren_plaatsen.php">

    <!-- Film-ID -->
    <input type="hidden" name="film_id" value="<?= htmlspecialchars($id) ?>">

    <div class="form-group">
        <label for="film_naam">Film:</label>
        <input type="text" id="film_naam" value="<?= htmlspecialchars($film['titel']) ?>" readonly>
    </div>

    <div class="form-group">
        <label for="voorstelling">Kies een datum/tijd:</label>
        <select name="voorstelling_id" id="voorstelling" required>
            <option value="">-- Kies een voorstelling --</option>
            <?php foreach ($infos as $info): ?>
                <option value="<?= htmlspecialchars($info['info_id']) ?>">
                    <?= htmlspecialchars($info['datum'] . ' ' . $info['tijd'] . ' (zaal ' . $info['zaal'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" name="reserveren" class="aanmelden_login">✅ Bevestig reservering</button>
</form>
