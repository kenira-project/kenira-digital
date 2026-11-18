<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('templates', 'demo_slug')) {
            Schema::table('templates', function (Blueprint $table) {
                $table->string('demo_slug', 60)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('templates', 'demo_slug')) {
            Schema::table('templates', function (Blueprint $table) {
                $table->dropColumn('demo_slug');
            });
        }
    }
};