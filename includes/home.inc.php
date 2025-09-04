<?php
include "connection/connection.php";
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

</body>
</html>