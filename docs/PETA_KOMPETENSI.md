# Peta WEB-04 C1–C5 (standar bukti, non-misi)

| Kode | Kemampuan | Lokasi di source | Yang ditampilkan | Video |
|---|---|---|---|---|
| C1 | Route/handler sesuai metode & path | routes/api.php:22; Api/BookingController.php:44 | POST /api/bookings dan response 201 | Wajib |
| C2 | Validasi server sebelum diproses | app/Http/Requests/BookingRequest.php:16 | curl input salah = 422, input benar = 201 | Wajib |
| C3 | Logika terpisah dari handler | app/Services/BookingService.php:32; dipanggil Api/BookingController.php:47 dan Web/DashboardController.php:62 | Satu fungsi, dua handler | Boleh |
| C4 | Format & kode status, termasuk galat | bootstrap/app.php:28; app/Support/ApiResponse.php | 201, lalu jam yang sama = 409 | Wajib |
| C5 | Endpoint sesuai kontrak terdokumentasi | docs/API.md; klien: public/js/explore.js:68 | Buka kontrak, panggil GET /api/businesses dari halaman Explore dan curl | Wajib |

## Yang harus kamu siapkan sendiri
- Artefak hasil, riwayat proses (mis. commit Git bertahap saat kamu menguji dan mengubah), penjelasan singkat, penggunaan AI (nyatakan jujur bahwa kode awal dibuat dengan Claude), dan video.
- Penjelasan: "Yang saya bangun/amati", "Kontribusi saya", "Satu keputusan teknis" (2–4 kalimat, awali "Rute:", "Validasi server:", "Lapisan:", "Respons:", "Kontrak API:"). Tulis dengan kata-katamu.
- Video ±1–3 menit, narasi suara atau teks buatan sendiri (bukan TTS), judul tiap bagian, tanpa wajah dan nama lengkap. Jangan tampilkan token, password, atau isi .env.
- Standar menyebut tutorial/contoh tanpa kasus sendiri belum cukup: ubah atau tambah aturan dengan tanganmu (mis. jeda antar-booking di BookingService) lalu tunjukkan hasilnya.
- Rekam demo curl di localhost, bukan di InfinityFree.

## Bahan kasusmu sendiri
Tiga alur di `BookingService` (`planTimed`, `planRental`, `availableUnits`). Contoh bukti C2 dan C4: stok genset kurang = 409, keluhan kosong = 422.
