<?php
include "connection/connection.php";

$id=$_GET['id'];

$sql = "SELECT f.*, g.genre_naam 
        FROM films AS f
        JOIN genre AS g ON f.genre = g.genre_id WHERE f.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$film = $stmt->fetch();

?>

<div class="film-detail-wrapper">
    <div class="film-detail-card">
        <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>"
             alt="<?= htmlspecialchars($film['titel']) ?>"
             class="film-detail-poster">

        <div class="film-detail-overlay"></div>

        <div class="film-detail-content">
            <h1><?= htmlspecialchars($film['titel']) ?></h1>
            <p><strong>🎬 Regisseur:</strong> <?= htmlspecialchars($film['directeur']) ?></p>
            <p><strong>⭐ Cast:</strong> <?= htmlspecialchars($film['cast']) ?></p>
            <p><strong>⏱️ Lengte:</strong> <?= htmlspecialchars($film['lengte']) ?> minuten</p>
            <p><strong>📅 Release:</strong> <?= htmlspecialchars($film['releasedate']) ?></p>
            <p><strong>🎭 Genre:</strong> <?= htmlspecialchars($film['genre_naam']) ?></p>
            <p><strong>🔞 Leeftijd:</strong> <?= htmlspecialchars($film['agerating']) ?></p>
            <p><strong>📍 Locatie:</strong> <?= htmlspecialchars($film['locatie']) ?></p>
            <div class="film-detail-buttons">
            <a href="index.php?page=reserveer&id=<?= $film['id'] ?>">🎟️ Reserveer</a>
            <a href="#">📽️ Trailer</a>
        </div>
    </div>
</div>
</div>





