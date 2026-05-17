<?php
namespace App\Models;

use Database\Factories\JobsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jobs extends Model
{
    /** @use HasFactory<JobsFactory> */
    use HasFactory;

    protected $table = 'list_jobs';

    protected $fillable = [
        'title',
        'salary',
        'job_description',
    ];
}
