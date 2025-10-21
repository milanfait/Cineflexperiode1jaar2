<?php
session_start();
include "../connection/connection.php";

// ✅ Check login
$userid = $_SESSION['user_id'] ?? null;
if (!$userid) {
    die("❌ Je moet ingelogd zijn om te reserveren.");
}

// ✅ Check formulier
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['reserveren'])) {
    die("❌ Ongeldige aanvraag.");
}

// ✅ Ophalen van gegevens
$film_id = $_POST['film_id'] ?? null;
$info_id = $_POST['voorstelling_id'] ?? null;

if (empty($film_id) || empty($info_id)) {
    die("⚠️ Kies een film en voorstelling.");
}

// ✅ Film & voorstelling valideren
$stmt = $pdo->prepare("SELECT id FROM films WHERE id = :id");
$stmt->execute([':id' => $film_id]);
if (!$stmt->fetch()) die("❌ Ongeldige film-ID.");

$stmt = $pdo->prepare("SELECT id FROM reserveren_info WHERE id = :id");
$stmt->execute([':id' => $info_id]);
if (!$stmt->fetch()) die("❌ Ongeldige voorstelling-ID.");

// ✅ Opslaan in database
try {
    $sql = "INSERT INTO reserveren (film_id, info_id, user_id)
            VALUES (:film_id, :info_id, :user_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':film_id' => $film_id,
        ':info_id' => $info_id,
        ':user_id' => $userid
    ]);

    header("Location: ../index.php?page=home");
    exit;
} catch (PDOException $e) {
    die("💥 Databasefout: " . $e->getMessage());
}
