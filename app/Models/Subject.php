<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'code',
        'name',
        'level',
        'credit_hours',
        'is_core',
    ];

    protected $casts = [
        'is_core' => 'boolean',
    ];

    public function grades()
    {
        return $this->belongsToMany(
            Grade::class,
            'grade_subjects'
        )->withTimestamps();
    }
}
