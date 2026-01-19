<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us Form</title>
  <style>
   body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg,rgb(230, 161, 253), #8ec5fc); /* Light purple gradient base */
  background-size: cover;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  animation: backgroundFade 20s ease-in-out infinite;
}

/* Background animation */
@keyframes backgroundFade {
  0%, 100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

/* Layer with animated image blend */
body::before {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: url('image8.jpeg') no-repeat center center / cover;
  opacity: 0.4;
  animation: fadeInImage 10s ease-in-out forwards;
  z-index: 0;
}

@keyframes fadeInImage {
  from { opacity: 0; transform: scale(1.05); }
  to { opacity: 0.4; transform: scale(1); }
}

.container {
  position: relative;
  z-index: 2;
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 16px;
  padding: 30px;
  width: 90%;
  max-width: 450px;
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
  animation: slideIn 1s ease-out;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

@keyframes slideIn {
  0% {
    opacity: 0;
    transform: scale(0.9) translateY(40px);
  }
  100% {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}

h2 {
  text-align: center;
  color: #fff;
  margin-bottom: 20px;
  text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
}

input, textarea {
  width: 95%;
  padding: 12px;
  margin-top: 10px;
  margin-bottom: 20px;
  border: 1px solid rgba(255, 255, 255, 0.4);
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.2);
  color: #fff;
  font-size: 16px;
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
  outline: none;
}

input::placeholder,
textarea::placeholder {
  color: rgb(255, 255, 255);
}

button {
  width: 100%;
  padding: 12px;
  background: linear-gradient(45deg, #5f0a87, #a4508b);
  border: none;
  color: #fff;
  font-size: 16px;
  border-radius: 8px;
  cursor: pointer;
  transition: transform 0.3s ease, background 0.3s ease;
}

button:hover {
  background: linear-gradient(45deg, #a4508b, #5f0a87);
  transform: scale(1.05);
}

@media (max-width: 500px) {
  .container {
    padding: 20px;
  }
}

  </style>
</head>
<body>
  <div class="container">
    <h2>Get In Touch</h2>
    <form id="contactForm" action="https://formsubmit.co/snehadixit248@gmail.com" method="post">
      <input type="text" id="name" name="name" placeholder="Full Name" required />
      <input type="email" id="email" name="email" placeholder="Email Address" required />
      <textarea id="message" rows="5" placeholder="Your Message" required></textarea>
	  <input type="hidden"  name="_captcha" value="false" />
      <button type="submit">Send Message</button>
	  
    </form>
  </div>

  
  
</body>
</html>
