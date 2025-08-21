<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitalin</title>
    <!-- Semua link CSS dan Font dipindahkan ke sini -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>


<body class="bg-slate-50">
    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main id="main-content" class="pt-20 md:ml-64 px-6 transition-all duration-300">
        <div class="content-wrapper fade-in">
            <?php
            // Logika routing halaman
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            $allowed_pages = ['home', 'produk', 'artikel', 'event', 'galeri', 'klien', 'kontak', 'profile', 'visimisi', 'about', 'detail_artikel'];

            if (in_array($page, $allowed_pages)) {
                include 'pages/' . $page . '.php';
            } else {
                include 'pages/home.php';
            }
            ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>