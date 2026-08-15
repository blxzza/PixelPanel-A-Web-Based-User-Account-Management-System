<?php

session_start();

require __DIR__ . '/admin/includes/db.php';

if($_SERVER['REQUEST_METHOD'] === "POST"){

   $username = $_POST['username'];
   $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])) {

        header("Location: admin/dashboard.php");
        exit();

    } else {

        $_SESSION['error'] = "Invalid username or password";
        header("Location: login.php");
        exit();
    }
}