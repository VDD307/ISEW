<?php
// Each item has a name, price in shekels, description, photo and option group.
$menu = array(
    "Burgers" => array(
        "classic" => array("Classic Smash", 45, "120g smash patty, cheddar, tomato, lettuce, pickles and house sauce.", "classic-smash.jpg", "beef"),
        "bbq" => array("Smoky BBQ Burger", 52, "120g smash patty, cheddar, crispy onions and smoky BBQ sauce.", "smoky-bbq.jpg", "beef"),
        "mushroom-swiss" => array("Mushroom Swiss Smash", 54, "120g smash patty, melted Swiss, sautéed mushrooms and garlic aioli.", "mushroom-swiss-smash.jpg", "beef"),
        "jalapeno" => array("Jalapeño Smash", 49, "120g smash patty, guacamole, tortilla chips, jalapeños, cheddar, red onion and chipotle sauce.", "jalapeno.jpg", "beef"),
        "brisket" => array("Smoked Brisket Burger", 59, "120g smash patty, smoked brisket, red cabbage slaw and BBQ sauce.", "brisket.jpg", "beef"),
        "pineapple" => array("Teriyaki Pineapple Burger", 53, "120g beef patty, grilled pineapple, lettuce, teriyaki glaze and ginger mayo.", "pineapple.jpg", "beef"),
        "sunrise" => array("Sunrise Burger", 51, "120g beef patty, fried egg, crispy hash brown and house sauce.", "sunrise.jpg", "beef"),
        "halloumi" => array("Grilled Halloumi Burger", 50, "Grilled halloumi, roasted peppers, arugula and pesto on a sesame bun.", "halloumi.jpg", "plain")
    ),
    "Chicken" => array(
        "grilled" => array("Grilled Chicken Sandwich", 44, "Char-grilled chicken, lettuce, pickles and house sauce.", "grilled.jpg", "chicken"),
        "chicken" => array("Hot Honey Crispy Chicken", 42, "Crispy chicken glazed with hot honey, lettuce and pickles on a toasted bun.", "crispy-chicken.jpg", "chicken"),
        "tenders" => array("Crispy Chicken Tenders", 36, "Four golden chicken tenders with honey mustard dip.", "tenders.jpg", "plain"),
        "skewers" => array("Lemon Herb Chicken Skewers", 43, "Two char-grilled chicken skewers with fresh herbs, lemon and garlic dip.", "skewers.jpg", "plain"),
        "wings" => array("Garlic-Parmesan Wings", 35, "Six wings tossed in garlic butter and grated Parmesan.", "chicken-wings.jpg", "wings"),
        "buffalo" => array("Buffalo Wings", 35, "Six crispy wings tossed in tangy hot sauce with garlic dip.", "buffalo.jpg", "wings")
    ),
    "Wraps" => array(
        "chipotle-wrap" => array("Smoky Chipotle Chicken Wrap", 39, "Grilled chicken, lettuce, tomato and smoky chipotle sauce.", "smoky-chipotle-wrap.jpg", "chicken"),
        "steak-wrap" => array("Steak &amp; Pepper Wrap", 49, "Seared steak strips, bell peppers, sautéed onions and garlic aioli.", "steak-pepper-wrap.jpg", "steak"),
        "grilled-wrap" => array("Grilled Chicken Wrap", 39, "Grilled chicken, lettuce, tomato and house sauce in a toasted tortilla.", "chicken-wrap.jpg", "chicken"),
        "garden-wrap" => array("Roasted Pepper Wrap", 34, "Roasted peppers, mushrooms, lettuce and garlic aioli.", "garden-wrap.jpg", "plain")
    ),
    "Sides" => array(
        "wedges" => array("Potato Wedges", 21, "Skin-on potato wedges with paprika and garlic dip.", "wedges.jpg", "fries"),
        "sweet" => array("Sweet Potato Fries", 23, "Crispy sweet potato fries with smoky chipotle dip.", "sweet.jpg", "fries"),
        "fries" => array("Loaded Fries", 24, "Golden fries, melted cheese, crispy onions and house sauce.", "loaded-fries.jpg", "fries"),
        "onion-rings" => array("Crispy Onion Rings", 22, "Thick-cut onion rings in a golden coating with chipotle dip.", "chipotle-onion-rings.jpg", "plain"),
        "classic-fries" => array("Classic Fries", 18, "Lightly salted fries with house sauce on the side.", "classic-fries.jpg", "fries"),
        "salad" => array("Garden Salad", 30, "Mixed greens, tomato and cucumber with lemon dressing.", "salad.jpg", "plain"),
        "slaw" => array("House Slaw", 15, "Shredded cabbage and carrots in a creamy lemon dressing.", "slaw.jpg", "plain"),
        "corn" => array("Grilled Corn", 16, "Charred corn on the cob brushed with garlic butter.", "corn.jpg", "plain")
    ),
    "Drinks" => array(
        "soft-drink" => array("Coca-Cola", 10, "Classic Coca-Cola served over ice.", "soft-drink.jpg", "soda"),
        "zero" => array("Coca-Cola Zero", 10, "Sugar-free cola with ice and a wedge of lemon.", "zero.jpg", "soda"),
        "fanta" => array("Fanta Orange", 10, "Sparkling orange soda over ice.", "fanta.jpg", "soda"),
        "sprite" => array("Sprite", 10, "Lemon-lime soda with ice and fresh lime.", "sprite.jpg", "soda"),
        "lemonade" => array("Mint Lemonade", 14, "Fresh lemon juice and mint over ice.", "lemonade.jpg", "drink"),
        "tea" => array("Peach Iced Tea", 12, "Black tea with peach and a squeeze of lemon.", "tea.jpg", "drink"),
        "juice" => array("Orange Juice", 15, "Freshly squeezed oranges, served chilled.", "juice.jpg", "drink"),
        "still-water" => array("Still Water", 8, "A chilled 500ml bottle.", "still-water.jpg", "plain"),
        "water" => array("Sparkling Water", 9, "A chilled 330ml bottle.", "water.jpg", "plain")
    ),
    "Desserts" => array(
        "brownie" => array("Chocolate Brownie", 22, "Warm dark chocolate brownie with vanilla ice cream.", "brownie.jpg", "plain"),
        "cookie" => array("Chocolate Chip Cookie", 12, "A soft cookie with chocolate chunks and flaky salt.", "cookie.jpg", "plain"),
        "sundae" => array("Caramel Sundae", 19, "Vanilla ice cream, salted caramel and cookie crumbs.", "sundae.jpg", "plain"),
        "cheesecake" => array("Berry Cheesecake", 25, "Creamy cheesecake on a biscuit base with mixed berry compote.", "cheesecake.jpg", "plain")
    )
);

