<?php
session_start();

/* ===== ADMIN LOGIN CHECK ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* ===== DB INCLUDE (admin folder ke bahar) ===== */
include "../db.php";

$message = "";
$pinVerified = false;

/* ===== FETCH PIN FROM DB ===== */
$pinQ = mysqli_query($conn, "SELECT pin FROM daily_pin WHERE id=1");
$pinRow = mysqli_fetch_assoc($pinQ);
$currentPin = $pinRow['pin'] ?? '1234';

/* ===== VERIFY PIN ===== */
if (isset($_POST['verify_pin'])) {
    if (trim($_POST['pin']) === trim($currentPin)) {
        $pinVerified = true;
    } else {
        $message = "❌ Wrong PIN";
    }
}

/* ===== CHANGE PIN ===== */
if (isset($_POST['change_pin'])) {
    $newPin = $_POST['new_pin'] ?? '';

    if (preg_match('/^[0-9]{4}$/', $newPin)) {
        mysqli_query($conn, "UPDATE daily_pin SET pin='$newPin' WHERE id=1");
        $message = "✅ PIN changed successfully";
    } else {
        $message = "❌ PIN must be exactly 4 digits";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Secure Member Control</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-slate-950 flex items-center justify-center p-6 text-slate-100">

<div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-5">

<h2 class="text-lg font-semibold text-center">
🔐 Secure Member Control
</h2>

<?php if ($message): ?>
<div class="text-sm text-center px-4 py-2 rounded-xl
<?php echo str_contains($message,'✅')
? 'bg-emerald-500/10 text-emerald-300'
: 'bg-rose-500/10 text-rose-300'; ?>">
<?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<?php if (!$pinVerified): ?>

<!-- PIN INPUT -->
<form method="post" class="space-y-4">
    <input type="password" name="pin" maxlength="4" required
    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-2
    text-center tracking-widest text-lg"
    placeholder="Enter 4-digit PIN">

    <button name="verify_pin"
    class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-500 py-2 font-medium">
    Unlock Page
    </button>
</form>

<?php else: ?>

<!-- MAIN ACTIONS -->
<div class="space-y-3">
    <a href="add_admin.php"
    class="block text-center rounded-xl bg-green-600 hover:bg-green-500 py-2 font-medium">
    ➕ Add Member
    </a>

    <a href="admin_list.php"
    class="block text-center rounded-xl bg-red-600 hover:bg-red-500 py-2 font-medium">
    ➖ Remove Member
    </a>
</div>

<!-- CHANGE PIN -->
<form method="post" class="pt-4 space-y-3 border-t border-slate-700">
    <input type="password" name="new_pin" maxlength="4" required
    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-2
    text-center tracking-widest"
    placeholder="New 4-digit PIN">

    <button name="change_pin"
    class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 py-2 font-medium">
    🔁 Change PIN
    </button>
</form>

<?php endif; ?>

</div>
</body>
</html>
