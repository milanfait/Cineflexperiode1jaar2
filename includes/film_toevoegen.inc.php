<?php

include "connection/connection.php";

$sql = 'SELECT * FROM genre';
$stmt = $pdo->prepare($sql);
$stmt -> execute();

$genres = $stmt->fetchAll();

?>
<h1>Film Toevoegen</h1>

<form action="php/film_toevoegen.php" method="post" class="registreren" enctype="multipart/form-data">

    <div class="form-group">
        <label for="foto">Filmfoto *</label>
        <input type="file" name="foto" id="foto" accept="image/*" required>
    </div>

    <div class="form-group">
        <label>Film naam *</label>
        <input type="text" name="titel" required>
    </div>

    <div class="form-group">
        <label>Beschrijving *</label>
        <input type="text" name="beschrijving" required>
    </div>

    <div class="form-group">
        <label>Cast *</label>
        <input type="text" name="cast" required>
    </div>

    <div class="form-group">
        <label>Directuer *</label>
        <input type="text" name="directeur" required>
    </div>

    <div class="form-group">
        <label>Releasedate *</label>
        <input type="date" name="releasedate" required>
    </div>

    <div class="form-group">
        <label>Lengte *</label>
        <input type="text" name="lengte" required>
    </div>

    <div class="form-group">
        <label>Genre *</label>
        <select name="genre" required>
            <option value="" selected>-- Kies een genre --</option>
            <?php foreach ($genres as $genre) { ?>
                <option value="<?= $genre['genre_id'] ?>">
                    <?= htmlspecialchars($genre['genre_naam']) ?>
                </option>
            <?php } ?>
        </select>
    </div>


    <div class="form-group">
        <label>Locatie *</label>
        <input type="number" name="locatie" required>
    </div>

    <button type="submit" class="aanmelden_login">Toevoegen</button>

    <a href="index.php?page=film_overzicht" class="button">Annuleren</a>
</form>