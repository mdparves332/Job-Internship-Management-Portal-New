<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Company;
use App\Models\JobApplication;
class Job extends Model
{
    protected $table = 'job_posts';

    protected $fillable = [
        'company_id',
        'job_title',
        'company_name',
        'location',
        'job_type',
        'salary',
        'description',
        'requirements',
        'deadline',
        'status',
    ];

    // Relationship with Company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // Relationship with Job Applications
    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
