<?php
// 1. Sertakan file koneksi database
include 'config/db_connect.php';

// 2. Periksa apakah 'id' ada di URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

// 3. Amankan input ID
$id = mysqli_real_escape_string($conn, $_GET['id']);

// 4. Ambil artikel spesifik berdasarkan ID
$sql = "SELECT * FROM articles WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$article = mysqli_fetch_assoc($result);

// 5. Jika tidak ada artikel
if (!$article) {
    die('Artikel tidak ditemukan.');
}

// --- Logika kategori untuk link kembali ---
$kategori_valid = ['berita', 'teknologi', 'tips'];

// Ambil kategori dari URL kalau ada
if (isset($_GET['kategori']) && in_array($_GET['kategori'], $kategori_valid)) {
    $kategori = $_GET['kategori'];
} else {
    // Kalau tidak ada di URL, ambil dari database artikel (lebih akurat)
    $kategori = in_array($article['category'], $kategori_valid) ? $article['category'] : 'berita';
}

// Buat link kembali
$link_kembali = "index.php?page=artikel&kategori=" . urlencode($kategori);
?>


<div class="container mx-auto py-10">
    <?php if ($article): ?>
        <article class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">

            <h1 class="text-4xl font-bold mb-4 text-orange-800 leading-tight">
                <?php echo htmlspecialchars($article['title']); ?>
            </h1>

            <div class="text-md text-gray-500 mb-6 border-b pb-4">
                <span>
                    <i class="fas fa-tag mr-1"></i>
                    Kategori: <?php echo htmlspecialchars(ucfirst($article['category'])); ?>
                </span>
                <span class="mx-2">|</span>
                <span>
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Diterbitkan pada: <?php echo date('d F Y', strtotime($article['created_at'])); ?>
                </span>
            </div>

            <div class="text-gray-700 leading-relaxed text-lg space-y-4">
                <p>
                    <?php echo nl2br(htmlspecialchars($article['content'])); ?>
                </p>
            </div>

            <?php if ($article['file_path']): ?>
                <div class="mt-8 pt-6 border-t">
                    <h3 class="text-xl font-semibold mb-3 text-gray-800">Lampiran</h3>
                    <a href="<?php echo htmlspecialchars(str_replace('../', '', $article['file_path'])); ?>" download class="inline-block bg-orange-100 text-orange-700 font-semibold px-5 py-2 rounded-lg hover:bg-orange-200 transition duration-300">
                        <i class="fas fa-download mr-2"></i>Unduh Lampiran
                    </a>
                </div>
            <?php endif; ?>

            <div class="mt-8 pt-6 border-t text-center">
                <a href="<?php echo $link_kembali; ?>" class="px-5 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-orange-700 transition duration-300">
                    Kembali ke Daftar Artikel
                </a>
            </div>

        </article>
    <?php else: ?>
        <div class="bg-white text-center p-10 rounded-lg shadow-md max-w-2xl mx-auto">
            <i class="fas fa-exclamation-triangle text-5xl text-red-400 mb-4"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Artikel Tidak Ditemukan</h2>
            <p class="text-gray-600 mt-2">Maaf, artikel yang Anda cari tidak ada atau mungkin telah dihapus.</p>
            <a href="index.php" class="mt-6 inline-block bg-orange-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-orange-700">
                Kembali ke Beranda
            </a>
        </div>
    <?php endif; ?>
</div>