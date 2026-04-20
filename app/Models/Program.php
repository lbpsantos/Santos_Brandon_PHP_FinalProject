<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Program model represents academic programs
 * Uses custom table name 'program' and primary key 'program_id'
 * Custom timestamps with created_on and updated_on fields
 */
class Program extends Model
{
    protected $table = 'program';
    protected $primaryKey = 'program_id';
    public $timestamps = false;

    protected $fillable = [
        'code',
        'title',
        'years',
    ];
}
