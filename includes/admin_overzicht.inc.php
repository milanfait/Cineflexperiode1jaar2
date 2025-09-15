<?php

include "connection/connection.php";

$sql='SELECT * FROM users WHERE roleid = 3';
$stmt=$pdo->prepare($sql);
$stmt->execute();
$gebruikers = $stmt->fetchAll();

if (isset($_SESSION['error'])) {
    ?><div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php } else if (isset($_SESSION['succes'])){ ?>
    <div class="alert succes"><?php echo $_SESSION['succes']; unset($_SESSION['succes']); ?></div>
<?php } ?>


<h1>Manager Beheer</h1>

<table>
    <tr>
        <th>Voornaam</th>
        <th>Tussenvoegsel</th>
        <th>Achternaam</th>
        <th>E-mailadres</th>
        <th colspan="2"></th>

    </tr>

    <?php
    foreach ($gebruikers as $gebruiker) {
        echo '<tr>';
        echo '<td>'. $gebruiker['voornaam'] .'</td>';
        echo '<td>'. $gebruiker['tussenvoegsel'] .'</td>';
        echo '<td>'. $gebruiker['achternaam'] .'</td>';
        echo '<td>'. $gebruiker['email'] .'</td>';
        echo '<td>
                <a href="index.php?page=manager_beheren&id='. $gebruiker['user_id'].'">
                      Bewerken
                </a>
             </td>';
        echo '<td>
                <span onClick="onClickFn('. $gebruiker['user_id'] .')">Verwijderen</span>
            </td>';
        echo '</tr>';
    }
    ?>

</table>

<a href="index.php?page=manager_toevoegen" class="button">
    Toevoegen
</a>

<script>

    function onClickFn(id) {
        if(confirm('weet je het zeker ?')) {
            console.log('yes');
            window.location.href = 'php/manager_verwijderen.php?id=' + id
        } else {
            console.log('no');
        }
    }

</script>
