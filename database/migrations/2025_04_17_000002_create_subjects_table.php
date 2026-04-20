<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateSubjectsTable Migration
 * Creates the subjects table for academic subject management
 * 
 * Table created:
 * - subject: Stores academic subject information
 *   - subject_id: Unique identifier (custom primary key)
 *   - code: Unique subject code (max 20 chars)
 *   - title: Subject name/title (max 100 chars)
 *   - unit: Number of units/credits (1-10 range)
 * 
 * Note: Uses custom table name 'subject' (singular) and custom primary key 'subject_id'
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates subjects table with unique code constraint
     */
    public function up(): void
    {
        Schema::create('subject', function (Blueprint $table) {
            $table->id('subject_id');
            $table->string('code', 20)->unique();
            $table->string('title', 100);
            $table->tinyInteger('unit');
        });
    }

    /**
     * Reverse the migrations.
     * Drops the subject table
     */
    public function down(): void
    {
        Schema::dropIfExists('subject');
    }
};
