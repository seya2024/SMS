<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'exam_id',
        'score',
        'grade_letter',
        'remark',
        'submitted_by',
        'submitted_at',
        'is_locked',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'is_locked' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'submitted_by');
    }
}
