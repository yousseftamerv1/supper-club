<?php
require "includes/db.php";
require "includes/menus.php";

$pageTitle  = "Menus";
$activePage = "menus";
$base       = "";
require "includes/header.php";
?>

<main class="container my-5">
    <h1>Our menus</h1>

    <!-- Filter buttons. js/main.js reads data-filter and hides the cards that do not match. -->
    <div id="menu-filters" class="my-3">
        <button type="button" class="btn btn-outline-dark active" data-filter="all">All</button>
        <button type="button" class="btn btn-outline-dark" data-filter="Meat">Meat</button>
        <button type="button" class="btn btn-outline-dark" data-filter="Vegetarian">Vegetarian</button>
        <button type="button" class="btn btn-outline-dark" data-filter="Seafood">Seafood</button>
    </div>

    <!-- The menu cards sit in a CSS Grid (see .menu-grid in style.css).
         The card styling and hover effect use Tailwind utility classes. -->
    <section id="menu-grid" class="menu-grid">
        <?php foreach ($menus as $id => $menu) { ?>
            <article class="tw-bg-white tw-rounded-lg tw-shadow-md tw-p-6 tw-border-t-4 tw-border-amber-500 tw-transition tw-duration-300 hover:-tw-translate-y-2 hover:tw-shadow-xl" data-theme="<?= e($menu['type']) ?>">
                <span class="tw-inline-block tw-bg-amber-100 tw-text-amber-900 tw-text-sm tw-px-3 tw-py-1 tw-rounded-full"><?= e($menu["type"]) ?></span>
                <h2 class="tw-text-2xl tw-mt-3"><?= e($menu["title"]) ?></h2>
                <p class="tw-text-gray-600"><?= e($menu["date"]) ?> &middot; <?= e($menu["price"]) ?> EGP per person</p>
                <p><?= e($menu["description"]) ?></p>
                <ul class="menu-courses">
                    <?php foreach ($menu["courses"] as $course) { ?>
                        <li><?= e($course) ?></li>
                    <?php } ?>
                </ul>
                <a class="btn btn-warning" href="reservation.php?dinner=<?= $id ?>">Reserve this dinner</a>
            </article>
        <?php } ?>
    </section>
</main>

<?php require "includes/footer.php"; ?>
