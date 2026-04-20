<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Subject model represents academic subjects in the curriculum
 * Uses custom table name 'subject' and primary key 'subject_id'
 * Custom timestamps with created_on and updated_on fields
 */
class Subject extends Model
{
    protected $table = 'subject';
    protected $primaryKey = 'subject_id';
    public $timestamps = false;

    protected $fillable = [
        'code',
        'title',
        'unit',
    ];
}
