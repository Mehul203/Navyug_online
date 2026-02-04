<?php
include "db.php";

// Site Configuration - Sab yahan se control hoga
$siteNameFirst = 'નવ';   // Nav
$siteNameRest = 'યુગ';   // Yug
$siteSubtitle = 'ઓનલાઇન';
$pageTitle = 'Navyug Online – Dashboard';
$siteTagline = 'Track your earnings in real-time';
$developerName = 'Solanki Mehul';
$currentYear = date('Y');
$adminLoginUrl = 'Admin/admin_login.php';

// ======================= DATABASE: Income & Expense =======================
$incomeData = [];
$expenseData = [];
$totalIncome = 0;
$totalExpense = 0;

// Full totals (sabhi records se)
$totRes = mysqli_query($conn, "SELECT SUM(amount) AS t FROM daily_income");
if ($totRes && $r = mysqli_fetch_assoc($totRes)) $totalIncome = (float)($r['t'] ?? 0);
$totRes = mysqli_query($conn, "SELECT SUM(amount) AS t FROM daily_expense");
if ($totRes && $r = mysqli_fetch_assoc($totRes)) $totalExpense = (float)($r['t'] ?? 0);
$balance = $totalIncome - $totalExpense;

// Fetch Income list (last 20)
$incomeResult = mysqli_query($conn, "
    SELECT d.*, a.username
    FROM daily_income d
    LEFT JOIN admin_users a ON a.id = d.member_id
    ORDER BY d.income_date DESC, d.created_at DESC
    LIMIT 20
");
if ($incomeResult) {
    while ($row = mysqli_fetch_assoc($incomeResult)) $incomeData[] = $row;
}

// Fetch Expense list (last 20)
$expenseResult = mysqli_query($conn, "
    SELECT e.*, m.name
    FROM daily_expense e
    LEFT JOIN members m ON m.id = e.member_id
    ORDER BY e.expense_date DESC, e.created_at DESC
    LIMIT 20
");
if ($expenseResult) {
    while ($row = mysqli_fetch_assoc($expenseResult)) $expenseData[] = $row;
}
?>
<!DOCTYPE html>
<html lang="gu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Noto+Sans+Gujarati:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- Tailwind Config -->
<script>
tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                'poppins': ['Poppins', 'sans-serif'],
                'gujarati': ['Noto Sans Gujarati', 'sans-serif'],
            },
            animation: {
                'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
                'gradient': 'gradient 8s ease infinite',
                'slide-up': 'slideUp 0.8s ease forwards',
                'slide-down': 'slideDown 1s ease forwards',
                'fade-in': 'fadeIn 1s ease forwards',
                'scale-in': 'scaleIn 0.5s ease forwards',
            },
            keyframes: {
                pulseGlow: {
                    '0%, 100%': { boxShadow: '0 0 20px rgba(56, 189, 248, 0.5)' },
                    '50%': { boxShadow: '0 0 40px rgba(56, 189, 248, 0.8)' },
                },
                gradient: {
                    '0%, 100%': { backgroundPosition: '0% 50%' },
                    '50%': { backgroundPosition: '100% 50%' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(30px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                slideDown: {
                    '0%': { transform: 'translateY(-40px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.8)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
            }
        }
    }
}
</script>

<style>
body {
    font-family: 'Poppins', sans-serif;
}

/* Animated Gradient Background */
.hero-gradient {
    background: linear-gradient(-45deg, #1e3a8a, #2563eb, #0891b2, #1e40af);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
}

/* Hover Card Effect */
.hover-card {
    transition: all 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Table Row Animation */
.table-row {
    opacity: 0;
    animation: slideUp 0.5s ease forwards;
}

/* Neon Glow Text */
.neon-text {
    text-shadow: 0 0 10px rgba(56, 189, 248, 0.8),
                 0 0 20px rgba(56, 189, 248, 0.6),
                 0 0 30px rgba(56, 189, 248, 0.4);
}

/* Underline Animation */
.animated-underline {
    width: 0;
    animation: expandWidth 1.5s ease forwards;
    animation-delay: 0.5s;
}
@keyframes expandWidth {
    to { width: 180px; }
}
</style>
</head>

<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">

<!-- ================= HEADER ================= -->
<section class="hero-gradient min-h-[40vh] flex items-center justify-center text-center relative overflow-hidden">
    
    <!-- Admin Button -->
    <a href="<?= htmlspecialchars($adminLoginUrl) ?>" class="absolute top-4 right-4 md:top-6 md:right-6 z-20 px-5 py-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white font-semibold rounded-lg border border-white/40 hover:border-white/60 transition-all duration-300 hover:scale-105 shadow-lg">
        Admin
    </a>
    
    <!-- Main Content -->
    <div class="relative z-10 px-4">
        
        <!-- Main Title -->
        <h1 class="font-gujarati text-5xl md:text-7xl font-bold mb-4 animate-slide-down">
            <span class="text-cyan-400 neon-text hover:text-cyan-300 transition-colors duration-300"><?= $siteNameFirst ?></span>
            <span class="text-white hover:text-cyan-50 transition-colors duration-300"><?= $siteNameRest ?></span>
        </h1>
        
        <!-- Animated Underline -->
        <div class="h-1 bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-400 mx-auto rounded-full animated-underline animate-pulse-glow"></div>
        
        <!-- Subtitle -->
        <div class="font-gujarati text-xl md:text-2xl text-cyan-100 tracking-[0.3em] mt-2 opacity-0 animate-fade-in" style="animation-delay: 0.8s;">
            <?= $siteSubtitle ?>
        </div>
    </div>
</section>

<!-- ================= SUMMARY CARDS ================= -->
<section class="py-6 px-4 -mt-8">
    <div class="max-w-5xl mx-auto">
        <div class="grid md:grid-cols-3 gap-4">
            <div class="hover-card bg-white rounded-2xl shadow-xl p-6 border-l-4 border-emerald-500 opacity-0 animate-slide-up" style="animation-delay: 0.2s;">
                <p class="text-emerald-600 text-sm font-semibold mb-1">Total Income</p>
                <p class="text-2xl font-bold text-gray-800">₹ <?= number_format($totalIncome) ?></p>
            </div>
            <div class="hover-card bg-white rounded-2xl shadow-xl p-6 border-l-4 border-rose-500 opacity-0 animate-slide-up" style="animation-delay: 0.3s;">
                <p class="text-rose-600 text-sm font-semibold mb-1">Total Expense</p>
                <p class="text-2xl font-bold text-gray-800">₹ <?= number_format($totalExpense) ?></p>
            </div>
            <div class="hover-card bg-white rounded-2xl shadow-xl p-6 border-l-4 border-indigo-500 opacity-0 animate-slide-up" style="animation-delay: 0.4s;">
                <p class="text-indigo-600 text-sm font-semibold mb-1">Balance</p>
                <p class="text-2xl font-bold <?= $balance >= 0 ? 'text-emerald-600' : 'text-rose-600' ?>">₹ <?= number_format($balance) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ================= INCOME & EXPENSE TABS ================= -->
<section class="py-6 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="hover-card bg-white rounded-3xl shadow-2xl overflow-hidden opacity-0 animate-slide-up" style="animation-delay: 0.5s;">
            
            <!-- Tabs Header -->
            <div class="flex border-b border-gray-200">
                <button type="button" onclick="showTab('income')" id="tab-income" class="tab-btn flex-1 py-4 px-6 font-semibold text-emerald-600 bg-emerald-50 border-b-2 border-emerald-500 transition-all">
                    <i class="fa-solid fa-chart-line mr-2"></i>Income
                </button>
                <button type="button" onclick="showTab('expense')" id="tab-expense" class="tab-btn flex-1 py-4 px-6 font-semibold text-gray-500 hover:bg-gray-50 border-b-2 border-transparent transition-all">
                    <i class="fa-solid fa-receipt mr-2"></i>Expense
                </button>
            </div>
            
            <!-- Income Panel -->
            <div id="panel-income" class="p-6">
                <div class="mb-4">
                    <h4 class="text-xl font-bold text-gray-800">Daily Income Records</h4>
                    <p class="text-gray-500 text-sm"><?= htmlspecialchars($siteTagline) ?></p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-100">
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">#</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">Date</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">Admin</th>
                                <th class="text-right py-3 px-4 text-gray-600 font-semibold">Amount</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($incomeData) > 0): ?>
                                <?php $i=1; foreach($incomeData as $row): ?>
                                <tr class="table-row border-b border-gray-50 hover:bg-emerald-50/50 transition-all duration-300 group">
                                    <td class="py-3 px-4">
                                        <span class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full inline-flex items-center justify-center font-semibold text-sm"><?= $i++ ?></span>
                                    </td>
                                    <td class="py-3 px-4 text-gray-700 font-medium"><?= date('d M Y', strtotime($row['income_date'])) ?></td>
                                    <td class="py-3 px-4 font-semibold text-indigo-600"><?= htmlspecialchars($row['username'] ?? '-') ?></td>
                                    <td class="py-3 px-4 text-right font-bold text-emerald-600">₹ <?= number_format($row['amount']) ?></td>
                                    <td class="py-3 px-4 text-gray-500 text-sm"><?= isset($row['created_at']) ? date('h:i A', strtotime($row['created_at'])) : '-' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="py-8 text-center text-gray-500">No income records yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white">
                                <td colspan="3" class="py-4 px-4 font-semibold">Total</td>
                                <td class="py-4 px-4 text-right font-bold text-xl">₹ <?= number_format($totalIncome) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <!-- Expense Panel -->
            <div id="panel-expense" class="p-6 hidden">
                <div class="mb-4">
                    <h4 class="text-xl font-bold text-gray-800">Daily Expense Records</h4>
                    <p class="text-gray-500 text-sm">All expense entries</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-100">
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">#</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">Date</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">Member</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">Expense For</th>
                                <th class="text-right py-3 px-4 text-gray-600 font-semibold">Amount</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-semibold">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($expenseData) > 0): ?>
                                <?php $j=1; foreach($expenseData as $row): ?>
                                <tr class="table-row border-b border-gray-50 hover:bg-rose-50/50 transition-all duration-300 group">
                                    <td class="py-3 px-4">
                                        <span class="w-8 h-8 bg-rose-100 text-rose-600 rounded-full inline-flex items-center justify-center font-semibold text-sm"><?= $j++ ?></span>
                                    </td>
                                    <td class="py-3 px-4 text-gray-700 font-medium"><?= date('d M Y', strtotime($row['expense_date'])) ?></td>
                                    <td class="py-3 px-4 font-semibold text-rose-600"><?= htmlspecialchars($row['name'] ?? '-') ?></td>
                                    <td class="py-3 px-4 text-gray-600"><?= htmlspecialchars($row['description'] ?? '-') ?></td>
                                    <td class="py-3 px-4 text-right font-bold text-rose-600">₹ <?= number_format($row['amount']) ?></td>
                                    <td class="py-3 px-4 text-gray-500 text-sm"><?= isset($row['created_at']) ? date('h:i A', strtotime($row['created_at'])) : '-' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="py-8 text-center text-gray-500">No expense records yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gradient-to-r from-rose-600 to-pink-600 text-white">
                                <td colspan="4" class="py-4 px-4 font-semibold">Total</td>
                                <td class="py-4 px-4 text-right font-bold text-xl">₹ <?= number_format($totalExpense) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function showTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('text-emerald-600', 'bg-emerald-50', 'border-emerald-500', 'text-rose-600', 'bg-rose-50', 'border-rose-500');
        b.classList.add('text-gray-500', 'border-transparent');
    });
    document.querySelectorAll('[id^="panel-"]').forEach(p => p.classList.add('hidden'));
    
    if (tab === 'income') {
        const btn = document.getElementById('tab-income');
        btn.classList.add('text-emerald-600', 'bg-emerald-50', 'border-emerald-500');
        btn.classList.remove('text-gray-500', 'border-transparent');
        document.getElementById('panel-income').classList.remove('hidden');
    } else {
        const btn = document.getElementById('tab-expense');
        btn.classList.add('text-rose-600', 'bg-rose-50', 'border-rose-500');
        btn.classList.remove('text-gray-500', 'border-transparent');
        document.getElementById('panel-expense').classList.remove('hidden');
    }
}
</script>
<!-- ================= FOOTER ================= -->
<footer class="bg-gradient-to-r from-gray-900 to-blue-900 text-white py-8 mt-8">
    <div class="max-w-4xl mx-auto px-4 text-center">
        
        <h3 class="font-gujarati text-2xl font-bold mb-2">
            <span class="text-cyan-400"><?= $siteNameFirst ?></span><?= $siteNameRest ?> <span class="text-cyan-400"><?= $siteSubtitle ?></span>
        </h3>

        <p class="text-gray-400 text-sm mb-2">
            © <?= $currentYear ?> Navyug Online. All rights reserved.
        </p>

        <!-- Developer Name -->
        <p class="text-gray-500 text-sm">
            Developed by 
            <span class="text-cyan-400 font-semibold hover:text-cyan-300 transition">
                <?= htmlspecialchars($developerName) ?>
            </span>
        </p>

    </div>
</footer>


</body>
</html>
