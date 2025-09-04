<?php
session_start();
include "connection/connection.php";


if(isset($_GET['page']))
{
    $page = $_GET['page'];
}

else
{
    $page = 'Home';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home pagina</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body class="<?= $page; ?>">
<!--    <div class="background"></div>-->

<?php

include"includes/navbar.inc.php";

include'includes/alerts.inc.php';
include"includes/" . $page . ".inc.php";


?>


</body>
</html>


