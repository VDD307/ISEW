function showAccountView(name) {
    var panels = document.getElementsByClassName("account-view");
    for (var i = 0; i < panels.length; i++) {
        var panel = panels[i];
        var button = document.getElementById("tab-" + panel.id.substring(5));
        if (panel.id == "view-" + name) {
            panel.style.display = "block";
            button.className = "active";
        } else {
            panel.style.display = "none";
            button.className = "";
        }
    }
}

function previewAccountForm(name) {
    var message = "This form is a preview. Nothing was saved.";
    if (name == "register") {
        var password = document.getElementById("new-password").value;
        var confirmation = document.getElementById("confirm-password").value;
        if (password != confirmation) {
            message = "The passwords must match.";
        }
    }
    document.getElementById("message-" + name).innerHTML = message;
}

function filterOrders() {
    var reference = document.getElementById("order-search").value.trim().toLowerCase();
    var mode = document.getElementById("order-mode").value;
    var rows = document.getElementsByClassName("order-row");
    var matches = 0;
    for (var i = 0; i < rows.length; i++) {
        var cells = rows[i].getElementsByTagName("td");
        if (cells[0].innerHTML.toLowerCase().indexOf(reference) >= 0 &&
            (mode == "" || cells[2].innerHTML == mode)) {
            rows[i].style.display = "table-row";
            matches++;
        } else {
            rows[i].style.display = "none";
        }
    }
    if (matches == 0) {
        document.getElementById("no-orders").style.display = "block";
    } else {
        document.getElementById("no-orders").style.display = "none";
    }
}
