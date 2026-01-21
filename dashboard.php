<?php
session_start();

if(!isset($_SESSION['user_name'])){
    header("Location: index.php");
    exit();
}

$username = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'] ?? '';
$userPhone = $_SESSION['user_phone'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>வாயலீஸ்வரர் ஆலயம், சித்தாத்தூர்</title>
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="dash.css">
</head>
<body>
<header class="header">

    <!-- LEFT SIDE -->
    <div class="header-left">

        <!-- MENU ICON -->
        <div class="menu-wrapper">
            <div class="menu-icon" id="menuToggle">&#9776;</div>

            <div class="menu-card" id="menuCard">
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <!-- LOGO + USER -->
        <div class="logo-area">
            <div class="logo-circle" id="logoBtn">
                <img src="assets/logo.png" alt="Logo">
            </div>
            <span class="username">
                Welcome, <?php echo htmlspecialchars($username); ?>
            </span>
        </div>

    </div>

    <!-- RIGHT SIDE NAV -->
    <nav class="nav">
        <a href="#demo1">HOME</a>
        <a href="#feedbackForm">ABOUT</a>
        <a href="#demo2">GALLERY</a>
        <a href="#demo3">CONTACT</a>

        <button type="button" class="call-btn" onclick="openTempleUserCard()">
            Temple User
        </button>
    </nav>

</header>


<section class="slider" id="demo1">
    
    
    <div class="slide">
        <img src="assets/images/slide1.png" alt="Slide 1">
        <div class="overlay"></div>
        <div class="content">
            <h1>முதற்கட்ட பணிகள்</h1>
            <p>திருக்கோவில் வளாகம் மற்றும் இட பராமரிப்பு</p>
           <a href="https://drive.google.com/drive/folders/1R3ToThHXBdetcbQSr1QcQ4crfbRzon8p" class="btn">View</a>

        </div>
        <div class="hover-text">திருக்கோவில் முன்னேற்றப் புகைப்படம்</div>
    </div>

    <div class="slide">
        <img src="assets/images/slide2.jpg" alt="Slide 2">
        <div class="overlay"></div>
        <div class="content">
            <h1>இரண்டாம் கட்டப் பணிகள்</h1>
            <p>கோவில் கட்டிடம் அமைத்தல்</p>
            <a href="https://drive.google.com/drive/folders/1R3ToThHXBdetcbQSr1QcQ4crfbRzon8p" class="btn">View</a>
        </div>
        <div class="hover-text">திருக்கோவில் முன்னேற்றப் புகைப்படம்</div>
    </div>

    <div class="slide">
        <img src="assets/images/slide3.jpg" alt="Slide 3">
        <div class="overlay"></div>
        <div class="content">
            <h1>திருக்கோவில் உற்சவ மூர்த்திகள்</h1>
            <p>ஹைம் பொன்னால் செய்யப்பட்ட உற்சவ மூர்த்தி சிலை</p>
            <a href="https://drive.google.com/drive/folders/1EowvMecgByekWSEGf_EdOd_si1Hr_OUF" class="btn">View</a>
        </div>
        <div class="hover-text">திருமேனி வடிவம்-வயலீஸ்வரர் </div>
    </div>

    <div class="slide">
        <img src="assets/images/slide4.png" alt="Slide 4">
        <div class="overlay"></div>
        <div class="content">
            <h1>திருக்கோவில் பிரதோஷ மூர்த்தி சிலை</h1>
            
            <a href="https://drive.google.com/drive/folders/1EowvMecgByekWSEGf_EdOd_si1Hr_OUF" class="btn">View</a>
        </div>
        <div class="hover-text">திருமேனி வடிவம்-வயலீஸ்வரர்</div>
    </div>

    <div class="slide">
        <img src="assets/images/slide5.png" alt="Slide 5">
        <div class="overlay"></div>
        <div class="content">
            <h1>திருக்கோவில் கைலாய வாத்தியம்</h1>
            <p>பஞ்சவாத்தியம் எனப்படும் சிவன் வாத்தியக் குழு</p>
            <button class="btn" tel="+918778491657">Contact Us</button>
        </div>
        <div class="hover-text"></div>
    </div>

    <div class="slide">
        <img src="assets/images/slide6.jpg" alt="Slide 6">
        <div class="overlay"></div>
        <div class="content">
            <h1>கோவில் நண்பர்கள்</h1>
            <p>திருவூடல் திருப்பணி திருவிழா குழுவினர்</p>
            <button class="btn" tel="8807179438">Contact Us</button>
        </div>
        <div class="hover-text">ஒற்றுமையே பலம் 💪</div>
    </div>

    <!-- Add remaining slides similarly -->

    <div class="dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>
</section>

<!-- ================= FEATURE SECTION ================= -->
<section class="feature-section" id="demo2">

    <!-- BIG OUTER CARD -->
    <div class="feature-wrapper" >

        <h2 class="feature-title">திருவூடல் திருவிழா நினைவுகள்</h2>

        <!-- GRID -->
        <div class="feature-grid">

            <a href="https://drive.google.com/drive/folders/1Uw1_y7-K-LdqjoOOat8L4Ttro__GdsLN" class="feature-card">
                <img src="assets/images/gallery1.jpg" alt="">
                <div class="feature-overlay">
                    <h3>1 ஆம் ஆண்டு</h3>
                    <p>திருவூடல் திருவிழா</p>
                    <span class="feature-btn">Click Here</span>
                </div>
            </a>

            <a href="https://drive.google.com/drive/folders/19kvvtHXGJkiGQ9-uHJlq9gczUqiuFQcC" class="feature-card">
                <img src="assets/images/gallery2.jpg" alt="">
                <div class="feature-overlay">
                    <h3>2 ஆம் ஆண்டு</h3>
                    <p>திருவூடல் திருவிழா</p>
                    <span class="feature-btn">Click Here</span>
                </div>
            </a>

            <a href="https://drive.google.com/drive/folders/1OtJ6VYBLn_US0jbYHKLEc7o8OzHYnWql" class="feature-card">
                <img src="assets/images/gallery3.jpg" alt="">
                <div class="feature-overlay">
                    <h3>3 ஆம் ஆண்டு</h3>
                    <p>திருவூடல் திருவிழா</p>
                    <span class="feature-btn">Click Here</span>
                </div>
            </a>

            <a href="https://drive.google.com/drive/folders/1dn43YUn_KRWh15BL54AthGjICcsiPA2R" class="feature-card">
                <img src="assets/images/gallery4.jpg" alt="">
                <div class="feature-overlay">
                    <h3>4 ஆம் ஆண்டு</h3>
                    <p>திருவூடல் திருவிழா</p>
                    <span class="feature-btn">Click Here</span>
                </div>
            </a>

            <a href="https://drive.google.com/drive/folders/1VP1dwBqonh6RzS7u9OkRqMFdzw20MHvK" class="feature-card">
                <img src="assets/images/gallery5.jpg" alt="">
                <div class="feature-overlay">
                    <h3>5 ஆம் ஆண்டு</h3>
                    <p>திருவூடல் திருவிழா</p>
                    <span class="feature-btn">Click Here</span>
                </div>
            </a>

            <!-- 🔥 Add more cards anytime -->
        </div>
        <div class="feature-more-wrap">
    <a href="https://drive.google.com/drive/folders/1OyBmWkjuZyhhp6QTGyrixc2vZcHKuoyX"
       target="_blank"
       class="feature-more-btn">
       Show More
    </a>
</div>

    </div>
</section>

<section class="contact-cover" id="demo3">

    <div class="contact-wrapper">

        <!-- ================= LEFT : CONTACT INFO ================= -->
        <div class="contact-info">

            <h1>Contact Us</h1>

            <div class="info-block">
                <i class="fa-solid fa-user-tie"></i>
                <div>
                    <span class="label">Temple Name</span>
                    <p>
                        ஸ்ரீ அறிவுடைநாயகி உடனுறை<br>
                        ஸ்ரீ வயலீஸ்வரர் திருக்கோயில்
                    </p>
                </div>
            </div>

            <div class="info-block">
                <i class="fa-solid fa-phone"></i>
                <div>
                    <span class="label">Phone</span>
                    <p>
                        <a href="tel:+917502257577" class="phone-link">
                            7502257577
                        </a>
                    </p>
                </div>
            </div>

            <div class="info-block">
                <i class="fa-solid fa-envelope"></i>
                <div>
                    <span class="label">Email</span>
                    <p>
                        <a href="mailto:sriarivudainaayaghi_vayaleeshwarar@gmail.com">
                            sriarivudainaayaghi_vayaleeshwarar@gmail.com
                        </a>
                    </p>
                </div>
            </div>

            <div class="info-block">
                <i class="fa-solid fa-location-dot"></i>
                <div>
                    <span class="label">Location</span>
                    <p>Sithathur – 605701</p>
                </div>
            </div>

        </div>

        <!-- ================= RIGHT : MAP ================= -->
        <div class="contact-map">

            <iframe
                src="https://www.google.com/maps?q=Sithathur%20605701&z=17&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <a
                href="https://www.google.com/maps/place/Sithathur/"
                target="_blank"
                class="direction-btn">
                <i class="fa-solid fa-location-arrow"></i>
                Get Directions
            </a>

        </div>

    </div>

</section>


<section class="feedback-section" id="feedback">
  <div class="feedback-wrapper">

    <!-- LEFT CONTENT -->
    <div class="feedback-left">
      <h2>Feedback</h2>
      <p>
        உங்கள் கருத்துகள் எங்களுக்கு மிக முக்கியம் 🙏 <br>
        தயவு செய்து கீழே உள்ள form-ஐ நிரப்புங்கள்.
      </p>

      <div class="feedback-logo">
        <img src="assets/images/logo2.jpeg" alt="Sri Vayaleeshwarar Temple Logo">
      </div>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="feedback-right">

      <!-- FORM -->
      <form id="feedbackForm" class="feedback-form">

        <input type="text" name="name" placeholder="Your Name" required>

        <input
          type="email"
          name="email"
          value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>"
          readonly
        >

        <input
          type="tel"
          name="phone"
          value="<?= htmlspecialchars($_SESSION['user_phone'] ?? '') ?>"
          readonly
        >

        <textarea name="message" placeholder="Your Message" required></textarea>

        <!-- REVIEW / RATING -->
        <div class="review-group">
          <label>Rating</label>
          <div class="stars">
            <input type="radio" name="review" id="star5" value="5" required>
            <label for="star5">★</label>

            <input type="radio" name="review" id="star4" value="4">
            <label for="star4">★</label>

            <input type="radio" name="review" id="star3" value="3">
            <label for="star3">★</label>

            <input type="radio" name="review" id="star2" value="2">
            <label for="star2">★</label>

            <input type="radio" name="review" id="star1" value="1">
            <label for="star1">★</label>
          </div>
        </div>

        <button type="submit">Send Feedback</button>
      </form>

      <!-- SUCCESS MESSAGE -->
      <div id="successMsg" class="success-box"></div>

    </div>
  </div>
</section>


<!-- LOGO MODAL -->
<div class="logo-modal" id="logoModal">
    <div class="logo-card">
        <img src="assets/logo.png" alt="Logo Large">
    </div>
</div>





<!-- Temple User Modal -->
<div id="tuOverlayBox" class="tu-overlay-box">

    <div class="tu-login-card">

        <!-- Close -->
        <span class="tu-close-btn" onclick="closeTempleUserCard()">×</span>

        <!-- Logo -->
        <div class="tu-logo-wrapper">
            <img src="assets/logo.png" alt="Temple Logo">
        </div>

        <!-- Title -->
        <h2 class="tu-title">Temple User Login</h2>

        <!-- Form -->
        <form action="temple_login.php" method="post">

            <input type="text" name="phone" class="tu-input" placeholder="Mobile Number" required>

           <div class="tu-password-wrap">
            <input
                type="password"
                name="password"
                id="tuPasswordInput"
                class="tu-input"
                placeholder="Password"
                required
            >

    <span class="tu-eye-btn" onclick="toggleTemplePassword()">
        👁️
    </span>
</div>


            <input type="hidden" name="device_id" id="tuDeviceId">

            <button type="submit" class="tu-login-btn">Login</button>

        </form>
    </div>
</div>

<button class="global-back-btn" onclick="location.href='index.php'">⬅ Back</button>

<!-- ================= MUSIC PLAYER ================= -->

<!-- 1️⃣ Hidden music iframe -->
<iframe
  id="musicFrame"
  src="music.html"
  allow="autoplay"
  style="width:0;height:0;border:0;opacity:0;pointer-events:none">
</iframe>

<!-- 2️⃣ Music control buttons -->
<div class="music-controls">
  <button id="muteToggle">🔊</button>
  <button id="playPause">▶️</button>
</div>

<!-- 3️⃣ Music control JS (MUST BE LAST) -->
<script src="assets/js/music-controls.js"></script>



<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>