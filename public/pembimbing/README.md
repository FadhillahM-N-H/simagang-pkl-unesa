# Modul Pembimbing Magang

Folder ini sengaja masih kosong. Halaman modul ditaruh di sini, dengan pola yang sama seperti `public/admin/`.

Panduan singkat:

1. Mulai tiap halaman dengan `require __DIR__ . '/../../bootstrap.php';` lalu `Auth::wajibRole('pembimbing')`.
2. Endpoint Ajax ditaruh di `public/api/pembimbing/`.
3. Class model dan service ditaruh di `src/Models` dan `src/Services`. Tabel yang dipakai modul ini sudah ada di `database/schema.sql`.
4. Halaman yang dituju tiap peran ada di SRS Bab 6.2 (Wireframe).
