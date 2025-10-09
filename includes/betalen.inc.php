<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$allowed_roles = ['2','3', '4']; // use strings if session stores strings

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    echo "<p>Geen toegang</p>";
    exit;
// Check of de betaalknop is ingedrukt
    $betaald = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bevestig_betaling'])) {
        $betaald = true;
    }
}
?>

<h1>Betalingspagina</h1>
<p>Klik op de knop hieronder om de betaling te bevestigen.</p>

<form method="post">
    <button type="submit" name="bevestig_betaling">Betalen</button>
</form>

<?php if($betaald): ?>
    <script>
        alert("Betaling voltooid! Je wordt nu teruggestuurd naar de reserveringspagina.");
        // Na de popup terugsturen naar reserveren
        window.location.href = "index.php?page=reserveren";
    </script>
<?php endif; ?>

