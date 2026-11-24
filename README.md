# Laporan Perujuk

Aplikasi Laravel dengan login khusus dari tabel MySQL yang sudah tersedia. Aplikasi ini tidak memakai tabel `users`, tidak membuat tabel login, dan tidak memerlukan migration.

## Konfigurasi

1. Pasang dependensi dengan `composer install`.
2. Salin `.env.example` menjadi `.env`.
3. Isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai database Anda.
4. Isi `AES_ID_USER_ENCRYPTION_KEY` dan `AES_PASSWORD_ENCRYPTION_KEY` dengan kunci masing-masing yang sama seperti saat mengenkripsi kolom terkait menggunakan MySQL `AES_ENCRYPT`. Jangan bagikan atau commit nilai kunci ini.
5. Pastikan tabel `user` memiliki kolom `id_user` dan `password` yang disimpan menggunakan `AES_ENCRYPT`.
6. Jalankan:

   ```sh
   php artisan key:generate
   php artisan serve
   ```

Buka `http://127.0.0.1:8000/login`. Jangan menjalankan `php artisan migrate`; sesi dan cache aplikasi memakai file, bukan tabel database.

## Format password

Kolom `id_user` dan `password` menyimpan ciphertext biner. Login membandingkan `HEX(kolom)` dengan `HEX(AES_ENCRYPT(input, kunci))`, sehingga ciphertext diubah menjadi representasi string HEX hanya untuk perbandingan. Implementasi ini mengasumsikan MySQL `AES_ENCRYPT` tanpa IV dan menggunakan mode enkripsi bawaan server.

Menu **Laporan Perujuk** menampilkan hasil join tabel pasien, registrasi, dan rujukan dalam tabel tujuh kolom dengan pagination Laravel. Tersedia filter rentang tanggal registrasi (`reg_periksa.tgl_registrasi`), rentang tanggal rujukan (`rujuk_masuk.tgl_rujuk`), serta dropdown perujuk.
