<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Eloquent\Model;

class StudentUser extends Model
{
    protected $fillable = ['user_id', 'student_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function student()
    // {
    //     return $this->belongsTo(Student::class);
    // }

    public function parent()
    {
        return $this->hasOne(ParentUser::class, 'student_id', 'id');
    }

    //     public function student()
    // {
    //     return $this->belongsTo(Student::class, 'student_id');
    // }
}
