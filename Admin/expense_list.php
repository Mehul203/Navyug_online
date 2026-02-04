<?php
include "../db.php";

$data = mysqli_query($conn,"
    SELECT e.*, m.name
    FROM daily_expense e
    JOIN members m ON m.id = e.member_id
    ORDER BY e.expense_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Expense List – Navyug Online</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
.tbl-row { transition: background 0.2s ease; }
.tbl-row:hover { background: rgba(239, 68, 68, 0.08); }
</style>
</head>
<body class="min-h-screen bg-slate-900 p-4 md:p-6 text-slate-100">

<div class="max-w-6xl mx-auto rounded-2xl border border-slate-700 bg-slate-800/60 backdrop-blur shadow-xl overflow-hidden">

    <div class="flex items-center gap-3 p-6 border-b border-slate-700 bg-gradient-to-r from-rose-600/20 to-rose-800/20">
        <div class="h-10 w-10 rounded-xl bg-rose-500/30 flex items-center justify-center text-rose-300">
            <i class="fa-solid fa-list"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-white">Daily Expense Records</h1>
            <p class="text-xs text-slate-400">All expense entries</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-700/50 text-slate-200 text-sm">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">Date</th>
                    <th class="py-3 px-4 text-left font-semibold">Member</th>
                    <th class="py-3 px-4 text-left font-semibold">Expense For</th>
                    <th class="py-3 px-4 text-right font-semibold">Amount</th>
                    <th class="py-3 px-4 text-left font-semibold">Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php while($row = mysqli_fetch_assoc($data)): ?>
                <tr class="tbl-row">
                    <td class="py-3 px-4 text-slate-300 text-sm"><?= date('d M Y', strtotime($row['expense_date'])) ?></td>
                    <td class="py-3 px-4 font-semibold text-rose-300"><?= htmlspecialchars($row['name']) ?></td>
                    <td class="py-3 px-4 text-slate-300"><?= htmlspecialchars($row['description']) ?></td>
                    <td class="py-3 px-4 text-right font-bold text-rose-300">₹ <?= number_format($row['amount']) ?></td>
                    <td class="py-3 px-4 text-slate-400 text-sm"><?= date('h:i A', strtotime($row['created_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
