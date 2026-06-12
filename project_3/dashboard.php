<?php 

session_start();
include "./config/db.php";

if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit;}

    $query = "SELECT * FROM events WHERE date >= CURDATE() ORDER BY date ASC";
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
    <title>Daftar Events</title>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <nav class="border-b border-slate-200 bg-white shadow-sm">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a href="dashboard.php" class="text-2xl font-bold text-blue-600">EventKu</a>

            <div class="flex items-center gap-6">
                <div class="hidden items-center gap-5 text-sm font-medium text-slate-600 sm:flex">
                    <a href="dashboard.php" class="text-blue-600">Events</a>
                    <a href="#" class="hover:text-blue-600">Tickets</a>
                    <a href="#" class="hover:text-blue-600">Profile</a>
                </div>

                <a href="logout.php" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Logout</a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-5 py-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold leading-tight text-slate-900">Daftar Events</h1>
            <p class="mt-2 text-sm text-slate-600">Pilih event yang ingin kamu ikuti dan beli tiketnya.</p>
        </div>

        <section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php if(!empty($events)) : ?>
                <?php foreach($events as $event) : ?>
                    <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        <?php if(!empty($event['image'])) : ?>
                            <img src="uploads/<?= htmlspecialchars($event['image']); ?>" alt="Event img" class="h-64 w-full object-cover">
                        <?php else : ?>
                            <div class="flex h-64 w-full items-center justify-center bg-slate-100 text-sm text-slate-500">Event img</div>
                        <?php endif; ?>

                        <div class="p-5">
                            <h2 class="text-xl font-bold text-slate-900"><?= htmlspecialchars($event['title']); ?></h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600"><?= htmlspecialchars($event['description']); ?></p>

                            <div class="mt-5 space-y-3 text-sm text-slate-900">
                                <p><span class="font-bold">Tanggal:</span> <?= htmlspecialchars($event['date']); ?></p>
                                <p><span class="font-bold">Lokasi:</span> <?= htmlspecialchars($event['location']); ?></p>
                                <p><span class="font-bold">Harga Tiket:</span> Rp. <?= number_format($event['ticket_price'], 0, ',', '.'); ?></p>
                            </div>

                            <a href="#" class="mt-5 block w-full rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">Beli Tiket</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else : ?>
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="flex h-64 w-full items-center justify-center bg-slate-100 text-sm text-slate-500">Event img</div>
                    <div class="p-5">
                        <h2 class="text-xl font-bold text-slate-900">Jakarta Run Festival 2026</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Jakarta Color Run Festival 2026</p>

                        <div class="mt-5 space-y-3 text-sm text-slate-900">
                            <p><span class="font-bold">Tanggal:</span> 2026-08-17</p>
                            <p><span class="font-bold">Lokasi:</span> Jakarta Pusat</p>
                            <p><span class="font-bold">Harga Tiket:</span> Rp. 200.000</p>
                        </div>

                        <a href="#" class="mt-5 block w-full rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">Beli Tiket</a>
                    </div>
                </article>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
