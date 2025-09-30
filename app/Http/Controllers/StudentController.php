<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentAttendance;
use App\Models\Material;

class StudentController extends Controller
{
    public function index()
    {
        try {
            // En un sistema real, esto vendría de la sesión del usuario
            $studentId = 1; // Por ahora hardcodeado
            
            $attendances = StudentAttendance::where('student_id', $studentId)
                ->latest()
                ->get();
                
            $materials = Material::latest()->get();
            
            return view('student.index', compact('attendances', 'materials'));
        } catch (\Exception $e) {
            $attendances = collect();
            $materials = collect();
            return view('student.index', compact('attendances', 'materials'));
        }
    }
    
    public function attendance()
    {
        try {
            // Obtener asistencias del alumno
            $studentId = 1; // En un sistema real, esto vendría de la sesión
            
            $attendances = StudentAttendance::where('student_id', $studentId)
                ->latest()
                ->get();
                
            return view('student.attendance', compact('attendances'));
        } catch (\Exception $e) {
            $attendances = collect();
            return view('student.attendance', compact('attendances'));
        }
    }
    
    public function materials()
    {
        try {
            // Obtener materiales disponibles
            $materials = Material::latest()->get();
            
            return view('student.materials', compact('materials'));
        } catch (\Exception $e) {
            $materials = collect();
            return view('student.materials', compact('materials'));
        }
    }
}