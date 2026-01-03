<?php
session_start();
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $student_id = $_POST['student_id'];
    $password   = $_POST['password'];

    $sql = "SELECT password_hash FROM students WHERE student_id = :sid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':sid' => $student_id]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['logged_in'] = true;
        $_SESSION['student_id'] = $student_id;

        header("Location: dashboard.php");
        exit;
    }

    echo "Invalid credentials.";
}
?>

<form method="post">
    <h2>Login</h2>
    Student ID: <input name="student_id" required><br>
    Password: <input type="password" name="password" required><br>
    <button>Login</button>
</form>

<a href="register.php">Create account</a>
