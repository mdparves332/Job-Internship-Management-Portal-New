<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VivaInvitation extends Model
{
    protected $fillable = [
        'job_application_id',
        'viva_type',
        'viva_date',
        'viva_time',
        'location',
        'instructions',
        'duration_minutes',
        'total_questions',
        'started_at',
        'deadline_at',
        'submitted_at',
        'status',
    ];

    protected $casts = [
        'viva_date' => 'date',
        'started_at' => 'datetime',
        'deadline_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function questions()
    {
        return $this->hasMany(VivaInvitationQuestion::class)
            ->orderBy('question_order');
    }
}
