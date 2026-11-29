<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Login e e-mail armazenados criptografados (AES-256)
            $table->text('username');
            $table->string('username_hash', 64)->unique();
            $table->text('email');
            $table->string('email_hash', 64)->unique();
            $table->timestamp('email_verified_at')->nullable();
            // Senha armazenada com hash criptográfico irreversível (bcrypt/argon2)
            $table->string('password');
            $table->string('fief')->default('Feudo de Redmont');
            $table->enum('rank', ['bronze', 'silver', 'gold'])->default('bronze');
            $table->string('avatar_url')->nullable();
            $table->text('bio')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email_hash', 64)->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
