<?php require("../config/db/db.php");

$error = "";
$suscess = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);

    if (empty($title) || empty($description) || empty($status)) {
        $error = "Semua field harus diisi.";
    } else {
        $query = "INSERT INTO tasks (title, description, status) VALUES (?,?,?)";
        $query = $connect->prepare($query);
        $query->execute([
            $title,
            $description,
            $status
        ]);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Tambah Task Baru</title>
</head>

<body class="bg-white text-slate-800">
    <main class="min-h-screen w-full px-7 py-10 md:px-14">
        <h1 class="mb-8 text-4xl font-semibold tracking-tight text-slate-800 md:text-5xl">
            Tambah Task Baru
        </h1>
        <?php if (!empty($error)): ?>
            <div class="mt-5 rounded-md bg-red-50 p-4">
                <p class="text-sm text-red-600"><?= $error ?></p>
            </div>
        <?php endif; ?>
        <a
            href="index.php"
            class="mb-6 inline-flex rounded-md bg-slate-600 px-5 py-3 text-base font-medium text-white shadow-sm transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
            &larr; Kembali ke daftar task
        </a>

        <form action="create.php" method="post" class="space-y-7">
            <div>
                <label for="title" class="mb-3 block text-base font-medium text-slate-700">
                    Judul Task
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="w-full rounded-md border border-slate-200 px-4 py-3 text-base text-slate-800 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label for="description" class="mb-3 block text-base font-medium text-slate-700">
                    Deskripsi Task
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    class="w-full resize-y rounded-md border border-slate-200 px-4 py-3 text-base text-slate-800 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>
            </div>

            <div>
                <label for="status" class="mb-3 block text-base font-medium text-slate-700">
                    Status
                </label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-base text-slate-700 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>

                </select>
            </div>

            <button
                type="submit"
                name="submit"
                class="rounded-md bg-blue-600 px-5 py-3 text-base font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Tambah Task
            </button>
        </form>
    </main>
</body>

</html>