<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use App\Models\JobVacancy;


class JobCategory extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasUuids;
    //

    protected $keyType = 'string'; // Specify that the primary key is a string
    public $incrementing = false; // Disable auto-incrementing for UUIDs 
    protected $table = "job_categories";

    protected $fillable = [
        'name',
    ];

    protected $dates = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function jobVacancies()
    {
        return $this->hasMany(JobVacancy::class, 'categoryId', 'id');
    }

}
