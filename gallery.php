<?php
require "includes/db.php";

$pageTitle  = "Gallery";
$activePage = "gallery";
$base       = "";
require "includes/header.php";

// Photo file name => caption. Replace the SVG files in /images with real photos.
$photos = [
    "photo1.jpeg" => "Long table, candles lit",
    "photo2.jpeg" => "Lamb shoulder off the fire",
    "photo3.jpeg" => "Beetroot and labneh",
    "photo4.jpeg" => "Setting up on the rooftop",
    "photo5.jpeg" => "Fresh catch for Salt & Tide",
    "photo6.jpeg" => "Burnt honey tart"
];
?>

<main class="container my-5">
    <h1>Gallery</h1>

    <!-- The photos sit in a CSS Grid (see .gallery-grid in style.css) -->
    <section id="gallery-grid" class="gallery-grid">
        <?php foreach ($photos as $file => $caption) { ?>
            <figure>
                <img src="images/<?= e($file) ?>" alt="<?= e($caption) ?>" width="400" height="300">
                <figcaption><?= e($caption) ?></figcaption>
            </figure>
        <?php } ?>
    </section>
</main>

<?php require "includes/footer.php"; ?>
