<?php

use function Dfp40443\e;

require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

require_login();

// Read previous visit
$last_visit = (string) filter_input(INPUT_COOKIE, 'last_visit');

// Save new visit time
setcookie('last_visit', date('d/m/Y H:i'), [
    'expires' => time() + 60 * 60 * 24 * 30,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$title = 'Dashboard';

require __DIR__ . '/header.php';
?>

<h1 class="h3">
    Welcome, <?= e($_SESSION['name']) ?>
</h1>

<p>
    Last visit:
    <?= $last_visit !== ''
        ? e($last_visit)
        : 'First visit' ?>
</p>

<a href="logout.php" class="btn btn-outline-danger">
    Log Out
</a>

<?php require __DIR__ . '/footer.php'; ?>
