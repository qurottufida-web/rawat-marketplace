<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('categories', fn (Blueprint $t) => $t->string('booking_type', 10)->default('visit'));
        Schema::table('services', fn (Blueprint $t) => $t->unsignedSmallInteger('stock')->default(1));
        Schema::table('bookings', function (Blueprint $t) {
            $t->unsignedSmallInteger('quantity')->default(1);
            $t->string('issue', 150)->nullable();
            $t->unsignedInteger('total_price')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $t) => $t->dropColumn('booking_type'));
        Schema::table('services', fn (Blueprint $t) => $t->dropColumn('stock'));
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['quantity', 'issue', 'total_price']));
    }
};
