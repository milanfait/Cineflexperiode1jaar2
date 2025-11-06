<?php
include "connection/connection.php";

$sql = 'SELECT * 
        FROM films AS F
        INNER JOIN genre AS G ON F.genre = G.genre_id 
        ORDER BY F.titel ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$films = $stmt->fetchAll();
?>

<link rel="stylesheet" href="css/style.css">

<?php if (isset($_SESSION['error'])) { ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php } elseif (isset($_SESSION['succes'])) { ?>
    <div class="alert alert-succes"><?= $_SESSION['succes']; unset($_SESSION['succes']); ?></div>
<?php } ?>

<h1>Films Beheer</h1>

<table class="beheer-table">
    <tr>
        <th>Foto</th>
        <th>Film naam</th>
        <th>Cast</th>
        <th>Regisseur</th>
        <th>Releasedate</th>
        <th>Lengte</th>
        <th>Genre</th>
        <th>Locatie</th>
        <th>Acties</th>
    </tr>
    <?php if(empty($films)) { ?>
        <tr><td colspan="9">Geen films gevonden.</td></tr>
    <?php } else {
        foreach ($films as $film) { ?>
            <tr>
                <td>
                    <?php if (!empty($film['foto'])) { ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>" class="table-img-fixed">
                    <?php } else { echo 'Geen foto'; } ?>
                </td>

                <td><?= $film['titel'] ?></td>
                <td><?= $film['cast'] ?></td>
                <td><?= $film['directeur'] ?></td>
                <td><?= $film['releasedate'] ?></td>
                <td><?= $film['lengte'] ?></td>
                <td><?= $film['genre_naam'] ?></td>
                <td><?= $film['locatie'] ?></td>
                <td>
                    <a href="index.php?page=film_beheren&id=<?= $film['id'] ?>">Bewerken</a>

                    <span onclick="if(confirm('Weet je het zeker?')) window.location.href='php/film_verwijderen.php?id=<?= $film['id'] ?>'" class="beheer-button">Verwijderen</span>
                </td>
            </tr>
        <?php }
    } ?>
</table>

<a href="index.php?page=film_toevoegen" class="button">Toevoegen</a>

<script>

    function onClickFn(id) {
        if(confirm('weet je het zeker ?')) {
            console.log('yes');
            window.location.href = 'php/film_verwijderen.php?id=' + id
        } else {
            console.log('no');
        }
    }
</script>


