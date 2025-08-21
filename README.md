# Sertifikasi-VSGA

Aplikasi/Platform Sertifikasi VSGA yang digunakan untuk [Sertifikasi Junior Web Developer].

---

##  Teknologi
- PHP (versi 7), CSS, JavaScript
- Framework: Tampilan CDN [Tailwind]
- Database: [ MySQL,]
- Dependensi: Composer, npm

---

##  Instalasi

1. Clone repositori:
   ```bash
   git clone https://github.com/ZakinandaFaishal/Sertifikasi-VSGA.git

2. Masuk ke direktori:
- cd Sertifikasi-VSGA

3. composer install
- npm install   # kalau ada

4. Konfigurasi environment:
- Duplikat file .env.example ke .env, lalu sesuaikan:
DB_HOST=...
DB_USER=...
DB_PASS=...

5. Jalankan server:
- php -S localhost:8000 -t public
- atau: npm run dev   # jika pakai frontend modern

