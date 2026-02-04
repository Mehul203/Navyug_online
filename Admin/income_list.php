<?php
include "../db.php";

/* ======================= SUMMARY ======================= */
$summaryDate = $_GET['summary_date'] ?? null;
$showExpenseDetails = isset($_GET['show_expense']);
$summary = null;
$expenseDetails = [];

if ($summaryDate) {

    $incomeRow = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT SUM(amount) AS total
             FROM daily_income
             WHERE income_date='$summaryDate'"
        )
    );
    $income = $incomeRow['total'] ?? 0;

    $expenseRow = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT SUM(amount) AS total
             FROM daily_expense
             WHERE expense_date='$summaryDate'"
        )
    );
    $expense = $expenseRow['total'] ?? 0;

    $summary = [
        'date'    => $summaryDate,
        'income'  => $income,
        'expense' => $expense,
        'balance' => $income - $expense
    ];

    if ($showExpenseDetails) {
        $exp = mysqli_query(
            $conn,
            "SELECT description, amount
             FROM daily_expense
             WHERE expense_date='$summaryDate'"
        );
        while ($e = mysqli_fetch_assoc($exp)) {
            $expenseDetails[] = $e;
        }
    }
}

/* ======================= INCOME LIST ======================= */
$data = mysqli_query($conn,"
    SELECT d.*, a.username
    FROM daily_income d
    JOIN admin_users a ON a.id = d.member_id
    ORDER BY d.income_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Income List – Navyug Online</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
.tbl-row { transition: background 0.2s ease; }
.tbl-row:hover { background: rgba(34, 197, 94, 0.08); }
.card-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.card-hover:hover { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.3); }
.btn-summary { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.btn-summary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px -5px rgba(59, 130, 246, 0.4); }
</style>
</head>
<body class="min-h-screen bg-slate-900 p-4 md:p-6 text-slate-100">

<div class="max-w-5xl mx-auto space-y-6">

    <!-- ================= SUMMARY CARD ================= -->
    <?php if ($summary): ?>
    <div class="card-hover rounded-2xl border border-slate-700 bg-slate-800/80 backdrop-blur shadow-xl overflow-hidden border-l-4 border-indigo-500">
        <div class="p-6">
            <h4 class="text-lg font-bold text-white mb-4">
                Summary of <?= date('d M Y', strtotime($summary['date'])) ?>
            </h4>

            <div class="grid md:grid-cols-3 gap-4 mb-4">
                <div class="rounded-xl bg-emerald-500/20 border border-emerald-500/30 p-4 text-center">
                    <p class="text-emerald-200 text-sm font-semibold">Income</p>
                    <p class="text-xl font-bold text-white">₹ <?= number_format($summary['income']) ?></p>
                </div>
                <div class="rounded-xl bg-rose-500/20 border border-rose-500/30 p-4 text-center">
                    <p class="text-rose-200 text-sm font-semibold">Expense</p>
                    <p class="text-xl font-bold text-white">₹ <?= number_format($summary['expense']) ?></p>
                </div>
                <div class="rounded-xl bg-indigo-500/20 border border-indigo-500/30 p-4 text-center">
                    <p class="text-indigo-200 text-sm font-semibold">Balance</p>
                    <p class="text-xl font-bold text-white">₹ <?= number_format($summary['balance']) ?></p>
                </div>
            </div>

            <div class="text-center">
                <a href="?summary_date=<?= $summary['date'] ?>&show_expense=1"
                   class="btn-summary inline-flex items-center gap-2 rounded-xl border border-rose-500/50 bg-rose-500/10 hover:bg-rose-500/20 text-rose-200 px-4 py-2 text-sm font-medium">
                    <i class="fa-solid fa-list"></i> View Expense Details
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ================= EXPENSE DETAIL CARD ================= -->
    <?php if ($showExpenseDetails && $summaryDate): ?>
    <div class="card-hover rounded-2xl border border-slate-700 bg-slate-800/80 border-l-4 border-rose-500 overflow-hidden">
        <div class="p-6">
            <h4 class="text-lg font-bold text-rose-300 mb-4">
                Expense Details (<?= date('d M Y', strtotime($summaryDate)) ?>)
            </h4>

            <?php if (count($expenseDetails) > 0): ?>
                <ul class="divide-y divide-slate-700">
                    <?php foreach ($expenseDetails as $ex): ?>
                    <li class="flex justify-between py-3 text-slate-200">
                        <span class="font-medium"><?= htmlspecialchars($ex['description']) ?></span>
                        <span class="font-semibold text-rose-300">₹ <?= number_format($ex['amount']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-slate-500">No expense details found.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ================= INCOME TABLE ================= -->
    <div class="card-hover rounded-2xl border border-slate-700 bg-slate-800/60 backdrop-blur shadow-xl overflow-hidden">
        <div class="flex items-center gap-3 p-6 border-b border-slate-700 bg-gradient-to-r from-emerald-600/20 to-emerald-800/20">
            <div class="h-10 w-10 rounded-xl bg-emerald-500/30 flex items-center justify-center text-emerald-300">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-white">Daily Income Records</h1>
                <p class="text-xs text-slate-400">All income entries</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-700/50 text-slate-200 text-sm">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold">Date</th>
                        <th class="py-3 px-4 text-left font-semibold">Admin</th>
                        <th class="py-3 px-4 text-right font-semibold">Amount</th>
                        <th class="py-3 px-4 text-left font-semibold">Time</th>
                        <th class="py-3 px-4 text-center font-semibold">Summary</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr class="tbl-row">
                        <td class="py-3 px-4 text-slate-300 text-sm"><?= date('d M Y', strtotime($row['income_date'])) ?></td>
                        <td class="py-3 px-4 font-semibold text-indigo-300"><?= htmlspecialchars($row['username']) ?></td>
                        <td class="py-3 px-4 text-right font-bold text-emerald-300">₹ <?= number_format($row['amount']) ?></td>
                        <td class="py-3 px-4 text-slate-400 text-sm"><?= date('h:i A', strtotime($row['created_at'])) ?></td>
                        <td class="py-3 px-4 text-center">
                            <a href="?summary_date=<?= $row['income_date'] ?>"
                               class="btn-summary inline-flex items-center gap-1 rounded-lg bg-indigo-600/80 hover:bg-indigo-500 text-white px-3 py-1.5 text-xs font-medium">
                                <i class="fa-solid fa-calculator"></i> View Summary
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
