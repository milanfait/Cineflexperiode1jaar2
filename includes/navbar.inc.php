<?php
include "connection/connection.php";

?>
<?php if(!isset($_SESSION['role'])){?>

<ul class="navbar" id="navbar">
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

<?php }
elseif ($_SESSION['role']== 5){?>
    <ul class="navbar" id="navbar">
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
        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">
                Uitloggen
            </a>
        </li>
    </ul>
<?php }
elseif ($_SESSION['role']== 6){?>

    <ul class="navbar" id="navbar">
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
        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">
                Uitloggen
            </a>
        </li>
    </ul>

<?php }
elseif ($_SESSION['role']== 7){?>

    <ul class="navbar" id="navbar">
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
        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">
                Uitloggen
            </a>
        </li>
    </ul>

<?php }
elseif ($_SESSION['role']== 8){?>

    <ul class="navbar" id="navbar">
        <li>
            <a href="index.php?page=#">Films beheer</a>
        </li>

        <li>
            <a href="index.php?page=#">Manager beheer</a>
        </li>

        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">
                Uitloggen
            </a>
        </li>
    </ul>

<?php } ?>

