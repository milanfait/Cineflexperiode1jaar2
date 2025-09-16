<?php

include '../connection/connection.php';

$id = $_GET['id'];

$sql='DELETE FROM films WHERE id = :id';
$stmtverwijderen = $pdo->prepare($sql);
$stmtverwijderen->bindValue(':id', $id);
$stmtverwijderen->execute();

$_SESSION['succes'] = "Film succesvol bijgewerkt!";
header("Location: ../index.php?page=film_overzicht");
exit();