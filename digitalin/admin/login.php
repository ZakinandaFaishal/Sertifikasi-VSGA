<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-md">
        <img class="w-100 h-100" src="../assets/images/logo.png" alt="">
        <h2 class="text-2xl font-bold text-center mb-6">Admin Login</h2>
        <form action="login_process.php" method="POST">
            <!-- Tambahkan notifikasi error jika ada -->
            <?php if (isset($_GET['error'])) {
                echo '<p class="text-red-500 text-sm text-center mb-4">' . htmlspecialchars($_GET['error']) . '</p>';
            } ?>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" required>
            </div>
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" required>
            </div>
            <button type="submit" class="w-full bg-gray-800 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-700">Login</button>
        </form>
    </div>
</body>

</html>