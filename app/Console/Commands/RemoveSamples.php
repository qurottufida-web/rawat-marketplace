<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Business;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveSamples extends Command
{
    protected $signature = 'rawat:hapus-contoh';
    protected $description = 'Hapus semua penyedia contoh beserta booking, ulasan, dan akunnya';

    public function handle(): int
    {
        if (! $this->confirm('Hapus seluruh data contoh? Tidak bisa dibatalkan.')) {
            return self::SUCCESS;
        }
        DB::transaction(function () {
            $sample = Business::where('is_demo', true)->get();
            Booking::whereIn('business_id', $sample->pluck('id'))->delete();
            $users = $sample->pluck('user_id');
            Business::whereIn('id', $sample->pluck('id'))->delete();
            User::whereIn('id', $users)->orWhere('email', 'like', '%@contoh.test')->delete();
        });
        $this->info('Data contoh dihapus. Ganti juga password admin@rawat.test.');

        return self::SUCCESS;
    }
}
