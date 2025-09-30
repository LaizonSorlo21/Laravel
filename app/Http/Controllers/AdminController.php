<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Attendance;

class AdminController extends Controller
{
    public function index()
    {
        try {
            $teachers = Teacher::all();
            $attendances = Attendance::with('teacher')->latest()->get();
            
            return view('admin.index', compact('teachers', 'attendances'));
        } catch (\Exception $e) {
            $teachers = collect();
            $attendances = collect();
            return view('admin.index', compact('teachers', 'attendances'));
        }
    }
    
    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dni' => 'required|string|max:8|unique:teachers,dni',
            'course' => 'required|string|max:255',
            'grade' => 'required|string',
        ]);
        
        try {
            Teacher::create($validated);
            return redirect()->route('admin.index')->with('success', 'Docente registrado exitosamente');
        } catch (\Exception $e) {
            return redirect()->route('admin.index')->with('error', 'Error al registrar el docente. Inténtalo de nuevo.');
        }
    }
    
    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|integer|exists:teachers,id',
            'date' => 'required|date',
            'status' => 'required|string|in:presente,ausente,tardanza',
        ]);
        
        try {
            Attendance::create($validated);
            return redirect()->route('admin.index')->with('success', 'Asistencia registrada exitosamente');
        } catch (\Exception $e) {
            return redirect()->route('admin.index')->with('error', 'Error al registrar la asistencia. Inténtalo de nuevo.');
        }
    }
}