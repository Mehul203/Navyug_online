<?php
session_start();

include "../db.php";   // ✅ DB FILE INCLUDE

// ADMIN LIST (READ ONLY) – Members view
$result = $conn->query(
    "SELECT id, username, created_at FROM admin_users ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Members – Navyug Online</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
.tbl-row { transition: background 0.2s ease; }
.tbl-row:hover { background: rgba(99, 102, 241, 0.08); }
</style>
</head>
<body class="bg-slate-900 min-h-screen p-4 md:p-6 text-slate-100">

<div class="max-w-5xl mx-auto rounded-2xl border border-slate-700 bg-slate-800/60 backdrop-blur shadow-xl overflow-hidden">

    <div class="flex items-center gap-3 p-6 border-b border-slate-700 bg-gradient-to-r from-indigo-600/20 to-indigo-800/20">
        <div class="h-10 w-10 rounded-xl bg-indigo-500/30 flex items-center justify-center text-indigo-300">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-white">Members</h2>
            <p class="text-xs text-slate-400">View-only – Admin users list</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-700/50 text-slate-200 text-sm">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">#</th>
                    <th class="py-3 px-4 text-left font-semibold">Username</th>
                    <th class="py-3 px-4 text-left font-semibold">Created At</th>
                    <th class="py-3 px-4 text-center font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr class="tbl-row">
                        <td class="py-3 px-4 text-slate-300"><?= $i++ ?></td>
                        <td class="py-3 px-4 font-semibold text-indigo-300">
                            <?= htmlspecialchars($row['username']) ?>
                        </td>
                        <td class="py-3 px-4 text-slate-400 text-sm">
                            <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 text-emerald-300 px-3 py-1 text-xs font-medium">
                                <i class="fa-solid fa-circle-check"></i> Active
                            </span>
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

    <p class="p-4 text-xs text-slate-500 border-t border-slate-700 flex items-center gap-2">
        <i class="fa-solid fa-info-circle text-slate-400"></i>
        This page is view-only. No changes are allowed.
    </p>

</div>

</body>
</html>
