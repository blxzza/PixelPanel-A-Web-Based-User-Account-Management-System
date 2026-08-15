<?php

session_start();
include_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // clean input
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // STEP 1: check user by email
    $sql = "SELECT id, firstname, lastname, username, email, password 
            FROM users 
            WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    // STEP 2: check if user exists
    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // STEP 3: verify password
        if (password_verify($password, $user['password'])) {

            // SUCCESS LOGIN
            $_SESSION["loggedin"] = true;
            $_SESSION["id"] = $user["id"];
            $_SESSION["firstname"] = $user["firstname"];
            $_SESSION["lastname"] = $user["lastname"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["email"] = $user["email"];

            header("Location: admin/dashboard.php");
            exit();

        } else {
            echo "❌ Wrong password!";
        }

    } else {
        echo "❌ Email doesn't exist!";
    }

    $stmt->close();
    $conn->close();
}
?>