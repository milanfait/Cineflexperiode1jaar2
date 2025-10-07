<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$allowed_roles = ['3','4']; // use strings if session stores strings

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    echo "<p>Geen toegang</p>";
    exit;
}



$voorstellingBezetting = $pdo->query("
    SELECT 
        s.voorstelling_id,
        v.zaalnummer,
        COUNT(s.id) AS totaal_stoelen,
        SUM(CASE WHEN s.beschikbaar = 0 THEN 1 ELSE 0 END) AS verkochte_kaartjes,
        (SUM(CASE WHEN s.beschikbaar = 0 THEN 1 ELSE 0 END)/COUNT(s.id))*100 AS bezettingsgraad
    FROM stoelen s
    JOIN voorstellingen v ON s.voorstelling_id = v.id
    GROUP BY s.voorstelling_id
")->fetchAll(PDO::FETCH_ASSOC);

// Berekenen gemiddelde per zaal
$bezettingPerZaal = [];
$zaalData = [];
foreach($voorstellingBezetting as $row){
    $zaal = $row['zaalnummer'];
    if(!isset($zaalData[$zaal])){
        $zaalData[$zaal] = ['bezetting_totaal' => 0, 'voorstellingen' => 0, 'verkochte_kaartjes' => 0, 'totaal_stoelen' => 0];
    }
    $zaalData[$zaal]['bezetting_totaal'] += $row['bezettingsgraad'];
    $zaalData[$zaal]['voorstellingen'] += 1;
    $zaalData[$zaal]['verkochte_kaartjes'] += $row['verkochte_kaartjes'];
    $zaalData[$zaal]['totaal_stoelen'] += $row['totaal_stoelen'];
}

// Gemiddelde berekenen
foreach($zaalData as $zaal => $data){
    $bezettingPerZaal[] = [
        'zaalnummer' => $zaal,
        'verkochte_kaartjes' => $data['verkochte_kaartjes'],
        'totaal_stoelen' => $data['totaal_stoelen'],
        'bezettingsgraad' => $data['bezetting_totaal'] / $data['voorstellingen']
    ];
}

// --- Gemiddelde bezettingsgraad per film ---
// Berekenen per voorstelling
$voorstellingFilm = $pdo->query("
    SELECT 
        s.voorstelling_id,
        f.titel,
        COUNT(s.id) AS totaal_stoelen,
        SUM(CASE WHEN s.beschikbaar = 0 THEN 1 ELSE 0 END) AS verkochte_kaartjes,
        (SUM(CASE WHEN s.beschikbaar = 0 THEN 1 ELSE 0 END)/COUNT(s.id))*100 AS bezettingsgraad
    FROM stoelen s
    JOIN voorstellingen v ON s.voorstelling_id = v.id
    JOIN films f ON v.film_id = f.id
    GROUP BY s.voorstelling_id
")->fetchAll(PDO::FETCH_ASSOC);

// Gemiddelde per film berekenen
$bezettingPerFilm = [];
$filmData = [];
foreach($voorstellingFilm as $row){
    $titel = $row['titel'];
    if(!isset($filmData[$titel])){
        $filmData[$titel] = ['bezetting_totaal' => 0, 'voorstellingen' => 0, 'verkochte_kaartjes' => 0, 'totaal_stoelen' => 0];
    }
    $filmData[$titel]['bezetting_totaal'] += $row['bezettingsgraad'];
    $filmData[$titel]['voorstellingen'] += 1;
    $filmData[$titel]['verkochte_kaartjes'] += $row['verkochte_kaartjes'];
    $filmData[$titel]['totaal_stoelen'] += $row['totaal_stoelen'];
}

foreach($filmData as $titel => $data){
    $bezettingPerFilm[] = [
        'titel' => $titel,
        'verkochte_kaartjes' => $data['verkochte_kaartjes'],
        'totaal_stoelen' => $data['totaal_stoelen'],
        'bezettingsgraad' => $data['bezetting_totaal'] / $data['voorstellingen']
    ];
}
?>

<h1>📊 Managementdata</h1>

<h2>Gemiddelde bezettingsgraad per zaal</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Zaalnummer</th>
        <th>Verkochte kaartjes</th>
        <th>Totaal stoelen</th>
        <th>Bezettingsgraad (%)</th>
    </tr>
    <?php foreach($bezettingPerZaal as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['zaalnummer']) ?></td>
            <td><?= intval($r['verkochte_kaartjes']) ?></td>
            <td><?= intval($r['totaal_stoelen']) ?></td>
            <td><?= number_format($r['bezettingsgraad'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Gemiddelde bezettingsgraad per film</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Film</th>
        <th>Verkochte kaartjes</th>
        <th>Totaal stoelen</th>
        <th>Bezettingsgraad (%)</th>
    </tr>
    <?php foreach($bezettingPerFilm as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['titel']) ?></td>
            <td><?= intval($r['verkochte_kaartjes']) ?></td>
            <td><?= intval($r['totaal_stoelen']) ?></td>
            <td><?= number_format($r['bezettingsgraad'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
