<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'code',
        'name',
        'level',
        'order_no',
    ];

    public function subjects()
    {
        return $this->belongsToMany(
            Subject::class,
            'grade_subjects'
        )->withTimestamps();
    }

    public function sections()
    {
        return $this->hasMany(Section::class);
    }
}
