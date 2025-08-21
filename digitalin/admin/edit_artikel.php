<?php
include 'auth_check.php';
include '../config/db_connect.php';

// Ambil ID artikel dari URL
$id = intval($_GET['id']);

// Ambil data artikel yang akan diedit dari database
$sql = "SELECT * FROM articles WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$article = mysqli_fetch_assoc($result);

if (!$article) {
    echo "Artikel tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Artikel - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Edit Artikel</h1>

        <div class="bg-white p-8 rounded-lg shadow-md">
            <form action="update_artikel_process.php" method="post" enctype="multipart/form-data">
                <!-- Tambahkan input tersembunyi untuk menyimpan ID artikel -->
                <input type="hidden" name="id" value="<?php echo $article['id']; ?>">

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul Artikel</label>
                    <input type="text" name="title" id="title" class="w-full border-gray-300 rounded-lg mt-1" value="<?php echo htmlspecialchars($article['title']); ?>" required>
                </div>
                <div class="mb-4">
                    <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
                    <select name="category" id="category" class="w-full border-gray-300 rounded-lg mt-1" required>
                        <option value="teknologi" <?php if ($article['category'] == 'teknologi') echo 'selected'; ?>>Konsep Teknologi</option>
                        <option value="berita" <?php if ($article['category'] == 'berita') echo 'selected'; ?>>Berita IT</option>
                        <option value="tips" <?php if ($article['category'] == 'tips') echo 'selected'; ?>>Tips & Trik</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700">Konten</label>
                    <textarea name="content" id="content" rows="8" class="w-full border-gray-300 rounded-lg mt-1" required><?php echo htmlspecialchars($article['content']); ?></textarea>
                </div>
                <div class="flex items-center space-x-4">
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700">Simpan Perubahan</button>
                    <a href="index.php" class="px-6 py-2 bg-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-300">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>