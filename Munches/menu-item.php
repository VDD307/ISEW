<?php
    include($assets . "item-fields.php");
    if ($page == "Home") {
?>
    <article class="dish-card" id="dish-<?php echo $id; ?>">
        <div class="dish-image"><img src="Munches/images/<?php echo $photo; ?>" alt=""></div>
        <div class="dish-body">
            <p class="category"><?php echo $category; ?></p>
            <div class="row dish-title"><h3><?php echo $name; ?></h3><p class="price">₪<?php echo $price; ?></p></div>
            <p><?php echo $description; ?></p>
        </div>
        <button class="dish-customize" type="button" onclick="openItem('<?php echo $id; ?>')" aria-label="Order <?php echo $name; ?>" aria-haspopup="dialog"><span class="order-label">Order</span></button>
    </article>
    <?php include("Munches/item-dialog.php"); ?>
<?php } else { ?>
    <article class="menu-item">
        <button class="item-button" onclick="openItem('<?php echo $id; ?>')">
            <span class="item-photo"><img src="images/<?php echo $photo; ?>" alt=""></span>
            <span class="item-copy">
                <span class="item-price">₪<?php echo $price; ?></span>
                <strong><?php echo $name; ?></strong>
                <span class="item-description"><?php echo $description; ?></span>
            </span>
            <span class="add-item">+ Add</span>
        </button>
        <?php include("item-dialog.php"); ?>
    </article>
<?php } ?>
