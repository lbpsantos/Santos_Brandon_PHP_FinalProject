<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'account_type',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'created_on' => 'datetime',
        'updated_on' => 'datetime',
    ];

    // Don't use Laravel's default timestamps
    public $timestamps = false;

    /**
     * Check if user is admin     * 
     * @return bool True if account_type is 'admin'     */
    public function isAdmin(): bool
    {
        return $this->account_type === 'admin';
    }

    /**
     * Check if user is staff
     * 
     * @return bool True if account_type is 'staff'
     */
    public function isStaff(): bool
    {
        return $this->account_type === 'staff';
    }

    /**
     * Check if user is staff or admin (can manage programs and subjects)
     */
    public function canManageAcademics(): bool
    {
        return $this->isAdmin() || $this->isStaff();
    }
}

