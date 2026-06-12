<?php
include("config/db.php");
session_start();

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = "INSERT INTO users (username, email, password, role) VALUES (? ,? ,?, ?)";
    $query = $connection->prepare($query);


 if ($query->execute([
    $username,
    $email,
    password_hash($password, PASSWORD_DEFAULT),
    $role
])) {
    header("Location: login.php?msg=User registered successfully");
    // exit;
} else {
    echo "Failed to register user";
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
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <section class="w-full max-w-md rounded-xl bg-white p-7 shadow-lg shadow-slate-200/70">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-blue-600">Join the Event Now!</h1>
                <p class="mt-3 text-sm text-slate-700">Fill the form to register and be part of something special</p>
            </div>

            <form action="register.php" method="post" class="mt-7 space-y-4">
                <input
                    type="text"
                    name="username"
                    placeholder="username"
                    class="w-full rounded-md border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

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

                <select
    name="role"
    class="w-full rounded-md border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
>
    <option value="">Select Role</option>
    <option value="admin">Admin</option>
    <option value="user" selected>User</option>
</select>

                <button
                    type="submit"
                    name="register"
                    class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700"
                >
                    Register
                </button>
            </form>

            <a href="login.php" class="mt-3 block w-full rounded-md border border-slate-400 px-4 py-2.5 text-center text-sm text-slate-500 transition hover:bg-slate-50 hover:text-slate-700">
                Already Registered? Login
            </a>
        </section>
    </main>
</body>
</html>
