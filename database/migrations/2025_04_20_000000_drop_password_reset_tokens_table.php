<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * DropPasswordResetTokensTable Migration
 * Removes the password_reset_tokens table that is not used by the application
 * 
 * The application only supports password changes for authenticated users,
 * not password resets via email tokens.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * Drops the password_reset_tokens table
     */
    public function up(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }

    /**
     * Reverse the migrations.
     * Recreates the password_reset_tokens table if needed
     */
    public function down(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }
};
