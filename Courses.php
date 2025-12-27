<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Courses.css">
    <title>Courses</title>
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
                <h2>Course Details</h2>
                <p>
                    <a href="LearnTogether.php" target="_blank" >Home</a>
                     <span>>></span>
                     Course Details
                </p>
            </div>
        </div>
    </div>
</section>




<section class="main-c">
    <div class="main-c-container">

        <!-- Left Side -->
        <div class="c-main-description">

            <div class="c-img">
                <img src="web-development.png" alt="">
            </div>

            <div class="c-metarils">
                <div class="c-meta">
                    <div class="c-meta-text">
                        <span>Instructor</span>
                        <p>Tony Stark</p>
                    </div>
                </div>

                <div class="c-meta">
                    <div class="c-meta-text">
                        <span>Category</span>
                        <p>Web Development</p>
                    </div>
                </div>

                <div class="c-meta">
                    <div class="c-meta-text">
                        <span>Last Update</span>
                        <p>13 March, 2025</p>
                    </div>
                </div>

                <div class="c-meta">
                    <div class="c-meta-text">
                        <span>Review</span>
                        <p>5 <span>Stars</span></p>
                    </div>
                </div>
            </div>

            <h2 class="c-title">The Complete Web Developer Guideline 2025</h2>

            <nav class="c-tab">
                <button class="active">Overview</button>
                <button>Curriculum</button>
                <button>Review</button>
                <button>Instructor</button>
            </nav>

            <div class="tab-content">
                <p>A complete web developer guideline begins by building a strong foundation in the core technologies of the web: HTML, CSS, and JavaScript. These fundamentals teach you how to structure webpages, design responsive layouts, and create interactive user experiences. You also learn modern JavaScript concepts, DOM manipulation, API usage, and the basics of responsive and accessible design.</p>

                <p>The guideline then expands into modern front-end and back-end development. On the front end, you explore powerful frameworks like React, Vue, or Angular to build dynamic interfaces. On the back end, you learn Node.js, Express, databases, authentication, and how server-side logic works. You also gain experience with Git and GitHub, which are essential for version control, collaboration, and real-world project development.</p>

                <p>Finally, the guideline covers advanced and professional topics required to launch and maintain real applications. This includes UI/UX principles for creating intuitive designs, deployment processes using hosting platforms or cloud services, and CI/CD pipelines for efficient updates. It also teaches security best practices to protect your projects from common vulnerabilities. By following this structured path, you become capable of building scalable, full-stack, and production-ready web applications.</p>

                <div class="two-row">
                    <div class="image-box">
                        <img src="" alt="">
                    </div>

                    <div class="text-box">
                        <h3>Why Do You Want to Learn HTML?</h3>
                        <ul>
                            <li>HTML is a server-side scripting language.</li>
                            <li> It works smoothly with HTML.</li>
                            <li>HTML connects easily with databases like MySQL</li>
                            <li>It powers websites like WordPress.</li>
                            <li>HTML is open-source and beginner-friendly.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        <!-- Right Side -->
        <div class="c-side-description">
            <div class="c-features">
                <div class="sidebar">
                    <ul>
                        <li>
                            <span class="lispan">Duration</span>
                            <p>24 Hours</p></li>
                        <li>
                            <span class="lispan">lesson</span>
                            <p>20</p></li>
                        <li>
                            <span class="lispan">Student</span>
                            <p>100</p></li>
                        <li>
                            <span class="lispan">Video</span>
                            <p>10 Hours</p></li>
                        <li>
                            <span class="lispan">language</span>
                            <p>English</p></li>
                    </ul>

                    <div class="price">$400</div>

                    <div class="buynowbtn">
                        <button>Buy Course</button>
                    </div>
                </div>
            </div>
        </div>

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
