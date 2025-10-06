<?php
include "connection/connection.php";

$sql = "SELECT f.*, g.genre_naam 
        FROM films AS f
        JOIN genre AS g ON f.genre = g.genre_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$films = $stmt->fetchAll();

?>


    <div class="films-container">
        <?php if (!empty($films)): ?>
            <?php foreach ($films as $film): ?>
                <div class="film-card">
                    <a href="index.php?page=film_detail&id=<?= $film['id'] ?>">
                        <?php if (!empty($film['foto'])): ?>
                            <!-- Als je in database base64 hebt opgeslagen -->
                            <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>"
                                 alt="<?= htmlspecialchars($film['titel']) ?>"
                                 class="film-poster">
                            <h3><?= htmlspecialchars($film['titel']) ?></h3>
                        <?php else: ?>
                            <!-- Placeholder als er geen foto is -->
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


