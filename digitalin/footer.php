<!-- Footer -->
<footer class="bg-black text-white md:ml-64 px-6 transition-all duration-300">
    <div class="container mx-auto px-6 py-8 text-center">
        <p>&copy; 2025 Digitalin. All Rights Reserved.</p>
        <p class="mt-2 text-sm text-gray-400">Design by: Zakinanda Faishal</p>
    </div>
</footer>


<!-- Modal Login (untuk user biasa) -->
<div id="login-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-sm relative">
        <button id="close-modal-button" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800"><i class="fas fa-times fa-lg"></i></button>
        <h2 class="text-2xl font-bold text-center mb-6">Login Pengguna</h2>
        <form method="POST" action="login_process.php">
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
            </div>
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
            </div>
            <button type="submit" class="w-full bg-orange-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-orange-700">Sign In</button>
            <p class="text-sm text-center mt-4">Belum punya akun? <a href="register.php" class="font-medium text-orange-600 hover:text-orange-500">Sign Up</a></p>
            <p class="text-xs text-center mt-2">Admin? <a href="admin/login.php" class="text-gray-500 hover:text-orange-500">Login di sini</a></p>
        </form>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>

</html>