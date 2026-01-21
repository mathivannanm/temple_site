<?php
session_start();
require "config/db.php";

if (!isset($_SESSION['temple_username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['temple_username'];
$table = $_GET['table'] ?? 'user_details';

/* ================= PAGINATION ================= */
$limit = 12;
$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = max(1, $page);
$offset = ($page - 1) * $limit;

/* ================= TABLE CONFIG ================= */
switch ($table) {

    case 'user_details':
        $title = "பயனர் விவரங்கள்";
        $columns = ['User Name','Phone','Email','Visited Count','Last Visited','Created At'];
        $countSql = "SELECT COUNT(*) total FROM user_details";
        $dataSql  = "
            SELECT User_Name, Phone_Number, Email, Visit_Count, Last_Visited, Created_At
            FROM user_details
            ORDER BY Visit_Count DESC, Last_Visited DESC
            LIMIT ?, ?
        ";
        break;

    case 'feedback':
        $title = "பயனர் கருத்துகள்";
        $columns = ['Name','Phone','Email','Feedback','Created At'];
        $countSql = "SELECT COUNT(*) total FROM feedback";
        $dataSql  = "
            SELECT Name, Phone, Email, Message, Created_At
            FROM feedback
            ORDER BY Created_At DESC
            LIMIT ?, ?
        ";
        break;

    case 'year_manage_access':
        $title = "ஆண்டு மேலாண்மை";
        $columns = ['Year','Admin Name','Phone','Email'];
        $countSql = "SELECT COUNT(*) total FROM year_manage_access";
        $dataSql  = "
            SELECT year, Admin_Name, phone, email
            FROM year_manage_access
            ORDER BY year DESC
            LIMIT ?, ?
        ";
        break;

    default:
        die("Invalid table");
}

/* ================= FETCH ================= */
$countRes = mysqli_query($conn, $countSql);
$totalRows = mysqli_fetch_assoc($countRes)['total'];
$totalPages = ceil($totalRows / $limit);

$stmt = mysqli_prepare($conn, $dataSql);
mysqli_stmt_bind_param($stmt, "ii", $offset, $limit);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ta">
<head>
<meta charset="UTF-8">
<title><?= $title ?></title>
<link rel="stylesheet" href="css/user-details.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
    <div class="right">Welcome, <strong><?= htmlspecialchars($username) ?></strong></div>
</div>

<h1 class="page-title"><?= $title ?></h1>

<div class="table-wrapper">
<table>
<thead>
<tr>
    <th>SI</th>
    <?php foreach ($columns as $c): ?><th><?= $c ?></th><?php endforeach; ?>
</tr>
</thead>

<tbody>
<?php if (empty($rows)): ?>
<tr><td colspan="<?= count($columns)+1 ?>" style="text-align:center;">No data</td></tr>
<?php else: ?>
<?php $si=$offset+1; foreach ($rows as $row): ?>
<tr>
<td><?= $si++ ?></td>

<?php foreach ($row as $key => $value): ?>

<?php if ($table==='feedback' && $key==='Message'): ?>
<td>
    <div class="feedback-cell">
        <?= htmlspecialchars(mb_strimwidth($value,0,120,'...')) ?>
    </div>

    <?php if (mb_strlen($value) > 120): ?>
    <button class="view-btn"
        data-feedback="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
        onclick="openFeedbackModal(this)">View</button>
    <?php endif; ?>
</td>

<?php else: ?>
<td><?= htmlspecialchars($value ?? '-') ?></td>
<?php endif; ?>

<?php endforeach; ?>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- ================= PAGINATION ================= -->
<?php if ($totalPages > 1): ?>
<div class="pagination">
<?php if ($page>1): ?><a href="?table=<?= $table ?>&page=<?= $page-1 ?>">Prev</a><?php endif; ?>
<?php for ($i=1;$i<=$totalPages;$i++): ?>
<a href="?table=<?= $table ?>&page=<?= $i ?>" class="<?= $i==$page?'active':'' ?>"><?= $i ?></a>
<?php endfor; ?>
<?php if ($page<$totalPages): ?><a href="?table=<?= $table ?>&page=<?= $page+1 ?>">Next</a><?php endif; ?>
</div>
<?php endif; ?>

<button class="global-back-btn" onclick="location.href='user_table_home.php'">⬅ Back</button>

<!-- ================= FEEDBACK MODAL ================= -->
<div id="feedbackModal" class="modal-bg">
    <div class="modal-card">
        <h3>Full Feedback</h3>
        <p id="feedbackText"></p>
    </div>
</div>

<div id="logoModal" class="logo-modal">
    <div class="logo-modal-content">
        <img src="assets/logo.png" alt="Temple Logo">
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


function openFeedbackModal(btn){
    document.getElementById('feedbackText').innerText =
        btn.getAttribute('data-feedback');
    document.getElementById('feedbackModal').style.display='flex';
}
document.getElementById('feedbackModal').onclick = e=>{
    if(e.target.id==='feedbackModal') e.target.style.display='none';
};
</script>

</body>
</html>
