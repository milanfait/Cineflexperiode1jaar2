<?php
session_start();

include '../connection/connection.php';

$genre=$_POST["genre"];
$id=$_POST["genreid"];

$sql='UPDATE genre SET genre_naam=:genre WHERE genre_id=:id';
$stmt=$pdo->prepare($sql);
$stmt->bindParam(':genre',$genre);
$stmt->bindParam(':id',$id);
$stmt->execute();

$_SESSION['succes'] = "Genre succesvol bewerken!";
header("Location: ../index.php?page=genre_overzicht");
exit();
