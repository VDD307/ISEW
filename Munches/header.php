    <!-- Logo and main menu -->
    <header class="site-header">
        <div class="container row">
            <a class="brand-logo" href="<?php echo $root; ?>index.php" aria-label="Munches home"><img src="<?php echo $assets; ?>images/munches-logo.png" alt="Munches."></a>
            <nav class="main-nav" aria-label="Main navigation">
                <!-- Remaining pages are still in development. -->
                <!-- Bag and Sign In (nav-own) are the visitor's own links. Sign In becomes My Account later -->
                <ul>
                    <li><a href="<?php echo $root; ?>index.php"<?php if ($page == "Home") { echo ' class="current" aria-current="page"'; } ?>>Home</a></li>
                    <li><a href="<?php echo $assets; ?>menu.php"<?php if ($page == "Menu") { echo ' class="current" aria-current="page"'; } ?>>Menu</a></li>
                    <li><a href="<?php echo $assets; ?>reservations.php"<?php if ($page == "Reservations") { echo ' class="current" aria-current="page"'; } ?>>Reservations</a></li>
                    <li><a href="<?php echo $assets; ?>contact.php"<?php if ($page == "Contact") { echo ' class="current" aria-current="page"'; } ?>>Contact</a></li>
                    <li class="nav-own"><a href="<?php echo $assets; ?>order.php"<?php if ($page == "Bag") { echo ' class="current" aria-current="page"'; } ?>>Bag</a></li>
                    <li><a href="<?php echo $assets; ?>account.php"<?php if ($page == "Account") { echo ' class="current" aria-current="page"'; } ?>><?php
                        if ($page == "Account" && $accountPreview) {
                            echo "My Account";
                        } else {
                            echo "Sign In";
                        }
                    ?></a></li>
                </ul>
            </nav>
        </div>
    </header>
