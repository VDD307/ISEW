        <dialog class="meal-dialog" id="<?php echo $dialogId; ?>" aria-labelledby="name-<?php echo $dialogId; ?>">
            <div class="dialog-heading">
                <button class="dialog-close" aria-label="Close" onclick="closeItem('<?php echo $dialogId; ?>')">&times;</button>
                <h2 id="name-<?php echo $dialogId; ?>"><?php echo $name; ?></h2>
            </div>
            <div class="row dialog-content">
                <div class="customize-photo">
                    <img src="<?php echo $assets; ?>images/<?php echo $photo; ?>" alt="">
                    <p><?php echo $description; ?></p>
                </div>
                <form class="customize-form" onchange="updateTotal('<?php echo $dialogId; ?>')" onsubmit="return false;">
                    <input type="hidden" class="base-price" value="<?php echo $price; ?>">
                    <div class="quantity-row row">
                        <label id="quantity-label-<?php echo $dialogId; ?>">Quantity</label>
                        <div class="quantity-control" role="group" aria-labelledby="quantity-label-<?php echo $dialogId; ?>">
                            <button type="button" aria-label="Decrease quantity" onclick="changeQuantity('<?php echo $dialogId; ?>', -1)" disabled>&minus;</button>
                            <span aria-live="polite">1</span>
                            <button type="button" aria-label="Increase quantity" onclick="changeQuantity('<?php echo $dialogId; ?>', 1)">+</button>
                        </div>
                    </div>
                    <?php if ($group != "plain") { ?>
                        <div class="portion-row row">
                            <strong class="portion-title"><?php
                                if ($group == "beef") {
                                    echo "Beef patties";
                                } elseif ($category == "Drinks") {
                                    echo "Drink size";
                                } else {
                                    echo "Portion";
                                }
                            ?></strong>
                            <div class="portion-control">
                                <button type="button" aria-label="Decrease size" onclick="changeSize('<?php echo $dialogId; ?>', -1)" disabled>&minus;</button>
                                <span aria-live="polite"></span>
                                <button type="button" aria-label="Increase size" onclick="changeSize('<?php echo $dialogId; ?>', 1)">+</button>
                            </div>
                            <select class="portion-choice" hidden>
                                <?php foreach ($portions[$group] as $portion => $cost) { ?>
                                    <option value="<?php echo $cost; ?>"><?php echo $portion;
                                        if ($cost > 0) { echo " · +₪" . $cost; } ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    <?php } ?>
                    <?php if ($canUpgrade) { ?>
                        <fieldset>
                            <legend>Make it a meal</legend>
                            <label class="check-label"><input class="meal-choice" type="checkbox" value="<?php echo $mealPrice; ?>">Add <?php echo $mealFries; ?> and a drink <span>+₪<?php echo $mealPrice; ?></span></label>
                            <div class="meal-options row">
                                <label>Choose your drink
                                    <select class="meal-drink">
                                        <?php foreach ($menu["Drinks"] as $drinkId => $drink) { ?>
                                            <option value="<?php echo $drinkId; ?>"><?php echo $drink[0]; ?></option>
                                        <?php } ?>
                                    </select>
                                </label>
                                <label class="check-label size-drink"><input type="checkbox" value="<?php echo $portions["drink"]["Large"]; ?>">Large drink <span>+₪<?php echo $portions["drink"]["Large"]; ?></span></label>
                                <p class="meal-note">Meals include a regular serving of Classic Fries. Order fries separately to choose your size, sauces or toppings.</p>
                            </div>
                        </fieldset>
                    <?php } ?>
                    <div class="main-options">
                        <?php if ($canUpgrade) { ?>
                            <strong><?php echo $name; ?></strong>
                        <?php } ?>
                    <?php foreach ($recipes as $key => $recipe) {
                        if ($key == $id) { ?>
                            <fieldset class="sauces">
                                <legend>Sauces</legend>
                                <?php foreach ($sauces as $sauce => $icon) {
                                    if ($icon != "" || $recipe[0] == $sauce) { ?>
                                        <label class="check-label sauce-option">
                                            <?php if ($icon != "") { ?><img src="<?php echo $assets; ?>images/toppings/sauce-<?php echo $icon; ?>.webp" alt=""><?php } ?>
                                            <input type="checkbox" value="<?php echo $sauce; ?>" <?php if ($recipe[0] == $sauce) { echo "checked"; } ?> onchange="changeSauce('<?php echo $dialogId; ?>', false)"><?php echo $sauce; ?>
                                        </label>
                                    <?php }
                                } ?>
                                <label class="check-label sauce-option"><img src="<?php echo $assets; ?>images/toppings/sauce-none.webp" alt=""><input type="checkbox" value="No sauce" onchange="changeSauce('<?php echo $dialogId; ?>', true)">No sauce</label>
                            </fieldset>
                            <?php if ($recipe[1] != array() || $group == "beef") { ?>
                                <fieldset>
                                    <legend>Toppings &amp; extras</legend>
                                    <?php if ($group == "beef" || $group == "chicken" || $group == "steak" || $id == "fries") { ?>
                                        <label class="check-label"><img src="<?php echo $assets; ?>images/toppings/cheddar.webp" alt=""><input class="extra cheese-extra" type="checkbox" value="5">Extra cheese <span>+₪5</span></label>
                                    <?php } ?>
                                    <?php if ($id == "bbq") { ?>
                                        <label class="check-label topping-level"><img src="<?php echo $assets; ?>images/toppings/crispy-onions.webp" alt="">Crispy onions
                                            <select class="onion-level"><option value="0">Included</option><option value="6">Extra (+₪6)</option><option value="0">None</option></select>
                                        </label>
                                    <?php } elseif ($group == "beef") { ?>
                                        <label class="check-label"><img src="<?php echo $assets; ?>images/toppings/crispy-onions.webp" alt=""><input class="extra" type="checkbox" value="6">Extra crispy onions <span>+₪6</span></label>
                                    <?php } ?>
                                    <?php if ($group == "beef" && $id != "jalapeno") { ?>
                                        <label class="check-label"><img src="<?php echo $assets; ?>images/toppings/raw-onions.webp" alt=""><input class="free-extra" type="checkbox" value="Raw onion">Raw onion</label>
                                        <label class="check-label"><img src="<?php echo $assets; ?>images/toppings/jalapenos.webp" alt=""><input class="free-extra" type="checkbox" value="Jalapeños">Jalapeños</label>
                                    <?php } ?>
                                    <?php foreach ($recipe[1] as $ingredient) { ?>
                                        <label class="check-label">
                                            <?php foreach ($toppingImages as $topping => $image) {
                                                if ($ingredient == $topping) { ?>
                                                    <img src="<?php echo $assets; ?>images/toppings/<?php echo $image; ?>.webp" alt="">
                                                <?php }
                                            } ?>
                                            <input class="included" type="checkbox" value="<?php echo $ingredient; ?>" checked><?php echo $ingredient; ?>
                                        </label>
                                    <?php } ?>
                                </fieldset>
                            <?php } ?>
                        <?php }
                    } ?>
                    </div>
                </form>
            </div>
            <div class="price-summary" aria-live="polite">
                <div class="row"><span>Total</span><strong id="total-<?php echo $dialogId; ?>"></strong></div>
                <p class="item-summary"></p>
                <?php if ($page == "Bag") { ?>
                    <button type="button" class="save-line" onclick="saveLine(<?php echo $i; ?>)">Save changes</button>
                    <button type="button" class="cancel-line" onclick="closeItem('<?php echo $dialogId; ?>')">Cancel</button>
                <?php } else { ?>
                <button type="button" class="bag-preview" disabled>Add to Bag</button>
                <p class="bag-note">Ordering isn’t available yet.</p>
                <?php } ?>
            </div>
        </dialog>
