<?php
include "../includes/reserveren.inc.php";
?>

<h2>🎟️ Reserveren (balie)</h2>
<?php if ($message) echo $message; ?>

<form method="POST">
    <label>Voorstelling:</label><br>
    <select name="voorstelling_id" onchange="this.form.submit();">
        <option value="">-- Kies een voorstelling --</option>
        <?php foreach ($voorstellingen as $v): ?>
            <option value="<?= $v['id'] ?>" <?= $v['id'] == $selectedVoorstelling ? 'selected' : '' ?>>
                <?= htmlspecialchars($v['titel'] . ' - Zaal ' . $v['zaalnummer'] . ' - ' . $v['starttijd']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <?php if ($selectedVoorstelling && $stoelen): ?>
        <label>Klantnaam:</label><br>
        <input type="text" name="klant_naam" value="<?= htmlspecialchars($klant_naam ?? '') ?>" required><br><br>

        <label>Klant e-mail:</label><br>
        <input type="email" name="klant_email" value="<?= htmlspecialchars($klant_email ?? '') ?>" required><br><br>

        <p>Geselecteerde zaal: <strong><?= htmlspecialchars($zaalnummer) ?></strong></p>
        <p>Selecteer stoelen:</p>

        <div class="zaal">
            <?php
            $currentRow = '';
            foreach ($stoelen as $stoel):
                if ($stoel['rij'] !== $currentRow) {
                    if ($currentRow !== '') echo "</div>";
                    $currentRow = $stoel['rij'];
                    echo "<div class='rij'>";
                    echo "<span class='rij-label'>{$currentRow}</span>";
                }
                $checked = in_array($stoel['id'], $selectedSeats ?? []) ? 'checked' : '';
                $disabled = !$stoel['beschikbaar'] ? 'disabled' : '';
                $class = $stoel['beschikbaar'] ? 'available' : 'taken';
                echo "<label class='stoel $class'>
                        <input type='checkbox' name='selectedSeats[]' value='{$stoel['id']}' $disabled $checked>
                        {$stoel['stoelnummer']}
                      </label>";
            endforeach;
            if ($currentRow !== '') echo "</div>";
            ?>
        </div>
        <br>

        <button type="submit" name="reserveren">Ga naar betalen</button>
    <?php endif; ?>
</form>
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "../connection/connection.php";

// Toegang beperken tot medewerkers
$allowed_roles = ['2', '3', '4'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    echo "<p>Geen toegang</p>";
    exit;
}

$status_gereserveerd = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn();

// Voorstellingen ophalen
$voorstellingen = $pdo->query("
    SELECT v.id, f.titel, v.zaalnummer, v.starttijd
    FROM voorstellingen v
    JOIN films f ON v.film_id = f.id
    ORDER BY v.starttijd ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Variabelen initialiseren
$message = '';
$selectedVoorstelling = $_POST['voorstelling_id'] ?? null;
$stoelen = [];
$zaalnummer = '';
$selectedSeats = [];

// Stoelen ophalen
if ($selectedVoorstelling) {
    $stmt = $pdo->prepare("SELECT * FROM stoelen WHERE voorstelling_id=:vid ORDER BY rij, stoelnummer");
    $stmt->execute([':vid' => $selectedVoorstelling]);
    $stoelen = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT zaalnummer FROM voorstellingen WHERE id=:vid");
    $stmt->execute([':vid' => $selectedVoorstelling]);
    $zaalnummer = $stmt->fetchColumn();
}

// Verwerking reservering
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserveren'])) {
    $klant_naam = trim($_POST['klant_naam'] ?? '');
    $klant_email = trim($_POST['klant_email'] ?? '');
    $selectedSeats = $_POST['selectedSeats'] ?? [];

    if (!$klant_naam || !$klant_email || !$selectedVoorstelling || empty($selectedSeats)) {
        $message = "<p style='color:red;'>Vul alle velden in en kies stoelen.</p>";
    } else {
        try {
            $pdo->beginTransaction();

            foreach ($selectedSeats as $stoel_id) {
                $check = $pdo->prepare("SELECT beschikbaar FROM stoelen WHERE id=:id FOR UPDATE");
                $check->execute([':id' => $stoel_id]);
                $vrij = $check->fetchColumn();

                if ($vrij == 1) {
                    $pdo->prepare("UPDATE stoelen SET beschikbaar=0 WHERE id=:id")->execute([':id' => $stoel_id]);

                    $stmt = $pdo->prepare("
                        INSERT INTO gereserveerd (FKfilmid, statusID)
                        VALUES ((SELECT film_id FROM voorstellingen WHERE id=:vid), :status)
                    ");
                    $stmt->execute([':vid' => $selectedVoorstelling, ':status' => $status_gereserveerd]);
                }
            }

            $pdo->commit();
            $message = "<p style='color:lime;'>Reservering voltooid voor $klant_naam!</p>";

            // Reset velden
            $selectedSeats = [];
            $klant_naam = '';
            $klant_email = '';

            header('Location: ../index.php?page=betalen_medewerker');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "<p style='color:red;'>Fout: " . $e->getMessage() . "</p>";
        }
    }
}
?>
