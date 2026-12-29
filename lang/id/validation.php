<?php

return [
    'current_password' => 'Kata sandi sekarang salah.',
    'required' => ':attribute wajib diisi.', 'required_if' => ':attribute wajib diisi untuk aksi ini.',
    'email' => ':attribute harus berupa email yang valid.', 'unique' => ':attribute sudah dipakai.',
    'exists' => ':attribute tidak ditemukan.', 'integer' => ':attribute harus berupa bilangan bulat.',
    'numeric' => ':attribute harus berupa angka.', 'string' => ':attribute harus berupa teks.',
    'in' => 'Pilihan :attribute tidak valid.', 'regex' => 'Format :attribute tidak valid.',
    'not_regex' => ':attribute tidak boleh berisi tautan.', 'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date_format' => 'Format :attribute harus :format.', 'after_or_equal' => ':attribute minimal hari ini.',
    'before_or_equal' => ':attribute terlalu jauh (maksimal 60 hari).', 'after' => ':attribute harus setelah :date.',
    'between' => ['numeric' => ':attribute harus antara :min dan :max.'],
    'min' => ['string' => ':attribute minimal :min karakter.', 'numeric' => ':attribute minimal :min.', 'array' => 'Pilih minimal :min :attribute.'],
    'max' => ['string' => ':attribute maksimal :max karakter.', 'numeric' => ':attribute maksimal :max.', 'file' => ':attribute maksimal :max KB.'],
    'image' => ':attribute harus berupa gambar.', 'mimes' => ':attribute harus bertipe :values.',
    'password' => ['letters' => ':attribute harus mengandung huruf.', 'numbers' => ':attribute harus mengandung angka.'],
    'attributes' => [
        'current_password' => 'kata sandi sekarang', 'password' => 'kata sandi', 'rating' => 'rating', 'phone' => 'nomor HP atau email',
        'issue' => 'jenis keluhan', 'start_date' => 'tanggal mulai', 'end_date' => 'tanggal kembali', 'quantity' => 'jumlah barang', 'hours' => 'durasi', 'booking_type' => 'jenis alur', 'stock' => 'stok', 'type' => 'jenis layanan',
        'name' => 'nama', 'phone' => 'nomor HP', 'date' => 'tanggal', 'time' => 'jam', 'address' => 'alamat',
        'service_id' => 'layanan', 'comment' => 'komentar', 'price' => 'harga', 'duration_minutes' => 'durasi',
        'description' => 'deskripsi', 'amount' => 'estimasi biaya', 'code' => 'kode booking', 'reason' => 'alasan',
    ],
];
