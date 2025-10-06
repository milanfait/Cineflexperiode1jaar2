<?php
session_start();
include '../connection/connection.php';

$id=$_GET['genreid'];

$sql='DELETE FROM genre WHERE genre_id=:id';
$stmt=$pdo->prepare($sql);
$stmt->bindParam(':id',$id);
$stmt->execute();

$_SESSION['succes'] = "Genre succesvol verwijderen!";
header("Location: ../index.php?page=genre_overzicht");
exit();
