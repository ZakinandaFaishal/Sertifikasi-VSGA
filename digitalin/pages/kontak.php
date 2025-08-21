<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8 border-b pb-4">Hubungi Kami</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Kolom Kiri: Info Kontak & Form -->
        <div>
            <h2 class="text-2xl font-semibold mb-6">Kirim Pesan atau Kunjungi Kami</h2>

            <!-- Info Kontak -->
            <div class="space-y-4 mb-8">
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt text-2xl text-orange-600 mt-1"></i>
                    <div class="ml-4">
                        <h3 class="font-semibold">Alamat Kantor</h3>
                        <p class="text-gray-600">Jl. Ahmad No. 123, Condongcatur, Depok, Sleman, Daerah Istimewa Yogyakarta 55281</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-phone text-2xl text-orange-600 mt-1"></i>
                    <div class="ml-4">
                        <h3 class="font-semibold">Telepon</h3>
                        <p class="text-gray-600">(0274) 123-4567</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-envelope text-2xl text-orange-600 mt-1"></i>
                    <div class="ml-4">
                        <h3 class="font-semibold">Email</h3>
                        <p class="text-gray-600">halo@digitalin.com</p>
                    </div>
                </div>
            </div>

            <!-- Formulir Kontak -->
            <div class="bg-white p-8 rounded-lg shadow-md">
                <form action="#" method="POST">
                    <div class="mb-4">
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Anda</label>
                        <input type="text" id="nama" name="nama" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Anda</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    </div>
                    <div class="mb-4">
                        <label for="subjek" class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                        <input type="text" id="subjek" name="subjek" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    </div>
                    <div class="mb-6">
                        <label for="pesan" class="block text-sm font-medium text-gray-700 mb-1">Pesan Anda</label>
                        <textarea id="pesan" name="pesan" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-orange-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-orange-700 transition duration-300">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Peta -->
        <div class="bg-white p-4 rounded-lg shadow-md">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.0723951376335!2d110.41205037605526!3d-7.78214907721865!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a599155555555%3A0x536eb168b1dca148!2sUniversitas%20Pembangunan%20Nasional%20%22Veteran%22%20Yogyakarta%20-%20Kampus%202%20Babarsari!5e0!3m2!1sid!2sid!4v1755659670276!5m2!1sid!2sid" width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="rounded-lg min-h-[400px]">
            </iframe>
        </div>
    </div>
</div>