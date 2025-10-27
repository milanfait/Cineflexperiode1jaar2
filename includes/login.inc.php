<div class="center-page">
    <form action="php/login.php" method="post" class="registreren" autocomplete="off">
        <?php if (isset($_SESSION['error'])) { ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php } else if (isset($_SESSION['succes'])) { ?>
            <div class="alert succes">
                <?php echo $_SESSION['succes']; unset($_SESSION['succes']); ?>
            </div>
        <?php } ?>

        <h1>Inloggen</h1>

        <div class="form-group">
            <label for="email">E-mailadres:</label>
            <input type="text" id="email" name="email" required autocomplete="off" placeholder="Vul je e-mail in">
        </div>

        <div class="form-group">
            <label for="wachtwoord">Wachtwoord:</label>
            <input type="password" id="wachtwoord" name="wachtwoord" required autocomplete="new-password" placeholder="Vul je wachtwoord in">
        </div>

        <button type="submit" class="aanmelden_login">Inloggen</button>
        <p>Nog geen account? <a href="index.php?page=Registreren">Registreer hier</a></p>
    </form>
</div>
