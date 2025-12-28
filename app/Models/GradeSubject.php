<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeSubject extends Model
{
    use HasFactory;

    protected $table = 'grade_subjects';

    protected $fillable = [
        'grade_id',
        'subject_id',
        'teacher_id', // if you want to link a teacher
        'created_at',
        'updated_at'
    ];

    // Relationships

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(TeacherUser::class);
    }
}
