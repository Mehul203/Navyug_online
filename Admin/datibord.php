<?php
include "../db.php";

/* ===== DATES ===== */
$today        = date('Y-m-d');
$currentMonth = date('Y-m');
$currentYear  = date('Y');
$monthName    = date('F Y'); // e.g. August 2026

/* ===== TOTAL MEMBERS (ADMIN USERS) ===== */
$totalMembers = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(id) total FROM admin_users")
)['total'] ?? 0;

/* ===== INCOME ===== */
$totalIncome = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT SUM(amount) total FROM daily_income")
)['total'] ?? 0;

$dailyIncome = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT SUM(amount) total FROM daily_income WHERE income_date='$today'")
)['total'] ?? 0;

$monthlyIncome = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(amount) total 
        FROM daily_income 
        WHERE DATE_FORMAT(income_date,'%Y-%m')='$currentMonth'
    ")
)['total'] ?? 0;

$yearlyIncome = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(amount) total 
        FROM daily_income 
        WHERE YEAR(income_date)='$currentYear'
    ")
)['total'] ?? 0;

/* ===== EXPENSE ===== */
$totalExpense = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT SUM(amount) total FROM daily_expense")
)['total'] ?? 0;

$dailyExpense = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT SUM(amount) total FROM daily_expense WHERE expense_date='$today'")
)['total'] ?? 0;

$monthlyExpense = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(amount) total 
        FROM daily_expense 
        WHERE DATE_FORMAT(expense_date,'%Y-%m')='$currentMonth'
    ")
)['total'] ?? 0;

$yearlyExpense = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(amount) total 
        FROM daily_expense 
        WHERE YEAR(expense_date)='$currentYear'
    ")
)['total'] ?? 0;

/* ===== BALANCE ===== */
$netBalance = $totalIncome - $totalExpense;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard – Navyug Online</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
.dash-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.dash-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.3);
}
.slide-up { opacity: 0; animation: slideUp 0.5s ease forwards; }
@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>
</head>
<body class="bg-slate-900 min-h-screen p-4 md:p-6 text-slate-100">

<div class="max-w-6xl mx-auto space-y-6">

    <!-- ================= MEMBERS ================= -->
    <div class="dash-card slide-up bg-gradient-to-br from-indigo-600 to-indigo-800 p-6 rounded-2xl shadow-xl border border-indigo-500/30 text-center"
         style="animation-delay: 0.1s">
        <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 mb-3">
            <i class="fa-solid fa-users text-xl"></i>
        </div>
        <h4 class="text-lg font-bold text-indigo-100">Total Members</h4>
        <p class="text-4xl font-bold mt-2 text-white"><?= number_format($totalMembers) ?></p>
    </div>

    <!-- ================= INCOME ================= -->
    <div class="grid md:grid-cols-3 gap-6">
        <div class="dash-card slide-up bg-white/10 backdrop-blur border border-emerald-500/30 rounded-2xl p-6 text-center"
             style="animation-delay: 0.15s">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500/30 text-emerald-300 mb-2">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
            <h4 class="text-sm font-semibold text-emerald-200">Today Income</h4>
            <p class="text-2xl font-bold text-white mt-1">₹ <?= number_format($dailyIncome) ?></p>
        </div>

        <div class="dash-card slide-up bg-white/10 backdrop-blur border border-emerald-500/30 rounded-2xl p-6 text-center"
             style="animation-delay: 0.2s">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500/30 text-emerald-300 mb-2">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <h4 class="text-sm font-semibold text-emerald-200">
                Monthly Income <br>
                <span class="text-xs text-slate-400">(<?= $monthName ?>)</span>
            </h4>
            <p class="text-2xl font-bold text-white mt-1">₹ <?= number_format($monthlyIncome) ?></p>
        </div>

        <div class="dash-card slide-up bg-white/10 backdrop-blur border border-emerald-500/30 rounded-2xl p-6 text-center"
             style="animation-delay: 0.25s">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500/30 text-emerald-300 mb-2">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <h4 class="text-sm font-semibold text-emerald-200">Yearly Income</h4>
            <p class="text-2xl font-bold text-white mt-1">₹ <?= number_format($yearlyIncome) ?></p>
        </div>
    </div>

    <!-- ================= EXPENSE ================= -->
    <div class="grid md:grid-cols-3 gap-6">
        <div class="dash-card slide-up bg-white/10 backdrop-blur border border-rose-500/30 rounded-2xl p-6 text-center"
             style="animation-delay: 0.3s">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-rose-500/30 text-rose-300 mb-2">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <h4 class="text-sm font-semibold text-rose-200">Today Expense</h4>
            <p class="text-2xl font-bold text-white mt-1">₹ <?= number_format($dailyExpense) ?></p>
        </div>

        <div class="dash-card slide-up bg-white/10 backdrop-blur border border-rose-500/30 rounded-2xl p-6 text-center"
             style="animation-delay: 0.35s">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-rose-500/30 text-rose-300 mb-2">
                <i class="fa-solid fa-calendar-week"></i>
            </div>
            <h4 class="text-sm font-semibold text-rose-200">
                Monthly Expense <br>
                <span class="text-xs text-slate-400">(<?= $monthName ?>)</span>
            </h4>
            <p class="text-2xl font-bold text-white mt-1">₹ <?= number_format($monthlyExpense) ?></p>
        </div>

        <div class="dash-card slide-up bg-white/10 backdrop-blur border border-rose-500/30 rounded-2xl p-6 text-center"
             style="animation-delay: 0.4s">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-rose-500/30 text-rose-300 mb-2">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <h4 class="text-sm font-semibold text-rose-200">Yearly Expense</h4>
            <p class="text-2xl font-bold text-white mt-1">₹ <?= number_format($yearlyExpense) ?></p>
        </div>
    </div>

    <!-- ================= BALANCE ================= -->
    <div class="dash-card slide-up bg-gradient-to-br from-sky-600 to-sky-800 p-6 rounded-2xl shadow-xl border border-sky-500/30 text-center"
         style="animation-delay: 0.45s">
        <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 mb-3">
            <i class="fa-solid fa-scale-balanced text-xl"></i>
        </div>
        <h4 class="text-lg font-bold text-sky-100">Net Balance</h4>
        <p class="text-4xl font-bold mt-2 text-white">₹ <?= number_format($netBalance) ?></p>
    </div>

</div>

</body>
</html>
