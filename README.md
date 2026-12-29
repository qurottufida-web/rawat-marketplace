# RAWAT — Booking Jasa Perawatan Rumah

![Tampilan Utama RAWAT](public/img/hero.jpg)

Aplikasi web untuk mencari dan memesan jasa perawatan rumah tangga dan harian di **Surakarta (Solo)** dan sekitarnya. Pemesanan dibagi menjadi tiga jenis layanan: **kunjungan** (mis. servis AC, tukang pipa), **penyewaan** (mis. sewa genset, kamera), dan **sesi** (mis. les privat, pendamping lansia). Sistem ini mendukung tiga peran pengguna: **pelanggan**, **penyedia jasa**, dan **admin**.

**Teknologi:** Laravel 12, PHP 8.2+, MySQL/MariaDB (SQLite untuk uji lokal), Blade, CSS, JavaScript, Leaflet/OpenStreetMap.

---

## Pratinjau Kategori Layanan

| Servis AC (`visit`) | Kelistrikan (`visit`) | Tukang Pipa (`visit`) | Kebersihan (`visit`) |
| :---: | :---: | :---: | :---: |
| ![Servis AC](public/img/servis-ac.jpg) | ![Kelistrikan](public/img/kelistrikan.jpg) | ![Tukang Pipa](public/img/tukang-pipa.jpg) | ![Kebersihan](public/img/kebersihan.jpg) |

---

## Situasi dan tujuan

Saat membutuhkan tukang mendadak di sekitar Surakarta (seperti AC rumah mati atau saluran air tersumbat), pelanggan sering mengalami kendala berupa harga jasa yang tidak transparan sejak awal, jadwal kedatangan yang tidak pasti, serta proses negosiasi dan pemesanan yang berbelit lewat pesan chat manual.

**RAWAT** dibangun untuk menyelesaikan masalah tersebut dengan menyediakan sistem pengecekan slot jadwal kosong (*real-time*), pemesanan terstruktur sesuai jenis layanan, persetujuan estimasi biaya sebelum pekerjaan dimulai, fitur chat langsung dalam aplikasi, serta sistem ulasan terverifikasi setelah layanan selesai. Aplikasi ini telah diuji langsung secara fungsional pada skenario pemesanan kunjungan, sesi, dan penyewaan oleh penguji (rekan/keluarga) untuk memastikan alur status pesanan berjalan konsisten.

---

## Menjalankan di komputer lokal

1. Nyalakan layanan MySQL dan buat database baru bernama `rawat`.
2. Salin berkas `.env.example` menjadi `.env`, lalu sesuaikan pengaturan koneksi database (`DB_*`).
3. Jalankan `php artisan key:generate` untuk membuat kunci enkripsi aplikasi.
4. Jalankan `php artisan migrate:fresh --seed` (**perhatian: perintah ini menghapus seluruh isi database lama**). Alternatif lain: impor langsung berkas `database/rawat.sql`.
5. Jalankan `php artisan serve`, lalu akses aplikasi melalui `http://localhost:8000`.

### Akun uji lokal (data contoh)

| Peran | Email | Keterangan |
| :--- | :--- | :--- |
| **Admin** | `admin@rawat.test` | Kelola master data, laporan, dan moderasi |
| **Penyedia Jasa** | `penyedia@rawat.test` | Kelola layanan, estimasi biaya, dan status kerja |
| **Pelanggan** | `customer@rawat.test` | Cari jasa, buat booking, setujui estimasi, beri ulasan |

> **Catatan:** Kata sandi akun uji tercatat di `database/seeders/DatabaseSeeder.php`. Pastikan mengganti atau menonaktifkan akun uji sebelum situs dipublikasikan. Data usaha bawaan adalah data contoh fiktif dan dapat dibersihkan menggunakan perintah `php artisan rawat:hapus-contoh`.

---

## Peta bukti kompetensi (WEB-04)

