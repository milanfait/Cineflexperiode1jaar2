<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "connection/connection.php"; // Zorg dat dit pad klopt!

// --- 1. Veiligheidscheck en Gebruiker ID ---
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}
$user_id = $_SESSION['user_id'];

// --- 2. Haal status ID's op ---
// We hoeven de tijdelijke status ID niet te gebruiken in de filterlogica.
$status_tijdelijk = $pdo->query("SELECT id FROM statusreserveer WHERE status='Tijdelijk' OR status='bezig'")->fetchColumn();

// Cruciaal: We bepalen de ID van de definitieve status (ID 3)
$status_definitief = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn();


// --- 3. Haal reserveringen van de ingelogde klant op ---
$stmt = $pdo->prepare("
    SELECT 
        g.id AS reservering_id, 
        g.statusID,
        g.verval_tijd,
        s.rij, 
        s.stoelnummer,
        v.starttijd, 
        f.titel AS film_titel,
        sr.status AS status_naam
    FROM gereserveerd g
    JOIN stoelen s ON g.stoel_id = s.id
    JOIN voorstellingen v ON g.voorstelling_id = v.id
    JOIN films f ON v.film_id = f.id
    JOIN statusreserveer sr ON g.statusID = sr.id
    WHERE g.user_id = :uid
    ORDER BY v.starttijd ASC, g.statusID DESC
");

$stmt->execute([':uid' => $user_id]);
$reserveringen = $stmt->fetchAll(PDO::FETCH_ASSOC);

$tijdelijke_reserveringen = [];
$definitieve_reserveringen = [];

// Filter: Alles wat NIET de definitieve status (ID 3) heeft, is 'Nog te betalen'.
foreach ($reserveringen as $r) {
    if ($r['statusID'] != $status_definitief) {
        $tijdelijke_reserveringen[] = $r;
    } else if ($r['statusID'] == $status_definitief) {
        $definitieve_reserveringen[] = $r;
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn Reserveringen</title>
    <style>
        .reservering-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .status-box {
            flex: 1;
            min-width: 300px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .te-betalen { background-color: #ffe0b2; border-left: 5px solid #ff9800; }
        .betaald { background-color: #c8e6c9; border-left: 5px solid #4caf50; }
        .reservering-item { border-bottom: 1px dashed #ccc; padding: 10px 0; }
        .reservering-item:last-child { border-bottom: none; }
        h3 { margin-top: 0; }
        .titel { font-weight: bold; }
    </style>
</head>
<body>

<h1>Mijn Bioscoop Reserveringen 🍿</h1>
<p>Welkom, Gebruiker ID: <?= htmlspecialchars($user_id) ?></p>

<div class="reservering-container">

    <div class="status-box te-betalen">
        <h2>Nog te betalen ⏳</h2>
        <?php if (empty($tijdelijke_reserveringen)): ?>
            <p>Geen openstaande reserveringen.</p>
        <?php else: ?>
            <?php
            // Groepeer op voorstelling EN verzamel alle reservering_id's voor de betaallink
            $grouped_temp = [];
            foreach ($tijdelijke_reserveringen as $r) {
                $key = $r['film_titel'] . $r['starttijd'];

                if (!isset($grouped_temp[$key])) {
                    $grouped_temp[$key] = [
                        'titel' => $r['film_titel'],
                        'starttijd' => $r['starttijd'],
                        'verval_tijd' => $r['verval_tijd'],
                        'stoelen' => [],
                        'reservering_ids' => [] // Array om alle ID's te verzamelen
                    ];
                }

                $grouped_temp[$key]['stoelen'][] = $r['rij'] . $r['stoelnummer'];
                $grouped_temp[$key]['reservering_ids'][] = $r['reservering_id'];
            }
            ?>

            <?php foreach ($grouped_temp as $group): ?>
                <div class="reservering-item">
                    <p class="titel"><?= htmlspecialchars($group['titel']) ?></p>
                    <p>Aanvang: **<?= date('d-m-Y H:i', strtotime($group['starttijd'])) ?>**</p>
                    <p>Stoelen: **<?= htmlspecialchars(implode(', ', $group['stoelen'])) ?>**</p>
                    <p style="color:red;">Vervaltijd: **<?= date('H:i', strtotime($group['verval_tijd'])) ?>**</p>

                    <?php
                    // Genereer een string van de ID's gescheiden door komma's voor de betalingspagina
                    $res_ids_string = implode(',', $group['reservering_ids']);
                    ?>
                    <a href="index.php?page=betalen_klant&res_id=<?= htmlspecialchars($res_ids_string) ?>">Nu betalen</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="status-box betaald">
        <h2>Definitief Gereserveerd ✅</h2>
        <?php if (empty($definitieve_reserveringen)): ?>
            <p>U heeft momenteel geen definitieve reserveringen.</p>
        <?php else: ?>
            <?php
            // Groepeer op voorstelling om stoelen samen te voegen
            $grouped_def = [];
            foreach ($definitieve_reserveringen as $r) {
                $key = $r['film_titel'] . $r['starttijd'];
                if (!isset($grouped_def[$key])) {
                    $grouped_def[$key] = [
                        'titel' => $r['film_titel'],
                        'starttijd' => $r['starttijd'],
                        'stoelen' => []
                    ];
                }
                $grouped_def[$key]['stoelen'][] = $r['rij'] . $r['stoelnummer'];
            }
            ?>

            <?php foreach ($grouped_def as $group): ?>
                <div class="reservering-item">
                    <p class="titel"><?= htmlspecialchars($group['titel']) ?></p>
                    <p>Aanvang: **<?= date('d-m-Y H:i', strtotime($group['starttijd'])) ?>**</p>
                    <p>Stoelen: **<?= htmlspecialchars(implode(', ', $group['stoelen'])) ?>**</p>
                    <p style="color:green;">Status: **Betaald**</p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

</body>
</html>