<?php
session_start();
include("../connection/connection.php");

$wachtwoord = $_POST['wachtwoord'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
        $check->execute([':email' => $_POST['email']]);

        if ($check->rowCount() > 0) {
            $_SESSION['error'] = 'E-mailadres bestaat al.';
            header('Location: ../index.php?page=registreren');
            exit();
        };

        if (strlen($wachtwoord) < 8) {
            $_SESSION['error'] = "Wachtwoord moet minimaal 8 tekens bevatten.";
            header('Location: ../index.php?page=registreren');
            exit();

        } elseif (!preg_match('/[!@#$%^&*()_+{}\[\]:;<>,.?~\\/-]/', $wachtwoord)) {
            $_SESSION['error'] = "Wachtwoord moet minstens één speciaal teken bevatten.";
            header('Location: ../index.php?page=registreren');
            exit();
        }

        // Wachtwoord check
        if ($_POST['wachtwoord'] !== $_POST['wachtwoord2']) {
            $_SESSION['error'] = 'Wachtwoorden komen niet overeen.';
            header('Location: ../index.php?page=registreren');
            exit();
        }


        // Data verzamelen
        $hashedPassword = password_hash($_POST['wachtwoord'], PASSWORD_DEFAULT);
        $gebruikersnaam = !empty($_POST['gebruikersnaam'])
            ? $_POST['gebruikersnaam']
            : strtolower($_POST['voornaam'] . $_POST['achternaam'] . rand(100, 999));

        $sql = "INSERT INTO users 
            (email, wachtwoord, gebruikersnaam, voornaam, tussenvoegsel, achternaam, geboortedatum, geslacht, telefoonnummer, roleid)
            VALUES 
            (:email, :wachtwoord, :gebruikersnaam, :voornaam, :tussenvoegsel, :achternaam, :geboortedatum, :geslacht, :telefoonnummer, :roleid)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':email' => $_POST['email'],
            ':wachtwoord' => $hashedPassword,
            ':gebruikersnaam' => $gebruikersnaam,
            ':voornaam' => $_POST['voornaam'],
            ':tussenvoegsel' => $_POST['tussenvoegsel'] ?? null,
            ':achternaam' => $_POST['achternaam'],
            ':geboortedatum' => $_POST['geboortedatum'],
            ':geslacht' => $_POST['geslacht'],
            ':telefoonnummer' => $_POST['telefoonnummer'],
            ':roleid' => $_POST['roleid'] ?? 1
        ]);

        $_SESSION['user_id'] = $pdo->lastInsertId();

        $_SESSION['succes'] = 'Registratie succesvol! Je kunt nu inloggen.';
        header('Location: ../index.php?page=login');
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = 'Registratie mislukt: ' . $e->getMessage();

        header('Location: ../index.php?page=registreren');
        exit();
    }
}
