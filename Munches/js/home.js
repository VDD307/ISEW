// Filter the eight featured dishes.
// These two lists line up: dishCategories[i] is the category of dishIds[i]
var dishIds = ["dish-bbq", "dish-mushroom-swiss", "dish-chicken", "dish-chipotle-wrap", "dish-steak-wrap", "dish-wings", "dish-fries", "dish-onion-rings"];
var dishCategories = ["burgers", "burgers", "chicken", "chicken", "chicken", "sides", "sides", "sides"];
var filterIds = ["all", "burgers", "chicken", "sides"];

function filterDishes(category) {
    for (var i = 0; i < dishIds.length; i++) {
        if (category == "all" || dishCategories[i] == category) {
            document.getElementById(dishIds[i]).style.display = "block";
        } else {
            document.getElementById(dishIds[i]).style.display = "none";
        }
    }

    // Colour the chosen filter button orange and reset the others
    for (var j = 0; j < filterIds.length; j++) {
        var button = document.getElementById("filter-" + filterIds[j]);
        if (filterIds[j] == category) {
            button.style.backgroundColor = "#b94317";
            button.style.color = "white";
            button.style.borderColor = "#b94317";
        } else {
            button.style.backgroundColor = "#fffaf2";
            button.style.color = "#403b36";
            button.style.borderColor = "#e3d6ca";
        }
    }
}

// Open the shared price preview from a featured card.
function openMealBuilder(dish) {
    var dishChoice = document.getElementById("dish-choice");
    // Copy the photo, description and name from the clicked card
    var card = document.getElementById("dish-" + dish);
    var cardImage = card.getElementsByTagName("img")[0];
    var photo = document.getElementById("meal-photo");
    photo.src = cardImage.src;
    photo.alt = cardImage.alt;
    document.getElementById("meal-description").innerHTML = card.getElementsByTagName("p")[2].innerHTML;
    document.getElementById("meal-builder").innerHTML = card.getElementsByTagName("h3")[0].innerHTML;

    // Only reset for a different dish, so reopening keeps your choices
    if (dishChoice.value != dish) {
        dishChoice.value = dish;
        document.getElementById("quantity-choice").value = "1";
        changeDish();
    }
    document.getElementById("customize").showModal();
}

function closeMealBuilder() {
    document.getElementById("customize").close();
}

// [id used in the HTML, name shown in the summary]
var sauceChoices = [
    ["house", "House sauce"],
    ["bbq", "BBQ sauce"],
    ["garlic", "Garlic sauce"],
    ["spicy", "Spicy sauce"],
    ["hot-honey", "Hot honey"],
    ["garlic-parmesan", "Garlic-Parmesan sauce"],
    ["chipotle", "Chipotle sauce"]
];

// Tick one sauce and untick the rest ("" unticks them all)
function setDefaultSauce(sauceId) {
    for (var i = 0; i < sauceChoices.length; i++) {
        var id = sauceChoices[i][0];
        document.getElementById("sauce-" + id).checked = id == sauceId;
    }
}

// Runs when a sauce is ticked; "No sauce" unticks all the others
function changeSauces(sauceId) {
    if (sauceId == "none") {
        setDefaultSauce("");
    }
    updatePrice();
}

// Builds text like "BBQ sauce, Garlic sauce" and keeps "No sauce" in step
function getSauceSummary() {
    var summary = "";
    for (var i = 0; i < sauceChoices.length; i++) {
        if (document.getElementById("sauce-" + sauceChoices[i][0]).checked) {
            if (summary != "") {
                summary += ", ";
            }
            summary += sauceChoices[i][1];
        }
    }
    document.getElementById("sauce-none").checked = summary == "";
    if (summary == "") {
        return "No sauce";
    }
    return summary;
}

// amount is -1 or 1; the hidden select remembers the portion
function changePortion(amount) {
    var portion = document.getElementById("portion-choice");
    var position = portion.selectedIndex + amount;
    if (position >= 0 && position < portion.options.length) {
        portion.selectedIndex = position;
        updatePrice();
    }
}

// Show the portion and grey out - or + at either end
function showPortionChoice() {
    var portion = document.getElementById("portion-choice");
    document.getElementById("portion-display").innerHTML = portion.options[portion.selectedIndex].innerHTML;
    document.getElementById("portion-minus").disabled = portion.selectedIndex <= 0;
    document.getElementById("portion-plus").disabled = portion.selectedIndex >= portion.options.length - 1;
}

// The price preview uses fixed menu values. It never submits an order.
// Burgers share the same patty and topping options
function isBurger(dish) {
    return dish == "smash" || dish == "bbq" || dish == "mushroom-swiss";
}

