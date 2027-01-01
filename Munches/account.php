<?php
$page = "Account";
$root = "../";
$assets = "";
$accountPreview = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munches. | My Account</title>
    <link rel="icon" href="images/munches-icon.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/account.css">
    <link rel="stylesheet" href="css/item.css">
    <script src="js/item.js"></script>
    <script src="js/account.js"></script>
</head>
<body>
    <?php include("header.php"); ?>
    <main class="container account">
        <?php if ($accountPreview) {
            include("account-dashboard.php");
        } else { ?>
            <h1>My <span>Account</span></h1>
            <p class="account-intro">Find your orders, manage reservations and save your details for next time.</p>
            <div class="account-entry row">
                <div class="account-welcome">
                    <img src="images/account-welcome.jpg" alt="A leather booth beside the street-facing windows at Munches">
                </div>
                <div class="account-panel auth-panel">
                    <div class="account-switch">
                        <button type="button" id="tab-sign-in" class="active" onclick="showAccountView('sign-in')">Sign in</button>
                        <button type="button" id="tab-register" onclick="showAccountView('register')">Create account</button>
                    </div>
                    <p class="account-note">Layout preview. Use sample information only. Account access is coming later.</p>
                    <section class="account-view" id="view-sign-in">
                        <h2>Welcome back</h2>
                        <form onsubmit="previewAccountForm('sign-in'); return false;">
                            <label>Email <input type="email" required></label>
                            <label>Password <input type="password" required></label>
                            <button class="account-action">Sign in</button>
                            <p id="message-sign-in" aria-live="polite"></p>
                        </form>
                    </section>
                    <section class="account-view" id="view-register" hidden>
                        <h2>Create your account</h2>
                        <form onsubmit="previewAccountForm('register'); return false;">
                            <label>Full name <input type="text" required></label>
                            <label>Email <input type="email" required></label>
                            <label>Phone <input type="tel" required></label>
                            <label>Password <input type="password" id="new-password" minlength="8" required></label>
                            <label>Confirm password <input type="password" id="confirm-password" required></label>
                            <button class="account-action">Create account</button>
                            <p id="message-register" aria-live="polite"></p>
                        </form>
                    </section>
                </div>
            </div>
        <?php } ?>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>
