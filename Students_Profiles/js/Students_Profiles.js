// Runs on page load and starts the CSS entrance animations
function introduceProfile() {
    document.getElementById("profile-heading").style.animationName = "profile-entrance";
    document.getElementById("profile-portrait").style.animationName = "portrait-entrance";
    document.getElementById("profile-copy").style.animationName = "profile-entrance";
}
