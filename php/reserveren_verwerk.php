<?php
session_start();
include "../connection/connection.php";

// -----------------------------------------------------------
// 1. INPUT VALIDATIE
// -----------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['reserveren'])) {
    die("❌ Ongeldige aanvraag.");
}

// Controleer of gebruiker is ingelogd (essentieel voor user_id)
if (!isset($_SESSION['user_id'])) {
    // Gebruiker is niet ingelogd; stuur door naar inlogpagina
    header("Location: ../index.php?page=login&error=Je moet ingelogd zijn om te reserveren.");
    exit;
}
$user_id = $_SESSION['user_id'];

// Gegevens uit POST
$film_id = $_POST['film_id'] ?? null;
$voorstelling_id = $_POST['voorstelling_id'] ?? null;
$selectedSeats = $_POST['selectedSeats'] ?? [];

if (!$voorstelling_id || empty($selectedSeats)) {
    die("⚠️ Kies een voorstelling en minimaal één stoel.");
}


try {
    $pdo->beginTransaction();
    $status_tijdelijk = $pdo->query("SELECT id FROM statusreserveer WHERE status='Tijdelijk'")->fetchColumn();

    if (!$status_tijdelijk) {
        throw new Exception("Status 'Tijdelijk' niet gevonden. Controleer de 'statusreserveer' tabel.");
    }

    $successCount = 0;

    // -----------------------------------------------------------
    // 3. TIJDELIJKE RESERVERING (INSERT)
    // -----------------------------------------------------------
    foreach ($selectedSeats as $stoel_id) {

        // Sanity Check: Is de stoel al definitief bezet (status 2)?
        $check_reserved = $pdo->prepare("
            SELECT id FROM gereserveerd 
            WHERE stoel_id = :stoel_id 
            AND voorstelling_id = :voorstelling_id 
            AND statusID = (SELECT id FROM statusreserveer WHERE status='gereserveerd') 
            LIMIT 1 FOR UPDATE
        ");
        $check_reserved->execute([':stoel_id' => $stoel_id, ':voorstelling_id' => $voorstelling_id]);

        if ($check_reserved->rowCount() == 0) {
            $stmt = $pdo->prepare("
                INSERT INTO gereserveerd (user_id, statusID, verval_tijd, voorstelling_id, stoel_id)
                VALUES (:user_id, :status_id, NOW() + INTERVAL 10 MINUTE, :voorstelling_id, :stoel_id)
            ");

            $stmt->execute([
                ':user_id' => $user_id,
                ':status_id' => $status_tijdelijk,
                ':voorstelling_id' => $voorstelling_id,
                ':stoel_id' => $stoel_id
            ]);

            $successCount++;
        }
    }

    $pdo->commit();

    if ($successCount > 0) {
        $_SESSION['temp_user_id'] = $user_id;
        $_SESSION['temp_voorstelling_id'] = $voorstelling_id;
        $_SESSION['temp_selected_seats'] = $selectedSeats;

        header("Location: ../index.php?page=betalen_klant&voorstelling_id=" . $voorstelling_id);
    } else {
        header("Location: ../index.php?page=stoelen_kiezen&film_id={$film_id}&voorstelling_id={$voorstelling_id}&error=Stoelen waren niet meer beschikbaar.");
    }
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Fout bij reserveren: " . $e->getMessage());
    die("💥 Fout bij reserveren: Neem contact op met de beheerder.");
}
?>