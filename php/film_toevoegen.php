<?php
session_start();
include '../connection/connection.php';

$titel = $_POST['titel'];
$beschrijving = $_POST['beschrijving'];
$cast = $_POST['cast'];
$directuer = $_POST['directeur'];
$releasedate = $_POST['releasedate'];
$lengte = $_POST['lengte'];
$genre = $_POST['genre'];
$locatie = $_POST['locatie'];

if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    throw new Exception("Fout bij uploaden van foto.");
}
$foto = file_get_contents($_FILES['foto']['tmp_name']);

$sql='INSERT INTO films (foto, titel, beschrijving, cast, directeur, releasedate, lengte, genre, locatie)
        VALUES (:foto, :titel, :beschrijving, :cast, :directeur, :releasedate, :lengte, :genre, :locatie)';
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':foto', $foto);
$stmt->bindParam(':titel', $titel);
$stmt->bindParam(':beschrijving', $beschrijving);
$stmt->bindParam(':cast', $cast);
$stmt->bindParam(':directeur', $directuer);
$stmt->bindParam(':releasedate', $releasedate);
$stmt->bindParam(':lengte', $lengte);
$stmt->bindParam(':genre', $genre);
$stmt->bindParam(':locatie', $locatie);

$stmt->execute();

$_SESSION['succes'] = "Film succesvol Toevoegen!";
header("Location: ../index.php?page=film_overzicht");
exit();


