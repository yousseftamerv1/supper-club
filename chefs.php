<?php
require "includes/db.php";

$pageTitle  = "Chefs";
$activePage = "chefs";
$base       = "";
require "includes/header.php";
?>

<main class="container my-5">
    <h1>Meet the chefs</h1>

    <!-- Each chef is laid out with Flexbox (see .chef in style.css) -->
    <section id="chef-1" class="chef">
        <img src="images/chef1.jpeg" alt="Portrait of Chef Laila Hassan" width="260" height="260">
        <div>
            <h2>Laila Hassan</h2>
            <p>Laila learned to cook on her grandmother's coal stove in Alexandria. She left a bank job in 2019 to run her first dinner on a rooftop, with six guests and borrowed chairs.</p>
            <p>She leads our fire and seafood nights.</p>
        </div>
    </section>

    <section id="chef-2" class="chef">
        <img src="images/chef2.jpeg" alt="Portrait of Chef Omar Fathy" width="260" height="260">
        <div>
            <h2>Omar Fathy</h2>
            <p>Omar trained in Cairo restaurant kitchens before deciding he preferred cooking for people he could see eating. He grows herbs on his balcony and builds every menu around what the market has that week.</p>
            <p>He leads our vegetarian dinners.</p>
        </div>
    </section>
</main>

<?php require "includes/footer.php"; ?>
