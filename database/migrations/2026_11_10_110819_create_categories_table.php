<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Data awal: satu kategori.
        $categoryId = DB::table('categories')->insertGetId([
            'name'       => 'Pernikahan',
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Template mengacu ke kategori lewat category_id.
        Schema::table('templates', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->index();
        });

        // Semua template yang sudah ada masuk ke kategori Pernikahan.
        DB::table('templates')->update(['category_id' => $categoryId]);

        // Kolom teks kategori yang lama tidak dipakai lagi.
        Schema::table('templates', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->string('category', 40)->default('Umum');
        });

        Schema::table('templates', function (Blueprint $table) {
            $table->dropColumn('category_id');
        });

        Schema::dropIfExists('categories');
    }
};