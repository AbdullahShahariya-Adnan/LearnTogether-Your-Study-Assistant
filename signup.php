<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "Email already exists!";
        exit;
    }

    // insert into database
    $sql = "INSERT INTO users (username, email, password) 
            VALUES ('$username', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "Signup successful!";
        header("refresh:1; url=LearnTogether.php"); // redirect to login form
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
