<?php
session_start();

include '../connection/connection.php';

$genre=$_POST["genre"];

$sql='INSERT INTO genre (genre_naam) VALUES(:genre)';
$stmt=$pdo->prepare($sql);
$stmt->bindParam(':genre',$genre);
$stmt->execute();

$_SESSION['succes'] = "Genre succesvol toevoegen!";
header("Location: ../index.php?page=genre_overzicht");
exit();