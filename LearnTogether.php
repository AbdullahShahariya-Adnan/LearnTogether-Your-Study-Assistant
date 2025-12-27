<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnTogether</title>
    <link rel="stylesheet" href="style.css">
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
            <a href="#">Backend Dev</a>
            <a href="#">UI / UX Design</a>
            <a href="#">Cyber Security</a>
            <a href="#">Programming</a>
            <a href="#">Science</a>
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


      






 

<div class="profile-menu">
    <img src="profile.jpg" class="profile-img" >

    <div class="profile-dropdown hidden" id="profileDropdown">

        <!-- <div class="profile-top">
            <img src="profile.jpg" class="avatar">
            <div>
                <h4><?= $_SESSION['user']['name'] ?></h4>
                <p><?= $_SESSION['user']['email'] ?></p>
            </div>
        </div> -->

        <a href="#">👤 View Profile</a>
        <a href="#">📊 Analytics & Data</a>
        <a href="#">❓ Help Center</a>
        <a href="#">⚙️ Account Settings</a>

        <hr>

        <a href="#">⭐ Upgrade Plan</a>

        <div class="dark-mode">
            <span>🌙 Dark Mode</span>
            <label class="switch">
                <input type="checkbox">
                <span class="slider round"></span>
            </label>
        </div>

        <a href="logout.php" class="logout"> Log Out</a>

    </div>
</div>


        
<!--section end --> 



    </header>
    <section id="home" class="home">
        <div class="bg1">
            <img src="mainBG.png" alt="BG-Image">
        </div>
        <div class="home-content">
            <h2>Welcome To Your<span> Learning AssistanT</span></h2>
            <h3><span>Learning is the right path of your Life</span></h3>

            <p>Master new skills with friends who share your goals.
              Because learning is better when we grow together.</p>
            
        </div>
        
    </section>

    <section class="services"  id="learn">
        <h2 class="heading">Select Your Learning Path</h2>

        <div class="services-container">
            <div class="service-box">
                <div class="service-info">
                <i class="bx bxl-figma"></i>
                <h4>UI / UX Designer</h4>
                <p>UI/UX Design focuses on creating user-friendly and visually appealing digital experiences.
                    It blends creativity and psychology to improve how people interact with apps and websites.
                    A good UI/UX designer ensures technology feels simple, smooth, and enjoyable to use. </p>
                    <button class="gradient-btn">About Courses</button>
                </div>
            </div>

        <div class="service-box">
            <div class="service-info">
                <i class="bx bx-code"></i>
                <h4>Frontend Developer</h4>
                <p>A Frontend Developer builds the visible parts of websites and apps using HTML, CSS, and JavaScript.
                  They ensure everything looks great and works smoothly across devices.
                  Their work connects design with functionality to create engaging user experiences.</p>
                 <button class="gradient-btn">About Courses</button>
            </div>
        </div>

        <div class="service-box">
            <div class="service-info">
                <i class="bx bx-code-curly"></i>
                <h4>Backend Developer</h4>
                <p>Backend Developers handle the server, database, and application logic behind the scenes.
                  They make sure data is processed, stored, and delivered correctly to users.
                  Their work is crucial for performance, security, and system reliability.</p>
                 <button class="gradient-btn">About Courses</button>
            </div>
        </div>
         <div class="service-box">
            <div class="service-info">
                <i class="bx bx-code-curly"></i>
                <h4>Science</h4>
                <p>Science helps us understand the universe through observation, experiments, and logic.
                It builds the foundation for innovation and technological advancement.
                From physics to biology, science connects curiosity with real-world discovery. </p>
                <button class="gradient-btn">About Courses</button>
            </div>
        </div>
         <div class="service-box">
            <div class="service-info">
                <i class="bx bx-code-curly"></i>
                <h4>Programming</h4>
                <p> Programming is the process of writing instructions for computers to perform tasks.
                  It develops problem-solving, logic, and creative thinking skills.
                  Learning to code opens doors to endless opportunities in tech and beyond.</p>
                 <button class="gradient-btn">About Courses</button>
            </div>
        </div>
        <div class="service-box">
            <div class="service-info">
                <i class="bx bx-code-curly"></i>
                <h4>CybeR SecuritY</h4>
                <p>Cyber Security protects systems, networks, and data from digital attacks.
                  It ensures privacy, safety, and trust in the online world.
                  Professionals in this field safeguard information and defend against cyber threats. </p>
                 <button class="gradient-btn">About Courses</button>
            </div>
        </div>
      

    </div>


