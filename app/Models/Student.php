<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_no',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'admission_date',
        'status',
        'remarks',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'admission_date' => 'date',
    ];

    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class);
    }



    public function guardians()
    {
        return $this->belongsToMany(
            Guardian::class,
            'student_guardians'
        )->withPivot(['relationship', 'is_primary'])
            ->withTimestamps();
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}
