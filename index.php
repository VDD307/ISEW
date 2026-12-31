<?php
require("Munches/catalog.php");
$page = "Home";
$root = "";
$assets = "Munches/";
$featured = array("bbq" => "Burgers", "mushroom-swiss" => "Burgers",
    "chicken" => "Chicken", "chipotle-wrap" => "Wraps", "steak-wrap" => "Wraps",
    "wings" => "Chicken", "fries" => "Sides", "onion-rings" => "Sides");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munches. | Home</title>
    <link rel="icon" href="Munches/images/munches-icon.png">
    <link rel="stylesheet" href="Munches/css/style.css">
    <link rel="stylesheet" href="Munches/css/item.css">
    <script src="Munches/js/item.js"></script>
    <script src="Munches/js/home.js"></script>
</head>
<body>
    <?php include("Munches/header.php"); ?>

    <main>
        <!-- Top banner: slogan and food commercial -->
        <section class="hero">
            <div class="container row hero-row">
                <div class="hero-copy">
                    <h1>Bring&nbsp;the&nbsp;bunch.<br> <span>Let&rsquo;s munch.</span></h1>
                    <p>Juicy burgers. Crispy chicken. Golden sides.</p>
                </div>
                <div class="hero-media">
                    <video autoplay muted loop playsinline controls poster="Munches/images/promo-poster.jpg" aria-label="Munches food commercial">
                        <source src="Munches/media/munches-promo.mp4" type="video/mp4">
                        Your browser does not support video playback.
                    </video>
                </div>
            </div>
        </section>

        <!-- Featured items and category filters -->
        <section class="featured container" id="featured">
            <div class="section-heading row">
                <div class="section-title">
                    <h2>Featured <span>Munches</span></h2>
                </div>
                <form class="filters" aria-label="Filter featured items">
                    <button class="filter-button" id="filter-all" type="button" onclick="filterDishes('all')">All</button>
                    <button class="filter-button" id="filter-burgers" type="button" onclick="filterDishes('burgers')">Burgers</button>
                    <button class="filter-button" id="filter-chicken" type="button" onclick="filterDishes('chicken')">Chicken &amp; wraps</button>
                    <button class="filter-button" id="filter-sides" type="button" onclick="filterDishes('sides')">Wings &amp; sides</button>
                </form>
            </div>
            <!-- Each card is one big button that opens the pop-up below -->
            <div class="row dishes">
                <?php foreach ($featured as $id => $category) {
                    $item = $menu[$category][$id];
                    include("Munches/menu-item.php");
                } ?>
            </div>
        </section>

        <!-- About the restaurant -->
        <section class="about-section container" id="about" aria-labelledby="about-heading">
            <div class="about-panel row">
                <div class="about-photo" aria-hidden="true"><div class="about-photo-image"></div></div>
                <div class="about-copy">
                    <h2 id="about-heading">About Munches</h2>
                    <p>At Munches, the fries go in the middle. We&rsquo;re a casual burger bar with warm lighting and room to settle in, whether you&rsquo;re out with friends or bringing the family.</p>
                    <p>Our smash burgers come off the griddle with crisp edges, our fried chicken gets a brush of hot honey, and the wraps are toasted until golden.</p>
                    <p>Dine in, swing by for pickup, or get it delivered.</p>
                    <dl class="about-details">
                        <div><dt>Location</dt><dd>Downtown Haifa, Israel</dd></div>
                        <div><dt>Opening hours</dt><dd>Daily · 12:00–22:00</dd></div>
                        <div><dt>Email</dt><dd>munches.haifa@gmail.com</dd></div>
                        <div><dt>Phone</dt><dd>04-000-2746</dd></div>
                    </dl>
                </div>
            </div>
        </section>
    </main>

    <?php include("Munches/footer.php"); ?>
</body>
</html>
