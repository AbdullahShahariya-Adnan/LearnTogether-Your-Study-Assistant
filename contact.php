<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Courses.css">
    <title>Contact</title>

    <style>
        body{
            background-color: #f0f0f0;
        }
        .container {
            display: flex;
            max-width: 1000px;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin: auto;
        }

        .left {
            background-color: #e6f0ff;
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .left img {
            width: 100%;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .contact-info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .contact-box {
            background-color: #007bff;
            color: #fff;
            padding: 15px;
            border-radius: 8px;
            flex: 1;
            text-align: center;
            font-size: 14px;
        }

        .contact-box h3 {
            margin-bottom: 8px;
            font-size: 16px;
        }

        .right {
            flex: 1;
            padding: 40px;
        }

        .right h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .right a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .form-group input,
        .form-group textarea {
            flex: 1;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .send-btn {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .send-btn:hover {
            background-color: #0056b3;
        }

        @media(max-width: 900px) {
            .container {
                flex-direction: column;
            }

            .contact-info {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="LearnTogether.php" class="logo">LearnTogether</a>
        <i class='bx bx-menu' id="menu-icon"></i>
        <nav class="navbar">
        <a href="LearnTogether.php">Home</a>
            <div class="dropdown">
                <a href="Courses.php" class="dropbtn">Learn</a>
                <div class="dropdown-content">
                    <a href="#">Frontend Dev</a>
                    <a href="Courses.php">Backend Dev</a>
                    <a href="Courses.php">UI / UX Design</a>
                    <a href="Courses.php">Cyber Security</a>
                    <a href="Courses.php">Programming</a>
                    <a href="Courses.php">Science</a>
                </div>
            </div>

    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    </nav>
        <div class="searchBox">

          <input class="searchInput" id="searchInput" type="text" placeholder="Search something">
          <button class="searchButton" id="searchBtn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 29 29" fill="none">
                <g clip-path="url(#clip0_2_17)">
                    <g filter="url(#filter0_d_2_17)">
                    <path d="M23.7953 23.9182L19.0585 19.1814M19.0585 19.1814C19.8188 18.4211 20.4219 17.5185 20.8333 16.5251C21.2448 15.5318 21.4566 14.4671 21.4566 13.3919C21.4566 12.3167 21.2448 11.252 20.8333 10.2587C20.4219 9.2653 19.8188 8.36271 19.0585 7.60242C18.2982 6.84214 17.3956 6.23905 16.4022 5.82759C15.4089 5.41612 14.3442 5.20435 13.269 5.20435C12.1938 5.20435 11.1291 5.41612 10.1358 5.82759C9.1424 6.23905 8.23981 6.84214 7.47953 7.60242C5.94407 9.13789 5.08145 11.2204 5.08145 13.3919C5.08145 15.5634 5.94407 17.6459 7.47953 19.1814C9.01499 20.7168 11.0975 21.5794 13.269 21.5794C15.4405 21.5794 17.523 20.7168 19.0585 19.1814Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" shape-rendering="crispEdges"></path>
                    </g>
                </g>
                <defs>
                    <filter id="filter0_d_2_17" x="-0.418549" y="3.70435" width="29.7139" height="29.7139" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                    <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                    <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                    <feOffset dy="4"></feOffset>
                    <feGaussianBlur stdDeviation="2"></feGaussianBlur>
                    <feComposite in2="hardAlpha" operator="out"></feComposite>
                    <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"></feColorMatrix>
                    <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2_17"></feBlend>
                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2_17" result="shape"></feBlend>
                    </filter>
                    <clipPath id="clip0_2_17">
                    <rect width="28.0702" height="28.0702" fill="white" transform="translate(0.403503 0.526367)"></rect>
                    </clipPath>
                </defs>
            </svg>
        </button>
          </div>
        <button class="gradient-btn" ><a href="signupLogin.php">logIn/SignUp</a></button>        
    </header>

<!-- header compelete -->

<section id="courses">
    <div class="course-container">
        <div class="c-bg">
            <div class="c-header">
                <h2>Contact Us</h2>
                <p>
                    <a href="LearnTogether.php" target="_blank" >Home</a>
                     <span>>Contact Us></span>
                     
                </p>
            </div>
        </div>
    </div>
</section>


 <div class="container">
        <div class="left">
            <img src="contact.jpg" alt="Contact">
            <div class="contact-info">
                <div class="contact-box">
                    <h3>For any Query?</h3>
                    <p>Free +68 (025)-9875</p>
                    <p>Free +68 (026)-9879</p>
                </div>
                <div class="contact-box">
                    <h3>Write email Us</h3>
                    <p>admin@example.com</p>
                    <p>support@example.com</p>
                </div>
                <div class="contact-box">
                    <h3>Visit anytime</h3>
                    <p>427 Hall Place</p>
                    <p>Longview, Texas</p>
                </div>
            </div>
        </div>
        <div class="right">
            <a href="mailto:admin@example.com">Send us email</a>
            <h1>Feel Free to write</h1>
            <form action="contact_submit.php" method="POST">
    <div class="form-group">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
    </div>

    <div class="form-group">
        <input type="text" name="subject" placeholder="Enter Subject">
        <input type="text" name="phone" placeholder="Enter Phone">
    </div>

    <div class="form-group">
        <textarea name="message" placeholder="Enter Message" required></textarea>
    </div>

    <button type="submit" class="send-btn">Send Message</button>
</form>
        </div>
    </div>





<footer class="footer">
  <div class="footer-container">

    <div class="footer-section">
      <h2 class="footer-logo">LearnTogether</h2>
      <p class="footer-text">
        Learn coding, cybersecurity, AI, and more with easy tutorials and practical examples. Empower your education with us!
      </p>
    </div>

    <div class="footer-section">
      <h3 class="footer-title">Quick Links</h3>
      <ul class="footer-links">
        <li><a href="#">Home</a></li>
        <li><a href="#">Learn</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>

 
    <div class="footer-section">
      <h3 class="footer-title">Resources</h3>
      <ul class="footer-links">
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Use</a></li>
      </ul>
    </div>

   
    <div class="footer-section">
      <h3 class="footer-title">Subscribe</h3>
      <p class="footer-text">Get the latest tutorials and updates straight to your inbox.</p>
      <form class="footer-form">
        <input type="email" placeholder="Your email" required>
        <button type="submit">Join</button>
      </form>
    </div>

  </div>

  <div class="footer-bottom">
    © 2025 LearnTogether. All rights reserved by @Adnan. | Built with ❤️ for education.
  </div>
</footer>



</body>
</html>


