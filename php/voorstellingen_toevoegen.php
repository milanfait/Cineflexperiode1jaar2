<link rel="stylesheet" href="../css/style.css">

<?php

if(isset($_POST['submit'])){
    $film_id = $_POST['film_id'];
    $zaalnummer = $_POST['zaalnummer'];
    $starttijd = $_POST['starttijd'];
    $eindtijd = $_POST['eindtijd'];

    // Controle: eindtijd > starttijd
    if(strtotime($eindtijd) <= strtotime($starttijd)){
        echo "<p>Fout: Eindtijd moet later zijn dan starttijd.</p>";
        exit;
    }

    // Check op overlappende voorstellingen in dezelfde zaal
    $stmt = $pdo->prepare("
        SELECT * FROM voorstellingen
        WHERE zaalnummer = ?
        AND (
            (starttijd <= ? AND eindtijd > ?) OR
            (starttijd < ? AND eindtijd >= ?) OR
            (starttijd >= ? AND eindtijd <= ?)
        )
    ");
    $stmt->execute([$zaalnummer, $starttijd, $starttijd, $eindtijd, $eindtijd, $starttijd, $eindtijd]);
    $conflict = $stmt->fetch();

    if($conflict){
        echo "<p>Fout: Er is al een voorstelling in deze zaal tijdens deze tijd.</p>";
    } else {
        // Geen conflict → voeg toe
        $insert = $pdo->prepare("INSERT INTO voorstellingen (film_id, zaalnummer, starttijd, eindtijd) VALUES (?, ?, ?, ?)");
        $insert->execute([$film_id, $zaalnummer, $starttijd, $eindtijd]);
        echo "<p>Voorstelling succesvol toegevoegd!</p>";
    }
}
?>
