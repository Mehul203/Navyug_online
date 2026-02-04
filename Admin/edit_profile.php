<?php
session_start();
include __DIR__ . "/../db.php";   // ✅ db.php admin folder ke bahar

/* ===== ADMIN LOGIN CHECK ===== */
if (!isset($_SESSION['admin']) || !isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$message = "";

/* ===== FETCH CURRENT ADMIN DATA (InfinityFree SAFE) ===== */
$stmt = $conn->prepare("SELECT username, password FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($username, $password_hash);
$stmt->fetch();
$stmt->close();

$current_username = $username ?? '';
$current_password_hash = $password_hash ?? '';

/* ===== UPDATE PASSWORD ===== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $old_password     = $_POST['old_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!password_verify($old_password, $current_password_hash)) {
        $message = "❌ Old password is incorrect!";
    } elseif (empty($new_password)) {
        $message = "❌ New password cannot be empty!";
    } elseif ($new_password !== $confirm_password) {
        $message = "❌ New passwords do not match!";
    } else {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

        $up = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $up->bind_param("si", $new_hash, $admin_id);
        $up->execute();
        $up->close();

        $message = "✅ Password updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Admin Profile</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-slate-950 flex items-center justify-center px-4 py-10 text-slate-100">

<style>
.input-focus:focus { box-shadow: 0 0 0 2px rgba(99,102,241,.4); }
.btn-update { transition: transform .2s ease, box-shadow .2s ease; }
.btn-update:hover { transform: scale(1.02); box-shadow: 0 15px 30px -10px rgba(99,102,241,.5); }
.btn-update:active { transform: scale(.98); }
</style>

<div class="w-full max-w-xl">
<div class="rounded-2xl border border-slate-800 bg-slate-900 shadow-xl">

<div class="h-1 bg-gradient-to-r from-indigo-500 via-sky-500 to-emerald-400"></div>

<div class="px-6 pt-6 pb-2 flex items-center gap-3">
    <div class="h-10 w-10 rounded-xl bg-indigo-500/20 border border-indigo-500/40 flex items-center justify-center">
        <i class="fa-solid fa-user-gear text-indigo-300"></i>
    </div>
    <div>
        <h1 class="text-lg font-semibold">Edit Admin Profile</h1>
        <p class="text-xs text-slate-400">Update password securely</p>
    </div>
</div>

<div class="px-6 pb-6 space-y-4">

<?php if ($message): ?>
<div class="text-xs rounded-xl border px-4 py-2.5 flex items-center gap-2
<?= (strpos($message,'✅') !== false)
? 'border-emerald-500/60 bg-emerald-500/10 text-emerald-200'
: 'border-rose-500/60 bg-rose-500/10 text-rose-200'; ?>">
<i class="fa-solid <?= (strpos($message,'✅') !== false) ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
<span><?= htmlspecialchars($message) ?></span>
</div>
<?php endif; ?>

<form method="post" class="space-y-4">

<!-- USERNAME -->
<div>
<label class="block text-xs text-slate-300 mb-1">Username</label>
<input type="text" readonly
value="<?= htmlspecialchars($current_username) ?>"
class="w-full rounded-xl border border-slate-700 bg-slate-900/60 text-slate-400 px-3 py-2.5 cursor-not-allowed">
</div>

<!-- CURRENT PASSWORD -->
<div>
<label class="block text-xs text-slate-300 mb-1">Current Password</label>
<input type="password" name="old_password" required
class="input-focus w-full rounded-xl border border-slate-700 bg-slate-900/60 px-3 py-2.5">
</div>

<!-- NEW PASSWORD -->
<div class="grid sm:grid-cols-2 gap-4">
<div>
<label class="block text-xs text-slate-300 mb-1">New Password</label>
<input type="password" name="new_password"
class="input-focus w-full rounded-xl border border-slate-700 bg-slate-900/60 px-3 py-2.5">
</div>

<div>
<label class="block text-xs text-slate-300 mb-1">Confirm Password</label>
<input type="password" name="confirm_password"
class="input-focus w-full rounded-xl border border-slate-700 bg-slate-900/60 px-3 py-2.5">
</div>
</div>

<button type="submit"
class="btn-update w-full rounded-xl bg-indigo-600 hover:bg-indigo-500 py-2.5 text-sm font-medium">
<i class="fa-solid fa-floppy-disk text-xs"></i> Update Password
</button>

</form>

</div>
</div>
</div>

</body>
</html>
