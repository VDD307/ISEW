<?php
require("catalog.php");
$page = "Menu";
$root = "../";
$assets = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munches. | Menu</title>
    <link rel="icon" href="images/munches-icon.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/item.css">
    <script src="js/item.js"></script>
    <script src="js/menu.js"></script>
</head>
<body>
    <?php include("header.php"); ?>

    <main class="container menu">
        <div class="row menu-top">
            <div class="menu-heading">
            <h1>Our <span>menu</span></h1>
            <p><script>document.write("All prices in Israeli shekels (₪).");</script></p>
            </div>
            <form class="menu-search" onsubmit="searchMenu(); return false;">
                <label for="menu-query">Search the menu</label>
                <div class="row">
                    <input id="menu-query" type="text" placeholder="Item or ingredient">
                    <button class="search-menu">Search</button>
                </div>
            </form>
        </div>
        <div id="categories">
            <button class="filter-button" id="filter-all" onclick="filterMenu('All')">All</button>
            <?php foreach ($menu as $category => $items) { ?>
                <button class="filter-button" onclick="filterMenu('<?php echo $category; ?>')"><?php echo $category; ?></button>
            <?php } ?>
        </div>
        <p id="results" aria-live="polite"></p>
        <?php foreach ($menu as $category => $items) { ?>
            <section class="menu-section row">
                <h2><?php echo $category; ?></h2>
                <?php foreach ($items as $id => $item) {
                    include("menu-item.php");
                } ?>
            </section>
        <?php } ?>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>
