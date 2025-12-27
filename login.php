<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email='$email' OR username='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // verify password
        if (password_verify($password, $row["password"])) {

            // create session
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["username"] = $row["username"];

            echo "Login successful!";
            header("refresh:1; url=LearnTogether.php");
            exit;
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "User not found!";
    }
}
?>
