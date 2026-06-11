<?php session_start(); 
if (isset($_GET['logout'])) {
    session_unset();      // hapus semua session
    session_destroy();    // hancurkan session

    header("Location: index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Welcome to the Jungle</title>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <nav class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="#" class="text-xl font-bold text-slate-900">My Website</a>
            <div class="flex items-center gap-8">
                <div class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                    <a href="#" class="hover:text-slate-900">Home</a>
                    <a href="#" class="hover:text-slate-900">About</a>
                    <a href="#" class="hover:text-slate-900">Contact</a>
                    <a href="login.php" class="hover:text-slate-900">Login</a>
                    <a href="register.php" class="hover:text-slate-900">Register</a>
                </div>
            <?php if(isset($_SESSION['name'])): ?>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-slate-700">Halo, <?= $_SESSION['name'] ?>!</span>
                    <a href="?logout=1" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Logout</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </nav>

    <main>
        <section class="mx-auto flex min-h-[calc(100vh-152px)] max-w-6xl items-center px-6 py-20 text-center">
            <div class="mx-auto max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-widest text-emerald-700">Adventure starts here</p>
                <h1 class="mt-5 text-5xl font-bold leading-tight text-slate-950 md:text-7xl">Welcome to the Jungle</h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600">Explore a bold new experience built with clean HTML and Tailwind CSS.</p>
                <a href="#" class="mt-8 inline-flex rounded-md bg-emerald-700 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-emerald-800">Start Now</a>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-6 py-6 text-sm text-slate-600 md:flex-row">
            <p>&copy; 2026 My Website. All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a href="#" class="hover:text-slate-900">Privacy</a>
                <a href="#" class="hover:text-slate-900">Terms</a>
                <a href="#" class="hover:text-slate-900">Support</a>
            </div>
        </div>
    </footer>
</body>
</html>
