document.addEventListener('DOMContentLoaded', function () {
    // === ELEMENTS ===
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");
    const overlay = document.getElementById("sidebar-overlay");

    const toggleMobile = document.getElementById("sidebar-toggle-mobile");
    const toggleDesktop = document.getElementById("sidebar-toggle-desktop");
    const openDesktop = document.getElementById("sidebar-open-desktop"); // tombol cadangan
    
    // === MOBILE SIDEBAR TOGGLE ===
    const toggleMobileSidebar = () => {
        sidebar.classList.toggle("-translate-x-full");
        if (overlay) overlay.classList.toggle("hidden");
    };
    if (toggleMobile) toggleMobile.addEventListener("click", toggleMobileSidebar);
    if (overlay) overlay.addEventListener("click", toggleMobileSidebar);

    // === DESKTOP SIDEBAR TOGGLE ===
    const toggleDesktopSidebar = () => {
        if (!sidebar.classList.contains("-translate-x-full")) {
            // Tutup sidebar
            sidebar.classList.add("-translate-x-full");
            if (mainContent) mainContent.classList.remove("md:ml-64");
            if (openDesktop) openDesktop.classList.remove("hidden"); // tampilkan tombol cadangan
        } else {
            // Buka sidebar
            sidebar.classList.remove("-translate-x-full");
            if (mainContent) mainContent.classList.add("md:ml-64");
            if (openDesktop) openDesktop.classList.add("hidden"); // sembunyikan tombol cadangan
        }
    };

    if (toggleDesktop) toggleDesktop.addEventListener("click", toggleDesktopSidebar);
    if (openDesktop) openDesktop.addEventListener("click", toggleDesktopSidebar);

    // Default state saat load halaman
    if (window.innerWidth >= 768) {
        sidebar.classList.remove("-translate-x-full");
        if (mainContent) mainContent.classList.add("md:ml-64");
        if (openDesktop) openDesktop.classList.add("hidden");
    } else {
        sidebar.classList.add("-translate-x-full");
        if (mainContent) mainContent.classList.remove("md:ml-64");
        if (openDesktop) openDesktop.classList.remove("hidden");
    }

    if (toggleDesktop) toggleDesktop.addEventListener("click", toggleDesktopSidebar);

    // === ATURAN DEFAULT (saat halaman load) ===
    if (window.innerWidth >= 768) {
        sidebar.classList.remove("-translate-x-full");
        if (mainContent) mainContent.classList.add("md:ml-64");
    } else {
        sidebar.classList.add("-translate-x-full");
        if (mainContent) mainContent.classList.remove("md:ml-64");
    }

    // === DROPDOWN SIDEBAR ARTIKEL ===
    const artikelToggle = document.getElementById('artikel-toggle');
    const artikelSubmenu = document.getElementById('artikel-submenu');
    const artikelArrow = document.getElementById('artikel-arrow');

    if (artikelToggle && artikelSubmenu && artikelArrow) {
        artikelToggle.addEventListener('click', () => {
            artikelSubmenu.classList.toggle('hidden');
            artikelArrow.classList.toggle('rotate-90');
        });
    }

    // === NAVBAR MOBILE MENU ===
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // === DROPDOWN NAVBAR ARTIKEL ===
    const dropdownButton = document.getElementById('artikel-dropdown-button');
    const dropdownMenu = document.getElementById('artikel-dropdown-menu');
    const dropdownContainer = document.getElementById('artikel-dropdown-container');

    if (dropdownButton && dropdownMenu) {
        dropdownButton.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
        });
    }

    document.addEventListener('click', (event) => {
        if (dropdownContainer && dropdownMenu && !dropdownContainer.contains(event.target)) {
            dropdownMenu.classList.add('hidden');
        }
    });

    // === MODAL LOGIN ===
    const loginButton = document.getElementById('login-button');
    const loginModal = document.getElementById('login-modal');
    const closeModalButton = document.getElementById('close-modal-button');

    const openModal = () => loginModal && loginModal.classList.remove('hidden');
    const closeModal = () => loginModal && loginModal.classList.add('hidden');

    if (loginButton) loginButton.addEventListener('click', openModal);
    if (closeModalButton) closeModalButton.addEventListener('click', closeModal);
    if (loginModal) {
        loginModal.addEventListener('click', (event) => {
            if (event.target === loginModal) closeModal();
        });
    }

    // === DROPDOWN PROFIL ===
    const profileDropdownButton = document.getElementById('profile-dropdown-button');
    const profileDropdownMenu = document.getElementById('profile-dropdown-menu');
    const profileDropdownContainer = document.getElementById('profile-dropdown-container');

    if (profileDropdownButton) {
        profileDropdownButton.addEventListener('click', () => {
            profileDropdownMenu.classList.toggle('hidden');
        });
    }

    document.addEventListener('click', (event) => {
        if (profileDropdownContainer && !profileDropdownContainer.contains(event.target)) {
            if (profileDropdownMenu && !profileDropdownMenu.classList.contains('hidden')) {
                profileDropdownMenu.classList.add('hidden');
            }
        }
    });

    const footer = document.querySelector("footer");

    // Footer di toggleDesktopSidebar
    if (!sidebar.classList.contains("-translate-x-full")) {
        sidebar.classList.add("-translate-x-full");
        if (mainContent) mainContent.classList.remove("md:ml-64");
        if (footer) footer.classList.remove("md:ml-64");
    } else {
        sidebar.classList.remove("-translate-x-full");
        if (mainContent) mainContent.classList.add("md:ml-64");
        if (footer) footer.classList.add("md:ml-64");
    }
});
