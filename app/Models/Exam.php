<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'name',
        'term',
        'academic_year_id',
        'total_mark',
        'weight',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}
