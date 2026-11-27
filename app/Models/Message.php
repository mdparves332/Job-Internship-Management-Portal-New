<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\JobApplication;
use App\Models\Student;
use App\Models\Company;

class Message extends Model
{
    protected $fillable = [
        'job_application_id',
        'student_id',
        'company_id',
        'sender_type',
        'sender_id',
        'message',
        'is_read',
    ];

    // Relationship with Job Application
    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }

    // Relationship with Student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Relationship with Company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
