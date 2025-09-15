<?php
session_start();
include '../connection/connection.php';

$voornaam = $_POST["vnaam"];
$tussenvoegsel = $_POST["tussenvoegsel"];
$achternaam = $_POST["anaam"];
$telefoonnummer = $_POST["telefoonnummer"];
$geboortedatum = $_POST["geboortedatum"];
$geslacht = $_POST["geslacht"];
$gebruikersnaam = $_POST["gebruikersnaam"];
$email = $_POST["email"];
$wachtwoord = $_POST["wachtwoord"];
$roleid = $_POST["roleid"];

try {
    $sql = "INSERT INTO users 
            (voornaam, tussenvoegsel, achternaam, telefoonnummer, geboortedatum, geslacht, gebruikersnaam, email, wachtwoord, roleid)
            VALUES 
            (:voornaam, :tussenvoegsel, :achternaam, :telefoonnummer, :geboortedatum, :geslacht, :gebruikersnaam, :email, :wachtwoord, :roleid)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':voornaam', $voornaam);
    $stmt->bindParam(':tussenvoegsel', $tussenvoegsel);
    $stmt->bindParam(':achternaam', $achternaam);
    $stmt->bindParam(':telefoonnummer', $telefoonnummer);
    $stmt->bindParam(':geboortedatum', $geboortedatum);
    $stmt->bindParam(':geslacht', $geslacht);
    $stmt->bindParam(':gebruikersnaam', $gebruikersnaam);
    $stmt->bindParam(':email', $email);

    if (strlen($wachtwoord) < 8) {
        $_SESSION['error'] = "Wachtwoord moet minimaal 8 tekens bevatten.";
        header('Location: ../index.php?page=manager_toevoegen');
        exit();

    } elseif (!preg_match('/[!@#$%^&*()_+{}\[\]:;<>,.?~\\/-]/', $wachtwoord)) {
        $_SESSION['error'] = "Wachtwoord moet minstens één speciaal teken bevatten.";
        header('Location: ../index.php?page=manager_toevoegen');
        exit();
    }
    if (!empty($wachtwoord)) {
        $hashedPassword = password_hash($wachtwoord, PASSWORD_DEFAULT);
        $stmt->bindParam(':wachtwoord', $hashedPassword);
    } else {
        $stmt->bindValue(':wachtwoord', null);
    }

    $stmt->bindParam(':roleid', $roleid, PDO::PARAM_INT);
    $stmt->execute();

    $_SESSION['success'] = "Gebruiker succesvol toegevoegd!";
    header("Location: ../index.php?page=admin_overzicht");
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = $e->getMessage();
    header("Location: ../index.php?page=admin_overzicht");
    exit;
}