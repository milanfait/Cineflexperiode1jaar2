<?php
session_start();
include "connection/connection.php";

// Default pagina
$page = $_GET['page'] ?? 'Home';

// Als er POST is van de reserveren-form, forceer de page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['voorstelling_id'])) {
    $page = 'reserveren';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home pagina</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
include "includes/navbar.inc.php";
include "includes/alerts.inc.php";
?>

<div class="container">
    <?php include "includes/" . $page . ".inc.php"; ?>
</div>

</body>
</html>
