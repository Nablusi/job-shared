<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\JobCategory;
use App\Models\Company;
use App\Models\JobApplication;


class JobVacancy extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $keyType = "string";
    public $incrementing = false;
    protected $table = "job_vacancies";

    protected $fillable = [
        'title',
        'description',
        'location',
        'salary',
        'type',
        'viewCount',
        'categoryId',
        'companyId',
    ];

    protected $dates = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function JobCategory()
    {
        return $this->belongsTo(JobCategory::class, 'categoryId', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'companyId', 'id');
    }

    public function jobApplication()
    {
        return $this->hasMany(JobApplication::class, 'jobVacancyId','id');
    }

}