// Set up the pop-up's options for the chosen dish
function changeDish() {
    var dish = document.getElementById("dish-choice").value;
    var portion = document.getElementById("portion-choice");
    var label = document.getElementById("portion-label");

    // A new dish starts with its own default options.
    var boxes = ["extra-cheese", "extra-onions", "extra-raw-onion", "extra-jalapeno"];
    for (var i = 0; i < boxes.length; i++) {
        document.getElementById(boxes[i]).checked = false;
        document.getElementById(boxes[i]).disabled = false;
    }

    document.getElementById("keep-tomato").checked = true;
    document.getElementById("keep-lettuce").checked = true;
    document.getElementById("keep-pickles").checked = true;
    var itemIngredients = ["mushrooms", "swiss", "peppers", "sauteed-onions"];
    for (var j = 0; j < itemIngredients.length; j++) {
        document.getElementById("keep-" + itemIngredients[j]).checked = true;
        document.getElementById(itemIngredients[j] + "-choice").style.display = "none";
    }
    document.getElementById("bbq-onion-level").value = "regular";

    // Hide the optional rows, then show only what this dish needs
    document.getElementById("extra-options").style.display = "block";
    document.getElementById("cheese-choice").style.display = "inline-block";
    document.getElementById("onion-choice").style.display = "inline-block";
    document.getElementById("remove-options").style.display = "block";
    document.getElementById("tomato-choice").style.display = "none";
    document.getElementById("lettuce-choice").style.display = "none";
    document.getElementById("pickle-choice").style.display = "none";
    document.getElementById("bbq-onion-choice").style.display = "none";
    document.getElementById("raw-onion-choice").style.display = "none";
    document.getElementById("jalapeno-choice").style.display = "none";

    if (isBurger(dish)) {
        label.innerHTML = "Beef patties";
        document.getElementById("raw-onion-choice").style.display = "inline-block";
        document.getElementById("jalapeno-choice").style.display = "inline-block";
        portion.innerHTML = '<option value="single">Single · 120g — included</option>' +
            '<option value="double">Double · 240g — +₪15</option>' +
            '<option value="triple">Triple · 360g — +₪30</option>';
        if (dish == "smash") {
            document.getElementById("tomato-choice").style.display = "inline-block";
            document.getElementById("lettuce-choice").style.display = "inline-block";
            document.getElementById("pickle-choice").style.display = "inline-block";
            setDefaultSauce("house");
        } else if (dish == "mushroom-swiss") {
            document.getElementById("mushrooms-choice").style.display = "inline-block";
            document.getElementById("swiss-choice").style.display = "inline-block";
            setDefaultSauce("garlic");
        } else {
            document.getElementById("bbq-onion-choice").style.display = "inline-block";
            document.getElementById("onion-choice").style.display = "none";
            document.getElementById("remove-options").style.display = "none";
            setDefaultSauce("bbq");
        }
    } else if (dish == "wrap" || dish == "chipotle-wrap" || dish == "chicken") {
        label.innerHTML = "Chicken portion";
        portion.innerHTML = '<option value="regular">Regular — included</option>' +
            '<option value="extra">Extra chicken — +₪12</option>';
        document.getElementById("lettuce-choice").style.display = "inline-block";
        document.getElementById("onion-choice").style.display = "none";
        if (dish == "wrap" || dish == "chipotle-wrap") {
            document.getElementById("tomato-choice").style.display = "inline-block";
            if (dish == "chipotle-wrap") {
                setDefaultSauce("chipotle");
            } else {
                setDefaultSauce("house");
            }
        } else {
            document.getElementById("pickle-choice").style.display = "inline-block";
            setDefaultSauce("hot-honey");
        }
    } else if (dish == "steak-wrap") {
        label.innerHTML = "Steak portion";
        portion.innerHTML = '<option value="regular">Regular — included</option>' +
            '<option value="extra">Extra steak — +₪14</option>';
        document.getElementById("onion-choice").style.display = "none";
        document.getElementById("peppers-choice").style.display = "inline-block";
        document.getElementById("sauteed-onions-choice").style.display = "inline-block";
        setDefaultSauce("garlic");
    } else if (dish == "wings") {
        label.innerHTML = "Number of wings";
        portion.innerHTML = '<option value="six">6 pieces — included</option>' +
            '<option value="twelve">12 pieces — +₪25</option>';
        document.getElementById("extra-options").style.display = "none";
        document.getElementById("remove-options").style.display = "none";
        setDefaultSauce("garlic-parmesan");
    } else if (dish == "onion-rings") {
        label.innerHTML = "Portion size";
        portion.innerHTML = '<option value="regular">Regular — included</option>';
        document.getElementById("extra-options").style.display = "none";
        document.getElementById("remove-options").style.display = "none";
        setDefaultSauce("chipotle");
    } else {
        label.innerHTML = "Portion size";
        portion.innerHTML = '<option value="regular">Regular — included</option>' +
            '<option value="large">Large — +₪7</option>';
        document.getElementById("onion-choice").style.display = "none";
        document.getElementById("remove-options").style.display = "none";
        setDefaultSauce("house");
    }

    updatePrice();
}

