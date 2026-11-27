<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminMessage extends Model
{
    protected $fillable = [
        'recipient_type',
        'recipient_id',
        'recipient_name',
        'message_type',
        'subject',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
