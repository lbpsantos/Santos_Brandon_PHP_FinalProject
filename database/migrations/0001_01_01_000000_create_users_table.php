<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateUsersTable Migration
 * Creates core authentication and session tables for the application
 * 
 * Tables created:
 * - users: Stores user account information with role-based access (admin, staff, teacher, student)
 * - password_reset_tokens: Stores password reset tokens for security
 * - sessions: Stores user session data for authentication
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates users table with account types and audit timestamps (created_on, updated_on)
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('account_type', ['admin', 'staff', 'teacher', 'student']);
            $table->dateTime('created_on')->useCurrent();
            $table->unsignedBigInteger('created_by');
            $table->dateTime('updated_on')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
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

    /**
     * Reverse the migrations.
     * Drops users, password reset tokens, and sessions tables
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
