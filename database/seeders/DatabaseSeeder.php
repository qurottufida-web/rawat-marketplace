<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Business;
use App\Models\Category;
use App\Models\City;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Data contoh: nama usaha fiktif, titik di kawasan nyata Surakarta. is_demo = true. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $solo = City::create(['name' => 'Surakarta', 'slug' => 'surakarta', 'latitude' => -7.5666, 'longitude' => 110.8167]);
        $cat = [];
        foreach ([
            'visit' => ['Servis AC', 'Kebersihan', 'Kelistrikan', 'Tukang Pipa', 'Perbaikan Rumah', 'Service Elektronik', 'Sedot WC', 'Tukang Las', 'Duplikat Kunci', 'Penjahit'],
            'rental' => ['Sewa Genset', 'Sewa Kamera', 'Sound System'],
            'session' => ['Les Privat', 'Pendamping Lansia', 'Pet Sitter'],
        ] as $type => $names) {
            foreach ($names as $n) {
                $cat[$n] = Category::create(['name' => $n, 'slug' => Str::slug($n), 'booking_type' => $type]);
            }
        }
        $user = function (string $name, string $email, string $role) {
            $u = new User(['name' => $name, 'email' => $email, 'phone' => '081200000000', 'password' => 'Rawat#2026']);
            $u->role = $role;
            $u->save();

            return $u;
        };
        $user('Admin RAWAT', 'admin@rawat.test', 'admin');
        $customers = [$user('Ratna Wulandari', 'customer@rawat.test', 'customer')];
        foreach (['Bagus Prasetyo', 'Dewi Anggraini', 'Hendra Saputra', 'Sri Lestari', 'Fajar Nugroho', 'Maya Puspita', 'Agus Santoso'] as $n) {
            $customers[] = $user($n, Str::slug($n, '.').'@contoh.test', 'customer');
        }

        // Per kategori: [nama layanan, harga, menit (kunjungan) atau stok (sewa)]
        $menu = [
            'Servis AC' => [['Cuci AC split', 75000, 60], ['Isi freon', 200000, 90], ['Bongkar pasang AC', 275000, 120]],
            'Kebersihan' => [['Bersih rumah harian', 120000, 120], ['Cuci sofa', 150000, 90], ['Bersih pasca renovasi', 350000, 240]],
            'Kelistrikan' => [['Cek instalasi listrik', 80000, 60], ['Pasang titik lampu', 65000, 60], ['Ganti panel MCB', 180000, 90]],
            'Tukang Pipa' => [['Perbaikan pipa bocor', 90000, 60], ['Kuras toren air', 135000, 90], ['Pasang pompa air', 160000, 90]],
            'Perbaikan Rumah' => [['Perbaikan atap bocor', 175000, 120], ['Pengecatan kamar', 300000, 240], ['Perbaikan pintu dan kusen', 110000, 90]],
            'Service Elektronik' => [['Servis televisi', 100000, 60], ['Servis mesin cuci', 120000, 90], ['Servis kulkas', 140000, 90]],
            'Sedot WC' => [['Sedot WC rumah', 250000, 90], ['Saluran mampet', 150000, 60]],
            'Tukang Las' => [['Las pagar', 150000, 120], ['Pasang teralis', 275000, 180]],
            'Duplikat Kunci' => [['Duplikat kunci di tempat', 35000, 30], ['Buka pintu terkunci', 100000, 60]],
            'Penjahit' => [['Ukur dan jahit di rumah', 85000, 60], ['Permak pakaian', 40000, 30]],
            'Sewa Genset' => [['Genset 3.000 watt', 250000, 3], ['Genset 5.000 watt', 400000, 2]],
            'Sewa Kamera' => [['Kamera DSLR + lensa kit', 125000, 5], ['Lensa tele 70-200mm', 150000, 2]],
            'Sound System' => [['Paket sound acara kecil', 600000, 3], ['Mic wireless', 75000, 10]],
            'Les Privat' => [['Les SD & SMP', 60000, 0], ['Les bahasa Inggris', 80000, 0]],
            'Pendamping Lansia' => [['Pendampingan di rumah', 50000, 0], ['Antar kontrol ke klinik', 65000, 0]],
            'Pet Sitter' => [['Jaga hewan di rumah', 35000, 0], ['Ajak anjing jalan', 30000, 0]],
        ];
        // [nama, kategori, kecamatan, kawasan, lat, lng]
        $list = [
            ['Sejuk Laweyan', 'Servis AC', 'Laweyan', 'Jl. Dr. Radjiman, Laweyan', -7.5705, 110.7962],
            ['Resik Banjarsari', 'Kebersihan', 'Banjarsari', 'Jl. Adi Sucipto, Manahan', -7.5523, 110.7993],
            ['Terang Jebres', 'Kelistrikan', 'Jebres', 'Jl. Ir. Sutami, Jebres', -7.5578, 110.8532],
            ['Alir Serengan', 'Tukang Pipa', 'Serengan', 'Jl. Veteran, Serengan', -7.5797, 110.8178],
            ['Griya Kliwon', 'Perbaikan Rumah', 'Pasar Kliwon', 'Jl. Kapten Mulyadi, Pasar Kliwon', -7.5768, 110.8321],
            ['Pintar Manahan', 'Service Elektronik', 'Banjarsari', 'Jl. MT Haryono, Manahan', -7.5551, 110.8089],
            ['Lega Mojosongo', 'Sedot WC', 'Jebres', 'Jl. Brigjen Katamso, Mojosongo', -7.5447, 110.8411],
            ['Besi Jaya Sondakan', 'Tukang Las', 'Laweyan', 'Jl. KH Agus Salim, Sondakan', -7.5678, 110.7911],
            ['Kunci Kilat Purwosari', 'Duplikat Kunci', 'Laweyan', 'Jl. Slamet Riyadi, Purwosari', -7.5631, 110.7971],
            ['Jahit Rapi Kepatihan', 'Penjahit', 'Jebres', 'Jl. Urip Sumoharjo, Kepatihan', -7.5638, 110.8322],
            ['Daya Nusukan', 'Sewa Genset', 'Banjarsari', 'Jl. Kapten Piere Tendean, Nusukan', -7.5456, 110.8218],
            ['Bidik Sriwedari', 'Sewa Kamera', 'Laweyan', 'Jl. Bhayangkara, Sriwedari', -7.5712, 110.8092],
            ['Gema Gading', 'Sound System', 'Serengan', 'Jl. Yos Sudarso, Gading', -7.5812, 110.8232],
            ['Ruang Belajar Kerten', 'Les Privat', 'Laweyan', 'Jl. Ahmad Yani, Kerten', -7.5561, 110.7889],
            ['Teman Sepuh Baluwarti', 'Pendamping Lansia', 'Pasar Kliwon', 'Kawasan Baluwarti', -7.5779, 110.8282],
            ['Sahabat Satwa Gandekan', 'Pet Sitter', 'Jebres', 'Jl. RE Martadinata, Gandekan', -7.5719, 110.8369],
        ];
        $owners = ['Joko Widiyanto', 'Siti Rahmawati', 'Budi Hartono', 'Eko Susilo', 'Ahmad Fauzi', 'Rina Kusuma', 'Dodi Firmansyah', 'Lina Marlina', 'Yusuf Hidayat', 'Wahyu Setiawan', 'Slamet Riyanto', 'Nanik Suryani', 'Andi Kurniawan', 'Tri Handayani', 'Rudi Hermawan', 'Imam Syafii'];
        $comments = [
            'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.',
            'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.',
            'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.',
            'Ramah dan sabar menjelaskan. Akan pesan lagi.',
            'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.',
            'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.',
        ];
        $n = 0;
        foreach ($list as $i => [$name, $c, $district, $area, $lat, $lng]) {
            $owner = $user($owners[$i], $i === 0 ? 'penyedia@rawat.test' : Str::slug($name, '.').'@contoh.test', 'provider');
            $b = new Business([
                'city_id' => $solo->id, 'category_id' => $cat[$c]->id, 'district' => $district, 'name' => $name,
                'description' => "Melayani kebutuhan {$c} untuk rumah, kos, dan kantor kecil di {$district} dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.",
                'address' => "$area, Surakarta", 'latitude' => $lat, 'longitude' => $lng, 'whatsapp' => '6281200000000',
                'open_time' => $i % 3 ? '08:00' : '07:30', 'close_time' => $i % 2 ? '17:00' : '19:00',
                'open_days' => $i % 4 ? [1, 2, 3, 4, 5, 6] : [1, 2, 3, 4, 5, 6, 7],
            ]);
            $b->user_id = $owner->id;
            $b->slug = Str::slug($name);
            $b->status = 'approved';
            $b->is_demo = true;
            $b->save();
            $services = [];
            $type = $cat[$c]->booking_type;
            foreach ($menu[$c] as [$s, $price, $extra]) {
                $services[] = $b->services()->create(['category_id' => $b->category_id, 'name' => $s, 'price' => $price,
                    'duration_minutes' => $type === 'visit' ? $extra : 60, 'stock' => $type === 'rental' ? $extra : 1]);
            }
            // Riwayat selesai + ulasan
            for ($k = 0; $k < 2 + $i % 4; $k++, $n++) {
                $cust = $customers[$n % count($customers)];
                $service = $services[$k % count($services)];
                $booking = $this->booking($cust, $b, $service, -3 - ($n % 45), 'completed', $service->price);
                Review::create(['booking_id' => $booking->id, 'business_id' => $b->id, 'name' => $cust->name,
                    'rating' => [5, 4.5, 4][$n % 3], 'comment' => $comments[$n % count($comments)],
                    'status' => 'approved', 'ip_hash' => 'contoh']);
            }
        }
        // Booking berjalan untuk akun uji utama
        $first = Business::orderBy('id')->first();
        foreach (['pending', 'accepted', 'estimated', 'approved'] as $k => $status) {
            $service = $first->services[$k % 3];
            $this->booking($customers[0], $first, $service, $k + 2, $status, in_array($status, ['estimated', 'approved']) ? $service->price + 15000 : null);
        }
    }

    private function booking(User $customer, Business $b, $service, int $days, string $status, ?int $amount): Booking
    {
        $at = now()->addDays($days)->setTime(9, 0);
        $booking = Booking::create([
            'code' => 'RW-'.strtoupper(Str::random(8)), 'customer_id' => $customer->id, 'business_id' => $b->id,
            'service_id' => $service->id, 'scheduled_at' => $at, 'ends_at' => $service->type() === 'rental' ? $at->copy()->setTime(23, 59) : $at->copy()->addMinutes($service->duration_minutes),
            'address' => 'Jl. Contoh No. 10, Surakarta', 'status' => $status,
            'total_price' => $service->price, 'issue' => $service->type() === 'visit' ? 'Perlu dicek di rumah' : null, 'estimate_amount' => $amount,
        ]);
        $booking->histories()->create(['user_id' => $customer->id, 'to_status' => $status, 'note' => 'Data contoh']);

        return $booking;
    }
}
