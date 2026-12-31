function searchMenu() {
    var term = document.getElementById("menu-query").value.trim().toLowerCase();
    if (term == "chips") {
        term = "fries";
    }
    showMenu("All", term);
}

function filterMenu(category) {
    document.getElementById("menu-query").value = "";
    showMenu(category, "");
}

function showMenu(category, term) {
    var buttons = document.getElementById("categories").getElementsByTagName("button");
    for (var i = 0; i < buttons.length; i++) {
        if (buttons[i].innerHTML == category && term == "") {
            buttons[i].style.backgroundColor = "#b94317";
            buttons[i].style.color = "white";
        } else {
            buttons[i].style.backgroundColor = "#fffaf2";
            buttons[i].style.color = "#403b36";
        }
    }

    var sections = document.getElementsByClassName("menu-section");
    var matches = 0;
    for (var j = 0; j < sections.length; j++) {
        var heading = sections[j].getElementsByTagName("h2")[0].innerHTML;
        var items = sections[j].getElementsByTagName("article");
        sections[j].style.display = "none";
        for (var k = 0; k < items.length; k++) {
            var name = items[k].getElementsByTagName("strong")[0].innerHTML;
            var description = items[k].getElementsByClassName("item-description")[0].innerHTML;
            var text = (name + " " + description).replace("&amp;", "&").toLowerCase();
            if ((category == "All" || category == heading) && text.indexOf(term) >= 0) {
                sections[j].style.display = "block";
                items[k].style.display = "block";
                matches++;
            } else {
                items[k].style.display = "none";
            }
        }
    }
    var results = document.getElementById("results");
    results.innerHTML = "";
    if (matches == 0) {
        results.innerHTML = "No items found. Try another search or select All.";
    } else if (term != "") {
        results.innerHTML = "Search results: " + matches;
    }
}
