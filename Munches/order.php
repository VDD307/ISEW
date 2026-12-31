<?php
require("catalog.php");
$page = "Bag";
$root = "../";
$assets = "";
// Session storage will supply the bag lines in the ordering milestone.
$lines = array();
$subtotal = 0;
$deliveryFee = 12;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munches. | Your Bag</title>
    <link rel="icon" href="images/munches-icon.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bag.css">
    <link rel="stylesheet" href="css/item.css">
    <script src="js/item.js"></script>
    <script src="js/bag.js"></script>
</head>
<body>
    <?php include("header.php"); ?>
    <main class="container bag">
        <h1>Your <span>Bag</span></h1>
        <section id="empty-bag" class="row"<?php if ($lines != array()) { echo ' hidden'; } ?>>
            <img src="images/about-table-cola.jpg" alt="A burger, fries and grilled wraps at Munches">
            <div class="empty-copy">
                <h2>Your bag is empty</h2>
                <p>Explore the menu and pick your favorites for pickup or delivery.</p>
                <a class="bag-action" href="menu.php">Browse Menu</a>
            </div>
        </section>
        <?php if ($lines != array()) { ?>
            <div class="row" id="bag-content">
                <section class="bag-items">
                    <h2>Your items</h2>
                    <?php foreach ($lines as $i => $line) {
                        $category = $line[0];
                        $id = $line[1];
                        $item = $menu[$category][$id];
                        include("item-fields.php");
                        $quantity = $line[2];
                        $total = $item[1] * $quantity;
                        $subtotal += $total;
                    ?>
                        <article class="bag-line row" id="line-<?php echo $i; ?>">
                            <div class="line-photos">
                                <img src="images/<?php echo $photo; ?>" alt="">
                                <?php if ($canUpgrade) { ?>
                                    <div class="meal-photos row">
                                        <img src="images/<?php echo $menu["Sides"]["classic-fries"][3]; ?>" alt="Classic Fries">
                                        <img class="drink-photo" src="images/<?php echo $menu["Drinks"]["soft-drink"][3]; ?>" alt="">
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="line-details">
                                <strong class="line-price">₪<?php echo $total; ?></strong>
                                <h3><?php echo $item[0]; ?></h3>
                                <p class="line-options"></p>
                                <p class="line-meal"></p>
                                <p class="each-price"></p>
                                <input class="unit-price" type="hidden" value="<?php echo $item[1]; ?>">
                                <div class="quantity-control" role="group" aria-label="<?php echo $item[0]; ?> quantity">
                                    <button type="button" aria-label="Decrease quantity" onclick="adjustLine(<?php echo $i; ?>, -1)"<?php if ($quantity == 1) { echo " disabled"; } ?>>&minus;</button>
                                    <span class="line-count"><?php echo $quantity; ?></span>
                                    <button type="button" aria-label="Increase quantity" onclick="adjustLine(<?php echo $i; ?>, 1)"<?php if ($quantity == 10) { echo " disabled"; } ?>>+</button>
                                </div>
                                <button class="edit-line" onclick="editLine(<?php echo $i; ?>)">Edit</button>
                                <button class="remove-line" onclick="removeLine(<?php echo $i; ?>)">Remove</button>
                            </div>
                        </article>
                        <?php include("item-dialog.php"); ?>
                    <?php } ?>
                    <script>
                        // Drink photos follow the same catalog order as the meal selector.
                        var drinkPhotos = [];
                        <?php foreach ($menu["Drinks"] as $drink) { ?>
                            drinkPhotos.push("images/<?php echo $drink[3]; ?>");
                        <?php } ?>
                    </script>
                    <a class="more" href="menu.php">+ Add more items</a>
                </section>
                <section class="bag-summary">
                    <h2>Order summary</h2>
                    <fieldset onchange="updateBag()">
                        <legend>How would you like your order?</legend>
                        <label><input type="radio" name="mode" checked> Pickup</label>
                        <label><input type="radio" name="mode" id="delivery" value="<?php echo $deliveryFee; ?>"> Delivery</label>
                    </fieldset>
                    <div aria-live="polite">
                        <p>Subtotal <strong id="subtotal">₪<?php echo $subtotal; ?></strong></p>
                        <p id="fee">Delivery <strong>₪<?php echo $deliveryFee; ?></strong></p>
                        <p class="grand">Total <strong id="bag-total">₪<?php echo $subtotal; ?></strong></p>
                    </div>
                    <button class="bag-action" disabled>Checkout</button>
                    <p class="bag-help">Checkout isn’t available yet.</p>
                </section>
            </div>
        <?php } ?>
    </main>
    <?php include("footer.php"); ?>
    <script>showBagLines();</script>
</body>
</html>
