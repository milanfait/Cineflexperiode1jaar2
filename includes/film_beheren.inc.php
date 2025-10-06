<?php

include "connection/connection.php";

$id=$_GET["id"];

$sql = 'SELECT * FROM genre';
$stmt = $pdo->prepare($sql);
$stmt->execute();

$genres = $stmt->fetchAll();


$sql = 'SELECT * 
        FROM films AS F
        INNER JOIN genre AS G ON F.genre = G.genre_id
        WHERE F.id=:id';
$stmt = $pdo->prepare($sql);
$stmt -> bindParam(':id',$id);
$stmt -> execute();

$film = $stmt->fetch();

?>
<h1>Film Bewerken</h1>

<form action="php/film_bewerken.php" method="post" class="registreren" enctype="multipart/form-data">
    <input type="hidden" name='id' value="<?= $id ?>">

    <div class="form-group">
        <label for="foto">Filmfoto </label>
        <input type="file" name="foto" id="foto" accept="image/*" >
    </div>

    <div class="form-group">
        <label>Film naam *</label>
        <input type="text" name="titel" value="<?= $film['titel'] ?>" required>
    </div>

    <div class="form-group">
        <label>Beschrijving *</label>
        <textarea name="beschrijving" required><?= $film['beschrijving'] ?></textarea>
    </div>

    <div class="form-group">
        <label>Cast *</label>
        <input type="text" name="cast" value="<?= $film['cast'] ?>"  required>
    </div>

    <div class="form-group">
        <label>Directuer *</label>
        <input type="text" name="directeur" value="<?= $film['directeur'] ?>"   required>
    </div>

    <div class="form-group">
        <label>Releasedate *</label>
        <input type="date" name="releasedate" value="<?= $film['releasedate'] ?>"   required>
    </div>

    <div class="form-group">
        <label>Lengte *</label>
        <input type="text" name="lengte" value="<?= $film['lengte'] ?>"   required>
    </div>

<!--    <div class="form-group">-->
<!--        <label>Genre *</label>-->
<!--        <input type="text" name="genre" value="--><?php //= $film['genre'] ?><!--"   required>-->
<!--    </div>-->
    <div class="form-group">
        <label>Genre *</label>
        <select name="genre" required>
            <?php foreach ($genres as $genre) { ?>
                <option value="<?= $genre['genre_id'] ?>" <?= $genre['genre_id'] == $film['genre'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($genre['genre_naam']) ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Locatie *</label>
        <input type="number" name="locatie" value="<?= $film['locatie'] ?>"   required>
    </div>

    <button type="submit" class="aanmelden_login">Opslaan</button>

    <a href="index.php?page=film_overzicht" class="button">Annuleren</a>
</form>