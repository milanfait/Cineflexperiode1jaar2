<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Pas dit pad aan als de include anders is, maar in de meeste gevallen is het 'connection/connection.php'
include "connection/connection.php";

// Toegang beperken tot medewerkers (Gebruik de session key die je echt gebruikt, hier 'role' aangenomen)
$allowed_roles = ['2', '3', '4'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    // Dit zorgt ervoor dat je alleen de melding krijgt als je deze code direct draait buiten de include
    if (basename($_SERVER['PHP_SELF']) == 'reserveren.inc.php') {
        echo "<p>Geen toegang</p>";
        exit;
    }
}

// Status-ID ophalen: ID 2 ('gereserveerd') wordt gebruikt voor de definitieve baliereservering.
$status_gereserveerd = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn();
// Als je een tijdelijke reservering wilt maken (om later te betalen), moet je de status 'bezig' (ID 1) gebruiken
// $status_tijdelijk = $pdo->query("SELECT id FROM statusreserveer WHERE status='bezig'")->fetchColumn();


// Voorstellingen ophalen
$voorstellingen = $pdo->query("
    SELECT v.id, f.titel, v.zaalnummer, v.starttijd
    FROM voorstellingen v
    JOIN films f ON v.film_id = f.id
    ORDER BY v.starttijd ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Variabelen initialiseren
$message = '';
// Zorg ervoor dat de POST/GET data wordt opgehaald om selectie te behouden
$selectedVoorstelling = $_POST['voorstelling_id'] ?? ($_GET['voorstelling_id'] ?? null);
$klant_naam = $_POST['klant_naam'] ?? '';
$klant_email = $_POST['klant_email'] ?? '';
$selectedSeats = $_POST['selectedSeats'] ?? [];

$stoelen = [];
$zaalnummer = '';

// Stoelen ophalen
if ($selectedVoorstelling) {
    // Haal de stoelen direct op basis van voorstelling_id en beschikbaarheid
    $stmt = $pdo->prepare("
        SELECT id, rij, stoelnummer, beschikbaar 
        FROM stoelen 
        WHERE voorstelling_id = :vid 
        ORDER BY rij, stoelnummer
    ");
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
            $successCount = 0;

            // ✅ BEREKEN DE VERVALTIJD: Zet de vervaltijd ver in de toekomst (bijv. 1 dag)
            // Dit geeft aan dat de baliereservering (status='gereserveerd') als definitief geldt.
            $verval_tijd = date('Y-m-d H:i:s', strtotime('+1 day'));

            foreach ($selectedSeats as $stoel_id) {

                // 1. Controleer of de stoel nog beschikbaar is (en vergrendel de rij)
                $check = $pdo->prepare("SELECT beschikbaar FROM stoelen WHERE id=:id FOR UPDATE");
                $check->execute([':id' => $stoel_id]);
                $vrij = $check->fetchColumn();

                if ($vrij == 1) {

                    // 2. MARKEREN ALS ONBESCHIKBAAR in de 'stoelen' tabel
                    $pdo->prepare("UPDATE stoelen SET beschikbaar=0 WHERE id=:id")->execute([':id' => $stoel_id]);

                    // 3. INVOEREN in de 'gereserveerd' tabel met alle noodzakelijke kolommen
                    $stmt = $pdo->prepare("
                        INSERT INTO gereserveerd (user_id, statusID, verval_tijd, voorstelling_id, stoel_id)
                        VALUES (NULL, :status, :verval, :vid, :stoelid)
                    ");
                    // LET OP: user_id = NULL betekent een gastreservering,
                    // aangezien de naam/email niet in deze tabel horen (volgens je ERD).
                    $stmt->execute([
                        ':status' => $status_gereserveerd,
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