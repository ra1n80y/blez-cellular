<?php

/** @var yii\web\View $this */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\Html;

$this->title = 'Our Contacts';
$this->params['breadcrumbs'][] = $this->title;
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
        background: linear-gradient(180deg, #8f8c8cff, #626262ff);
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
        padding: 32px 30px;
    }

    /* Contact title */
    .site-contact h1 {
        color: #fff;
        margin-top: 30px;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
    }

    /* Container for all cards */
    .contact-cards {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        gap: 2rem;
        justify-content: center;
        align-items: center;
        margin: 3rem auto;
        max-width: 900px;
    }

    /* Flip card container */
    .flip-card {
        background-color: transparent;
        width: 180px;
        height: 180px;
        perspective: 1000px;
    }

    /* Flip card inner wrapper */
    .flip-card-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transition: transform 0.8s;
        transform-style: preserve-3d;
    }

    /* Flip on hover */
    .flip-card:hover .flip-card-inner {
        transform: rotateY(180deg);
    }

    /* Card faces */
    .flip-card-front,
    .flip-card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 18px;
        backface-visibility: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
        font-size: 1rem;
        color: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    /* Shared gradient background (same as “Our Services” cards) */
    .flip-card-front {
        background: linear-gradient(135deg, #3b4bdb, #1e2a70, #920909);
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .flip-card-front img {
        width: 65%;
        height: 65%;
        filter: drop-shadow(0 0 4px rgba(255, 255, 255, 0.3));
    }

    /* Back face */
    .flip-card-back {
        background: linear-gradient(135deg, #f64e4e, #b22c2c, #3b4bdb);
        transform: rotateY(180deg);
        text-align: center;
        font-size: 1rem;
        border: 2px solid rgba(255, 255, 255, 0.25);
    }

    .flip-card-back a {
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.25s;
    }

    .flip-card-back a:hover {
        color: #d1d1d5;
        text-decoration: underline;
    }
</style>

<div class="site-contact">
    <h1 style="text-align: center;"><?= Html::encode($this->title) ?></h1>

    <div class="contact-cards">
        <!-- Instagram -->
        <div class="flip-card instagram">
            <div class="flip-card-inner">
                <div class="flip-card-front">
                    <img src="<?= Yii::getAlias('@web/icons/insta.svg') ?>" alt="Instagram">
                </div>
                <div class="flip-card-back">
                    <a href="https://www.instagram.com/" target="_blank">Instagram.com</a>
                </div>
            </div>
        </div>

        <!-- Gmail -->
        <div class="flip-card gmail">
            <div class="flip-card-inner">
                <div class="flip-card-front">
                    <img src="<?= Yii::getAlias('@web/icons/gmail.svg') ?>" alt="Gmail">
                </div>
                <div class="flip-card-back">
                    <a href="https://mail.google.com/">Email Us</a>
                </div>
            </div>
        </div>

        <!-- Twitter -->
        <div class="flip-card twitter">
            <div class="flip-card-inner">
                <div class="flip-card-front">
                    <img src="<?= Yii::getAlias('@web/icons/x.svg') ?>" alt="Twitter">
                </div>
                <div class="flip-card-back">
                    <a href="https://twitter.com/" target="_blank">X.com</a>
                </div>
            </div>
        </div>
    </div>
</div>