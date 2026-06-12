<?php 

include "config/db.php";
session_start();

$error = "";
if(isset($_POST['login'])){
    if(empty($_POST['email']) || empty($_POST['password'])){
        $error = "Please fill in all fields";
    } else {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = ?";
    $query = $connection->prepare($query);
    $query->execute([$email]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        if($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
    } else {
        $error = "Invalid username or password";
    }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login</title>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <section class="w-full max-w-md rounded-xl bg-white p-7 shadow-lg shadow-slate-200/70">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-blue-600">Welcome Back!</h1>
                <p class="mt-3 text-sm text-slate-700">Login with your email and password</p>
            </div>

            <?php if(!empty($error)) : ?>
                <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="post" class="mt-7 space-y-4">
                <input
                    type="email"
                    name="email"
                    placeholder="email"
                    class="w-full rounded-md border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                <input
                    type="password"
                    name="password"
                    placeholder="password"
                    class="w-full rounded-md border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                <button
                    type="submit"
                    name="login"
                    class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700"
                >
                    Login
                </button>
            </form>

            <a href="register.php" class="mt-3 block w-full rounded-md border border-slate-400 px-4 py-2.5 text-center text-sm text-slate-500 transition hover:bg-slate-50 hover:text-slate-700">
                Don't have an account? Register
            </a>
        </section>
    </main>
</body>
</html>
