<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            // 'aktif' = undangan resmi. 'draf' = hasil coba dari landing page, belum dibeli.
            if (! Schema::hasColumn('invitations', 'status')) {
                $table->string('status', 10)->default('aktif')->index();
            }
            if (! Schema::hasColumn('invitations', 'buyer_name')) {
                $table->string('buyer_name', 80)->nullable();
            }
            if (! Schema::hasColumn('invitations', 'buyer_phone')) {
                $table->string('buyer_phone', 20)->nullable();
            }
            // Draf yang lewat batas ini dihapus otomatis.
            if (! Schema::hasColumn('invitations', 'expires_at')) {
                $table->timestamp('expires_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            foreach (['status', 'buyer_name', 'buyer_phone', 'expires_at'] as $col) {
                if (Schema::hasColumn('invitations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
