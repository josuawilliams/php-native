<?php 
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
}

$query = "SELECT * FROM events ORDER BY date DESC";
$query = $connection->prepare($query);
$query->execute();
$events = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Dashboard</title>
</head>
<body class="min-h-screen bg-white text-slate-900">
    <main class="px-8 py-1">
        <div class="flex items-start justify-between gap-4">
            <h1 class="text-3xl font-bold leading-tight text-slate-900">Event Management - Admin Dashboard</h1>
            <a href="../logout.php" class="rounded-md bg-red-600 px-4 py-3 text-sm font-medium text-white hover:bg-red-700">Logout</a>
        </div>

        <a href="add_event.php" class="mt-8 inline-flex rounded-md bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700">Tambah Event Baru</a>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full border-collapse border border-slate-200 text-sm">
                <thead>
                    <tr class="bg-white text-center">
                        <th class="border border-slate-200 px-4 py-4 font-bold">Judul</th>
                        <th class="border border-slate-200 px-4 py-4 font-bold">Tanggal</th>
                        <th class="border border-slate-200 px-4 py-4 font-bold">Lokasi</th>
                        <th class="border border-slate-200 px-4 py-4 font-bold">Deskripsi</th>
                        <th class="border border-slate-200 px-4 py-4 font-bold">Harga Tiket</th>
                        <th class="border border-slate-200 px-4 py-4 font-bold">Gambar</th>
                        <th class="border border-slate-200 px-4 py-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($events)) : ?>
                        <?php foreach($events as $event) : ?>
                            <tr class="text-center align-middle">
                                <td class="border border-slate-200 px-4 py-4"><?= htmlspecialchars($event['title']); ?></td>
                                <td class="border border-slate-200 px-4 py-4"><?= htmlspecialchars($event['date']); ?></td>
                                <td class="border border-slate-200 px-4 py-4"><?= htmlspecialchars($event['location']); ?></td>
                                <td class="border border-slate-200 px-4 py-4"><?= htmlspecialchars($event['description']); ?></td>
                                <td class="border border-slate-200 px-4 py-4"> Rp <?= number_format($event['ticket_price'], 0, ',', '.'); ?></td>
                                <td class="border border-slate-200 px-4 py-4">
                                    <?php if(!empty($event['image'])) : ?>
                                        <img src="../uploads/<?= htmlspecialchars($event['image']); ?>" alt="Event img" class="mx-auto h-8 w-16 object-cover">
                                    <?php else : ?>
                                        <img src="" alt="Event img" class="mx-auto h-8 w-16 object-cover">
                                    <?php endif; ?>
                                </td>
                                <td class="border border-slate-200 px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="/admin/edit_event.php?id=<?= $event['id'] ?>" class="rounded bg-yellow-400 px-3 py-2 text-sm font-medium text-slate-900 hover:bg-yellow-500">Edit</a>
                                        <a href="/admin/delete_event.php?id=<?= $event['id'] ?>" class="rounded bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr class="text-center align-middle">
                            <td class="border border-slate-200 px-4 py-6"></td>
                            <td class="border border-slate-200 px-4 py-6"></td>
                            <td class="border border-slate-200 px-4 py-6"></td>
                            <td class="border border-slate-200 px-4 py-6"></td>
                            <td class="border border-slate-200 px-4 py-6">
                                <img src="" alt="Event img" class="mx-auto h-8 w-16 object-cover">
                            </td>
                            <td class="border border-slate-200 px-4 py-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="#" class="rounded bg-yellow-400 px-3 py-2 text-sm font-medium text-slate-900 hover:bg-yellow-500">Edit</a>
                                    <a href="/admin/delete_event.php?id=<? $event['id'] ?>" class="rounded bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
