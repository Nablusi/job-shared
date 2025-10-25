<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use App\Models\JobVacancy;
use App\Models\User;

class Company extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

        protected $keyType = 'string'; // Specify that the primary key is a string
    public $incrementing = false; // Disable auto-incrementing for UUIDs 
    protected $table = "companies";

    protected $fillable = [
        'name',
        'address',
        'industry',
        'website',
        'ownerId',
    ];

    protected $dates = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'ownerId', 'id');
    }

    public function jobVacancies()
    {
        return $this->hasMany(JobVacancy::class, 'companyId', 'id');
    }

    public function jobApplications(){
        return $this->hasManyThrough(JobApplication::class,JobVacancy::class,'companyId','jobVacancyId','id', 'id');
    }
}
