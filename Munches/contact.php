<?php
require("catalog.php");
$page = "Contact";
$root = "../";
$assets = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munches. | Contact &amp; Events</title>
    <link rel="icon" href="images/munches-icon.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/contact.css">
    <script src="js/contact.js"></script>
</head>
<body>
    <?php include("header.php"); ?>
    <main class="container contact">
        <h1>Contact <span>&amp; Events</span></h1>
        <p class="contact-intro">Ask us a question, share feedback or tell us about an event you’re planning.</p>
        <section class="contact-card event-callout">
            <h2>Private Events &amp; Catering</h2>
            <p>Use the form below to ask about hosting a birthday or team dinner at Munches, or arranging catering for an event elsewhere. Include your preferred date, estimated guest count and any dietary needs.</p>
        </section>
        <section class="contact-card inquiry">
            <h2>Send us a message</h2>
            <p class="contact-note">Form preview. Use sample information only. Email delivery is pending.</p>
            <form method="post" onsubmit="previewInquiry(); return false;">
                <label>Inquiry type
                    <select id="inquiry-topic" name="topic" onchange="showInquiryFields()">
                        <option value="event">Private event or catering</option>
                        <option value="general" selected>General question</option>
                        <option value="menu">Menu suggestion</option>
                        <option value="feedback">Order feedback</option>
                        <option value="dietary">Dietary question</option>
                        <option value="other">Other</option>
                    </select>
                </label>
                <div class="row contact-pair">
                    <label>Your name <input type="text" id="contact-name" name="name" required maxlength="100"></label>
                    <label>Reply email <input type="email" id="contact-email" name="email" required></label>
                </div>
                <label>Phone <span class="optional">Optional</span><input type="tel" id="contact-phone" name="phone"></label>

                <fieldset class="inquiry-fields" id="fields-menu">
                    <legend>Menu suggestion</legend>
                    <label>Menu item <input type="text" id="suggested-item" name="menu_item" list="menu-suggestions"></label>
                    <datalist id="menu-suggestions">
                        <?php foreach ($menu as $items) {
                            foreach ($items as $item) { ?>
                                <option value="<?php echo $item[0]; ?>"></option>
                            <?php }
                        } ?>
                    </datalist>
                </fieldset>
                <fieldset class="inquiry-fields" id="fields-feedback">
                    <legend>Order feedback</legend>
                    <label>Sample order reference <span class="optional">Optional</span><input type="password" name="demo_reference" maxlength="30"></label>
                    <p class="contact-note">For this preview, enter a fictional reference only.</p>
                    <label>Satisfaction (1 to 5) <strong id="rating-value">3</strong>
                        <input type="range" id="rating" name="rating" min="1" max="5" value="3" onchange="updateRating()">
                    </label>
                </fieldset>
                <fieldset class="inquiry-fields" id="fields-dietary">
                    <legend>Dietary question</legend>
                    <label>Menu item <input type="text" id="dietary-item" name="dietary_item" list="menu-suggestions"></label>
                </fieldset>
                <fieldset class="inquiry-fields" id="fields-event">
                    <legend>Event details</legend>
                    <div class="row contact-pair">
                        <label>Event date <input type="date" id="event-date" name="event_date"></label>
                        <label>Event time <input type="time" id="event-time" name="event_time"></label>
                    </div>
                    <div class="row contact-pair">
                        <label>Guest count <input type="number" id="event-guests" name="guest_count" min="1"></label>
                        <label>Theme color <span class="optional">Optional</span><input type="color" id="event-color" name="theme_color" value="#b94317"></label>
                    </div>
                    <label>Inspiration link <span class="optional">Optional</span><input type="url" id="event-link" name="inspiration_url" placeholder="https://example.com"></label>
                    <label>Preferred callback <span class="optional">Optional</span><input type="datetime" id="event-callback" name="callback" placeholder="YYYY-MM-DD HH:MM UTC"></label>
                </fieldset>
                <fieldset class="inquiry-fields" id="fields-other">
                    <legend>Other inquiry</legend>
                    <label>Subject <input type="text" id="other-subject" name="subject" maxlength="100"></label>
                </fieldset>

                <label>Message <textarea id="contact-message" name="message" rows="5" required maxlength="2000"></textarea></label>
                <label>Attachment <span class="optional">Optional</span><input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf"></label>
                <p class="contact-note">Use a sample JPG, PNG or PDF. Attachments stay on your device in this preview.</p>
                <div class="contact-actions">
                    <input class="contact-action" type="button" value="Preview message" onclick="previewInquiry()">
                    <button class="contact-action" type="submit" disabled>Send message</button>
                </div>
                <p id="contact-status" aria-live="polite"></p>
            </form>
        </section>
        <dialog id="inquiry-preview" class="meal-dialog contact-dialog" aria-labelledby="inquiry-preview-title">
            <div class="dialog-heading row">
                <button type="button" class="dialog-close" aria-label="Close" onclick="document.getElementById('inquiry-preview').close()">&times;</button>
                <h2 id="inquiry-preview-title">Message preview</h2>
            </div>
            <div class="contact-preview-body">
                <label>Your inquiry <textarea id="preview-text" rows="10" readonly></textarea></label>
                <p class="contact-note">The masked reference and attachment are excluded from the preview.</p>
            </div>
        </dialog>
    </main>
    <?php include("footer.php"); ?>
    <script>showInquiryFields();</script>
</body>
</html>
