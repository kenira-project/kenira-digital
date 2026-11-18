<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invitation_id')->index();
            $table->string('name', 100);
            $table->string('attendance', 10);              // hadir / tidak
            $table->unsignedTinyInteger('guests')->default(1);
            $table->text('message')->nullable();
            $table->boolean('is_visible')->default(true);  // false = ucapan disembunyikan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};