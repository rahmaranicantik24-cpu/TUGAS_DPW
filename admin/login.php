<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: produk.php');
        exit;
    }
    $error = 'Username atau password salah';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Piscok Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-amber-50">
    <form method="post" class="bg-white p-6 rounded-xl shadow w-80 space-y-3">
        <h1 class="text-xl font-bold">Login Admin</h1>
        <p class="text-red-600"><?= htmlspecialchars($error) ?></p>
        <input name="username" placeholder="Username" required class="w-full border rounded p-2">
        <input type="password" name="password" placeholder="Password" required class="w-full border rounded p-2">
        <button class="w-full bg-amber-600 text-white rounded p-2">Masuk</button>
    </form>
</body>
</html>