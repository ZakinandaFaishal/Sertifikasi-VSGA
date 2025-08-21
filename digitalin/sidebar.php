<!-- Tombol Toggle (Muncul hanya di Mobile) -->
<button id="sidebar-toggle-mobile" class="md:hidden fixed top-4 left-4 z-50 p-2 bg-gray-800 text-white rounded-lg focus:outline-none">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<aside id="sidebar" class="fixed top-0 left-0 h-screen w-64 bg-gray-900 text-white transform transition-transform duration-300 z-30">
    <div class="h-16 flex items-center justify-between px-4 bg-gray-800">
        <a href="index.php?page=home" class="px-10 flex items-center space-x-2">
            <img class="w-8 h-8" src="assets/images/logo.png" alt="Digitalin Logo">
            <span class="text-xl font-bold text-white">Digitalin</span>
        </a>
        <!-- Tombol toggle di desktop -->
        <button id="sidebar-toggle-desktop" class="hidden md:block fixed top-4 left-4 z-50 p-2 bg-gray-800 text-white rounded-lg">
            <i class="fas fa-bars"></i>
        </button>
    </div>


    <!-- Menu Navigasi -->
    <nav class="px-4 py-6 space-y-4">
        <a href="index.php?page=home" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-home w-6 text-center"></i><span class="ml-4">Home</span>
        </a>

        <!-- Dropdown Artikel -->
        <div>
            <button id="artikel-toggle" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg hover:bg-gray-700">
                <span class="flex items-center"><i class="fas fa-newspaper w-6 text-center"></i><span class="ml-4">Artikel</span></span>
                <i id="artikel-arrow" class="fas fa-chevron-right transition-transform duration-300"></i>
            </button>
            <div id="artikel-submenu" class="hidden mt-2 ml-6 space-y-2">
                <a href="index.php?page=artikel&kategori=teknologi" class="block px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">Konsep Teknologi</a>
                <a href="index.php?page=artikel&kategori=berita" class="block px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">Berita IT</a>
                <a href="index.php?page=artikel&kategori=tips" class="block px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">Tips & Trik</a>
            </div>
        </div>

        <a href="index.php?page=event" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-calendar-alt w-6 text-center"></i><span class="ml-4">Event</span>
        </a>
        <a href="index.php?page=galeri" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-images w-6 text-center"></i><span class="ml-4">Galeri</span>
        </a>
        <a href="index.php?page=klien" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-handshake w-6 text-center"></i><span class="ml-4">Klien Kami</span>
        </a>

        <!-- Tombol Login/User -->
        <div class="flex items-center">
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_nama'])): ?>
                <!-- Tampilan Jika Sudah Login (Dropdown Profil) -->
                <div class="relative" id="profile-dropdown-container">
                    <button id="profile-dropdown-button" class="flex items-center space-x-3 focus:outline-none">
                        <span class="text-white-700 text-sm hidden sm:block">Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>!</span>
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
                <button id="mobile-menu-button" class="px-5 py-2 bg-orange-600 text-white font-semibold rounded-lg hover:bg-orange-700 transition duration-300 md:hidden ml-auto">Login</button>
            <?php endif; ?>
        </div>
    </nav>
</aside>

<!-- Tombol cadangan buka sidebar -->
<button id="sidebar-open-desktop" class="hidden md:block fixed top-4 left-4 z-40 p-2 bg-gray-800 text-white rounded-lg">
    <i class="fas fa-bars"></i>
</button>