<?php 
session_start();
require_once 'database/connection.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$game_id = $_POST['game_id'] ?? '';
if(empty($game_id)) {
    die("No game was selected.");
}

$stmt = $db->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$game_id]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$game) {
    die("Game not found.");
}

$user_id = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM purchases WHERE user_id = ? AND game_id = ?");
$stmt->execute([$user_id, $game_id]);
if ($stmt->fetch()) {
    header("Location: library.php");
    exit;
}
try {
    // Start database transaction
    $db->beginTransaction();

    // Save the purchase
    $stmt = $db->prepare("INSERT INTO purchases (user_id, game_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $game_id]);

    // Complete the transaction
    $db->commit();

    $_SESSION['purchase_message'] = "Purchase successful! You now own " . $game['title'] . ".";

    header("Location: store.php");
    exit;
}

catch (PDOException $e) {
    $databaseError = $e->errorInfo[2] ?? '';

    if (str_contains($databaseError, 'UNIQUE constraint failed: purchases.user_id, purchases.game_id')) {
        header("Location: library.php");
        exit;
    }
    die("There was an error processing your purchase. Please try again.");
}

?>