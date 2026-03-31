<?php
session_start();

if (isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true) {
    header('Location: manpower_edit.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // GANTI sesuai kebutuhan
    $admin_user = 'admin';
    $admin_pass = '12345';

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_username'] = $username;

        header('Location: manpower_edit.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[linear-gradient(135deg,#0f172a,#1e293b,#334155)] font-sans text-white">
    <main class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-md rounded-3xl border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-2xl">
            <h1 class="text-2xl font-bold text-white">Login Admin</h1>
            <p class="mt-2 text-sm text-white/70">Masuk untuk edit data manpower</p>

            <?php if ($error !== ''): ?>
                <div class="mt-4 rounded-2xl border border-red-400/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="mt-6 space-y-4">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        required
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                    Login
                </button>

                <a href="manpower.php"
                   class="block rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-center font-semibold text-white backdrop-blur-md transition hover:bg-white/20">
                    Kembali
                </a>
            </form>
        </div>
    </main>
</body>
</html>