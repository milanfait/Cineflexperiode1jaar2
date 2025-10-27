<?php
include "connection/connection.php";

$sql = 'SELECT * FROM genre ORDER BY genre_naam ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$genres = $stmt->fetchAll();
?>

<link rel="stylesheet" href="css/style.css">

<?php if (isset($_SESSION['error'])) { ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php } elseif (isset($_SESSION['succes'])) { ?>
    <div class="alert alert-succes"><?= $_SESSION['succes']; unset($_SESSION['succes']); ?></div>
<?php } ?>

<h1>Genre overzicht</h1>

<a href="index.php?page=genre_toevoegen" class="button">Toevoegen</a>

<table class="beheer-table">
    <tr>
        <th>Genre</th>
        <th>Acties</th>
    </tr>
    <?php if(empty($genres)) { ?>
        <tr><td colspan="2">Geen genres gevonden.</td></tr>
    <?php } else {
        foreach($genres as $genre) { ?>
            <tr>
                <td><?= $genre['genre_naam'] ?></td>
                <td>
                    <span onclick="if(confirm('Weet je zeker dat je deze categorie wilt verwijderen?')) location.href='php/genre_verwijderen.php?genreid=<?= $genre['genre_id'] ?>'" class="beheer-button"><i class="far fa-trash-alt"></i> Verwijderen</span>
                </td>
            </tr>
        <?php }
    } ?>
</table>
