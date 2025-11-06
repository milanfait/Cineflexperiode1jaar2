<?php
include "connection/connection.php";

$film_id = $_GET['film_id'] ?? null;
$voorstelling_id = $_GET['voorstelling_id'] ?? null;

if (!$film_id || !$voorstelling_id) {
    die("❌ Ongeldige aanvraag: Film- of Voorstellings-ID mist.");
}
$STATUS_TIJDELIJK = $pdo->query("SELECT id FROM statusreserveer WHERE status='Tijdelijk'")->fetchColumn() ?? 3;
$STATUS_DEFINITIEF = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn() ?? 2;

$delete_sql = "
    DELETE FROM gereserveerd
    WHERE 
        voorstelling_id = :voorstelling_id
        AND statusID = :status_tijdelijk
        AND verval_tijd < NOW() 
";
$delete_stmt = $pdo->prepare($delete_sql);
$delete_stmt->execute([
    ':voorstelling_id' => $voorstelling_id,
    ':status_tijdelijk' => $STATUS_TIJDELIJK
]);

$film = $pdo->prepare("SELECT titel FROM films WHERE id = :id");
$film->execute([':id' => $film_id]);
$filmTitel = $film->fetchColumn();

$stmt = $pdo->prepare("
    SELECT 
        s.*, 
        r.statusID,          
        r.verval_tijd        
    FROM 
        stoelen s
    LEFT JOIN 
        gereserveerd r ON s.id = r.stoel_id AND r.voorstelling_id = :vid
    WHERE 
        s.voorstelling_id = :vid 
    ORDER BY s.rij, s.stoelnummer
");
$stmt->execute([':vid' => $voorstelling_id]);
$stoelen = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h2>🎟️ Kies je stoelen voor <?= htmlspecialchars($filmTitel) ?></h2>

<form method="post" action="php/reserveren_verwerk.php">
    <input type="hidden" name="film_id" value="<?= htmlspecialchars($film_id) ?>">
    <input type="hidden" name="voorstelling_id" value="<?= htmlspecialchars($voorstelling_id) ?>">

    <div class="zaal">
        <?php
        $currentRow = '';
        foreach ($stoelen as $stoel):
            // Begin nieuwe rij
            if ($stoel['rij'] !== $currentRow) {
                if ($currentRow !== '') echo "</div>";
                $currentRow = $stoel['rij'];
                echo "<div class='rij'><span class='rij-label'>{$currentRow}</span>";
            }
            $statusID = $stoel['statusID'];
            $disabled = '';
            $class = 'available';
            $tooltip = '';

            if ($statusID == $STATUS_DEFINITIEF) {
                $class = 'taken';
                $disabled = 'disabled';
                $tooltip = 'Definitief gereserveerd';
            } elseif ($statusID == $STATUS_TIJDELIJK) {
                $class = 'temp-reserved';
                $disabled = 'disabled';

                $remaining = strtotime($stoel['verval_tijd']) - time();
                if ($remaining > 0) {
                    $tooltip = 'Tijdelijk bezet. Vrij in ' . floor($remaining / 60) . ' min.';
                } else {
                    $class = 'taken';
                    $tooltip = 'Bezet door systeemfout';
                }
            } else {
                // Beschikbaar (Groen)
                $tooltip = 'Beschikbaar';
            }

            echo "
                <label class='stoel $class' title='{$tooltip}'>
                    <input type='checkbox' name='selectedSeats[]' value='{$stoel['id']}' $disabled>
                    {$stoel['stoelnummer']}
                </label>";
        endforeach;
        if ($currentRow !== '') echo "</div>";
        ?>
    </div>

    <br>
    <button type="submit" name="reserveren">✅ Reserveer geselecteerde stoelen</button>
</form>

<style>
    .zaal { display: flex; flex-direction: column; gap: 10px; }
    .rij { display: flex; gap: 5px; align-items: center; }
    .rij-label { width: 25px; font-weight: bold; }
    .stoel {
        width: 40px;
        height: 40px;
        line-height: 40px;
        text-align: center;
        border-radius: 5px;
        user-select: none;
        cursor: pointer;
        position: relative;
    }
    .stoel input { display: none; }

    /* Beschikbaar (Groen) */
    .stoel.available { background: #4CAF50; color: white; }
    .stoel.available:hover { background: #2196F3; }
    .stoel.available:has(input:checked) { background: #2196F3; }

    /* Definitief Gereserveerd (Rood) */
    .stoel.taken { background: #f44336; color: white; cursor: not-allowed; }

    /* Tijdelijk Gereserveerd (Oranje/Grijs) */
    .stoel.temp-reserved {
        background: #FF9800; /* Oranje */
        color: white;
        cursor: not-allowed;
    }

    button {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        background: #00cc00;
        color: white;
        cursor: pointer;
        margin-top: 20px;
    }
    button:hover { background: #009900; }
</style>