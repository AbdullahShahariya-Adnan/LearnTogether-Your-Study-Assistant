<?php
include "db.php";  

// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$phone = $_POST['phone'];
$message = $_POST['message'];


$sql = "INSERT INTO contact_messages (name, email, subject, phone, message)
        VALUES ('$name', '$email', '$subject', '$phone', '$message')";

if (mysqli_query($conn, $sql)) {
    echo "Message sent successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}


header("Location: contact.php?success=1");
exit();
?>


