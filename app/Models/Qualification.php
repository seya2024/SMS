<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Qualification extends Model
{
    use HasFactory;

    protected $table = 'qualifications';

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * One qualification can belong to many teachers
     */
    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }
}
