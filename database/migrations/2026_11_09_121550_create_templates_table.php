<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('category', 40);
            $table->string('color_a', 7);
            $table->string('color_b', 7);
            $table->string('color_ink', 7);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Data awal: 6 template yang sekarang tampil di landing page.
        $rows = [
            ['Melati',     'Klasik',       '#f3e9dc', '#d8bfa0', '#4a3b2a'],
            ['Senja',      'Hangat',       '#f6d9c4', '#d98e73', '#5a2e22'],
            ['Rimba',      'Rustic',       '#dfe8d9', '#8aa583', '#26382a'],
            ['Samudra',    'Segar',        '#d9e9ef', '#7fb0c2', '#1f3b47'],
            ['Kopi Susu',  'Minimalis',    '#efe6dd', '#b49478', '#3a2c20'],
            ['Malam Biru', 'Elegan gelap', '#2b3a55', '#141c2e', '#f1e7d0'],
        ];

        foreach ($rows as $i => [$name, $category, $a, $b, $ink]) {
            DB::table('templates')->insert([
                'name'       => $name,
                'category'   => $category,
                'color_a'    => $a,
                'color_b'    => $b,
                'color_ink'  => $ink,
                'is_visible' => true,
                'sort_order' => $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};