<?php
$formData = $_SESSION['formData'] ?? [];
$errorMessage = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<form action="php/registreren.php" method="POST" class="registreren">
    <div class="login_container">
        <h1>Register</h1>
        <!-- Personal info -->
        <div >
            <label for="floatingFirstname" class="form-label">First name *</label>
            <input type="text" class="form-control" id="floatingFirstname" name="voornaam" required>
        </div>

        <div >
            <label for="floatingInfix" class="form-label">Infix</label>
            <input type="text" class="form-control" id="floatingInfix" name="tussenvoegsel">
        </div>

        <div >
            <label for="floatingLastname" class="form-label">Last name *</label>
            <input type="text" class="form-control" name="achternaam" id="floatingLastname"  required>
        </div>

        <div >
            <label for="floatingBirthdate" class="form-label">Birthday *</label>
            <input type="date" class="form-control" name="geboortedatum" id="floatingBirthdate" required>
        </div>

        <div >
            <label for="floatingGender" class="form-label">Gender *</label>
            <input type="text" class="form-control" name="geslacht" id="floatingGender" required>
        </div>

        <div >
            <label for="floatingPhonenumber" class="form-label">Phone number *</label>
            <input type="number" class="form-control" name="telefoonnummer" id="floatingPhonenumber"  required>
        </div>

        <div >
            <label for="floatingEmail" class="form-label">Email *</label>
            <input type="email" class="form-control" name="email" id="floatingEmail" required>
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

        <div >

            <label for="repeatPassword" class="form-label">Confirm password *</label>
            <input type="password" class="form-control" id="wachtwoord2" name="wachtwoord2" required>
        </div>

        <div >
            <label for="floatingUsername" class="form-label">Username *</label>
            <input type="text" class="form-control" name="gebruikersnaam" id="floatingUsername" required>

        </div>

        <button type="submit" class="btn btn-primary w-100" id="submitButton">Submit</button>

        <div class="mt-3 text-center">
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