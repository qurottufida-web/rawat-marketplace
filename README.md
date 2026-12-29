# RAWAT — Local Care & Repair Marketplace

Laravel 12, PHP 8.2+, MySQL/MariaDB, Blade, CSS, JavaScript, Leaflet/OpenStreetMap.
Folder `vendor/` sudah disertakan. Tidak butuh Node, cron, queue, WebSocket, atau symlink.

## Menjalankan lokal (XAMPP)
1. Start MySQL, buat database `rawat`, import `database/rawat.sql` lewat phpMyAdmin.
2. Salin `.env.example` menjadi `.env`, sesuaikan DB.
3. `php artisan key:generate`
4. `php artisan serve`

Alternatif tanpa import SQL: `php artisan migrate:fresh --seed` (menghapus isi database).

## Akun uji (password `Rawat#2026`)
admin@rawat.test · penyedia@rawat.test (Sejuk Laweyan) · customer@rawat.test

## Jenis layanan
- Kunjungan: tanggal, jam, alamat, jenis keluhan.
- Penyewaan: tanggal mulai dan kembali, jumlah barang (dibatasi stok).
- Sesi: tanggal, jam, durasi.

## Foto
`public/img/<slug-kategori>.jpg`. Ganti berkasnya untuk mengganti foto. Pastikan kamu punya izin memakai foto yang ditayangkan publik.

## Data contoh
16 penyedia (16 kategori), booking, dan ulasan bawaan adalah contoh (nama usaha fiktif, titik peta di kawasan nyata Surakarta).
Sebelum dipakai sungguhan: `php artisan rawat:hapus-contoh`.

## Deploy InfinityFree
1. Buat akun hosting dan database MySQL; catat host, nama DB, user, password. Pastikan PHP 8.2 ke atas.
2. phpMyAdmin: import `rawat.sql` ke database itu.
3. Ekstrak `RAWAT-htdocs.zip` di komputer. Edit `core/.env`: `APP_URL` dan `DB_*`.
4. Upload **isi** folder ke `htdocs/` dengan FTP (FileZilla), termasuk file `.env` dan `.htaccess` (aktifkan tampilkan file tersembunyi). Ribuan file, jadi perlu waktu.
5. Buka `/cek-hosting.php`, pastikan semua OK, lalu **hapus file itu**.
6. Uji: `/core/.env` harus 403; beranda, login, booking, upload foto.
7. **Segera ganti/nonaktifkan akun uji** (password-nya tertulis di README). Ganti lewat phpMyAdmin dengan hash bcrypt, atau daftar akun baru lalu ubah kolom `role` menjadi `admin` dan hapus akun demo admin.

Jika halaman galat 500: set `APP_DEBUG=true` sebentar, lihat `core/storage/logs/laravel.log`, lalu kembalikan `false`.

### Batasan InfinityFree
- Sistem keamanan browser memblokir klien non-browser (curl, Postman, aplikasi mobile) ke situs gratis. API dipakai halaman RAWAT sendiri; uji curl dilakukan di localhost.
- Kompatibilitas belum diuji di server InfinityFree. Jalankan `cek-hosting.php` dulu.

## Fitur yang belum ada
Reset password mandiri, verifikasi email, notifikasi, halaman detail/edit data customer oleh admin (admin hanya aktif/nonaktifkan), dan foto layanan asli (penyedia mengunggah foto sendiri).

Dokumen: `docs/API.md`, `docs/PETA_KOMPETENSI.md`.

## Ulasan
Ulasan dari booking yang sudah selesai langsung tayang (rating 1–5, kelipatan 0,5). Admin bisa menyembunyikan atau menghapusnya, dan angka di beranda ikut berubah.

**Memperbarui database lama** (tanpa menghapus data): `php artisan migrate`, atau di phpMyAdmin:
`ALTER TABLE reviews MODIFY rating DECIMAL(2,1) UNSIGNED NOT NULL;`
Ulasan lama yang masih `pending` perlu ditampilkan lewat menu Ulasan di akun admin.

## Kontrak API
Awalan `/api`. Kirim header `Accept: application/json`.
Sukses: `{"success":true,"message":"OK","data":...}`
Galat: `{"success":false,"message":"Data tidak valid.","errors":{"type":["..."]}}`

| Method & path | Input | Sukses | Galat |
|---|---|---|---|
| GET `/cities` | - | 200 `data:[{name,slug,latitude,longitude}]` | 429 |
| GET `/categories` | - | 200 `data:[{name,slug,booking_type}]` | 429 |
| GET `/businesses` | query opsional `q, category, city, district, type` | 200 `data:[{name,slug,rating,reviews_count,price_from,...}]` | 422, 429 |
| GET `/businesses/{slug}` | - | 200 `data:{name,slug,services:[...]}` | 404 |
| GET `/businesses/{slug}/slots` | `service_id`; lalu `date, hours` atau `start_date, end_date` (sewa) | 200 slot atau `{available_units}` | 404, 422 |
| POST `/login` | `email, password` | 200 `data:{token,role}` | 401, 422, 429 |
| GET `/bookings` | Bearer token | 200 `data:[{code,status,...}]` | 401 |
| POST `/bookings` | token; `service_id, address` + kunjungan: `date,time,issue`; sewa: `start_date,end_date,quantity`; sesi: `date,time,hours` | 201 `data:{code,status:"pending",...}` | 401, 403, 422 |
| PATCH `/bookings/{id}` | token; `action` (accept, reject, estimate, approve, decline, start, complete, cancel), `amount` (untuk estimate), `note` | 200 `data:{code,status,...}` | 401, 403, 404, 422 |
| POST `/reviews` | `code, phone` (HP/email), `name, rating, comment` | 201 `data:{id,status:"approved"}` | 422, 429 |

```bash
curl -i -H "Accept: application/json" http://127.0.0.1:8000/api/businesses/tidak-ada   # 404
curl -i -H "Accept: application/json" "http://127.0.0.1:8000/api/businesses?type=x"    # 422
```

## Akun penyedia (1 akun = 1 usaha)
Semua memakai password `Rawat#2026`. penyedia@rawat.test memegang Sejuk Laweyan; toko contoh lain memakai `nama.toko@contoh.test`, mis. resik.banjarsari@contoh.test, daya.nusukan@contoh.test, ruang.belajar.kerten@contoh.test.

## Memperbarui dari versi sebelumnya
`php artisan migrate` (menambah tabel chat dan kolom suka; data lama tetap ada).
