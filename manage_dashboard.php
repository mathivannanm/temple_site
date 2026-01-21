
<?php
date_default_timezone_set('Asia/Kolkata');

session_start();
include "config/accounts_db.php";

/* ===============================
   SAVE LATEST UPDATE FUNCTION
================================ */
function saveLatestUpdate($user, $action)
{
    $data = [
        'user'   => $user,
        'action' => $action,
        'time'   => date('d-m-Y h:i A')
    ];

    $file = __DIR__ . '/config/latest_update.php';

    file_put_contents(
        $file,
        "<?php\nreturn " . var_export($data, true) . ";\n",
        LOCK_EX
    );

    if (function_exists('opcache_invalidate')) {
        @opcache_invalidate($file, true);
    }
}

/* ===============================
   AUTH CHECK
================================ */
/* AUTH CHECK */
if (!isset($_SESSION['manage_user_phone'], $_SESSION['manage_user_year'])) {
    header("Location: common_dashboard.php");
    exit;
}

/* USER & YEAR */
$manageUser  = $_SESSION['manage_user_phone'];
$allowedYear = (int) $_SESSION['manage_user_year'];

$year = (int)($_GET['year'] ?? $allowedYear);
$type = strtolower(trim($_GET['type'] ?? 'varavu'));

if ($year !== $allowedYear) {
    die("Unauthorized access");
}


/* ======================================================
   TABLE MAP
====================================================== */
$tableMap = [
    'varavu' => "varavu_$year",
    'makkal' => "makkal_$year",
    'selavu' => "selavu_$year",
    'buyer'  => "last_year_buyer_$year",
    'final'  => null   // ✅ allow final summary
];

if (!array_key_exists($type, $tableMap)) {
    die("Invalid type");
}

$table = $tableMap[$type];
/* ======================================================
   FINAL SUMMARY (CRUD – MANUAL)
====================================================== */

$finalRows = [];
$finalValues = [];

if ($type === 'final') {

    $prevYear = $year - 1;

    // Fixed descriptions
    $finalRows = [
    "இந்த ஆண்டு மீதம் ($year)",
    "கடந்த ஆண்டு மீதம் ($prevYear)",
    "கடந்த ஆண்டு வட்டி விட்ட பணம் ($prevYear)",
    "கடந்த ஆண்டு வட்டி பணம் ($prevYear)",
    "கடந்த ஆண்டு கையில் இருந்த பணம் ($prevYear)",
    "கடந்த ஆண்டு வரவேண்டிய பணம் ($prevYear)"
];


    // Fetch saved data
    $q = mysqli_query($accounts_conn,
        "SELECT description, amount FROM final_summary WHERE year = $year"
    );

    while ($r = mysqli_fetch_assoc($q)) {
        $finalValues[$r['description']] = $r['amount'];
    }
}

