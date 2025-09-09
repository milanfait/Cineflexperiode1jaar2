<?php
$formData = $_SESSION['formData'] ?? [];
$errorMessage = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<form action="php/registreren.php" method="POST">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body" id="registerForm">
                        <h3 class="text-center mb-4">Register</h3>

                        <?php if ($errorMessage): ?>
                            <p class="text-danger text-center"><?= htmlspecialchars($errorMessage) ?></p>
                        <?php endif; ?>

                        <!-- Roles -->
                        <div class="mb-3">
                            <label class="form-label">Select Roles (at least one):</label>
                            <?php
                            $rolesList = ['klant','medewerker','manager','admin'];
                            foreach($rolesList as $role): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="<?= $role ?>" id="role<?= $role ?>"
                                        <?= isset($formData['roles']) && in_array($role, $formData['roles']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="role<?= $role ?>"><?= ucfirst($role) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Personal info -->
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingFirstname" name="voornaam" required>
                            <label for="floatingFirstname" class="form-label">First name</label>
                        </div>

                        <div class="form-floating mb-3">
                            <label for="floatingInfix" class="form-label">Infix</label>
                            <input type="text" class="form-control" id="floatingInfix" name="tussenvoegsel">
                        </div>

                        <div class="form-floating mb-3">
                            <label for="floatingLastname" class="form-label">Last name</label>
                            <input type="text" class="form-control" name="achternaam" id="floatingLastname"  required>
                        </div>

                        <div class="form-floating mb-3">
                            <label for="floatingBirthdate" class="form-label">Birthday</label>
                            <input type="date" class="form-control" name="geboortedatum" id="floatingBirthdate" required>
                        </div>

                        <div class="form-floating mb-3">
                            <label for="floatingGender" class="form-label">Gender</label>
                            <input type="text" class="form-control" name="geslacht" id="floatingGender" required>
                        </div>

                        <div class="form-floating mb-3">
                            <label for="floatingPhonenumber" class="form-label">Phone number</label>
                            <input type="number" class="form-control" name="telefoonnummer" id="floatingPhonenumber"  required>
                        </div>

                        <div class="form-floating mb-3">
                            <label for="floatingEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="floatingEmail" required>
                        </div>

                        <div class="form-floating mb-3">

                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="wachtwoord" name="wachtwoord"  required>
                        </div>

                        <div class="form-floating mb-3">

                            <label for="repeatPassword" class="form-label">Confirm password</label>
                            <input type="password" class="form-control" id="wachtwoord2" name="wachtwoord2" required>

                        </div>

                        <div class="form-floating mb-3">
                            <label for="floatingUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" name="gebruikersnaam" id="floatingUsername">

                        </div>

                        <button type="submit" class="btn btn-primary w-100" id="submitButton">Submit</button>

                        <div class="mt-3 text-center">
                            <a href="index.php?page=login">Already a member? Login here</a>
                        </div>
                    </div>
                </div>
            </div>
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