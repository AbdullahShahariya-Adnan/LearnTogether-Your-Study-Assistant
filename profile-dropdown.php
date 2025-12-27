<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        header {
            background: #4a6cf7;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
        }
        
        .auth-buttons {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .btn-login {
            background: white;
            color: #4a6cf7;
        }
        
        .btn-signup {
            background: #3a56d4;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .profile-container {
            position: relative;
            display: none; /* Hidden by default */
        }
        
        .profile-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #3a56d4;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid white;
        }
        
        .profile-icon:hover {
            background: #2d46b9;
            transform: scale(1.05);
        }
        
        .profile-icon i {
            font-size: 20px;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 65px;
            right: 0;
            background: white;
            border-radius: 12px;
            width: 250px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .dropdown-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .user-info {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #4a6cf7;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 30px;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 5px;
            color: #333;
        }
        
        .user-email {
            color: #777;
            font-size: 14px;
        }
        
        .menu-items {
            padding: 10px 0;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #555;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .menu-item:hover {
            background: #f5f7ff;
            color: #4a6cf7;
        }
        
        .menu-item i {
            margin-right: 12px;
            font-size: 18px;
        }
        
        .menu-divider {
            height: 1px;
            background: #eee;
            margin: 5px 0;
        }
        
        .content {
            padding: 40px;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 36px;
        }
        
        p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
            font-size: 18px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-primary {
            background: #4a6cf7;
            color: white;
            padding: 14px 30px;
        }
        
        .btn-primary:hover {
            background: #3a56d4;
            box-shadow: 0 5px 15px rgba(74, 108, 247, 0.3);
        }
        
        .login-form {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            margin: 0 auto;
            display: none; /* Hidden by default */
        }
        
        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .instructions {
            background: #f8f9ff;
            padding: 30px;
            border-radius: 12px;
            margin-top: 40px;
            text-align: left;
        }
        
        .instructions h2 {
            color: #4a6cf7;
            margin-bottom: 20px;
        }
        
        .instructions ol {
            padding-left: 20px;
            color: #555;
        }
        
        .instructions li {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        @media (max-width: 768px) {
            .dropdown-menu {
                right: -20px;
                width: 280px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            p {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">YourWebsite</div>
            <div class="auth-buttons" id="authButtons">
                <a href="#" class="btn btn-login" id="loginBtn">Login</a>
                <a href="#" class="btn btn-signup">Sign Up</a>
            </div>
            <div class="profile-container" id="profileContainer">
                <div class="profile-icon" id="profileIcon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="dropdown-menu" id="dropdownMenu">
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-name">John Doe</div>
                        <div class="user-email">john.doe@example.com</div>
                    </div>
                    <div class="menu-items">
                        <div class="menu-item">
                            <i class="fas fa-user-circle"></i>
                            <span>Profile</span>
                        </div>
                        <div class="menu-item">
                            <i class="fas fa-th-large"></i>
                            <span>Dashboard</span>
                        </div>
                        <div class="menu-item">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </div>
                        <div class="menu-divider"></div>
                        <div class="menu-item">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="content">
            <h1>Welcome to Your Website</h1>
            <p>This is a demonstration of how to show a profile icon after a user successfully logs in to your website.</p>
            <a href="#" class="btn btn-primary" id="demoLoginBtn">Try Demo Login</a>
            
            <div class="login-form" id="loginForm">
                <h2 class="form-title">Login to Your Account</h2>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Enter your password">
                </div>
                <button class="btn btn-primary" id="submitLogin" style="width: 100%;">Login</button>
            </div>
            
            <div class="instructions">
                <h2>Implementation Instructions</h2>
                <ol>
                    <li>Click the "Try Demo Login" button to simulate a successful login</li>
                    <li>After login, the profile icon will appear in the top right corner</li>
                    <li>Click on the profile icon to open the dropdown menu</li>
                    <li>In a real application, you would:
                        <ul>
                            <li>Validate credentials against your database</li>
                            <li>Set session or authentication tokens</li>
                            <li>Show the profile icon only after successful authentication</li>
                        </ul>
                    </li>
                </ol>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const authButtons = document.getElementById('authButtons');
            const profileContainer = document.getElementById('profileContainer');
            const profileIcon = document.getElementById('profileIcon');
            const dropdownMenu = document.getElementById('dropdownMenu');
            const demoLoginBtn = document.getElementById('demoLoginBtn');
            const loginForm = document.getElementById('loginForm');
            const submitLogin = document.getElementById('submitLogin');
            const loginBtn = document.getElementById('loginBtn');
            
            // Toggle dropdown menu
            profileIcon.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.classList.toggle('active');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!profileIcon.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.remove('active');
                }
            });
            
            // Prevent closing when clicking inside dropdown
            dropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
            
            // Demo login button
            demoLoginBtn.addEventListener('click', function(e) {
                e.preventDefault();
                simulateLogin();
            });
            
            // Show login form
            loginBtn.addEventListener('click', function(e) {
                e.preventDefault();
                loginForm.style.display = 'block';
                demoLoginBtn.style.display = 'none';
            });
            
            // Submit login form
            submitLogin.addEventListener('click', function() {
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                if (email && password) {
                    simulateLogin();
                } else {
                    alert('Please enter both email and password');
                }
            });
            
            // Simulate a successful login
            function simulateLogin() {
                // Hide auth buttons and show profile container
                authButtons.style.display = 'none';
                profileContainer.style.display = 'block';
                loginForm.style.display = 'none';
                demoLoginBtn.style.display = 'none';
                
                // Show success message
                const successMsg = document.createElement('div');
                successMsg.textContent = 'Login successful! Profile icon is now visible.';
                successMsg.style.background = '#4caf50';
                successMsg.style.color = 'white';
                successMsg.style.padding = '15px';
                successMsg.style.borderRadius = '8px';
                successMsg.style.marginBottom = '20px';
                successMsg.style.textAlign = 'center';
                
                document.querySelector('.content').prepend(successMsg);
                
                // Remove message after 3 seconds
                setTimeout(() => {
                    successMsg.remove();
                }, 3000);
            }
        });
    </script>
</body>
</html>