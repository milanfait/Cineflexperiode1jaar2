<?php
include "connection/connection.php";

$sql = "SELECT f.*, g.genre_naam 
        FROM films AS f
        JOIN genre AS g ON f.genre = g.genre_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$films = $stmt->fetchAll();

?>

<div class="slideshow-container">

    <div class="mySlides fade">

        <img src="img/achtergrond.webp">

    </div>

    <div class="mySlides fade">

        <img src="img/nezha.jpg">

    </div>

    <div class="mySlides fade">

        <a href="https://nu.nl" target="_parent">
        <img src="img/dragon.jpg">
        </a>

    </div>

</div>


<div class="punt">
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
</div>

<h1>🎬 Beschikbare Films</h1>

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



<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {slideIndex = 1}
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex-1].style.display = "block";
        dots[slideIndex-1].className += " active";
        setTimeout(showSlides, 2000); // Change image every 2 seconds
    }
</script>