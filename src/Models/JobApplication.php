<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use App\Models\User;
use App\Models\Resume;
use App\Models\JobVacancy;


class JobApplication extends Model
{
    use HasUuids, SoftDeletes, HasFactory;

    protected $keyType = 'string'; // Specify that the primary key is a string
    public $incrementing = false; // Disable auto-incrementing for UUIDs 
    protected $table = "job_applications";

    protected $fillable = [
        'status',
        'aiGeneratedScore',
        'aiGeneratedFeedback',
        'resumeId',
        'userId',
        'jobVacancyId',
    ];

    protected $dates = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    public function jobVacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'jobVacancyId', 'id');
    }

    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resumeId', 'id');
    }


}
