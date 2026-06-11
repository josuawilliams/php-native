<?php require("../config/db/db.php");


$stmt = $connect->query("SELECT * FROM tasks");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Task Manager App</title>
</head>

<body class="bg-white text-slate-800">
    <main class="mx-auto min-h-screen w-full max-w-6xl px-6 py-12">
        <h1 class="mb-12 text-center text-4xl font-semibold tracking-tight text-slate-800 md:text-5xl">
            Task Manager App
        </h1>

        <div class="mb-8 flex justify-end">
            <a
                href="create.php"
                class="rounded-md bg-blue-600 px-5 py-3 text-base font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                + Tambah Task
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-lg">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-950">
                        <th class="w-16 px-4 py-4 font-bold">#</th>
                        <th class="px-4 py-4 font-bold">Judul Task</th>
                        <th class="px-4 py-4 font-bold">Status</th>
                        <th class="px-4 py-4 font-bold">Dibuat pada</th>
                        <th class="px-4 py-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $index => $task) : ?>
                        <tr class="bg-slate-50">
                            <td class="px-4 py-5"><?= $index + 1 ?></td>
                            <td class="px-4 py-5"><?= $task['title'] ?></td>
                            <td class="px-4 py-5">
                                <span class="rounded-md bg-yellow-400 px-3 py-1 text-sm font-bold text-white">
                                    <?= ucfirst(str_replace("_", " ", $task['status']))  ?>
                                </span>
                            </td>
                            <td class="px-4 py-5"><?= date('d M Y H:i', strtotime($task['created_at'])) ?></td>
                            <td class="px-4 py-5">
                                <div class="flex gap-2">
                                    <a href="#" class="rounded-md bg-slate-600 px-4 py-2 text-base font-medium text-white transition hover:bg-slate-700">
                                        Edit
                                    </a>
                                    <a href="#" class="rounded-md bg-rose-500 px-4 py-2 text-base font-medium text-white transition hover:bg-rose-600">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>