<?php
    $name = $item[0];
    $price = $item[1];
    $description = $item[2];
    $photo = $item[3];
    $group = $item[4];
    $canUpgrade = $category == "Burgers" || $category == "Wraps" || $id == "chicken" || $id == "grilled";
    $dialogId = $id;
    if ($page == "Bag") {
        $dialogId = "edit-" . $i;
    }
