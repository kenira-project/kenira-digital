<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('template_id')->nullable()->index();
            $table->string('code', 60)->unique();          // alamat undangan: /u/{code}
            $table->string('manage_token', 40)->unique();  // untuk halaman kelola pembeli (nanti)
            $table->string('names_short', 80);
            $table->json('data');                          // seluruh isi undangan
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};