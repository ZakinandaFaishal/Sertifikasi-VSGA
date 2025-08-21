<?php
// Memastikan hanya admin yang login yang bisa mengakses halaman ini
include 'auth_check.php';
include '../config/db_connect.php';

// --- PENGAMBILAN DATA UNTUK RINGKASAN ---

// 1. Menghitung total pengguna
$total_users_query = "SELECT COUNT(id) as total FROM users WHERE role = 'user'";
$users_result = mysqli_query($conn, $total_users_query);
$total_users = mysqli_fetch_assoc($users_result)['total'];

// 2. Menghitung total artikel
$total_articles_query = "SELECT COUNT(id) as total FROM articles";
$articles_result = mysqli_query($conn, $total_articles_query);
$total_articles = mysqli_fetch_assoc($articles_result)['total'];

// 3. Mengambil SEMUA artikel untuk ditampilkan di tabel
$all_articles_query = "SELECT id, title, category, created_at FROM articles ORDER BY created_at DESC";
$all_articles_result = mysqli_query($conn, $all_articles_query);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Digitalin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <!-- Header Dashboard -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
            <div class="flex items-center">
                <span class="mr-4 text-gray-600">Selamat datang Admin, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
                <a href="logout.php" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition duration-300 text-sm">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </div>

        <!-- Notifikasi Aksi -->
        <?php if (isset($_GET['status'])): ?>
            <div class="mb-4 p-4 rounded-md 
                <?php
                if ($_GET['status'] == 'success') echo 'bg-green-100 text-green-700';
                if ($_GET['status'] == 'updated') echo 'bg-blue-100 text-blue-700';
                if ($_GET['status'] == 'deleted') echo 'bg-yellow-100 text-yellow-700';
                ?>"
                role="alert">
                <?php
                if ($_GET['status'] == 'success') echo '<strong>Berhasil!</strong> Artikel baru telah ditambahkan.';
                if ($_GET['status'] == 'updated') echo '<strong>Berhasil!</strong> Artikel telah diperbarui.';
                if ($_GET['status'] == 'deleted') echo '<strong>Berhasil!</strong> Artikel telah dihapus.';
                ?>
            </div>
        <?php endif; ?>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card Statistik -->
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
                <i class="fas fa-users text-4xl text-blue-500"></i>
                <div class="ml-4">
                    <p class="text-gray-500">Total Pengguna</p>
                    <p class="text-2xl font-bold"><?php echo $total_users; ?></p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
                <i class="fas fa-newspaper text-4xl text-green-500"></i>
                <div class="ml-4">
                    <p class="text-gray-500">Total Artikel</p>
                    <p class="text-2xl font-bold"><?php echo $total_articles; ?></p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
                <i class="fas fa-eye text-4xl text-yellow-500"></i>
                <div class="ml-4">
                    <p class="text-gray-500">Pengunjung Hari Ini</p>
                    <p class="text-2xl font-bold">0</p> <!-- Data statis untuk contoh -->
                </div>
            </div>
        </div>

        <!-- Grid Utama: Form Upload & Daftar Artikel -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <!-- Kolom Kiri: Form Upload -->
            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md h-fit">
                <h2 class="text-xl font-semibold mb-4">Tambah Artikel Baru</h2>
                <form action="upload_process.php" method="post" enctype="multipart/form-data">
                    <!-- Form inputs (sama seperti sebelumnya) -->
                    <div class="mb-4 shadow-md">
                        <label for="title" class="block text-sm font-medium text-gray-700">Judul Artikel</label>
                        <input type="text" name="title" id="title" class="w-full border-gray-300 rounded-lg shadow-md mt-1 focus:ring-orange-500 focus:border-orange-500" required>
                    </div>
                    <div class="mb-4 shadow-md">
                        <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category" id="category" class="w-full border-gray-300 rounded-lg shadow-md mt-1 focus:ring-orange-500 focus:border-orange-500" required>
                            <option value="teknologi">Konsep Teknologi</option>
                            <option value="berita">Berita IT</option>
                            <option value="tips">Tips & Trik</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700">Konten</label>
                        <textarea name="content" id="content" rows="6" class="w-full border-gray-300 rounded-lg shadow-xl mt-1 focus:ring-orange-500 focus:border-orange-500" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="file_upload" class="block text-sm font-medium text-gray-700">Upload File Lampiran (Opsional)</label>
                        <input type="file" name="file_upload" id="file_upload" class="mt-2 text-sm">
                    </div>
                    <button type="submit" class="w-full px-5 py-3 bg-orange-600 text-white font-bold rounded-lg hover:bg-orange-700 transition duration-300">
                        <i class="fas fa-save mr-2"></i>Simpan Artikel
                    </button>
                </form>
            </div>

            <!-- Kolom Kanan: Daftar Semua Artikel -->
            <div class="lg:col-span-3 bg-white p-6 rounded-lg">
                <h2 class="text-xl font-semibold mb-4">Kelola Artikel</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Judul</th>
                                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Kategori</th>
                                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <?php if (mysqli_num_rows($all_articles_result) > 0): ?>
                                <?php while ($article = mysqli_fetch_assoc($all_articles_result)): ?>
                                    <tr class="border-b">
                                        <td class="py-3 px-4"><?php echo htmlspecialchars($article['title']); ?></td>
                                        <td class="py-3 px-4"><span class="bg-orange-100 text-orange-700 text-xs font-medium px-2 py-1 rounded-full"><?php echo htmlspecialchars(ucfirst($article['category'])); ?></span></td>
                                        <td class="py-3 px-4">
                                            <a href="edit_artikel.php?id=<?php echo $article['id']; ?>" class="text-blue-500 hover:text-blue-700 mr-3" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <a href="hapus_artikel_process.php?id=<?php echo $article['id']; ?>" class="text-red-500 hover:text-red-700" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4">Belum ada artikel yang ditambahkan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>