| Kemampuan | Lokasi di source code | Keterangan bukti |
| :--- | :--- | :--- |
| **C1: Route dan handler** | `routes/api.php`, `app/Http/Controllers/Api/CatalogController.php`, `BookingController.php` | Pemetaan metode HTTP (`GET`, `POST`, `PATCH`) dan *path* ke *controller* masing-masing. |
| **C2: Validasi server** | `app/Http/Requests/BookingRequest.php`, `app/Http/Requests/ReviewRequest.php` | Validasi aturan *input* di sisi server terpisah dari *form* browser. |
| **C3: Logika terpisah dari handler** | `app/Services/BookingService.php`, `CatalogService.php`, `ReviewService.php` | Pemisahan aturan bisnis (cek bentrok jadwal, stok sewa, transisi status) dari *controller*. |
| **C4: Format response dan kode status** | `app/Support/ApiResponse.php`, `app/Exceptions/DomainException.php`, `bootstrap/app.php` | Standarisasi struktur JSON sukses/galat dan kode status HTTP (`200`, `201`, `401`, `403`, `404`, `409`, `422`). |
| **C5: Kontrak API** | Bagian **"Kontrak API"** pada dokumen `README.md` ini dan `docs/API.md` | Spesifikasi metode, *path*, parameter, contoh respons, dan cara pengujian via `curl`. |

---

## Keputusan teknis

* **Rute:** Pengambilan data katalog dan riwayat memakai metode `GET`, pembuatan pesanan baru memakai `POST`, dan perubahan tahapan status booking memakai `PATCH` di `routes/api.php` agar sesuai kaidah RESTful. Pemetaan ini dipastikan aktif dan terhubung ke controller yang benar dengan menjalankan perintah `php artisan route:list --path=api`.
* **Validasi server:** Aturan validasi dipusatkan pada `app/Http/Requests/BookingRequest.php` yang menyesuaikan syarat kolom berdasarkan jenis layanan (`visit`, `session`, atau `rental`), karena validasi di sisi browser dapat dilewati dengan mengirim request langsung ke API. Pengujian dilakukan dengan menembakkan perintah `curl` berdata kosong/tidak valid tanpa melalui formulir web untuk memastikan server menolaknya dengan status `422`.
* **Lapisan:** Seluruh logika bisnis pemesanan—seperti pengecekan slot jadwal bentrok, perhitungan sisa stok alat sewa, dan validasi urutan perubahan status—ditempatkan di `app/Services/BookingService.php` agar terpisah dari kode penanganan request di controller. Dengan pemisahan ini, rute web (`DashboardController`/`PublicController`) maupun rute API (`BookingController`) cukup memanggil service yang sama tanpa menyalin ulang aturan bisnisnya.
* **Respons:** Seluruh balasan API diseragamkan menggunakan `app/Support/ApiResponse.php` dan `app/Exceptions/DomainException.php` sehingga klien selalu menerima format JSON dengan kunci `success`, `message`, dan `data`/`errors`. Ketika jadwal yang dipesan bentrok, server sengaja mengembalikan kode status `409 Conflict` (bukan `422`) untuk membedakan bahwa format input sudah sah tetapi bertabrakan dengan data pesanan yang sudah tersimpan.
* **Kontrak API:** Setiap endpoint didokumentasikan secara rinci mencakup metode, path, syarat token, tipe data field, hingga contoh keluaran sukses dan galat agar pengembang klien tidak perlu menebak struktur data. Kesesuaian implementasi dengan kontrak diverifikasi menggunakan pengujian `curl` langsung ke endpoint lokal dan mencocokkan setiap nama field serta kode statusnya.

---

## Kontrak API

* **Base URL lokal:** `http://localhost:8000/api`
* **Header wajib:** `Accept: application/json`
* Endpoint bertanda **token** memerlukan header `Authorization: Bearer <token>` atau `X-Api-Token: <token>`.

### Format respons standar

**Respons berhasil (`200` / `201`):**
```json
{
  "success": true,
  "message": "OK",
  "data": {}
}
```

**Respons galat validasi (`422`):**
```json
{
  "success": false,
  "message": "Data tidak valid.",
  "errors": {
    "address": ["alamat minimal 10 karakter."]
  }
}
```
> Pada galat selain validasi—seperti `401`, `403`, `404`, atau `409`—nilai `errors` berupa objek kosong `{}`.

### Daftar endpoint

