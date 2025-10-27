<?php
include "connection/connection.php";

$sql = 'SELECT * FROM users WHERE roleid = 3';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$gebruikers = $stmt->fetchAll();
?>

<link rel="stylesheet" href="css/style.css">

<?php if (isset($_SESSION['error'])) { ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php } elseif (isset($_SESSION['succes'])) { ?>
    <div class="alert alert-succes"><?= $_SESSION['succes']; unset($_SESSION['succes']); ?></div>
<?php } ?>

<h1>Manager Beheer</h1>

<table class="beheer-table">
    <tr>
        <th>Voornaam</th>
        <th>Tussenvoegsel</th>
        <th>Achternaam</th>
        <th>E-mailadres</th>
        <th colspan="2">Acties</th>
    </tr>
    <?php if(empty($gebruikers)) { ?>
        <tr><td colspan="6">Geen gebruikers gevonden.</td></tr>
    <?php } else {
        foreach ($gebruikers as $gebruiker) { ?>
            <tr>
                <td><?= $gebruiker['voornaam'] ?></td>
                <td><?= $gebruiker['tussenvoegsel'] ?></td>
                <td><?= $gebruiker['achternaam'] ?></td>
                <td><?= $gebruiker['email'] ?></td>
                <td><a href="index.php?page=manager_beheren&id=<?= $gebruiker['user_id'] ?>" class="beheer-button">Bewerken</a></td>
                <td><span onclick="if(confirm('Weet je het zeker?')) window.location.href='php/manager_verwijderen.php?id=<?= $gebruiker['user_id'] ?>'" class="beheer-button">Verwijderen</span></td>
            </tr>
        <?php }
    } ?>
</table>

<a href="index.php?page=manager_toevoegen" class="button">Toevoegen</a>
