<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('type', 20)->index(); // berita | pengumuman
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('excerpt', 300)->nullable();
            $t->text('body');
            $t->string('image')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('study_programs', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('degree', 10);
            $t->string('head')->nullable();
            $t->string('accreditation', 20)->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('facilities', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->timestamps();
        });

        // Modul khusus: katalog komoditas kebun percobaan
        Schema::create('commodities', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('latin_name')->nullable();
            $t->string('category', 30)->index();
            $t->string('plot', 50)->nullable();
            $t->string('status', 30)->index();
            $t->date('planting_date')->nullable();
            $t->date('harvest_date')->nullable();
            $t->decimal('yield_per_ha', 8, 2)->nullable();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'commodities', 'facilities', 'study_programs', 'posts'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
