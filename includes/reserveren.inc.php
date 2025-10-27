<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "connection/connection.php";

// Alleen medewerkers toegang
$allowed_roles = ['2', '3', '4'];

// Status-ID ophalen
$status_gereserveerd = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn();

// Voorstellingen ophalen
$voorstellingen = $pdo->query("
    SELECT v.id, f.titel, v.zaalnummer, v.starttijd
    FROM voorstellingen v
    JOIN films f ON v.film_id = f.id
    ORDER BY v.starttijd ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Init
$message = '';
$selectedVoorstelling = $_POST['voorstelling_id'] ?? null;
$stoelen = [];
$zaalnummer = '';

// Haal stoelen op als voorstelling is gekozen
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

            // Redirect naar betaalpagina
            header('Location: index.php?page=betalen_medewerker');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "<p style='color:red;'>Fout: " . $e->getMessage() . "</p>";
        }
    }
}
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

    <!-- Altijd zichtbaar formulier -->
    <label>Klantnaam:</label><br>
    <input type="text" name="klant_naam" value="<?= htmlspecialchars($klant_naam ?? '') ?>" <?= $selectedVoorstelling ? '' : 'disabled' ?> required><br><br>

    <label>Klant e-mail:</label><br>
    <input type="email" name="klant_email" value="<?= htmlspecialchars($klant_email ?? '') ?>" <?= $selectedVoorstelling ? '' : 'disabled' ?> required><br><br>

    <p>Geselecteerde zaal: <strong><?= $zaalnummer ?: 'Nog geen zaal geselecteerd' ?></strong></p>
    <p>Selecteer stoelen:</p>

    <div class="zaal">
        <?php
        if ($selectedVoorstelling && $stoelen) {
            $currentRow = '';
            foreach ($stoelen as $stoel) {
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
            }
            if ($currentRow !== '') echo "</div>";
        } else {
            // Geen voorstelling: toon lege (grijze) zaal
            for ($r = 'A'; $r <= 'E'; $r++) {
                echo "<div class='rij'><span class='rij-label'>$r</span>";
                for ($i = 1; $i <= 8; $i++) {
                    echo "<label class='stoel inactive'>$i</label>";
                }
                echo "</div>";
            }
        }
        ?>
    </div>
    <br>

    <button type="submit" name="reserveren" <?= $selectedVoorstelling ? '' : 'disabled' ?>>Ga naar betalen</button>
</form>

<style>
    .zaal {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        padding: 10px;
        background: #111;
        border-radius: 10px;
    }

    .rij {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
    }

    .rij-label {
        width: 25px;
        font-weight: bold;
        color: white;
        margin-right: 10px;
        text-align: right;
    }

    .stoel {
        width: 40px;
        height: 40px;
        line-height: 40px;
        text-align: center;
        border-radius: 5px;
        font-size: 12px;
        user-select: none;
        transition: all 0.2s;
    }

    .stoel input {
        display: none;
    }

    .stoel.available
        background: #4CAF50;
        color: white;
        cursor: pointer;
    }

    .stoel.available:hover {
        background: #2196F3;
    }

    .stoel.available:has(input:checked) {
        background: #2196F3;
    }

    .stoel.taken {
        background: #f44336;
        color: white;
        cursor: not-allowed;
    }

    .stoel.inactive {
        background: #555;
        color: #ccc;
        cursor: not-allowed;
    }

    button {
        padding: 10px 25px;
        border: none;
        border-radius: 5px;
        background: #00cc00;
        color: white;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background: #009900;
    }

    button:disabled {
        background: #666;
        cursor: not-allowed;
    }

    @media(max-width:600px) {
        .stoel {
            width: 30px;
            height: 30px;
            line-height: 30px;
            font-size: 10px;
        }

        .rij-label {
            width: 20px;
            margin-right: 5px;
            font-size: 12px;
        }
    }
</style>
