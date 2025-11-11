<?php
include "connection/connection.php";

// Trending (just reuse first few films for now)
$trending_sql = "SELECT * FROM films ORDER BY RAND() LIMIT 3";
$trending_stmt = $pdo->prepare($trending_sql);
$trending_stmt->execute();
$trending_films = $trending_stmt->fetchAll();

// Available Movies (all)
$available_sql = "SELECT f.*, g.genre_naam 
                  FROM films AS f
                  JOIN genre AS g ON f.genre = g.genre_id";
$available_stmt = $pdo->prepare($available_sql);
$available_stmt->execute();
$available_films = $available_stmt->fetchAll();

// Genres (dynamic)
$genre_sql = "SELECT * FROM genre";
$genre_stmt = $pdo->prepare($genre_sql);
$genre_stmt->execute();
$genres = $genre_stmt->fetchAll();

// Top Movies (by seats sold)
// Top Movies (by total reservations)
// Top Movies (AANBEVOLEN: Koppel via voorstellingen, want je boekt voorstellingen, niet films)
$top_sql = "SELECT 
                f.*, 
                g.genre_naam, 
                COUNT(r.id) AS totaal_verkocht
            FROM films f
            JOIN genre g ON f.genre = g.genre_id
            LEFT JOIN voorstellingen v ON f.id = v.film_id  /* Koppel Film aan Voorstelling */
            LEFT JOIN gereserveerd r ON v.id = r.voorstelling_id /* Koppel Voorstelling aan Reservering */
            GROUP BY f.id
            ORDER BY totaal_verkocht DESC
            LIMIT 10";
$top_stmt = $pdo->prepare($top_sql);
$top_stmt->execute();
$top_movies = $top_stmt->fetchAll();

?>

<!-- ====== TRENDING MOVIES SLIDESHOW ====== -->
<section class="trending">
    <h1>🔥 Trending Movies</h1>
    <div class="slideshow-container">
        <?php foreach ($trending_films as $film): ?>
            <div class="mySlides fade">
                <a href="index.php?page=film_detail&id=<?= $film['id'] ?>">
                    <?php if (!empty($film['foto'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>" alt="<?= htmlspecialchars($film['titel']) ?>">
                    <?php else: ?>
                        <img src="uploads/placeholder.jpg" alt="Geen afbeelding">
                    <?php endif; ?>
                    <div class="caption">
                        <h2><?= htmlspecialchars($film['titel']) ?></h2>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="punt">
        <?php for ($i = 0; $i < count($trending_films); $i++): ?>
            <span class="dot"></span>
        <?php endfor; ?>
    </div>
</section>

<!-- ====== AVAILABLE MOVIES ====== -->
<section class="movie-section">
    <h2>🎬 Beschikbare Films</h2>
    <div class="scroll-row">
        <?php foreach ($available_films as $film): ?>
            <div class="film-card">
                <a href="index.php?page=film_detail&id=<?= $film['id'] ?>">
                    <?php if (!empty($film['foto'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>" alt="<?= htmlspecialchars($film['titel']) ?>" class="film-poster">
                    <?php else: ?>
                        <img src="uploads/placeholder.jpg" alt="Geen afbeelding" class="film-poster">
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($film['titel']) ?></h3>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ====== GENRE-BASED SECTIONS ====== -->
<?php foreach ($genres as $genre): ?>
    <?php
    $genre_sql = "SELECT * FROM films WHERE genre = ?";
    $stmt = $pdo->prepare($genre_sql);
    $stmt->execute([$genre['genre_id']]);
    $genre_films = $stmt->fetchAll();
    if (empty($genre_films)) continue;
    ?>
    <section class="movie-section">
        <h2>🎭 <?= htmlspecialchars($genre['genre_naam']) ?></h2>
        <div class="scroll-row">
            <?php foreach ($genre_films as $film): ?>
                <div class="film-card">
                    <a href="index.php?page=film_detail&id=<?= $film['id'] ?>">
                        <?php if (!empty($film['foto'])): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>" alt="<?= htmlspecialchars($film['titel']) ?>" class="film-poster">
                        <?php else: ?>
                            <img src="uploads/placeholder.jpg" alt="Geen afbeelding" class="film-poster">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($film['titel']) ?></h3>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

<!-- ====== TOP MOVIES OF ALL TIME ====== -->
<section class="movie-section">
    <h2>🏆 Top Movies of All Time</h2>
    <div class="scroll-row">
        <?php foreach ($top_movies as $film): ?>
            <div class="film-card">
                <a href="index.php?page=film_detail&id=<?= $film['id'] ?>">
                    <?php if (!empty($film['foto'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($film['foto']) ?>" alt="<?= htmlspecialchars($film['titel']) ?>" class="film-poster">
                    <?php else: ?>
                        <img src="uploads/placeholder.jpg" alt="Geen afbeelding" class="film-poster">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($film['titel']) ?></h3>
                    <p class="subtext">🎟️ <?= $film['totaal_verkocht'] ?? 0 ?> verkochte stoelen</p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ====== SLIDESHOW SCRIPT ====== -->
<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        for (let i = 0; i < slides.length; i++) slides[i].style.display = "none";
        slideIndex++;
        if (slideIndex > slides.length) slideIndex = 1;
        for (let i = 0; i < dots.length; i++) dots[i].className = dots[i].className.replace(" active", "");
        slides[slideIndex-1].style.display = "block";
        dots[slideIndex-1].className += " active";
        setTimeout(showSlides, 3000);
    }
</script>

<!-- ====== BASIC STYLING ====== -->
<style>
    body {
        background-color: #111;
        color: #fff;
        font-family: 'Arial', sans-serif;
        margin: 0;
        padding: 0;
    }

    section {
        margin: 40px 0;
        padding: 0 20px;
    }

    h1, h2 {
        margin-left: 10px;
    }

    .slideshow-container {
        position: relative;
        max-width: 100%;
        overflow: hidden;
        border-radius: 12px;
    }

    .slideshow-container img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 12px;
    }

    .caption {
        position: absolute;
        bottom: 20px;
        left: 30px;
        background: rgba(0,0,0,0.5);
        padding: 10px 20px;
        border-radius: 6px;
    }

    .punt {
        text-align: center;
        margin-top: 10px;
    }
    .dot {
        height: 12px;
        width: 12px;
        margin: 0 5px;
        background-color: #bbb;
        border-radius: 50%;
        display: inline-block;
    }
    .active {
        background-color: #fff;
    }

    .movie-section h2 {
        margin-bottom: 10px;
    }

    .scroll-row {
        display: flex;
        overflow-x: auto;
        scroll-behavior: smooth;
        gap: 15px;
        padding-bottom: 15px;
    }

    .scroll-row::-webkit-scrollbar {
        height: 8px;
    }
    .scroll-row::-webkit-scrollbar-thumb {
        background-color: #333;
        border-radius: 4px;
    }

    .film-card {
        min-width: 160px;
        background: #222;
        border-radius: 10px;
        text-align: center;
        padding: 10px;
        transition: transform 0.2s ease;
    }
    .film-card:hover {
        transform: scale(1.05);
    }

    .film-poster {
        width: 100%;
        height: 230px;
        object-fit: cover;
        border-radius: 8px;
    }

    .subtext {
        color: #ccc;
        font-size: 0.9em;
    }
</style>
