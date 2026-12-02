<?php
require_once 'database/connection.php';

$games = $db->query("SELECT title, platform FROM games ORDER BY title")
            ->fetchAll(PDO::FETCH_ASSOC);

foreach ($games as $game) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $game['title'] . ' ' . $game['platform']), '-'));

    $found = false;
    foreach (['jpg', 'png', 'webp'] as $ext) {
        if (file_exists("images/games/$slug.$ext")) {
            $found = true;
        }
    }

    echo ($found ? '✅ ' : '❌ ') . $slug . '<br>';
}