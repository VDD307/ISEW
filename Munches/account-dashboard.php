<?php
// Fictional examples for the local layout preview.
$orders = array(
    array("MN-1042", "8 Jan 2027", "Pickup", "Scheduled", 0, array(
        array("Classic Smash", "classic-smash.jpg", "House sauce · No pickles", 45),
        array("Classic Fries", "classic-fries.jpg", "Regular · Meal side", 0),
        array("Sprite", "sprite.jpg", "Large · Size upgrade", 4)
    ), 20),
    array("MN-1038", "28 Dec 2026", "Delivery", "Completed", 12, array(
        array("Smoky BBQ Burger", "smoky-bbq.jpg", "BBQ sauce · Crispy onions", 52),
        array("House Slaw", "slaw.jpg", "Regular", 15)
    ), 0)
);
// Add recorded item prices and charges for both history views.
$orderTotals = array();
foreach ($orders as $order) {
    $total = $order[4] + $order[6];
    foreach ($order[5] as $line) {
        $total += $line[3];
    }
    $orderTotals[$order[0]] = $total;
}
?>
<div class="account-heading row">
    <h1>My <span>Account</span></h1>
    <form class="sign-out" action="account.php">
        <button type="submit" class="account-action">Sign out</button>
    </form>
</div>
<p class="account-note">Signed-in layout preview with sample data.</p>
<div class="account-panel">
    <div class="account-switch">
        <button type="button" id="tab-orders" class="active" onclick="showAccountView('orders')">My Orders</button>
        <button type="button" id="tab-reservations" onclick="showAccountView('reservations')">My Reservations</button>
        <button type="button" id="tab-details" onclick="showAccountView('details')">My Details</button>
    </div>
    <section class="account-view" id="view-orders">
        <h2>Order history</h2>
        <form class="order-filter row" onsubmit="filterOrders(); return false;">
            <label>Order number <input type="text" id="order-search" placeholder="e.g. MN-1042"></label>
            <label>Order type
                <select id="order-mode" onchange="filterOrders()">
                    <option value="">All orders</option>
                    <option>Pickup</option>
                    <option>Delivery</option>
                </select>
            </label>
            <button class="account-action">Search</button>
        </form>
        <div class="order-table">
            <table>
                <thead><tr><th scope="col">Order</th><th scope="col">Date</th><th scope="col">Type</th><th scope="col">Status</th><th scope="col">Total</th><th scope="col">Details</th></tr></thead>
                <tbody>
                    <?php foreach ($orders as $order) { ?>
                        <tr class="order-row">
                            <td><?php echo $order[0]; ?></td>
                            <td><?php echo $order[1]; ?></td>
                            <td><?php echo $order[2]; ?></td>
                            <td><?php echo $order[3]; ?></td>
                            <td>₪<?php echo $orderTotals[$order[0]]; ?></td>
                            <td><button class="account-link" type="button" onclick="document.getElementById('order-<?php echo $order[0]; ?>').showModal()">View</button></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <p id="no-orders" aria-live="polite">No matching orders.</p>
        <?php foreach ($orders as $order) {
            $dialogId = "order-" . $order[0];
            $name = "Order " . $order[0];
        ?>
            <dialog class="meal-dialog account-dialog" id="<?php echo $dialogId; ?>" aria-labelledby="name-<?php echo $dialogId; ?>">
                <?php include("dialog-heading.php"); ?>
                <div class="dialog-content">
                    <p class="order-meta"><?php echo $order[1] . " · " . $order[2] . " · " . $order[3]; ?></p>
                    <?php foreach ($order[5] as $line) { ?>
                        <div class="row history-item">
                            <div class="customize-photo"><img src="images/<?php echo $line[1]; ?>" alt=""></div>
                            <div class="customize-form">
                                <h3><?php echo $line[0]; ?></h3>
                                <strong class="history-price"><?php
                                    if ($line[3] > 0) {
                                        echo "₪" . $line[3];
                                    } else {
                                        echo "Included";
                                    }
                                ?></strong>
                                <p><?php echo $line[2]; ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="price-summary">
                    <?php if ($order[6] > 0) { ?>
                        <div class="row history-charge"><span>Meal add-on · Fries and drink</span><strong>₪<?php echo $order[6]; ?></strong></div>
                    <?php } ?>
                    <?php if ($order[4] > 0) { ?>
                        <div class="row history-charge"><span>Delivery</span><strong>₪<?php echo $order[4]; ?></strong></div>
                    <?php } ?>
                    <div class="row"><span>Order total</span><strong>₪<?php echo $orderTotals[$order[0]]; ?></strong></div>
                    <?php if ($order[3] == "Scheduled") { ?>
                        <div class="preview-actions"><button disabled>Edit order</button> <button disabled>Cancel order</button></div>
                        <p class="account-note">Order changes will be available when ordering is connected.</p>
                    <?php } ?>
                </div>
            </dialog>
        <?php } ?>
    </section>
    <section class="account-view" id="view-reservations" hidden>
        <h2>Upcoming reservations</h2>
        <article class="reservation-card row">
            <div>
                <h3>Table T13 · Booth</h3>
                <p>10 Jan 2027 · 18:00–19:30 · 4 guests</p>
                <p>Reservation MR-2041</p>
            </div>
            <button disabled>Cancel reservation</button>
        </article>
        <a class="account-link" href="reservations.php">Browse tables</a>
    </section>
    <section class="account-view" id="view-details" hidden>
        <h2>Your details</h2>
        <form class="details-form" onsubmit="previewAccountForm('details'); return false;">
            <label>Full name <input type="text" value="Sample Customer" required></label>
            <label>Email <input type="email" value="customer@example.com" required></label>
            <label>Phone <input type="tel" placeholder="Add a phone number"></label>
            <label>Default delivery address <input type="text" placeholder="Add an address"></label>
            <label>Preferred payment at pickup or delivery
                <select><option>No preference</option><option>Cash</option><option>Card</option></select>
            </label>
            <button class="account-action">Save details</button>
            <p id="message-details" aria-live="polite"></p>
        </form>
    </section>
</div>
