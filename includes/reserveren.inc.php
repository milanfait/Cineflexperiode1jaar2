<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "connection/connection.php"; // Zorg dat dit pad klopt!

// --- Veiligheidscheck (optioneel) ---
// $allowed_roles = ['2', '3', '4'];
// if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], $_SESSION['user_role'])) {
//     header('Location: index.php?page=login&error=Geen toegang');
//     exit;
// }

// Status-ID ophalen:
// ID 2 ('gereserveerd') wordt gebruikt voor de definitieve reservering.
// Dit wordt niet gebruikt in de POST-logica, maar blijft hier voor referentie.
$status_gereserveerd = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn();

// ✅ CRUCIALE FIX: HAAL DE TIJDELIJKE STATUS OP
// Gebruik deze status ID voor reserveringen die nog betaald moeten worden.
$status_tijdelijk = $pdo->query("SELECT id FROM statusreserveer WHERE status='Tijdelijk' OR status='bezig'")->fetchColumn();


// Voorstellingen ophalen
$voorstellingen = $pdo->query("
    SELECT v.id, f.titel, v.zaalnummer, v.starttijd
    FROM voorstellingen v
    JOIN films f ON v.film_id = f.id
    ORDER BY v.starttijd ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Init
$message = '';
$selectedVoorstelling = $_POST['voorstelling_id'] ?? ($_GET['voorstelling_id'] ?? null);
$klant_naam = $_POST['klant_naam'] ?? '';
$klant_email = $_POST['klant_email'] ?? '';
$selectedSeats = $_POST['selectedSeats'] ?? [];

$stoelen = [];
$zaalnummer = '';

// Haal stoelen op als voorstelling is gekozen
if ($selectedVoorstelling) {
    // 1. Haal de stoelen direct op basis van voorstelling_id, en sorteer ze.
    $stmt = $pdo->prepare("
        SELECT id, rij, stoelnummer, beschikbaar 
        FROM stoelen 
        WHERE voorstelling_id = :vid 
        ORDER BY rij, stoelnummer
    ");
    $stmt->execute([':vid' => $selectedVoorstelling]);
    $stoelen = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Haal het zaalnummer op voor de weergave
    $stmt = $pdo->prepare("SELECT zaalnummer FROM voorstellingen WHERE id=:vid");
    $stmt->execute([':vid' => $selectedVoorstelling]);
    $zaalnummer = $stmt->fetchColumn();
}

// Verwerking reservering
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserveren'])) {

    // Klantgegevens worden behouden na een POST
    $klant_naam = trim($_POST['klant_naam'] ?? '');
    $klant_email = trim($_POST['klant_email'] ?? '');
    $selectedSeats = $_POST['selectedSeats'] ?? [];

    if (!$klant_naam || !$klant_email || !$selectedVoorstelling || empty($selectedSeats)) {
        $message = "<p style='color:red;'>Vul alle velden in en kies stoelen.</p>";
    } else {
        try {
            $pdo->beginTransaction();
            $successCount = 0;

            // ✅ BEREKEN VERVALTIJD: 15 minuten in de toekomst
            $verval_tijd = date('Y-m-d H:i:s', strtotime('+15 minutes'));

            // Loop door alle geselecteerde stoelen
            foreach ($selectedSeats as $stoel_id) {

                // 1. Controleer of de stoel nog beschikbaar is in de stoelen tabel
                $check = $pdo->prepare("SELECT beschikbaar FROM stoelen WHERE id=:id FOR UPDATE");
                $check->execute([':id' => $stoel_id]);
                $vrij = $check->fetchColumn();

                if ($vrij == 1) {

                    // 2. MARKEREN ALS ONBESCHIKBAAR in de 'stoelen' tabel (de stoel is immers bezet, tijdelijk of permanent)
                    $pdo->prepare("UPDATE stoelen SET beschikbaar=0 WHERE id=:id")->execute([':id' => $stoel_id]);

                    // 3. INVOEREN in de 'gereserveerd' tabel MET de TIJDELIJKE status en VERVALTIJD
                    $stmt = $pdo->prepare("
                        INSERT INTO gereserveerd (user_id, statusID, verval_tijd, voorstelling_id, stoel_id)
                        VALUES (NULL, :status, :verval, :vid, :stoelid)
                    ");

                    $stmt->execute([
                        // ✅ FIX: Gebruik de TIJDELIJKE status ID
                        ':status' => $status_tijdelijk,
                        ':verval' => $verval_tijd,
                        ':vid' => $selectedVoorstelling,
                        ':stoelid' => $stoel_id
                    ]);
                    $successCount++;
                }
            }

            $pdo->commit();

            if ($successCount > 0) {
                // Sla details op voor de betaalpagina om te tonen wat er betaald moet worden
                $_SESSION['medewerker_reservering'] = [
                    'voorstelling_id' => $selectedVoorstelling,
                    'stoel_ids' => $selectedSeats,
                    'count' => $successCount,
                    'naam' => $klant_naam,
                    'email' => $klant_email
                ];

                // Redirect naar de betaalpagina
                header('Location: index.php?page=betalen_medewerker&success=true');
                exit;
            } else {
                $message = "<p style='color:red;'>Geen stoelen gereserveerd. Ze waren mogelijk net bezet.</p>";
            }

        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "<p style='color:red;'>Fout bij reserveren: " . htmlspecialchars($e->getMessage()) . "</p>";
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

    <label>Klantnaam:</label><br>
    <input type="text" name="klant_naam" value="<?= htmlspecialchars($klant_naam) ?>" <?= $selectedVoorstelling ? '' : 'disabled' ?> required><br><br>

    <label>Klant e-mail:</label><br>
    <input type="email" name="klant_email" value="<?= htmlspecialchars($klant_email) ?>" <?= $selectedVoorstelling ? '' : 'disabled' ?> required><br><br>

    <p>Geselecteerde zaal: <strong><?= $zaalnummer ?: 'Nog geen zaal geselecteerd' ?></strong></p>
    <p>Selecteer stoelen:</p>

    <div class="zaal">
        <?php
        if ($selectedVoorstelling && !empty($stoelen)) {
            $currentRow = '';
            foreach ($stoelen as $stoel) {
                if ($stoel['rij'] !== $currentRow) {
                    if ($currentRow !== '') echo "</div>";
                    $currentRow = $stoel['rij'];
                    echo "<div class='rij'>";
                    echo "<span class='rij-label'>{$currentRow}</span>";
                }

                // Bezettingsstatus komt direct uit de 'stoelen' tabel
                $bezet = $stoel['beschikbaar'] == 0;

                $disabled = $bezet ? 'disabled' : '';
                // Hou de checkbox aangevinkt na POST, tenzij hij bezet is
                $checked = in_array($stoel['id'], $selectedSeats) && !$bezet ? 'checked' : '';
                $class = $bezet ? 'taken' : 'available';

                echo "<label class='stoel $class'>
                        <input type='checkbox' name='selectedSeats[]' value='{$stoel['id']}' $disabled $checked>
                        {$stoel['stoelnummer']}
                      </label>";
            }
            if ($currentRow !== '') echo "</div>";
        } else {
            // Geen voorstelling of geen stoelen gevonden (val terug op grijze weergave)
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
        position: relative;
    }

    .stoel input {
        display: none;
    }

    .stoel.available {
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