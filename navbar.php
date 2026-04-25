<nav class="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <a href="<?php echo SITE_URL; ?>index.php">
                <img src="<?php echo SITE_URL; ?>assets/icons/road-icon.png" alt="Logo" class="nav-logo">
                <span><?php echo SITE_NAME; ?></span>
            </a>
        </div>
        
        <button class="nav-toggle" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <ul class="nav-menu">
            <li><a href="<?php echo SITE_URL; ?>index.php">Home</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/about.php">About</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/stats.php">Statistics</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/problems.php">Problems</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/solutions.php">Solutions</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/existing.php">Existing Roads</a></li>
            <li><a href="<?php echo SITE_URL; ?>pages/contact.php">Contact</a></li>
            <?php if (isLoggedIn()): ?>
                <li class="dropdown">
                    <a href="#">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo SITE_URL; ?>pages/profile.php">Profile</a></li>
                        <li><a href="<?php echo SITE_URL; ?>pages/logout.php">Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="<?php echo SITE_URL; ?>pages/login.php" class="nav-btn">Login</a></li>
                <li><a href="<?php echo SITE_URL; ?>pages/register.php" class="nav-btn nav-btn-primary">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>