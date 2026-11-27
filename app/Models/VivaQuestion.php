<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VivaQuestion extends Model
{
    protected $fillable = [
        'question',
        'category',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
