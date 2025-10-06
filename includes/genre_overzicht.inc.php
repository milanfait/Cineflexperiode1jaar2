<?php
include "connection/connection.php";


$sql='SELECT * FROM genre';
$stmt=$pdo->prepare($sql);
$stmt->execute();
$genres = $stmt->fetchAll();

if (isset($_SESSION['error'])) {
    ?><div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php } else if (isset($_SESSION['succes'])){ ?>
    <div class="alert succes"><?php echo $_SESSION['succes']; unset($_SESSION['succes']); ?></div>
<?php } ?>
<div>
    <h1>Genre overzicht</h1>
    <button class="button" onclick="location.href='index.php?page=genre_toevoegen'">Toevoegen</i></button>
</div>

<?php foreach($genres as $genre) {?>
    <div>
        <button class="categorieButton" onclick="location.href='index.php?page=homepage'">
            <?=$genre['genre_naam']?>
        </button>
        <button class="categorieEditButton" onclick="location.href='index.php?page=genre_bewerken&genreid=<?=$genre['genre_id']?>'">
            <i class="far fa-edit"></i>
        </button>
        <button class="categorieDeleteButton" onclick="return confirmDelete('<?=$genre['genre_id']?>')">
            <i class="far fa-trash-alt"></i>
        </button>
    </div>

<?php } ?>


<script>

    function confirmDelete(id)
    {
        var confirmResult = confirm('Weet je zeker dat je deze categorie wilt verwijderen?');
        if(confirmResult)
        {
            location.href = 'php/genre_verwijderen.php?genreid=' +id
        }
        return confirmResult;
    }

</script>

