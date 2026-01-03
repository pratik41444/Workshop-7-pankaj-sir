<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';

$bg   = $theme === "dark" ? "#000" : "#fff";
$font = $theme === "dark" ? "#fff" : "#000";
?>

<body style="background: <?= $bg ?>; color: <?= $font ?>;">
<h2>Welcome <?= $_SESSION['student_id']; ?></h2>

<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>
</body>
