// Filter the eight featured items.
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
