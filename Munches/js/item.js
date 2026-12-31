function openItem(id) {
    updateTotal(id);
    document.getElementById(id).showModal();
}

function closeItem(id) {
    document.getElementById(id).close();
}

function changeSauce(id, clear) {
    var group = document.getElementById(id).getElementsByClassName("sauces")[0];
    var choices = group.getElementsByTagName("input");
    var none = true;
    for (var i = 0; i < choices.length - 1; i++) {
        if (clear) {
            choices[i].checked = false;
        }
        if (choices[i].checked) {
            none = false;
        }
    }
    choices[choices.length - 1].checked = none;
}

function changeQuantity(id, amount) {
    var control = document.getElementById(id).getElementsByClassName("quantity-control")[0];
    var display = control.getElementsByTagName("span")[0];
    var buttons = control.getElementsByTagName("button");
    var quantity = parseInt(display.innerHTML) + amount;
    if (quantity >= 1 && quantity <= 10) {
        display.innerHTML = quantity;
        buttons[0].disabled = quantity == 1;
        buttons[1].disabled = quantity == 10;
        updateTotal(id);
    }
}

function changeSize(id, amount) {
    var size = document.getElementById(id).getElementsByClassName("portion-choice")[0];
    var next = size.selectedIndex + amount;
    if (next >= 0 && next < size.options.length) {
        size.selectedIndex = next;
        updateTotal(id);
    }
}

function checkedOptions(boxes) {
    var result = "";
    for (var i = 0; i < boxes.length; i++) {
        if (boxes[i].checked) {
            if (result != "") {
                result += ", ";
            }
            result += boxes[i].value;
        }
    }
    return result;
}

function updateTotal(id) {
    var item = document.getElementById(id);
    var price = parseInt(item.getElementsByClassName("base-price")[0].value);
    var quantity = parseInt(item.getElementsByClassName("quantity-control")[0].getElementsByTagName("span")[0].innerHTML);
    var summary = quantity + " × " + document.getElementById("name-" + id).innerHTML;

    var portion = "";
    var drinkName = "";
    var sizes = item.getElementsByClassName("portion-choice");
    if (sizes.length > 0) {
        var size = sizes[0];
        var control = item.getElementsByClassName("portion-control")[0];
        var buttons = control.getElementsByTagName("button");
        var label = size.options[size.selectedIndex].innerHTML;
        control.getElementsByTagName("span")[0].innerHTML = label;
        buttons[0].disabled = size.selectedIndex == 0;
        buttons[1].disabled = size.selectedIndex == size.options.length - 1;
        price += parseInt(size.value);
        portion = label;
        summary += " · " + label;
    }

    var main = optionDetails(item.getElementsByClassName("main-options")[0]);
    price += main[0];
    summary += main[1];

    var meal = item.getElementsByClassName("meal-choice");
    if (meal.length > 0) {
        var options = item.getElementsByClassName("meal-options")[0];
        if (meal[0].checked) {
            options.style.display = "block";
            var drink = options.getElementsByClassName("meal-drink")[0];
            var size = options.getElementsByClassName("size-drink")[0];
            var large = size.getElementsByTagName("input")[0];
            price += parseInt(meal[0].value);
            summary += " / Classic Fries / ";
            if (drink.value == "water" || drink.value == "still-water") {
                size.style.display = "none";
                large.checked = false;
            } else {
                size.style.display = "block";
                if (large.checked) {
                    price += parseInt(large.value);
                    drinkName = "Large ";
                } else {
                    drinkName = "Regular ";
                }
            }
            drinkName += drink.options[drink.selectedIndex].innerHTML;
            summary += drinkName;
        } else {
            options.style.display = "none";
        }
    }
    item.getElementsByClassName("item-summary")[0].innerHTML = summary;
    document.getElementById("total-" + id).innerHTML = "₪" + price * quantity;
    return [price, portion, main[2], drinkName];
}

// Return the extra cost and the description for one set of choices.
function optionDetails(item) {
    var price = 0;
    var summary = "";
    var sauceNames = "";
    var sauces = item.getElementsByClassName("sauces");
    if (sauces.length > 0) {
        sauceNames = checkedOptions(sauces[0].getElementsByTagName("input"));
    }
    var included = item.getElementsByClassName("included");
    var cheese = item.getElementsByClassName("cheese-extra");
    for (var j = 0; j < included.length; j++) {
        var ingredient = included[j].value;
        if (!included[j].checked) {
            summary += " · No " + ingredient;
        }
        if (ingredient == "Cheddar" || ingredient == "Swiss cheese" || ingredient == "Cheese") {
            cheese[0].disabled = !included[j].checked;
            if (cheese[0].disabled) {
                cheese[0].checked = false;
            }
        }
    }

    var free = checkedOptions(item.getElementsByClassName("free-extra"));
    if (free != "") {
        summary += " · " + free;
    }
    var extras = item.getElementsByClassName("extra");
    for (var i = 0; i < extras.length; i++) {
        if (extras[i].checked) {
            price += parseInt(extras[i].value);
            if (extras[i].value == "5") {
                summary += " · Extra cheese";
            } else {
                summary += " · Extra crispy onions";
            }
        }
    }
    if (item.getElementsByClassName("onion-level").length > 0) {
        var onions = item.getElementsByClassName("onion-level")[0];
        price += parseInt(onions.value);
        if (onions.selectedIndex == 0) {
            summary += " · Crispy onions";
        } else if (onions.selectedIndex == 1) {
            summary += " · Extra crispy onions";
        } else if (onions.selectedIndex == 2) {
            summary += " · No crispy onions";
        }
    }

    var toppings = checkedOptions(included);
    if (summary != "") {
        if (toppings != "") {
            toppings += summary;
        } else {
            toppings = summary.substring(3);
        }
    }
    var details = "";
    if (sauceNames != "") {
        details = "<br><b>Sauces</b> " + sauceNames;
        summary = " · " + sauceNames + summary;
    }
    if (toppings != "") {
        details += "<br><b>Toppings</b> " + toppings;
    }
    return [price, summary, details];
}
