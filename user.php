<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HearMe</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
  <link rel="stylesheet" href="user.css">
</head>
<body>
  <nav class="navbar">
    <a href="#" class="logo">
      <svg class="logo-icon" viewBox="0 0 24 24" fill="currentColor">
        <path d="M6.5,1C4.57,1,3,2.57,3,4.5C3,6.43,4.57,8,6.5,8C7.71,8,8.75,7.31,9.27,6.28C9.58,5.67,10,5.08,10.53,4.55C11.46,3.62,13.1,3.24,14.39,4.05C15.03,4.45,15.44,5.13,15.46,5.9C15.5,6.55,15.17,7.08,14.8,7.56C14.5,7.94,14,8.33,13.14,9.19C13.14,9.19,12,10.34,12,13H14C14,10.94,15,9.92,15,9.92C16.13,8.79,16.66,8.15,17.03,7.67C17.97,6.41,18.18,5.08,17.71,3.96C17.26,2.87,16.22,2,15,2C13.42,2,12.03,2.69,11.07,3.65C10.76,3.96,10.5,4.28,10.29,4.59C10.15,4.81,10,5.03,9.89,5.23C9.62,5.77,9.09,6,6.5,6C5.67,6,5,5.33,5,4.5C5,3.67,5.67,3,6.5,3C7.88,3,9.23,2.88,10.7,2.5C11.61,2.27,12.41,1.77,13.2,1.22L11.95,0C11.2,0.54,10.44,1.04,9.37,1.31C8.83,1.44,7.68,1,6.5,1M15,11C14.45,11,14,11.45,14,12C14,12.55,14.45,13,15,13C15.55,13,16,12.55,16,12C16,11.45,15.55,11,15,11M15,14C13.34,14,12,15.34,12,17C12,18.66,13.34,20,15,20C16.66,20,18,18.66,18,17C18,15.34,16.66,14,15,14M15,18C14.45,18,14,17.55,14,17C14,16.45,14.45,16,15,16C15.55,16,16,16.45,16,17C16,17.55,15.55,18,15,18Z" />
      </svg>
      <span>HearMe</span>
    </a>
    
    <ul class="nav-links">
      <li><a href="home.php" class="active">Home</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="pricing.php">Pricing</a></li>
      <li><a href="#">Contact Us</a></li>
    </ul>
    
    <div class="auth-buttons">
      <a href="#" class="btn btn-primary">Logout</a>
    </div>
    
    <button class="mobile-menu-btn">
      <i class="fas fa-bars"></i>
    </button>
  </nav>

  <section class="hero-section">
    <div class="hero-content fade-in">
      <h1 class="hero-title">Smart Sign Language Translator System for Seamless Communication</h1>
      <p class="hero-description">
        HearMe is a platform designed for individuals who communicate through gestures and sign language. 
        It provides easy access to information and services, ensuring effective and inclusive communication.
      </p>
      <a href="#demo" class="btn btn-primary">Demo</a>
    </div>

    <div class="hero-image"><img src="do we.png" alt="#" width="750" height="550" ></div>
  </section>
  <section class="challenges-section fade-in">
    <h2 class="section-title">Why do deaf individuals struggle with what they read?</h2>
    <p class="section-text">
      Deaf individuals may face challenges with reading due to limited access to spoken language,  <br> which affects vocabulary development and grammar comprehension. 
      Since written languages <br> often  reflect spoken structures, this can create barriers. Additionally, differences 
      in first language <br>such as sign language—can influence how written text is understood. Supportive resources and tailored instruction can help bridge these gaps. 
      </p>
    <div class="challenges-container">
      <div class="challenges-list">
        <div class="challenge-item">
          <div class="challenge-number">01</div>
          <div class="challenge-text">Sign Language as a mother tongue</div>
        </div>
        <div class="challenge-item">
          <div class="challenge-number">02</div>
          <div class="challenge-text">Grammatical Structure Difference</div>
        </div>
        <div class="challenge-item">
          <div class="challenge-number">03</div>
          <div class="challenge-text">Narrow Vocabulary</div>
        </div>
        <div class="challenge-item">
          <div class="challenge-number">04</div>
          <div class="challenge-text">Digital Accessibility Problems</div>
        </div>
      </div>
      <div class="challenges-image" style="position: relative;">
        <img src="do we.png" alt="Deaf person using sign language">
        <div class="challenges-tooltip">
          The primary mode of deaf people is sign language. The signs are real and verbal communication is symbolic for them.
        </div>
      </div>
    </div>
  </section>

  <section class="solutions-section fade-in">
    <h2 class="section-title">Solutions</h2>
    
    <div class="solution-item">
      <div class="solution-content">
        <h3 class="solution-title">Web Sign Language Plugin</h3>
        <p class="solution-description">
          The Web Sign Language Plugin enhances website accessibility
           by converting written content into sign language, ensuring inclusive and readable content for individuals who rely on visual communication.
        </p>
      </div>
      <div class="solution-image">
        <img src="requestdemo.png" alt="Web Sign Language Plugin">
      </div>
    </div>
    
    <div class="solution-item">
      <div class="solution-content">
        <h3 class="solution-title">Video Sign Language Plugin</h3>
        <p class="solution-description">
          The Video Sign Language Plugin offers seamless video translations accompanied by sign language interpretation,
           ensuring inclusive and accessible communication for individuals who rely on sign language as their primary mode of understanding content.
        </p>
      </div>
      <div class="solution-image">
        <img src="videosign.png" alt="Video Sign Language Plugin">
      </div>
    </div>
    
    <div class="solution-item">
      <div class="solution-content">
        <h3 class="solution-title">PDF Sign Language Plugin</h3>
        <p class="solution-description">
          The PDF Sign Language Plugin enables instant translation of contracts, documents, forms, and other PDF files into sign language, 
          ensuring that critical information is accessible and understandable for individuals who rely on sign language for effective communication.
        </p>
      </div>
      <div class="solution-image">
        <img src="pdfsign.png" alt="PDF Sign Language Plugin">
      </div>
    </div>
    
    <div class="solution-item">
      <div class="solution-content">
        <h3 class="solution-title">Printed Material Accessibility System</h3>
        <p class="solution-description">
          The Printed Material Accessibility System enhances the accessibility of physical content such as magazines, brochures, newspapers, and more. By simply scanning a QR code placed on the printed material using a smartphone,
           the corresponding text is instantly translated into sign language, ensuring inclusive communication for individuals who are deaf or hard of hearing.
        </p>
      </div>
      <div class="solution-image">
        <img src="printedmaterial.png" alt="Printed Material Accessibility">
      </div>
    </div>
    
    <div class="solution-item">
      <div class="solution-content">
        <h3 class="solution-title">Double Sided Communication System</h3>
        <p class="solution-description">
          In addition to text-to-sign, which is translated into sign language, artificial intelligence is used to translate the communication of hearing impaired individuals using sign language into text, ensuring that people who do not know sign language can communicate.
        </p>
      </div>
      <div class="solution-image">
        <img src="double sided.png" alt="Double Sided Communication">
      </div>
    </div>
  </section>

  <section id="demo" class="demo-section fade-in">
    <h2 class="demo-title"> Demo</h2>
    <p class="demo-description">
      Click the buttons below to explore detailed information about our sign <br> language translation systems and to a free demo. Discover how our <br> innovative solutions—Sign to Text, 
      Speech to Text, and Text to Speech <br> are transforming communication and enhancing accessibility for all. <br> Experience the power of inclusive technology in action.
    </p>

    <div class="demo-content">
      <div class="demo-options">
        <div class="demo-option">
          <span class="demo-option-text">Sign to Text</span>
          <i class="fas fa-arrow-right" style="color: var(--primary-purple);"></i>
        </div>
        <div class="demo-option">
          <span class="demo-option-text">Speech to Text</span>
          <i class="fas fa-arrow-right" style="color: var(--primary-purple);"></i>
        </div>
        <div class="demo-option">
          <span class="demo-option-text">Text to Speech</span>
          <i class="fas fa-arrow-right" style="color: var(--primary-purple);"></i>
        </div>
      </div>
      <div class="demo-image">
        <img src="do we.png" alt="SignForDeaf Demo">
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-content">
      <div class="footer-column">
        <h3>HearMe</h3>
        <p> sign language solutions for improved accessibility and communication for deaf and hearing-impaired individuals worldwide.</p>
        <div class="social-links">
          <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
      
      <div class="footer-column">
        <h3>Solutions</h3>
        <ul class="footer-links">
          <li><a href="#">Web Sign Language Plugin</a></li>
          <li><a href="#">Video Sign Language Plugin</a></li>
          <li><a href="#">PDF Sign Language Plugin</a></li>
          <li><a href="#">Printed Material Accessibility</a></li>
          <li><a href="#">Double Sided Communication</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Menu</h3>
        <ul class="footer-links">
          <li><a href="about.php">About us</a></li>
          <li><a href="home.php">Home page</a></li>
          <li><a href="#">Feedback</a></li>
          <li><a href="#">contact us</a></li>
        </ul>
      </div>
    </div>
    
    <div class="copyright">
      &copy; 2025 HearMe. All rights reserved.
    </div>
  </footer>
<script src="user.js"></script>
</body>
</html>