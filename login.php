<?php

use function Dfp40443\alert;

require_once __DIR__ . '/helpers.php';

// Error messages
$messages = [
    'invalid' => 'Email or password is incorrect.',
    'login'   => 'Please log in first.',
    'timeout' => 'Session expired. Please log in again.',
    'system'  => 'System error. Please try again later.',
];

$error = (string) filter_input(INPUT_GET, 'error');

$title = 'Log In';

require __DIR__ . '/header.php';
?>

<h1 class="h3 mb-3">Log In</h1>

<?= isset($messages[$error]) ? alert($messages[$error]) : '' ?>

<form method="post" action="login_action.php">

    <label for="email" class="form-label">Email</label>

    <input
        type="email"
        id="email"
        name="email"
        class="form-control mb-3"
        required
    >

    <label for="password" class="form-label">Password</label>

    <input
        type="password"
        id="password"
        name="password"
        class="form-control mb-3"
        required
    >

    <button type="submit" class="btn btn-primary w-100">
        Log In
    </button>

</form>

<?php require __DIR__ . '/footer.php'; ?>
