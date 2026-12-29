<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reviews', fn (Blueprint $t) => $t->decimal('rating', 2, 1)->change());
    }

    public function down(): void
    {
        Schema::table('reviews', fn (Blueprint $t) => $t->unsignedTinyInteger('rating')->change());
    }
};
