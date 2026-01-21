<?php
session_start();

/* ===============================
   LOGIN CHECK
================================ */
if (!isset($_SESSION['temple_user'])) {
    header("Location: index.php");
    exit;
}

/* ===============================
   USER SESSION DATA
================================
   IMPORTANT:
   These will be used later for:
   - Year access check
   - OTP sending
*/
$userName  = $_SESSION['temple_user'];          // phone or username
$userPhone = $_SESSION['temple_user_phone'] ?? '';
$userEmail = $_SESSION['temple_user_email'] ?? '';


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Temple Dashboard</title>

<link rel="stylesheet" href="css/temple_dashboard.css">
</head>
<body>

<!-- ===============================
     NAVBAR
================================ -->
<header class="td-navbar">
    <!-- LEFT: LOGO + KOVIL NAME -->
    <div class="td-left">
        <img src="assets/logo.png"
             class="site-logo"
             onclick="openLogoModal()">

        <div class="td-kovil-name">
            ஸ்ரீ வயலீஸ்வரர் திருக்கோவில்
        </div>
    </div>

    <!-- RIGHT: WELCOME USER -->
    <div class="td-user-info">
        <div class="td-welcome">
            Welcome,
            <span class="td-username">
                <?= htmlspecialchars($_SESSION['temple_username'] ?? $userName) ?>
            </span>
        </div>

        <!-- USER TABLE / LOGOUT -->
        <button class="td-header-btn" onclick="location.href='user_table_home.php'">
            User Table
        </button>
    </div>
</header>

<!-- ===============================
     MAIN CONTENT
================================ -->
<main class="td-container">

    <!-- HEADING -->
    <div class="td-heading-card">
        <h1 class="td-heading">
            ஸ்ரீ அறிவுடைநாயகி உடனுறை ஸ்ரீ வயலீஸ்வரர் திருக்கோவில்
        </h1>
    </div>

    <!-- ===============================
         IMAGE CARD SECTION
    ================================ -->
    <section class="td-image-card-section">

        <!-- ===============================
             CARD 2025
        ================================ -->
        <div class="td-card">
            <div class="td-card-image">
                <img src="assets/images/gallery5.jpg" alt="2025">
            </div>

            <div class="td-card-content">
                <h3>5 ஆம் ஆண்டு – 2025</h3>
                <p>திருவூடல் திருவிழா வரிப்பணம் பட்டியல்</p>
            </div>

            <button class="td-card-btn"
                onclick="location.href='common_dashboard.php?year=2025'">
                Open
            </button>
        </div>

        <!-- ===============================
             CARD 2026
        ================================ -->
        <div class="td-card">
            <div class="td-card-image">
                <img src="assets/images/logo2.jpeg" alt="2026">
            </div>

            <div class="td-card-content">
                <h3>6 ஆம் ஆண்டு – 2026</h3>
                <p>திருவூடல் திருவிழா வரிப்பணம் பட்டியல்</p>
            </div>

            <button class="td-card-btn"
                onclick="location.href='common_dashboard.php?year=2026'">
                Open
            </button>
        </div>

        <!-- ===============================
             CARD 2027
        ================================ -->
        <div class="td-card">
            <div class="td-card-image">
                <img src="assets/images/upcoming.jpg" alt="2027">
            </div>

            <div class="td-card-content">
                <h3>Upcoming Year – 2027</h3>
                <p>திருவூடல் திருவிழா வரிப்பணம் பட்டியல்</p>
            </div>

            <button class="td-card-btn"
                onclick="location.href='common_dashboard.php?year=2027'">
                Open
            </button>
        </div>

    </section>

</main>

<!-- ===============================
     LOGO POPUP
================================ -->
<div id="logoModal" class="logo-modal">
    <div class="logo-modal-content">
        <img src="assets/logo.png" alt="Temple Logo">
    </div>
</div>



<button class="global-back-btn"
        onclick="window.location.href='dashboard.php'">
    ⬅ Back
</button>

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

<!-- ===============================
     GLOBAL JS VARIABLES
     (Used by OTP & Access Logic)
================================ -->
<script>
    const LOGGED_USER_PHONE = "<?= htmlspecialchars($userPhone) ?>";
    const LOGGED_USER_EMAIL = "<?= htmlspecialchars($userEmail) ?>";
</script>

<script src="js/temple.js"></script>
</body>
</html>
