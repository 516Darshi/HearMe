<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['user_name'])){
   header('location:login_form.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>user page</title>

</head>
<body>
   



</body>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HearMe</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
  <link rel="stylesheet" href="user.css">
  <style>
  .logo-img {
  height: 25.8px;       /* Increase height */
  width: auto;        /* Maintain aspect ratio */
  object-fit: contain;
  filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.2)); /* subtle shadow for pop */
  margin-right: 10px; /* spacing between image and text */
  vertical-align: middle;
}
</style>
</head>
<body>


<div class="navdiv" style="width: 100%;  padding: 20px 0; display: flex; justify-content: center; align-items: center;">
   <div class="logo">
      <h1 style="margin: 0; font-size: 28px;">
         Welcome <span style="color: #ff4081;"><?php echo $_SESSION['user_name']; ?></span>
      </h1>
   </div>
</div>

  <nav class="navbar">
  <a href="#" class="logo">
  <img src="logo1.png" alt="HearMe Logo" class="logo-img" />
  <span>HearMe</span>
</a>

    
    <ul class="nav-links">
      <li><a href="home.php" class="active">Home</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="pricing1.php">Pricing</a></li>
      <li><a href="ContactSection.php">Contact Us</a></li>
      <li><a href="feedback.php">Feedback</a></li>
    </ul>
    
    <div class="auth-buttons">
      <a href="home.php" class="btn btn-primary">Logout</a>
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
          <a href="signtotext.php"><span class="demo-option-text">Sign to Text</span></a>
          <i class="fas fa-arrow-right" style="color: var(--primary-purple);"></i>
        </div>
        <div class="demo-option">
         <a href="speechtotext.php"> <span class="demo-option-text">Speech to Text</span></a>
          <i class="fas fa-arrow-right" style="color: var(--primary-purple);"></i>
        </div>
        <div class="demo-option">
         <a href="texttospeech.php"> <span class="demo-option-text">Text to Speech</span></a>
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
          <li><a href="feedback.php">Feedback</a></li>
          <li><a href="ContactSection.php">contact us</a></li>
        </ul>
      </div>
    </div>
    

  </footer>
<script src="user.js"></script>
</body>
</html>