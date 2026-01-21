<?php
session_start();

if (!isset($_SESSION['temple_username'])) {
    header("Location: index.php"); // login page
    exit;
}

$username = $_SESSION['temple_username'];
?>


<!DOCTYPE html>
<html lang="ta">
<head>
<meta charset="UTF-8">
<title>User Tables</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/user-table-home.css">
</head>
<body>

<!-- ================= NAV BAR ================= -->
<div class="top-bar">
  <div class="td-left">
        <img src="assets/logo.png"
             class="site-logo"
             onclick="openLogoModal()">

        <div class="td-kovil-name">
            ஸ்ரீ வயலீஸ்வரர் திருக்கோவில்
        </div>
    </div>

 <div class="right">
Welcome, <strong><?= htmlspecialchars($username) ?></strong>
</div>

</div>

<!-- ================= PAGE TITLE ================= -->
<h1 class="page-title">
  பயனர் தகவல் மேலாண்மை
</h1>

<!-- ================= CARDS ================= -->
<div class="card-container">

  <!-- CARD 1 -->
  <div class="info-card">
    <img src="assets/images/user_details.jpg">
    <h3>User Detail Table</h3>
    <p>ஆண்டு வாரியாக பயனர் விவரங்கள்</p>
    <a href="user_details.php?type=user_details.php" class="open-btn">Open</a>
  
</button>

  </div>

  <!-- CARD 2 -->
  <div class="info-card">
    <img src="assets/images/feedback.jpg">
    <h3>User Feedback Table</h3>
    <p>பயனர் கருத்துகள் மற்றும் மதிப்பீடு</p>
    <a href="user_details.php?table=feedback" class="open-btn">Open</a>
  </div>

  <!-- CARD 3 -->
  <div class="info-card">
    <img src="assets/images/admin.jpg">
    <h3>Admin Table</h3>
    <p>நிர்வாக செயல்பாடுகள் (ஆண்டு)</p>
    <a href="user_details.php?table=year_manage_access" class="open-btn">Open</a>
  </div>

</div>

<div id="logoModal" class="logo-modal">
    <div class="logo-modal-content">
        <img src="assets/logo.png" alt="Temple Logo">
    </div>
</div>

<button class="global-back-btn"
        onclick="window.location.href='temple_dashboard.php'">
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
<script>
  /* ======================================================
   LOGO MODAL
====================================================== */
function openLogoModal() {
    const modal = document.getElementById("logoModal");
    if (modal) modal.style.display = "flex";
}

document.getElementById("logoModal")?.addEventListener("click", e => {
    if (e.target.id === "logoModal") e.target.style.display = "none";
});
</script>

</body>
</html>
