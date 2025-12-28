<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    use HasFactory;

    protected $fillable = [
        'name',          // full name of the user
        'email',         // email address
        'password',      // Filament expects 'password', not 'password_hash'
        'role',          // ADMIN, TEACHER, STUDENT, PARENT
        'is_active',     // boolean
        'last_login_at', // optional, nullable
    ];




    protected $casts = [
        'is_active' => 'boolean',
    ];



    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function studentUser()
    {
        return $this->hasOne(StudentUser::class);
    }

    public function teacherUser()
    {
        return $this->hasOne(TeacherUser::class);
    }

    public function parentUser()
    {
        return $this->hasOne(ParentUser::class);
    }
}
