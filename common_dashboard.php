<?php
session_start();
include "config/accounts_db.php";

/* ======================================================
   TIMEZONE
====================================================== */
date_default_timezone_set('Asia/Kolkata');

/* ======================================================
   LOAD LATEST UPDATE
====================================================== */
$latestFile = __DIR__ . '/config/latest_update.php';

$latest = [
    'user' => 'N/A',
    'action' => 'No activity yet',
    'time' => '-'
];

if (file_exists($latestFile)) {
    $data = include $latestFile;

    if (is_array($data)) {
        $latest = array_merge($latest, $data);
    }
}



$year = intval($_GET['year'] ?? 2026);



function createYearTables($conn, $year){

    $tables = [
        "varavu_$year",
        "makkal_$year",
        "selavu_$year"
    ];

    foreach ($tables as $table) {
        mysqli_query($conn, "
            CREATE TABLE IF NOT EXISTS `$table` (
                Si_No INT AUTO_INCREMENT PRIMARY KEY,
                Name VARCHAR(100),
                Date DATE,
                Amount DECIMAL(10,2)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    // Buyer table
    $buyer_table = "last_year_buyer_$year";
    mysqli_query($conn, "
        CREATE TABLE IF NOT EXISTS `$buyer_table` (
            Si_No INT AUTO_INCREMENT PRIMARY KEY,
            Name VARCHAR(100),
            Amount DECIMAL(10,2),
            Interest DECIMAL(5,2),
            Total_Amount DECIMAL(10,2),
            Return_Amount DECIMAL(10,2),
            Pending_Amount DECIMAL(10,2),
            Buy_Date DATE,
            Status ENUM('Pending','Completed') DEFAULT 'Pending'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Final summary table (common per year)
}



/* ======================================================
   GET YEAR
====================================================== */

createYearTables($accounts_conn, $year);


/* ======================================================
   BUYER TABLE NAME  ✅ REQUIRED
====================================================== */
$buyer_table = "last_year_buyer_$year";



/* ======================================================
   TABLE NAMES
====================================================== */
$varavu_table = "varavu_$year";
$makkal_table = "makkal_$year";
$selavu_table = "selavu_$year";


/* ======================================================
   FETCH MAIN DATA
====================================================== */
$varavu = mysqli_query($accounts_conn,"SELECT * FROM `$varavu_table` ORDER BY Date,Si_No");
$makkal = mysqli_query($accounts_conn,"SELECT * FROM `$makkal_table` ORDER BY Date,Si_No");
$selavu = mysqli_query($accounts_conn,"SELECT * FROM `$selavu_table` ORDER BY Date,Si_No");

/* ======================================================
   TOTAL CALCULATION
====================================================== */
function getTotal($conn,$table){
    $r = mysqli_query($conn,"SELECT SUM(Amount) t FROM `$table`");
    $d = mysqli_fetch_assoc($r);
    return $d['t'] ?? 0;
}

$total_income  = getTotal($accounts_conn,$varavu_table);
$total_village = getTotal($accounts_conn,$makkal_table);
$total_expense = getTotal($accounts_conn,$selavu_table);


$remaining_amount = ($total_income + $total_village) - $total_expense;
$thisYearRemaining = $remaining_amount;



$currentYear = $year;
$lastYear    = $year - 1;


/* ======================================================
   RENDER TABLE
====================================================== */
function renderTable($result){
    if($result && mysqli_num_rows($result)>0){
        $i=1;
        while($r=mysqli_fetch_assoc($result)){
            echo "<tr>
                <td>{$i}</td>
                <td>".htmlspecialchars($r['Name'])."</td>
                <td>{$r['Date']}</td>
                <td>{$r['Amount']}</td>
            </tr>";
            $i++;
        }
    } else {
        echo "<tr><td colspan='4' class='no-data'>No data available</td></tr>";
    }
}

/* ======================================================
   FETCH BUYER DATA
====================================================== */
$buyerRows = [];
$allCompleted = true;

$buyerTotalSum   = 0;  // Total of Total Amount
$buyerPendingSum = 0;  // Total Pending (optional but useful)


$buyers = mysqli_query($accounts_conn,"SELECT * FROM `$buyer_table` ORDER BY Buy_Date");

if($buyers){
    while($b=mysqli_fetch_assoc($buyers)){

        $interestAmount = ($b['Amount'] * $b['Interest'] * 12) / 100;
        $totalAmount    = $b['Amount'] + $interestAmount;
        $pendingAmount  = $totalAmount - $b['Return_Amount'];

        $b['Interest_Amount'] = $interestAmount;
        $b['Total_Amount']    = $totalAmount;
        $b['Pending_Amount']  = $pendingAmount;

        $buyerTotalSum   += $totalAmount;
        $buyerPendingSum += $pendingAmount;


        if($b['Status'] !== 'Completed'){
            $allCompleted = false;
        }

        $buyerRows[] = $b;
    }
}

function getFinalAmount($conn, $year, $desc){
    $q = mysqli_query($conn,"
        SELECT amount
        FROM final_summary
        WHERE year = $year
        AND description = '$desc'
        LIMIT 1
    ");
    $r = mysqli_fetch_assoc($q);
    return $r['amount'] ?? 0;
}

$lastYearRemaining = getFinalAmount(
    $accounts_conn,
    $year,
    "கடந்த ஆண்டு மீதம் ($lastYear)"
);

$lastYearVaddiVitta = getFinalAmount(
    $accounts_conn,
    $year,
    "கடந்த ஆண்டு வட்டி விட்ட பணம் ($lastYear)"
);

$lastYearVaddi = getFinalAmount(
    $accounts_conn,
    $year,
    "கடந்த ஆண்டு வட்டி பணம் ($lastYear)"
);

$lastYearKaiyil = getFinalAmount(
    $accounts_conn,
    $year,
    "கடந்த ஆண்டு கையில் இருந்த பணம் ($lastYear)"
);

$lastYearPending = getFinalAmount(
    $accounts_conn,
    $year,
    "கடந்த ஆண்டு வரவேண்டிய பணம் ($lastYear)"
);


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Common Dashboard</title>
<link rel="stylesheet" href="css/common.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <div class="logo-circle">
            <img src="assets/logo.png" onclick="openLogoModal()">
        </div>
        <h2>ஸ்ரீ வயலீஸ்வரர் திருக்கோவில் – <?= $year ?></h2>
    </div>

    <div class="nav-right">
        Welcome, <?= htmlspecialchars($_SESSION['temple_user'] ?? 'User') ?>
        <button class="manage-btn" onclick="openOtpModal()">Manage Data</button>
    </div>
</div>
<div class="update-msg">
    🔔 Last updated by
    <strong><?= htmlspecialchars($latest['user']) ?></strong>
    —
    <?= htmlspecialchars($latest['action']) ?>
    on
    <?= htmlspecialchars($latest['time']) ?>
</div>




<div class="section">

<!-- INCOME -->
<!-- INCOME -->
<div class="card">
<h3>Income</h3>
<table class="common-table">
<tr><th>SI</th><th>Name</th><th>Date</th><th>Amount</th></tr>

<?php renderTable($varavu); ?>

<tr class="total-row">
    <td colspan="3"><strong>Total</strong></td>
    <td><strong><?= number_format($total_income,2) ?></strong></td>
</tr>

</table>
</div>


<!-- VILLAGE -->
<!-- VILLAGE -->
<div class="card">
<h3>Village Income</h3>
<table class="common-table">
<tr><th>SI</th><th>Name</th><th>Date</th><th>Amount</th></tr>

<?php renderTable($makkal); ?>

<tr class="total-row">
    <td colspan="3"><strong>Total</strong></td>
    <td><strong><?= number_format($total_village,2) ?></strong></td>
</tr>

</table>
</div>


<!-- EXPENSE -->
<!-- EXPENSE -->
<div class="card">
<h3>Expense</h3>
<table class="common-table">
<tr><th>SI</th><th>Name</th><th>Date</th><th>Amount</th></tr>

<?php renderTable($selavu); ?>

<tr class="total-row">
    <td colspan="3"><strong>Total</strong></td>
    <td><strong><?= number_format($total_expense,2) ?></strong></td>
</tr>

</table>
</div>


<!-- TOTAL SUMMARY -->
<div class="card">
<h3>Total Summary</h3>
<table class="common-table">
    <tr><th>SI</th><th>Detail</th><th>Amount</th></tr>
<tr><td>1</td><td>Income</td><td><?= number_format($total_income,2) ?></td></tr>
<tr><td>2</td><td>Village Income</td><td><?= number_format($total_village,2) ?></td></tr>
<tr><td>3</td><td>Expense</td><td><?= number_format($total_expense,2) ?></td></tr>
<tr class="remaining-row">
    <td colspan="2"><b>Remaining</b></td>
    <td><b><?= number_format($remaining_amount, 2) ?></b></td>
</tr>

</table>
</div>

<!-- FINAL SUMMARY (THIS YEAR) -->
<!-- FINAL SUMMARY -->
<div class="card">
<h3>Final Summary – <?= $currentYear ?></h3>

<table class="common-table">
<tr><th>SI</th><th>Detail</th><th>Amount</th></tr>

<tr>
<td>1</td>
<td>இந்த ஆண்டு மீதம் (<?= $currentYear ?>)</td>
<td><b><?= number_format($thisYearRemaining,2) ?></b></td>
</tr>

<tr>
<td>2</td>
<td>கடந்த ஆண்டு மீதம் (<?= $lastYear ?>)</td>
<td><?= number_format($lastYearRemaining,2) ?></td>
</tr>

<tr>
<td>3</td>
<td>கடந்த ஆண்டு வட்டி விட்ட பணம் (<?= $lastYear ?>)</td>
<td><?= number_format($lastYearVaddiVitta,2) ?></td>
</tr>

<tr>
<td>4</td>
<td>கடந்த ஆண்டு வட்டி பணம் (<?= $lastYear ?>)</td>
<td><?= number_format($lastYearVaddi,2) ?></td>
</tr>

<tr>
<td>5</td>
<td>கடந்த ஆண்டு கையில் இருந்த பணம் (<?= $lastYear ?>)</td>
<td><?= number_format($lastYearKaiyil,2) ?></td>
</tr>

<tr>
<td>6</td>
<td>கடந்த ஆண்டு வரவேண்டிய பணம் (<?= $lastYear ?>)</td>
<td><?= number_format($lastYearPending,2) ?></td>
</tr>

<tr class="total-row">
<td colspan="2"><b>Net Balance</b></td>
<td>
<?php
$netBalance =
    ($thisYearRemaining
  + $lastYearRemaining
  + $lastYearVaddi)-$lastYearPending
?>
<b><?= number_format($netBalance, 2) ?></b>
</td>
</tr>

</table>
</div>





<!-- LAST YEAR BUYER -->
<div class="card">
    <h3>Last Year Amount Buyer</h3>

    <!-- ✅ RESPONSIVE WRAPPER -->
    <div class="table-responsive">
        <table class="common-table buyer-table">
            <thead>
                <tr>
                    <th>SI</th>
                    <th>Name</th>
                    <th>Amount</th>
                    <th>Interest</th>
                    <th>Interest Amt</th>
                    <th>Total</th>
                    <th>Buy Date</th>
                    <th>Returned</th>
                    <th>Pending</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($buyerRows)) { ?>
                    <tr>
                        <td colspan="10" class="no-data">No data available</td>
                    </tr>
                <?php } ?>

                <?php $i = 1; foreach ($buyerRows as $b) { ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($b['Name']) ?></td>
                        <td><?= number_format($b['Amount'], 2) ?></td>
                        <td><?= $b['Interest'] ?>%</td>
                        <td><?= number_format($b['Interest_Amount'], 2) ?></td>
                        <td><?= number_format($b['Total_Amount'], 2) ?></td>
                        <td><?= $b['Buy_Date'] ?></td>
                        <td><?= number_format($b['Return_Amount'], 2) ?></td>
                        <td><?= number_format($b['Pending_Amount'], 2) ?></td>
                        <td>
                            <span class="status-badge <?= strtolower($b['Status']) ?>">
                                <?= $b['Status'] ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>

                <?php if (!empty($buyerRows)) { ?>
                    <tr class="total-row">
                        <td colspan="5"><strong>Total</strong></td>
                        <td><strong><?= number_format($buyerTotalSum, 2) ?></strong></td>
                        <td colspan="2"></td>
                        <td><strong><?= number_format($buyerPendingSum, 2) ?></strong></td>
                        <td></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>


<?php if($allCompleted && count($buyerRows)>0){ ?>
<div class="gold-seal">✔ ALL BUYERS CLEARED</div>
<?php } ?>

</div>

<button class="global-back-btn"
        onclick="window.location.href='temple_dashboard.php?year=<?= $year ?>'">
    ⬅ Back
</button>



</div>
<!-- LOGO POPUP -->
<div id="logoModal" class="logo-modal">
    <div class="logo-card animate-in">
        <div class="gold-ring">
            <img src="assets/logo.png" alt="Temple Logo">
        </div>

        <h3 class="logo-title">
            ஸ்ரீ வயலீஸ்வரர் திருக்கோவில்
        </h3>
    </div>
</div>



<div id="otpModal" class="otp-modal">
  <div class="otp-card">

    <h3>🔐 Verify to Manage</h3>
    <p class="otp-sub">Authorized users only</p>

    <!-- PHONE -->
    <input type="text" id="otpPhone" placeholder="Enter Phone Number" maxlength="10">

    <!-- EMAIL -->
    <input type="email" id="otpEmail" placeholder="Enter Email Address" onclick="validateEmailInput()">
<p id="emailError" class="otp-error" style="display:none;"></p>


    <!-- SEND OTP -->
    <button type="button"
        id="sendOtpBtn"
        onclick="sendOtp()">
    Send OTP
</button>


    <!-- OTP INPUT (HIDDEN INITIALLY) -->
    <input type="text"
           id="otpCode"
           placeholder="Enter OTP"
           maxlength="6"
           style="display:none">

    <!-- VERIFY OTP (HIDDEN INITIALLY) -->
   <button type="button"
        id="verifyBtn"
        onclick="verifyOtp()"
        style="display:none">
    Verify OTP
</button>

    <button type="button"
        id="resendBtn"
        onclick="resendOtp()"
        style="display:none">
     🔁 Resend OTP
</button>


    <!-- MESSAGE -->
    <p id="otpMsg" class="otp-msg"></p>

  </div>
</div>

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

<!-- ======================
     📧 EMAILJS LIBRARY
====================== -->
<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
<script>
    emailjs.init("RJVdjPq61J02E4ofB"); // your EmailJS public key
</script>


<!-- ======================
     🔒 SCREENSHOT & COPY PROTECTION
     (Best-effort | Page-specific)
====================== 
<script>
(function () {

    const warningMsg = "⚠️ Screenshot is not allowed on this page.";

    /* 🚫 Disable right-click */
    document.addEventListener("contextmenu", function (e) {
        e.preventDefault();
        alert(warningMsg);
    });

    /* 🚫 Block keyboard shortcuts */
    document.addEventListener("keydown", function (e) {

        // Print Screen
        if (e.key === "PrintScreen") {
            navigator.clipboard.writeText("");
            alert(warningMsg);
            e.preventDefault();
        }

        // Ctrl + Shift + S (Snipping Tool)
        if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === "s") {
            alert(warningMsg);
            e.preventDefault();
        }

        // Ctrl + P (Print)
        if (e.ctrlKey && e.key.toLowerCase() === "p") {
            alert("⚠️ Printing is disabled on this page.");
            e.preventDefault();
        }

        // F12 (DevTools)
        if (e.key === "F12") {
            alert("⚠️ Developer tools are disabled.");
            e.preventDefault();
        }
    });

    /* 🚫 Disable text selection */
    document.addEventListener("selectstart", function (e) {
        e.preventDefault();
    });

    /* 👁️ Blur page when tab is hidden */
    document.addEventListener("visibilitychange", function () {
        document.body.style.filter = document.hidden ? "blur(10px)" : "none";
    });

})();
</script>-->

<!-- ======================
   JS
====================== -->
<script src="js/common.js"></script>

</body>
</html>
