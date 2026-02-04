<?php
/** @var yii\web\View $this */
$this->title = 'Blez Cellular';
?>

<style>
    @font-face {
        font-family: 'GomaOctagon';
        src: url('<?= Yii::getAlias("@web") ?>/fonts/GomaOctagon-lgXde.ttf') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    /* --- Global Styles --- */
    body {
        margin: 0;
        font-family: 'GomaOctagon', sans-serif;
        background-color: #515152ff;
        /* light grey */
        color: #333;
        /* dark grey text */
    }


    footer {
        background-color: #920909ff;
        color: #ffffff;
        text-align: center;
        padding: 15px 30px;
    }

    header {
        background: linear-gradient(to right, #f64e4eff, #920909ff);
        color: #ffffff;
        text-align: center;
        padding: 15px 30px;
    }

    nav {
        position: sticky;
        top: 0;
        /* distance from the top of the viewport */
        z-index: 999;
        /* ensures it stays above other content */
        background: linear-gradient(to left, #3b4bdb, #1e2a70);
        /* keep your gradient */
        box-shadow: 0 10px 6px rgba(0, 0, 0, 0.15);
    }


    nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
    }

    nav li {
        margin: 0 15px;
    }

    nav a {
        color: #ffffff;
        text-decoration: none;
        font-weight: bold;
        padding: 10px 5px;
        display: block;
        transition: color 0.2s ease;
    }

    nav a:hover {
        text-decoration: underline;
        color: #d1d1d5;
    }


    /* --- Hero Section --- */
    .hero {
        width: 100%;
        height: 400px;
        background-image: url('<?= Yii::getAlias('@web') ?>/blez-logo.jpg');
        background-size: cover;
        background-position: center -295px;
        /* Manual change^^ */
        background-repeat: no-repeat;
        position: relative;
        margin-bottom: 30px;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .hero-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: #e1e1e5;
        /* light grey text for hero */
        text-align: center;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
        z-index: 2;
    }

    .hero-overlay h2 {
        font-size: 2.5rem;
        margin: 0 0 10px;
    }

    .hero-overlay p {
        font-size: 1.2rem;
        margin: 0;
    }

    /* --- Container --- */
    .container {
        max-width: 1100px;
        margin: 30px auto;
        /* background: #b4b1b1ff; */
        text-align: center;
        /* white containers */
        padding: 25px;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        /* lighter shadow */
    }

    /* --- Service Cards --- */
    .services {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        gap: 20px;
    }

    #service-gradient {
        background: linear-gradient(180deg, #ffffffff, #626262ff);

    }

    .card {
        flex: 1;
        background: #ffffff;
        /* white card */
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        padding: 20px;
        text-align: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card img {
        max-width: 80px;
        margin-bottom: 15px;
    }

    .card h3 {
        margin: 10px 0;
        color: #222;
        /* darker grey heading */
    }

    .card p {
        font-size: 0.95rem;
        color: #555;
        /* medium grey text */
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .card:hover h3,
    .card:hover p {
        color: #ffffffff;
        text-shadow: 0 0 8px #000000ff, 0 0 12px #fdffffff;
        transition: color 0.3s ease, text-shadow 0.3s ease;
    }


    /* --- Gallery --- */
    #gallery-gradient {
        background: linear-gradient(180deg, #f94242ff, #920909ff);

    }

    #location-gradient {
        background: linear-gradient(180deg, #394dfdff, #1b9413ff);

    }

    .gallery-carousel {
        margin-top: 20px;
        display: flex;
        gap: 10px;
        justify-content: center;
        /* centers the carousel items nicely */
        align-items: stretch;
        /* ensures all items stretch to same height */
    }

    .carousel-item {
        flex: 1;
        max-width: 270px;
        /* optional: controls the largest width */
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: visible;
        /* ensures image overflow is clipped */
        border-radius: 6px;
    }

    .carousel-item img {
        width: 100%;
        height: 200px;
        /* fixed height for uniformity */
        object-fit: cover;
        /* crops any extra while filling the box */
        border-radius: 6px;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }


    .carousel-item img:hover {
        transform: scale(1.05);
        box-shadow: 0 0 16px 4px rgba(255, 136, 0, 1);
    }

    /* --- Lightbox --- */
    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .lightbox-content {
        display: flex;
        align-items: center;
        max-width: 90%;
        max-height: 90%;
    }

    .lightbox img {
        max-width: 70%;
        max-height: 100%;
        border-radius: 6px;
        opacity: 0;
        transform: scale(0.9);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .lightbox img.show {
        opacity: 1;
        transform: scale(1);
    }

    #lightbox-caption {
        color: #f0f0f0;
        font-size: 1.2rem;
        margin-left: 20px;
        max-width: 300px;
        opacity: 0;
        transform: translateY(-30px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    #lightbox-caption.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<!-- Hero Section -->
<div class="hero">
    <div class="hero-overlay">
        <h2>Welcome to Blez Cellular</h2>
        <p>Your one-stop shop for mobile solutions</p>
    </div>
</div>

<!-- Services Container -->
<div class="container" id="service-gradient">
    <h2>Our Services</h2>
    <div class="services">
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/repair.svg" alt="Repair">
            <h3>Cellphone Repair</h3>
            <p>Fast and reliable repairs for all phone models.</p>
        </div>
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/flashing.png" alt="Flashing">
            <h3>Flashing</h3>
            <p>Secure flashing to update and fix software issues.</p>
        </div>
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/unlocking.svg" alt="Unlocking">
            <h3>Unlocking</h3>
            <p>Unlock your device safely for full functionality.</p>
        </div>
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/upgrade.svg" alt="Software Upgrade">
            <h3>Software Upgrade</h3>
            <p>Upgrade your phone software efficiently and safely.</p>
        </div>
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/usb.svg" alt="Accessories">
            <h3>Accessories</h3>
            <p>Quality phone accessories to enhance your device experience.</p>
        </div>
    </div>
</div>

<!-- Gallery Container -->
<div class="container" id="gallery-gradient">
    <h2 style="color: gold">Gallery</h2>
    <div class="gallery-carousel">
        <div class="carousel-item"><img src="<?= Yii::getAlias('@web') ?>/blez-shop1.jpg"
                alt="Inventory shelf as well as pending repairs"></div>
        <div class="carousel-item"><img src="<?= Yii::getAlias('@web') ?>/blez-shop2.jpg"
                alt="Repair section/Main workstation"></div>
        <div class="carousel-item"><img src="<?= Yii::getAlias('@web') ?>/blez-shop3.jpg"
                alt="Rework station with hot air gun and soldering iron for more comprehensive repairs"></div>
        <div class="carousel-item"><img src="<?= Yii::getAlias('@web') ?>/blez-shop4.jpg"
                alt="Smartphone-related accessories such as phone cases, screen protectors and USB cables"></div>
    </div>
</div>

<!-- Lightbox Overlay -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <div class="lightbox-content">
        <img id="lightbox-img" src="" alt="Expanded Image">
        <div id="lightbox-caption"></div>
    </div>
</div>

<!-- Location Section -->
<div class="container" id="location-gradient">
    <h2 style="color: cyan;">Our Location</h2>
    <iframe
        src="https://www.google.com/maps/embed?pb=!4v1760793808870!6m8!1m7!1sikHFU1eXbwijKzgpgJcBAA!2m2!1d-26.02448990699033!2d27.9238913510492!3f260.5309005760797!4f1.6033834957156188!5f0.7820865974627469"
        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<script>
    const galleryItems = document.querySelectorAll('.carousel-item img');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');

    galleryItems.forEach(img => {
        img.addEventListener('click', () => {
            lightboxImg.src = img.src;
            lightboxCaption.textContent = img.alt;
            lightbox.style.display = 'flex';

            requestAnimationFrame(() => {
                lightboxImg.classList.add('show');
                lightboxCaption.classList.add('show');
            });
        });
    });

    function closeLightbox() {
        lightbox.style.display = 'none';
        lightboxImg.src = '';
        lightboxCaption.textContent = '';
        lightboxImg.classList.remove('show');
        lightboxCaption.classList.remove('show');
    }
</script>