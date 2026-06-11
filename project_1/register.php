<?php require("config.php");?>

<?php

$error = "";
if(isset($_POST['submit'])){
    if(empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password'])){
        $error = "Semua field harus diisi.";
    }else{
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
    
        $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $query = $connect->prepare($query);
    
        $query->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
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
    <title>Register</title>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="flex min-h-screen items-center justify-center px-6 py-12">
        <section class="w-full max-w-md rounded-lg bg-white p-8 shadow-sm">
            <div class="text-center">
                <h1 class="text-3xl font-bold">Register</h1>
                <p class="mt-2 text-sm text-slate-600">Buat akun baru untuk mulai menggunakan website.</p>
            </div>

            <?php if(!empty($error)): ?>
                <div class="mt-5 rounded-md bg-red-50 p-4">
                    <p class="text-sm text-red-600"><?= $error ?></p>
                </div>
            <?php endif; ?>

            <form action="register.php" method="post" class="mt-8 space-y-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Nama</label>
                    <input type="text" id="name" name="name" placeholder="Nama lengkap" class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" id="email" name="email" placeholder="nama@email.com" class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" id="password" name="password" placeholder="Buat password" class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 text-sm outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100">
                </div>

                <button name="submit" class="w-full rounded-md bg-emerald-700 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-800">Register</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="login.php" class="font-semibold text-emerald-700 hover:text-emerald-800">Login</a>
            </p>
        </section>
    </main>
</body>
</html>
