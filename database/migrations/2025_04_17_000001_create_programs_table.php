<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateProgramsTable Migration
 * Creates the programs table for academic program management
 * 
 * Table created:
 * - program: Stores academic program information
 *   - program_id: Unique identifier (custom primary key)
 *   - code: Unique program code (max 20 chars)
 *   - title: Program name/title (max 100 chars)
 *   - years: Number of years in the program (1-10 range)
 * 
 * Note: Uses custom table name 'program' (singular) and custom primary key 'program_id'
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates programs table with unique code constraint
     */
    public function up(): void
    {
        Schema::create('program', function (Blueprint $table) {
            $table->id('program_id');
            $table->string('code', 20)->unique();
            $table->string('title', 100);
            $table->tinyInteger('years');
        });
    }

    /**
     * Reverse the migrations.
     * Drops the program table
     */
    public function down(): void
    {
        Schema::dropIfExists('program');
    }
};
