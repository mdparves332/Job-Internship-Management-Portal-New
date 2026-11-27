<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'student_id',
        'job_id',
        'cover_letter',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function vivaInvitation()
    {
        return $this->hasOne(VivaInvitation::class);
    }
}
