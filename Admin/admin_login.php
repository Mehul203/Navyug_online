<?php
session_start();

/* ===== DB INCLUDE (admin folder ke bahar) ===== */
include "../db.php";

/* ===== LOGIN LOGIC ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, username, password
         FROM admin_users
         WHERE username = ?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $admin  = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {

        // ✅ REQUIRED SESSIONS
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin']      = $admin['username'];
        $_SESSION['admin_name'] = $admin['username']; // name ke badle username

        // 🔒 TEMP ROLE LOGIC (sirf ranjit = super admin)
        $_SESSION['role'] = ($admin['username'] === 'ranjit')
                            ? 'super_admin'
                            : 'admin';

        header("Location: index.php");
        exit;

    } else {
        $error = "❌ Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login – Navyug Online</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; }
.login-bg {
    background: linear-gradient(-45deg,#0f172a,#1e3a8a,#2563eb,#0c4a6e);
    background-size:400% 400%;
    animation:gradient 12s ease infinite;
}
@keyframes gradient {
    0%,100%{background-position:0% 50%}
    50%{background-position:100% 50%}
}
.input-focus:focus {
    box-shadow:0 0 0 3px rgba(99,102,241,.3);
}
</style>
</head>

<body class="min-h-screen login-bg flex items-center justify-center p-4">

<div class="w-full max-w-md bg-white/95 backdrop-blur rounded-3xl shadow-2xl p-8">

<div class="text-center mb-8">
    <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-white mb-4">
        <i class="fa-solid fa-lock text-xl"></i>
    </div>
    <h1 class="text-2xl font-bold text-slate-800">Admin Login</h1>
    <p class="text-slate-500 text-sm">Navyug Online – Control Panel</p>
</div>

<?php if (!empty($error)): ?>
<div class="mb-6 flex items-center gap-2 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-red-700 text-sm">
    <i class="fa-solid fa-circle-exclamation"></i>
    <span><?= htmlspecialchars($error) ?></span>
</div>
<?php endif; ?>

<form method="POST" autocomplete="off" class="space-y-5">

<div>
<label class="block text-sm font-medium text-slate-700 mb-2">Username</label>
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
<i class="fa-solid fa-user"></i>
</span>
<input type="text" name="username" required
class="input-focus w-full rounded-xl border border-slate-300 bg-slate-50 pl-10 pr-4 py-3 focus:border-indigo-500 focus:outline-none"
placeholder="Enter username">
</div>
</div>

<div>
<label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
<i class="fa-solid fa-key"></i>
</span>
<input type="password" name="password" required
class="input-focus w-full rounded-xl border border-slate-300 bg-slate-50 pl-10 pr-4 py-3 focus:border-indigo-500 focus:outline-none"
placeholder="Enter password">
</div>
</div>

<button type="submit"
class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white hover:bg-indigo-500 focus:ring-2 focus:ring-indigo-400">
<i class="fa-solid fa-right-to-bracket mr-2"></i> Login
</button>

</form>
</div>

</body>
</html>
