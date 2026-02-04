<?php
session_start();
include "../db.php";   // ✅ DB FILE INCLUDE

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Check if admin already exists
    $check = $conn->prepare("SELECT id FROM admin_users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        $message = "❌ Admin username already exists.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "INSERT INTO admin_users (username, password) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $username, $hashed_password);

        if ($stmt->execute()) {
            $message = "✅ Admin created successfully!";
        } else {
            $message = "❌ Error creating admin.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin – Navyug Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .form-card:hover { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .input-focus:focus { box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25); }
        .btn-add { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .btn-add:hover { transform: scale(1.02); box-shadow: 0 10px 25px -5px rgba(34, 197, 94, 0.4); }
        .btn-add:active { transform: scale(0.98); }
    </style>
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4 text-slate-100">

<div class="form-card w-full max-w-md rounded-2xl border border-slate-700 bg-slate-800/80 backdrop-blur shadow-xl p-6 md:p-8">

    <div class="flex items-center gap-3 mb-6">
        <div class="h-11 w-11 rounded-xl bg-indigo-500/30 flex items-center justify-center text-indigo-300">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-white">Add New Admin</h1>
            <p class="text-xs text-slate-400">Create a new admin user</p>
        </div>
    </div>

    <?php if (!empty($message)) : ?>
        <div class="mb-6 rounded-xl border px-4 py-3 text-sm flex items-center gap-2
             <?= str_contains($message, '✅') ? 'border-emerald-500/50 bg-emerald-500/10 text-emerald-200' : 'border-rose-500/50 bg-rose-500/10 text-rose-200'; ?>">
            <i class="fa-solid <?= str_contains($message, '✅') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
            <span><?= htmlspecialchars($message) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Admin Username</label>
            <input type="text" name="username" required
                   class="input-focus w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-indigo-500 focus:outline-none transition"
                   placeholder="Enter admin username">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Admin Password</label>
            <input type="password" name="password" required
                   class="input-focus w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-indigo-500 focus:outline-none transition"
                   placeholder="Enter admin password">
        </div>

        <button type="submit" class="btn-add w-full rounded-xl bg-emerald-600 hover:bg-emerald-500 py-2.5 font-semibold text-white flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i> Add Admin
        </button>
    </form>

</div>

</body>
</html>
