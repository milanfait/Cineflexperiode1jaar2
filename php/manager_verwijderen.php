<?php

include '../connection/connection.php';

$id = $_GET['id'];

$sql='DELETE FROM users WHERE user_id = :id';
$stmtverwijderen = $pdo->prepare($sql);
$stmtverwijderen->bindValue(':id', $id);
$stmtverwijderen->execute();

$_SESSION['succes'] = "Medewerker succesvol bijgewerkt!";
header("Location: ../index.php?page=admin_overzicht");
exit();