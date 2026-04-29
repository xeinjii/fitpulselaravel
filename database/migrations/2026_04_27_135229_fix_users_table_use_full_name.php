<?php
// database/migrations/2026_04_27_xxxxxx_fix_users_table_use_full_name.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // First drop the existing users table
        Schema::dropIfExists('users');
        
        // Create new users table with full_name
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');  // Using full_name instead of name
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            
            // Index for faster queries
            $table->index(['email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};