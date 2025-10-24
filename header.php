<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpeedCore Cycling</title>
	<?php  wp_head(); ?>   
    <link href="https://fonts.googleapis.com/css2?family=Arial:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
</head>

<body>
    <header class="header" id="header">
        <div class="container" id="container1">
            <a href="/" class="logo">
                <img src="imeg1." alt="SpeedCore Cycling Logo" class="logo-img">
                <span class="speed-core">SPEEDCORE</span>
            </a>

            <input type="checkbox" id="burger-toggle" class="burger-toggle">
            <label for="burger-toggle" class="burger-menu menuicon">
                <span></span>
                <span></span>
                <span></span>
            </label>

            <nav class="nav">
                <a href="#header" class="nav-home">Головна</a>
                <a href="#program" class="nav-program">Програма</a>
                <a href="#about" class="nav-about">Про нас</a>
                <a href="#contact" class="nav-contact">Контакти</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <img src="header.png" alt="Cyclist in action" id class="header-img">
            <div class="hero-content container">
                <h1 class="hero-text" lang="en">BECOME A FASTER CYCLIST</h1>
                <a href="#contact" class="signup-button" id="signup-but">Записатися</a>
            </div>
        </section>
