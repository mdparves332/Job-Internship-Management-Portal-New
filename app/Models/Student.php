<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'university',
        'department',
        'student_id',
        'age',
        'gender',
        'blood_group',
        'password',
        'profile_picture',
        'cv',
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
}
