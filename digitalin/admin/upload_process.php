<?php
// Memastikan hanya admin yang login yang bisa mengakses
include 'auth_check.php';
include '../config/db_connect.php';

// Memeriksa apakah permintaan adalah metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengamankan input dari form
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $file_path = NULL; // Nilai default untuk path file adalah NULL

    // --- PROSES UPLOAD FILE (JIKA ADA) ---
    // Cek apakah ada file yang di-upload dan tidak ada error
    if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] == 0) {

        // Tentukan direktori tujuan untuk menyimpan file
        $target_dir = "../uploads/";

        // Dapatkan nama asli file
        $file_name = basename($_FILES["file_upload"]["name"]);

        // Buat nama file yang unik untuk menghindari penimpaan file dengan nama yang sama
        // Contoh: 20250820120530_namafileasli.pdf
        $unique_file_name = date("YmdHis") . "_" . $file_name;
        $target_file = $target_dir . $unique_file_name;

        // Pindahkan file dari lokasi sementara ke direktori tujuan
        if (move_uploaded_file($_FILES["file_upload"]["tmp_name"], $target_file)) {
            // Jika berhasil, simpan path file ke variabel
            $file_path = $target_file;
        } else {
            // Jika gagal, tampilkan pesan error dan hentikan skrip
            echo "Maaf, terjadi kesalahan saat mengupload file Anda.";
            exit;
        }
    }

    // --- PROSES PENYIMPANAN DATA KE DATABASE ---
    // Buat query SQL untuk memasukkan data artikel baru
    $sql = "INSERT INTO articles (title, category, content, file_path) VALUES ('$title', '$category', '$content', '$file_path')";

    // Jalankan query
    if (mysqli_query($conn, $sql)) {
        // Jika berhasil, arahkan kembali ke halaman dashboard admin dengan notifikasi sukses
        header("Location: index.php?status=success");
    } else {
        // Jika gagal, tampilkan pesan error dari database
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
