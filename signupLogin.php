<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup & Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: var(--text-color);
        }
        
        :root{
            --bg-color:#2e1515;
            --second-bg-color:#101010;
            --text-color:#FFF;
            --main-color:#ea580c;

        }   
        .container {
            background: var(--main-color);
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input[type="text"], input[type="password"], input[type="email"] {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .toggle-link {
            text-align: center;
            margin-top: 10px;
            color: #e1e5ea;
            cursor: pointer;
            text-decoration: underline;
        }
        .hidden {
            display: none;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <!-- Signup Form -->
        <div id="signupForm">
            <h2>Sign Up</h2>
            <form action="signup.php" method="POST">
                <input type="text" placeholder="Username" required name="username">
                <input type="email" placeholder="Email" required name="email">
                <input type="password" placeholder="Password" required name="password">
                <button type="submit">Sign Up</button>
            </form>
            <div class="toggle-link" onclick="showLogin()">Already have an account? Login</div>
        </div>
        <!-- Login Form -->
        <div id="loginForm" class="hidden">
            <h2>Login</h2>
            <form  action="login.php" method="POST">
                <input type="text" name="email" placeholder="Username or Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <div class="toggle-link" onclick="showSignup()">Don't have an account? Sign Up</div>
        </div>
    </div>
    <script>



        function showLogin() {
            document.getElementById('signupForm').classList.add('hidden');
            document.getElementById('loginForm').classList.remove('hidden');
        }
        function showSignup() {
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('signupForm').classList.remove('hidden');
        }
    </script>
</body>
</html>