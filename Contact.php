<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Contact Us - GENZ CONNECT</title>

    <style>
      *{
        margin:0;
        padding:0;
        box-sizing:border-box;
      }

      body{
            font-family: Arial,  sans-serif;
            line-height: 1.6;
            min-height: 100vh;
            background-color: #E8E8E8; /* Matched to Home Page */
      }

      .hero1{
        background-color: lightgray;
        padding: 80px 20px 60px;
        text-align: center;
        position: relative;
        overflow: hidden;
      }

      .hero1-content{
        position: relative;
        max-width: 700px;
        margin: 0 auto;
      }
      
      .hero1 h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
      }

      .container{
        max-width: 1200px;
        margin: -40px auto 60px;
        padding: 0 20px;
        position: relative;
        z-index: 10;
      }

      .contact-wrapper{
        display: grid;
        grid-template-columns: 1fr 1.2fr; /* Info | Form */
        gap: 0;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        overflow: hidden;
      }

      /* Left Side: Contact Info */
      .contact-info-section{
        background: linear-gradient(135deg, #1a1a1a 0%, #333 100%);
        padding: 50px;
        color: white;
      }

      .contact-info-section h2 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: white;
      }

      .contact-info-section p {
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.8;
            color: #ccc;
      }
      
      .contact-method {
            margin-bottom: 20px;
            padding: 20px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
      }

      .contact-method:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
      }

      .contact-method-icon {
            font-size: 1.5rem;
      }
      
      .contact-method-details h3 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: white;
      }

      .contact-method-details a {
            color: #bdc3c7;
            text-decoration: none;
            font-size: 0.95rem;
      }

      .contact-method-details a:hover {
            color: white;
            text-decoration: underline;
      }

      /* Right Side: Contact Form */
      .contact-form-section {
          padding: 50px;
          background: white;
      }
      
      .contact-form-section h2 {
          font-size: 2rem;
          margin-bottom: 30px;
          color: #333;
      }
      
      .form-group {
          margin-bottom: 20px;
      }
      
      .form-group label {
          display: block;
          margin-bottom: 8px;
          font-weight: 500;
          color: #555;
      }
      
      .form-control {
          width: 100%;
          padding: 12px 15px;
          border: 1px solid #ddd;
          border-radius: 8px;
          font-size: 1rem;
          transition: border-color 0.3s;
          font-family: inherit;
      }
      
      .form-control:focus {
          outline: none;
          border-color: black;
      }
      
      textarea.form-control {
          resize: vertical;
          min-height: 120px;
      }
      
      .btn-submit {
          background-color: black;
          color: white;
          border: none;
          padding: 15px 35px;
          font-size: 1rem;
          font-weight: 600;
          border-radius: 8px;
          cursor: pointer;
          transition: transform 0.2s, opacity 0.2s;
          width: 100%;
      }
      
      .btn-submit:hover {
          opacity: 0.9;
          transform: translateY(-2px);
      }

      @media (max-width: 900px) {
          .contact-wrapper {
              grid-template-columns: 1fr;
          }
          .contact-info-section, .contact-form-section {
              padding: 40px 30px;
          }
      }
    </style>
</head>

<body style="background-color: #E8E8E8;">

<header class="site-header">
  <div class="brand">
    <img src="assets/images/students.jpg" alt="Genzee Connect logo" class="brand-logo">
    <span class="brand-name">GENZ CONNECT</span>
  </div>

  <nav class="site-nav" aria-label="Primary">
    <ul class="nav-list">
      <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
      <li class="nav-item"><a href="About.php" class="nav-link">About</a></li>
      <li class="nav-item"><a href="Contact.php" class="nav-link" style="text-decoration: underline;">Contact</a></li>
    </ul>
  </nav>
</header>

  <div class="hero1">
    <div class="hero1-content">
      <h1>Get in Touch</h1>
      <p>We are here to help you succeed. Reach out to us anytime.</p>
    </div>
  </div>


  <div class="container">
    <div class="contact-wrapper">
      <!-- Left Side: Info -->
      <div class="contact-info-section">
        <h2>Let's Connect</h2>
        <p>Whether you have a question about our platform, need support, or want to partner with us, our team is ready to answer all your questions.</p>

        <div class="contact-method">
            <span class="contact-method-icon">📧</span>
            <div class="contact-method-details">
                <h3>Email Us</h3>
                <a href="mailto:giftphuti459@gmail.com">giftphuti459@gmail.com</a>
            </div>
        </div>

        <div class="contact-method">
            <span class="contact-method-icon">📞</span>
            <div class="contact-method-details">
                <h3>Call Us</h3>
                <a href="tel:0812741278">081 274 1278</a>
                <p style="font-size: 0.85rem; margin: 5px 0 0 0; opacity: 0.7; color: #bbb;">Mon-Fri, 9AM-6PM</p>
            </div>
        </div>
      </div>

      <!-- Right Side: Form -->
      <div class="contact-form-section">
          <h2>Send a Message</h2>
          <form action="/submit-contact" method="POST"> <!-- Placeholder action -->
              <div class="form-group">
                  <label for="name">Your Name</label>
                  <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required>
              </div>
              
              <div class="form-group">
                  <label for="email">Email Address</label>
                  <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required>
              </div>
              
              <div class="form-group">
                  <label for="subject">Subject</label>
                  <input type="text" id="subject" name="subject" class="form-control" placeholder="How can we help?" required>
              </div>
              
              <div class="form-group">
                  <label for="message">Message</label>
                  <textarea id="message" name="message" class="form-control" placeholder="Tell us more..." required></textarea>
              </div>
              
              <button type="submit" class="btn-submit">Send Message</button>
          </form>
      </div>

    </div>
  </div>

  <footer style="background-color: lightgray; ; border-radius:5px; color:#ecfof1; padding:40px 20px 0; font-family:sans-serif">
  <div class="footer-container">
    <div class="footer-col branding-col">
    <h3 class="footer-logo">GENZ CONNECT</h3>
    <p>The platform build for the future of education and career success.</p>
    <div class="social-links">
      <a href="#" aria-label="LinkedIn"><i class="fab fa-Linkedin"></i></a>
      <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
    </div>
    </div>
    <div class="footer-col">
      <h4>Platform</h4>
      <ul>
        <li>
          <a href="#">Find Tutors</a>
        </li>
        <li>
          <a href="#">Career Opportunities</a>
        </li>
        <li>
          <a href="#">Workshops</a>
        </li>
      </ul>

    </div>

    <div class="footer-col">
  <h4>
    Company & Support
  </h4>
  <ul>
    <li><a href="About.php">About Us</a></li>
    <li><a href="Contact.php">Contact Us</a></li>
  </ul>
    </div>

    <div class="footer-col">
  <h4>
    Policies
  </h4>
  <ul>
    <li><a href="#">Privacy Policy</a></li>
    <li><a href="#">Terms of Service</a></li>
    <li><a href="#">Cookie Policy</a></li>
  </ul>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 GENZ CONNECT Inc. All right reserved.</p>
  </div>

  </footer>

</body>
</html>