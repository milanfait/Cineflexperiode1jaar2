<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="center-page">
    <form action="php/registreren.php" method="POST" class="registreren">
        <h1>Register</h1>

        <!-- Personal info -->
        <div class="form-group">
            <label>Voornaam *</label>
            <input type="text" id="floatingFirstname" name="voornaam" required>
        </div>
        <div class="form-group">
            <label>Tussenvoegsel</label>
            <input type="text" id="floatingInfix" name="tussenvoegsel">
        </div>
        <div class="form-group">
            <label>Achtername *</label>
            <input type="text" name="achternaam" id="floatingLastname" required>
        </div>
        <div class="form-group">
            <label>Geboortedatum *</label>
            <input type="date" name="geboortedatum" id="floatingBirthdate" required>
        </div>
        <div class="form-group">
            <label>Geslacht *</label>
            <input type="text" name="geslacht" id="floatingGender" required>
        </div>
        <div class="form-group">
            <label>Telefoonnummer *</label>
            <input type="number" name="telefoonnummer" id="floatingPhonenumber" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" id="floatingEmail" required>
        </div>

        <!-- Password field -->
        <div class="form-group password-wrapper">
            <label>Wachtwoord *</label>
            <input type="password" id="wachtwoord" name="wachtwoord" required
                   pattern="^(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\/-]).{8,}$">
            <img src="img/eye-open.png" alt="Toon wachtwoord" class="toggle-password" />
            <small>Minimaal 8 tekens, inclusief minstens één speciaal teken</small>
        </div>

        <!-- Password confirmation -->
        <div class="form-group password-wrapper">
            <label>Bevestiging wachtwoord *</label>
            <input type="password" id="wachtwoord2" name="wachtwoord2" required>
            <img src="img/eye-open.png" alt="Toon wachtwoord" class="toggle-password" />
        </div>

        <div class="form-group">
            <label>Gebruikersnaam *</label>
            <input type="text" name="gebruikersnaam" id="floatingUsername" required>
        </div>

        <button type="submit" class="aanmelden_login">Registeren</button>

        <div>
            <a href="index.php?page=login">Already a member? Login here</a>
        </div>
    </form>
</div>

<!-- Password toggle script -->
<script>
    document.querySelectorAll('.password-wrapper').forEach(wrapper => {
        const input = wrapper.querySelector('input[type="password"], input[type="text"]');
        const toggle = wrapper.querySelector('.toggle-password');

        toggle.addEventListener('click', () => {
            if (input.type === 'password') {
                input.type = 'text';
                toggle.src = 'img/eye-closed.png';
            } else {
                input.type = 'password';
                toggle.src = 'img/eye-open.png';
            }
        });
    });
</script>

</body>
</html>
