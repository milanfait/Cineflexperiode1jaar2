
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$allowed_roles = ['2', '3', '4'];

// Variabele moet vooraf bestaan
$betaald = false;

// Controleer of gebruiker toegang heeft
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    echo "<p style='text-align:center;margin-top:50px;font-family:Arial;'>Geen toegang</p>";
    exit;
}

// Controleer of betaling is bevestigd
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bevestig_betaling'])) {
    $betaald = true;
    ?>
    <script>
    alert("Betaling voltooid! Je wordt nu teruggestuurd naar de reserveringspagina.");
    window.location.href = "../index.php?page=reserveren";
    </script>
}
<?php if ($betaald): ?>
   <?php endif;
}

?>

