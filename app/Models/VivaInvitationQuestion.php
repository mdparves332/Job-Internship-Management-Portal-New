<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VivaInvitationQuestion extends Model
{
    protected $fillable = [
        'viva_invitation_id',
        'viva_question_id',
        'question_order',
        'answer',
        'answered_at',
    ];

    protected $casts = [
        'question_order' => 'integer',
        'answered_at' => 'datetime',
    ];

    public function vivaInvitation()
    {
        return $this->belongsTo(VivaInvitation::class);
    }

    public function vivaQuestion()
    {
        return $this->belongsTo(VivaQuestion::class);
    }
}
