<?php
session_start();
include 'config/db_connect.php';

// 1. Cek Autentikasi: Pastikan hanya pengguna yang sudah login yang bisa mengakses
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// 2. Ambil Data Pengguna
$userId = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama'];
$user_email = '';

// Query untuk mengambil email pengguna dari database
$sql = "SELECT email FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if ($user_data = mysqli_fetch_assoc($result)) {
    $user_email = $user_data['email'];
}
mysqli_stmt_close($stmt);

// 3. Sertakan Kerangka Tampilan (Sidebar, Navbar, dll.)
// Karena ini adalah halaman mandiri, kita panggil semua komponennya
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - Digitalin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Navbar Atas -->
            <?php include 'header.php'; ?>

            <!-- Area Konten Halaman Dashboard -->
            <main id="main-content" class="pt-20 md:ml-64 px-6 transition-all duration-300">
                <div class="container mx-auto">
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang, <?php echo htmlspecialchars($user_nama); ?>!</h1>
                    <p class="text-gray-600 mb-8">Ini adalah dasbor pribadi Anda. Kelola informasi profil dan lihat aktivitas Anda di sini.</p>

                    <!-- Grid Dashboard -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        <!-- Kolom Kiri: Profil Pengguna -->
                        <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md">
                            <div class="text-center">
                                <img src="https://placehold.co/150x150/ffedd5/f97316?text=<?php echo strtoupper(substr($user_nama, 0, 1)); ?>" alt="Avatar" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-orange-200">
                                <h2 class="text-xl font-semibold"><?php echo htmlspecialchars($user_nama); ?></h2>
                                <p class="text-gray-500"><?php echo htmlspecialchars($user_email); ?></p>
                            </div>
                            <hr class="my-6">
                            <div>
                                <h3 class="font-semibold mb-3">Informasi Akun</h3>
                                <button class="w-full text-left bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition duration-300">
                                    <i class="fas fa-edit mr-2"></i> Edit Profil
                                </button>
                                <button class="w-full text-left bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm mt-2 transition duration-300">
                                    <i class="fas fa-key mr-2"></i> Ubah Password
                                </button>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Aktivitas & Quick Links -->
                        <div class="lg:col-span-2 space-y-8">
                            <!-- Ringkasan Aktivitas -->
                            <div class="bg-white p-6 rounded-lg shadow-md">
                                <h3 class="text-xl font-semibold mb-4">Ringkasan Aktivitas</h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                                    <div class="bg-orange-50 p-4 rounded-lg">
                                        <p class="text-3xl font-bold text-orange-600">0</p>
                                        <p class="text-sm text-gray-600">Artikel Disimpan</p>
                                    </div>
                                    <div class="bg-orange-50 p-4 rounded-lg">
                                        <p class="text-3xl font-bold text-orange-600">0</p>
                                        <p class="text-sm text-gray-600">Komentar Dibuat</p>
                                    </div>
                                    <div class="bg-orange-50 p-4 rounded-lg">
                                        <p class="text-3xl font-bold text-orange-600">0</p>
                                        <p class="text-sm text-gray-600">Event Diikuti</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Links -->
                            <div class="bg-white p-6 rounded-lg shadow-md">
                                <h3 class="text-xl font-semibold mb-4">Akses Cepat</h3>
                                <div class="space-y-3">
                                    <a href="index.php?page=artikel" class="block bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium px-5 py-3 rounded-lg transition duration-300">
                                        <i class="fas fa-newspaper mr-3"></i> Jelajahi Artikel Terbaru
                                    </a>
                                    <a href="index.php?page=event" class="block bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium px-5 py-3 rounded-lg transition duration-300">
                                        <i class="fas fa-calendar-alt mr-3"></i> Lihat Event Mendatang
                                    </a>
                                    <a href="index.php?page=kontak" class="block bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium px-5 py-3 rounded-lg transition duration-300">
                                        <i class="fas fa-headset mr-3"></i> Hubungi Dukungan
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php // Kita tidak memerlukan modal login di halaman ini, jadi footer bisa kosong atau hanya berisi script. 
    ?>
    <script src="assets/js/script.js"></script>
</body>

</html>