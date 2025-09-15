<?php
session_start();

include '../connection/connection.php';

$id=$_POST['id'];
$voornaam=$_POST["vnaam"];
$tussenvoegsel=$_POST["tussenvoegsel"];
$achternaam=$_POST["anaam"];
$telefoonnummer=$_POST["telefoonnummer"];
$email=$_POST["email"];
$wachtwoord=$_POST["nieuw_wachtwoord"];

try{

    $sql='UPDATE users 
            SET voornaam= :voornaam, 
                tussenvoegsel=:tussenvoegsel,
                achternaam=:achternaam,
                telefoonnummer=:telefoonnummer,
                email= :email';

    // Alleen toevoegen als er een nieuw wachtwoord is ingevuld
    if(!empty($wachtwoord)){
        $sql .= ", wachtwoord = :wachtwoord";
    }
    $sql .= ' WHERE user_id = :id';

    $stmt=$pdo->prepare($sql);
    $stmt->bindParam(':voornaam', $voornaam);
    $stmt->bindParam(':tussenvoegsel', $tussenvoegsel);
    $stmt->bindParam(':achternaam', $achternaam);
    $stmt->bindParam(':telefoonnummer', $telefoonnummer);
    $stmt->bindParam(':email', $email);

    if(!empty($wachtwoord)){
        // Wachtwoord hashen
        $hashedPassword = password_hash($wachtwoord, PASSWORD_DEFAULT);
        $stmt->bindParam(':wachtwoord', $hashedPassword);
    }

    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $_SESSION['succes'] = "Medewerker succesvol bijgewerkt!";
    header('Location: ../index.php?page=admin_overzicht');
    exit;

}catch(PDOException $e){
    $_SESSION['error'] = $e->getMessage();
    header('Location: ../index.php?page=admin_overzicht');
    exit;
};
