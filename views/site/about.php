<?php
/** @var yii\web\View $this */

$this->title = 'About Us';
?>
<style>
    @font-face {
        font-family: 'GomaOctagon';
        src: url('<?= Yii::getAlias("@web") ?>/fonts/GomaOctagon-lgXde.ttf') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    body {
        margin: 0;
        font-family: 'GomaOctagon', sans-serif;
        background-color: #515152ff;
        color: #333;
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
        z-index: 999;
        background: linear-gradient(to left, #3b4bdb, #1e2a70);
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

    footer {
        background-color: #920909ff;
        color: #ffffff;
        text-align: center;
        padding: 15px 30px;
    }

    /* --- Hero Section --- */
    .hero {
        width: 100%;
        height: 450px;
        background-image: url('<?= Yii::getAlias('@web') ?>/blez-logo.jpg');
        background-size: cover;
        background-position: center -250px;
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

    /* --- Unified Container Style --- */
    .container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 30px;
        border-radius: 6px;
        text-align: center;
        background: linear-gradient(180deg, #ffffffff, #626262ff);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .container h2 {
        font-size: 1.8rem;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .container p {
        line-height: 1.6;
        font-size: 1.05rem;
        color: #222;
        max-width: 800px;
        margin: 0 auto;
    }

    /* --- Mission cards --- */
    .services {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 30px;
    }

    .services .card {
        background: #ffffff;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        text-align: center;
        max-width: 300px;
        flex: 1 1 250px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .services .card img {
        max-width: 70px;
        margin-bottom: 10px;
    }

    .services .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
    }

    .services .card h3 {
        margin: 10px 0 8px;
        color: #222;
    }

    .services .card p {
        font-size: 0.95rem;
        color: #555;
    }
</style>

<!-- Hero Section -->
<div class="hero">
    <div class="hero-overlay">
        <h2>About Blez Cellular</h2>
        <p>Learn more about us below.</p>
    </div>
</div>

<!-- Who We Are -->
<div class="container">
    <h2>Who We Are</h2>
    <p>
        At <strong>Blez Cellular</strong>, we’re more than a mobile repair shop - we’re reliable agents ensuring that
        people are always able to
        connect, communicate, and stay powered in the digital age.
        With roots in reliable technology and a passion for community-driven service, our goal is to make premium
        maintainence experiences accessible to everyone.
    </p>
</div>

<!-- Our Mission -->
<div class="container">
    <h2>Our Mission</h2>
    <p>
        We aim to bridge the gap between affordability and performance - ensuring our customers enjoy
        top-tier repair quality, personalized device support, and a future-ready experience.
    </p>

    <div class="services">
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/protection.svg" alt="Protection">
            <h3>Protection</h3>
            <p>Driven by integrity and built on technology - we repair in smarter, faster and more sustainable ways,
                keeping your phone safer.</p>
        </div>
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/support.svg" alt="Support">
            <h3>Support</h3>
            <p>We believe in long-term solutions that ensure you don't have to come back quickly. Fast, robust, and
                reliable customer service.</p>
        </div>
        <div class="card">
            <img src="<?= Yii::getAlias('@web') ?>/icons/community.svg" alt="Community">
            <h3>Community</h3>
            <p>We connect not just devices - but people. Empowering local growth through accessible tech
                solutions that
                are highly affordable.</p>
        </div>
    </div>
</div>

<!-- Get in Touch -->
<div class="container">
    <h2>Get in Touch</h2>
    <p>
        Have questions? We’re just a click away.
        Reach out to us on <strong style="color: #920909ff">078 609 0672</strong> and discover how Blez Cellular can
        help power your world.
        Visit the <strong>Contacts</strong> tab for more details.
    </p>
</div>