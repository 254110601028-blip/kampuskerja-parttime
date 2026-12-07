<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['mahasiswa'])) {
    header("location: ../");
    exit;
} else {
    require_once '../config.php';
    $db = new Database();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Mahasiswa - KampusKerja</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <span class="font-bold text-lg text-indigo-600">KampusKerja</span>
            <a href="index.php?page=lowongan" class="text-sm font-semibold text-slate-700 hover:text-indigo-600">Lowongan</a>
            <a href="index.php?page=riwayat" class="text-sm font-semibold text-slate-700 hover:text-indigo-600">Riwayat Lamaran</a>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-slate-600">Halo, <b><?= htmlspecialchars($_SESSION['nama']) ?></b></span>
            <a href="../logout.php" class="text-sm bg-red-50 text-red-600 px-3 py-1.5 rounded-xl hover:bg-red-100 font-medium">Logout</a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        <?php include 'route.php'; ?>
    </main>
</body>
</html>