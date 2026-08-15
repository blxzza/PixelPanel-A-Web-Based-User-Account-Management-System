<?php

session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){
   
    include_once 'config.php';

    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // ✅ check if passwords match
    if($password !== $confirm_password){
        echo "Passwords do not match";
        exit();
    }

    // ✅ hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ✅ check if email OR username already exists
    $sql = "SELECT * FROM users WHERE email = '$email' OR username = '$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0 ) {
        echo "Email or Username already exists";
    } else {

        // ✅ insert all fields
        $sql = "INSERT INTO users (firstname, lastname, username, email, password) 
                VALUES ('$firstname', '$lastname', '$username', '$email', '$hashed_password')";

        if($conn->query($sql) === TRUE) {
            echo "Insert Successfully";
        } else {
            echo "Error: " . $conn->error;
        }
    }

    $conn->close();

} else {
    echo "There is something wrong!";
}