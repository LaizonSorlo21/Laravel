<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentAttendance;
use App\Models\Task;
use App\Models\Student;

class ParentController extends Controller
{
    public function index()
    {
        try {
            // En un sistema real, esto vendría de la sesión del usuario
            $parentId = 1; // Por ahora hardcodeado
            
            // Obtener hijos del padre
            $children = Student::where('parent_id', $parentId)->get();
            $childIds = $children->pluck('id');
            
            // Obtener asistencias de todos los hijos
            $childAttendances = StudentAttendance::whereIn('student_id', $childIds)
                ->latest()
                ->get();
                
            // Obtener tareas de todos los hijos
            $tasks = Task::whereIn('student_id', $childIds)
                ->latest()
                ->get();
            
            return view('parent.index', compact('childAttendances', 'tasks'));
        } catch (\Exception $e) {
            $childAttendances = collect();
            $tasks = collect();
            return view('parent.index', compact('childAttendances', 'tasks'));
        }
    }
    
    public function childAttendance()
    {
        try {
            // Obtener asistencias del hijo
            $parentId = 1; // En un sistema real, esto vendría de la sesión
            
            $children = Student::where('parent_id', $parentId)->get();
            $childIds = $children->pluck('id');
            
            $childAttendances = StudentAttendance::whereIn('student_id', $childIds)
                ->latest()
                ->get();
                
            return view('parent.attendance', compact('childAttendances'));
        } catch (\Exception $e) {
            $childAttendances = collect();
            return view('parent.attendance', compact('childAttendances'));
        }
    }
    
    public function childTasks()
    {
        try {
            // Obtener tareas del hijo
            $parentId = 1; // En un sistema real, esto vendría de la sesión
            
            $children = Student::where('parent_id', $parentId)->get();
            $childIds = $children->pluck('id');
            
            $tasks = Task::whereIn('student_id', $childIds)
                ->latest()
                ->get();
                
            return view('parent.tasks', compact('tasks'));
        } catch (\Exception $e) {
            $tasks = collect();
            return view('parent.tasks', compact('tasks'));
        }
    }
}