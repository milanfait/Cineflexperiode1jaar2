<?php

include "connection/connection.php";

$id = $_GET['id'];
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ? AND roleid = 3");
    $stmt->execute([$id]);
    $manager = $stmt->fetch();

    if (!$manager) {
        $_SESSION['error'] = 'Manager niet gevonden';
        header('Location: index.php?page=medewerkers_bekijken');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Databasefout: ' . $e->getMessage();
    header('Location: index.php?page=medewerkers_bekijken');
    exit();
}

?>
<h1>Manager Bewerken</h1>

<form action="php/manager_beheren.php" method="post" class="registreren">

    <input type="hidden" name="id" value="<?= $manager['user_id'] ?>">

    <div class="form-group">
        <label>Voornaam :</label>
        <input type="text" name="vnaam" value="<?= $manager['voornaam']?>" required>
    </div>

    <div class="form-group">
        <label>Tussenvoegsl :</label>
        <input type="text" name="tussenvoegsel" value="<?= $manager['tussenvoegsel']?>" >
    </div>

    <div class="form-group">
        <label>Achternaam :</label>
        <input type="text" name="anaam" value="<?= $manager['achternaam']?>" required>
    </div>

    <div class="form-group">
        <label>Telefoonnummer :</label>
        <input type="text" name="telefoonnummer" value="<?= $manager['telefoonnummer']?>" required>
    </div>

    <div class="form-group">
        <label>E-mail :</label>
        <input type="text" name="email" value="<?= $manager['email']?>" required>
    </div>

    <div class="form-group">
        <label>Nieuw wachtwoord :</label>
        <input type="text" name="nieuw_wachtwoord">
    </div>

    <button type="submit" class="aanmelden_login">Opslaan</button>
</form>
