<?php
include "connection/connection.php";

$genreFilter = isset($_GET['genre']) ? (int) $_GET['genre'] : null;

if ($genreFilter) {
    $sql = "SELECT f.*, g.genre_naam 
            FROM films f
            JOIN genre g ON f.genre = g.genre_id
            WHERE f.genre = :genre_id
            ORDER BY f.titel ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['genre_id' => $genreFilter]);
} else {
    $sql = "SELECT f.*, g.genre_naam 
            FROM films f
            JOIN genre g ON f.genre = g.genre_id
            ORDER BY f.titel ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

$films = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>🎬 Beschikbare Films</h1>

<div class="films-container">
    <?php if (!empty($films)): ?>
        <?php foreach ($films as $film): ?>
            <div class="film-card">
                <a href="index.php?page=film_detail&id=<?= $film['id'] ?>">
                    <?php if (!empty($film['foto'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>"
                             alt="<?= htmlspecialchars($film['titel']) ?>"
                             class="film-poster">
                        <h3><?= htmlspecialchars($film['titel']) ?></h3>
                    <?php else: ?>
                        <img src="uploads/placeholder.jpg"
                             alt="Geen afbeelding"
                             class="film-poster">
                        <h3><?= htmlspecialchars($film['titel']) ?></h3>
                    <?php endif; ?>
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Geen films gevonden voor dit genre.</p>
    <?php endif; ?>
</div>


