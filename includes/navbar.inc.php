<?php
include "connection/connection.php";

$sql = "SELECT DISTINCT g.genre_id, g.genre_naam 
        FROM films f
        JOIN genre g ON f.genre = g.genre_id
        ORDER BY g.genre_naam ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$genres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if(!isset($_SESSION['role'])){ ?>

    <ul class="navbar" id="navbar">
        <li>
            <a href="index.php?page=home">Home</a>
        </li>

        <li class="dropdown">
            <a href="index.php?page=films" class="dropbtn">Films</a>
            <div class="dropdown-content">
                <?php foreach ($genres as $genre): ?>
                    <a href="index.php?page=films&genre=<?= urlencode($genre['genre_id']) ?>">
                        <?= htmlspecialchars($genre['genre_naam']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </li>

        <li class="right dropdown">
            <a href="index.php?page=login" class="dropbtn">
                <i class="fa fa-user"></i>
            </a>
        </li>
    </ul>

<?php } elseif ($_SESSION['role']== 1){ ?>

    <ul class="navbar" id="navbar">
        <li>
            <a href="index.php?page=home">Home</a>
        </li>

        <li class="dropdown">
            <a href="index.php?page=films" class="dropbtn">Films</a>
            <div class="dropdown-content">
                <?php foreach ($genres as $genre): ?>
                    <a href="index.php?page=films&genre=<?= urlencode($genre['genre_id']) ?>">
                        <?= htmlspecialchars($genre['genre_naam']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </li>

        <li>
        <a href="index.php?page=klanten_overzicht_reserveren" class="dropbtn">reserveren overzicht</a>
        </li>
        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">Uitloggen</a>
        </li>
    </ul>

<?php } elseif ($_SESSION['role']== 2){ ?>

    <ul class="navbar" id="navbar">
        <li>
            <a href="index.php?page=reserveren">Reserveren (balie)</a>
            <a href="index.php?page=voorstelling_toevoegen">Voorstellingen beheren</a>
        </li>

        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">Uitloggen</a>
        </li>
    </ul>

<?php } elseif ($_SESSION['role']== 3){ ?>

    <ul class="navbar" id="navbar">
        <li>
            <a href="index.php?page=managementdata">Data</a>
        </li>

        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">Uitloggen</a>
        </li>

        <!-- Divider before medewerker section -->
        <li class="divider"></li>

        <li class="dropdown">
            <a href="javascript:void(0)" class="dropbtn">medewerker</a>
            <div class="dropdown-content">
                <a href="index.php?page=reserveren">reserveren (balie)</a>
                <a href="index.php?page=voorstelling_toevoegen">voorstellingen beheren</a>
            </div>
        </li>
    </ul>

<?php } elseif ($_SESSION['role']== 4){ ?>

    <ul class="navbar" id="navbar">
        <li>
            <a href="index.php?page=film_overzicht">Films beheer</a>
        </li>

        <li>
            <a href="index.php?page=admin_overzicht">Manager beheer</a>
        </li>

        <li>
            <a href="index.php?page=genre_overzicht">Genre beheer</a>
        </li>

        <li class="right dropdown">
            <a href="php/uitlog.php" class="dropbtn">Uitloggen</a>
        </li>

        <!-- Divider before medewerker section -->
        <li class="divider"></li>

        <li class="dropdown">
            <a href="javascript:void(0)" class="dropbtn">medewerker</a>
            <div class="dropdown-content">
                <a href="index.php?page=reserveren">reserveren (balie)</a>
                <a href="index.php?page=voorstelling_toevoegen">voorstellingen beheren</a>
            </div>
        </li>

        <!-- Divider before manager section -->
        <li class="divider"></li>

        <li class="dropdown">
            <a href="javascript:void(0)" class="dropbtn">manager</a>
            <div class="dropdown-content">
                <a href="index.php?page=managementdata">Data</a>
            </div>
        </li>
    </ul>

<?php } ?>
