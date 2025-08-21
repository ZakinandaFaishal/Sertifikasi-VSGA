<?php
include 'auth_check.php';
include '../config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil semua data dari form
    $id = intval($_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    // Buat query untuk update
    $sql = "UPDATE articles SET title = ?, category = ?, content = ? WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $title, $category, $content, $id);

    // Jalankan query
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, kembali ke dashboard dengan notifikasi sukses
        header("Location: index.php?status=updated");
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Error: Gagal memperbarui artikel.";
    }
    mysqli_stmt_close($stmt);
} else {
    header("Location: index.php");
}
