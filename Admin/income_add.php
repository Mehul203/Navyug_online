<?php
/* ================= TIMEZONE FIX (MANDATORY) ================= */
date_default_timezone_set("Asia/Kolkata");

session_start();
include "../db.php";

/* ================= DB TIMEZONE FIX ================= */
mysqli_query($conn, "SET time_zone='+05:30'");

/* ================= ADMIN CHECK ================= */
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

/* ================= VARIABLES ================= */
$today   = date('Y-m-d');
$minDate = date('Y-m-d', strtotime('-2 days')); // last 3 days
$msg     = "";

$member_id   = $_SESSION['admin_id'];
$member_name = $_SESSION['admin'];

/* ================= ADD INCOME ================= */
if (isset($_POST['add_income'])) {

    $amount      = trim($_POST['amount'] ?? '');
    $income_date = $_POST['income_date'] ?? $today;

    if (empty($amount) || (float)$amount <= 0) {
        $msg = "❌ Valid amount enter karo";
    } else {

        $selTime     = strtotime($income_date);
        $todayStart = strtotime(date('Y-m-d') . ' 00:00:00');
        $minAllowed = strtotime(date('Y-m-d', strtotime('-2 days')) . ' 00:00:00');

        if ($selTime > $todayStart) {
            $msg = "❌ Future date select nathi thati";
        } elseif ($selTime < $minAllowed) {
            $msg = "❌ Sirf last 3 din ni date allowed che";
        } else {

            $income_date = mysqli_real_escape_string($conn, $income_date);
            $amount      = (float)$amount;

            $check = mysqli_query(
                $conn,
                "SELECT id FROM daily_income WHERE income_date='$income_date'"
            );

            if (mysqli_num_rows($check)) {
                $msg = "❌ " . date('d M Y', strtotime($income_date)) . " ni income already added";
            } else {

                mysqli_query(
                    $conn,
                    "INSERT INTO daily_income (member_id, amount, income_date)
                     VALUES ('$member_id','$amount','$income_date')"
                );

                $msg = "✅ Income added by $member_name for " . date('d M Y', strtotime($income_date));
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Daily Income – Navyug Online</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
.form-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
.form-card:hover { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3); }
.input-focus:focus { box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.25); }
.btn-submit { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.btn-submit:hover { transform: scale(1.02); box-shadow: 0 10px 25px -5px rgba(34, 197, 94, 0.4); }
</style>
</head>

<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4 text-slate-100">

<div class="form-card w-full max-w-md rounded-2xl border border-slate-700 bg-slate-800/80 backdrop-blur shadow-xl p-6 md:p-8">

    <!-- HEADER -->
    <div class="flex items-center gap-3 mb-6">
        <div class="h-11 w-11 rounded-xl bg-emerald-500/30 flex items-center justify-center text-emerald-300">
            <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-white">Add Daily Income</h1>
            <p class="text-xs text-slate-400" id="todayText">
                <?= date('d M Y') ?>
            </p>
        </div>
    </div>

    <!-- MESSAGE -->
    <?php if ($msg): ?>
        <div class="mb-6 rounded-xl border px-4 py-3 text-sm flex items-center gap-2
            <?= str_contains($msg, '✅') ? 'border-emerald-500/50 bg-emerald-500/10 text-emerald-200' : 'border-rose-500/50 bg-rose-500/10 text-rose-200'; ?>">
            <i class="fa-solid <?= str_contains($msg, '✅') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
            <span><?= htmlspecialchars($msg) ?></span>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST" class="space-y-5">

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Member</label>
            <input type="text" readonly
                   value="<?= htmlspecialchars($member_name) ?>"
                   class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-400 cursor-not-allowed">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">
                Date (Last 3 days only)
            </label>
            <input type="date" name="income_date" id="incomeDate"
                   min="<?= $minDate ?>" max="<?= $today ?>" value="<?= $today ?>"
                   required
                   class="input-focus w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-100">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Amount (₹)</label>
            <input type="number" name="amount" min="1" required
                   placeholder="Enter amount"
                   class="input-focus w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-100">
        </div>

        <button name="add_income" type="submit"
                class="btn-submit w-full rounded-xl bg-emerald-600 hover:bg-emerald-500 py-2.5 font-semibold text-white flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i> Add Income
        </button>
    </form>
</div>

<!-- ================= AUTO DATE CHANGE (IST FIXED) ================= -->
<script>
function getISTDate() {
    return new Date().toLocaleDateString("en-CA", {
        timeZone: "Asia/Kolkata"
    });
}

function getISTMinDate() {
    const d = new Date(
        new Date().toLocaleString("en-US", { timeZone: "Asia/Kolkata" })
    );
    d.setDate(d.getDate() - 2);
    return d.toISOString().split("T")[0];
}

let lastDate = getISTDate();

setInterval(() => {
    const today = getISTDate();

    if (today !== lastDate) {
        lastDate = today;

        const input = document.getElementById("incomeDate");
        input.value = today;
        input.max   = today;
        input.min   = getISTMinDate();

        document.getElementById("todayText").innerText =
            new Date().toLocaleDateString("en-IN", {
                timeZone: "Asia/Kolkata",
                day: "2-digit",
                month: "short",
                year: "numeric"
            });

        console.log("IST date auto-updated:", today);
    }
}, 60000); // every 1 minute
</script>

</body>
</html>
