
<?php
session_start();

// Connect to our database
require_once 'database/connection.php';

function gameImage($title, $platform) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $title . ' ' . $platform), '-'));
   foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
        $path = "images/games/$slug.$ext";
        if (file_exists($path)) {
            return $path;
        }
    }
    return file_exists($path) ? $path : "images/games/placeholder.png";
}

// Get all games from the database
$games = $db->query("SELECT * FROM games")->fetchAll(PDO::FETCH_ASSOC);

// Get the games this user already owns
$owned_games = [];

if (isset($_SESSION['user_id'])) {
    $stmt = $db->prepare("SELECT game_id FROM purchases WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $owned_games = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Garage | Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navigation bar -->
<?php include 'header.php'; ?>

<!-- Purchase success message -->
<?php if (isset($_SESSION['purchase_message'])): ?>
    <p class="purchase-message">
        <?php echo htmlspecialchars($_SESSION['purchase_message']); ?>
    </p>

    <?php unset($_SESSION['purchase_message']); ?>
<?php endif; ?>

<!-- Store welcome section -->
<section class="welcome">
    <div class="welcome-message">
        <h1>Game Store</h1>
        <p>Browse our collection of video games and find your next favorite game!</p>
    </div>
</section>

<!-- Available games section -->
<section class="games">
    <h2>Available Games</h2>

    <!-- Search bar -->
    <input type="text" id="searchInput"
           placeholder="Search games..."
           oninput="searchGames()">

    <div class="game-container">

        <!-- Display games from the database -->
        <?php foreach ($games as $game): ?>
            <div class="game-card">
    <img src="<?php echo htmlspecialchars(gameImage($game['title'], $game['platform'])); ?>"
         alt="<?php echo htmlspecialchars($game['title']); ?> cover"
         loading="lazy">

                <h3><?php echo htmlspecialchars($game['title']); ?></h3>

                <p>Genre: <?php echo htmlspecialchars($game['genre']); ?></p>

                <p>Platform: <?php echo htmlspecialchars($game['platform']); ?></p>

                <p>Price: $<?php echo number_format($game['price'], 2); ?></p>

                <!-- Buy or Owned button -->
                <?php if (in_array($game['id'], $owned_games)): ?>

                    <button class="purchase-btn" disabled>Owned</button>

                <?php else: ?>

                    <form action="purchase.php" method="POST"
                          onsubmit="return confirmPurchase()">

                        <input type="hidden" name="game_id"
                               value="<?php echo (int)$game['id']; ?>">

                        <button class="purchase-btn" type="submit">Buy</button>

                    </form>

                <?php endif; ?>

            </div>
        <?php endforeach; ?>

    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2026 Game Garage. All rights reserved. </p>
    <p> Game titles and images are property of their respective owners and are used for educational purposes only.</p>
</footer>

<!-- Link JavaScript file -->
<script src="js/script.js"></script>

</body>
</html>
