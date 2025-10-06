<?php
session_start();
include '../connection/connection.php';

$id = $_POST['id'];

$titel = $_POST['titel'];
$beschrijving = $_POST['beschrijving'];
$cast = $_POST['cast'];
$directeur = $_POST['directeur'];
$releasedate = $_POST['releasedate'];
$lengte = $_POST['lengte'];
$genre = $_POST['genre'];
$locatie = $_POST['locatie'];

// Controleer of er een nieuwe foto is geüpload
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $fotoTmpPath = $_FILES['foto']['tmp_name'];
    $foto = file_get_contents($fotoTmpPath);

    $sql = 'UPDATE films 
            SET foto = :foto,
                titel = :titel, 
                beschrijving = :beschrijving, 
                cast = :cast, 
                directeur = :directeur, 
                releasedate = :releasedate, 
                lengte = :lengte, 
                genre = :genre,
                locatie = :locatie
            WHERE id = :id';

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':foto', $foto, PDO::PARAM_LOB);

} else {
    // Als er geen nieuwe foto is, update alles behalve foto
    $sql = 'UPDATE films 
            SET titel = :titel, 
                beschrijving = :beschrijving, 
                cast = :cast, 
                directeur = :directeur, 
                releasedate = :releasedate, 
                lengte = :lengte, 
                genre = :genre,
                locatie = :locatie
            WHERE id = :id';

    $stmt = $pdo->prepare($sql);
}

$stmt->bindParam(':titel', $titel);
$stmt->bindParam(':beschrijving', $beschrijving);
$stmt->bindParam(':cast', $cast);
$stmt->bindParam(':directeur', $directeur);
$stmt->bindParam(':releasedate', $releasedate);
$stmt->bindParam(':lengte', $lengte);
$stmt->bindParam(':genre', $genre);
$stmt->bindParam(':locatie', $locatie);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);

$stmt->execute();

$_SESSION['succes'] = "Film succesvol bijgewerkt!";
header("Location: ../index.php?page=film_overzicht");
exit();