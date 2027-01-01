function showInquiryFields() {
    var topic = document.getElementById("inquiry-topic").value;
    var groups = document.getElementsByClassName("inquiry-fields");
    for (var i = 0; i < groups.length; i++) {
        var group = groups[i];
        var active = group.id == "fields-" + topic;
        group.disabled = !active;
        if (active) {
            group.style.display = "block";
        } else {
            group.style.display = "none";
        }
    }
    document.getElementById("contact-status").innerHTML = "";
}

function updateRating() {
    document.getElementById("rating-value").innerHTML = parseInt(document.getElementById("rating").value);
}

function previewInquiry() {
    var name = document.getElementById("contact-name").value.trim();
    var email = document.getElementById("contact-email").value.trim();
    var message = document.getElementById("contact-message").value.trim();
    var status = document.getElementById("contact-status");
    var topic = document.getElementById("inquiry-topic");
    var at = email.indexOf("@");
    if (name == "" || message == "") {
        status.innerHTML = "Enter your name and a message to preview your inquiry.";
    } else if (at < 1 || at == email.length - 1 || email.indexOf(" ") != -1) {
        status.innerHTML = "Enter a reply email address.";
    } else {
        var text = topic.options[topic.selectedIndex].innerHTML + "\n";
        text += "From: " + name + "\nReply email: " + email + "\n";
        text += previewField("contact-phone", "Phone");
        if (topic.value == "menu") {
            text += previewField("suggested-item", "Menu item");
        } else if (topic.value == "feedback") {
            text += previewField("rating", "Rating out of 5");
        } else if (topic.value == "dietary") {
            text += previewField("dietary-item", "Menu item");
        } else if (topic.value == "event") {
            text += previewField("event-date", "Date");
            text += previewField("event-time", "Time");
            text += previewField("event-guests", "Guest count");
            text += previewField("event-color", "Theme color");
            text += previewField("event-link", "Inspiration link");
            text += previewField("event-callback", "Preferred callback");
        } else if (topic.value == "other") {
            text += previewField("other-subject", "Subject");
        }
        document.getElementById("preview-text").value = text + "\n" + message;
        status.innerHTML = "";
        document.getElementById("inquiry-preview").showModal();
    }
}

function previewField(id, label) {
    var value = document.getElementById(id).value.trim();
    if (value == "") {
        return "";
    }
    return label + ": " + value + "\n";
}