/* ======================================================
   SAVE / UPDATE FINAL SUMMARY
====================================================== */
if ($type === 'final' && isset($_POST['save_final'])) {

    foreach ($_POST['final_amount'] as $desc => $amt) {

        $desc = mysqli_real_escape_string($accounts_conn, $desc);
        $amt  = (float)$amt;

        mysqli_query($accounts_conn, "
            INSERT INTO final_summary (year, description, amount)
            VALUES ($year, '$desc', $amt)
            ON DUPLICATE KEY UPDATE amount = $amt
        ");
    }

    saveLatestUpdate($manageUser, "Updated Final Summary $year");
    header("Location: manage_dashboard.php?year=$year&type=final");
    exit;
}

/* ======================================================
   DELETE FINAL SUMMARY (RESET)
====================================================== */
if ($type === 'final' && isset($_POST['delete_final'])) {

    mysqli_query($accounts_conn, "
        UPDATE final_summary
        SET amount = 0
        WHERE year = $year
    ");

    saveLatestUpdate($manageUser, "Reset Final Summary $year");

    header("Location: manage_dashboard.php?year=$year&type=final");
    exit;
}



/* ======================================================
   CREATE TABLES
====================================================== */
/* CREATE TABLES – NOT FOR FINAL */
if ($type !== 'final') {

    if ($type === 'buyer') {
        mysqli_query($accounts_conn, "
            CREATE TABLE IF NOT EXISTS `$table` (
                Si_No INT AUTO_INCREMENT PRIMARY KEY,
                Name VARCHAR(100),
                Amount DECIMAL(10,2),
                Interest DECIMAL(5,2),
                Buy_Date DATE,
                Total_Amount DECIMAL(10,2),
                Return_Amount DECIMAL(10,2) DEFAULT 0,
                Pending_Amount DECIMAL(10,2),
                Status ENUM('Pending','Completed') DEFAULT 'Pending'
            )
        ");
    } else {
        mysqli_query($accounts_conn, "
            CREATE TABLE IF NOT EXISTS `$table` (
                Si_No INT AUTO_INCREMENT PRIMARY KEY,
                Name VARCHAR(100),
                Date DATE,
                Amount DECIMAL(10,2)
            )
        ");
    }
}

/* ======================================================
   ADD RECORD
====================================================== */
if (isset($_POST['add'])) {

    if ($type === 'buyer') {

        $name = $_POST['name'];
        $amount = (float)$_POST['amount'];
        $interest = (float)$_POST['interest'];
        $buyDate = $_POST['buy_date'];
        $returned = (float)$_POST['return_amount'];

        $interestAmt = ($amount * $interest / 100) * 12;
        $total = $amount + $interestAmt;
        $pending = max(0, $total - $returned);
        $status = $pending == 0 ? 'Completed' : 'Pending';

        mysqli_query($accounts_conn,"
            INSERT INTO `$table`
            (Name,Amount,Interest,Buy_Date,Total_Amount,Return_Amount,Pending_Amount,Status)
            VALUES
            ('$name',$amount,$interest,'$buyDate',$total,$returned,$pending,'$status')
        ");

    } else {

        mysqli_query($accounts_conn,"
            INSERT INTO `$table` (Name,Date,Amount)
            VALUES ('{$_POST['name']}','{$_POST['date']}','{$_POST['amount']}')
        ");
    }
    saveLatestUpdate($_SESSION['manage_user_phone'], "Added record: $name");
    header("Location: manage_dashboard.php?year=$year&type=$type");
    exit;
}

/* ======================================================
   UPDATE RECORD
====================================================== */
if (isset($_POST['update'])) {

    $id = (int)$_POST['id'];

    if ($type === 'buyer') {

        $amount = (float)$_POST['amount'];
        $interest = (float)$_POST['interest'];
        $returned = (float)$_POST['return_amount'];

        $interestAmt = ($amount * $interest / 100) * 12;
        $total = $amount + $interestAmt;
        $pending = max(0, $total - $returned);
        $status = $pending == 0 ? 'Completed' : 'Pending';

        mysqli_query($accounts_conn,"
            UPDATE `$table` SET
            Name='{$_POST['name']}',
            Amount=$amount,
            Interest=$interest,
            Buy_Date='{$_POST['buy_date']}',
            Total_Amount=$total,
            Return_Amount=$returned,
            Pending_Amount=$pending,
            Status='$status'
            WHERE Si_No=$id
        ");

    } else {

        mysqli_query($accounts_conn,"
            UPDATE `$table` SET
            Name='{$_POST['name']}',
            Date='{$_POST['date']}',
            Amount='{$_POST['amount']}'
            WHERE Si_No=$id
        ");
    }
    saveLatestUpdate($_SESSION['manage_user_phone'], "Updated record ID $id");

    header("Location: manage_dashboard.php?year=$year&type=$type");
    exit;
}

/* ======================================================
   DELETE (EXCEPT FINAL SUMMARY)
====================================================== */
if (isset($_GET['delete']) && $type !== 'final') {

    $id = (int)$_GET['delete'];

    mysqli_query($accounts_conn, "
        DELETE FROM `$table` WHERE Si_No = $id
    ");

    saveLatestUpdate($_SESSION['manage_user_phone'], "Deleted record ID $id");

    header("Location: manage_dashboard.php?year=$year&type=$type");
    exit;
}

/* ======================================================
   FETCH DATA
====================================================== */
$data = null;

if ($type !== 'final') {
    $orderCol = ($type === 'buyer') ? "Buy_Date" : "Date";
    $data = mysqli_query($accounts_conn,"
        SELECT * FROM `$table` ORDER BY $orderCol ASC, Si_No ASC
    ");
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Dashboard</title>
<link rel="stylesheet" href="css/manage.css">
</head>

<body>

<header class="navbar">
    <div class="nav-left" onclick="openLogoModal()">
        <img src="assets/logo.png" alt="Temple Logo" class="nav-logo">
        <span>ஸ்ரீ வயலீஸ்வரர் திருக்கோவில்</span>
    </div>

    <div class="nav-right">
        <span class="welcome">Welcome, <?= htmlspecialchars($manageUser) ?></span>
    </div>
</header>


<main class="container">

<h2>Manage <?= ucfirst($type) ?> – <?= $year ?></h2>

<nav class="switch">
    <a href="?year=<?= $year ?>&type=varavu">Income</a>
    <a href="?year=<?= $year ?>&type=makkal">Village Income</a>
    <a href="?year=<?= $year ?>&type=selavu">Expense</a>
    <a href="?year=<?= $year ?>&type=buyer">Last Year Buyer</a>
    <a href="?year=<?= $year ?>&type=final">Final Summary</a>
</nav>

<!-- ================= ADD FORM / FINAL SUMMARY ================= -->

<?php if ($type === 'final'): ?>

<!-- FINAL SUMMARY FORM -->
<!-- FINAL SUMMARY FORM -->
<form method="POST" class="final-form">

<div class="table-scroll-wrapper">
<table class="manage-table">
<thead>
<tr>
    <th>SI</th>
    <th>Description</th>
    <th>Amount</th>
</tr>
</thead>

<tbody>
<?php $i = 1; foreach ($finalRows as $desc): ?>
<tr>
    <td><?= $i++ ?></td>

    <td><?= htmlspecialchars($desc) ?></td>

    <td>
    <?php if ($desc === "இந்த ஆண்டு மீதம் ($year)") { ?>

        <!-- 🔒 SAME YEAR REMAINING (AUTO, NOT EDITABLE) -->
        <input type="number"
               step="0.01"
               value="<?= number_format($remaining_amount, 2, '.', '') ?>"
               readonly
               class="locked-input">

        <!-- hidden input so value is saved -->
        <input type="hidden"
               name="final_amount[<?= htmlspecialchars($desc) ?>]"
               value="<?= number_format($remaining_amount, 2, '.', '') ?>">

    <?php } else { ?>

        <!-- ✏️ EDITABLE FIELDS -->
        <input type="number"
               step="0.01"
               name="final_amount[<?= htmlspecialchars($desc) ?>]"
               value="<?= $finalValues[$desc] ?? 0 ?>"
               required>

    <?php } ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<div style="margin-top:15px;text-align:right">
    <button type="submit" name="save_final" class="btn-edit">
        💾 Save Final Summary
    </button>

    <button type="submit"
            name="delete_final"
            class="btn-delete"
            onclick="return confirm('All final summary values will be cleared. Continue?')">
        🗑 Reset Final Summary
    </button>
</div>

</form>

<?php else: ?>

<!-- ================= ADD FORM (VARAVU / MAKAL / SELAVU / BUYER) ================= -->

<form method="POST" class="add-form">

<?php if ($type === 'buyer'): ?>
    <input name="name" placeholder="Buyer Name" required>
    <input name="amount" placeholder="Amount" required>
    <input name="interest" placeholder="Interest %" required>
    <input type="date" name="buy_date" required>
    <input name="return_amount" placeholder="Returned Amount" value="0">
<?php else: ?>
    <input name="name" placeholder="Name" required>
    <input type="date" name="date" required>
    <input name="amount" placeholder="Amount" required>
<?php endif; ?>

<button name="add">➕ Add</button>
</form>

<!-- ================= DATA TABLE ================= -->

<div class="table-scroll-wrapper">
<table class="manage-table">

<thead>
<tr>
<?php if ($type === 'buyer'): ?>
    <th>SI</th>
    <th>Name</th>
    <th>Amount</th>
    <th>Interest %</th>
    <th>Total</th>
    <th>Returned</th>
    <th>Pending</th>
    <th>Status</th>
    <th>Action</th>
<?php else: ?>
    <th>SI</th>
    <th>Name</th>
    <th>Date</th>
    <th>Amount</th>
    <th>Action</th>
<?php endif; ?>
</tr>
</thead>

<tbody>
<?php while ($r = mysqli_fetch_assoc($data)): ?>
<tr>

<form method="POST">
<td><?= $r['Si_No'] ?></td>

<td>
    <input name="name" value="<?= htmlspecialchars($r['Name']) ?>">
</td>

<?php if ($type === 'buyer'): ?>

<td>
    <input name="amount" value="<?= $r['Amount'] ?>">
</td>

<td>
    <input name="interest" value="<?= $r['Interest'] ?>">
</td>

<td><?= number_format($r['Total_Amount'], 2) ?></td>

<td>
    <input name="return_amount" value="<?= $r['Return_Amount'] ?>">
</td>

<td><?= number_format($r['Pending_Amount'], 2) ?></td>

<td>
    <span class="status-badge <?= strtolower($r['Status']) ?>">
        <?= $r['Status'] ?>
    </span>
</td>

<?php else: ?>

<td>
    <input type="date" name="date" value="<?= $r['Date'] ?>">
</td>

<td>
    <input name="amount" value="<?= $r['Amount'] ?>">
</td>

<?php endif; ?>

<td class="action-cell">
    <input type="hidden" name="id" value="<?= $r['Si_No'] ?>">
    <button name="update" class="btn-edit">Update</button>
    <a class="btn-delete"
       href="?year=<?= $year ?>&type=<?= $type ?>&delete=<?= $r['Si_No'] ?>"
       onclick="return confirm('Delete record?')">
       Delete
    </a>
</td>
</form>

</tr>
<?php endwhile; ?>
</tbody>

</table>
</div>

<?php endif; ?>

</main>


<button class="global-back-btn"
onclick="location.href='common_dashboard.php?year=<?= $year ?>'">
⬅ Back
</button>


<div id="logoModal" class="logo-modal" onclick="closeLogoModal()">
    <div class="logo-card" onclick="event.stopPropagation()">
        <img src="assets/logo.png" alt="Temple Logo">
        <h3>ஸ்ரீ வயலீஸ்வரர் திருக்கோவில்</h3>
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


<script src="js/manage.js"></script>

</body>
</html>


