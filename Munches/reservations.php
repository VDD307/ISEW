<?php
$page = "Reservations";
$root = "../";
$assets = "";
// The plan is viewed from above. Numbering starts at the entrance.
$tables = array(
    "T13" => array("Booth", 4, "wall"), "T14" => array("Group table", 8, "lengthwise"), "T15" => array("Main room", 6, "crosswise"), "T16" => array("Window", 2, "lengthwise"),
    "T9" => array("Booth", 4, "wall"), "T10" => array("Main room", 4, "crosswise"), "T11" => array("Main room", 4, "lengthwise"), "T12" => array("Window", 2, "crosswise"),
    "T5" => array("Booth", 4, "wall"), "T6" => array("Main room", 2, "lengthwise"), "T7" => array("Main room", 6, "crosswise"), "T8" => array("Window", 4, "wall"),
    "T1" => array("Booth", 4, "wall"), "T2" => array("Main room", 2, "crosswise"), "T3" => array("Main room", 4, "lengthwise"), "T4" => array("Window", 2, "lengthwise")
);
$slots = array("12:00–13:30", "13:30–15:00", "15:00–16:30",
    "16:30–18:00", "18:00–19:30", "19:30–21:00");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munches. | Reservations</title>
    <link rel="icon" href="images/munches-icon.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/reservations.css">
    <script src="js/reservations.js"></script>
</head>
<body>
    <?php include("header.php"); ?>
    <main class="reservations">
        <form class="container row" onsubmit="return false;">
            <div class="booking-top">
                <h1>Reserve a table</h1>
                <p>Choose a booth, a window seat or a spot in the main room.</p>
                <div class="visit row">
                    <h2>Your visit</h2>
                    <label>Date<input type="date" id="visit-date" onchange="resetTable()"></label>
                    <label class="party">Guests
                        <select id="guests" onchange="updateTables()">
                            <?php for ($i = 1; $i <= 8; $i++) { ?>
                                <option value="<?php echo $i; ?>" <?php if ($i == 2) { echo "selected"; } ?>><?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                    </label>
                    <label class="slot">Time
                        <select id="visit-time" onchange="resetTable()">
                            <option value="">Select time</option>
                            <?php foreach ($slots as $slot) { ?>
                                <option><?php echo $slot; ?></option>
                            <?php } ?>
                        </select>
                    </label>
                    <p class="duration">Each reservation lasts 90 minutes.</p>
                </div>
            </div>
            <div class="dining-room">
                <h2>Choose your table</h2>
                <div class="plan">
                    <div class="counter">Kitchen &amp; service counter</div>
                    <div class="areas row"><span>Booths</span><span>Main room</span><span>Windows</span></div>
                    <div class="row seating">
                        <?php $column = 1;
                        foreach ($tables as $id => $table) { ?>
                            <div class="place column-<?php echo $column; ?>">
                                <button class="table-button seats-<?php echo $table[1]; ?> <?php echo $table[2]; ?>" type="button" id="<?php echo $id; ?>" onclick="chooseTable('<?php echo $id; ?>')">
                                    <?php foreach (array("back", "front") as $edge) { ?>
                                        <span class="chairs <?php echo $edge; ?>" aria-hidden="true">
                                            <?php
                                            $seatsPerSide = $table[1] / 2;
                                            $direction = "left";
                                            if ($table[2] != "crosswise") {
                                                $direction = "top";
                                            }
                                            for ($seat = 0; $seat < $seatsPerSide; $seat++) {
                                                $center = (100 * $seat + 50) / $seatsPerSide;
                                            ?>
                                                <span style="<?php echo $direction . ': ' . $center . '%'; ?>"></span>
                                            <?php } ?>
                                        </span>
                                    <?php } ?>
                                    <strong><?php echo $id; ?></strong>
                                    <span class="capacity"><?php echo $table[1]; ?></span> seats
                                    <span class="table-status"></span>
                                </button>
                            </div>
                        <?php
                            $column++;
                            if ($column > 4) {
                                $column = 1;
                            }
                        } ?>
                    </div>
                    <div class="entrance">Entrance</div>
                </div>
                <div class="booking-bottom row">
                    <label class="table-list">Table
                        <select id="table-list" onchange="chooseTable(document.getElementById('table-list').value)">
                            <option value="">Select a table</option>
                            <?php for ($number = 1; $number <= 16; $number++) {
                                $id = "T" . $number;
                                $table = $tables[$id];
                            ?>
                                <option id="option-<?php echo $id; ?>" value="<?php echo $id; ?>"><?php echo $id . " · " . $table[0] . " · " . $table[1] . " seats"; ?></option>
                            <?php } ?>
                        </select>
                    </label>
                    <button class="reserve" disabled>Reserve table</button>
                </div>
                <p id="selection" aria-live="polite">Select a table on the plan or from the list.</p>
                <p class="preview-note">Seating preview only. Table selection shows which tables fit your party. Live availability and booking are pending.</p>
            </div>
        </form>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>