// Portion labels and the extra cost per item.
$portions = array(
    "beef" => array("Single · 120g" => 0, "Double · 240g" => 15, "Triple · 360g" => 30),
    "chicken" => array("Regular" => 0, "Extra chicken" => 12),
    "steak" => array("Regular" => 0, "Extra steak" => 14),
    "wings" => array("6 wings" => 0, "12 wings" => 25),
    "fries" => array("Regular" => 0, "Large" => 7),
    "drink" => array("Regular" => 0, "Large" => 4),
    "plain" => array()
);
$portions["soda"] = $portions["drink"];
$mealPrice = 20;
$mealFries = $menu["Sides"]["classic-fries"][0];

// Default sauce followed by ingredients that can be left out.
$recipes = array(
    "brisket" => array("BBQ", array("Red cabbage slaw")),
    "pineapple" => array("Ginger mayo", array("Lettuce", "Pineapple", "Teriyaki glaze")),
    "tenders" => array("Honey mustard", array()),
    "skewers" => array("Garlic", array()),
    "sunrise" => array("House", array("Fried egg", "Hash brown")),
    "halloumi" => array("Pesto", array("Roasted peppers", "Arugula")),
    "wedges" => array("Garlic", array()),
    "sweet" => array("Chipotle", array()),
    "bbq" => array("BBQ", array("Cheddar")),
    "mushroom-swiss" => array("Garlic", array("Mushrooms", "Swiss cheese")),
    "classic" => array("House", array("Lettuce", "Tomato", "Pickles", "Cheddar")),
    "jalapeno" => array("Chipotle", array("Red onion", "Jalapeños", "Cheddar", "Guacamole", "Tortilla chips")),
    "chicken" => array("Hot honey", array("Lettuce", "Pickles")),
    "grilled" => array("House", array("Lettuce", "Pickles")),
    "wings" => array("Garlic-Parmesan", array()),
    "buffalo" => array("Spicy", array()),
    "chipotle-wrap" => array("Chipotle", array("Lettuce", "Tomato")),
    "steak-wrap" => array("Garlic", array("Bell peppers", "Sautéed onions")),
    "grilled-wrap" => array("House", array("Lettuce", "Tomato")),
    "garden-wrap" => array("Garlic", array("Peppers", "Mushrooms", "Lettuce")),
    "fries" => array("House", array("Crispy onions", "Cheese")),
    "onion-rings" => array("Chipotle", array()),
    "classic-fries" => array("House", array())
);
$sauces = array("House" => "house", "BBQ" => "bbq", "Garlic" => "garlic",
    "Spicy" => "spicy", "Hot honey" => "hot-honey", "Garlic-Parmesan" => "garlic-parmesan",
    "Chipotle" => "chipotle", "Pesto" => "", "Ginger mayo" => "", "Honey mustard" => "");

$toppingImages = array("Cheddar" => "cheddar", "Swiss cheese" => "swiss",
    "Mushrooms" => "mushrooms", "Tomato" => "tomato", "Pickles" => "pickles",
    "Lettuce" => "lettuce", "Jalapeños" => "jalapenos", "Red onion" => "raw-onions",
    "Sautéed onions" => "sauteed-onions", "Bell peppers" => "bell-peppers",
    "Crispy onions" => "crispy-onions", "Cheese" => "cheddar");
