<?php
// Initialize the variable for messages
$formMessage = "";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. CONNECT TO DATABASE
    $connection = new mysqli("localhost", "root", "", "portfolio");

    if ($connection->connect_error) {
        $formMessage = "<span style='color:red;'>Connection failed: " . $connection->connect_error . "</span>";
    } else {

        // 2. GET VALUES
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $subject = trim($_POST['subject']);
        $message = trim($_POST['message']);

        // Server-side validation
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $formMessage = "<span style='color:red;'>All fields are required!</span>";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $formMessage = "<span style='color:red;'>Enter a valid email address.</span>";
        } else {
            // 3. PREPARE AND EXECUTE INSERT (Safer)
            $stmt = $connection->prepare("INSERT INTO contact_messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $subject, $message);

            if ($stmt->execute()) {
                $formMessage = "<span style='color:green;'>Message Sent Successfully! 🎉</span>";
            } else {
                $formMessage = "<span style='color:red;'>Error: " . $stmt->error . "</span>";
            }

            $stmt->close();
        }

        $connection->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="author" content="Alex Kihara" />
    <meta name="description" content="This is my Portfolio" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="cascading/contact.css" />
    <script src="JS/main.js" defer></script>
    <link rel="icon" href="img/WEBSY OFFICIAL LOGO..png" />
    <title>Contact | Alex Kihara</title>
  </head>
  <style>
        .error { color: red; font-size: 13px; margin-top: 5px; display: block; }
        #formMessage { margin-top: 15px; font-weight: bold; }
    </style>
  <body>
    <!-- the header section -->
    <header class="header">
  <nav class="nav">
    <div class="nav-left">
      <img src="img/PORTFOLIO LOGO.png" alt="Websy Logo" class="logo" />
    </div>

    <ul class="nav-links">
      <li><a href="index.php" class="nav-link">Home</a></li>
      <li><a href="about.php" class="nav-link">About</a></li>
      <li><a href="skills.php" class="nav-link">Skills</a></li>
      <li><a href="contact.php" class="nav-link">Contact</a></li>
    </ul>

    <!-- Mobile Hamburger -->
    <div class="nav-icons">
      <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </nav>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <ul>
      <li><a href="index.php" class="nav-link">Home</a></li>
      <li><a href="about.php" class="nav-link">About</a></li>
      <li><a href="skills.php" class="nav-link">Skills</a></li>
      <li><a href="contact.php" class="nav-link">Contact</a></li>
    </ul>
  </div>
</header>
<!-- main section -->
 <main class="contact-main">
    <section class="contact-header">
        <h1 class="contact-title">Get in Touch</h1>
        <p class="contact-subtitle">Feel free to reach out for inquiries, projects, or collaboration.</p>
    </section>

    <section class="contact-section">
        <form class="contact-form" action="contact.php" method="POST" id="contactForm">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name">
            <span class="error" id="nameError"></span>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email">
            <span class="error" id="emailError"></span>

            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="What is your message about?">
            <span class="error" id="subjectError"></span>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" placeholder="Type your message here..."></textarea>
            <span class="error" id="messageError"></span>

            <button type="submit" class="contact-btn">Send Message</button>

            <div id="formMessage"><?php echo $formMessage; ?></div>
        </form>
    </section>
</main>

<!-- the footer styling -->
<footer>
  <div class="footer-container">
    <!-- About Section -->
    <div class="footer-column">
      <p class="footer-title"><strong>About Kihara Alex</strong></p>
      <p class="footer-text">
        Kihara Alex is an aspiring Web Developer and IT Technician passionate about creating modern, user-friendly digital experiences. My expertise spans web design, graphic design, and web applications. I enjoy blending creativity with technology to solve problems and deliver results.
      </p>
      <p class="footer-text" style="color: #ffee00;">
        When I'm not coding, I’m exploring new tech or sketching design ideas.
      </p>
    </div>

    <!-- Socials Section -->
    <div class="footer-column">
      <p class="footer-title"><strong>Socials</strong></p>
      <ul class="footer-links">
        <li><a href="https://www.facebook.com/profile.php?id=61557110640138" target="_blank">Facebook</a></li>
        <li><a href="https://www.tiktok.com/en/" target="_blank">TikTok</a></li>
        <li><a href="https://www.instagram.com/" target="_blank">Instagram</a></li>
        <li><a href="https://www.linkedin.com/" target="_blank">LinkedIn</a></li>
        <li><a href="https://wa.me/254737074160?text=Hello%20Alex%2C%20I%20came%20across%20your%20portfolio!" target="_blank">WhatsApp</a></li>
        <li><a href="mailto:kihara.alex.dev@gmail.com" target="_blank">kihara.alex.dev@gmail.com</a></li>      </ul>
    </div>

    <!-- Quick Links Section -->
    <div class="footer-column">
      <p class="footer-title"><strong>Quick Links</strong></p>
      <ul class="footer-links">
      <li><a href="viewmore.php">Latest Graphic Designs</a></li>      </ul>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="footer-bottom">
    <p class="privacies">
      <a href="privacy.php">Privacy Policy</a> |
      <a href="terms.php">Terms & Conditions</a> |
      <a href="about.php">About Kihara Alex</a>
    </p>
    <p class="copy">&copy; <time datetime="2025">2025</time> Kihara Alex. All rights reserved.</p>
  </div>
</footer>
<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    let valid = true;

    // Get input values
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const message = document.getElementById("message").value.trim();

    // Clear previous errors
    document.getElementById("nameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    document.getElementById("subjectError").textContent = "";
    document.getElementById("messageError").textContent = "";

    // Validate Full Name
    if (name === "") {
        document.getElementById("nameError").textContent = "The Full Name field is required.";
        valid = false;
    }

    // Validate Email
    if (email === "") {
        document.getElementById("emailError").textContent = "The Email field is required.";
        valid = false;
    } else {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            document.getElementById("emailError").textContent = "Enter a valid email address.";
            valid = false;
        }
    }

    // Validate Subject
    if (subject === "") {
        document.getElementById("subjectError").textContent = "The Subject field is required.";
        valid = false;
    }

    // Validate Message
    if (message === "") {
        document.getElementById("messageError").textContent = "The Message field is required.";
        valid = false;
    }

    if (!valid) e.preventDefault();
});
</script>

  </body>
</html>
