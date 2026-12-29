<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email', 120)->unique();
            $t->string('phone', 20);
            $t->string('password');
            $t->enum('role', ['customer', 'provider', 'admin'])->default('customer')->index();
            $t->boolean('is_active')->default(true);
            $t->string('api_token', 64)->nullable()->unique();
            $t->rememberToken();
            $t->timestamps();
        });
        foreach (['cities', 'categories'] as $name) {
            Schema::create($name, function (Blueprint $t) use ($name) {
                $t->id();
                $t->string('name', 60)->unique();
                $t->string('slug', 80)->unique();
                if ($name === 'cities') {
                    $t->decimal('latitude', 10, 7);
                    $t->decimal('longitude', 10, 7);
                }
                $t->timestamps();
            });
        }
        Schema::create('businesses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('city_id')->constrained();
            $t->foreignId('category_id')->constrained();
            $t->string('name', 100);
            $t->string('slug', 140)->unique();
            $t->text('description');
            $t->string('address');
            $t->decimal('latitude', 10, 7);
            $t->decimal('longitude', 10, 7);
            $t->string('whatsapp', 20);
            $t->string('photo')->nullable();
            $t->time('open_time');
            $t->time('close_time');
            $t->json('open_days');
            $t->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending')->index();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->string('name', 100);
            $t->string('description', 500)->nullable();
            $t->unsignedInteger('price');
            $t->unsignedSmallInteger('duration_minutes')->default(60);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->foreignId('customer_id')->constrained('users');
            $t->foreignId('business_id')->constrained();
            $t->foreignId('service_id')->constrained();
            $t->dateTime('scheduled_at');
            $t->dateTime('ends_at');
            $t->string('address');
            $t->string('notes', 500)->nullable();
            $t->string('status', 20)->default('pending');
            $t->unsignedInteger('estimate_amount')->nullable();
            $t->string('estimate_note')->nullable();
            $t->timestamps();
            $t->index(['business_id', 'scheduled_at']);
        });
        Schema::create('booking_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->string('from_status', 20)->nullable();
            $t->string('to_status', 20);
            $t->string('note')->nullable();
            $t->timestamps();
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->string('name', 60);
            $t->unsignedTinyInteger('rating');
            $t->string('comment', 600);
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $t->string('ip_hash', 64);
            $t->timestamps();
        });
        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->string('reason', 500);
            $t->string('status', 10)->default('open');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['reports', 'reviews', 'booking_histories', 'bookings', 'services', 'businesses', 'categories', 'cities', 'users'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