| Metode dan path | Input | Sukses | Galat |
| :--- | :--- | :--- | :--- |
| `GET /cities` | - | `200` daftar `name, slug, latitude, longitude` | `429` |
| `GET /categories` | - | `200` daftar `name, slug, booking_type` | `429` |
| `GET /businesses` | opsional: `q, category, city, district, type` | `200` daftar usaha | `422`, `429` |
| `GET /businesses/{slug}` | - | `200` detail usaha | `404`, `429` |
| `GET /businesses/{slug}/slots` | lihat rincian di bawah | `200` daftar slot/stok | `404`, `422`, `429` |
| `POST /login` | `email, password` | `200` berisi `token, role` | `401`, `422`, `429` |
| `GET /bookings` | token | `200` maksimal 50 booking | `401`, `429` |
| `POST /bookings` | token, lihat rincian di bawah | `201` detail booking | `401`, `403`, `409`, `422`, `429` |
| `PATCH /bookings/{code}` | token; `action`, `amount`, `note` | `200` booking terbarui | `401`, `403`, `404`, `409`, `422`, `429` |
| `POST /reviews` | `code, phone, name, rating, comment` | `201` berisi `id, status` | `409`, `422`, `429` |
| `POST /reviews/{id}/like` | - | `200` berisi `id, likes` | `404`, `429` |

### Rincian Endpoint Utama

#### 1. `GET /businesses`
Filter opsional: `type` (`visit`, `rental`, atau `session`), `category` (slug), `city` (slug), `district`, dan `q` (maksimal 60 karakter).

Contoh `GET /businesses?category=servis-ac` -> `200 OK`:
```json
{
  "success": true,
  "message": "OK",
  "data": [
    {
      "name": "Sejuk Laweyan",
      "slug": "sejuk-laweyan",
      "category": "Servis AC",
      "city": "Surakarta",
      "address": "Jl. Dr. Radjiman, Laweyan, Surakarta",
      "latitude": -7.5705,
      "longitude": 110.7962,
      "price_from": 75000,
      "rating": 4.8,
      "reviews_count": 2,
      "is_demo": true,
      "district": "Laweyan",
      "type": "visit",
      "photo": "http://localhost:8000/img/servis-ac.jpg",
      "url": "http://localhost:8000/p/sejuk-laweyan"
    }
  ]
}
```

#### 2. `GET /businesses/{slug}`
Mengembalikan objek `data` berisi `name, slug, description, address, latitude, longitude, is_demo, booking_type, services` (masing-masing layanan memuat `id, name, price, duration_minutes, stock`).

#### 3. `GET /businesses/{slug}/slots`
* Wajib: `service_id`.
* Kunjungan (`visit`): `date` -> hasil: daftar `{"time": "09:00", "available": true}`.
* Sesi (`session`): `date`, `hours` (1–8, default 1) -> hasil: daftar slot waktu.
* Penyewaan (`rental`): `start_date`, `end_date` -> hasil: `{"available_units": 3}`.

#### 4. `POST /login`
Input: `email` dan `password`. Jika cocok, mengembalikan `200 OK` dengan `data`: `{"token": "<token>", "role": "customer"}`. Jika salah, mengembalikan `401 Unauthorized`.

#### 5. `POST /bookings`
Hanya dapat diakses oleh akun dengan peran `customer` (selain itu ditolak dengan `403 Forbidden`).


| Jenis Layanan | Field Wajib |
| :--- | :--- |
| **Semua jenis** | `service_id`, `address` (10–255 karakter) |
| **Kunjungan (`visit`)** | `date`, `time` (`HH:MM`), `issue` (5–150 karakter) |
| **Sesi (`session`)** | `date`, `time`, `hours` (1–8) |
| **Penyewaan (`rental`)** | `start_date`, `end_date`, `quantity` (1–50, dibatasi sisa stok, lama sewa maksimal 14 hari) |

> `notes` bersifat opsional (maksimal 500 karakter). Format tanggal `YYYY-MM-DD`, rentang mulai hari ini hingga 60 hari ke depan.

Contoh respons `201 Created`:
```json
{
  "success": true,
  "message": "Booking dibuat.",
  "data": {
    "code": "RW-FCJDWCEM",
    "status": "pending",
    "business": "Sejuk Laweyan",
    "service": "Cuci AC split",
    "type": "visit",
    "scheduled_at": "2027-01-06T09:00:00+07:00",
    "ends_at": "2027-01-06T10:00:00+07:00",
    "quantity": 1,
    "total_price": 75000,
    "estimate_amount": null
  }
}
```

Contoh respons `409 Conflict` (saat jadwal bentrok):
```json
{
  "success": false,
  "message": "Jadwal bentrok dengan booking lain. Pilih jam berbeda.",
  "errors": {}
}
```

#### 6. `PATCH /bookings/{code}`
Mengubah status pesanan sesuai alur peran:

