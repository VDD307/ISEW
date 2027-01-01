function resetTable() {
    document.getElementById("table-list").value = "";
    updateTables();
}

function chooseTable(id) {
    document.getElementById("table-list").value = id;
    updateTables();
}

function updateTables() {
    var guests = parseInt(document.getElementById("guests").value);
    var list = document.getElementById("table-list");
    var buttons = document.getElementsByClassName("table-button");
    var message = "Select a table for your party of " + guests + ".";
    for (var i = 0; i < buttons.length; i++) {
        var table = buttons[i];
        var option = document.getElementById("option-" + table.id);
        var capacity = parseInt(table.getElementsByClassName("capacity")[0].innerHTML);
        var status = table.getElementsByClassName("table-status")[0];
        table.disabled = capacity < guests;
        option.disabled = table.disabled;
        if (table.disabled) {
            status.innerHTML = "Too small";
            table.style.backgroundColor = "#51463f";
            table.style.color = "white";
            if (option.value == list.value) {
                list.value = "";
            }
        } else if (option.value == list.value) {
            status.innerHTML = "Selected";
            table.style.backgroundColor = "#b94317";
            table.style.color = "white";
            message = option.innerHTML + " · Party of " + guests;
        } else {
            status.innerHTML = "";
            table.style.backgroundColor = "#fffaf2";
            table.style.color = "#1e1b18";
        }
    }
    document.getElementById("selection").innerHTML = message;
}
