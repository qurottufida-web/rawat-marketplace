<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reviews', fn (Blueprint $t) => $t->unsignedInteger('likes')->default(0));
        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $t->string('body', 1000);
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
            $t->index(['business_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::table('reviews', fn (Blueprint $t) => $t->dropColumn('likes'));
    }
};
