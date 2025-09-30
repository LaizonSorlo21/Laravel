<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    // Nombre de la tabla (si quieres explícito)
    protected $table = 'enrollments';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'fullname',
        'birthdate',
        'level',
        'grade',
        'parent_name',
        'phone',
        'email',
        'address',
        'status',
    ];
}
