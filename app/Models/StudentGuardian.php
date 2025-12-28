<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentGuardian extends Model
{
    use HasFactory;

    protected $table = 'student_guardians';

    protected $fillable = [
        'student_id',
        'guardian_id',
        'relationship', // e.g., father, mother, uncle, etc.
        'created_at',
        'updated_at'
    ];

    // Relationships

    public function student()
    {
        return $this->belongsTo(StudentUser::class, 'student_id');
    }

    public function guardian()
    {
        return $this->belongsTo(ParentUser::class, 'guardian_id');
    }
}
