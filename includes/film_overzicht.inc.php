<?php

include "connection/connection.php";

$sql='SELECT * 
        FROM films AS F
        INNER JOIN genre AS G ON F.genre = G.genre_id 
        ORDER BY F.titel ASC';
$stmt=$pdo->prepare($sql);
$stmt->execute();
$films = $stmt->fetchAll();

if (isset($_SESSION['error'])) {
    ?><div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php } else if (isset($_SESSION['succes'])){ ?>
    <div class="alert succes"><?php echo $_SESSION['succes']; unset($_SESSION['succes']); ?></div>
<?php } ?>

<h1>Films Beheer</h1>

<table>
    <tr>
        <th>Foto</th>
        <th>Film naam</th>
<!--        <th>Beschrijving</th>-->
        <th>Cast</th>
        <th>Directeur</th>
        <th>releasedate</th>
        <th>lengte</th>
        <th>genre</th>
        <th>locatie</th>
        <th colspan="2"></th>

    </tr>

    <?php
    if(!isset($films)){
        ?>
    <tr>
        <td colspan="11">Geen producten gevonden in deze categorie.</td>
    </tr>

    <?php
    }else {
        foreach ($films as $film) {
            echo '<tr>';
            if (!empty($film['foto'])) {
                echo '<td><img src="data:image/jpeg;base64,' . base64_encode($film['foto']) . '" width="100" style="width: 100%; height: 70px;"/></td>';
            } else {
                echo '<td>Geen foto</td>';
            }
            echo '<td>' . $film['titel'] . '</td>';
//            echo '<td>' . $film['beschrijving'] . '</td>';
            echo '<td>' . $film['cast'] . '</td>';
            echo '<td>' . $film['directeur'] . '</td>';
            echo '<td>' . $film['releasedate'] . '</td>';
            echo '<td>' . $film['lengte'] . '</td>';
            echo '<td>' . $film['genre_naam'] . '</td>';
            echo '<td>' . $film['locatie'] . '</td>';
            echo '<td>
                <a href="index.php?page=film_beheren&id=' . $film['id'] . '">
                      Bewerken
                </a>
             </td>';
            echo '<td>
                <span onClick="onClickFn(' . $film['id'] . ')">Verwijderen</span>
            </td>';
            echo '</tr>';
        }
    }
    ?>

</table>

<a href="index.php?page=film_toevoegen" class="button">
    Toevoegen
</a>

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
