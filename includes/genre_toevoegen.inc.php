<?php

include "connection/connection.php";

?>
<h1>Genre Toevoegen</h1>

<form action="php/genre_toevoegen.php" method="post" class="registreren">

    <div class="form-group">
        <label for="foto">Genre naam *</label>
        <input type="text" name="genre" required>
    </div>

    <button type="submit" class="aanmelden_login">Toevoegen</button>

    <a href="index.php?page=genre_overzicht" class="button">Annuleren</a>
</form>