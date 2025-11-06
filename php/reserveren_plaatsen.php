<?php
session_start();
include "../connection/connection.php";

// ✅ Check formulier
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['reserveren'])) {
    die("❌ Ongeldige aanvraag.");
}

// ✅ Ophalen van gegevens
$film_id = $_POST['film_id'] ?? null;

if (empty($film_id)) {
    die("⚠️ Kies een film.");
}

// ✅ Film valideren
$stmt = $pdo->prepare("SELECT id FROM films WHERE id = :id");
$stmt->execute([':id' => $film_id]);
if (!$stmt->fetch()) die("❌ Ongeldige film-ID.");

// ✅ Status-ID ophalen voor 'gereserveerd'
$status_gereserveerd = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn();

// ✅ Opslaan in de gereserveerd tabel
try {
    $sql = "INSERT INTO gereserveerd (FKfilmid, statusID) VALUES (:film_id, :status_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':film_id' => $film_id,
        ':status_id' => $status_gereserveerd
    ]);

    // Redirect naar betaalpagina
    header("Location: ../index.php?page=betalen");
    exit;
} catch (PDOException $e) {
    die("💥 Databasefout: " . $e->getMessage());
}
?>
x