<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Courses.css">
    <title>About</title>
    <style>
    .about-container {
    max-width: 1100px;
    margin: 60px auto;
    padding: 0 20px;
}

.about-section {
    background-color: #1b1f2a; /* match your dark theme */
    color: #fff;
    padding: 40px 30px;
    margin-bottom: 30px;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.3);
    transition: transform 0.3s, box-shadow 0.3s;
}

.about-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.4);
}

.about-section h2 {
    display: flex;
    align-items: center;
    font-size: 2.5em;
    color: #ff7f50; /* orange accent to match logo */
    margin-bottom: 20px;
}

.about-section h2 .about-icon {
    margin-right: 15px;
}

.about-section ul {
    list-style-type: none;
    padding-left: 0;
}

.about-section ul li {
    margin-bottom: 12px;
    padding-left: 25px;
    position: relative;
    font-size: 18px;
}

.about-section ul li::before {
    content: "\f0da"; 
    font-family: Arial, Helvetica, sans-serif;
    font-weight: 900;
    position: absolute;
    left: 0;
   
    color: #ff7f50;
}
p{
    font-size: 18px;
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
                <h2>About</h2>
                <p>
                    <a href="LearnTogether.php" target="_blank" >Home</a>
                     <span>>></span>
                     About us
                </p>
            </div>
        </div>
    </div>
</section>

<!-- section end -->


<!-- About Us Sections Start -->
<div class="about-container">

    <!-- Our Mission -->
    <section class="about-section">
        <div class="about-icon"><i class="fas fa-bullseye"></i></div>
        <h2>Our Mission</h2>
        <p>Our mission is simple: <strong>to make learning accessible, interactive, and enjoyable for everyone</strong>. 
        We create a space where learners of all ages and backgrounds can explore new subjects, strengthen skills, and achieve their goals with the support of a vibrant learning community.</p>
    </section>

    <!-- What We Offer -->
    <section class="about-section">
        <div class="about-icon"><i class="fas fa-lightbulb"></i></div>
        <h2>What We Offer</h2>
        <ul>
            <li><strong>Interactive Courses:</strong> Explore a wide range of topics with carefully curated content for effective learning.</li>
            <li><strong>Community Support:</strong> Connect with fellow learners, share ideas, ask questions, and collaborate.</li>
            <li><strong>Personalized Learning:</strong> Tailor your experience to match your pace, interests, and goals.</li>
            <li><strong>Expert Guidance:</strong> Learn from experienced instructors passionate about teaching.</li>
        </ul>
    </section>

    <!-- Our Vision -->
    <section class="about-section">
        <div class="about-icon"><i class="fas fa-eye"></i></div>
        <h2>Our Vision</h2>
        <p>We envision a world where learning is a shared journey, knowledge is accessible to all, and curiosity is celebrated. 
        At LearnTogether, we empower learners to reach their fullest potential while fostering a supportive and collaborative environment.</p>
    </section>

    <!-- Join Us -->
    <section class="about-section">
        <div class="about-icon"><i class="fas fa-users"></i></div>
        <h2>Join Us</h2>
        <p>Whether you’re acquiring a new skill, exploring a hobby, or advancing your career, <strong>LearnTogether</strong> guides you every step of the way. Join our community today, and let’s learn together!</p>
    </section>

</div>
<!-- About Us Sections End -->



































<footer class="footer">
  <div class="footer-container">

    <!-- Logo and Description -->
    <div class="footer-section">
      <h2 class="footer-logo">LearnTogether</h2>
      <p class="footer-text">
        Learn coding, cybersecurity, AI, and more with easy tutorials and practical examples. Empower your education with us!
      </p>
    </div>

    <!-- Quick Links -->
    <div class="footer-section">
      <h3 class="footer-title">Quick Links</h3>
      <ul class="footer-links">
        <li><a href="#">Home</a></li>
        <li><a href="#">Learn</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>

    <!-- Resources -->
    <div class="footer-section">
      <h3 class="footer-title">Resources</h3>
      <ul class="footer-links">
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Use</a></li>
      </ul>
    </div>

    <!-- Newsletter -->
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