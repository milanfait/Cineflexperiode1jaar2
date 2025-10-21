<?php
include "connection/connection.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<p>Film niet gevonden.</p>";
    exit;
}

$sql = "SELECT f.*, g.genre_naam 
        FROM films AS f
        JOIN genre AS g ON f.genre = g.genre_id 
        WHERE f.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$film = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$film) {
    echo "<p>Film niet gevonden.</p>";
    exit;
}
?>

<div class="film-detail-wrapper">
    <div class="film-detail-card">
        <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>"
             alt="<?= htmlspecialchars($film['titel']) ?>"
             class="film-detail-poster">

        <div class="film-detail-overlay"></div>

        <div class="film-detail-content">
            <h1><?= htmlspecialchars($film['titel']) ?></h1>
            <p><strong>📖 Beschrijving:</strong> <?= nl2br(htmlspecialchars($film['beschrijving'])) ?></p>
            <p><strong>🎬 Regisseur:</strong> <?= htmlspecialchars($film['directeur']) ?></p>
            <p><strong>⭐ Cast:</strong> <?= htmlspecialchars($film['cast']) ?></p>
            <p><strong>⏱️ Lengte:</strong> <?= htmlspecialchars($film['lengte']) ?> minuten</p>
            <p><strong>📅 Release:</strong> <?= htmlspecialchars($film['releasedate']) ?></p>
            <p><strong>🎭 Genre:</strong> <?= htmlspecialchars($film['genre_naam']) ?></p>
            <p><strong>🔞 Leeftijd:</strong> <?= htmlspecialchars($film['agerating']) ?></p>
            <p><strong>📍 Locatie:</strong> <?= htmlspecialchars($film['locatie']) ?></p>

            <div class="film-detail-buttons">
                <a href="index.php?page=reserveren_plaatsen&id=<?= $film['id'] ?>" class="btn-reserveer">🎟️ Reservering Plaatsen</a>
                <?php if (!empty($film['trailer_url'])): ?>
                    <button id="trailer-btn" data-trailer="<?= htmlspecialchars($film['trailer_url']) ?>">📽️ Trailer</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Trailer Popup -->
<div id="trailer-popup" class="trailer-popup">
    <div class="trailer-popup-content">
        <span class="close-popup">&times;</span>
        <iframe id="trailer-iframe" width="570" height="315"
                src=""
                title="Trailer"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
        </iframe>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trailerBtn = document.getElementById('trailer-btn');
        const popup = document.getElementById('trailer-popup');
        const closeBtn = document.querySelector('.close-popup');
        const iframe = document.getElementById('trailer-iframe');

        if (trailerBtn) {
            trailerBtn.addEventListener('click', () => {
                const trailerLink = trailerBtn.dataset.trailer;
                iframe.src = trailerLink.replace("watch?v=", "embed/") + "?autoplay=1";
                popup.style.display = 'flex';
            });
        }

        closeBtn.addEventListener('click', () => {
            popup.style.display = 'none';
            iframe.src = "";
        });

        popup.addEventListener('click', (e) => {
            if (e.target === popup) {
                popup.style.display = 'none';
                iframe.src = "";
            }
        });
    });
</script>
