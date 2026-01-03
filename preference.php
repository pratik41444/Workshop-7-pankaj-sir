<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    setcookie('theme', $_POST['theme'], time()+86400*30);
    header("Location: dashboard.php");
    exit;
}
?>

<form method="post">
    <h3>Select Theme</h3>
    <select name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
    </select>
    <button>Save</button>
</form>
