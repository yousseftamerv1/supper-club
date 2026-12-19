<?php
// header.php - the top of every page (HTML head + navbar).
// The page must set $pageTitle, $activePage and $base BEFORE including this file:
//   $pageTitle  = text for the browser tab
//   $activePage = which nav link to highlight (home, menus, chefs, gallery, reserve, admin)
//   $base       = "" for normal pages, "../" for pages inside the admin folder

// Returns "active" for the link that matches the current page.
function active($name, $activePage) {
    if ($name === $activePage) {
        return "active";
    }
    return "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | The Wandering Table</title>

    <!-- Bootstrap: used for the navbar and the reservation form -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind: used for the menu-card styling and hover effects.
         preflight is switched off so Tailwind does not reset Bootstrap's styles.
         prefix 'tw-' means every Tailwind class must start with tw-, so Tailwind's
         classes (like collapse or container) cannot clash with Bootstrap's classes of the same name. -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { prefix: 'tw-', corePlugins: { preflight: false } };</script>

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= $base ?>index.php">The Wandering Table</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link <?= active('home', $activePage) ?>" href="<?= $base ?>index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= active('menus', $activePage) ?>" href="<?= $base ?>menus.php">Menus</a></li>
                    <li class="nav-item"><a class="nav-link <?= active('chefs', $activePage) ?>" href="<?= $base ?>chefs.php">Chefs</a></li>
                    <li class="nav-item"><a class="nav-link <?= active('gallery', $activePage) ?>" href="<?= $base ?>gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link <?= active('reserve', $activePage) ?>" href="<?= $base ?>reservation.php">Reserve</a></li>
                    <?php if (isset($_SESSION["admin_logged_in"])) { ?>
                        <li class="nav-item"><a class="nav-link <?= active('admin', $activePage) ?>" href="<?= $base ?>admin/index.php">Reservations</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $base ?>admin/logout.php">Log out</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