</section>


<section class="teacher" id="teacher">
  <div class="profile">
    <div class="profile-card">
      <div class="profile-icon">        
      </div>
      <img src="FirstTeacher.jpg" alt="Teacher One" class="profile-img">
      <h2>JOHN DUO</h4>
      <h3>Computer Science</h5>
      <p class="profile-text">
       Computer Science is the study of computers, algorithms, and data that power today’s technology. It focuses on solving complex problems through programming, logic, and innovation.
      </p>
      <button id="t-btn" class="gradient-btn" >Know More</button>
    </div>
    
  </div>
  <div class="profile">
    <div class="profile-card">
      <div class="profile-icon">        
      </div>
      <img src="Teacher3.jpg" alt="Teacher One" class="profile-img">
      <h2>Ms. Sarah Johnson</h4>
      <h3>Software Develope</h5>
      <p class="profile-text">
       A Software Developer designs and builds applications that make technology useful in everyday life. They turn ideas into functional programs through coding and creativity.
      </p>
       <button id="t-btn" class="gradient-btn" >Know More</button>
    </div>
    
  </div>
  </div>
  <div class="profile">
    <div class="profile-card">
      <div class="profile-icon">        
      </div>
      <img src="Teacher2.jpg" alt="Teacher One" class="profile-img">
      <h2>Mrs. Laura Wilson</h4>
      <h3>MSc in Science</h5>
      <p class="profile-text">
        Science explores the natural world through observation, experimentation, and reasoning. It helps us understand how everything around us works, from atoms to galaxies.
      </p>
       <button id="t-btn" class="gradient-btn" >Know More</button>
    </div>
  </div>
</section>

<!--Features-->

<!-- Features Section -->
<section class="features">
    <div class="F_container">
        <h4 class="m_features">Features</h4>
        <h2 class="f_heading">One Platform Many Course</h2>

        <div class="features-grid">

            <div class="feature-box">
                <div class="feature-icon">
                    <img src="F_man.png" alt="" srcset="">
                </div>
                <h3>Exclusive Advisor</h3>
                <p>Lorem ipsum dolor amet consectetur</p>
                <span id="f_num">01</span>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <img src="v_libary.png" alt="" srcset="">
                </div>
                <h3>Video Tutorial</h3>
                <p>Lorem ipsum dolor amet consectetur</p>
                <span id="f_num">02</span>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <img src="euro.png" alt="">
                </div>
                <h3>Affordable Price</h3>
                <p>Lorem ipsum dolor amet consectetur</p>
                <span id="f_num">03</span>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <img src="support.png" alt="">
                </div>
                <h3>Life Time Support</h3>
                <p>Lorem ipsum dolor amet consectetur</p>
                <span id="f_num">04</span>
            </div>

        </div>
    </div>
</section>



<!-- END Features-->

<!-- Aboout Section-->
<section class="about" id="about">
  <div class="about-container">
    <div class="about-image">
      <img src="bg.png" alt="About LearnTogether">
    </div>

    <div class="about-content">
      <h2 class="heading">About <span>LearnTogether</span></h2>
      <p>
        LearnTogether is your personalized online learning companion designed to make education simple, engaging, and accessible to everyone. 
        Whether you’re a beginner or an advanced learner, we provide curated courses in Programming, Cybersecurity, Science, and Design.
      </p>
      <p>
        Our goal is to empower students and professionals with real-world skills through hands-on learning, expert guidance, and a supportive community. 
        We believe that learning is not just about gaining knowledge — it’s about growing together, step by step.
      </p>
      <div class="about-stats">
        <div class="stat-box">
          <h3>500+</h3>
          <p>Active Learners</p>
        </div>
        <div class="stat-box">
          <h3>10+</h3>
          <p>Expert Instructors</p>
        </div>
        <div class="stat-box">
          <h3>6+</h3>
          <p>Courses Available</p>
        </div>
      </div>
      <button class="gradient-btn"><a href="#Learn">Start Learning</a></button>
    </div>
  </div>
</section>





<!-- End About-->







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

<script src="script.js"></script>

</body>
</html>

<?php 

?>