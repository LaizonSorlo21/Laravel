<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'dni',
        'course',
        'grade',
        'email',
        'phone',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}
