<?php
session_start();
include 'config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Cek apakah email sudah ada
    $check_email_query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($result) > 0) {
        echo "Email sudah terdaftar. Silakan gunakan email lain.";
    } else {
        // Hash password sebelum disimpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert_query = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$hashed_password')";

        if (mysqli_query($conn, $insert_query)) {
            echo "Registrasi berhasil! Anda akan diarahkan ke halaman login.";
            header("refresh:2;url=index.php"); // Arahkan ke home/login setelah 2 detik
        } else {
            echo "Error: " . $insert_query . "<br>" . mysqli_error($conn);
        }
    }
}
