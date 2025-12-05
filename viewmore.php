<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="author" content="Alex Kihara" />
    <meta name="description" content="This is my Portfolio" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="cascading/viewmore.css" />
    <script src="JS/main.js" defer></script>
    <link rel="icon" href="img/WEBSY OFFICIAL LOGO..png" />
    <title>Contact | Alex Kihara</title>
  </head>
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
 <main class="viewmore2">

        <a href="https://wa.me/254737074160?text=Hello%20Alex%2C%20I%20came%20across%20your%20portfolio!" target="_blank"> <img src="img/LOGO WHATSAPP.png" alt="WhatsApp logo" class="WHATSAPP"></a>
        
        <section class="politics">
            <h1 class="c">Latest Graphic Design Gallery</h1>
            <section>
                <img src="img/Political posters/1744623198254.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/ARAP JIPCHO.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/BULL.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/IAN KOMBO.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/KANGARI WARD-01-01.png" alt="political poster" class="pics">
                <img src="img/Political posters/KARIUKI - Copy.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/KIANJOKOMA - Copy.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/KIGUMO.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/MAKO.jpg" alt="political poster" class="pics">
                <img src="img/Political posters/SHADRACK JAMES - Copy.jpg" alt="political poster" class="pics">
                <img src="img/MADARAKA POSTERS/2027-01.png" alt="madaraka poster" class="pics">
                <img src="img/MADARAKA POSTERS/ARAP JIPCHO-01.png" alt="madaraka poster" class="pics">
                <img src="img/MADARAKA POSTERS/CIZ 1-01.png" alt="madaraka poster" class="pics">
                <img src="img/MADARAKA POSTERS/CIZ-01.png" alt="madaraka poster" class="pics">
                <img src="img/MADARAKA POSTERS/GEOFF-01.png" alt="madaraka poster" class="pics">
                <img src="img/MADARAKA POSTERS/RUSSEL 1-01.png" alt="madaraka poster" class="pics">
                <img src="img/MADARAKA POSTERS/Screenshot 2025-08-11 144510.png" alt="madaraka poster" class="pics"> 
                <img src="img/MADARAKA POSTERS/WAKARURA WA NYUTU-01.png" alt="madaraka poster" class="pics">
                <img src="img/VALENTINES/ALICIA.jpg" alt="valentines poster" class="pics">
                <img src="img/VALENTINES/VALENTINES KIHARA(1).jpg" alt="madaraka poster" class="pics">
                <img src="img/church design/PASTOR JOSHUA.jpg" alt="church poster" class="pics">
                <img src="img/church design/NCGK-01.png" alt="a logo" class="pics">
                <img src="img/EASTER POSTERS/1744925515915.jpg" alt="EASTER poster" class="pics">
                <img src="img/EASTER POSTERS/EASTER.jpg" alt="EASTER poster" class="pics">
                <img src="img/EASTER POSTERS/GOVERNOR GEOFF.jpg" alt="EASTER poster" class="pics">
                <img src="img/EASTER POSTERS/KAKUZI.jpg" alt="EASTER poster" class="pics">
                <img src="img/business designs/Screenshot 2025-08-11 152513.png" alt="church poster" class="pics">
                <img src="img/business designs/Screenshot 2025-08-11 152830.png" alt="a logo"  class="pics">
                <img src="img/School designs/SCH.png" alt="church poster" class="pics">
                <img src="img/School designs/Screenshot 2025-08-11 161535.png" alt="a logo" class="pics">
            </section>
        </section>
    </main>
    <script>
  const pics = document.querySelectorAll('.pics');

  function showPicsOnScroll() {
    const triggerBottom = window.innerHeight * 0.85; // when 85% of the viewport
    pics.forEach(pic => {
      const picTop = pic.getBoundingClientRect().top;
      if(picTop < triggerBottom) {
        pic.classList.add('show');
      } else {
        pic.classList.remove('show');
      }
    });
  }

  window.addEventListener('scroll', showPicsOnScroll);
  window.addEventListener('load', showPicsOnScroll); // trigger on page load
</script>
<!-- the footer section -->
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
        <li><a href="mailto:kihara.alex.dev@gmail.com" target="_blank">kihara.alex.dev@gmail.com</a></li>
      </ul>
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

  </body>
</html>
