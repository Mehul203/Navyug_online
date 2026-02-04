<?php
session_start();

/* ===== DB INCLUDE (admin folder ke bahar) ===== */
include "../db.php";

/* ===== BASIC LOGIN CHECK (OPTIONAL BUT SAFE) ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// 🔴 DELETE ADMIN
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];

    if ($_SESSION['admin_id'] == $delete_id) {
        $error = "❌ You cannot delete your own account";
    } else {
        $stmt = $conn->prepare("DELETE FROM admin_users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        header("Location: admin_list.php");
        exit;
    }
}

// ADMIN LIST
$result = $conn->query("SELECT id, username, created_at FROM admin_users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Users List – Navyug Online</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
.tbl-row { transition: background 0.2s ease; }
.tbl-row:hover { background: rgba(99, 102, 241, 0.08); }
.btn-add { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.btn-add:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4); }
.btn-remove { transition: transform 0.2s ease, opacity 0.2s ease; }
.btn-remove:hover { transform: scale(1.05); opacity: 0.9; }
</style>
</head>

<body class="bg-slate-900 min-h-screen p-4 md:p-6 text-slate-100">

<div class="max-w-5xl mx-auto rounded-2xl border border-slate-700 bg-slate-800/60 backdrop-blur shadow-xl overflow-hidden">

    <div class="flex items-center justify-between p-6 border-b border-slate-700">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-xl bg-indigo-500/30 flex items-center justify-center text-indigo-300">
                <i class="fa-solid fa-users-gear"></i>
            </div>
            <h2 class="text-xl font-bold text-white">Admin Users</h2>
        </div>
        <a href="add_admin.php"
           class="btn-add inline-flex items-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2.5 font-medium text-sm">
            <i class="fa-solid fa-plus"></i> Add Admin
        </a>
    </div>

    <?php if (!empty($error)): ?>
    <div class="mx-6 mt-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 text-sm flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation"></i>
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-700/50 text-slate-200 text-left text-sm">
                <tr>
                    <th class="py-3 px-4 font-semibold">#</th>
                    <th class="py-3 px-4 font-semibold">Username</th>
                    <th class="py-3 px-4 font-semibold">Created At</th>
                    <th class="py-3 px-4 text-center font-semibold">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $i=1; while($row = $result->fetch_assoc()): ?>
                    <tr class="tbl-row">
                        <td class="py-3 px-4 text-slate-300"><?= $i++ ?></td>
                        <td class="py-3 px-4 font-semibold text-indigo-300">
                            <?= htmlspecialchars($row['username']) ?>
                        </td>
                        <td class="py-3 px-4 text-slate-400 text-sm">
                            <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <?php if ($_SESSION['admin_id'] != $row['id']): ?>
                                <a href="?delete=<?= $row['id'] ?>"
                                   onclick="return confirm('Are you sure you want to remove this admin?')"
                                   class="btn-remove inline-flex items-center gap-1 rounded-lg bg-rose-600 hover:bg-rose-500 text-white px-3 py-1.5 text-sm">
                                    <i class="fa-solid fa-trash text-xs"></i> Remove
                                </a>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 text-emerald-300 px-3 py-1 text-xs">
                                    <i class="fa-solid fa-circle-check"></i> Logged In
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-10 text-slate-500">
                            No admin users found
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
