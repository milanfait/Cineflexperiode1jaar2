<?php
include "connection/connection.php";

// Haal alle films op, inclusief de genre_naam
$sql = "SELECT f.*, g.genre_naam 
        FROM films AS f
        JOIN genre AS g ON f.genre = g.genre_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$films = $stmt->fetchAll();

?>


<h1>🎬 Beschikbare Films</h1>

<div class="film-container" style="display:flex; flex-wrap:wrap; gap:20px;">
    <?php if (!empty($films)): ?>
        <?php foreach ($films as $film): ?>
            <div class="film-card" style="border:1px solid #ccc; border-radius:10px; width:300px; padding:15px;">
                <h3><?= htmlspecialchars($film['titel']) ?></h3>
                <p><strong>📖 Beschrijving:</strong><br><?= nl2br(htmlspecialchars($film['beschrijving'])) ?></p>
                <p><strong>🎬 Regisseur:</strong> <?= htmlspecialchars($film['directeur']) ?></p>
                <p><strong>⭐ Cast:</strong> <?= htmlspecialchars($film['cast']) ?></p>
                <p><strong>📅 Release:</strong> <?= htmlspecialchars($film['releasedate']) ?></p>
                <p><strong>⏱️ Lengte:</strong> <?= htmlspecialchars($film['lengte']) ?> minuten</p>
                <p><strong>🎭 Genre:</strong> <?= htmlspecialchars($film['genre_naam']) ?></p>
                <p><strong>🔞 Leeftijd:</strong> <?= htmlspecialchars($film['agerating']) ?></p>
                <p><strong>📍 Locatie:</strong> <?= htmlspecialchars($film['locatie']) ?></p>

                <a href="index.php?page=film_detail&id=<?= $film['id'] ?>"
                   style="display:inline-block; padding:10px 15px; background:#007bff; color:white; border-radius:5px; text-decoration:none;">
                    Reserveer Tickets
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Er zijn momenteel geen films beschikbaar.</p>
    <?php endif; ?>
</div>
