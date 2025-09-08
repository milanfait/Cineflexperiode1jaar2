<?php
include "connection/connection.php";

?>

<ul class="navbar">
    <li>
        <a href="index.php?page=home">Home</a>
    </li>

    <li class="dropdown">

        <a href="javascript:void(0)" class="dropbtn">
            Films
        </a>

        <div class="dropdown-content">
            <a href="#">Actie</a>
            <a href="#">Komedie</a>
            <a href="#">Drama</a>
            <a href="#">Horror</a>
            <a href="#">Kind</a>
        </div>
    </li>
    <li>
        <a href="index.php?page=registreren">Registratie</a>
    </li>


<!--    <li  class="right">-->
<!--        <a href="#home">Maak een accuont</a>-->
<!--    </li>-->

    <li class="right dropdown">
        <a href="index.php?page=login" class="dropbtn">
            <i class="fa fa-user"></i>
        </a>
    </li>
</ul>