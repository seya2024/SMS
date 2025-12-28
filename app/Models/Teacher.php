<?php

namespace App\Models;

use App\Models\Qualification;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
    protected $fillable = [
        'employee_no',
        'first_name',
        'last_name',
        'gender',
        'phone',
        'email',
        'qualification',
        'hire_date',
        'status',
    ];

    protected $casts = [
        'hire_date' => 'date',
    ];

    public function assignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function submittedMarks()
    {
        return $this->hasMany(Mark::class, 'submitted_by');
    }

    public function qualification()
    {
        // return $this->belongsTo(Qualification::class);
    }
}