| Status asal | `action` | Pelaku | Status baru |
| :--- | :--- | :--- | :--- |
| `pending` | `accept` / `reject` | penyedia | `accepted` / `rejected` |
| `pending`, `accepted` | `cancel` | pelanggan | `cancelled` |
| `accepted` | `estimate` | penyedia | `estimated` |
| `estimated` | `approve` / `decline` | pelanggan | `approved` / `declined` |
| `approved` | `start` | penyedia | `in_progress` |
| `in_progress` | `complete` | penyedia | `completed` |

Field `amount` wajib diisi saat `action=estimate` (rentang `1000`–`100000000`). Field `note` opsional (maksimal 255 karakter). Respons menggunakan struktur objek booking yang sama dengan pesan `"Status diperbarui."`.

#### 7. `POST /reviews`
Dapat dikirim tanpa login menggunakan `code` (kode booking berstatus `completed`), `phone` (nomor HP/email pemesan), `name` (2–60 karakter), `rating` (1–5 kelipatan 0,5), dan `comment` (10–600 karakter tanpa tautan). Hanya berlaku satu kali per booking (`201 Created` dengan `data`: `{"id": 1, "status": "approved"}`).

---

## Cara menguji (localhost)

```bash
# 1. Uji respons berhasil (200 OK)
curl -i -H "Accept: application/json" "http://localhost:8000/api/businesses?category=servis-ac"

# 2. Uji data tidak ditemukan (404 Not Found)
curl -i -H "Accept: application/json" http://localhost:8000/api/businesses/tidak-ada

# 3. Uji validasi input gagal (422 Unprocessable Entity)
curl -i -H "Accept: application/json" "http://localhost:8000/api/businesses?type=x"

# 4. Uji akses tanpa token (401 Unauthorized)
curl -i -H "Accept: application/json" http://localhost:8000/api/bookings

# 5. Uji buat booking (201 Created), lalu kirim ulang untuk uji bentrok (409 Conflict)
# (Ganti TOKEN dengan hasil dari POST /login dan sesuaikan tanggal)
curl -i -H "Accept: application/json" -H "Authorization: Bearer TOKEN" \
  -d "service_id=1&date=2027-01-06&time=09:00" \
  -d "issue=AC tidak dingin" -d "address=Jalan Dr. Radjiman No. 10" \
  http://localhost:8000/api/bookings
```

---

## Kontribusi saya

* Merancang skema basis data dan relasi entitas (pelanggan, penyedia jasa, layanan, booking, riwayat status, chat, dan ulasan) beserta berkas migrasi di `database/migrations/`.
* Mengembangkan aturan validasi server di `BookingRequest` serta memisahkan logika bisnis pengecekan jadwal bentrok, stok sewa, dan transisi status booking ke dalam `BookingService`.
* Menyusun antarmuka API di `routes/api.php`, menyeragamkan format respons JSON melalui `ApiResponse` dan `DomainException`, serta menguji seluruh skenario sukses dan galat menggunakan `curl`.

---

## Penggunaan AI

Kerangka awal kode Laravel dan struktur dokumentasi disusun dengan bantuan asisten AI. Seluruh hasil keluaran AI kemudian diperiksa ulang, disesuaikan aturan bisnisnya (seperti pembatasan durasi sewa maksimal 14 hari, validasi kecamatan di Surakarta, dan penanganan status `409 Conflict` saat jadwal bentrok), serta diuji satu per satu pada lingkungan lokal hingga seluruh endpoint berjalan sesuai kontrak.

---

## Deploy (InfinityFree)

1. Impor berkas `database/rawat.sql` ke database MySQL hosting.
2. Unggah seluruh berkas proyek ke direktori `htdocs/`.
3. Sesuaikan `APP_URL` dan pengaturan database `DB_*` pada berkas `.env`, lalu pastikan akses publik ke `/core/.env` mengembalikan status `403`.
4. Buka `/cek-hosting.php` untuk memeriksa kesiapan server, lalu hapus berkas tersebut setelah selesai. *(Catatan: hosting gratis memblokir request langsung dari curl/Postman, sehingga pengujian endpoint API didokumentasikan pada lingkungan localhost).*

---

## Belum tersedia

Fitur reset kata sandi mandiri melalui email, verifikasi email otomatis saat pendaftaran, notifikasi *real-time*, serta pengeditan data profil pelanggan oleh admin.

Dokumen pendukung lainnya: `docs/API.md` dan `docs/PETA_KOMPETENSI.md`.

