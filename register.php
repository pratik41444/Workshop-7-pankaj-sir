<?php
session_start();
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash)
            VALUES (:sid, :name, :ph)";

    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':sid' => $student_id,
            ':name' => $name,
            ':ph'   => $password
        ]);

        header("Location: login.php");
        exit;

    } catch (PDOException $e) {
        echo "Student already exists!";
    }
}
?>

<form method="post">
    <h2>Register</h2>
    Student ID: <input name="student_id" required><br>
    Full Name: <input name="name" required><br>
    Password: <input type="password" name="password" required><br>
    <button>Create Account</button>
</form>

<a href="login.php">Already registered? Login</a>
