<?php
include "../config/db.php";
session_start();

if(!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: dashboard.php");
}

$id = $_GET['id'];
$event = "SELECT * FROM events WHERE id = ?";
$event = $connection->prepare($event);
$event->execute([$id]);
$event = $event->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $price = $_POST['price'];

    //Image
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imageName);        
    }

    $query = "UPDATE events SET title = ?, description = ?, date = ?, location = ?, ticket_price = ?, image = ? WHERE id = ?";
    $query = $connection->prepare($query);
    $query->execute([
        $title,
        $description,
        $date,
        $location,
        $price,
        $imageName,
        $id
    ]);

    header("Location: dashboard.php");
    exit;
}       
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Event</title>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="min-h-screen px-3 py-2 sm:px-4">
        <section class="mx-auto max-w-6xl rounded-xl bg-white px-8 py-8 shadow-sm sm:px-12">
            <h1 class="text-3xl font-bold text-violet-950 sm:text-4xl">Edit Event</h1>

            <form action="edit_event.php?id=<?= $event['id']; ?>" method="post" enctype="multipart/form-data" class="mt-8 space-y-5">
                <div>
                    <label for="title" class="mb-1 block text-base font-medium text-slate-900">Judul Event</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?= htmlspecialchars($event['title']); ?>"
                        class="w-full rounded-md border border-slate-300 px-4 py-2 text-base text-slate-800 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <div>
                    <label for="description" class="mb-1 block text-base font-medium text-slate-900">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        value="<?= htmlspecialchars($event['description']); ?>"
                        class="w-full rounded-md border border-slate-300 px-4 py-3 text-base text-slate-800 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-200"
                    ></textarea>
                </div>

                <div>
                    <label for="date" class="mb-1 block text-base font-medium text-slate-900">Tanggal Event</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="<?= htmlspecialchars($event['date']); ?>"
                        class="w-full rounded-md border border-slate-300 px-4 py-2 text-base text-slate-800 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <div>
                    <label for="location" class="mb-1 block text-base font-medium text-slate-900">Lokasi Event</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="<?= htmlspecialchars($event['location']); ?>"
                        class="w-full rounded-md border border-slate-300 bg-blue-50 px-4 py-2 text-base text-slate-800 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <div>
                    <label for="price" class="mb-1 block text-base font-medium text-slate-900">Harga Tiket Event</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="<?= htmlspecialchars($event['ticket_price']); ?>"
                        class="w-full rounded-md border border-slate-300 px-4 py-2 text-base text-slate-800 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                <div>
                    <label for="image" class="mb-1 block text-base font-medium text-slate-900">Upload Gambar</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        value="<?= $event['image']; ?>"
                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-800 outline-none file:mr-4 file:rounded file:border file:border-slate-300 file:bg-white file:px-3 file:py-1 file:text-sm file:text-slate-800 focus:border-blue-400 focus:ring-4 focus:ring-blue-200"
                    >
                </div>

                <div class="flex items-center gap-3 pt-1">
                    <button type="submit" name="submit" class="rounded-md bg-green-700 px-5 py-2.5 text-base font-medium text-white hover:bg-green-800">Simpan</button>
                    <a href="dashboard.php" class="rounded-md bg-slate-600 px-5 py-2.5 text-base font-medium text-white hover:bg-slate-700">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>