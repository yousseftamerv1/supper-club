<?php
require "includes/db.php";
require "includes/menus.php";

$pageTitle  = "Home";
$activePage = "home";
$base       = "";
require "includes/header.php";

$next = $menus[1]; // the next dinner shown on the home page
?>

<main>
    <!-- Hero -->
    <section id="hero" class="hero">
        <div class="container">
            <h1>A different dinner, every two weeks.</h1>
            <p class="lead">Eight tables, one chef, one theme. We take over a new space each time and cook one menu for everyone in the room.</p>
            <a class="btn btn-warning btn-lg" href="reservation.php">Reserve a seat</a>
        </div>
    </section>

    <!-- How it works: laid out with Flexbox (see .steps in style.css) -->
    <section id="how-it-works" class="container my-5">
        <h2>How it works</h2>
        <div class="steps">
            <div class="step">
                <h3>Pick a dinner</h3>
                <p>Every dinner has its own theme and its own menu.</p>
            </div>
            <div class="step">
                <h3>Reserve your seats</h3>
                <p>Fill in the form. We confirm your booking by email.</p>
            </div>
            <div class="step">
                <h3>Show up hungry</h3>
                <p>We send the address on the day. Everything is served at the table.</p>
            </div>
        </div>
    </section>

    <!-- Next dinner -->
    <section id="next-dinner" class="container my-5">
        <h2>Next dinner</h2>
        <h3><?= e($next["title"]) ?> &ndash; <?= e($next["date"]) ?></h3>
        <p><?= e($next["description"]) ?></p>
        <a class="btn btn-outline-dark" href="menus.php">See all menus</a>
    </section>
</main>

<?php require "includes/footer.php"; ?>
