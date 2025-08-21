<?php
include 'auth_check.php';
include '../config/db_connect.php';

// Cek apakah ID artikel ada di URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ambil ID dan pastikan itu adalah integer

    // Buat query SQL untuk menghapus artikel
    $sql = "DELETE FROM articles WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    // Jalankan query
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, kembali ke dashboard dengan notifikasi sukses
        header("Location: index.php?status=deleted");
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Error: Gagal menghapus artikel.";
    }
    mysqli_stmt_close($stmt);
} else {
    // Jika tidak ada ID, kembali ke dashboard
    header("Location: index.php");
}
