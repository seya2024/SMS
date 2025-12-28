<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'occupation',
        'national_id',
    ];

    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'student_guardians'
        )->withPivot(['relationship', 'is_primary'])
            ->withTimestamps();
    }
}
