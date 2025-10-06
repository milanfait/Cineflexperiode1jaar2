<?php
$formData = $_SESSION['formData'] ?? [];
$errorMessage = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<form action="php/registreren.php" method="POST" class="registreren">
    <div class="login_container">
        <h1>Register</h1>
        <!-- Personal info -->
        <div class="form-group">
            <label> Voornaam *</label>
            <input type="text" id="floatingFirstname" name="voornaam" required>
        </div>

        <div class="form-group">
            <label>Tussenvoegsel</label>
            <input type="text"  id="floatingInfix" name="tussenvoegsel">
        </div>

        <div class="form-group">
            <label>Achtername *</label>
            <input type="text"  name="achternaam" id="floatingLastname"  required>
        </div>

        <div class="form-group">
            <label>Geboortedatum *</label>
            <input type="date"  name="geboortedatum" id="floatingBirthdate" required>
        </div>

        <div class="form-group">
            <label>Geslacht *</label>
            <input type="text"  name="geslacht" id="floatingGender" required>
        </div>

        <div class="form-group">
            <label>Telefoonnummer *</label>
            <input type="number"  name="telefoonnummer" id="floatingPhonenumber"  required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email"  name="email" id="floatingEmail" required>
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

            <label>Bevesteging wachtwoord *</label>
            <input type="password"  id="wachtwoord2" name="wachtwoord2" required>
        </div>

        <div class="form-group">
            <label>Gebruikersnaam *</label>
            <input type="text"  name="gebruikersnaam" id="floatingUsername" required>

        </div>

        <button type="submit" class="aanmelden_login">Registeren</button>

        <div>
            <a href="index.php?page=login">Already a member? Login here</a>
        </div>
    </div>
</form>

<script>

    const passwordField = document.getElementById("wachtwoord");

    document.getElementById("password-toggle")
        .addEventListener("click",
            function () {
                passwordField.type = passwordField.type === "password" ? "text" : "password";
                this.classList.toggle("readable");
            });


    document.querySelector('form')
        .addEventListener('submit', function(e) {

            const wachtwoord = document.getElementById('wachtwoord').value;
            const wachtwoord2 = document.getElementById('wachtwoord2').value;

            if (wachtwoord !== wachtwoord2) {
                e.preventDefault(); // Stop het verzenden van het formulier
                alert('Wachtwoorden komen niet overeen!');
            }
        });
</script>