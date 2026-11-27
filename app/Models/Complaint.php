<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Complaint extends Model
{
    protected $fillable = [
        'reporter_type',
        'reporter_id',
        'reporter_name',
        'accused_type',
        'accused_id',
        'accused_name',
        'category',
        'description',
        'status',
        'admin_response',
    ];
}
