<?php
session_start();
include "../db.php";

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$member_id   = (int)$_SESSION['admin_id'];
$member_name = $_SESSION['admin'];

$today = date('Y-m-d');
$minDate = date('Y-m-d', strtotime('-2 days')); // 3 din: aaj, kal, parso
$msg   = "";

if (isset($_POST['add_expense'])) {

    $description = trim($_POST['description'] ?? '');
    $amount      = (float)($_POST['amount'] ?? 0);
    $expense_date = $_POST['expense_date'] ?? $today;

    if ($description === '' || $amount <= 0) {
        $msg = "❌ All fields are required and amount must be greater than 0";
    } else {
        // 3 din limit: sirf aaj, kal, parso (3 days)
        $selTime = strtotime($expense_date);
        $todayStart = strtotime($today . ' 00:00:00');
        $minAllowed = strtotime($minDate . ' 00:00:00');

        if ($selTime > $todayStart) {
            $msg = "❌ Future date select nathi thati";
        } elseif ($selTime < $minAllowed) {
            $msg = "❌ 3 din pachi change nathi thatu. Sirf last 3 din na date select karo.";
        } else {

            $chk = $conn->prepare(
                "SELECT id FROM daily_expense WHERE expense_date = ?"
            );
            $chk->bind_param("s", $expense_date);
            $chk->execute();
            $chkRes = $chk->get_result();

            if ($chkRes->num_rows > 0) {
                $msg = "❌ " . date('d M Y', strtotime($expense_date)) . " no kharch already add thai gayu";
            } else {

                $ins = $conn->prepare(
                    "INSERT INTO daily_expense (member_id, description, amount, expense_date)
                     VALUES (?, ?, ?, ?)"
                );
                $ins->bind_param("isds", $member_id, $description, $amount, $expense_date);

                if ($ins->execute()) {
                    $msg = "✅ Expense added successfully by $member_name for " . date('d M Y', strtotime($expense_date));
                } else {
                    $msg = "❌ Database error: " . $conn->error;
                }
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
<title>Add Daily Expense – Navyug Online</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
.form-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
.form-card:hover { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3); }
.input-focus:focus { box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.25); }
.btn-submit { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.btn-submit:hover { transform: scale(1.02); box-shadow: 0 10px 25px -5px rgba(239, 68, 68, 0.4); }
.btn-submit:active { transform: scale(0.98); }
</style>
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4 text-slate-100">

<div class="form-card w-full max-w-md rounded-2xl border border-slate-700 bg-slate-800/80 backdrop-blur shadow-xl p-6 md:p-8">

    <div class="flex items-center gap-3 mb-6">
        <div class="h-11 w-11 rounded-xl bg-rose-500/30 flex items-center justify-center text-rose-300">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-white">Add Daily Expense</h1>
            <p class="text-xs text-slate-400"><?= date('d M Y') ?></p>
        </div>
    </div>

    <?php if ($msg): ?>
        <div class="mb-6 rounded-xl border px-4 py-3 text-sm flex items-center gap-2
             <?= str_contains($msg, '✅') ? 'border-emerald-500/50 bg-emerald-500/10 text-emerald-200' : 'border-rose-500/50 bg-rose-500/10 text-rose-200'; ?>">
            <i class="fa-solid <?= str_contains($msg, '✅') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
            <span><?= htmlspecialchars($msg) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Expense By (Member)</label>
            <input type="text" value="<?= htmlspecialchars($member_name) ?>" readonly
                   class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-400 cursor-not-allowed">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Date (Last 3 days only)</label>
            <input type="date" name="expense_date" required
                   min="<?= $minDate ?>" max="<?= $today ?>"
                   value="<?= $today ?>"
                   class="input-focus w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-100 focus:border-rose-500 focus:outline-none transition">
            <p class="text-xs text-slate-500 mt-1">Sirf aaj, kal ane parso na date select karo. 3 din pachi change nathi thatu.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Expense For</label>
            <input type="text" name="description" required
                   placeholder="Tea, Rent, Petrol, Internet bill"
                   class="input-focus w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-rose-500 focus:outline-none transition">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Amount (₹)</label>
            <input type="number" name="amount" required min="1"
                   class="input-focus w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-100 focus:border-rose-500 focus:outline-none transition">
        </div>

        <button name="add_expense" type="submit"
                class="btn-submit w-full rounded-xl bg-rose-600 hover:bg-rose-500 py-2.5 font-semibold text-white flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i> Add Expense
        </button>
    </form>

</div>

</body>
</html>
