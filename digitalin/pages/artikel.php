<?php
include 'config/db_connect.php';

// Ambil kategori dari URL, jika ada
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';
$judul_halaman = "Semua Artikel";

// Query dasar untuk mengambil semua artikel
$sql = "SELECT * FROM articles ORDER BY created_at DESC";

// Jika ada kategori yang dipilih, filter query-nya
if (!empty($kategori)) {
    $sql = "SELECT * FROM articles WHERE category = '$kategori' ORDER BY created_at DESC";

    // Mengubah judul halaman sesuai kategori
    switch ($kategori) {
        case 'teknologi':
            $judul_halaman = "Artikel: Konsep Teknologi";
            break;
        case 'berita':
            $judul_halaman = "Artikel: Berita IT Terbaru";
            break;
        case 'tips':
            $judul_halaman = "Artikel: Tips & Trik";
            break;
        default:
            $judul_halaman = "Artikel Kategori: " . ucfirst($kategori);
            break;
    }
}



$result = mysqli_query($conn, $sql);
?>

<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8 border-b pb-4"><?php echo $judul_halaman; ?></h1>

    <div class="space-y-8">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <!-- Card untuk setiap artikel -->
                <article class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl font-semibold mb-2 text-orange-700">
                        <a href="index.php?page=detail_artikel&id=<?php echo $row['id']; ?>">
                            <?php echo $row['title']; ?>
                        </a>
                    </h2>
                    <div class="text-sm text-gray-500 mb-4">
                        <span><i class="fas fa-tag mr-1"></i> Kategori: <?php echo htmlspecialchars(ucfirst($row['category'])); ?></span>
                        <span class="mx-2">|</span>
                        <span><i class="fas fa-calendar-alt mr-1"></i> Diterbitkan pada: <?php echo date('d F Y', strtotime($row['created_at'])); ?></span>
                    </div>
                    <div class="text-gray-700 leading-relaxed mb-4 text-justify">
                        <!-- Menampilkan konten, nl2br mengubah baris baru menjadi tag <br> -->
                        <?php echo nl2br(htmlspecialchars($row['content'])); ?>
                    </div>

                    <?php if ($row['file_path']): ?>
                        <div class="mt-4 pt-4 border-t">
                            <a href="<?php echo htmlspecialchars(str_replace('../', '', $row['file_path'])); ?>" download class="inline-block bg-orange-100 text-orange-700 font-semibold px-4 py-2 rounded-lg hover:bg-orange-200 transition duration-300 text-sm">
                                <i class="fas fa-download mr-2"></i>Unduh File Lampiran
                            </a>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <!-- Pesan jika tidak ada artikel -->
            <div class="bg-white text-center p-8 rounded-lg shadow-md">
                <i class="fas fa-folder-open text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700">Belum Ada Artikel</h3>
                <p class="text-gray-500 mt-2">Saat ini belum ada artikel yang tersedia di kategori ini. Silakan cek kembali nanti.</p>
            </div>
        <?php endif; ?>
    </div>
</div>