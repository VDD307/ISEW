// Preview changes last until the page reloads.
function adjustLine(index, amount) {
    var line = document.getElementById("line-" + index);
    var count = line.getElementsByClassName("line-count")[0];
    var quantity = parseInt(count.innerHTML) + amount;
    if (quantity >= 1 && quantity <= 10) {
        count.innerHTML = quantity;
        var buttons = line.getElementsByClassName("quantity-control")[0].getElementsByTagName("button");
        buttons[0].disabled = quantity == 1;
        buttons[1].disabled = quantity == 10;
        updateBag();
    }
}

function removeLine(index) {
    document.getElementById("line-" + index).style.display = "none";
    updateBag();
}

function updateBag() {
    var lines = document.getElementsByClassName("bag-line");
    var subtotal = 0;
    for (var i = 0; i < lines.length; i++) {
        if (lines[i].style.display != "none") {
            var price = parseInt(lines[i].getElementsByClassName("unit-price")[0].value);
            var quantity = parseInt(lines[i].getElementsByClassName("line-count")[0].innerHTML);
            lines[i].getElementsByClassName("line-price")[0].innerHTML = "₪" + price * quantity;
            subtotal += price * quantity;
        }
    }
    if (subtotal == 0) {
        document.getElementById("bag-content").style.display = "none";
        document.getElementById("empty-bag").style.display = "block";
        return;
    }
    var delivery = document.getElementById("delivery");
    var total = subtotal;
    if (delivery.checked) {
        document.getElementById("fee").style.display = "block";
        total += parseInt(delivery.value);
    } else {
        document.getElementById("fee").style.display = "none";
    }
    document.getElementById("subtotal").innerHTML = "₪" + subtotal;
    document.getElementById("bag-total").innerHTML = "₪" + total;
}

// Each line has its own dialog, even when two lines use the same menu item.
// Remember applied choices so closing the dialog discards unfinished edits.
var savedChecks = [];
var savedSelections = [];

function showBagLines() {
    var lines = document.getElementsByClassName("bag-line");
    for (var i = 0; i < lines.length; i++) {
        var count = lines[i].getElementsByClassName("line-count")[0];
        setEditQuantity(i, parseInt(count.innerHTML));
        applyChoices(i);
    }
    if (lines.length > 0) {
        updateBag();
    }
}

function setEditQuantity(index, quantity) {
    var dialog = document.getElementById("edit-" + index);
    var control = dialog.getElementsByClassName("quantity-control")[0];
    control.getElementsByTagName("span")[0].innerHTML = quantity;
    control.getElementsByTagName("button")[0].disabled = quantity == 1;
    control.getElementsByTagName("button")[1].disabled = quantity == 10;
}

function editLine(index) {
    var line = document.getElementById("line-" + index);
    var dialog = document.getElementById("edit-" + index);
    var inputs = dialog.getElementsByTagName("input");
    var selects = dialog.getElementsByTagName("select");
    for (var i = 0; i < inputs.length; i++) {
        inputs[i].checked = savedChecks[index][i];
    }
    for (var j = 0; j < selects.length; j++) {
        selects[j].selectedIndex = savedSelections[index][j];
    }
    setEditQuantity(index, parseInt(line.getElementsByClassName("line-count")[0].innerHTML));
    openItem("edit-" + index);
}

function applyChoices(index) {
    var line = document.getElementById("line-" + index);
    var dialog = document.getElementById("edit-" + index);
    var details = updateTotal("edit-" + index);
    var inputs = dialog.getElementsByTagName("input");
    var selects = dialog.getElementsByTagName("select");
    savedChecks[index] = [];
    savedSelections[index] = [];
    for (var i = 0; i < inputs.length; i++) {
        savedChecks[index][i] = inputs[i].checked;
    }
    for (var j = 0; j < selects.length; j++) {
        savedSelections[index][j] = selects[j].selectedIndex;
    }

    line.getElementsByClassName("unit-price")[0].value = details[0];
    line.getElementsByClassName("each-price")[0].innerHTML = "₪" + details[0] + " each";
    var description = details[1] + details[2];
    if (details[1] == "") {
        description = details[2].replace("<br>", "");
    }
    line.getElementsByClassName("line-options")[0].innerHTML = description;

    var photos = line.getElementsByClassName("meal-photos");
    var meal = line.getElementsByClassName("line-meal")[0];
    if (details[3] != "") {
        var drink = dialog.getElementsByClassName("meal-drink")[0];
        var photo = line.getElementsByClassName("drink-photo")[0];
        photo.src = drinkPhotos[drink.selectedIndex];
        photo.alt = details[3];
        photos[0].style.display = "block";
        meal.innerHTML = "Meal · Classic Fries + " + details[3];
    } else if (photos.length > 0) {
        photos[0].style.display = "none";
        meal.innerHTML = "";
    }
}

function saveLine(index) {
    var dialog = document.getElementById("edit-" + index);
    var control = dialog.getElementsByClassName("quantity-control")[0];
    var quantity = parseInt(control.getElementsByTagName("span")[0].innerHTML);
    var line = document.getElementById("line-" + index);
    var oldQuantity = parseInt(line.getElementsByClassName("line-count")[0].innerHTML);
    applyChoices(index);
    adjustLine(index, quantity - oldQuantity);
    closeItem("edit-" + index);
}
