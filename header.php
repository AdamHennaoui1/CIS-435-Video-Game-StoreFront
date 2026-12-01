<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <nav class="navbar">
        <!-- Logo in header -->
        <div class="logo">
            <h1>Game Garage</h1>
        </div>

        <div class="nav-links">
            <a href="store.php">Store</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="library.php">My Library</a>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>