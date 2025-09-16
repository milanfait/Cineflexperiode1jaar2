<?php

include "connection/connection.php";

$sql='SELECT * FROM roles';
$stmt = $pdo->prepare($sql);
$stmt->execute();

$rollen = $stmt->fetchAll();

?>
<h1>Manager Toevoegen</h1>

<form action="php/manager_toevoegen.php" method="post" class="registreren">

<!--    <input type="hidden" name="id" >-->

    <div class="form-group">
        <label>Voornaam *</label>
        <input type="text" name="vnaam" required>
    </div>

    <div class="form-group">
        <label>Tussenvoegsl</label>
        <input type="text" name="tussenvoegsel">
    </div>

    <div class="form-group">
        <label>Achternaam *</label>
        <input type="text" name="anaam" required>
    </div>

    <div class="form-group">
        <label>Telefoonnummer *</label>
        <input type="text" name="telefoonnummer" required>
    </div>

    <div class="form-group">
        <label>Geboortedatum *</label>
        <input type="date" name="geboortedatum" required>
    </div>

    <div class="form-group">
        <label>Geslacht *</label>
        <input type="text" name="geslacht" required>
    </div>

    <div class="form-group">
        <label>Gebruikersnaam *</label>
        <input type="text" name="gebruikersnaam" required>
    </div>

    <div class="form-group">
        <label>E-mail *</label>
        <input type="text" name="email" required>
    </div>

    <div class="form-group">
        <div id="password" >

            <div>
                <label>Wachtwoord *</label>
                <input type="password" id='wachtwoord' name="wachtwoord" required
                       pattern="^(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\/-]).{8,}$"
                >
            </div>

            <div id="password-toggle">
                <img src="img/eye-open.png" alt title="Toon wachtwoord" class="eye-open" />
                <img src="img/eye-closed.png" alt title="Verberg wachtwoord" class="eye-closed" />
            </div>

        </div>
        <small>Minimaal 8 tekens, inclusief minstens één speciaal teken</small>
    </div>

    <div class="form-group">
        <label>Rol *</label>
        <select name="roleid" required>
            <option value="">-- Kies een rol --</option>
            <?php foreach ($rollen as $rol) { ?>
                <option value="<?php echo $rol['id']; ?>">
                    <?php echo htmlspecialchars($rol['role']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <button type="submit" class="aanmelden_login">Opslaan</button>
</form>


<script>

    const passwordField = document.getElementById("wachtwoord");

    document.getElementById("password-toggle")
        .addEventListener("click",
            function () {
                passwordField.type = passwordField.type === "password" ? "text" : "password";
                this.classList.toggle("readable");
            });

</script>

