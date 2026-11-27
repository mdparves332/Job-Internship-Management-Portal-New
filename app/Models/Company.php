<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Job;

class Company extends Model
{
    protected $fillable = [
        'company_name',
        'email',
        'phone',
        'website',
        'location',
        'description',
        'password',
        'status',
        'recovery_pin',
        'recovery_pin_attempts',
        'recovery_pin_locked_until',
    ];

    protected $hidden = [
        'password',
        'recovery_pin',
        'recovery_pin_attempts',
        'recovery_pin_locked_until',
    ];

    protected function casts(): array
    {
        return [
            'recovery_pin_locked_until' => 'datetime',
        ];
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}
