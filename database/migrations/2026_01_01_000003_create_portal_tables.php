<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memorial_tributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name', 100);
            $table->string('fief_label', 100)->default('Feudo de Redmont');
            $table->string('location', 100)->default('Brasil');
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('user_book_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('book_code', 20);
            $table->boolean('is_read')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'book_code']);
        });

        Schema::create('download_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('badge_label')->nullable();
            $table->string('format_meta');
            $table->string('file_size');
            $table->string('icon')->default('download');
            $table->text('description');
            $table->string('cover_url')->nullable();
            $table->string('download_url')->default('#');
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_resources');
        Schema::dropIfExists('user_book_progress');
        Schema::dropIfExists('memorial_tributes');
    }
};
