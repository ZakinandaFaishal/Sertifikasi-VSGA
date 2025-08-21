<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitalin - Profil Perusahaan</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="flex flex-col min-h-screen text-gray-800">
    <!-- Header & Navigasi -->
    <header class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <!-- Navbar -->
            <nav class="hidden md:flex space-x-6 font-medium ml-auto">
                <!-- Menu Desktop -->
                <div class=" hidden md:flex items-center space-x-2">
                    <a href="index.php?page=profile" class="nav-link px-4 py-2 text-gray-600 hover:text-orange-600 font-medium">Profile</a>
                    <a href="index.php?page=produk" class="nav-link px-4 py-2 text-gray-600 hover:text-orange-600 font-medium">Produk Kami</a>
                    <a href="index.php?page=kontak" class="nav-link px-4 py-2 text-gray-600 hover:text-orange-600 font-medium">Kontak</a>
                    <a href="index.php?page=about" class="nav-link px-4 py-2 text-gray-600 hover:text-orange-600 font-medium">About Us</a>
                </div>

                <!-- Tombol Login/User -->
                <div class="flex items-center">
                    <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_nama'])): ?>
                        <!-- Tampilan Jika Sudah Login (Dropdown Profil) -->
                        <div class="relative" id="profile-dropdown-container">
                            <button id="profile-dropdown-button" class="flex items-center space-x-3 focus:outline-none">
                                <span class="text-gray-700 text-sm hidden sm:block">Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>!</span>
                                <img src="https://placehold.co/40x40/ffedd5/f97316?text=<?php echo strtoupper(substr($_SESSION['user_nama'], 0, 1)); ?>" alt="Avatar" class="w-10 h-10 rounded-full border-2 border-orange-200 hover:border-orange-400 transition">
                            </button>
                            <div id="profile-dropdown-menu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl z-20 hidden">
                                <a href="dashboard.php" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-orange-50">
                                    <i class="fas fa-tachometer-alt w-6 text-gray-500"></i> Dashboard
                                </a>
                                <a href="logout.php" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-orange-50">
                                    <i class="fas fa-sign-out-alt w-6 text-gray-500"></i> Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Tampilan Jika Belum Login -->
                        <button id="login-button" class="px-5 py-2 bg-orange-600 text-white font-semibold rounded-lg hover:bg-orange-700 transition duration-300">Login</button>
                    <?php endif; ?>
                </div>
            </nav>
            <!-- Toggle Button (Mobile) -->
            <button id="mobile-menu-button" class="md:hidden text-gray-700 text-2xl ml-auto">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden md:hidden px-6 pb-4">
            <a href="index.php?page=profile" class="nav-link block py-2 text-gray-600 hover:text-orange-600">Profile</a>
            <a href="index.php?page=produk" class="nav-link block py-2 text-gray-600 hover:text-orange-600">Produk Kami</a>
            <a href="index.php?page=kontak" class="nav-link block py-2 text-gray-600 hover:text-orange-600">Kontak</a>
            <a href="index.php?page=about" class="nav-link block py-2 text-gray-600 hover:text-orange-600">About Us</a>
        </div>
    </header>