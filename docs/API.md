# Kontrak API RAWAT

Base URL lokal: `http://localhost:8000/api`. Selalu kirim header `Accept: application/json`.

Berhasil: `{"success":true,"message":"…","data":…}`
Galat: `{"success":false,"message":"…","errors":{"field":["pesan"]}}`

| Kode | Arti |
|---|---|
| 200 / 201 | Berhasil / data dibuat |
| 401 | Token tidak ada atau salah, login gagal |
| 403 | Bukan pemilik data atau role salah |
| 404 | Data tidak ditemukan |
| 405 | Metode salah |
| 409 | Bentrok jadwal, urutan status salah, ulasan ganda |
| 422 | Input tidak valid |
| 429 | Terlalu banyak permintaan |

Token: `Authorization: Bearer TOKEN` atau `X-Api-Token: TOKEN`. Login baru membatalkan token lama.

## Publik

| Metode & path | Input (query) | data |
|---|---|---|
| GET /cities | - | [name, slug, latitude, longitude] |
| GET /categories | - | [name, slug, booking_type] |
| GET /businesses | q (maks 60), type (visit, rental, session), category (slug), city (slug), district (Banjarsari, Jebres, Laweyan, Pasar Kliwon, Serengan) | [name, slug, category, city, address, district, latitude, longitude, price_from, rating, reviews_count, is_demo, photo, url] |
| GET /businesses/{slug} | - | profil + services[id, name, price, duration_minutes, stock] + booking_type |
| GET /businesses/{slug}/slots | kunjungan/sesi: service_id, date, hours; sewa: service_id, start_date, end_date | [time, available] atau {available_units} |

## Auth

### POST /login
Input: `email`, `password`. Response 200: `{"token":"…","role":"customer"}`. Gagal: 401.

## Booking (perlu token)

### GET /bookings
50 booking terakhir milik customer atau usaha penyedia.

### POST /bookings (customer)
Field wajib mengikuti jenis layanan (`booking_type` kategori).

| Field | kunjungan (visit) | penyewaan (rental) | sesi (session) |
|---|---|---|---|
| service_id | wajib | wajib | wajib |
| address (10–255) | wajib | wajib | wajib |
| notes (maks 500) | opsional | opsional | opsional |
| date (Y-m-d, maks 60 hari), time (H:i) | wajib | - | wajib |
| issue, jenis keluhan (5–150) | wajib | - | - |
| hours (1–8) | - | - | wajib |
| start_date, end_date (lama maks 14 hari) | - | wajib | - |
| quantity (1–50, dibatasi stok) | - | wajib | - |

Response 201 berisi `code, status, business, service, type, scheduled_at, ends_at, quantity, total_price, estimate_amount`.
Galat: 401, 403, 409 (jadwal bentrok atau stok kurang), 422.

### PATCH /bookings/{code}
Input: `action`, `amount` (wajib untuk estimate, 1000–100000000), `note` (opsional).

| Status asal | action | Pelaku | Status baru |
|---|---|---|---|
| pending | accept / reject | provider | accepted / rejected |
| pending, accepted | cancel | customer | cancelled |
| accepted | estimate | provider | estimated |
| estimated | approve / decline | customer | approved / declined |
| approved | start | provider | in_progress |
| in_progress | complete | provider | completed |

## Ulasan (tanpa login)

### POST /reviews
Input: `code`, `phone` (nomor HP atau email pemesan), `name` (2–60), `rating` (1–5, kelipatan 0,5), `comment` (10–600, tanpa tautan).
Response 201: `{"id":1,"status":"pending"}`. Galat: 409 (belum selesai / sudah diulas), 422, 429 (maks 5 per 10 menit).

## Contoh curl (lokal)
```bash
curl -i -H "Accept: application/json" http://localhost:8000/api/businesses?category=servis-ac
curl -i -H "Accept: application/json" -d "email=customer@rawat.test&password=Rawat%232026" http://localhost:8000/api/login
curl -i -H "Accept: application/json" -H "Authorization: Bearer TOKEN" -d "service_id=1&date=2027-01-06&time=09:00&issue=AC tidak dingin&address=Jalan Contoh Nomor 1" http://localhost:8000/api/bookings
```
Di Windows PowerShell gunakan `curl.exe`.

## Suka ulasan (tanpa login)

### POST /reviews/{id}/like
Tanpa input. Tiap panggilan menambah 1. Maksimal 60 per menit.
Response 200: `{"success":true,"message":"OK","data":{"id":1,"likes":2}}`
Galat: 404 `{"success":false,"message":"Data tidak ditemukan.","errors":{}}`, 429.
