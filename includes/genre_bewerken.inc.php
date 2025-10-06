<?php

include "connection/connection.php";

$id = $_GET['genreid'];

$sql = "SELECT * FROM genre WHERE genre_id=:id";
$stmt=$pdo->prepare($sql);
$stmt->BindParam("id",$id);
$stmt->execute();

$genre = $stmt->fetch();

?>
<h1>Genre Bewerken</h1>

<form action="php/genre_bewerken.php" method="post" class="registreren">
    <input type="hidden" name="genreid" value="<?= $genre['genre_id'] ?>" >
    <div class="form-group">
        <label for="foto">Genre naam *</label>
        <input type="text" name="genre" value="<?= $genre['genre_naam'] ?>" required>
    </div>

    <button type="submit" class="aanmelden_login">Opslaan</button>

    <a href="index.php?page=genre_overzicht" class="button">Annuleren</a>
</form>