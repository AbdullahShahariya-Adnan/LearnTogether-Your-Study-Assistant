<?php
session_start();
session_destroy();
header("Location: LearnTogether.php");
exit();
?>
