<?php
session_start();

/* ===== LOGIN CHECK ===== */
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* ===== SUPER ADMIN LOGIC (USERNAME BASED) ===== */
$role = ($_SESSION['admin'] === 'ranjit') ? 'super_admin' : 'admin';

/* Display name */
$adminName = $_SESSION['admin_name'] ?? 'Ranjit Vaghela';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/jpeg" href="logo/navyug.jpeg">
<title>Navyug Online – Admin Panel</title>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body { margin:0; background:#020617; }
.sidebar-link { transition:.2s; border-left:2px solid transparent; }
.sidebar-link:hover { background:rgba(99,102,241,.15); border-left-color:rgba(99,102,241,.6); }
.active-link { border-left:2px solid rgb(99,102,241); }
.logout-btn:hover { transform:scale(1.02); box-shadow:0 10px 25px -5px rgba(225,29,72,.4); }
</style>
</head>

<body class="text-slate-100">

<div class="flex min-h-screen">

<!-- ================= SIDEBAR ================= -->
<aside class="hidden md:flex md:flex-col w-64 bg-slate-950 border-r border-slate-800">

<!-- LOGO / ADMIN INFO -->
<div class="px-5 py-4 border-b border-slate-800 flex items-center gap-3">
    <img src="logo/navyug.jpeg"
         class="h-9 w-9 rounded-xl bg-slate-900 border border-slate-700">
    <div>
        <p class="text-sm font-semibold">Admin Panel</p>
        <p class="text-[11px] text-slate-400">Control Center</p>
        <p class="text-[12px] text-indigo-400 font-semibold mt-0.5">
            👤 <?= htmlspecialchars($adminName) ?>
        </p>
    </div>
</div>

<!-- NAVIGATION -->
<nav class="flex-1 py-4 space-y-1 text-[13px]" id="sidebarNav">

<!-- DASHBOARD -->
<a href="datibord.php" target="adminFrame"
class="flex items-center gap-3 px-4 py-2.5 bg-indigo-500/20 border-l-2 border-indigo-400 rounded-r-xl active-link">
<span class="h-7 w-7 flex items-center justify-center rounded-lg bg-indigo-500/40">
<i class="fa-solid fa-gauge-high"></i>
</span>
<span>Dashboard</span>
</a>
<!-- HOME -->
<a href="../index.php" target="adminFrame"
class="flex items-center gap-3 px-4 py-2.5 bg-indigo-500/20 border-l-2 border-indigo-400 rounded-r-xl active-link">
    <span class="h-7 w-7 flex items-center justify-center rounded-lg bg-indigo-500/40">
        <i class="fa-solid fa-house"></i>
    </span>
    <span>Home</span>
</a>

<!-- 🔵 SUPER ADMIN BUTTON (NAVIGATION ME ADD) -->
<?php if ($role === 'super_admin') { ?>
<a href="admin_manage.php" target="adminFrame"
class="flex items-center gap-3 px-4 py-2.5 rounded-r-xl
       bg-blue-600/20 border-l-2 border-blue-500 hover:bg-blue-600/30">
<span class="h-7 w-7 flex items-center justify-center rounded-lg bg-blue-600/40 text-blue-300">
<i class="fa-solid fa-user-shield"></i>
</span>
<span class="text-blue-300 font-semibold">
    Admin Management
</span>
</a>
<?php } ?>

<!-- MEMBERS -->
<p class="px-4 mt-6 mb-2 text-[11px] text-slate-400 uppercase">Members</p>

<a href="member_add.php" target="adminFrame"
class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-r-xl">
<span class="h-7 w-7 flex items-center justify-center rounded-lg bg-slate-800">
<i class="fa-solid fa-users"></i>
</span>
<span>Member</span>
</a>

<a href="income_add.php" target="adminFrame"
class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-r-xl">
<span class="h-7 w-7 flex items-center justify-center rounded-lg bg-slate-800">
<i class="fa-solid fa-indian-rupee-sign"></i>
</span>
<span>Add Daily Income</span>
</a>

<a href="expense_add.php" target="adminFrame"
class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-r-xl">
<span class="h-7 w-7 flex items-center justify-center rounded-lg bg-slate-800">
<i class="fa-solid fa-money-bill-wave"></i>
</span>
<span>Add Expense</span>
</a>
<!-- INCOME VIEW -->
<a href="income_list.php" target="adminFrame"
class="flex items-center gap-3 px-4 py-2.5 bg-green-500/20 border-l-2 border-green-400 rounded-r-xl hover:bg-green-500/30 transition">
    <span class="h-7 w-7 flex items-center justify-center rounded-lg bg-green-500/40">
        <i class="fa-solid fa-chart-line"></i>
    </span>
    <span>Income View</span>
</a>


<!-- ACCOUNT -->
<p class="px-4 mt-6 mb-2 text-[11px] text-slate-400 uppercase">Account</p>

<a href="edit_profile.php" target="adminFrame"
class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-r-xl">
<span class="h-7 w-7 flex items-center justify-center rounded-lg bg-slate-800">
<i class="fa-solid fa-user-pen"></i>
</span>
<span>Edit Profile</span>
</a>
<!-- MANAGE ADMIN (SAME DESIGN) -->
<a href="manage_member.php" target="adminFrame"
class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-r-xl">
    <span class="h-7 w-7 flex items-center justify-center rounded-lg bg-slate-800">
        <i class="fa-solid fa-user-shield"></i>
    </span>
    <span>Manage Admin</span>
</a>
</nav>

<!-- LOGOUT -->
<div class="px-4 py-4 border-t border-slate-800">
<a href="logout.php"
class="logout-btn flex items-center justify-center gap-2 rounded-xl bg-rose-600 hover:bg-rose-700 py-2.5 text-white">
<i class="fa-solid fa-right-from-bracket"></i>
<span>Logout</span>
</a>
</div>

</aside>

<!-- ================= MAIN ================= -->
<main class="flex-1 flex flex-col">

<header class="md:hidden flex items-center gap-3 px-4 py-3 border-b border-slate-800">
<img src="logo/navyug.jpeg" class="h-8 w-8 rounded-xl">
<div>
<p class="text-sm font-semibold">Admin Panel</p>
<p class="text-[11px] text-slate-400"><?= htmlspecialchars($adminName) ?></p>
</div>
</header>

<div class="flex-1 bg-slate-900">
<iframe name="adminFrame" src="datibord.php" class="w-full h-full border-0"></iframe>
</div>

</main>
</div>

<script>
document.querySelectorAll('#sidebarNav a').forEach(link=>{
link.onclick=()=> {
document.querySelectorAll('#sidebarNav a')
.forEach(l=>l.classList.remove('bg-indigo-500/20','border-indigo-400'));
link.classList.add('bg-indigo-500/20','border-indigo-400');
};
});
</script>

</body>
</html>