// The preview allows 1 to 4 (the Bag page will allow 10)
function changeQuantity(amount) {
    var quantityChoice = document.getElementById("quantity-choice");
    var quantity = parseInt(quantityChoice.value) + amount;

    if (quantity >= 1 && quantity <= 4) {
        quantityChoice.value = "" + quantity;
        updatePrice();
    }
}

// Recalculate the total and summary after any change
function updatePrice() {
    var dish = document.getElementById("dish-choice").value;
    var portion = document.getElementById("portion-choice").value;
    var quantity = parseInt(document.getElementById("quantity-choice").value);
    document.getElementById("quantity-display").innerHTML = quantity;
    document.getElementById("quantity-minus").disabled = quantity <= 1;
    document.getElementById("quantity-plus").disabled = quantity >= 4;
    var dishName = "";
    var price = 0;
    var details = "";

    // Base price, then portion upgrades, for each dish
    if (isBurger(dish)) {
        if (dish == "smash") {
            dishName = "Classic Smash";
            price = 45;
        } else if (dish == "mushroom-swiss") {
            dishName = "Mushroom Swiss Smash";
            price = 54;
        } else {
            dishName = "Smoky BBQ Burger";
            price = 52;
        }
        if (portion == "double") {
            price += 15;
            details = "Double (240g)";
        } else if (portion == "triple") {
            price += 30;
            details = "Triple (360g)";
        } else {
            details = "Single (120g)";
        }
        // The BBQ burger already has crispy onions, so it has its own dropdown
        var onionLevel = document.getElementById("bbq-onion-level").value;
        if ((dish == "bbq" && onionLevel == "extra") ||
            (dish != "bbq" && document.getElementById("extra-onions").checked)) {
            price += 6;
            details += ", extra crispy onions";
        } else if (dish == "bbq" && onionLevel == "none") {
            details += ", no crispy onions";
        }
        if (document.getElementById("extra-raw-onion").checked) {
            details += ", raw onion";
        }
        if (document.getElementById("extra-jalapeno").checked) {
            details += ", jalapeños";
        }
    } else if (dish == "chicken" || dish == "wrap" || dish == "chipotle-wrap") {
        if (dish == "chicken") {
            dishName = "Hot Honey Crispy Chicken";
            price = 42;
        } else if (dish == "chipotle-wrap") {
            dishName = "Smoky Chipotle Chicken Wrap";
            price = 39;
        } else {
            dishName = "Grilled Chicken Wrap";
            price = 39;
        }
        details = "Regular";
        if (portion == "extra") {
            price += 12;
            details = "Extra chicken";
        }
    } else if (dish == "steak-wrap") {
        dishName = "Steak &amp; Pepper Wrap";
        price = 49;
        details = "Regular steak";
        if (portion == "extra") {
            price += 14;
            details = "Extra steak";
        }
    } else if (dish == "wings") {
        dishName = "Garlic-Parmesan Wings";
        price = 35;
        details = "6 pieces";
        if (portion == "twelve") {
            price += 25;
            details = "12 pieces";
        }
    } else if (dish == "onion-rings") {
        dishName = "Crispy Onion Rings";
        price = 22;
        details = "Regular";
    } else {
        dishName = "Loaded Fries";
        price = 24;
        details = "Regular";
        if (portion == "large") {
            price += 7;
            details = "Large";
        }
    }

    // Extra cheese, then removed ingredients (removing is free)
    if (dish != "wings" && dish != "onion-rings" && document.getElementById("extra-cheese").checked) {
        price += 5;
        details += ", extra cheese";
    }
    if ((dish == "smash" || dish == "wrap" || dish == "chipotle-wrap") && !document.getElementById("keep-tomato").checked) {
        details += ", no tomato";
    }
    if ((dish == "smash" || dish == "wrap" || dish == "chipotle-wrap" || dish == "chicken") && !document.getElementById("keep-lettuce").checked) {
        details += ", no lettuce";
    }
    if ((dish == "smash" || dish == "chicken") && !document.getElementById("keep-pickles").checked) {
        details += ", no pickles";
    }

    // Safety check (quantity != quantity is only true if it isn't a number)
    if (quantity < 1 || quantity > 4 || quantity != quantity) {
        window.alert("Please select a quantity from 1 to 4.");
        return;
    }

    if (dish == "mushroom-swiss") {
        if (!document.getElementById("keep-mushrooms").checked) {
            details += ", no mushrooms";
        }
        if (!document.getElementById("keep-swiss").checked) {
            details += ", no Swiss cheese";
        }
    } else if (dish == "steak-wrap") {
        if (!document.getElementById("keep-peppers").checked) {
            details += ", no bell peppers";
        }
        if (!document.getElementById("keep-sauteed-onions").checked) {
            details += ", no sautéed onions";
        }
    }

    showPortionChoice();
    var sauceText = getSauceSummary();
    document.getElementById("meal-total").innerHTML = "₪" + (price * quantity);
    document.getElementById("meal-summary").innerHTML =
        dishName + " · " + details + " · " + sauceText + " · " + quantity + " item(s)";
}
